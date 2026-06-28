<?php
ini_set('display_errors', 0);
error_reporting(0);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit;
}

session_start();
require 'db.php';

$action = $_GET['action'] ?? '';
$data   = json_decode(file_get_contents('php://input'), true);

try {

  if ($action === 'register') {
    if (empty($data['name']) || empty($data['email']) || empty($data['password']) || empty($data['role'])) {
      http_response_code(400);
      echo json_encode(['error' => 'All fields are required.']);
      exit;
    }

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$data['email']]);
    if ($check->fetch()) {
      http_response_code(409);
      echo json_encode(['error' => 'That email is already registered.']);
      exit;
    }

    $hash = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$data['name'], $data['email'], $hash, $data['role']]);

    echo json_encode(['success' => true]);
    exit;
  }

  if ($action === 'login') {
    if (empty($data['email']) || empty($data['password'])) {
      http_response_code(400);
      echo json_encode(['error' => 'Email and password are required.']);
      exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($data['password'], $user['password'])) {
      $_SESSION['user_id']   = $user['id'];
      $_SESSION['user_role'] = $user['role'];

      echo json_encode([
        'success' => true,
        'id'      => (int) $user['id'],
        'name'    => $user['name'],
        'role'    => $user['role']
      ]);
    } else {
      http_response_code(401);
      echo json_encode(['error' => 'Incorrect email or password.']);
    }
    exit;
  }

  http_response_code(400);
  echo json_encode(['error' => 'Unknown action.']);

} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
