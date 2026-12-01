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
            <li class="breadcrumb-item active" aria-current="page">Manage Meal Courses</li>
        </ol>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="font-serif h3 fw-bold mb-1">Meal Courses &amp; Dining Styles</h1>
            <p class="text-muted small mb-0">Configure meal types such as Weeknight Dinners, Masterclasses, and Plant-Powered dishes.</p>
        </div>
        <a href="<?= BASE_URL ?>/course/create" class="btn btn-culinary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-circle me-1"></i> Add New Course
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 50px;">#</th>
                        <th scope="col">Course / Dining Type</th>
                        <th scope="col">Description</th>
                        <th scope="col" class="text-center">Recipes Count</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $cs): ?>
                        <tr>
                            <td><?= (int)$cs['id'] ?></td>
                            <td class="fw-bold"><?= Helper::escape($cs['course_name']) ?></td>
                            <td class="text-muted small"><?= Helper::escape($cs['description'] ?? 'No description provided.') ?></td>
                            <td class="text-center fw-bold">
                                <a href="<?= BASE_URL ?>?course=<?= (int)$cs['id'] ?>" class="badge bg-light text-dark border text-decoration-none" title="View recipes in this meal course">
                                    <?= (int)$cs['recipe_count'] ?> recipes <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                                </a>
                            </td>
                            <td class="text-end">
                                <a href="<?= BASE_URL ?>/course/edit/<?= (int)$cs['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                        onclick="openDeleteModal('<?= BASE_URL ?>/course/delete/<?= (int)$cs['id'] ?>', 'Course <?= addslashes(Helper::escape($cs['course_name'])) ?>')"
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
