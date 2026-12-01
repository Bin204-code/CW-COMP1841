<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
$currentUser = $_SESSION['user'] ?? null;
$isOwner = $currentUser && ((int)$currentUser['id'] === (int)$chef->id || ($currentUser['role'] ?? '') === 'admin');
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/home/chefs" class="text-decoration-none">Community Chefs</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= Helper::escape($chef->full_name) ?></li>
        </ol>
    </nav>

    <?php if ($currentUser && (int)$currentUser['id'] === (int)$chef->id): ?>
        <!-- Dedicated Student Chef Personal Workspace Banner -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-success-subtle bg-opacity-25 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2 class="h5 fw-bold text-success mb-1 d-flex align-items-center gap-2">
                        <i class="bi bi-journal-bookmark-fill"></i> My Kitchen Workspace
                    </h2>
                    <p class="text-muted small mb-0">
                        Welcome to your personal culinary hub, <strong><?= Helper::escape($chef->full_name) ?></strong>! Manage your published dishes, create new recipes, or refine your culinary bio.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-culinary btn-sm rounded-pill px-3 shadow-sm">
                        <i class="bi bi-plus-circle-fill me-1"></i> New Recipe
                    </a>
                    <a href="<?= BASE_URL ?>/user/edit/<?= (int)$chef->id ?>" class="btn btn-outline-success btn-sm rounded-pill px-3">
                        <i class="bi bi-pencil-square me-1"></i> Edit Bio
                    </a>
                    <a href="<?= BASE_URL ?>/contact/create" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-question-circle me-1"></i> Ask Admin
                    </a>
                </div>
            </div>
        </div>
    <?php elseif ($currentUser && ($currentUser['role'] ?? '') === 'admin'): ?>
        <!-- Administrator Inspection Notice -->
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-danger-subtle bg-opacity-25 border-start border-4 border-danger">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-lock-fill text-danger fs-5"></i>
                    <div>
                        <div class="fw-bold text-danger small">Administrator Inspection Mode</div>
                        <div class="text-muted small">You are viewing this chef profile with system administrative privileges.</div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/user/list" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="bi bi-people me-1"></i> User Console
                    </a>
                    <a href="<?= BASE_URL ?>/dashboard" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Chef Profile Card -->
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body mb-5">
        <div class="row align-items-center g-4">
            <div class="col-md-auto text-center">
                <img src="<?= Helper::assetUrl('public/uploads/chefs/' . $chef->profile_image) ?>" 
                     alt="Photo of Chef <?= Helper::escape($chef->full_name) ?>" 
                     class="avatar-lg border border-4 border-danger-subtle shadow-sm" style="width: 110px; height: 110px;">
            </div>

            <div class="col-md">
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <h1 class="font-serif h3 fw-bold mb-0"><?= Helper::escape($chef->full_name) ?></h1>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                        <?= Helper::escape(strtoupper($chef->role)) ?>
                    </span>
                    <span class="text-muted small">@<?= Helper::escape($chef->user_name) ?></span>
                </div>

                <div class="text-danger fw-semibold mb-2"><?= Helper::escape($chef->chef_title) ?></div>
                <p class="text-muted mb-3 max-w-700"><?= Helper::escape($chef->bio ?? 'Culinary member contributing to Greenwich Gourmet Hub.') ?></p>

                <div class="d-flex flex-wrap gap-3 small text-muted">
                    <div><i class="bi bi-envelope me-1"></i> <?= Helper::escape($chef->email) ?></div>
                    <div><i class="bi bi-calendar-event me-1"></i> Member since <?= date('M Y', strtotime($chef->created_at)) ?></div>
                    <div><i class="bi bi-journal-check me-1 text-success"></i> <strong><?= count($recipes) ?></strong> Recipes Shared</div>
                </div>
            </div>

            <?php if ($isOwner): ?>
                <div class="col-md-auto text-md-end">
                    <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-culinary rounded-pill px-4">
                        <i class="bi bi-plus-circle me-1"></i> Add New Recipe
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Authored Recipes Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-serif h4 fw-bold mb-1">Recipes by <?= Helper::escape($chef->full_name) ?></h2>
            <p class="text-muted small mb-0">Browse dishes crafted and published by this chef.</p>
        </div>
    </div>

    <?php if (empty($recipes)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-body-tertiary">
            <i class="bi bi-journal-x text-muted display-4 d-block mb-2"></i>
            <h5 class="fw-bold">No recipes published yet</h5>
            <p class="text-muted small mb-3">This chef hasn't shared any culinary recipes yet.</p>
            <?php if ($isOwner): ?>
                <div>
                    <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-culinary btn-sm rounded-pill px-4">Create Your First Recipe</a>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($recipes as $r): ?>
                <div class="col">
                    <article class="card h-100 recipe-card bg-body shadow-sm">
                        <div class="recipe-card-img-wrapper">
                            <?php if (!empty($r['image_path'])): ?>
                                <img src="<?= Helper::assetUrl('public/uploads/recipes/' . $r['image_path']) ?>" 
                                     alt="<?= Helper::escape($r['title']) ?>" 
                                     class="recipe-card-img" loading="lazy">
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-secondary-subtle text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                </div>
                            <?php endif; ?>

                            <span class="recipe-time-badge d-flex align-items-center gap-1">
                                <i class="bi bi-clock-fill"></i> <?= Helper::formatDuration((int)$r['prep_time'] + (int)$r['cook_time']) ?>
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <?php if (!empty($r['category_name'])): ?>
                                    <a href="<?= BASE_URL ?>?category=<?= (int)$r['category_id'] ?>" class="badge bg-danger-subtle text-danger border border-danger-subtle text-decoration-none">
                                        <?= Helper::escape($r['category_name']) ?>
                                    </a>
                                <?php endif; ?>
                                <div class="ms-auto">
                                    <?= Helper::getDifficultyBadge($r['difficulty']) ?>
                                </div>
                            </div>

                            <h3 class="card-title font-serif h5 fw-bold mb-2">
                                <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$r['id'] ?>" class="text-body text-decoration-none">
                                    <?= Helper::escape($r['title']) ?>
                                </a>
                            </h3>

                            <p class="card-text text-muted small flex-grow-1 line-clamp-3">
                                <?= Helper::escape($r['summary']) ?>
                            </p>

                            <hr class="my-3 opacity-25">

                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted small"><?= (int)$r['servings'] ?> Servings</span>

                                <div class="d-flex align-items-center gap-1">
                                    <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>

                                    <?php if ($isOwner): ?>
                                        <a href="<?= BASE_URL ?>/recipe/edit/<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="openDeleteModal('<?= BASE_URL ?>/recipe/delete/<?= (int)$r['id'] ?>', '<?= addslashes(Helper::escape($r['title'])) ?>')" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Bottom Navigation Links -->
    <div class="mt-5 pt-4 border-top text-center d-flex justify-content-center flex-wrap gap-2">
        <a href="<?= BASE_URL ?>/home/chefs" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-people me-1"></i> Meet All Community Chefs
        </a>
        <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-grid-fill me-1"></i> Browse Recipe Feed
        </a>
        <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-culinary rounded-pill px-4">
            <i class="bi bi-plus-circle me-1"></i> Share a Recipe
        </a>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
