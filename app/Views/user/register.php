<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">
            <!-- Register Card -->
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-body">
                <div class="text-center mb-4">
                    <span class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-circle p-3 mb-2" style="width:60px;height:60px;">
                        <i class="bi bi-person-plus-fill fs-3" aria-hidden="true"></i>
                    </span>
                    <h1 class="font-serif h3 fw-bold mb-1">Create Chef Account</h1>
                    <p class="text-muted small">Join Greenwich Gourmet Hub to publish and collect recipes.</p>
                </div>

                <form action="<?= BASE_URL ?>/user/storeRegister" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?= Helper::generateCsrfToken() ?>">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="full_name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" id="full_name" class="form-control" placeholder="e.g. Alex Vance" required>
                        </div>
                        <div class="col-md-6">
                            <label for="user_name" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" name="user_name" id="user_name" class="form-control" placeholder="alexvance" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">University or Personal Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="student@greenwich.edu.vn" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Min. 6 characters" minlength="6" required>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Re-type password" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="chef_title" class="form-label fw-semibold">Chef Title / Specialty</label>
                            <input type="text" name="chef_title" id="chef_title" class="form-control" placeholder="e.g. Pastry Chef / Food Stylist">
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Contact Phone (Optional)</label>
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="+44...">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bio" class="form-label fw-semibold">Culinary Bio / Interests</label>
                        <textarea name="bio" id="bio" class="form-control" rows="2" placeholder="Tell other chefs about your culinary background, favourite cuisines, or cooking philosophy..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="profile_image" class="form-label fw-semibold">Profile Photo / Avatar</label>
                        <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                        <div class="form-text">Max size: 2 MB. Allowed: JPG, PNG, WEBP, GIF.</div>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-culinary btn-lg shadow-sm">
                            <i class="bi bi-person-check-fill me-1"></i> Register Free Account
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted border-top pt-3">
                    Already a registered chef? <a href="<?= BASE_URL ?>/user/login" class="fw-bold text-danger text-decoration-none">Sign In Here</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
