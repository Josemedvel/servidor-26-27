<?php
require_once 'Conexion.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    header("Allow: GET");
    exit;
}
if (!isset($_SESSION["id"], $_SESSION["name"], $_SESSION["email"])) {
    $_SESSION["error"][] = "La sesión ha caducado, vuelve a iniciar sesión";
    header("Location: formulario_login.php");
    exit;
}
$id = $_SESSION["id"];
$name = $_SESSION["name"];
$email = $_SESSION["email"];

$sql = "SELECT * FROM notas WHERE user_id=:id";

$pdo = Conexion::getInstance();
$conn = $pdo->getConnection();

$stmt = $conn->prepare($sql);
?>
<html>
    <head>
        <title>title</title>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">  
    </head>
    <body>
        <?php
        try {
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $res = $stmt->execute();
            if (!$res) {
                $_SESSION["error"][] = "Error al recuperar la información";
                echo "Error al recuperar la información, inténtalo de nuevo más tarde";
                exit;
            } else {
                $notas = $stmt->fetchAll();
                if (count($notas) !== 0) {
                    require_once 'listaNotas.php';
                }else{
                    echo "Aún no hay notas";
                }
            }
        } catch (Exception $ex) {
            echo $ex;
        }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    </body>
</html>

