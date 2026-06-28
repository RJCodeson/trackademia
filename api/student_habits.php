<?php
ini_set('display_errors', 0);
error_reporting(0);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, DELETE, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {

  // ── GET: list all habits for a user with streak + today status ──
  if ($method === 'GET' && $action === 'list') {
    $user_id = $_GET['user_id'] ?? 0;
    $today   = date('Y-m-d');

    $stmt = $pdo->prepare("SELECT * FROM student_habits WHERE user_id = ? ORDER BY created_at ASC");
    $stmt->execute([$user_id]);
    $habits = $stmt->fetchAll();

    foreach ($habits as &$habit) {
      // Check if done today
      $dStmt = $pdo->prepare("SELECT id FROM habit_logs WHERE habit_id = ? AND log_date = ?");
      $dStmt->execute([$habit['id'], $today]);
      $habit['done_today'] = (bool)$dStmt->fetch();

      // Last 7 days
      $last7 = [];
      for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $lStmt = $pdo->prepare("SELECT id FROM habit_logs WHERE habit_id = ? AND log_date = ?");
        $lStmt->execute([$habit['id'], $date]);
        $last7[] = $lStmt->fetch() ? 1 : 0;
      }
      $habit['last_7'] = $last7;

      // Streak — count consecutive days back from today
      $streak = 0;
      for ($i = 0; $i < 365; $i++) {
        $date  = date('Y-m-d', strtotime("-$i days"));
        $sStmt = $pdo->prepare("SELECT id FROM habit_logs WHERE habit_id = ? AND log_date = ?");
        $sStmt->execute([$habit['id'], $date]);
        if ($sStmt->fetch()) $streak++;
        else break;
      }
      $habit['streak'] = $streak;

      // Log count total
      $cStmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM habit_logs WHERE habit_id = ?");
      $cStmt->execute([$habit['id']]);
      $habit['log_count'] = (int)$cStmt->fetch()['cnt'];

      // Effectiveness: compare avg grade on days with habit vs without
      $withStmt = $pdo->prepare("
        SELECT AVG(sg.pct) as avg_score
        FROM student_grades sg
        WHERE sg.user_id = ?
        AND sg.grade_date IN (SELECT log_date FROM habit_logs WHERE habit_id = ?)
      ");
      $withStmt->execute([$user_id, $habit['id']]);
      $withAvg = (float)($withStmt->fetch()['avg_score'] ?? 0);

      $withoutStmt = $pdo->prepare("
        SELECT AVG(sg.pct) as avg_score
        FROM student_grades sg
        WHERE sg.user_id = ?
        AND sg.grade_date NOT IN (SELECT log_date FROM habit_logs WHERE habit_id = ?)
      ");
      $withoutStmt->execute([$user_id, $habit['id']]);
      $withoutAvg = (float)($withoutStmt->fetch()['avg_score'] ?? 0);

      // Effectiveness as a 0–100 score
      if ($withAvg > 0 && $withoutAvg > 0) {
        $diff = $withAvg - $withoutAvg;
        // Scale: +20 points difference = 100% effective, -20 = 0%
        $habit['effectiveness'] = (int)min(100, max(0, 50 + ($diff * 2.5)));
      } else {
        $habit['effectiveness'] = 0;
      }
    }

    echo json_encode($habits);
    exit;
  }

  // ── GET: today's habits (lighter — for dashboard) ──
  if ($method === 'GET' && $action === 'today') {
    $user_id = $_GET['user_id'] ?? 0;
    $today   = date('Y-m-d');

    $stmt = $pdo->prepare("SELECT * FROM student_habits WHERE user_id = ? ORDER BY created_at ASC");
    $stmt->execute([$user_id]);
    $habits = $stmt->fetchAll();

    foreach ($habits as &$habit) {
      $dStmt = $pdo->prepare("SELECT id FROM habit_logs WHERE habit_id = ? AND log_date = ?");
      $dStmt->execute([$habit['id'], $today]);
      $habit['done_today'] = (bool)$dStmt->fetch();

      $cStmt = $pdo->prepare("
        SELECT COUNT(*) as cnt FROM habit_logs
        WHERE habit_id = ? AND log_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
      ");
      $cStmt->execute([$habit['id']]);
      $habit['streak'] = (int)$cStmt->fetch()['cnt'];
    }

    echo json_encode($habits);
    exit;
  }

  // ── POST: create a new habit ──
  if ($method === 'POST' && $action === 'create') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data['user_id']) || empty($data['name'])) {
      http_response_code(400); echo json_encode(['error' => 'user_id and name required']); exit;
    }
    $stmt = $pdo->prepare("INSERT INTO student_habits (user_id, name, icon) VALUES (?, ?, ?)");
    $stmt->execute([$data['user_id'], trim($data['name']), $data['icon'] ?? '📚']);
    echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
    exit;
  }

  // ── POST: toggle a habit log for today ──
  if ($method === 'POST' && $action === 'toggle') {
    $data    = json_decode(file_get_contents('php://input'), true);
    $habit_id = $data['habit_id'] ?? 0;
    $user_id  = $data['user_id']  ?? 0;
    $done     = $data['done']     ?? false;
    $today    = date('Y-m-d');

    if ($done) {
      // Insert if not already there
      $check = $pdo->prepare("SELECT id FROM habit_logs WHERE habit_id = ? AND log_date = ?");
      $check->execute([$habit_id, $today]);
      if (!$check->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO habit_logs (habit_id, user_id, log_date) VALUES (?, ?, ?)");
        $stmt->execute([$habit_id, $user_id, $today]);
      }
    } else {
      $stmt = $pdo->prepare("DELETE FROM habit_logs WHERE habit_id = ? AND log_date = ?");
      $stmt->execute([$habit_id, $today]);
    }
    echo json_encode(['success' => true]);
    exit;
  }

  // ── DELETE: remove a habit and all its logs ──
  if ($method === 'DELETE') {
    $id = $_GET['id'] ?? 0;
    $pdo->prepare("DELETE FROM habit_logs WHERE habit_id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM student_habits WHERE id = ?")->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
  }

  http_response_code(400);
  echo json_encode(['error' => 'Unknown action.']);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
