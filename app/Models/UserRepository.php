<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class UserRepository
{
    private $db;
    private $table = "users";

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function getAll(): array
    {
        $sql = "SELECT u.*, COUNT(r.id) as recipe_count 
                FROM {$this->table} u
                LEFT JOIN recipes r ON u.id = r.user_id
                GROUP BY u.id
                ORDER BY u.id ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new User($row) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email");
        $stmt->execute(['email' => trim($email)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new User($row) : null;
    }

    /**
     * Pre-check username existence to prevent unhandled duplicate key exceptions (Fixes Defect D2)
     */
    public function findByUsername(string $username): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE user_name = :user_name");
        $stmt->execute(['user_name' => trim($username)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new User($row) : null;
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} 
                (full_name, user_name, email, password, profile_image, chef_title, phone, bio, role)
                VALUES 
                (:full_name, :user_name, :email, :password, :profile_image, :chef_title, :phone, :bio, :role)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'full_name'     => trim($data['full_name']),
            'user_name'     => trim($data['user_name']),
            'email'         => trim($data['email']),
            'password'      => $data['password'],
            'profile_image' => $data['profile_image'] ?? 'chef_default.png',
            'chef_title'    => trim($data['chef_title'] ?? 'Culinary Enthusiast'),
            'phone'         => trim($data['phone'] ?? ''),
            'bio'           => trim($data['bio'] ?? ''),
            'role'          => $data['role'] ?? 'chef'
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET full_name = :full_name, email = :email, profile_image = :profile_image, 
                    chef_title = :chef_title, phone = :phone, bio = :bio, role = :role
                WHERE id = :id";
        
        $params = [
            'id'            => $id,
            'full_name'     => trim($data['full_name']),
            'email'         => trim($data['email']),
            'profile_image' => $data['profile_image'] ?? 'chef_default.png',
            'chef_title'    => trim($data['chef_title'] ?? 'Culinary Enthusiast'),
            'phone'         => trim($data['phone'] ?? ''),
            'bio'           => trim($data['bio'] ?? ''),
            'role'          => $data['role'] ?? 'chef'
        ];

        // If password is also being updated
        if (!empty($data['password'])) {
            $sql = "UPDATE {$this->table} 
                    SET full_name = :full_name, email = :email, password = :password, 
                        profile_image = :profile_image, chef_title = :chef_title, 
                        phone = :phone, bio = :bio, role = :role
                    WHERE id = :id";
            $params['password'] = $data['password'];
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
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
