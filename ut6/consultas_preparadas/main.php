<?php
require_once "../conexion/Conexion.php";

$conn = Conexion::getInstance();
$stmt = $conn->getConnection()->prepare("SELECT nombre FROM usuarios WHERE id=?;");
$id = 1;
$stmt->execute([$id]);
$result = $stmt->fetch();

print_r($result);