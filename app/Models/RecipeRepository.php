<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class RecipeRepository
{
    private $db;
    private $table = "recipes";

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
    }

    /**
     * READ (All): Fetch all recipes with optional category/course filtering
     */
    public function getAll(?int $categoryId = null, ?int $courseId = null, string $sort = 'newest'): array
    {
        $sql = "SELECT r.*, u.full_name as chef_name, u.profile_image as chef_image, 
                       c.name as category_name, c.badge_color, cs.course_name 
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN categories c ON r.category_id = c.id
                LEFT JOIN courses cs ON r.course_id = cs.id
                WHERE 1=1";
        
        $params = [];
        if ($categoryId !== null) {
            $sql .= " AND r.category_id = :category_id";
            $params['category_id'] = $categoryId;
        }
        if ($courseId !== null) {
            $sql .= " AND r.course_id = :course_id";
            $params['course_id'] = $courseId;
        }

        switch ($sort) {
            case 'quickest':
                $sql .= " ORDER BY (r.prep_time + r.cook_time) ASC, r.id DESC";
                break;
            case 'title':
                $sql .= " ORDER BY r.title ASC";
                break;
            case 'newest':
            default:
                $sql .= " ORDER BY r.id DESC";
                break;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * READ (Single): Find recipe by primary key
     */
    public function find(int $id): ?Recipe
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? new Recipe($row) : null;
    }

    /**
     * CREATE: Add new recipe with bound parameters (SQL Injection Safe)
     */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->table} 
                (user_id, category_id, course_id, title, summary, ingredients, instructions, prep_time, cook_time, servings, difficulty, image_path)
                VALUES 
                (:user_id, :category_id, :course_id, :title, :summary, :ingredients, :instructions, :prep_time, :cook_time, :servings, :difficulty, :image_path)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'user_id'      => $data['user_id'],
            'category_id'  => !empty($data['category_id']) ? (int)$data['category_id'] : null,
            'course_id'    => !empty($data['course_id']) ? (int)$data['course_id'] : null,
            'title'        => trim($data['title']),
            'summary'      => trim($data['summary']),
            'ingredients'  => trim($data['ingredients']),
            'instructions' => trim($data['instructions']),
            'prep_time'    => (int)($data['prep_time'] ?? 15),
            'cook_time'    => (int)($data['cook_time'] ?? 30),
            'servings'     => (int)($data['servings'] ?? 4),
            'difficulty'   => $data['difficulty'] ?? 'Easy',
            'image_path'   => $data['image_path'] ?? null
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * UPDATE: Update recipe by primary key
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE {$this->table} 
                SET category_id = :category_id, course_id = :course_id, 
                    title = :title, summary = :summary, ingredients = :ingredients, 
                    instructions = :instructions, prep_time = :prep_time, cook_time = :cook_time, 
                    servings = :servings, difficulty = :difficulty, image_path = :image_path 
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'           => $id,
            'category_id'  => !empty($data['category_id']) ? (int)$data['category_id'] : null,
            'course_id'    => !empty($data['course_id']) ? (int)$data['course_id'] : null,
            'title'        => trim($data['title']),
            'summary'      => trim($data['summary']),
            'ingredients'  => trim($data['ingredients']),
            'instructions' => trim($data['instructions']),
            'prep_time'    => (int)($data['prep_time'] ?? 15),
            'cook_time'    => (int)($data['cook_time'] ?? 30),
            'servings'     => (int)($data['servings'] ?? 4),
            'difficulty'   => $data['difficulty'] ?? 'Easy',
            'image_path'   => $data['image_path'] ?? null
        ]);
    }

    /**
     * DELETE: Delete recipe by primary key
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * SEARCH: Keyword search across recipe titles, ingredients, and cuisine names
     */
    public function search(string $query): array
    {
        $sql = "SELECT r.*, u.full_name as chef_name, u.profile_image as chef_image, 
                       c.name as category_name, c.badge_color, cs.course_name 
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN categories c ON r.category_id = c.id
                LEFT JOIN courses cs ON r.course_id = cs.id
                WHERE r.title LIKE :q OR r.summary LIKE :q OR r.ingredients LIKE :q OR c.name LIKE :q OR u.full_name LIKE :q
                ORDER BY r.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['q' => '%' . $query . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetch all recipes created by a specific chef
     */
    public function getByChef(int $userId): array
    {
        $sql = "SELECT r.*, c.name as category_name, cs.course_name 
                FROM {$this->table} r
                LEFT JOIN categories c ON r.category_id = c.id
                LEFT JOIN courses cs ON r.course_id = cs.id
                WHERE r.user_id = :user_id 
                ORDER BY r.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Count total recipe records
     */
    public function countTotal(): int
    {
        return (int)$this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    /**
     * Fetch related recipes in the same category excluding the given recipe
     */
    public function getRelated(int $categoryId, int $excludeRecipeId, int $limit = 3): array
    {
        $sql = "SELECT r.*, u.full_name as chef_name, u.profile_image as chef_image, 
                       c.name as category_name, c.badge_color, cs.course_name 
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN categories c ON r.category_id = c.id
                LEFT JOIN courses cs ON r.course_id = cs.id
                WHERE r.category_id = :category_id AND r.id != :exclude_id
                ORDER BY r.id DESC
                LIMIT " . (int)$limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'category_id' => $categoryId,
            'exclude_id'  => $excludeRecipeId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Fetch recent recipes excluding a specific recipe (fallback for related)
     */
    public function getRecentExcluding(int $excludeRecipeId, int $limit = 3): array
    {
        $sql = "SELECT r.*, u.full_name as chef_name, u.profile_image as chef_image, 
                       c.name as category_name, c.badge_color, cs.course_name 
                FROM {$this->table} r
                LEFT JOIN users u ON r.user_id = u.id
                LEFT JOIN categories c ON r.category_id = c.id
                LEFT JOIN courses cs ON r.course_id = cs.id
                WHERE r.id != :exclude_id
                ORDER BY r.id DESC
                LIMIT " . (int)$limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['exclude_id' => $excludeRecipeId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
