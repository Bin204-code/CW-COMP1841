<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <header class="text-center mb-5">
                <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold mb-2">Platform Background</span>
                <h1 class="font-serif display-5 fw-bold mb-3">About Greenwich Gourmet Hub</h1>
                <p class="lead text-muted">A dedicated culinary platform repurposing lab CRUD engines into a thriving recipe community.</p>
            </header>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body mb-4">
                <h2 class="font-serif h4 fw-bold text-danger mb-3">Project Genesis &amp; Greenwich IT Solutions</h2>
                <p>
                    Following a strategic assessment by Greenwich IT Solutions, our team repurposed the lab-built Jokes CRUD engine into <strong>Greenwich Gourmet Hub</strong>. While jokes lacked commercial sustainability, the underlying data-driven architecture—utilising pure PHP PDO, an object-oriented MVC router, and relational database integrity—provided the foundation for a premier culinary platform.
                </p>

                <h2 class="font-serif h4 fw-bold text-primary mt-4 mb-3">Key Technical Architecture Highlights</h2>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-body-tertiary rounded-3 border h-100">
                            <h3 class="h6 fw-bold mb-1"><i class="bi bi-diagram-3-fill text-primary me-2"></i> Custom MVC Architecture</h3>
                            <p class="small text-muted mb-0">Clean separation of concerns with front controller routing (<code>App.php</code>), base controller (<code>Controller.php</code>), and repository data access pattern.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-body-tertiary rounded-3 border h-100">
                            <h3 class="h6 fw-bold mb-1"><i class="bi bi-shield-lock-fill text-success me-2"></i> Robust PDO Security</h3>
                            <p class="small text-muted mb-0">100% prepared statements with parameter binding to prevent SQL injection, bcrypt password hashing, and CSRF token defenses.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-body-tertiary rounded-3 border h-100">
                            <h3 class="h6 fw-bold mb-1"><i class="bi bi-file-earmark-image-fill text-warning me-2"></i> Verified Image Uploads</h3>
                            <p class="small text-muted mb-0">Strict binary MIME inspection via <code>finfo_file()</code>, file size controls (2 MB limit), and automatic deletion of superseded files on disk.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-body-tertiary rounded-3 border h-100">
                            <h3 class="h6 fw-bold mb-1"><i class="bi bi-universal-access text-info me-2"></i> Universal Accessibility</h3>
                            <p class="small text-muted mb-0">Built to satisfy WCAG 2.2 Level AA accessibility standards with visible focus outlines, semantic landmark tags, and high-contrast color palettes.</p>
                        </div>
                    </div>
                </div>

                <div class="text-center pt-3 border-top">
                    <a href="<?= BASE_URL ?>" class="btn btn-culinary rounded-pill px-4">Explore Recipes</a>
                    <a href="<?= BASE_URL ?>/contact/create" class="btn btn-outline-secondary rounded-pill px-4 ms-2">Contact System Administrator</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
