<?php
require_once 'Conexion.php';

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();

$sql = "DELETE FROM usuarios WHERE id=1;";
try{
    $numBorrados = $conn->exec($sql);
    if($numBorrados){
        echo "Se han borrado ($numBorrados) filas";
    }else{
        echo "No se han borrado filas";
    }
} catch (PDOException $pex) {
    echo "Error de borrado";
}catch (Exception $ex){
    echo "Error de otro tipo";
}
