<?php
require 'db.php';

header ('Content-Type: application/json');

$user_retrieve = $pdo -> query("SELECT username, email FROM users");
$users = $user_retrieve -> fetchALL(PDO::FETCH_ASSOC);

echo json_encode($users);
?>