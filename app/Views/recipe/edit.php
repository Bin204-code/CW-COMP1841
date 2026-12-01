<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/recipe/show/<?= (int)$recipe->id ?>" class="text-decoration-none"><?= Helper::escape($recipe->title) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit Recipe</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <!-- Header Card -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h1 class="font-serif display-6 fw-bold mb-1">Edit Recipe</h1>
                    <p class="text-muted small mb-0">Modify instructions, cooking times, or replace photos.</p>
                </div>
                <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$recipe->id ?>" class="btn btn-outline-secondary btn-sm">&larr; Back to Recipe</a>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <form action="<?= BASE_URL ?>/recipe/update/<?= (int)$recipe->id ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <!-- CSRF Token (Defect D3 Fix) -->
                    <input type="hidden" name="csrf_token" value="<?= Helper::generateCsrfToken() ?>">

                    <!-- Recipe Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-semibold">Recipe Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control form-control-lg" value="<?= Helper::escape($recipe->title) ?>" required>
                    </div>

                    <!-- Category & Course -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-semibold">Cuisine Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">-- Select Cuisine --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>" <?= ((int)$recipe->category_id === (int)$cat['id']) ? 'selected' : '' ?>>
                                        <?= Helper::escape($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="course_id" class="form-label fw-semibold">Meal Course / Style</label>
                            <select name="course_id" id="course_id" class="form-select">
                                <option value="">-- Select Course --</option>
                                <?php foreach ($courses as $cs): ?>
                                    <option value="<?= (int)$cs['id'] ?>" <?= ((int)$recipe->course_id === (int)$cs['id']) ? 'selected' : '' ?>>
                                        <?= Helper::escape($cs['course_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Prep, Cook, Servings, Difficulty -->
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <label for="prep_time" class="form-label fw-semibold">Prep Time (mins)</label>
                            <input type="number" name="prep_time" id="prep_time" class="form-control" value="<?= (int)$recipe->prep_time ?>" min="1" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="cook_time" class="form-label fw-semibold">Cook Time (mins)</label>
                            <input type="number" name="cook_time" id="cook_time" class="form-control" value="<?= (int)$recipe->cook_time ?>" min="0" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="servings" class="form-label fw-semibold">Servings</label>
                            <input type="number" name="servings" id="servings" class="form-control" value="<?= (int)$recipe->servings ?>" min="1" required>
                        </div>
                        <div class="col-6 col-md-3">
                            <label for="difficulty" class="form-label fw-semibold">Difficulty Level</label>
                            <select name="difficulty" id="difficulty" class="form-select">
                                <option value="Easy" <?= ($recipe->difficulty === 'Easy') ? 'selected' : '' ?>>Easy</option>
                                <option value="Medium" <?= ($recipe->difficulty === 'Medium') ? 'selected' : '' ?>>Medium</option>
                                <option value="Hard" <?= ($recipe->difficulty === 'Hard') ? 'selected' : '' ?>>Hard</option>
                            </select>
                        </div>
                    </div>

                    <!-- Summary -->
                    <div class="mb-3">
                        <label for="summary" class="form-label fw-semibold">Short Summary / Teaser <span class="text-danger">*</span></label>
                        <textarea name="summary" id="summary" class="form-control" rows="2" required><?= Helper::escape($recipe->summary) ?></textarea>
                    </div>

                    <!-- Ingredients -->
                    <div class="mb-3">
                        <label for="ingredients" class="form-label fw-semibold">Required Ingredients <span class="text-danger">*</span></label>
                        <textarea name="ingredients" id="ingredients" class="form-control font-monospace" rows="6" required><?= Helper::escape($recipe->ingredients) ?></textarea>
                    </div>

                    <!-- Instructions -->
                    <div class="mb-3">
                        <label for="instructions" class="form-label fw-semibold">Step-by-Step Instructions <span class="text-danger">*</span></label>
                        <textarea name="instructions" id="instructions" class="form-control" rows="8" required><?= Helper::escape($recipe->instructions) ?></textarea>
                    </div>

                    <!-- Current Image Preview & Replacement -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold d-block">Dish Image / Screenshot</label>
                        <?php if (!empty($recipe->image_path)): ?>
                            <div class="d-flex align-items-center gap-3 p-3 bg-body-tertiary rounded-3 mb-2">
                                <img src="<?= Helper::assetUrl('public/uploads/recipes/' . $recipe->image_path) ?>" alt="Current image" class="rounded" style="width: 100px; height: 70px; object-fit: cover;">
                                <div>
                                    <div class="small fw-semibold">Current File: <?= Helper::escape($recipe->image_path) ?></div>
                                    <div class="text-muted small">Upload a new file below only if you want to replace this image.</div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <input type="file" name="dish_image" id="dish_image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                        <div class="form-text">Supported: JPG, PNG, WEBP, GIF. Maximum size: 2 MB.</div>
                    </div>

                    <!-- Submit & Actions -->
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$recipe->id ?>" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-culinary btn-lg px-4 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-check2-circle"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
