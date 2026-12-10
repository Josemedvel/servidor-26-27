<?php
session_start();
if($_SERVER["REQUEST_METHOD"] !== "GET"){
    http_response_code(405);
    header("Allow: GET");
    exit;
}
if(!isset($_SESSION["id"],$_SESSION["name"], $_SESSION["email"])){
    $_SESSION["error"][] = "La sesión ha caducado, inicia sesión de nuevo";
    header("Location: formulario_login.php");
    exit;
}
$email = $_SESSION["email"];
$name = $_SESSION["name"];
$id = $_SESSION["id"];
?>

<html>
    <head>
        <title>title</title>
    </head>
    <body>
        <h1>Mi perfil</h1>
        <hr>
        <ul>
            <li>Nombre:<?=$name?></li>
            <li>Email:<?=$email?></li>
        </ul>

    </body>
</html>
