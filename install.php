<?php
// Script de instalación automática para XAMPP
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $step == 2) {
    $host = $_POST['db_host'];
    $user = $_POST['db_user'];
    $pass = $_POST['db_pass'];
    $name = $_POST['db_name'];

    try {
        // Conectar a MySQL como root (sin base de datos)
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Crear base de datos
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8 COLLATE utf8_general_ci");
        $pdo->exec("USE `$name`");

        // Leer y ejecutar backup SQL
        $sql = file_get_contents('database.sql');

        $queries = explode(';', $sql);
        foreach ($queries as $query) {
            $query = trim($query);
            if (!empty($query)) {
                $pdo->exec($query);
            }
        }

        // Actualizar contraseña del admin a la generada en este servidor
        $adminPass = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
        $stmt->execute([$adminPass]);

        // Actualizar archivo config/config.php
        $configFile = 'config/config.php';
        $configContent = file_get_contents($configFile);
        $configContent = preg_replace("/define\('DB_HOST',\s*'.*?'\);/", "define('DB_HOST', '$host');", $configContent);
        $configContent = preg_replace("/define\('DB_USER',\s*'.*?'\);/", "define('DB_USER', '$user');", $configContent);
        $configContent = preg_replace("/define\('DB_PASS',\s*'.*?'\);/", "define('DB_PASS', '$pass');", $configContent);
        $configContent = preg_replace("/define\('DB_NAME',\s*'.*?'\);/", "define('DB_NAME', '$name');", $configContent);
        file_put_contents($configFile, $configContent);

        $success = "El sistema se ha instalado correctamente.";
        $step = 3;

    // Opcional: eliminar el archivo de instalación por seguridad
    // unlink(__FILE__);

    }
    catch (PDOException $e) {
        $error = "Error al instalar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instalador GymPro</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h1 { color: #E63946; text-align: center; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #E63946; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; display: block; text-align: center; text-decoration: none; box-sizing: border-box; }
        .btn:hover { background: #d62828; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background: #fee; color: #c00; border: 1px solid #fcc; }
        .alert-success { background: #efe; color: #0c0; border: 1px solid #cfc; }
    </style>
</head>
<body>

<div class="card">
    <h1>Instalación GymPro</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php
endif; ?>
    
    <?php if ($step == 1): ?>
        <p>Bienvenido al instalador del Sistema GymPro. Asegúrate de tener XAMPP corriendo (Apache y MySQL).</p>
        <p>Los datos por defecto de XAMPP son: User = <strong>root</strong>, Password = <strong>(vacío)</strong>.</p>
        <br>
        <a href="?step=2" class="btn">Comenzar Instalación</a>
        
    <?php
elseif ($step == 2): ?>
        <form method="POST" action="?step=2">
            <div class="form-group">
                <label>Servidor MySQL</label>
                <input type="text" name="db_host" value="localhost" required>
            </div>
            <div class="form-group">
                <label>Usuario MySQL</label>
                <input type="text" name="db_user" value="root" required>
            </div>
            <div class="form-group">
                <label>Contraseña MySQL</label>
                <input type="password" name="db_pass" value="">
            </div>
            <div class="form-group">
                <label>Nombre de la Base de Datos</label>
                <input type="text" name="db_name" value="gym_system" required>
            </div>
            <button type="submit" class="btn">Instalar Base de Datos</button>
        </form>
        
    <?php
elseif ($step == 3): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <p><strong>Nota importante:</strong> Por seguridad, por favor elimina este archivo (`install.php`) de tu servidor.</p>
        <hr>
        <p><strong>Usuario administrador:</strong> admin</p>
        <p><strong>Contraseña administrador:</strong> admin123</p>
        <br>
        <a href="index.php" class="btn" style="background: #2a9d8f;">Ir al Sistema (Login)</a>
    <?php
endif; ?>
</div>

</body>
</html>
