<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <header class="text-center mb-5">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold mb-2">Legal Compliance</span>
                <h1 class="font-serif display-5 fw-bold mb-3">Website Accessibility Statement</h1>
                <p class="lead text-muted">Committed to digital inclusion under the UK Equality Act 2010 and WCAG 2.2 AA standards.</p>
            </header>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <h2 class="h5 font-serif fw-bold text-success mb-3">1. Compliance Status &amp; Standards</h2>
                <p>
                    Greenwich Gourmet Hub is designed to comply with the <strong>Equality Act 2010</strong> and the <strong>Public Sector Bodies (Websites and Mobile Applications) Accessibility Regulations 2018</strong>. Our digital platform is developed against the <strong>Web Content Accessibility Guidelines (WCAG) 2.2 Level AA</strong>.
                </p>

                <h2 class="h5 font-serif fw-bold text-success mt-4 mb-3">2. Core Accessibility Provisions</h2>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item bg-transparent px-0 py-2">
                        <strong>Perceivable (Guideline 1.1 - Text Alternatives):</strong> All dish photographs and chef avatars include descriptive <code>alt</code> text. Decorative icons feature <code>aria-hidden="true"</code>.
                    </li>
                    <li class="list-group-item bg-transparent px-0 py-2">
                        <strong>Operable (Guideline 2.1 - Keyboard Accessibility):</strong> All interactive components—such as modal dialogs, search inputs, dropdown menus, and recipe actions—are operable using standard keyboard navigation (Tab, Enter, Space, Escape).
                    </li>
                    <li class="list-group-item bg-transparent px-0 py-2">
                        <strong>Navigable (Guideline 2.4 - Landmark Elements):</strong> A prominent <em>"Skip to main culinary content"</em> link is positioned at the top of every document to allow screen reader users to bypass repetitive navigation bars.
                    </li>
                    <li class="list-group-item bg-transparent px-0 py-2">
                        <strong>Contrast &amp; Legibility (Guideline 1.4):</strong> Normal text elements maintain contrast ratios well exceeding the mandatory 4.5:1 ratio against background colors. Both light and dark color schemes have been calibrated to minimize visual fatigue.
                    </li>
                </ul>

                <h2 class="h5 font-serif fw-bold text-success mt-4 mb-3">3. Feedback &amp; Contact</h2>
                <p class="text-muted small">
                    If you experience any accessibility barriers or require recipe instructions in an alternative format, please submit an inquiry via our <a href="<?= BASE_URL ?>/contact/create" class="text-danger fw-semibold">Contact Administrator Form</a>.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
