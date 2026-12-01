<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
require_once ROOT_PATH . '/app/Views/partials/admin_nav.php';
$currentUser = $_SESSION['user'] ?? null;
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="font-serif h3 fw-bold mb-1">Culinary Platform Dashboard</h1>
            <p class="text-muted small mb-0">System administration, metrics, and content management for Greenwich Gourmet Hub.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>/recipe/create" class="btn btn-culinary btn-sm rounded-pill px-3">
                <i class="bi bi-plus-lg me-1"></i> New Recipe
            </a>
            <a href="<?= BASE_URL ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-eye me-1"></i> Live Site
            </a>
        </div>
    </div>

    <!-- Metric Stat Cards -->
    <div class="row row-cols-2 row-cols-lg-5 g-3 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-body text-center">
                <i class="bi bi-journal-richtext text-danger fs-3 mb-1"></i>
                <div class="display-6 fw-bold text-body"><?= (int)$totalRecipes ?></div>
                <div class="text-muted small fw-semibold">Recipes</div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-body text-center">
                <i class="bi bi-people text-primary fs-3 mb-1"></i>
                <div class="display-6 fw-bold text-body"><?= (int)$totalChefs ?></div>
                <div class="text-muted small fw-semibold">Chefs / Authors</div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-body text-center">
                <i class="bi bi-tags text-warning fs-3 mb-1"></i>
                <div class="display-6 fw-bold text-body"><?= (int)$totalCuisines ?></div>
                <div class="text-muted small fw-semibold">Cuisines</div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-body text-center">
                <i class="bi bi-card-checklist text-info fs-3 mb-1"></i>
                <div class="display-6 fw-bold text-body"><?= (int)$totalCourses ?></div>
                <div class="text-muted small fw-semibold">Meal Courses</div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-body text-center">
                <i class="bi bi-inbox text-success fs-3 mb-1"></i>
                <div class="display-6 fw-bold <?= ($unreadMessages > 0) ? 'text-danger' : 'text-body' ?>">
                    <?= (int)$unreadMessages ?>
                </div>
                <div class="text-muted small fw-semibold">Unread Inquiries</div>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Management Grid -->
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-body mb-4">
        <h2 class="h5 font-serif fw-bold mb-3">Management Consoles</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
            <div class="col">
                <a href="<?= BASE_URL ?>/category/list" class="btn btn-outline-warning w-100 p-3 text-start d-flex align-items-center gap-3 rounded-3 text-decoration-none">
                    <i class="bi bi-tags-fill fs-3"></i>
                    <div>
                        <div class="fw-bold">Cuisines</div>
                        <div class="small text-muted">Manage global cuisines</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="<?= BASE_URL ?>/course/list" class="btn btn-outline-info w-100 p-3 text-start d-flex align-items-center gap-3 rounded-3 text-decoration-none">
                    <i class="bi bi-card-checklist fs-3"></i>
                    <div>
                        <div class="fw-bold">Courses</div>
                        <div class="small text-muted">Manage meal courses</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="<?= BASE_URL ?>/user/list" class="btn btn-outline-primary w-100 p-3 text-start d-flex align-items-center gap-3 rounded-3 text-decoration-none">
                    <i class="bi bi-people-fill fs-3"></i>
                    <div>
                        <div class="fw-bold">Chefs &amp; Users</div>
                        <div class="small text-muted">User accounts registry</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="<?= BASE_URL ?>/contact/list" class="btn btn-outline-success w-100 p-3 text-start d-flex align-items-center gap-3 rounded-3 text-decoration-none">
                    <i class="bi bi-inbox-fill fs-3"></i>
                    <div>
                        <div class="fw-bold">Inquiries</div>
                        <div class="small text-muted">Moderate student messages</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity Tables -->
    <div class="row g-4">
        <!-- Recent Recipes -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-body h-100">
                <div class="card-header bg-transparent border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h3 class="h6 font-serif fw-bold mb-0">Recent Recipes</h3>
                    <a href="<?= BASE_URL ?>" class="small text-danger text-decoration-none">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Author / Chef</th>
                                <th>Cuisine</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentRecipes as $r): ?>
                                <tr>
                                    <td class="fw-bold">
                                        <a href="<?= BASE_URL ?>/recipe/show/<?= (int)$r['id'] ?>" class="text-body text-decoration-none">
                                            <?= Helper::escape($r['title']) ?>
                                        </a>
                                    </td>
                                    <td><?= Helper::escape($r['chef_name'] ?? 'Chef') ?></td>
                                    <td>
                                        <span class="badge bg-danger-subtle text-danger border">
                                            <?= Helper::escape($r['category_name'] ?? 'General') ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="<?= BASE_URL ?>/recipe/edit/<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Contact Inquiries -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-body h-100">
                <div class="card-header bg-transparent border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h3 class="h6 font-serif fw-bold mb-0">Recent Inquiries</h3>
                    <a href="<?= BASE_URL ?>/contact/list" class="small text-danger text-decoration-none">Inbox</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>Sender</th>
                                <th>Subject</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentMessages)): ?>
                                <tr><td colspan="3" class="text-center py-3 text-muted">No messages</td></tr>
                            <?php else: ?>
                                <?php foreach ($recentMessages as $msg): ?>
                                    <tr>
                                        <td><?= Helper::escape($msg['sender_name']) ?></td>
                                        <td>
                                            <a href="<?= BASE_URL ?>/contact/show/<?= (int)$msg['id'] ?>" class="text-body text-decoration-none">
                                                <?= Helper::escape(substr($msg['subject'], 0, 24)) ?>...
                                            </a>
                                        </td>
                                        <td class="text-end">
                                            <?php if ((int)$msg['is_read'] === 0): ?>
                                                <span class="badge bg-danger">New</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary-subtle text-secondary">Read</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
