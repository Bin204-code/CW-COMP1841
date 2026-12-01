<?php
use App\Core\Helper;
require_once ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <header class="text-center mb-5">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-bold mb-2">Data Protection</span>
                <h1 class="font-serif display-5 fw-bold mb-3">Privacy Notice &amp; UK GDPR</h1>
                <p class="lead text-muted">Transparent processing and personal data handling under the Data Protection Act 2018.</p>
            </header>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <h2 class="h5 font-serif fw-bold text-primary mb-3">1. Scope of Data Processing</h2>
                <p>
                    Greenwich Gourmet Hub operates in compliance with the <strong>UK General Data Protection Regulation (UK GDPR)</strong> and the <strong>Data Protection Act 2018</strong>. We process only minimal personal data strictly necessary for chef authentication and administrative communication.
                </p>

                <h2 class="h5 font-serif fw-bold text-primary mt-4 mb-3">2. Core UK GDPR Principles Adherence</h2>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered small">
                        <thead class="table-light">
                            <tr>
                                <th>UK GDPR Principle</th>
                                <th>System Implementation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Data Minimisation (Art. 5(1)(c))</strong></td>
                                <td>Only essential attributes (name, username, email, encrypted password hash) are collected during registration.</td>
                            </tr>
                            <tr>
                                <td><strong>Confidentiality &amp; Integrity (Art. 5(1)(f))</strong></td>
                                <td>Passwords are transformed into 60-character bcrypt hashes. Plaintext credentials are never written to database tables or logs.</td>
                            </tr>
                            <tr>
                                <td><strong>Right to Erasure (Art. 17)</strong></td>
                                <td>Account deletion automatically cascades via InnoDB <code>ON DELETE CASCADE</code> rules, unlinking and purging personal records and files.</td>
                            </tr>
                            <tr>
                                <td><strong>Post-Brexit Data Transfers</strong></td>
                                <td>Governed under the European Commission adequacy decision (Art. 45 EU GDPR), guaranteeing equivalent legal safeguards.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h2 class="h5 font-serif fw-bold text-primary mt-4 mb-3">3. Exercising Your Rights</h2>
                <p class="text-muted small mb-0">
                    To request data rectification or complete erasure, please submit a request to the system administrator through our <a href="<?= BASE_URL ?>/contact/create" class="text-danger fw-semibold">Contact Administrator Portal</a>.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/Views/partials/footer.php'; ?>
