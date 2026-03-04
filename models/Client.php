<?php
class Client
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getClients()
    {
        $this->db->query('SELECT * FROM clients ORDER BY name ASC');
        return $this->db->resultSet();
    }

    public function getClientById($id)
    {
        $this->db->query('SELECT * FROM clients WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addClient($data)
    {
        $this->db->query('INSERT INTO clients (name, phone, age, join_date, photo) VALUES (:name, :phone, :age, :join_date, :photo)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':age', $data['age']);
        $this->db->bind(':join_date', $data['join_date']);
        $this->db->bind(':photo', $data['photo']);

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function updateClient($data)
    {
        $this->db->query('UPDATE clients SET name = :name, phone = :phone, age = :age, photo = :photo WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':age', $data['age']);
        $this->db->bind(':photo', $data['photo']);

        return $this->db->execute();
    }

    public function deleteClient($id)
    {
        $this->db->query('DELETE FROM clients WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function updateMembership($id, $newDate)
    {
        $this->db->query('UPDATE clients SET membership_end = :membership_end WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':membership_end', $newDate);
        return $this->db->execute();
    }

    public function getClientsForNotification()
    {
        // Select clients expiring within 3 days, or already expired (up to 7 days), and not notified today
        $this->db->query('
            SELECT * FROM clients 
            WHERE phone IS NOT NULL AND phone != "" 
              AND membership_end >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
              AND membership_end <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)
              AND (last_notification_date IS NULL OR last_notification_date < CURDATE())
        ');
        return $this->db->resultSet();
    }

    public function updateNotificationDate($id)
    {
        $this->db->query('UPDATE clients SET last_notification_date = CURDATE() WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Estadísticas para dashboard
    public function countActiveClients()
    {
        $this->db->query('SELECT COUNT(*) as count FROM clients WHERE membership_end >= CURDATE()');
        return $this->db->single()->count;
    }

    public function countExpiringSoonClients()
    {
        $this->db->query('SELECT COUNT(*) as count FROM clients WHERE membership_end >= CURDATE() AND membership_end <= DATE_ADD(CURDATE(), INTERVAL 3 DAY)');
        return $this->db->single()->count;
    }

    public function countExpiredClients()
    {
        $this->db->query('SELECT COUNT(*) as count FROM clients WHERE membership_end < CURDATE()');
        return $this->db->single()->count;
    }
}
