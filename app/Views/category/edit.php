<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
require_once ROOT_PATH . '/app/Views/partials/admin_nav.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="font-serif h4 fw-bold mb-0">Edit Cuisine Category</h1>
                    <a href="<?= BASE_URL ?>/category/list" class="btn btn-outline-secondary btn-sm">&larr; Back</a>
                </div>

                <form action="<?= BASE_URL ?>/category/update/<?= (int)$category->id ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= Helper::generateCsrfToken() ?>">

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Cuisine Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" value="<?= Helper::escape($category->name) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="badge_color" class="form-label fw-semibold">Badge Color Theme</label>
                        <select name="badge_color" id="badge_color" class="form-select">
                            <option value="danger" <?= ($category->badge_color === 'danger') ? 'selected' : '' ?>>Red (Danger)</option>
                            <option value="success" <?= ($category->badge_color === 'success') ? 'selected' : '' ?>>Green (Success)</option>
                            <option value="primary" <?= ($category->badge_color === 'primary') ? 'selected' : '' ?>>Blue (Primary)</option>
                            <option value="warning" <?= ($category->badge_color === 'warning') ? 'selected' : '' ?>>Orange (Warning)</option>
                            <option value="info" <?= ($category->badge_color === 'info') ? 'selected' : '' ?>>Cyan (Info)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3"><?= Helper::escape($category->description) ?></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-culinary btn-lg">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
