<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Recipe
{
    private $db;
    private $table = "recipes";

    public $id;
    public $user_id;
    public $category_id;
    public $course_id;
    public $title;
    public $summary;
    public $ingredients;
    public $instructions;
    public $prep_time;
    public $cook_time;
    public $servings;
    public $difficulty;
    public $image_path;
    public $created_at;
    public $updated_at;

    public function __construct(array $data = [])
    {
        $database = new Database();
        $this->db = $database->connect();

        $this->id          = $data['id']          ?? null;
        $this->user_id     = $data['user_id']     ?? null;
        $this->category_id = $data['category_id'] ?? null;
        $this->course_id   = $data['course_id']   ?? null;
        $this->title       = $data['title']       ?? null;
        $this->summary     = $data['summary']     ?? null;
        $this->ingredients = $data['ingredients'] ?? null;
        $this->instructions = $data['instructions'] ?? null;
        $this->prep_time   = (int)($data['prep_time'] ?? 15);
        $this->cook_time   = (int)($data['cook_time'] ?? 30);
        $this->servings    = (int)($data['servings']  ?? 4);
        $this->difficulty  = $data['difficulty']  ?? 'Easy';
        $this->image_path  = $data['image_path']  ?? null;
        $this->created_at  = $data['created_at']  ?? null;
        $this->updated_at  = $data['updated_at']  ?? null;
    }

    /**
     * Relational Join: Fetch the Recipe Author / Chef (users table)
     */
    public function chef(): ?User
    {
        if (!$this->user_id) return null;
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $this->user_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new User($row) : null;
    }

    /**
     * Relational Join: Fetch the Recipe Cuisine Category (categories table)
     */
    public function category(): ?Category
    {
        if (!$this->category_id) return null;
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $this->category_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Category($row) : null;
    }

    /**
     * Relational Join: Fetch the Meal Course / Dietary Type (courses table)
     */
    public function course(): ?Course
    {
        if (!$this->course_id) return null;
        $stmt = $this->db->prepare("SELECT * FROM courses WHERE id = :id");
        $stmt->execute(['id' => $this->course_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Course($row) : null;
    }

    /**
     * Total preparation + cooking time in minutes
     */
    public function totalTime(): int
    {
        return $this->prep_time + $this->cook_time;
    }
}
