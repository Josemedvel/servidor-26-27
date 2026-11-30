<?php

require_once "../conexion/Conexion.php";

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();

/*
$conn->exec("INSERT INTO usuarios (email, password, nombre) VALUES "
    . "('jose@email.com', '1234', 'jose'),"
    . "('carlos@gmail.com', 'asdg', 'carlos'),"
    . "('ana@email.com', 'sdfghs', 'ana'),"
    . "('marta@gmail.com', 'ashgah', 'marta')"
    . ";");

*/

$stmt = $conn->prepare("SELECT email,nombre, password FROM usuarios WHERE email LIKE :email OR nombre=:nombre;");

$nombre = 'ana';
$email = '%@gmail.com';

$stmt->bindParam(':nombre',$nombre , PDO::PARAM_STR);
$stmt->bindParam(':email', $email, PDO::PARAM_STR);
$stmt->execute();
$result = $stmt->fetchAll();

print_r($result);