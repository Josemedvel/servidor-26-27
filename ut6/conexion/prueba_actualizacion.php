<?php
require_once 'Conexion.php';

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();
$sql = "UPDATE usuarios SET email='jose@gmail.com' WHERE email='jose@admin.com';";
try{
    $numAct = $conn->exec($sql);
    echo "(" . ($numAct ? $numAct : 0) . " ) filas actualizadas";
} catch (PDOException $pex) {
    echo "Error de actualización" . PHP_EOL;
    echo $pex->getMessage();
} catch (Exception $ex){
    echo "Error de otro tipo";
}