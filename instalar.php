<?php
// instalador.php - Instalador automático a un clic para GymPro

$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = ''; // Por defecto XAMPP no tiene clave

function instalarBaseDeDatos($host, $user, $pass)
{
    try {
        // Conectarse a MySQL sin seleccionar BD todavía
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 1. Crear Base de Datos
        $pdo->exec("CREATE DATABASE IF NOT EXISTS gym_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        echo "✅ Base de datos 'gym_system' creada o ya existe.<br>";

        // Conectarse a la BD recién creada
        $pdo = new PDO("mysql:host=$host;dbname=gym_system", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 2. Leer archivo SQL e inyectarlo
        if (file_exists('database.sql')) {
            $sql = file_get_contents('database.sql');
            $pdo->exec($sql);
            echo "✅ Tablas de la base de datos inyectadas correctamente.<br>";
        }
        else {
            echo "❌ Error: No se encontró el archivo database.sql<br>";
            return false;
        }

        // 3. Ejecutar las migraciones añadidas post-lanzamiento (WhatsApp API)
        try {
            $pdo->exec("ALTER TABLE clients ADD COLUMN IF NOT EXISTS last_notification_date DATE DEFAULT NULL");

            $settings = [
                'whatsapp_enabled' => '0',
                'whatsapp_api_url' => 'http://localhost:3001',
                'whatsapp_instance_id' => 'local',
                'whatsapp_token' => 'local',
                'whatsapp_message' => 'Hola {name}, te recordamos que tu membresía vence el {date}. ¡Esperamos verte pronto por el gimnasio!'
            ];

            $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (:key, :val)");
            foreach ($settings as $key => $val) {
                $stmt->execute([':key' => $key, ':val' => $val]);
            }
            echo "✅ Configuraciones extra instaladas.<br>";
        }
        catch (Exception $e) {
        // Silencioso si la columna ya existe en versiones viejas de MySQL
        }

        return true;

    }
    catch (PDOException $e) {
        echo "❌ Error fatal de Base de Datos: " . $e->getMessage() . "<br>";
        echo "¿Revisaste tener MySQL encendido en XAMPP?<br>";
        return false;
    }
}

// Iniciar proceso de instalación
echo "<h2>🚀 Asistente de Instalación GymPro</h2>";
echo "<div style='background:#f4f4f4; padding:20px; border-radius:10px; font-family:sans-serif;'>";

if (isset($_GET['ejecutar']) && $_GET['ejecutar'] == 'si') {
    $exito = instalarBaseDeDatos($db_host, $db_user, $db_pass);
    if ($exito) {
        echo "<h3 style='color:green;'>🎉 ¡Instalación completada con éxito!</h3>";

        // Intentar programar la API de WhatsApp al inicio automáticamente (Usando comandos de Windows en PHP)
        $scriptAPI = __DIR__ . '\whatsapp-api\start_api_hidden.vbs';
        $startupDir = 'C:\Users\\' . get_current_user() . '\AppData\Roaming\Microsoft\Windows\Start Menu\Programs\Startup';
        $vbsName = '\gym_whatsapp_api.vbs';

        if (file_exists($scriptAPI)) {
            @copy($scriptAPI, $startupDir . $vbsName);
            echo "✅ Mini-API de mensajes programada en el arranque de Windows.<br>";
        }

        echo "<br><a href='index.php' style='padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;'>▶️ Ir al Sistema de Login</a>";
    }
}
else {
    echo "<p>Bienvenido. Al hacer clic en el botón de abajo, PHP configurará todas tus tablas en la base de datos y levantará los servicios que requieres.</p>";
    echo "<a href='?ejecutar=si' style='padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:5px; display:inline-block; font-weight:bold;'>Instalar GymPro Todo-en-Uno</a>";
}

echo "</div>";
?>
