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
        <form method="post" action="proc_registro.php">
            <p>Nombre: <input type="text" name="name" required></p>
            <p>Email: <input type="email" name="email" required></p>
            <p>Contraseña: <input type="password" name="password[]" required></p>
            <p>Repite la contraseña: <input type="password" name="password[]" required></p>
            <input type="submit">
        </form>
    </body>
</html>


