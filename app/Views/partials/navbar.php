<?php
use App\Core\Helper;
$currentUser = $_SESSION['user'] ?? null;
?>
<header>
    <nav class="navbar navbar-expand-lg border-bottom sticky-top bg-body shadow-sm" aria-label="Main navigation">
        <div class="container-fluid px-3 px-lg-4 px-xxl-5">
            <!-- Brand Logo -->
            <a class="navbar-brand navbar-brand-logo d-flex align-items-center gap-2 flex-shrink-0 me-3 me-xl-4 py-0" href="<?= BASE_URL ?>">
                <span class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-circle" style="width:40px;height:40px;">
                    <i class="bi bi-fire fs-5" aria-hidden="true"></i>
                </span>
                <span class="fs-4 fw-bold">Greenwich <span class="text-secondary fw-normal">Gourmet</span></span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0 shadow-none p-2" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links & Actions -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Navigation Menu Links (Single line, text-nowrap, spaced logically) -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center gap-1 gap-xl-2">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-2 px-xl-3 text-nowrap" href="<?= BASE_URL ?>">
                            <i class="bi bi-grid-fill me-1 text-primary"></i> Explore Recipes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-2 px-xl-3 text-nowrap" href="<?= BASE_URL ?>/home/chefs">
                            <i class="bi bi-people-fill me-1 text-success"></i> Community Chefs
                        </a>
                    </li>
                    <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                        <!-- Dynamic Role-Based: Admin manages incoming messages & platform operations -->
                        <li class="nav-item">
                            <a class="nav-link fw-semibold px-2 px-xl-3 text-nowrap text-danger" href="<?= BASE_URL ?>/dashboard">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold px-2 px-xl-3 text-nowrap" href="<?= BASE_URL ?>/contact/list">
                                <i class="bi bi-inbox-fill me-1 text-warning"></i> Inquiries Inbox
                            </a>
                        </li>
                    <?php elseif ($currentUser): ?>
                        <!-- Student Chef: Dedicated Workspace for their recipes -->
                        <li class="nav-item">
                            <a class="nav-link fw-semibold px-2 px-xl-3 text-nowrap text-success" href="<?= BASE_URL ?>/user/profile/<?= (int)$currentUser['id'] ?>">
                                <i class="bi bi-journal-bookmark-fill me-1"></i> My Kitchen
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold px-2 px-xl-3 text-nowrap" href="<?= BASE_URL ?>/contact/create">
                                <i class="bi bi-envelope-heart-fill me-1 text-warning"></i> Contact Admin
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- Public Guest: Send messages to system administrators per coursework spec -->
                        <li class="nav-item">
                            <a class="nav-link fw-semibold px-2 px-xl-3 text-nowrap" href="<?= BASE_URL ?>/contact/create">
                                <i class="bi bi-envelope-heart-fill me-1 text-warning"></i> Contact Admin
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-2 px-xl-3 text-nowrap" href="<?= BASE_URL ?>/home/about">
                            <i class="bi bi-info-circle-fill me-1 text-info"></i> About Hub
                        </a>
                    </li>
                </ul>

                <!-- Right Actions: Search & Theme | User Auth | Share Recipe CTA -->
                <div class="d-flex align-items-center gap-2 gap-xl-3 flex-nowrap flex-shrink-0 pt-2 pt-lg-0 border-top border-lg-0 mt-2 mt-lg-0">
                    <!-- Search Trigger Button -->
                    <button type="button" class="btn btn-navbar-search btn-sm rounded-pill px-3 d-flex align-items-center gap-2 text-muted text-nowrap" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Open recipe search dialog">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span class="d-none d-md-inline">Search recipes...</span>
                    </button>

                    <!-- Theme Switcher Button -->
                    <button id="themeToggleBtn" type="button" class="btn btn-outline-secondary btn-theme-toggle rounded-circle" aria-label="Toggle light and dark color theme" title="Toggle theme">
                        <i id="themeIcon" class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                    </button>

                    <!-- Vertical divider separating tools and user actions -->
                    <div class="vr my-1 d-none d-lg-block opacity-25" style="height: 24px;"></div>

                    <!-- User Account / Auth Status -->
                    <?php if ($currentUser): ?>
                        <div class="dropdown">
                            <button class="btn btn-link p-0 text-decoration-none dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="<?= Helper::assetUrl('public/uploads/chefs/' . ($currentUser['profile_image'] ?? 'chef_default.png')) ?>" alt="Avatar of <?= Helper::escape($currentUser['full_name']) ?>" class="avatar-sm border border-2 border-danger-subtle">
                                <span class="d-none d-xl-inline fw-semibold text-body small text-nowrap"><?= Helper::escape($currentUser['full_name']) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-bold text-truncate"><?= Helper::escape($currentUser['full_name']) ?></div>
                                    <div class="small text-muted d-flex align-items-center gap-1 mt-1">
                                        <span>@<?= Helper::escape($currentUser['user_name']) ?></span>
                                        <span>•</span>
                                        <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                                <i class="bi bi-shield-lock-fill me-1"></i>ADMIN
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                <i class="bi bi-mortarboard-fill me-1"></i>STUDENT CHEF
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= BASE_URL ?>/user/profile/<?= (int)$currentUser['id'] ?>">
                                        <i class="bi bi-journal-bookmark me-2 text-primary"></i> My Kitchen &amp; Recipes
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= BASE_URL ?>/recipe/create">
                                        <i class="bi bi-journal-plus me-2 text-success"></i> Share New Recipe
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="<?= BASE_URL ?>/user/edit/<?= (int)$currentUser['id'] ?>">
                                        <i class="bi bi-person-gear me-2 text-secondary"></i> Edit My Profile
                                    </a>
                                </li>

                                <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li class="dropdown-header text-uppercase fs-7 fw-bold text-danger">Administration</li>
                                    <li>
                                        <a class="dropdown-item py-2" href="<?= BASE_URL ?>/dashboard">
                                            <i class="bi bi-speedometer2 me-2 text-danger"></i> System Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="<?= BASE_URL ?>/category/list">
                                            <i class="bi bi-tags me-2 text-warning"></i> Manage Cuisines
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="<?= BASE_URL ?>/course/list">
                                            <i class="bi bi-card-checklist me-2 text-info"></i> Manage Meal Courses
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="<?= BASE_URL ?>/user/list">
                                            <i class="bi bi-people me-2 text-primary"></i> Manage Chefs / Users
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="<?= BASE_URL ?>/contact/list">
                                            <i class="bi bi-inbox me-2 text-secondary"></i> Inquiries Inbox
                                        </a>
                                    </li>
                                <?php else: ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item py-2" href="<?= BASE_URL ?>/contact/create">
                                            <i class="bi bi-envelope-heart me-2 text-warning"></i> Need Help? Contact Admin
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item py-2 text-danger" href="<?= BASE_URL ?>/user/logout">
                                        <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center gap-2 flex-nowrap">
                            <a href="<?= BASE_URL ?>/user/login" class="btn btn-outline-primary btn-sm btn-navbar-action rounded-pill text-nowrap">Log In</a>
                            <a href="<?= BASE_URL ?>/user/register" class="btn btn-primary btn-sm btn-navbar-action rounded-pill text-nowrap">Join Free</a>
                        </div>
                    <?php endif; ?>

                    <!-- Share Recipe Primary CTA Button -->
                    <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-culinary btn-sm btn-navbar-action rounded-pill d-flex align-items-center gap-1 shadow-sm text-nowrap">
                        <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                        <span>Share Recipe</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
