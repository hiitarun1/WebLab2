<?php
declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/includes/validation.php';
sendSecurityHeaders();

$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$validation = null;
$submittedAt = '';
$applicationRef = '';

if ($isPost) {
    $validation = validateApplication($_POST);
    if ($validation['valid']) {
        $submittedAt = (new DateTimeImmutable('now'))->format('d M Y, h:i:s A T');
        try {
            $suffix = strtoupper(bin2hex(random_bytes(3)));
        } catch (Throwable $e) {
            $suffix = strtoupper(substr(md5(uniqid('', true)), 0, 6));
        }
        $applicationRef = 'APP-' . date('Y') . '-' . $suffix;
    } else {
        http_response_code(422);
    }
}

$labels = getFieldLabels();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Summary &mdash; Online Registration Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:wght@600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header no-print">
        <div class="container header-inner">
            <div class="brand-lockup">
                <span class="brand-emblem" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c0 2 2.7 3 6 3s6-1 6-3v-5"/>
                    </svg>
                </span>
                <div>
                    <p class="portal-kicker">Academic Admissions &amp; Registration Portal</p>
                    <h1 class="portal-title">Application Submission Status</h1>
                </div>
            </div>
            <p class="portal-session">Academic Session 2026&ndash;27</p>
        </div>
    </header>

    <main class="page-main">
        <div class="container">
            <?php if (!$isPost): ?>
                <section class="result-shell notice-card" aria-labelledby="direct-access-heading">
                    <div class="status-banner status-info" role="status">
                        <div class="alert-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="16" x2="12" y2="12"/>
                                <line x1="12" y1="8" x2="12.01" y2="8"/>
                            </svg>
                        </div>
                        <div>
                            <h2 id="direct-access-heading" class="status-title">No Application Submitted</h2>
                            <p class="status-subtitle">
                                This confirmation page cannot be opened directly without submitting the registration form.
                            </p>
                        </div>
                    </div>
                    <div class="notice-body">
                        <p>Please fill out the online application form and submit it to generate your formatted confirmation summary.</p>
                        <div class="result-actions">
                            <a href="index.php" class="btn btn-primary">Go to Registration Form</a>
                        </div>
                    </div>
                </section>

            <?php elseif (!$validation['valid']): ?>
                <section class="result-shell notice-card" aria-labelledby="server-error-heading">
                    <div class="status-banner alert-error" role="alert">
                        <div class="alert-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        </div>
                        <div>
                            <h2 id="server-error-heading" class="status-title">Submission Validation Failed</h2>
                            <p class="status-subtitle">
                                Your submission could not be processed because some required information was missing or invalid.
                            </p>
                        </div>
                    </div>
                    <div class="notice-body">
                        <ul class="server-error-list">
                            <?php foreach ($validation['errors'] as $fieldKey => $errorMessage): ?>
                                <li>
                                    <strong><?php echo e($labels[$fieldKey] ?? $fieldKey); ?>:</strong>
                                    <?php echo e($errorMessage); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="result-actions">
                            <a href="index.php" class="btn btn-primary">Return to Registration Form</a>
                        </div>
                    </div>
                </section>

            <?php else: ?>
                <?php $data = $validation['data']; ?>
                <article class="result-shell printable-summary" aria-labelledby="confirmation-heading">
                    <div class="print-header">
                        <p class="print-org">Academic Admissions &amp; Registration Portal &mdash; Session 2026&ndash;27</p>
                        <h2 class="print-doc-title">Application Registration Summary</h2>
                    </div>

                    <div class="status-banner status-success no-print" role="status">
                        <div class="alert-icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                        </div>
                        <div>
                            <h2 id="confirmation-heading" class="status-title">Application Submitted Successfully</h2>
                            <p class="status-subtitle">
                                Your registration details have been validated and formatted below for your records.
                            </p>
                        </div>
                    </div>

                    <div class="meta-strip">
                        <div class="meta-item">
                            <span class="meta-label">Application Reference</span>
                            <span class="meta-value tabular"><?php echo e($applicationRef); ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Submitted On</span>
                            <span class="meta-value tabular"><?php echo e($submittedAt); ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Application Status</span>
                            <span class="meta-value status-pill">Confirmed</span>
                        </div>
                    </div>

                    <section class="summary-section" aria-labelledby="sum-personal">
                        <div class="section-header">
                            <span class="section-index" aria-hidden="true">01</span>
                            <h3 id="sum-personal" class="section-title">Personal Information</h3>
                        </div>
                        <dl class="summary-grid">
                            <div class="summary-item summary-full">
                                <dt>Full Name</dt>
                                <dd><?php echo e($data['full_name']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>Email Address</dt>
                                <dd><?php echo e($data['email']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>Mobile Number</dt>
                                <dd class="tabular"><?php echo e($data['mobile']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>Date of Birth</dt>
                                <dd class="tabular"><?php echo e($data['dob']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>Gender</dt>
                                <dd><?php echo e($data['gender']); ?></dd>
                            </div>
                        </dl>
                    </section>

                    <section class="summary-section" aria-labelledby="sum-academic">
                        <div class="section-header">
                            <span class="section-index" aria-hidden="true">02</span>
                            <h3 id="sum-academic" class="section-title">Academic Information</h3>
                        </div>
                        <dl class="summary-grid">
                            <div class="summary-item summary-full">
                                <dt>College / Institution Name</dt>
                                <dd><?php echo e($data['college_name']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>Current Qualification</dt>
                                <dd><?php echo e($data['qualification']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>Year of Study</dt>
                                <dd><?php echo e($data['year_of_study']); ?></dd>
                            </div>
                            <div class="summary-item summary-full">
                                <dt>Course / Programme Applying For</dt>
                                <dd><?php echo e($data['course']); ?></dd>
                            </div>
                        </dl>
                    </section>

                    <section class="summary-section" aria-labelledby="sum-additional">
                        <div class="section-header">
                            <span class="section-index" aria-hidden="true">03</span>
                            <h3 id="sum-additional" class="section-title">Additional Information</h3>
                        </div>
                        <dl class="summary-grid">
                            <div class="summary-item summary-full">
                                <dt>Permanent Address</dt>
                                <dd><?php echo nl2br(e($data['address'])); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>City</dt>
                                <dd><?php echo e($data['city']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>State</dt>
                                <dd><?php echo e($data['state']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>PIN Code</dt>
                                <dd class="tabular"><?php echo e($data['pin_code']); ?></dd>
                            </div>
                            <div class="summary-item">
                                <dt>Declaration</dt>
                                <dd>Terms and Conditions Accepted</dd>
                            </div>
                        </dl>
                    </section>

                    <div class="result-actions no-print">
                        <a href="index.php" class="btn btn-secondary">Back to Registration</a>
                        <button type="button" id="print-btn" class="btn btn-primary">Print Application</button>
                    </div>
                </article>
            <?php endif; ?>
        </div>
    </main>

    <footer class="site-footer no-print">
        <div class="container footer-inner">
            <p>Academic Admissions &amp; Registration Portal &middot; College Web Programming Assignment</p>
        </div>
    </footer>

    <script>
        (function () {
            var printBtn = document.getElementById('print-btn');
            if (printBtn) {
                printBtn.addEventListener('click', function () {
                    window.print();
                });
            }
        })();
    </script>
</body>
</html>
