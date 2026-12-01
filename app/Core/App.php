<?php

namespace App\Core;

class App {
    // Controller, Action và Params mặc định
    protected $controller = "HomeController";
    protected $action = "index";
    protected $params = [];

    public function __construct() {
        // 1. Phân tích URL thành mảng ['controller', 'action', 'params']
        $url = $this->parseUrl();

        // Làm sạch các đuôi tệp index.php hoặc index.html nếu người dùng gõ trực tiếp
        if (!empty($url[0])) {
            $first = strtolower($url[0]);
            if ($first === 'index.php' || $first === 'index.html' || $first === 'index') {
                array_shift($url);
            }
        }

        // 2. XỬ LÝ CONTROLLER
        if (isset($url[0]) && file_exists(ROOT_PATH . '/app/Controllers/' . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            unset($url[0]);
        }

        // Khởi tạo đối tượng Controller
        $controllerClass = "\\App\\Controllers\\" . $this->controller;
        
        if (!class_exists($controllerClass)) {
            die("Trang không tồn tại (Controller " . $controllerClass . " không tìm thấy)");
        }

        $controllerInstance = new $controllerClass();

        // Re-index mảng sau khi unset controller
        $url = array_values($url);

        // 3. XỬ LÝ ACTION (HÀM TRONG CONTROLLER)
        if (isset($url[0])) {
            $actionCandidate = str_replace(['.php', '.html'], '', $url[0]);
            if (method_exists($controllerInstance, $actionCandidate)) {
                $this->action = $actionCandidate;
                unset($url[0]);
            } elseif (method_exists($controllerInstance, $url[0])) {
                $this->action = $url[0];
                unset($url[0]);
            } else {
                // Nếu là các link template cũ (.html, index-2, crm, v.v.) thì chuyển hướng về trang chủ
                if (str_contains($url[0], '.html') || str_contains($url[0], 'index-') || $url[0] === 'index') {
                    header('Location: ' . BASE_URL);
                    exit();
                }
                
                // Nếu tham số đầu tiên là ID số (ví dụ /post/1), tự động trỏ tới hàm showPost/show
                if (is_numeric($url[0])) {
                    if (method_exists($controllerInstance, 'showPost')) {
                        $this->action = "showPost";
                    } elseif (method_exists($controllerInstance, 'show')) {
                        $this->action = "show";
                    }
                } else {
                    // Fallback về action mặc định (index)
                    $this->action = "index";
                }
            }
        }

        // 4. XỬ LÝ THAM SỐ (PARAMS)
        $this->params = $url ? array_values($url) : [];

        // 5. KÍCH HOẠT CONTROLLER VÀ HÀM
        if (!method_exists($controllerInstance, $this->action)) {
            header('Location: ' . BASE_URL);
            exit();
        }

        call_user_func_array([$controllerInstance, $this->action], $this->params);
    }

    /**
     * Hàm cắt, lọc và làm sạch URL từ biến $_GET['url']
     */
    private function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
?>
