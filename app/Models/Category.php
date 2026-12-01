<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Category
{
    public $id;
    public $name;
    public $description;
    public $badge_color;
    public $created_at;

    public function __construct(array $data = [])
    {
        $this->id          = $data['id']          ?? null;
        $this->name        = $data['name']        ?? null;
        $this->description = $data['description'] ?? null;
        $this->badge_color = $data['badge_color'] ?? 'primary';
        $this->created_at  = $data['created_at']  ?? null;
    }

    /**
     * Get count of recipes in this cuisine category
     */
    public function recipeCount(): int
    {
        $database = new Database();
        $db = $database->connect();
        $stmt = $db->prepare("SELECT COUNT(*) FROM recipes WHERE category_id = :id");
        $stmt->execute(['id' => $this->id]);
        return (int)$stmt->fetchColumn();
    }
}
