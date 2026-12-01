<?php
/**
 * @var string $pageTitle
 */
?>
<div class="container-fluid my-4">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between mb-4 page-header-breadcrumb">
        <div>
            <h1 class="page-title fw-semibold fs-22 mb-1"><?= htmlspecialchars($pageTitle) ?></h1>
            <p class="text-muted mb-0">Join the student forum to ask coursework questions and collaborate</p>
        </div>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Register</li>
            </ol>
        </nav>
    </div>

    <!-- Registration Card -->
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8 col-md-10">
            <div class="card custom-card shadow-sm border border-primary-light">
                <div class="card-header justify-content-between">
                    <div class="card-title">Student Registration Details</div>
                </div>
                <div class="card-body p-4">
                    <form action="<?= BASE_URL ?>/user/createAccount" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        
                        <div class="row">
                            <!-- Full Name -->
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label fw-semibold">Full Name:</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" placeholder="e.g. John Doe" required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <!-- Username -->
                            <div class="col-md-6 mb-3">
                                <label for="user_name" class="form-label fw-semibold">Username:</label>
                                <input type="text" class="form-control" id="user_name" name="user_name" placeholder="e.g. johndoe" required>
                                <div class="invalid-feedback">Please select a unique username.</div>
                            </div>
                        </div>

                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Student Email Address:</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="e.g. johndoe@greenwich.edu.vn" required>
                            <div class="invalid-feedback">Please provide a valid email address.</div>
                        </div>

                        <div class="row">
                            <!-- Student ID -->
                            <div class="col-md-6 mb-3">
                                <label for="student_code" class="form-label fw-semibold">Student ID (e.g., GCD190876):</label>
                                <input type="text" class="form-control" id="student_code" name="student_code" placeholder="e.g. GCD190876">
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone Number:</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="e.g. +84912345678">
                            </div>
                        </div>

                        <div class="row">
                            <!-- Class / Cohort -->
                            <div class="col-md-12 mb-3">
                                <label for="class_name" class="form-label fw-semibold">Class / Cohort:</label>
                                <input type="text" class="form-control" id="class_name" name="class_name" placeholder="e.g. GCD0904 or Computing Year 2">
                            </div>
                        </div>

                        <!-- Bio Description -->
                        <div class="mb-3">
                            <label for="bio" class="form-label fw-semibold">Short Bio / Introduction:</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Briefly describe your programming interests..."></textarea>
                        </div>

                        <div class="row">
                            <!-- Password -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Password:</label>
                                <input type="password" class="form-control" id="password" name="password" minlength="6" placeholder="At least 6 characters" required>
                                <div class="invalid-feedback">Password must be at least 6 characters long.</div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label fw-semibold">Confirm Password:</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Verify password" required>
                                <div class="invalid-feedback">Please repeat your password.</div>
                            </div>
                        </div>

                        <!-- Role assignment - visible only to Admin -->
                        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                            <div class="mb-3">
                                <label for="role" class="form-label fw-semibold">Account Role (Admin Override):</label>
                                <select class="form-select" id="role" name="role">
                                    <option value="student" selected>Student</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                        <?php endif; ?>

                        <!-- Profile Avatar File Upload -->
                        <div class="mb-4">
                            <label for="profile_image" class="form-label fw-semibold">Upload Profile Avatar (Optional, max 2MB):</label>
                            <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                            <small class="text-muted">Allowed formats: JPG, JPEG, PNG, GIF, WEBP. Maximum file size: 2MB.</small>
                        </div>

                        <!-- GDPR Policy Notice -->
                        <div class="alert alert-secondary fs-12 mb-4">
                            <i class="ri-shield-check-line align-middle me-1 text-success"></i>
                            <strong>GDPR & Brexit Privacy Notice:</strong> In compliance with the UK GDPR and the Data Protection Act 2018, the personal data collected here (name, email, profile image) will be stored securely and used exclusively to authenticate forum actions. By registering, you agree to these terms.
                        </div>

                        <div class="d-grid mb-3">
                            <button class="btn btn-primary btn-wave" type="submit">
                                <i class="ri-user-add-line me-1"></i> Register Account
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="fs-13 text-muted mb-0">Already registered? 
                                <a href="<?= BASE_URL ?>/user/login" class="text-primary fw-semibold">Log In here</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()
</script>