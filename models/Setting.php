<?php
class Setting
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getSetting($key)
    {
        $this->db->query('SELECT setting_value FROM settings WHERE setting_key = :key');
        $this->db->bind(':key', $key);
        $result = $this->db->single();
        return $result ? $result->setting_value : null;
    }

    public function updateSetting($key, $value)
    {
        $this->db->query('UPDATE settings SET setting_value = :value WHERE setting_key = :key');
        $this->db->bind(':key', $key);
        $this->db->bind(':value', $value);
        return $this->db->execute();
    }

    public function createSetting($key, $value)
    {
        $this->db->query('INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)');
        $this->db->bind(':key', $key);
        $this->db->bind(':value', $value);
        return $this->db->execute();
    }
}
