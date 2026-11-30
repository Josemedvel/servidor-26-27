<?php
require_once "../conexion/Conexion.php";

$conn = Conexion::getInstance();
$stmt = $conn->getConnection()->prepare("SELECT email FROM usuarios WHERE id=?;");
$id = 2;
$stmt->execute([$id]); // se rellenan en orden de izq a der
$result = $stmt->fetch();

print_r($result);