<?php
require_once 'Conexion.php';
session_start();
if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    header('Allow: POST');
    exit;
}

$name = "";
$email = "";
$password = "";

if(!isset($_POST["name"], $_POST["email"], $_POST["password"])){
    $_SESSION["error"][] = "Hay campos vacíos";
}else{
    if(mb_strlen(htmlspecialchars(trim($_POST["name"]))) >= 3){
        $name = htmlspecialchars(trim($_POST["name"]));
    }else{
        $_SESSION["error"][] = "El nombre debe tener al menos 3 caracteres";
    }
    if(!is_array($_POST["password"]) || count($_POST["password"]) != 2){
        $_SESSION["error"][] = "Falta alguna de las contraseñas";
    }else{
        if($_POST["password"][0] !== $_POST["password"][1]){
            $_SESSION["error"][] = "Las contraseñas no coinciden";
        }else{
            if(mb_strlen(trim($_POST["password"][0])) >= 8 ) {
                $password = trim($_POST["password"][0]);
            }else{
                $_SESSION["error"][] = "Las contraseña debe tener al menos 8 caracteres";
            }
        }
    }
    if(filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)){
        $email = strtolower(trim($_POST["email"]));
    }else{
        $_SESSION["error"][] = "El formato de email no se respeta";
    }
}
if(isset($_SESSION["error"])){
    header("Location: formulario_registro.php");
    exit;
}
// libres de errores de formulario

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();

$password = password_hash($password, PASSWORD_DEFAULT);

try{
    $sql = "INSERT INTO usuarios (name, email, password) VALUES (?,?,?);";
    $stmt = $conn->prepare($sql);
    $res = $stmt->execute([
        $name,
        $email,
        $password
    ]);
    if(!$res){
        $_SESSION["error"][] = 'Error al registrar';
    }
    $id = $conn->lastInsertId();
    session_regenerate_id();
    $_SESSION["email"] = $email;
    $_SESSION["id"] = $id;
    $_SESSION["name"] = $name;
} catch (PDOException $ex) {
    $_SESSION["error"][] = "Correo ya registrado";
}


header("Location: perfil.php");
exit;
