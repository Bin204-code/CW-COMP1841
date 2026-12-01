<?php
use App\Core\Helper;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= Helper::escape($pageTitle ?? APP_NAME) ?></title>
    <meta name="description" content="Greenwich Gourmet Hub — A PHP PDO and MySQL Culinary Recipe Sharing Platform. Built for COMP1841 Web Programming 1.">
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gh-primary: #d9480f;
            --gh-primary-hover: #c92a2a;
            --gh-secondary: #2b8a3e;
            --gh-accent: #f08c00;
            --gh-font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --gh-font-serif: 'Playfair Display', Georgia, serif;
        }

        body {
            font-family: var(--gh-font-sans);
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .font-serif {
            font-family: var(--gh-font-serif);
        }

        .skip-link {
            position: absolute;
            top: -50px;
            left: 10px;
            background: var(--gh-primary);
            color: #fff;
            padding: 8px 16px;
            z-index: 9999;
            transition: top 0.2s ease;
            text-decoration: none;
            border-radius: 4px;
        }
        .skip-link:focus {
            top: 10px;
        }

        .navbar {
            min-height: 70px;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        .navbar-brand-logo {
            font-family: var(--gh-font-serif);
            font-weight: 700;
            font-size: 1.45rem;
            color: var(--gh-primary) !important;
            letter-spacing: -0.5px;
            white-space: nowrap;
        }

        .navbar-nav .nav-link {
            white-space: nowrap !important;
            font-size: 0.95rem;
            font-weight: 600;
            padding: 0.5rem 0.85rem !important;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
            display: inline-flex;
            align-items: center;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(217, 72, 15, 0.08);
            color: var(--gh-primary) !important;
        }

        .btn-navbar-search {
            height: 38px;
            min-width: 170px;
            background-color: var(--bs-tertiary-bg);
            border: 1px solid var(--bs-border-color);
            transition: all 0.2s ease;
        }

        .btn-navbar-search:hover {
            background-color: var(--bs-body-bg);
            border-color: var(--gh-primary);
            color: var(--gh-primary) !important;
        }

        .btn-theme-toggle {
            width: 38px;
            height: 38px;
            padding: 0 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .btn-navbar-action {
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 1.15rem;
            font-size: 0.9rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .hero-banner {
            background: linear-gradient(135deg, rgba(217, 72, 15, 0.08) 0%, rgba(240, 140, 0, 0.05) 100%);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            padding: 3rem 0;
        }
        [data-bs-theme="dark"] .hero-banner {
            background: linear-gradient(135deg, rgba(217, 72, 15, 0.15) 0%, rgba(30, 30, 30, 0.5) 100%);
            border-bottom-color: rgba(255,255,255,0.08);
        }

        .recipe-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.08);
        }
        [data-bs-theme="dark"] .recipe-card {
            border-color: rgba(255,255,255,0.1);
        }
        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.12);
        }

        .recipe-card-img-wrapper {
            position: relative;
            height: 220px;
            overflow: hidden;
            background-color: #f1f3f5;
        }
        .recipe-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .recipe-card:hover .recipe-card-img {
            transform: scale(1.05);
        }

        .recipe-time-badge {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(4px);
            color: #fff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }
        .avatar-md {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
        }
        .avatar-lg {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }

        .btn-culinary {
            background-color: var(--gh-primary);
            border-color: var(--gh-primary);
            color: #fff;
            font-weight: 600;
        }
        .btn-culinary:hover, .btn-culinary:focus {
            background-color: var(--gh-primary-hover);
            border-color: var(--gh-primary-hover);
            color: #fff;
        }

        .outline-badge {
            border: 1px solid currentColor;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Focus indicators for WCAG 2.2 Level AA accessibility */
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 3px solid var(--gh-primary) !important;
            outline-offset: 2px !important;
        }
    </style>
</head>
<body>
    <!-- Accessibility Skip Link -->
    <a href="#main-content" class="skip-link">Skip to main culinary content</a>

    <!-- Top Navigation Bar -->
    <?php require_once ROOT_PATH . '/app/Views/partials/navbar.php'; ?>

    <!-- Flash Notifications -->
    <div class="container mt-3">
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill fs-5" aria-hidden="true"></i>
                <div><?= Helper::escape($_SESSION['flash_success']) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-octagon-fill fs-5" aria-hidden="true"></i>
                <div><?= Helper::escape($_SESSION['flash_error']) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>
    </div>

    <!-- Main Content Area Container -->
    <main id="main-content" class="flex-grow-1">