<?php
require_once 'Conexion.php';

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();
try{
    $res = $conn->exec("INSERT INTO usuarios (email, password) VALUES "
        . "('jose@admin.com', '1234'),"
        . "('rober@agencia.es','2345')"
        . ";");
    if($res){
        echo "Se han insertado $res filas";
    }
    else{
        echo "No se ha insertado ningúna fila";
    }
} catch (PDOException $pex) {
    echo $pex->getCode() . PHP_EOL;
    echo $pex;
} catch (Exception $ex){
    echo $ex;
}
