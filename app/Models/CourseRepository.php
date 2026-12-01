<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class CourseRepository
{
    private $db;
    private $table = "courses";

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll(): array
    {
        $sql = "SELECT cs.*, COUNT(r.id) as recipe_count 
                FROM {$this->table} cs
                LEFT JOIN recipes r ON cs.id = r.course_id
                GROUP BY cs.id
                ORDER BY cs.course_name ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?Course
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Course($row) : null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO {$this->table} (course_name, description) 
                VALUES (:course_name, :description)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'course_name' => trim($data['course_name']),
            'description' => trim($data['description'] ?? '')
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET course_name = :course_name, description = :description 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'          => $id,
            'course_name' => trim($data['course_name']),
            'description' => trim($data['description'] ?? '')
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
