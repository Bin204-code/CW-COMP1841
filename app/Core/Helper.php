<?php
namespace App\Core;

/**
 * Reusable Generic Function Library
 * Used throughout Greenwich Gourmet Hub for sanitization, security, file uploads, and formatting.
 */
class Helper
{
    /**
     * Generic sanitization function to prevent Cross-Site Scripting (XSS)
     */
    public static function escape(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Generate or retrieve per-session CSRF Token
     */
    public static function generateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Validate submitted CSRF token
     */
    public static function validateCsrfToken(?string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    /**
     * Generic server-side form field validation
     */
    public static function validateRequiredFields(array $required, array $source): array
    {
        $errors = [];
        foreach ($required as $field => $label) {
            if (!isset($source[$field]) || trim((string)$source[$field]) === '') {
                $errors[$field] = "{$label} is required and cannot be left blank.";
            }
        }
        return $errors;
    }

    /**
     * Robust, secure file upload handler verifying extension and binary MIME type with finfo
     */
    public static function uploadImage(array $file, string $destinationDir, int $maxBytes = 2097152): array
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'No file uploaded or upload error occurred.'];
        }

        if ($file['size'] > $maxBytes) {
            return ['success' => false, 'error' => 'File size exceeds maximum permitted limit (2 MB).'];
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($extension, $allowedExtensions, true)) {
            return ['success' => false, 'error' => 'Invalid file extension. Only JPG, PNG, WEBP, and GIF are allowed.'];
        }

        // True binary MIME inspection
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($mime, $allowedMimes, true)) {
            return ['success' => false, 'error' => 'Invalid file content: The uploaded file is not a valid image.'];
        }

        if (!is_dir($destinationDir)) {
            mkdir($destinationDir, 0755, true);
        }

        $uniqueFilename = 'dish_' . bin2hex(random_bytes(8)) . '.' . $extension;
        $targetPath = rtrim($destinationDir, '/\\') . DIRECTORY_SEPARATOR . $uniqueFilename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['success' => true, 'filename' => $uniqueFilename];
        }

        return ['success' => false, 'error' => 'Server failed to write the uploaded file to disk.'];
    }

    /**
     * Safely delete file from disk if it exists
     */
    public static function deleteFileSafely(string $absolutePath): bool
    {
        if (file_exists($absolutePath) && is_file($absolutePath)) {
            return unlink($absolutePath);
        }
        return false;
    }

    /**
     * Format minutes into readable human duration (e.g. 1 hr 15 mins)
     */
    public static function formatDuration(int $minutes): string
    {
        if ($minutes <= 0) return '0 min';
        if ($minutes < 60) return "{$minutes} mins";
        $hours = floor($minutes / 60);
        $remaining = $minutes % 60;
        return $remaining > 0 ? "{$hours} hr {$remaining} mins" : "{$hours} hr";
    }

    /**
     * Render accessible Bootstrap badge for recipe difficulty
     */
    public static function getDifficultyBadge(string $difficulty): string
    {
        $map = [
            'Easy'   => ['class' => 'bg-success text-white', 'icon' => 'bi-check-circle-fill'],
            'Medium' => ['class' => 'bg-warning text-dark', 'icon' => 'bi-dash-circle-fill'],
            'Hard'   => ['class' => 'bg-danger text-white', 'icon' => 'bi-exclamation-triangle-fill'],
        ];
        $info = $map[$difficulty] ?? ['class' => 'bg-secondary text-white', 'icon' => 'bi-info-circle-fill'];
        return sprintf(
            '<span class="badge %s d-inline-flex align-items-center gap-1"><i class="bi %s" aria-hidden="true"></i> %s</span>',
            $info['class'],
            $info['icon'],
            self::escape($difficulty)
        );
    }

    /**
     * Get image URL with automatic cache-busting timestamp
     */
    public static function assetUrl(string $subpath): string
    {
        $filePath = ROOT_PATH . '/' . ltrim($subpath, '/\\');
        $version = file_exists($filePath) ? filemtime($filePath) : time();
        return BASE_URL . '/' . ltrim($subpath, '/\\') . '?v=' . $version;
    }
}
