<?php 
header ('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require 'db.php';



if ($_SERVER["REQUEST_METHOD"] == "POST") {
//collect input
$username = trim($_POST['username']);
$password = trim($_POST['password']);

//empty check
if (empty($username) || empty ($password) ){

echo json_encode(['success' => false, 'message' => 'invalid credentials']);
exit;
}
$user_retrieve = $pdo -> prepare("SELECT id, password_hash FROM users WHERE username = ?");

$user_retrieve->execute ([$username]);
$user = $user_retrieve -> fetch(PDO::FETCH_ASSOC);

if ($user == NULL){
    echo json_encode(['success' => false, 'message' => 'user does not exist']);
    exit;
}


if (password_verify($password, $user['password_hash'])) {
    echo json_encode(['success' => true, 'message' => 'Welcome!']);

} else {
    echo json_encode(['success' => false, 'message' => 'invalid credentials']);
}

}








?>