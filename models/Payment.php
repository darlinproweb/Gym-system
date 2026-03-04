<?php
class Payment
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPayments()
    {
        $this->db->query('SELECT p.*, c.name as client_name FROM payments p JOIN clients c ON p.client_id = c.id ORDER BY p.payment_date DESC');
        return $this->db->resultSet();
    }

    public function getPaymentsByClient($client_id)
    {
        $this->db->query('SELECT * FROM payments WHERE client_id = :client_id ORDER BY payment_date DESC');
        $this->db->bind(':client_id', $client_id);
        return $this->db->resultSet();
    }

    public function addPayment($data)
    {
        $this->db->query('INSERT INTO payments (client_id, amount, payment_date, method, note) VALUES (:client_id, :amount, :payment_date, :method, :note)');
        $this->db->bind(':client_id', $data['client_id']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':payment_date', $data['payment_date']);
        $this->db->bind(':method', $data['method']);
        $this->db->bind(':note', $data['note']);

        return $this->db->execute();
    }

    public function getCurrentMonthIncome()
    {
        $this->db->query('SELECT SUM(amount) as total FROM payments WHERE MONTH(payment_date) = MONTH(CURDATE()) AND YEAR(payment_date) = YEAR(CURDATE())');
        return $this->db->single()->total;
    }

    public function getRecentPayments($limit = 5)
    {
        $this->db->query('SELECT p.*, c.name as client_name FROM payments p JOIN clients c ON p.client_id = c.id ORDER BY p.id DESC LIMIT :limit');
        $this->db->bind(':limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
