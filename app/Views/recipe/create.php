<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
$currentUser = $_SESSION['user'] ?? null;
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-decoration-none">Home</a></li>
            <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/dashboard" class="text-decoration-none">Dashboard</a></li>
            <?php elseif ($currentUser): ?>
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/profile/<?= (int)$currentUser['id'] ?>" class="text-decoration-none">My Kitchen</a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page">Share New Recipe</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <!-- Header Card -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="font-serif display-6 fw-bold mb-1">Share a New Recipe</h1>
                    <p class="text-muted small mb-0">Contribute your culinary creation to the Greenwich community.</p>
                </div>
                <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary btn-sm">&larr; Cancel</a>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <form action="<?= BASE_URL ?>/recipe/store" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <!-- CSRF Token (Defect D3 Fix) -->
                    <input type="hidden" name="csrf_token" value="<?= Helper::generateCsrfToken() ?>">

                    <!-- Admin Author Override (Admin Role only) -->
                    <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                        <div class="mb-4 p-3 bg-danger-subtle rounded-3 border border-danger-subtle">
                            <label for="user_id" class="form-label fw-bold text-danger">Assign Author / Chef (Administrator Privilege):</label>
                            <select name="user_id" id="user_id" class="form-select">
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= (int)$u['id'] ?>" <?= ((int)$currentUser['id'] === (int)$u['id']) ? 'selected' : '' ?>>
                                        <?= Helper::escape($u['full_name']) ?> (@<?= Helper::escape($u['user_name']) ?>) — <?= Helper::escape($u['role']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <!-- Recipe Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Recipe Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control form-control-lg" placeholder="e.g. Classic Roman Spaghetti alla Carbonara" required>
                    </div>

                    <!-- Category & Course -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-semibold">Cuisine Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Select Cuisine --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>"><?= Helper::escape($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="course_id" class="form-label fw-semibold">Meal Course / Style</label>
                            <select name="course_id" id="course_id" class="form-select">
                                <option value="">-- Select Course --</option>
                                <?php foreach ($courses as $cs): ?>
                                    <option value="<?= (int)$cs['id'] ?>"><?= Helper::escape($cs['course_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Prep, Cook, Servings, Difficulty -->
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <label for="prep_time" class="form-label fw-semibold">Prep Time (mins)</label>
                            <input type="number" name="prep_time" id="prep_time" class="form-control" value="15" min="1" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="cook_time" class="form-label fw-semibold">Cook Time (mins)</label>
                            <input type="number" name="cook_time" id="cook_time" class="form-control" value="30" min="0" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="servings" class="form-label fw-semibold">Servings</label>
                            <input type="number" name="servings" id="servings" class="form-control" value="4" min="1" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="difficulty" class="form-label fw-semibold">Difficulty Level</label>
                            <select name="difficulty" id="difficulty" class="form-select">
                                <option value="Easy">Easy</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="Hard">Hard</option>
                            </select>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="mb-3">
                        <label for="summary" class="form-label fw-semibold">Short Summary / Teaser <span class="text-danger">*</span></label>
                        <textarea name="summary" id="summary" class="form-control" rows="2" placeholder="A one- or two-sentence description highlighting taste, texture, and origin..." required></textarea>
                    </div>

                    <!-- Ingredients -->
                    <div class="mb-3">
                        <label for="ingredients" class="form-label fw-semibold">Required Ingredients <span class="text-danger">*</span></label>
                        <textarea name="ingredients" id="ingredients" class="form-control font-monospace" rows="6" placeholder="• 400g Spaghetti&#10;• 150g Guanciale, cubed&#10;• 4 Egg yolks&#10;• 80g Pecorino Romano cheese&#10;• Fresh cracked black pepper" required></textarea>
                        <div class="form-text">List each ingredient on a new line with measurements.</div>
                    </div>

                    <!-- Instructions -->
                    <div class="mb-3">
                        <label for="instructions" class="form-label fw-semibold">Step-by-Step Instructions <span class="text-danger">*</span></label>
                        <textarea name="instructions" id="instructions" class="form-control" rows="8" placeholder="1. Bring a pot of water to a boil...&#10;2. In a skillet, crisp the pork...&#10;3. Emulsify egg yolks and grated cheese..." required></textarea>
                        <div class="form-text">Number your steps chronologically from preparation to plating.</div>
                    </div>

                    <!-- Dish Image Upload -->
                    <div class="mb-4">
                        <label for="dish_image" class="form-label fw-semibold">Dish Photo / Screenshot</label>
                        <input type="file" name="dish_image" id="dish_image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                        <div class="form-text">Supported formats: JPG, PNG, WEBP, GIF. Maximum file size: 2 MB. Binary MIME header is verified.</div>
                    </div>

                    <!-- Submit & Actions -->
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-culinary btn-lg px-4 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-cloud-arrow-up-fill"></i> Publish Recipe
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
