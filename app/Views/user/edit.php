<?php
/**
 * @var string $pageTitle
 * @var \App\Models\User $user
 * @var string $userRole
 */
?>
<div class="container-fluid my-4">
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between mb-4 page-header-breadcrumb">
        <div>
            <h1 class="page-title fw-semibold fs-22 mb-1"><?= htmlspecialchars($pageTitle) ?></h1>
            <p class="text-muted mb-0">Update account credentials and avatar image</p>
        </div>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Home</a></li>
                <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a></li>
                <?php else: ?>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/profile/<?= (int)$user->id ?>">My Kitchen</a></li>
                <?php endif; ?>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/user/list">Users</a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
            </ol>
        </nav>
    </div>

    <!-- Form -->
    <div class="row justify-content-center">
        <div class="col-xl-6 col-lg-8">
            <div class="card custom-card shadow-sm">
                <div class="card-header">
                    <div class="card-title">Modify Account Information</div>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/user/update/<?= $user->id ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="full_name" class="form-label fw-semibold">Full Name:</label>
                                <input type="text" class="form-control" id="full_name" name="full_name" value="<?= htmlspecialchars($user->full_name) ?>" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="user_name" class="form-label fw-semibold">Username:</label>
                                <input type="text" class="form-control" id="user_name" name="user_name" value="<?= htmlspecialchars($user->user_name) ?>" required>
                                <div class="invalid-feedback">Please enter a username.</div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address:</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user->email) ?>" required>
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>

                        <div class="row">
                            <!-- Student ID -->
                            <div class="col-md-6 mb-3">
                                <label for="student_code" class="form-label fw-semibold">Student ID:</label>
                                <input type="text" class="form-control" id="student_code" name="student_code" value="<?= htmlspecialchars($user->student_code ?? '') ?>" placeholder="e.g. GCD190876">
                            </div>

                            <!-- Phone Number -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone Number:</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($user->phone ?? '') ?>" placeholder="e.g. +84912345678">
                            </div>
                        </div>

                        <div class="row">
                            <!-- Class / Cohort -->
                            <div class="col-md-12 mb-3">
                                <label for="class_name" class="form-label fw-semibold">Class / Cohort:</label>
                                <input type="text" class="form-control" id="class_name" name="class_name" value="<?= htmlspecialchars($user->class_name ?? '') ?>" placeholder="e.g. GCD0904">
                            </div>
                        </div>

                        <!-- Bio Description -->
                        <div class="mb-3">
                            <label for="bio" class="form-label fw-semibold">Short Bio / Introduction:</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Briefly describe your programming interests..."><?= htmlspecialchars($user->bio ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">New Password (Leave blank to keep current password):</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password (optional)" minlength="6">
                            <div class="invalid-feedback">Password must be at least 6 characters.</div>
                        </div>

                        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                            <!-- Role assignment -->
                            <div class="mb-3">
                                <label for="role" class="form-label fw-semibold">Account Role (Admin only):</label>
                                <select class="form-select" id="role" name="role">
                                    <option value="student" <?= ($userRole === 'student') ? 'selected' : '' ?>>Student</option>
                                    <option value="admin" <?= ($userRole === 'admin') ? 'selected' : '' ?>>Administrator</option>
                                </select>
                            </div>
                        <?php endif; ?>

                        <!-- Current Avatar Preview -->
                        <div class="mb-3">
                            <label class="form-label d-block fw-semibold">Current Avatar Image:</label>
                            <?php 
                                $avatarUrl = (!empty($user->profile_image)) 
                                    ? (PUBLIC_FOLDER . '/uploads/' . $user->profile_image) 
                                    : (PUBLIC_FOLDER . '/assets/images/faces/9.jpg');
                            ?>
                            <img src="<?= $avatarUrl ?>" alt="Avatar" width="64" height="64" class="rounded-circle border mb-2 shadow-sm">
                        </div>

                        <!-- Upload profile picture -->
                        <div class="mb-4">
                            <label for="profile_image" class="form-label fw-semibold">Upload New Profile Image (Optional, max 2MB):</label>
                            <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                            <small class="text-muted">Allowed formats: JPG, JPEG, PNG, GIF, WEBP. Maximum file size: 2MB.</small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Save Changes
                            </button>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <a href="<?= BASE_URL ?>/user/list" class="btn btn-light">Cancel</a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/dashboard" class="btn btn-light">Cancel</a>
                            <?php endif; ?>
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
