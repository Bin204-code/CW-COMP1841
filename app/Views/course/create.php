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
                    <h1 class="font-serif h4 fw-bold mb-0">Create Meal Course</h1>
                    <a href="<?= BASE_URL ?>/course/list" class="btn btn-outline-secondary btn-sm">&larr; Back</a>
                </div>

                <form action="<?= BASE_URL ?>/course/store" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= Helper::generateCsrfToken() ?>">

                    <div class="mb-3">
                        <label for="course_name" class="form-label fw-semibold">Course / Style Name <span class="text-danger">*</span></label>
                        <input type="text" name="course_name" id="course_name" class="form-control" placeholder="e.g. Festive Holiday Feasts" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="Description of serving context, preparation style, or dietary intent..."></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-culinary btn-lg">Create Course</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
