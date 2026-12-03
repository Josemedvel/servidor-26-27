<?php
require_once 'Conexion.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit;
}
if (!isset($_POST["email"], $_POST["password"]) || htmlspecialchars(trim($_POST["email"])) === "" || htmlspecialchars(trim($_POST["password"])) === ""
) {
    $_SESSION["error"][] = "Los campos no pueden estar vacíos";
    header("Location: formulario_login.php");
    exit;
}
$email = htmlspecialchars(trim($_POST["email"]));
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $_SESSION["error"][] = "El email no tiene formato de email";
}
$password = htmlspecialchars(trim($_POST["password"]));

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();

$sql = "SELECT id, email, name, password FROM usuarios WHERE email=:email;";
$stmt = $conn->prepare($sql);
try {
    $res = $stmt->execute([
        ":email" => $email,
    ]);
    if (!$res) {
        $_SESSION["error"][] = "Error al iniciar sesión, vuelve a intentarlo";
        header("Location: formulario_login.php");
        exit;
    }
    //print_r($_POST);
    $res = $stmt->fetch();
    if($res){
        //print_r($res);
        if(password_verify($password, $res["password"])){
            session_regenerate_id();
            $_SESSION["id"] = $res["id"];
            $_SESSION["name"] = $res["name"];
            $_SESSION["email"] = $res["email"];
            header("Location: perfil.php");
            exit;
        }else{
            $_SESSION["error"][] = "Error al iniciar sesión, revisa la contraseña y/o el email";
            header("Location: formulario_login.php");
            exit;
        }
    }else{
        $_SESSION["error"][] = "Error al iniciar sesión, revisa la contraseña y/o el email";
        header("Location: formulario_login.php");
        exit;
    }
} catch (Exception $ex) {
    $_SESSION["error"][] = "Error al iniciar sesión, vuelve a intentarlo";
    header("Location: formulario_login.php");
    exit;
}
