<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <!-- Login Card -->
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-body">
                <div class="text-center mb-4">
                    <span class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-circle p-3 mb-2" style="width:60px;height:60px;">
                        <i class="bi bi-person-fill-lock fs-3" aria-hidden="true"></i>
                    </span>
                    <h1 class="font-serif h3 fw-bold mb-1">Chef &amp; Member Login</h1>
                    <p class="text-muted small">Sign in to share and manage your culinary recipes.</p>
                </div>

                <form action="<?= BASE_URL ?>/user/loginPost" method="POST">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?= Helper::generateCsrfToken() ?>">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" id="email" class="form-control form-control-lg" placeholder="name@domain.com" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-culinary btn-lg shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Account
                        </button>
                    </div>
                </form>

                <div class="text-center small text-muted border-top pt-3">
                    Don't have an account yet? <a href="<?= BASE_URL ?>/user/register" class="fw-bold text-danger text-decoration-none">Join Free</a>
                </div>
            </div>

            <!-- Demo Quick Login Helper (Required for Coursework Marker) -->
            <div class="card border-0 shadow-sm rounded-4 p-3 mt-4 bg-body-tertiary">
                <div class="fw-bold small text-body mb-2 d-flex align-items-center gap-1">
                    <i class="bi bi-info-circle-fill text-primary"></i> Coursework Demo Credentials:
                </div>
                <div class="d-flex flex-column gap-2 small">
                    <div class="p-2 bg-body rounded border">
                        <span class="badge bg-danger">Administrator:</span>
                        <code>admin@greenwichgourmet.ac.uk</code> / <code>password</code>
                    </div>
                    <div class="p-2 bg-body rounded border">
                        <span class="badge bg-success">Student Chef:</span>
                        <code>chef.alex@greenwich.edu.vn</code> / <code>password</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>