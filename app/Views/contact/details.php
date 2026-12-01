<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
require_once ROOT_PATH . '/app/Views/partials/admin_nav.php';
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/contact/list">Inquiry Inbox</a></li>
            <li class="breadcrumb-item active" aria-current="page">View Inquiry</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
                    <div>
                        <span class="badge bg-success-subtle text-success mb-2">Logged in Database</span>
                        <h1 class="font-serif h3 fw-bold mb-1"><?= Helper::escape($message->subject) ?></h1>
                        <div class="text-muted small">
                            Received on <?= date('l, d F Y at H:i', strtotime($message->created_at)) ?>
                        </div>
                    </div>
                    <a href="<?= BASE_URL ?>/contact/list" class="btn btn-outline-secondary btn-sm">&larr; Back to Inbox</a>
                </div>

                <!-- Sender Meta -->
                <div class="card bg-body-tertiary border-0 rounded-3 p-3 mb-4">
                    <div class="row g-2 small">
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Sender Name:</span>
                            <strong class="text-body"><?= Helper::escape($message->sender_name) ?></strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted d-block">Sender Email:</span>
                            <a href="mailto:<?= Helper::escape($message->sender_email) ?>" class="text-danger fw-semibold">
                                <?= Helper::escape($message->sender_email) ?>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Message Body -->
                <div class="mb-4">
                    <h2 class="h6 text-uppercase fw-bold text-muted mb-2">Message Content:</h2>
                    <div class="p-4 bg-body-tertiary rounded-3" style="white-space: pre-line; line-height: 1.8;">
                        <?= Helper::escape($message->message) ?>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="mailto:<?= Helper::escape($message->sender_email) ?>?subject=RE: <?= urlencode(Helper::escape($message->subject)) ?>" class="btn btn-culinary">
                        <i class="bi bi-reply-fill me-1"></i> Reply via Email
                    </a>
                    <button type="button" class="btn btn-outline-danger" 
                            onclick="openDeleteModal('<?= BASE_URL ?>/contact/delete/<?= (int)$message->id ?>', 'Inquiry from <?= addslashes(Helper::escape($message->sender_name)) ?>')">
                        <i class="bi bi-trash me-1"></i> Delete Message
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
