<?php
/**
 * Admin Navigation Sub-Bar Component
 * Provides seamless 1-click navigation between all administrative consoles.
 * Included across dashboard, category, course, user, and contact management views.
 */
use App\Core\Helper;

$currentUser = $_SESSION['user'] ?? null;
if (!$currentUser || ($currentUser['role'] ?? '') !== 'admin') {
    return; // Safety guard: only render for administrators
}

$currentUri = $_SERVER['REQUEST_URI'] ?? '';
$isAdminHome = strpos($currentUri, '/dashboard') !== false;
$isCategory  = strpos($currentUri, '/category') !== false;
$isCourse    = strpos($currentUri, '/course') !== false;
$isUser      = strpos($currentUri, '/user/list') !== false || strpos($currentUri, '/user/create') !== false;
$isContact   = strpos($currentUri, '/contact/list') !== false || strpos($currentUri, '/contact/show') !== false;
?>

<div class="bg-body border-bottom mb-4 py-2 shadow-xs admin-control-bar">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="badge bg-danger text-white px-2 py-1 rounded-pill small d-flex align-items-center gap-1">
                <i class="bi bi-shield-lock-fill" aria-hidden="true"></i> Admin Console
            </span>

            <nav class="nav nav-pills gap-1" aria-label="Admin console navigation">
                <a class="nav-link py-1 px-3 rounded-pill <?= $isAdminHome ? 'active bg-danger text-white' : 'text-body' ?>" 
                   href="<?= BASE_URL ?>/dashboard">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
                <a class="nav-link py-1 px-3 rounded-pill <?= $isCategory ? 'active bg-danger text-white' : 'text-body' ?>" 
                   href="<?= BASE_URL ?>/category/list">
                    <i class="bi bi-tags me-1"></i> Cuisines
                </a>
                <a class="nav-link py-1 px-3 rounded-pill <?= $isCourse ? 'active bg-danger text-white' : 'text-body' ?>" 
                   href="<?= BASE_URL ?>/course/list">
                    <i class="bi bi-card-checklist me-1"></i> Meal Courses
                </a>
                <a class="nav-link py-1 px-3 rounded-pill <?= $isUser ? 'active bg-danger text-white' : 'text-body' ?>" 
                   href="<?= BASE_URL ?>/user/list">
                    <i class="bi bi-people me-1"></i> Chefs &amp; Users
                </a>
                <a class="nav-link py-1 px-3 rounded-pill <?= $isContact ? 'active bg-danger text-white' : 'text-body' ?>" 
                   href="<?= BASE_URL ?>/contact/list">
                    <i class="bi bi-inbox me-1"></i> Inquiries
                </a>
            </nav>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="bi bi-plus-lg me-1"></i> New Recipe
            </a>
            <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3" title="Return to public recipe hub">
                <i class="bi bi-eye me-1"></i> Public Site
            </a>
        </div>
    </div>
</div>
