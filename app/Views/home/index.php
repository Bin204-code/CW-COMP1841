<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
$currentUser = $_SESSION['user'] ?? null;
?>

<!-- Hero Banner -->
<section class="hero-banner" aria-label="Hero section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold mb-3 d-inline-flex align-items-center gap-1">
                    <i class="bi bi-award-fill"></i> COMP1841 Culinary CRUD Showcase
                </span>
                <h1 class="font-serif display-5 fw-bold mb-3 lh-sm">
                    Discover, Cook &amp; Share <span class="text-danger">Exquisite Recipes</span>
                </h1>
                <p class="lead text-muted mb-4">
                    Welcome to <strong>Greenwich Gourmet Hub</strong> — an open community where chefs, university culinary enthusiasts, and home cooks exchange artisanal recipes with detailed instructions, cooking times, and photos.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-culinary btn-lg rounded-pill px-4 shadow-sm d-inline-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle-fill"></i> Share Your Recipe
                    </a>
                    <a href="#recipe-feed" class="btn btn-outline-secondary btn-lg rounded-pill px-4">
                        Browse Collection (<?= (int)$totalRecipes ?>)
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <div class="position-relative d-inline-block">
                    <img src="<?= Helper::assetUrl('public/uploads/recipes/carbonara.jpg') ?>" alt="Featured Spaghetti alla Carbonara" class="img-fluid rounded-4 shadow-lg border border-3 border-body" style="max-height: 320px; width: 100%; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 m-3 p-2 bg-dark bg-opacity-75 text-white rounded-3 small text-start backdrop-blur">
                        <div class="fw-bold">Featured Dish</div>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i> Roman Spaghetti alla Carbonara</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter & Search Section -->
