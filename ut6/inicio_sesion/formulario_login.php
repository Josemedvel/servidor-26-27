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
        require_once 'mostrar_errores.php';
        ?>
        <form method="post" action="proc_login.php">
            <p>Email: <input type="email" name="email" required></p>
            <p>Contraseña: <input type="password" name="password" required></p>
            <input type="submit" value="Inicio Sesión">
        </form>
        <p>Si no tienes cuenta, tendrás que <a href="formulario_registro.php">registrarte primero</a></p>
    </body>
</html>