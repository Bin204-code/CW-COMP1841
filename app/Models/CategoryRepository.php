<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class CategoryRepository
{
    private $db;
    private $table = "categories";

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll(): array
    {
        $sql = "SELECT c.*, COUNT(r.id) as recipe_count 
                FROM {$this->table} c
                LEFT JOIN recipes r ON c.id = r.category_id
                GROUP BY c.id
                ORDER BY c.name ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?Category
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Category($row) : null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} (name, description, badge_color) 
                VALUES (:name, :description, :badge_color)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name'        => trim($data['name']),
            'description' => trim($data['description'] ?? ''),
            'badge_color' => trim($data['badge_color'] ?? 'primary')
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET name = :name, description = :description, badge_color = :badge_color 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'          => $id,
            'name'        => trim($data['name']),
            'description' => trim($data['description'] ?? ''),
            'badge_color' => trim($data['badge_color'] ?? 'primary')
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function countTotal(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
