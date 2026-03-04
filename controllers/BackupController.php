<?php
class BackupController extends Controller
{
    public function __construct()
    {
        // Require admin privileges if roles are implemented
        $this->settingModel = $this->model('Setting');
    }

    public function index()
    {
        $backupDir = 'backups/';
        $backups = [];

        if (is_dir($backupDir)) {
            $files = scandir($backupDir);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                    $backups[] = [
                        'name' => $file,
                        'size' => round(filesize($backupDir . $file) / 1024, 2) . ' KB',
                        'date' => date('d M, Y H:i:s', filemtime($backupDir . $file))
                    ];
                }
            }
        }

        // Sort newest first
        usort($backups, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        $data = ['backups' => $backups];
        $this->view('settings/backup', $data);
    }

    public function create()
    {
        $host = DB_HOST;
        $user = DB_USER;
        $pass = DB_PASS;
        $name = DB_NAME;

        $backupDir = 'backups/';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0777, true);
        }

        $date = date('Y-m-d_H-i-s');
        $filename = "backup_gym_$date.sql";
        $filePath = $backupDir . $filename;

        // Using mysqldump directly since we are on XAMPP 
        // Note: mysqldump must be in the system PATH or xampp/mysql/bin
        $mysqldumpPath = 'C:\\xampp\\mysql\\bin\\mysqldump.exe'; // Default XAMPP path
        if (!file_exists($mysqldumpPath)) {
            $mysqldumpPath = 'mysqldump'; // Fallback to system path
        }

        $command = "$mysqldumpPath --opt -h $host -u $user " . ($pass ? "-p$pass " : "") . "$name > $filePath";

        exec($command, $output, $returnVar);

        if ($returnVar === 0) {
            $_SESSION['msg'] = 'BackUp generado exitosamente: ' . $filename;

            // Si el usuario configuró una ruta en la nube (Drive/OneDrive), copiar el archivo ahí
            $backupPath = $this->settingModel->getSetting('backup_path');
            if (!empty($backupPath)) {
                $backupPath = rtrim($backupPath, '/\\') . DIRECTORY_SEPARATOR;
                if (is_dir($backupPath)) {
                    $cloudFilePath = $backupPath . $filename;
                    if (copy($filePath, $cloudFilePath)) {
                        $_SESSION['msg'] .= ' y guardado automáticamente en la nube.';
                    }
                    else {
                        $_SESSION['msg'] .= ' (No se pudo copiar a la ruta en la Nube. Revisa los permisos).';
                    }
                }
                else {
                    $_SESSION['msg'] .= ' (Aviso: La ruta para la Nube establecida en configuración no existe).';
                }
            }
        }
        else {
            $_SESSION['msg'] = 'Error al generar BackUp. Asegúrese de que mysqldump esté disponible.';
        }

        $this->redirect('backup/index');
    }

    public function download($filename)
    {
        $file = 'backups/' . basename($filename);

        if (file_exists($file)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($file) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));
            flush(); // Flush system output buffer
            readfile($file);
            exit;
        }
        else {
            die("El archivo de backup no existe.");
        }
    }

    public function delete($filename)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $file = 'backups/' . basename($filename);
            if (file_exists($file)) {
                unlink($file);
                $_SESSION['msg'] = 'BackUp eliminado exitosamente.';
            }
            $this->redirect('backup/index');
        }
    }
}
