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

  // ── GET ──────────────────────────────────────────────────

  if ($method === 'GET' && $action === 'classes') {
    $user_id = $_GET['user_id'] ?? 0;
    $stmt = $pdo->prepare("SELECT * FROM professor_classes WHERE user_id = ? ORDER BY class_name ASC");
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll());
    exit;
  }

  if ($method === 'GET' && $action === 'students') {
    $class_id = $_GET['class_id'] ?? 0;
    $stmt = $pdo->prepare("SELECT * FROM professor_students WHERE class_id = ? ORDER BY student_name ASC");
    $stmt->execute([$class_id]);
    echo json_encode($stmt->fetchAll());
    exit;
  }

  if ($method === 'GET' && $action === 'grades') {
    $student_id = $_GET['student_id'] ?? 0;
    $stmt = $pdo->prepare("
      SELECT id, assignment_name, type, score, max_score,
             ROUND(score / max_score * 100, 1) AS pct,
             grade_date, notes
      FROM professor_grades
      WHERE student_id = ?
      ORDER BY grade_date ASC
    ");
    $stmt->execute([$student_id]);
    echo json_encode($stmt->fetchAll());
    exit;
  }

  if ($method === 'GET' && $action === 'analytics') {
    $class_id = $_GET['class_id'] ?? 0;

    $sStmt = $pdo->prepare("SELECT * FROM professor_students WHERE class_id = ? ORDER BY student_name ASC");
    $sStmt->execute([$class_id]);
    $students = $sStmt->fetchAll();

    foreach ($students as &$student) {
      $gStmt = $pdo->prepare("
        SELECT assignment_name, type, score, max_score,
               ROUND(score / max_score * 100, 1) AS pct, grade_date
        FROM professor_grades WHERE student_id = ? ORDER BY grade_date ASC
      ");
      $gStmt->execute([$student['id']]);
      $grades = $gStmt->fetchAll();
      $student['grades'] = $grades;
      $pcts = array_column($grades, 'pct');
      $student['avg']    = count($pcts) ? round(array_sum($pcts) / count($pcts), 1) : null;
      $student['scores'] = array_map('floatval', $pcts);
      $student['count']  = count($grades);
    }

    $aStmt = $pdo->prepare("
      SELECT
        ROUND(AVG(g.score / g.max_score * 100), 1) AS avg,
        ROUND(MAX(g.score / g.max_score * 100), 1) AS highest,
        ROUND(MIN(g.score / g.max_score * 100), 1) AS lowest,
        COUNT(DISTINCT g.student_id) AS student_count,
        SUM(CASE WHEN (g.score/g.max_score*100) >= 90 THEN 1 ELSE 0 END) AS grade_a,
        SUM(CASE WHEN (g.score/g.max_score*100) >= 80 AND (g.score/g.max_score*100) < 90 THEN 1 ELSE 0 END) AS grade_b,
        SUM(CASE WHEN (g.score/g.max_score*100) >= 70 AND (g.score/g.max_score*100) < 80 THEN 1 ELSE 0 END) AS grade_c,
        SUM(CASE WHEN (g.score/g.max_score*100) < 70 THEN 1 ELSE 0 END) AS grade_f
      FROM professor_grades g
      JOIN professor_students s ON g.student_id = s.id
      WHERE s.class_id = ?
    ");
    $aStmt->execute([$class_id]);
    $stats = $aStmt->fetch();

    echo json_encode(['stats' => $stats, 'students' => $students]);
    exit;
  }

  // ── POST ─────────────────────────────────────────────────

  if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if ($action === 'create_class') {
      if (empty($data['class_name']) || empty($data['user_id'])) {
        http_response_code(400); echo json_encode(['error' => 'class_name and user_id required']); exit;
      }
      $stmt = $pdo->prepare("INSERT INTO professor_classes (user_id, class_name, class_code) VALUES (?, ?, ?)");
      $stmt->execute([$data['user_id'], trim($data['class_name']), trim($data['class_code'] ?? '')]);
      echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
      exit;
    }

    if ($action === 'add_student') {
      if (empty($data['class_id']) || empty($data['student_name'])) {
        http_response_code(400); echo json_encode(['error' => 'class_id and student_name required']); exit;
      }
      $stmt = $pdo->prepare("INSERT INTO professor_students (class_id, student_name) VALUES (?, ?)");
      $stmt->execute([$data['class_id'], trim($data['student_name'])]);
      echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
      exit;
    }

    if ($action === 'add_grade') {
      $required = ['student_id','assignment_name','type','score','max_score','grade_date'];
      foreach ($required as $f) {
        if (!isset($data[$f]) || $data[$f] === '') {
          http_response_code(400); echo json_encode(['error' => "Field '$f' is required."]); exit;
        }
      }
      $stmt = $pdo->prepare("
        INSERT INTO professor_grades (student_id, assignment_name, type, score, max_score, grade_date, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?)
      ");
      $stmt->execute([
        $data['student_id'], trim($data['assignment_name']), $data['type'],
        $data['score'], $data['max_score'], $data['grade_date'], $data['notes'] ?? ''
      ]);
      echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
      exit;
    }
  }

  // ── DELETE ────────────────────────────────────────────────

  if ($method === 'DELETE') {
    if ($action === 'delete_grade') {
      $stmt = $pdo->prepare("DELETE FROM professor_grades WHERE id = ?");
      $stmt->execute([$_GET['id'] ?? 0]);
      echo json_encode(['success' => true]); exit;
    }
    if ($action === 'delete_student') {
      $id = $_GET['id'] ?? 0;
      $pdo->prepare("DELETE FROM professor_grades WHERE student_id = ?")->execute([$id]);
      $pdo->prepare("DELETE FROM professor_students WHERE id = ?")->execute([$id]);
      echo json_encode(['success' => true]); exit;
    }
    if ($action === 'delete_class') {
      $id = $_GET['id'] ?? 0;
      $rows = $pdo->prepare("SELECT id FROM professor_students WHERE class_id = ?");
      $rows->execute([$id]);
      foreach ($rows->fetchAll() as $s) {
        $pdo->prepare("DELETE FROM professor_grades WHERE student_id = ?")->execute([$s['id']]);
      }
      $pdo->prepare("DELETE FROM professor_students WHERE class_id = ?")->execute([$id]);
      $pdo->prepare("DELETE FROM professor_classes WHERE id = ?")->execute([$id]);
      echo json_encode(['success' => true]); exit;
    }
  }

  http_response_code(400);
  echo json_encode(['error' => 'Unknown action or method.']);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
