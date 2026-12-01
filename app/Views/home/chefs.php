<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Community Chefs</li>
        </ol>
    </nav>

    <div class="text-center mb-5">
        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold mb-2">Culinary Creators</span>
        <h1 class="font-serif display-6 fw-bold mb-2">Meet Our Community Chefs</h1>
        <p class="text-muted max-w-600 mx-auto">Explore authentic culinary voices, from Michelin-starred consultants to university food enthusiasts and culinary bloggers.</p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($chefs as $c): ?>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center bg-body recipe-card">
                    <div class="mb-3">
                        <a href="<?= BASE_URL ?>/user/profile/<?= (int)$c['id'] ?>">
                            <img src="<?= Helper::assetUrl('public/uploads/chefs/' . $c['profile_image']) ?>" 
                                 alt="<?= Helper::escape($c['full_name']) ?>" 
                                 class="avatar-lg border border-3 border-danger-subtle shadow-sm mx-auto">
                        </a>
                    </div>

                    <h2 class="h5 fw-bold mb-1">
                        <a href="<?= BASE_URL ?>/user/profile/<?= (int)$c['id'] ?>" class="text-body text-decoration-none">
                            <?= Helper::escape($c['full_name']) ?>
                        </a>
                    </h2>
                    <div class="text-danger small fw-semibold mb-2"><?= Helper::escape($c['chef_title'] ?? 'Chef') ?></div>
                    <span class="badge bg-secondary-subtle text-secondary mb-3 d-inline-block">@<?= Helper::escape($c['user_name']) ?></span>

                    <p class="text-muted small flex-grow-1 mb-3 line-clamp-3">
                        <?= Helper::escape($c['bio'] ?? 'Active contributor sharing delicious recipes on Greenwich Gourmet Hub.') ?>
                    </p>

                    <div class="border-top pt-3 d-flex align-items-center justify-content-between">
                        <span class="text-muted small">
                            <i class="bi bi-journal-text me-1 text-success"></i> <strong><?= (int)$c['recipe_count'] ?></strong> Recipes
                        </span>
                        <a href="<?= BASE_URL ?>/user/profile/<?= (int)$c['id'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            View Profile
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
