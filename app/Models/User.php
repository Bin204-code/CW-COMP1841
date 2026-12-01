<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public $id;
    public $full_name;
    public $user_name;
    public $email;
    public $password;
    public $profile_image;
    public $chef_title;
    public $phone;
    public $bio;
    public $role;
    public $created_at;

    public function __construct(array $data = [])
    {
        $this->id            = $data['id']            ?? null;
        $this->full_name     = $data['full_name']     ?? null;
        $this->user_name     = $data['user_name']     ?? null;
        $this->email         = $data['email']         ?? null;
        $this->password      = $data['password']      ?? null;
        $this->profile_image = $data['profile_image'] ?? 'chef_default.png';
        $this->chef_title    = $data['chef_title']    ?? 'Culinary Enthusiast';
        $this->phone         = $data['phone']         ?? null;
        $this->bio           = $data['bio']           ?? null;
        $this->role          = $data['role']          ?? 'chef';
        $this->created_at    = $data['created_at']    ?? null;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function recipeCount(): int
    {
        $database = new Database();
        $db = $database->connect();
        $stmt = $db->prepare("SELECT COUNT(*) FROM recipes WHERE user_id = :id");
        $stmt->execute(['id' => $this->id]);
        return (int)$stmt->fetchColumn();
    }
}
