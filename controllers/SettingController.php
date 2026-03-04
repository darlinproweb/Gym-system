<?php
class SettingController extends Controller
{
    public function __construct()
    {
        $this->settingModel = $this->model('Setting');
    }

    public function index()
    {
        $price = $this->settingModel->getSetting('monthly_price') ?? '30.00';
        $backupPath = $this->settingModel->getSetting('backup_path') ?? '';

        $whatsapp_enabled = $this->settingModel->getSetting('whatsapp_enabled') ?? '0';
        $whatsapp_api_url = $this->settingModel->getSetting('whatsapp_api_url') ?? 'https://api.ultramsg.com';
        $whatsapp_instance_id = $this->settingModel->getSetting('whatsapp_instance_id') ?? '';
        $whatsapp_token = $this->settingModel->getSetting('whatsapp_token') ?? '';
        $whatsapp_message = $this->settingModel->getSetting('whatsapp_message') ?? 'Hola {name}, te recordamos que tu membresía vence el {date}. ¡Esperamos verte pronto por el gimnasio!';

        $data = [
            'monthly_price' => $price,
            'backup_path' => $backupPath,
            'whatsapp_enabled' => $whatsapp_enabled,
            'whatsapp_api_url' => $whatsapp_api_url,
            'whatsapp_instance_id' => $whatsapp_instance_id,
            'whatsapp_token' => $whatsapp_token,
            'whatsapp_message' => $whatsapp_message
        ];
        $this->view('settings/index', $data);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $price = trim($_POST['monthly_price']);
            $backupPath = trim($_POST['backup_path'] ?? '');

            // WhatsApp settings
            $whatsapp_enabled = isset($_POST['whatsapp_enabled']) ? '1' : '0';
            $whatsapp_api_url = trim($_POST['whatsapp_api_url'] ?? 'https://api.ultramsg.com');
            $whatsapp_instance_id = trim($_POST['whatsapp_instance_id'] ?? '');
            $whatsapp_token = trim($_POST['whatsapp_token'] ?? '');
            $whatsapp_message = trim($_POST['whatsapp_message'] ?? '');

            if (!empty($price) && is_numeric($price)) {
                $this->settingModel->updateSetting('monthly_price', $price);
                $this->settingModel->updateSetting('backup_path', $backupPath);

                // Save WhatsApp settings
                // We attempt to update or insert if they don't exist
                $this->saveSetting('whatsapp_enabled', $whatsapp_enabled);
                $this->saveSetting('whatsapp_api_url', $whatsapp_api_url);
                $this->saveSetting('whatsapp_instance_id', $whatsapp_instance_id);
                $this->saveSetting('whatsapp_token', $whatsapp_token);
                $this->saveSetting('whatsapp_message', $whatsapp_message);

                $_SESSION['msg'] = 'Configuración actualizada exitosamente';
            }
            else {
                $_SESSION['msg'] = 'Error: Precio inválido';
            }
            $this->redirect('setting/index');
        }
        else {
            $this->redirect('setting/index');
        }
    }

    private function saveSetting($key, $value)
    {
        // Try to update, if it fails/returns false because it doesn't exist, we might need a method to insert.
        // Assuming updateSetting works if row exists, but we should make sure it creates it.
        // For simplicity, we'll try to update it. If setting doesn't exist in DB, this will need a raw insert.
        // Let's rely on SettingModel update logic which might already handle it or we update SettingModel.
        $exists = $this->settingModel->getSetting($key);
        if ($exists !== null) {
            $this->settingModel->updateSetting($key, $value);
        }
        else {
            // Need a createSetting method or raw SQL. We'll add createSetting to Setting.php.
            $this->settingModel->createSetting($key, $value);
        }
    }
}
