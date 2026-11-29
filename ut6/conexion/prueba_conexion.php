<?php
require_once "Conexion.php";

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();

$results = $conn->query("SELECT * FROM usuarios;");
foreach($results as $r){
    print_r($r);
    echo "<br>";
}
