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

try {

  if ($method === 'GET') {
    $user_id = $_GET['user_id'] ?? 0;
    if (!$user_id) {
      http_response_code(400); echo json_encode(['error' => 'user_id required']); exit;
    }
    $stmt = $pdo->prepare("
      SELECT id, course_name, assignment_name, type, score, max_score,
             ROUND(score / max_score * 100, 1) AS pct,
             grade_date, notes, created_at
      FROM student_grades
      WHERE user_id = ?
      ORDER BY grade_date ASC, created_at ASC
    ");
    $stmt->execute([$user_id]);
    echo json_encode($stmt->fetchAll());
    exit;
  }

  if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $required = ['user_id','course_name','assignment_name','type','score','max_score','grade_date'];
    foreach ($required as $f) {
      if (!isset($data[$f]) || $data[$f] === '') {
        http_response_code(400); echo json_encode(['error' => "Field '$f' is required."]); exit;
      }
    }
    $stmt = $pdo->prepare("
      INSERT INTO student_grades
        (user_id, course_name, assignment_name, type, score, max_score, grade_date, notes)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
      $data['user_id'], trim($data['course_name']), trim($data['assignment_name']),
      $data['type'], $data['score'], $data['max_score'], $data['grade_date'], $data['notes'] ?? ''
    ]);
    echo json_encode(['success' => true, 'id' => (int)$pdo->lastInsertId()]);
    exit;
  }

  if ($method === 'DELETE') {
    $id      = $_GET['id']      ?? 0;
    $user_id = $_GET['user_id'] ?? 0;
    if (!$id || !$user_id) {
      http_response_code(400); echo json_encode(['error' => 'id and user_id required']); exit;
    }
    $stmt = $pdo->prepare("DELETE FROM student_grades WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    echo json_encode(['success' => true]);
    exit;
  }

  http_response_code(405);
  echo json_encode(['error' => 'Method not allowed.']);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
