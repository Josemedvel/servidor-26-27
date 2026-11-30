<?php
require_once 'Conexion.php';

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();
$sql = "SELECT * FROM usuarios;";
try{
    $stmt = $conn->query($sql);
    $resultado = $stmt->fetchAll();
    foreach($resultado as $registro){
        echo $registro['email']. "       " .$registro['password'];
    }
} catch (PDOException $pex) {
    echo "Error de actualización" . PHP_EOL;
    echo $pex->getMessage();
} catch (Exception $ex){
    echo "Error de otro tipo";
}