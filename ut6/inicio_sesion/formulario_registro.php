<?php
session_start();
?>
<html>
    <head>
        <title>title</title>
        <link rel="stylesheet" href="estilo.css">
    </head>
    <body>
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

        ?>
        <form method="post" action="proc_registro.php">
            <p>Nombre: <input type="text" name="name" required></p>
            <p>Email: <input type="email" name="email" required></p>
            <p>Contraseña: <input type="password" name="password[]" required></p>
            <p>Repite la contraseña: <input type="password" name="password[]" required></p>
            <input type="submit">
        </form>
    </body>
</html>


