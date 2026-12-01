<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Course
{
    public $id;
    public $course_name;
    public $description;
    public $created_at;

    public function __construct(array $data = [])
    {
        $this->id          = $data['id']          ?? null;
        $this->course_name = $data['course_name'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->created_at  = $data['created_at']  ?? null;
    }
}
