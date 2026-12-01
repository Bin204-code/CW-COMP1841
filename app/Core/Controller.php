<?php
namespace App\Core;

abstract class Controller
{
    /**
     * Render a view file with data extracted into local scope
     */
    protected function renderView(string $viewPath, array $data = []): void
    {
        // Extract array variables to local scope
        extract($data);

        $viewFile = ROOT_PATH . '/app/Views/' . $viewPath . '.php';

        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View template not found: <code>app/Views/{$viewPath}.php</code>");
        }
    }

    /**
     * Require active user session
     */
    protected function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            $_SESSION['flash_error'] = "Authentication required. Please log in first.";
            header('Location: ' . BASE_URL . '/user/login');
            exit();
        }
    }

    /**
     * Require administrator role
     */
    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            die("<div style='font-family:sans-serif;margin:40px auto;max-width:600px;padding:20px;border-left:5px solid #dc3545;background:#f8d7da;'>
                <h3>403 Access Denied</h3>
                <p>You do not have administrative privileges to access this area.</p>
                <a href='" . BASE_URL . "'>&larr; Return to Homepage</a>
            </div>");
        }
    }

    /**
     * Validate CSRF token on POST requests (Defect D3 mitigation)
     */
    protected function validateCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!Helper::validateCsrfToken($token)) {
                die("<div style='font-family:sans-serif;margin:40px auto;max-width:600px;padding:20px;border-left:5px solid #dc3545;background:#f8d7da;'>
                    <h3>419 Session / CSRF Token Expired</h3>
                    <p>Security verification failed. Please refresh the page and try submitting again.</p>
                    <a href='javascript:history.back()'>&larr; Go Back</a>
                </div>");
            }
        }
    }
}
