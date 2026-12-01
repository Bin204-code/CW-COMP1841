<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
require_once ROOT_PATH . '/app/Views/partials/admin_nav.php';
$currentUser = $_SESSION['user'] ?? null;
?>

<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Manage Chefs &amp; Users</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="font-serif h3 fw-bold mb-1">Manage Chefs &amp; Users</h1>
            <p class="text-muted small mb-0">Review registered culinary authors, roles, and recipe contributions.</p>
        </div>
        <a href="<?= BASE_URL ?>/user/register" class="btn btn-culinary btn-sm rounded-pill px-3">
            <i class="bi bi-person-plus me-1"></i> Add New User
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 60px;">Avatar</th>
                        <th scope="col">Full Name &amp; Username</th>
                        <th scope="col">Email Address</th>
                        <th scope="col">Role</th>
                        <th scope="col">Title / Specialty</th>
                        <th scope="col" class="text-center">Recipes</th>
                        <th scope="col">Joined</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <img src="<?= Helper::assetUrl('public/uploads/chefs/' . $u['profile_image']) ?>" 
                                     alt="<?= Helper::escape($u['full_name']) ?>" 
                                     class="avatar-sm border">
                            </td>
                            <td>
                                <div class="fw-bold"><?= Helper::escape($u['full_name']) ?></div>
                                <div class="text-muted small">@<?= Helper::escape($u['user_name']) ?></div>
                            </td>
                            <td>
                                <a href="mailto:<?= Helper::escape($u['email']) ?>" class="text-decoration-none">
                                    <?= Helper::escape($u['email']) ?>
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-<?= ($u['role'] === 'admin') ? 'danger' : 'primary' ?>-subtle text-<?= ($u['role'] === 'admin') ? 'danger' : 'primary' ?> border">
                                    <?= Helper::escape(strtoupper($u['role'])) ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?= Helper::escape($u['chef_title'] ?? 'Member') ?></td>
                            <td class="text-center fw-bold">
                                <a href="<?= BASE_URL ?>/user/profile/<?= (int)$u['id'] ?>" class="badge bg-light text-dark border text-decoration-none" title="View recipes by this chef">
                                    <?= (int)$u['recipe_count'] ?> recipes <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                </a>
                            </td>
                            <td class="small text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td class="text-end">
                                <a href="<?= BASE_URL ?>/user/profile/<?= (int)$u['id'] ?>" class="btn btn-sm btn-outline-primary" title="View Profile">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <?php if ((int)$currentUser['id'] !== (int)$u['id']): ?>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="openDeleteModal('<?= BASE_URL ?>/user/delete/<?= (int)$u['id'] ?>', 'User <?= addslashes(Helper::escape($u['full_name'])) ?>')"
                                            title="Delete User">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
