<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
$currentUser = $_SESSION['user'] ?? null;
?>

<div class="container py-4">
    <!-- Breadcrumb & Back navigation -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-decoration-none">Home</a></li>
            <?php if ($category): ?>
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>?category=<?= (int)$category->id ?>" class="text-decoration-none"><?= Helper::escape($category->name) ?></a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?= Helper::escape($recipe->title) ?></li>
        </ol>
    </nav>

    <!-- Recipe Hero Header -->
    <header class="mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                    <?php if ($category): ?>
                        <a href="<?= BASE_URL ?>?category=<?= (int)$category->id ?>" class="badge bg-<?= Helper::escape($category->badge_color) ?>-subtle text-<?= Helper::escape($category->badge_color) ?> border border-<?= Helper::escape($category->badge_color) ?>-subtle px-3 py-1 text-decoration-none" title="Filter by <?= Helper::escape($category->name) ?>">
                            <i class="bi bi-tag-fill me-1"></i><?= Helper::escape($category->name) ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($course): ?>
                        <a href="<?= BASE_URL ?>?course=<?= (int)$course->id ?>" class="badge bg-secondary-subtle text-secondary px-3 py-1 text-decoration-none" title="Filter by <?= Helper::escape($course->course_name) ?>">
                            <i class="bi bi-card-checklist me-1"></i><?= Helper::escape($course->course_name) ?>
                        </a>
                    <?php endif; ?>

                    <?= Helper::getDifficultyBadge($recipe->difficulty) ?>
                </div>

                <h1 class="font-serif display-6 fw-bold mb-2"><?= Helper::escape($recipe->title) ?></h1>
                <p class="lead text-muted mb-0"><?= Helper::escape($recipe->summary) ?></p>
            </div>

            <!-- Author & Admin Edit/Delete Actions -->
            <?php if ($currentUser && ((int)$currentUser['id'] === (int)$recipe->user_id || ($currentUser['role'] ?? '') === 'admin')): ?>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= BASE_URL ?>/recipe/edit/<?= (int)$recipe->id ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
                        <i class="bi bi-pencil-square" aria-hidden="true"></i> Edit Recipe
                    </a>
                    <button type="button" class="btn btn-outline-danger d-inline-flex align-items-center gap-1"
                            onclick="openDeleteModal('<?= BASE_URL ?>/recipe/delete/<?= (int)$recipe->id ?>', '<?= addslashes(Helper::escape($recipe->title)) ?>')">
                        <i class="bi bi-trash" aria-hidden="true"></i> Delete
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <!-- Quick Stats Bar -->
    <section class="card bg-body-tertiary border-0 shadow-sm rounded-4 p-3 mb-4" aria-label="Cooking statistics">
        <div class="row row-cols-2 row-cols-md-4 g-3 text-center">
            <div class="col border-end">
                <span class="text-muted small d-block">Prep Time</span>
                <span class="fw-bold fs-5 text-body"><i class="bi bi-stopwatch text-primary me-1"></i> <?= (int)$recipe->prep_time ?> mins</span>
            </div>
            <div class="col border-end">
                <span class="text-muted small d-block">Cook Time</span>
                <span class="fw-bold fs-5 text-body"><i class="bi bi-fire text-danger me-1"></i> <?= (int)$recipe->cook_time ?> mins</span>
            </div>
            <div class="col border-end">
                <span class="text-muted small d-block">Total Duration</span>
                <span class="fw-bold fs-5 text-body"><i class="bi bi-clock-history text-success me-1"></i> <?= Helper::formatDuration($recipe->totalTime()) ?></span>
            </div>
            <div class="col">
                <span class="text-muted small d-block">Yield</span>
                <span class="fw-bold fs-5 text-body"><i class="bi bi-pie-chart text-warning me-1"></i> <?= (int)$recipe->servings ?> Servings</span>
            </div>
        </div>
    </section>

    <!-- Main Content Layout -->
    <div class="row g-4">
        <!-- Left: Image, Ingredients, Instructions -->
        <div class="col-lg-8">
            <!-- Large Dish Image -->
            <?php if (!empty($recipe->image_path)): ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <img src="<?= Helper::assetUrl('public/uploads/recipes/' . $recipe->image_path) ?>" 
                         alt="Finished presentation of <?= Helper::escape($recipe->title) ?>" 
                         class="img-fluid w-100" 
                         style="max-height: 480px; object-fit: cover;">
                </div>
            <?php endif; ?>

            <!-- Ingredients Card -->
            <section class="card border-0 shadow-sm rounded-4 p-4 mb-4" aria-labelledby="ingredientsHeading">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h2 id="ingredientsHeading" class="font-serif h4 fw-bold text-danger mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-basket3-fill" aria-hidden="true"></i> Required Ingredients
                    </h2>
                    <!-- JavaScript Interactive Servings Scaler -->
                    <div class="d-inline-flex align-items-center gap-2 bg-body-tertiary px-3 py-1 rounded-pill border">
                        <span class="small fw-semibold text-muted">Scale Servings:</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:26px;height:26px;" id="btnDecreaseServings" aria-label="Decrease portions">&minus;</button>
                        <span class="fw-bold fs-6 text-body px-1" id="currentServings"><?= (int)$recipe->servings ?></span>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:26px;height:26px;" id="btnIncreaseServings" aria-label="Increase portions">&plus;</button>
                    </div>
                </div>
                <div id="ingredientsList" class="bg-body-tertiary rounded-3 p-3 font-monospace small" style="white-space: pre-line; line-height: 1.8;">
                    <?= Helper::escape($recipe->ingredients) ?>
                </div>
            </section>

            <!-- Instructions Card -->
            <section class="card border-0 shadow-sm rounded-4 p-4 mb-4" aria-labelledby="instructionsHeading">
                <h2 id="instructionsHeading" class="font-serif h4 fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-list-ol" aria-hidden="true"></i> Step-by-Step Preparation &amp; Cooking Instructions
                </h2>
                <div class="bg-body-tertiary rounded-3 p-4" style="white-space: pre-line; line-height: 1.8;">
                    <?= Helper::escape($recipe->instructions) ?>
                </div>
            </section>
        </div>

        <!-- Right Rail: Chef Profile & Metadata -->
        <aside class="col-lg-4" aria-label="Sidebar information">
            <!-- Chef Profile Card (Table Join Demonstration) -->
            <?php if ($chef): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-body text-center">
                    <div class="position-relative d-inline-block mx-auto mb-3">
                        <img src="<?= Helper::assetUrl('public/uploads/chefs/' . $chef->profile_image) ?>" 
                             alt="Profile photo of Chef <?= Helper::escape($chef->full_name) ?>" 
                             class="avatar-lg border border-3 border-danger-subtle">
                        <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-danger">Chef</span>
                    </div>

                    <h3 class="h5 fw-bold mb-1"><?= Helper::escape($chef->full_name) ?></h3>
                    <div class="text-danger small fw-semibold mb-2"><?= Helper::escape($chef->chef_title) ?></div>
                    <p class="text-muted small mb-3"><?= Helper::escape($chef->bio ?? 'Passionate culinary artist sharing heritage recipes.') ?></p>

                    <div class="d-grid">
                        <a href="<?= BASE_URL ?>/user/profile/<?= (int)$chef->id ?>" class="btn btn-outline-danger btn-sm rounded-pill">
                            View All Recipes by <?= Helper::escape($chef->full_name) ?> (<?= $chef->recipeCount() ?>)
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Share & Print Widget -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-body-tertiary">
                <h4 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-share-fill text-muted" aria-hidden="true"></i> Recipe Actions
                </h4>
                <div class="d-flex flex-column gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm text-start" onclick="window.print()">
                        <i class="bi bi-printer me-2" aria-hidden="true"></i> Print Recipe Card
                    </button>
                    <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary btn-sm text-start">
                        <i class="bi bi-arrow-left me-2" aria-hidden="true"></i> Back to All Recipes
                    </a>
                </div>
            </div>
        </aside>
    </div>

    <!-- Related Recipes & Continual Browsing Discovery Section -->
    <?php if (!empty($relatedRecipes)): ?>
        <section class="mt-5 pt-4 border-top" aria-label="Related Recipes">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <h2 class="font-serif h4 fw-bold mb-1">
                        More Recipes You May Enjoy
                    </h2>
                    <p class="text-muted small mb-0">
                        Continue exploring culinary creations crafted by our community chefs.
                    </p>
                </div>
                <?php if ($category): ?>
                    <a href="<?= BASE_URL ?>?category=<?= (int)$category->id ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        View All <?= Helper::escape($category->name) ?> Recipes <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        Explore All Recipes <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php foreach ($relatedRecipes as $rel): ?>
                    <div class="col">
                        <div class="card h-100 recipe-card bg-body shadow-sm">
                            <div class="recipe-card-img-wrapper" style="height: 170px;">
                                <?php if (!empty($rel['image_path'])): ?>
                                    <img src="<?= Helper::assetUrl('public/uploads/recipes/' . $rel['image_path']) ?>" 
                                         alt="<?= Helper::escape($rel['title']) ?>" 
                                         class="recipe-card-img" loading="lazy">
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-secondary-subtle text-muted">
                                        <i class="bi bi-image fs-2"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="recipe-time-badge d-flex align-items-center gap-1">
                                    <i class="bi bi-clock-fill"></i> <?= Helper::formatDuration((int)$rel['prep_time'] + (int)$rel['cook_time']) ?>
                                </span>
                            </div>
                            <div class="card-body p-3 d-flex flex-column">
                                <div class="d-flex align-items-center gap-1 mb-2">
                                    <?php if (!empty($rel['category_name'])): ?>
                                        <a href="<?= BASE_URL ?>?category=<?= (int)$rel['category_id'] ?>" class="badge bg-danger-subtle text-danger border border-danger-subtle small text-decoration-none">
                                            <?= Helper::escape($rel['category_name']) ?>
                                        </a>
                                    <?php endif; ?>
                                    <span class="text-muted small ms-auto"><?= (int)$rel['servings'] ?> servings</span>
                                </div>
                                <h3 class="font-serif h6 fw-bold mb-2">
                                    <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$rel['id'] ?>" class="text-body text-decoration-none">
                                        <?= Helper::escape($rel['title']) ?>
                                    </a>
                                </h3>
                                <p class="card-text text-muted small line-clamp-2 mb-3">
                                    <?= Helper::escape($rel['summary']) ?>
                                </p>
                                <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                    <span class="small text-muted"><i class="bi bi-person me-1"></i><?= Helper::escape($rel['chef_name'] ?? 'Chef') ?></span>
                                    <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$rel['id'] ?>" class="btn btn-sm btn-outline-primary py-0 px-2">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<!-- Interactive JavaScript Recipe Calculations (COMP1841 Demonstration) -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const defaultServings = <?= (int)$recipe->servings ?>;
    let currentServings = defaultServings;
    const servingsEl = document.getElementById('currentServings');
    const ingredientsEl = document.getElementById('ingredientsList');
    const originalText = ingredientsEl ? ingredientsEl.textContent : '';

    function updateServings(newServings) {
        if (newServings < 1 || newServings > 30) return;
        currentServings = newServings;
        if (servingsEl) servingsEl.textContent = currentServings;
        const ratio = currentServings / defaultServings;

        if (ingredientsEl) {
            ingredientsEl.textContent = originalText.replace(/(\d+(\.\d+)?)/g, (match) => {
                const num = parseFloat(match);
                const scaled = (num * ratio);
                return Number.isInteger(scaled) ? scaled : scaled.toFixed(1);
            });
        }
    }

    const btnDec = document.getElementById('btnDecreaseServings');
    const btnInc = document.getElementById('btnIncreaseServings');
    if (btnDec) btnDec.addEventListener('click', () => updateServings(currentServings - 1));
    if (btnInc) btnInc.addEventListener('click', () => updateServings(currentServings + 1));
});
</script>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
