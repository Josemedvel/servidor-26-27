<?php
require_once 'Conexion.php';
if(!isset($_POST["email"], $_POST["password"])){
    header("Location: login.php");
    exit;
}

$email = trim($_POST["email"]);
$password = trim($_POST["password"]);

$conn = Conexion::getInstance();
$sql = "SELECT email, password FROM usuarios WHERE email=? AND password=?;";

$stmt = $conn->getConnection()->prepare($sql);
$stmt->execute([$email, $password]);
$result = $stmt->fetch();

var_dump($result);
