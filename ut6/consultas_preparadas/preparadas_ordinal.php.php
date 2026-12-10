<?php
require_once "../conexion/Conexion.php";

$conn = Conexion::getInstance();
$stmt = $conn->getConnection()->prepare("SELECT email FROM usuarios WHERE id=?;");
for($i = 0; $i < 10; $i++){
    $stmt->execute([$i]); // se rellenan en orden de izq a der
    $result = $stmt->fetch();
    if($result){
        print_r($result);
    }
    echo "<br>";
}


