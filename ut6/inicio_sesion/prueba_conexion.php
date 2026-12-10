<?php
require_once __DIR__ . '/../conexion/Conexion.php';

$mensaje = '';
$usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($usuario) || !is_string($password) || $usuario === '') {
        $usuario = '';
        $mensaje = 'Introduce un usuario y una contraseña válidos.';
    } else {
        try {
            $conexion = Conexion::getInstance('127.0.0.1', $usuario, $password, 'inicio_sesion', 3307);
            $resultado = $conexion->getConnection()
                ->query('SELECT DATABASE() AS base_datos, VERSION() AS version')
                ->fetch();
            $mensaje = 'Conexión correcta. Base de datos: ' . $resultado['base_datos']
                . '. Versión de MySQL: ' . $resultado['version'];
        } catch (PDOException $e) {
            $mensaje = 'Error de conexión: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Prueba de conexión MySQL</title>
</head>
<body>
    <h1>Prueba de conexión a inicio_sesion</h1>
    <p>Introduce MYSQL_USER y MYSQL_PASSWORD del archivo .env.</p>
    <form method="post">
        <p>
            <label>Usuario:
                <input name="usuario" value="<?= htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8') ?>" required>
            </label>
        </p>
        <p>
            <label>Contraseña:
                <input type="password" name="password" required>
            </label>
        </p>
        <button type="submit">Comprobar conexión</button>
    </form>
    <?php if ($mensaje !== ''): ?>
        <p><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</body>
</html>
