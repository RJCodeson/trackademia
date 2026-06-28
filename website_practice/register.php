<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
require 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST"){
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];
$user_number = $_POST['user_number'];

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);
$existing = $check->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    echo json_encode(['success' => false, 'message' => 'User already exists']);
    exit;
}
$stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role, user_number) 
                        VALUES (:username, :email, :password_hash, :role, :user_number)");

$stmt->execute ([
    ':username' => $username,
    ':email' => $email, 
    ':password_hash' => $password_hash,
    ':role' => $role,
    ':user_number' => $user_number,
]);
 


echo json_encode(['success' => true, 'message' => 'User registered successfully']);


}



?>