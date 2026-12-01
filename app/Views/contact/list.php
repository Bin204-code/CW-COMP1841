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
            <li class="breadcrumb-item active" aria-current="page">Inquiry Inbox</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="font-serif h3 fw-bold mb-1">Administrator Inquiry Inbox</h1>
            <p class="text-muted small mb-0">Review and moderate contact messages submitted by visitors and culinary students.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 100px;">Status</th>
                        <th scope="col">Sender</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Date Logged</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-1"></i> No contact messages logged yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <tr class="<?= ((int)$msg['is_read'] === 0) ? 'fw-semibold table-active' : '' ?>">
                                <td>
                                    <?php if ((int)$msg['is_read'] === 0): ?>
                                        <span class="badge bg-danger">Unread</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary">Read</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><?= Helper::escape($msg['sender_name']) ?></div>
                                    <div class="small text-muted font-monospace"><?= Helper::escape($msg['sender_email']) ?></div>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/contact/show/<?= (int)$msg['id'] ?>" class="text-body text-decoration-none">
                                        <?= Helper::escape($msg['subject']) ?>
                                    </a>
                                </td>
                                <td class="small text-muted"><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></td>
                                <td class="text-end">
                                    <a href="<?= BASE_URL ?>/contact/show/<?= (int)$msg['id'] ?>" class="btn btn-sm btn-outline-primary" title="Read Inquiry">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="openDeleteModal('<?= BASE_URL ?>/contact/delete/<?= (int)$msg['id'] ?>', 'Inquiry from <?= addslashes(Helper::escape($msg['sender_name'])) ?>')"
                                            title="Delete Inquiry">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
