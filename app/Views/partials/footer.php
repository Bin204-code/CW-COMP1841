    </main>

    <!-- Global Search Modal Dialog -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow border-0">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title font-serif d-flex align-items-center gap-2" id="searchModalLabel">
                        <i class="bi bi-search text-danger"></i> Search Recipes & Cuisines
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= BASE_URL ?>" method="GET">
                    <div class="modal-body p-4">
                        <label for="modalSearchInput" class="form-label fw-semibold">Keywords, Ingredients, or Cuisines:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary"><i class="bi bi-search"></i></span>
                            <input type="text" id="modalSearchInput" name="q" class="form-control form-control-lg" placeholder="e.g. Spaghetti, Pho, Ramen, Garlic..." autofocus required>
                        </div>
                        <div class="form-text mt-2 text-muted">
                            Searches across recipe titles, ingredient lists, and chef names.
                        </div>
                    </div>
                    <div class="modal-footer bg-body-tertiary border-top">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-culinary px-4">Find Recipes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Generic Confirmation Modal for Deletions -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title d-flex align-items-center gap-2" id="confirmDeleteModalLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i> Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-0 fs-6" id="deleteModalMessage">Are you sure you want to permanently delete this item? This action cannot be reversed.</p>
                </div>
                <div class="modal-footer bg-body-tertiary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Yes, Delete Permanently</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Website Global Footer -->
    <footer class="bg-body-tertiary border-top py-5 mt-auto" role="contentinfo">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-lg-5">
                    <div class="navbar-brand navbar-brand-logo mb-2 d-inline-block">
                        Greenwich <span class="text-secondary fw-normal">Gourmet</span>
                    </div>
                    <p class="text-muted small">
                        A modern, accessible culinary recipe-sharing platform developed by Greenwich IT Solutions. Built with pure PHP PDO, MariaDB/MySQL, and semantic HTML5.
                    </p>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
                            <i class="bi bi-universal-access"></i> WCAG 2.2 AA Compliant
                        </span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle d-inline-flex align-items-center gap-1">
                            <i class="bi bi-shield-check"></i> UK GDPR Ready
                        </span>
                    </div>
                </div>

                <div class="col-6 col-md-3 col-lg-3">
                    <h6 class="text-uppercase fw-bold text-body mb-3 fs-7">Explore Hub</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li><a href="<?= BASE_URL ?>" class="text-muted text-decoration-none">Latest Recipes</a></li>
                        <li><a href="<?= BASE_URL ?>/home/chefs" class="text-muted text-decoration-none">Community Chefs</a></li>
                        <li><a href="<?= BASE_URL ?>/recipe/create" class="text-muted text-decoration-none">Submit Recipe</a></li>
                        <li><a href="<?= BASE_URL ?>/contact/create" class="text-muted text-decoration-none">Contact Admin</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-3 col-lg-3">
                    <h6 class="text-uppercase fw-bold text-body mb-3 fs-7">Academic & Legal</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li><a href="<?= BASE_URL ?>/home/about" class="text-muted text-decoration-none">Project Overview</a></li>
                        <li><a href="<?= BASE_URL ?>/home/accessibility" class="text-muted text-decoration-none">Accessibility Policy</a></li>
                        <li><a href="<?= BASE_URL ?>/home/privacy" class="text-muted text-decoration-none">GDPR Privacy Notice</a></li>
                        <li><a href="https://github.com/greenwich-gourmet/culinary-hub" target="_blank" rel="noopener noreferrer" class="text-muted text-decoration-none"><i class="bi bi-github me-1"></i> Source Code</a></li>
                    </ul>
                </div>
            </div>

            <hr class="my-4 text-muted opacity-25">

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
                <div>&copy; <?= date('Y') ?> Greenwich Gourmet Hub. University of Greenwich IT Solutions.</div>
                <div>Engineered with pure PHP PDO • Model-View-Controller Architecture</div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Custom Theme & Utility Script -->
    <script>
        // 1. Light/Dark Theme Switcher with localStorage persistence
        const themeToggleBtn = document.getElementById('themeToggleBtn');
        const themeIcon = document.getElementById('themeIcon');
        const htmlElement = document.documentElement;

        function setTheme(theme) {
            htmlElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('gh_theme', theme);
            if (theme === 'dark') {
                themeIcon.className = 'bi bi-sun-fill text-warning';
            } else {
                themeIcon.className = 'bi bi-moon-stars-fill text-secondary';
            }
        }

        // Initialize theme
        const savedTheme = localStorage.getItem('gh_theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        setTheme(savedTheme);

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                const current = htmlElement.getAttribute('data-bs-theme');
                setTheme(current === 'dark' ? 'light' : 'dark');
            });
        }

        // 2. Generic Delete Confirmation Modal Handler
        function openDeleteModal(targetUrl, itemName) {
            const modalEl = document.getElementById('confirmDeleteModal');
            if (!modalEl) {
                if (confirm(`Are you sure you want to permanently delete "${itemName}"?`)) {
                    window.location.href = targetUrl;
                }
                return;
            }
            const modal = new bootstrap.Modal(modalEl);
            const messageEl = document.getElementById('deleteModalMessage');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            
            if (messageEl) messageEl.textContent = `Are you sure you want to permanently delete "${itemName}"? This action cannot be undone.`;
            if (confirmBtn) confirmBtn.href = targetUrl;
            modal.show();
        }

        // 3. Bootstrap 5 Form Client-side Validation (COMP1841 Requirement)
        document.querySelectorAll('form.needs-validation').forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    const firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                    }
                }
                form.classList.add('was-validated');
            }, false);
        });

        // 4. JavaScript Instant Image Preview for File Inputs
        document.querySelectorAll('input[type="file"][accept*="image"]').forEach(input => {
            input.addEventListener('change', function() {
                const file = this.files[0];
                let previewContainer = document.getElementById(this.id + '_preview');
                if (!previewContainer) {
                    previewContainer = document.createElement('div');
                    previewContainer.id = this.id + '_preview';
                    previewContainer.className = 'mt-3 p-3 bg-body-tertiary rounded-3 border text-center';
                    this.parentNode.appendChild(previewContainer);
                }
                if (file) {
                    // Check file size (< 2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        previewContainer.innerHTML = `<div class="text-danger small fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i> File exceeds 2 MB limit (${(file.size / 1024 / 1024).toFixed(2)} MB). Please select a smaller photo.</div>`;
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewContainer.innerHTML = `
                            <div class="small text-muted mb-2"><i class="bi bi-image me-1"></i> <strong>Selected Photo Preview</strong> (${(file.size / 1024).toFixed(1)} KB):</div>
                            <img src="${e.target.result}" alt="Preview" class="rounded-3 shadow-sm border" style="max-height: 200px; max-width: 100%; object-fit: cover;">
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewContainer.innerHTML = '';
                }
            });
        });
    </script>
</body>
</html>