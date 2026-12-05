<?php
declare(strict_types=1);

/**
 * Shared validation, allowlist options, and output escaping helpers
 * for the Online Application & Registration Portal.
 */

if (function_exists('date_default_timezone_set')) {
    date_default_timezone_set('Asia/Kolkata');
}

/**
 * Emits basic HTTP hardening headers before HTML output.
 */
function sendSecurityHeaders(): void
{
    if (!headers_sent()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}

/**
 * Escapes text safely for HTML output to prevent XSS.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Multibyte-safe string length helper with fallback when mbstring is absent.
 */
function safeStrLen(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/**
 * Collapses repeated whitespace and trims leading/trailing spaces.
 */
function normalizeText(mixed $value): string
{
    $str = is_string($value) ? trim($value) : '';
    return (string) preg_replace('/\s+/', ' ', $str);
}

/**
 * Single source of truth for radio and dropdown allowlists.
 *
 * @return array<string, list<string>>
 */
function getFormOptions(): array
{
    return [
        'genders' => [
            'Male',
            'Female',
            'Non-Binary / Other',
            'Prefer not to say',
        ],
        'qualifications' => [
            'High School (10+2)',
            'Diploma',
            "Undergraduate (Bachelor's)",
            "Postgraduate (Master's)",
            'Doctorate / Research',
        ],
        'courses' => [
            'B.Tech / B.E. Computer Science',
            'B.Sc. Information Technology',
            'BCA (Bachelor of Computer Applications)',
            'MCA (Master of Computer Applications)',
            'M.Tech Software Engineering',
            'MBA Technology Management',
        ],
        'years' => [
            '1st Year',
            '2nd Year',
            '3rd Year',
            '4th Year',
            'Final Year / Graduate',
        ],
    ];
}

/**
 * Human-readable labels for server-side error summaries.
 *
 * @return array<string, string>
 */
function getFieldLabels(): array
{
    return [
        'full_name'     => 'Full Name',
        'email'         => 'Email Address',
        'mobile'        => 'Mobile Number',
        'dob'           => 'Date of Birth',
        'gender'        => 'Gender',
        'college_name'  => 'College / Institution Name',
        'qualification' => 'Current Qualification',
        'course'        => 'Course / Programme Applying For',
        'year_of_study' => 'Year of Study',
        'address'       => 'Permanent Address',
        'city'          => 'City',
        'state'         => 'State',
        'pin_code'      => 'PIN Code',
        'terms'         => 'Terms and Conditions',
    ];
}

/**
 * Validates and sanitizes all registration form fields from a POST payload.
 *
 * @param array<string, mixed> $post
 * @return array{valid: bool, data: array<string, string>, errors: array<string, string>}
 */
function validateApplication(array $post): array
{
    $options = getFormOptions();
    $errors  = [];

    $data = [
        'full_name'     => normalizeText($post['full_name'] ?? ''),
        'email'         => is_string($post['email'] ?? null) ? trim($post['email']) : '',
        'mobile'        => is_string($post['mobile'] ?? null) ? (string) preg_replace('/[\s\-]+/', '', trim($post['mobile'])) : '',
        'dob'           => is_string($post['dob'] ?? null) ? trim($post['dob']) : '',
        'gender'        => is_string($post['gender'] ?? null) ? trim($post['gender']) : '',
        'college_name'  => normalizeText($post['college_name'] ?? ''),
        'qualification' => is_string($post['qualification'] ?? null) ? trim($post['qualification']) : '',
        'course'        => is_string($post['course'] ?? null) ? trim($post['course']) : '',
        'year_of_study' => is_string($post['year_of_study'] ?? null) ? trim($post['year_of_study']) : '',
        'address'       => is_string($post['address'] ?? null) ? trim((string) preg_replace("/\r\n|\r/", "\n", $post['address'])) : '',
        'city'          => normalizeText($post['city'] ?? ''),
        'state'         => normalizeText($post['state'] ?? ''),
        'pin_code'      => is_string($post['pin_code'] ?? null) ? trim($post['pin_code']) : '',
        'terms'         => isset($post['terms']) && is_string($post['terms']) ? trim($post['terms']) : '',
    ];

    // 1. Personal Information
    $nameLen = safeStrLen($data['full_name']);
    if ($data['full_name'] === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif ($nameLen < 2 || $nameLen > 100) {
        $errors['full_name'] = 'Full name must be between 2 and 100 characters.';
    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $data['full_name'])) {
        $errors['full_name'] = 'Full name may contain only letters, spaces, periods, apostrophes, and hyphens.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (safeStrLen($data['email']) > 150 || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address (for example, name@domain.com).';
    }

    if ($data['mobile'] === '') {
        $errors['mobile'] = 'Mobile number is required.';
    } elseif (!preg_match('/^\d{10}$/', $data['mobile']) || $data['mobile'] === '0000000000') {
        $errors['mobile'] = 'Enter a valid 10-digit mobile number.';
    }

    if ($data['dob'] === '') {
        $errors['dob'] = 'Date of birth is required.';
    } else {
        $dobObj = DateTimeImmutable::createFromFormat('!Y-m-d', $data['dob']);
        $today  = new DateTimeImmutable('today');

        if (!$dobObj || $dobObj->format('Y-m-d') !== $data['dob']) {
            $errors['dob'] = 'Enter a valid calendar date of birth.';
        } elseif ($dobObj >= $today) {
            $errors['dob'] = 'Date of birth cannot be today or in the future.';
        } else {
            $age = $dobObj->diff($today)->y;
            if ($age < 15 || $age > 80) {
                $errors['dob'] = 'Applicant age must be between 15 and 80 years.';
            }
        }
    }

    if ($data['gender'] === '' || !in_array($data['gender'], $options['genders'], true)) {
        $errors['gender'] = 'Please select a gender option.';
    }

    // 2. Academic Information
    $collegeLen = safeStrLen($data['college_name']);
    if ($data['college_name'] === '') {
        $errors['college_name'] = 'College or institution name is required.';
    } elseif ($collegeLen < 2 || $collegeLen > 150) {
        $errors['college_name'] = 'College name must be between 2 and 150 characters.';
    } elseif (preg_match('/[<>]/', $data['college_name'])) {
        $errors['college_name'] = 'College name contains invalid characters.';
    }

    if ($data['qualification'] === '' || !in_array($data['qualification'], $options['qualifications'], true)) {
        $errors['qualification'] = 'Please select your current qualification.';
    }

    if ($data['course'] === '' || !in_array($data['course'], $options['courses'], true)) {
        $errors['course'] = 'Please select the course or programme you are applying for.';
    }

    if ($data['year_of_study'] === '' || !in_array($data['year_of_study'], $options['years'], true)) {
        $errors['year_of_study'] = 'Please select your current year of study.';
    }

    // 3. Additional Information
    $addressLen = safeStrLen($data['address']);
    if ($data['address'] === '') {
        $errors['address'] = 'Permanent address is required.';
    } elseif ($addressLen < 10 || $addressLen > 300) {
        $errors['address'] = 'Permanent address must be between 10 and 300 characters.';
    }

    $cityLen = safeStrLen($data['city']);
    if ($data['city'] === '') {
        $errors['city'] = 'City is required.';
    } elseif ($cityLen < 2 || $cityLen > 80 || !preg_match("/^[\p{L}\s.'-]+$/u", $data['city'])) {
        $errors['city'] = 'Enter a valid city name (2 to 80 letters).';
    }

    $stateLen = safeStrLen($data['state']);
    if ($data['state'] === '') {
        $errors['state'] = 'State is required.';
    } elseif ($stateLen < 2 || $stateLen > 80 || !preg_match("/^[\p{L}\s.'-]+$/u", $data['state'])) {
        $errors['state'] = 'Enter a valid state name (2 to 80 letters).';
    }

    if ($data['pin_code'] === '') {
        $errors['pin_code'] = 'PIN code is required.';
    } elseif (!preg_match('/^\d{6}$/', $data['pin_code'])) {
        $errors['pin_code'] = 'Enter a valid 6-digit numeric PIN code.';
    }

    // 4. Terms & Conditions
    if (!in_array(strtolower($data['terms']), ['1', 'on', 'yes', 'true'], true)) {
        $errors['terms'] = 'You must accept the Terms and Conditions before submitting.';
    }

    return [
        'valid'  => empty($errors),
        'data'   => $data,
        'errors' => $errors,
    ];
}
