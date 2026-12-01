<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Contact Admin</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-body">
                <div class="text-center mb-4">
                    <span class="d-inline-flex align-items-center justify-content-center bg-warning-subtle text-warning rounded-circle p-3 mb-2" style="width:60px;height:60px;">
                        <i class="bi bi-chat-heart-fill fs-3" aria-hidden="true"></i>
                    </span>
                    <h1 class="font-serif h3 fw-bold mb-1">Contact Platform Administrator</h1>
                    <p class="text-muted small">Send inquiries, recipe questions, workshop collaborations, or feedback directly to system administrators.</p>
                </div>

                <?php $currentUser = $_SESSION['user'] ?? null; ?>
                <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                    <div class="alert alert-info d-flex align-items-center justify-content-between mb-4 rounded-3 border-0 shadow-sm">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <div class="small">You are logged in as <strong>Administrator</strong>. You can view and manage all student messages in the <a href="<?= BASE_URL ?>/contact/list" class="alert-link fw-bold text-decoration-underline">Inquiries Inbox</a>.</div>
                        </div>
                        <a href="<?= BASE_URL ?>/contact/list" class="btn btn-sm btn-primary rounded-pill px-3 text-nowrap">Open Inbox</a>
                    </div>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>/contact/store" method="POST" class="needs-validation" novalidate>
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?= Helper::generateCsrfToken() ?>">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="sender_name" class="form-label fw-semibold">Your Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="sender_name" id="sender_name" class="form-control" placeholder="e.g. Alice Smith" value="<?= Helper::escape($currentUser['full_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="sender_email" class="form-label fw-semibold">Your Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="sender_email" id="sender_email" class="form-control" placeholder="alice@greenwich.edu.vn" value="<?= Helper::escape($currentUser['email'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label fw-semibold">Subject / Topic <span class="text-danger">*</span></label>
                        <select name="subject" id="subject" class="form-select" required>
                            <option value="">-- Choose Subject --</option>
                            <option value="Recipe Feedback & Suggestion">Recipe Feedback &amp; Suggestion</option>
                            <option value="Culinary Workshop Collaboration">Culinary Workshop Collaboration</option>
                            <option value="Technical Inquiry & Account Help">Technical Inquiry &amp; Account Help</option>
                            <option value="General Question to Administrator">General Question to Administrator</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold">Your Message <span class="text-danger">*</span></label>
                        <textarea name="message" id="message" class="form-control" rows="5" placeholder="Write your message details here..." required></textarea>
                    </div>

                    <!-- UK GDPR Compliance Consent Checkbox -->
                    <div class="p-3 bg-body-tertiary rounded-3 mb-4 border">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="gdpr_consent" id="gdpr_consent" value="1" required>
                            <label class="form-check-label small text-muted" for="gdpr_consent">
                                <strong>UK GDPR Consent Agreement:</strong> I acknowledge and give consent for my submitted name, email address, and inquiry to be processed and stored in the Greenwich Gourmet Hub database solely for administrative support per the <a href="<?= BASE_URL ?>/home/privacy" target="_blank" class="text-danger">Privacy Notice</a> and Data Protection Act 2018.
                            </label>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-culinary btn-lg shadow-sm">
                            <i class="bi bi-send-fill me-1"></i> Send Inquiry to Administrator
                        </button>
                        <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Return to Recipe Hub
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