<section id="recipe-feed" class="py-4 border-bottom bg-body-tertiary">
    <div class="container">
        <form action="<?= BASE_URL ?>" method="GET" class="row g-2 align-items-center">
            <!-- Search Keyword -->
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-body"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" class="form-control" placeholder="Search recipe or ingredient..." value="<?= Helper::escape($searchQuery) ?>" aria-label="Search recipes">
                </div>
            </div>

            <!-- Cuisine Filter -->
            <div class="col-6 col-md-3">
                <select name="category" class="form-select" aria-label="Filter by cuisine category" onchange="this.form.submit()">
                    <option value="">All Cuisines</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= ($selectedCat === (int)$cat['id']) ? 'selected' : '' ?>>
                            <?= Helper::escape($cat['name']) ?> (<?= (int)$cat['recipe_count'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Course Filter -->
            <div class="col-6 col-md-3">
                <select name="course" class="form-select" aria-label="Filter by meal course" onchange="this.form.submit()">
                    <option value="">All Courses &amp; Styles</option>
                    <?php foreach ($courses as $cs): ?>
                        <option value="<?= (int)$cs['id'] ?>" <?= ($selectedCourse === (int)$cs['id']) ? 'selected' : '' ?>>
                            <?= Helper::escape($cs['course_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Sorting & Reset -->
            <div class="col-12 col-md-2 d-flex gap-2">
                <select name="sort" class="form-select" aria-label="Sort recipes" onchange="this.form.submit()">
                    <option value="newest" <?= ($selectedSort === 'newest') ? 'selected' : '' ?>>Newest First</option>
                    <option value="quickest" <?= ($selectedSort === 'quickest') ? 'selected' : '' ?>>Quickest Prep</option>
                    <option value="title" <?= ($selectedSort === 'title') ? 'selected' : '' ?>>Title (A-Z)</option>
                </select>

                <?php if (!empty($searchQuery) || $selectedCat || $selectedCourse || $selectedSort !== 'newest'): ?>
                    <a href="<?= BASE_URL ?>" class="btn btn-outline-danger" title="Clear all filters" aria-label="Clear filters">
                        <i class="bi bi-x-circle"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Quick Cuisine Filter Pills for Instant 1-Click Discovery -->
        <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
            <span class="small fw-semibold text-muted me-1"><i class="bi bi-funnel-fill me-1"></i>Quick Cuisines:</span>
            <a href="<?= BASE_URL ?>" class="badge rounded-pill px-3 py-2 text-decoration-none <?= empty($selectedCat) ? 'bg-danger text-white' : 'bg-body text-body border' ?>">
                All Cuisines
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= BASE_URL ?>?category=<?= (int)$cat['id'] ?>" class="badge rounded-pill px-3 py-2 text-decoration-none <?= ($selectedCat === (int)$cat['id']) ? 'bg-danger text-white' : 'bg-body text-body border' ?>">
                    <?= Helper::escape($cat['name']) ?> (<?= (int)$cat['recipe_count'] ?>)
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Recipes Grid Section -->
<section class="py-5">
    <div class="container">
        <!-- Section Header with Active Filter Tags -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="font-serif fw-bold mb-1">
                    <?php if (!empty($searchQuery)): ?>
                        Search Results for "<em><?= Helper::escape($searchQuery) ?></em>"
                    <?php else: ?>
                        Curated Culinary Recipes
                    <?php endif; ?>
                </h2>
                <p class="text-muted small mb-0">
                    Showing <?= count($recipes) ?> recipe<?= count($recipes) !== 1 ? 's' : '' ?> matching your criteria
                </p>
            </div>

            <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                <i class="bi bi-plus-lg me-1"></i> Add Recipe
            </a>
        </div>

        <?php if (empty($recipes)): ?>
            <!-- Empty Results State -->
            <div class="text-center py-5 my-4 bg-body-tertiary rounded-4 border p-5">
                <i class="bi bi-search text-muted display-4 d-block mb-3"></i>
                <h4 class="fw-bold">No recipes found</h4>
                <p class="text-muted max-w-500 mx-auto">
                    We could not find any culinary recipes matching your current search or filter combination.
                </p>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="<?= BASE_URL ?>" class="btn btn-secondary rounded-pill px-4">Clear Filters</a>
                    <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-culinary rounded-pill px-4">Publish a Recipe</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Cards Grid -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($recipes as $r): ?>
                    <div class="col">
                        <article class="card h-100 recipe-card bg-body shadow-sm">
                            <!-- Dish Image with Cooking Time Badge -->
                            <div class="recipe-card-img-wrapper">
                                <?php if (!empty($r['image_path'])): ?>
                                    <img src="<?= Helper::assetUrl('public/uploads/recipes/' . $r['image_path']) ?>" 
                                         alt="Prepared dish: <?= Helper::escape($r['title']) ?>" 
                                         class="recipe-card-img" 
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-secondary-subtle text-muted">
                                        <i class="bi bi-image fs-1" aria-hidden="true"></i>
                                    </div>
                                <?php endif; ?>

                                <span class="recipe-time-badge d-flex align-items-center gap-1">
                                    <i class="bi bi-clock-fill" aria-hidden="true"></i>
                                    <?= Helper::formatDuration((int)$r['prep_time'] + (int)$r['cook_time']) ?>
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="card-body d-flex flex-column p-4">
                                <!-- Cuisine & Course Tags -->
                                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                    <?php if (!empty($r['category_name'])): ?>
                                        <a href="<?= BASE_URL ?>?category=<?= (int)$r['category_id'] ?>" class="badge bg-<?= Helper::escape($r['badge_color'] ?? 'danger') ?>-subtle text-<?= Helper::escape($r['badge_color'] ?? 'danger') ?> border border-<?= Helper::escape($r['badge_color'] ?? 'danger') ?>-subtle text-decoration-none" title="Filter by <?= Helper::escape($r['category_name']) ?>">
                                            <?= Helper::escape($r['category_name']) ?>
                                        </a>
                                    <?php endif; ?>

                                    <?php if (!empty($r['course_name'])): ?>
                                        <a href="<?= BASE_URL ?>?course=<?= (int)$r['course_id'] ?>" class="badge bg-secondary-subtle text-secondary text-decoration-none" title="Filter by <?= Helper::escape($r['course_name']) ?>">
                                            <?= Helper::escape($r['course_name']) ?>
                                        </a>
                                    <?php endif; ?>

                                    <div class="ms-auto">
                                        <?= Helper::getDifficultyBadge($r['difficulty']) ?>
                                    </div>
                                </div>

                                <!-- Recipe Title -->
                                <h3 class="card-title font-serif h5 fw-bold mb-2">
                                    <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$r['id'] ?>" class="text-body text-decoration-none">
                                        <?= Helper::escape($r['title']) ?>
                                    </a>
                                </h3>

                                <!-- Summary Text -->
                                <p class="card-text text-muted small flex-grow-1 line-clamp-3">
                                    <?= Helper::escape($r['summary']) ?>
                                </p>

                                <hr class="my-3 opacity-25">

                                <!-- Author / Chef Info (Table Join Evidence) -->
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="<?= BASE_URL ?>/user/profile/<?= (int)$r['user_id'] ?>" class="d-flex align-items-center gap-2 text-decoration-none text-body">
                                        <img src="<?= Helper::assetUrl('public/uploads/chefs/' . ($r['chef_image'] ?? 'chef_default.png')) ?>" 
                                             alt="Chef <?= Helper::escape($r['chef_name'] ?? 'Author') ?>" 
                                             class="avatar-sm border">
                                        <div class="small">
                                            <div class="fw-bold lh-1"><?= Helper::escape($r['chef_name'] ?? 'Community Chef') ?></div>
                                            <span class="text-muted fs-8"><?= (int)$r['servings'] ?> servings</span>
                                        </div>
                                    </a>

                                    <!-- Quick Action Buttons -->
                                    <div class="d-flex align-items-center gap-1">
                                        <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-primary" aria-label="View details for <?= Helper::escape($r['title']) ?>">
                                            View
                                        </a>

                                        <?php if ($currentUser && ((int)$currentUser['id'] === (int)$r['user_id'] || ($currentUser['role'] ?? '') === 'admin')): ?>
                                            <a href="<?= BASE_URL ?>/recipe/edit/<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Edit recipe" aria-label="Edit recipe">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                    onclick="openDeleteModal('<?= BASE_URL ?>/recipe/delete/<?= (int)$r['id'] ?>', '<?= addslashes(Helper::escape($r['title'])) ?>')"
                                                    title="Delete recipe" aria-label="Delete recipe">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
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
    </div>
</section>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
