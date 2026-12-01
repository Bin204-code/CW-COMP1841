<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class ContactMessageRepository
{
    private $db;
    private $table = "contact_messages";

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY is_read ASC, id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?ContactMessage
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new ContactMessage($row) : null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} (sender_name, sender_email, subject, message) 
                VALUES (:sender_name, :sender_email, :subject, :message)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'sender_name'  => trim($data['sender_name']),
            'sender_email' => trim($data['sender_email']),
            'subject'      => trim($data['subject']),
            'message'      => trim($data['message'])
        ]);
    }

    public function markAsRead(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET is_read = 1 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function countUnread(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE is_read = 0")->fetchColumn();
    }
}
