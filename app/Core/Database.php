<?php

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private $host;
    private $port;
    private $db_name;
    private $username;
    private $password;
    private $conn;

    public function __construct()
    {
        // Ưu tiên đọc từ hằng số config.php (nếu đã được định nghĩa)
        // Fallback về giá trị mặc định XAMPP
        $this->host     = defined('DB_HOST')    ? DB_HOST    : 'localhost';
        $this->port     = defined('DB_PORT')    ? DB_PORT    : '3306';
        $this->db_name  = defined('DB_NAME')    ? DB_NAME    : 'recipe_hub_db';
        $this->username = defined('DB_USER')    ? DB_USER    : 'root';
        $this->password = defined('DB_PASS')    ? DB_PASS    : '';
    }

    public function connect()
    {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->exec("SET NAMES utf8mb4");
        } catch (PDOException $exception) {
            // Hiển thị lỗi rõ ràng khi dev
            die("<b>Lỗi kết nối Database:</b> " . $exception->getMessage()
                . "<br><small>Host: {$this->host}:{$this->port} | DB: {$this->db_name}</small>");
        }

        return $this->conn;
    }
}
?>
