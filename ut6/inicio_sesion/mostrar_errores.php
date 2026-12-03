<?php
$errores = [];
if(isset($_SESSION["error"])){
    $errores = $_SESSION["error"];
    unset($_SESSION["error"]);
}
if(count($errores) != 0){
    echo "<div id='errores'>";
    foreach($errores as $error){
        echo "$error<br>";
    }
    echo "</div>";
}
