<?php
declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once __DIR__ . '/includes/validation.php';
sendSecurityHeaders();

$options = getFormOptions();
$maxDob  = (new DateTimeImmutable('-15 years'))->format('Y-m-d');
$minDob  = (new DateTimeImmutable('-80 years'))->format('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Application &amp; Registration Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:wght@600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <a href="#registration-form" class="skip-link">Skip to application form</a>

    <header class="site-header">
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
                    <h1 class="portal-title">Student Application Form</h1>
                </div>
            </div>
            <p class="portal-session">Academic Session 2026&ndash;27</p>
        </div>
    </header>

    <main class="page-main">
        <div class="container">
            <div class="form-shell">
                <div class="shell-intro">
                    <div>
                        <p class="intro-lead">Complete all three sections accurately to generate your printable application summary.</p>
                        <p class="required-note">Fields marked with <span class="req-mark" aria-hidden="true">*</span><span class="sr-only">an asterisk</span> are required.</p>
                    </div>
                    <div class="progress-widget" aria-live="polite">
                        <div class="progress-label-row">
                            <span>Completion</span>
                            <span id="progress-count">0 of 14 required</span>
                        </div>
                        <div class="progress-track" role="progressbar" aria-valuemin="0" aria-valuemax="14" aria-valuenow="0" aria-label="Form completion progress">
                            <div class="progress-fill" id="progress-fill"></div>
                        </div>
                    </div>
                </div>

                <div id="form-error-summary" class="alert alert-error" role="alert" tabindex="-1" hidden>
                    <div class="alert-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div class="alert-body">
                        <h2 class="alert-title" id="error-summary-title">Please review the highlighted fields</h2>
                        <ul id="error-summary-list" class="error-summary-list"></ul>
                    </div>
                </div>

                <form id="registration-form" action="result.php" method="POST" novalidate>
                    <!-- SECTION 1: PERSONAL INFORMATION -->
                    <section class="form-section" aria-labelledby="sec-personal-title">
                        <div class="section-header">
                            <span class="section-index" aria-hidden="true">01</span>
                            <div>
                                <h2 id="sec-personal-title" class="section-title">Personal Information</h2>
                                <p class="section-desc">Enter your legal identity and primary contact details.</p>
                            </div>
                        </div>

                        <div class="field-grid">
                            <div class="field-group field-full">
                                <label for="full_name" class="field-label">
                                    Full Name <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="full_name"
                                    name="full_name"
                                    class="form-control"
                                    placeholder="Your full legal name"
                                    autocomplete="name"
                                    maxlength="100"
                                    aria-describedby="error-full_name"
                                    required
                                >
                                <p id="error-full_name" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group">
                                <label for="email" class="field-label">
                                    Email Address <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="name@domain.com"
                                    autocomplete="email"
                                    maxlength="150"
                                    aria-describedby="error-email"
                                    required
                                >
                                <p id="error-email" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group">
                                <label for="mobile" class="field-label">
                                    Mobile Number <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="tel"
                                    id="mobile"
                                    name="mobile"
                                    class="form-control"
                                    placeholder="10-digit mobile number"
                                    inputmode="numeric"
                                    autocomplete="tel"
                                    maxlength="12"
                                    aria-describedby="hint-mobile error-mobile"
                                    required
                                >
                                <p id="hint-mobile" class="field-hint">Enter a 10-digit number without country code.</p>
                                <p id="error-mobile" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group">
                                <label for="dob" class="field-label">
                                    Date of Birth <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="date"
                                    id="dob"
                                    name="dob"
                                    class="form-control"
                                    min="<?php echo e($minDob); ?>"
                                    max="<?php echo e($maxDob); ?>"
                                    autocomplete="bday"
                                    aria-describedby="hint-dob error-dob"
                                    required
                                >
                                <p id="hint-dob" class="field-hint">Applicant age must be between 15 and 80 years.</p>
                                <p id="error-dob" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group field-full">
                                <fieldset class="radio-fieldset" aria-describedby="error-gender">
                                    <legend class="field-label">
                                        Gender <span class="req-mark" aria-hidden="true">*</span>
                                    </legend>
                                    <div class="radio-grid">
                                        <?php foreach ($options['genders'] as $idx => $genderOption): ?>
                                            <?php $radioId = 'gender_' . $idx; ?>
                                            <label class="radio-card" for="<?php echo e($radioId); ?>">
                                                <input
                                                    type="radio"
                                                    id="<?php echo e($radioId); ?>"
                                                    name="gender"
                                                    value="<?php echo e($genderOption); ?>"
                                                    required
                                                >
                                                <span><?php echo e($genderOption); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </fieldset>
                                <p id="error-gender" class="field-error" aria-live="polite"></p>
                            </div>
                        </div>
                    </section>

                    <!-- SECTION 2: ACADEMIC INFORMATION -->
                    <section class="form-section" aria-labelledby="sec-academic-title">
                        <div class="section-header">
                            <span class="section-index" aria-hidden="true">02</span>
                            <div>
                                <h2 id="sec-academic-title" class="section-title">Academic Information</h2>
                                <p class="section-desc">Provide your current institution and intended programme.</p>
                            </div>
                        </div>

                        <div class="field-grid">
                            <div class="field-group field-full">
                                <label for="college_name" class="field-label">
                                    College / Institution Name <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="college_name"
                                    name="college_name"
                                    class="form-control"
                                    placeholder="Full name of your college or university"
                                    maxlength="150"
                                    aria-describedby="error-college_name"
                                    required
                                >
                                <p id="error-college_name" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group">
                                <label for="qualification" class="field-label">
                                    Current Qualification <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <select
                                    id="qualification"
                                    name="qualification"
                                    class="form-control"
                                    aria-describedby="error-qualification"
                                    required
                                >
                                    <option value="">Select qualification</option>
                                    <?php foreach ($options['qualifications'] as $qualOption): ?>
                                        <option value="<?php echo e($qualOption); ?>"><?php echo e($qualOption); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <p id="error-qualification" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group">
                                <label for="year_of_study" class="field-label">
                                    Year of Study <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <select
                                    id="year_of_study"
                                    name="year_of_study"
                                    class="form-control"
                                    aria-describedby="error-year_of_study"
                                    required
                                >
                                    <option value="">Select year of study</option>
                                    <?php foreach ($options['years'] as $yearOption): ?>
                                        <option value="<?php echo e($yearOption); ?>"><?php echo e($yearOption); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <p id="error-year_of_study" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group field-full">
                                <label for="course" class="field-label">
                                    Course / Programme Applying For <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <select
                                    id="course"
                                    name="course"
                                    class="form-control"
                                    aria-describedby="error-course"
                                    required
                                >
                                    <option value="">Select course or programme</option>
                                    <?php foreach ($options['courses'] as $courseOption): ?>
                                        <option value="<?php echo e($courseOption); ?>"><?php echo e($courseOption); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <p id="error-course" class="field-error" aria-live="polite"></p>
                            </div>
                        </div>
                    </section>

                    <!-- SECTION 3: ADDITIONAL INFORMATION -->
                    <section class="form-section" aria-labelledby="sec-additional-title">
                        <div class="section-header">
                            <span class="section-index" aria-hidden="true">03</span>
                            <div>
                                <h2 id="sec-additional-title" class="section-title">Additional Information</h2>
                                <p class="section-desc">Enter your permanent residential address for correspondence.</p>
                            </div>
                        </div>

                        <div class="field-grid">
                            <div class="field-group field-full">
                                <div class="label-row">
                                    <label for="address" class="field-label">
                                        Permanent Address <span class="req-mark" aria-hidden="true">*</span>
                                    </label>
                                    <span id="address-count" class="char-counter" aria-live="polite">0 / 300 characters</span>
                                </div>
                                <textarea
                                    id="address"
                                    name="address"
                                    class="form-control form-textarea"
                                    rows="3"
                                    maxlength="300"
                                    placeholder="House / Flat No., Street, Locality"
                                    autocomplete="street-address"
                                    aria-describedby="error-address"
                                    required
                                ></textarea>
                                <p id="error-address" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group">
                                <label for="city" class="field-label">
                                    City <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    class="form-control"
                                    placeholder="City or town"
                                    autocomplete="address-level2"
                                    maxlength="80"
                                    aria-describedby="error-city"
                                    required
                                >
                                <p id="error-city" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group">
                                <label for="state" class="field-label">
                                    State <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="state"
                                    name="state"
                                    class="form-control"
                                    placeholder="State or union territory"
                                    autocomplete="address-level1"
                                    maxlength="80"
                                    aria-describedby="error-state"
                                    required
                                >
                                <p id="error-state" class="field-error" aria-live="polite"></p>
                            </div>

                            <div class="field-group">
                                <label for="pin_code" class="field-label">
                                    PIN Code <span class="req-mark" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="pin_code"
                                    name="pin_code"
                                    class="form-control"
                                    placeholder="6-digit PIN code"
                                    inputmode="numeric"
                                    autocomplete="postal-code"
                                    maxlength="6"
                                    aria-describedby="error-pin_code"
                                    required
                                >
                                <p id="error-pin_code" class="field-error" aria-live="polite"></p>
                            </div>
                        </div>
                    </section>

                    <!-- DECLARATION & SUBMISSION -->
                    <section class="form-section declaration-section" aria-labelledby="sec-declaration-title">
                        <h2 id="sec-declaration-title" class="sr-only">Applicant Declaration</h2>

                        <details class="terms-details">
                            <summary class="terms-summary">Read Application Terms and Conditions</summary>
                            <ul class="terms-list">
                                <li>All personal and academic particulars submitted in this form must be accurate and verifiable.</li>
                                <li>This portal processes and displays your application summary for verification and printing without storing credentials or payment details.</li>
                                <li>Submission of incomplete or falsified details may result in cancellation of the registration record.</li>
                            </ul>
                        </details>

                        <div class="checkbox-wrap">
                            <input
                                type="checkbox"
                                id="terms"
                                name="terms"
                                value="1"
                                aria-describedby="error-terms"
                                required
                            >
                            <label for="terms" class="checkbox-label">
                                I confirm that the details entered above are true and accept the Terms and Conditions. <span class="req-mark" aria-hidden="true">*</span>
                            </label>
                        </div>
                        <p id="error-terms" class="field-error" aria-live="polite"></p>

                        <div class="form-actions">
                            <button type="reset" id="reset-btn" class="btn btn-secondary">Reset Form</button>
                            <button type="submit" id="submit-btn" class="btn btn-primary">Submit Application</button>
                        </div>
                    </section>
                </form>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>Academic Admissions &amp; Registration Portal &middot; College Web Programming Assignment</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="js/script.js"></script>
</body>
</html>
