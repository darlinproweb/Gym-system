<?php
$host = '127.0.0.1';
$user = 'root';
$pass = ''; // Default XAMPP has no password
$dbname = 'gym_system';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Add column if not exists
    try {
        $pdo->exec("ALTER TABLE clients ADD COLUMN last_notification_date DATE DEFAULT NULL");
        echo "Column last_notification_date added.\n";
    }
    catch (Exception $e) {
        echo "Notice (Column): " . $e->getMessage() . "\n";
    }

    // Add settings if not exists
    $settings = [
        'whatsapp_enabled' => '0',
        'whatsapp_api_url' => 'https://api.ultramsg.com',
        'whatsapp_instance_id' => '',
        'whatsapp_token' => '',
        'whatsapp_message' => 'Hola {name}, te recordamos que tu membresía vence el {date}. ¡Esperamos verte pronto por el gimnasio!'
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (:key, :val)");
    foreach ($settings as $key => $val) {
        $stmt->execute([':key' => $key, ':val' => $val]);
    }
    echo "Settings added.\n";
}
catch (Exception $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
}
