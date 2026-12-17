<?php
/** Helper functions: sessions, escaping, validation and eligibility. */
require_once __DIR__ . '/config.php';

/** Start a session with safer cookie settings. */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

/** Escape text before printing it in HTML (prevents XSS). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Read one text value safely. Arrays or missing values become ''. */
function input_text(array $data, string $key): string
{
    $value = $data[$key] ?? '';
    return is_string($value) ? trim(str_replace("\r\n", "\n", $value)) : '';
}

/** Count characters (not bytes), so Indian-language text is counted fairly. */
function text_length(string $text): int
{
    $count = preg_match_all('/./us', $text);
    return $count === false ? 0 : $count;
}

/** Categories come from the same JSON file that AJAX loads. */
function load_categories(): array
{
    $file = __DIR__ . '/../data/categories.json';
    $json = is_readable($file) ? json_decode((string) file_get_contents($file), true) : null;
    $ids  = array_column($json['categories'] ?? [], 'id');
    return $ids ?: ELIGIBLE_CATEGORIES;
}

/** Image path: your own file if present, otherwise the online photo. */
function photo_url(string $name, int $width = 900): string
{
    if (is_file(__DIR__ . "/../images/$name.jpg")) {
        return "images/$name.jpg";
    }
    return 'https://images.unsplash.com/photo-' . PHOTOS[$name][0] . "?auto=format&fit=crop&w=$width&q=70";
}

function photo(string $name, int $width = 900, bool $lazy = true): string
{
    return '<img src="' . e(photo_url($name, $width)) . '" alt="' . e(PHOTOS[$name][1]) . '"'
         . ($lazy ? ' loading="lazy"' : '') . '>';
}

/**
 * Validate the submitted form.
 * Returns [clean values, errors]. Passwords are checked but never returned.
 */
function validate_application(array $post): array
{
    $v = [];
    foreach (['full_name', 'email', 'mobile', 'dob', 'gender', 'category', 'course',
              'marks', 'institution', 'income', 'reason'] as $field) {
        $v[$field] = input_text($post, $field);
    }
    $password = is_string($post['password'] ?? null) ? $post['password'] : '';
    $confirm  = is_string($post['confirm_password'] ?? null) ? $post['confirm_password'] : '';
    $docs     = is_array($post['documents'] ?? null) ? $post['documents'] : [];
    // Keep only values that are on our own list.
    $v['documents']   = array_values(array_intersect(array_keys(DOCUMENTS), array_filter($docs, 'is_string')));
    $v['declaration'] = input_text($post, 'declaration') === 'yes' ? 'yes' : '';

    $errors = [];

    if (!preg_match("/^(?=.*\p{L})[\p{L}\p{M} .'-]{2,60}$/u", $v['full_name'])) {
        $errors['full_name'] = 'Enter your full name (2 to 60 letters).';
    }
    if (strlen($v['email']) > 100 || !filter_var($v['email'], FILTER_VALIDATE_EMAIL)
        || !preg_match('/@[^@\s]+\.[A-Za-z]{2,}$/', $v['email'])) {
        $errors['email'] = 'Enter a valid email address, like name@example.com.';
    }
    $mobile = preg_replace('/[\s-]/', '', $v['mobile']);
    if (!preg_match('/^(\+91)?[6-9]\d{9}$/', $mobile)) {
        $errors['mobile'] = 'Enter a 10-digit Indian mobile number starting with 6-9 (+91 optional).';
    } else {
        $v['mobile'] = $mobile;
    }
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,64}$/', $password)) {
        $errors['password'] = 'Use 8 to 64 characters with a capital letter, small letter, number and symbol.';
    }
    if ($confirm === '' || $confirm !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    $date = DateTime::createFromFormat('!Y-m-d', $v['dob']);
    if (!$date || $date->format('Y-m-d') !== $v['dob'] || $v['dob'] < '1900-01-01'
        || $v['dob'] > date('Y-m-d')) {
        $errors['dob'] = 'Enter a valid date of birth that is not in the future.';
    }
    if (!in_array($v['gender'], GENDERS, true)) {
        $errors['gender'] = 'Please select your gender.';
    }
    if (!in_array($v['category'], load_categories(), true)) {
        $errors['category'] = 'Please select a scholarship category.';
    }
    if (!in_array($v['course'], COURSES, true)) {
        $errors['course'] = 'Please select a course.';
    }
    if (!preg_match('/^\d{1,3}(\.\d{1,2})?$/', $v['marks']) || (float) $v['marks'] > 100) {
        $errors['marks'] = 'Enter marks between 0 and 100 (up to 2 decimals).';
    }
    if (text_length($v['institution']) < 2 || text_length($v['institution']) > 120) {
        $errors['institution'] = 'Enter your institution name (2 to 120 characters).';
    }
    if (!preg_match('/^\d{1,9}(\.\d{1,2})?$/', $v['income'])) {
        $errors['income'] = 'Enter annual family income as a number, 0 or more, without commas.';
    }
    if (!$v['documents']) {
        $errors['documents'] = 'Select at least one document you have.';
    }
    $length = text_length($v['reason']);
    if ($length < REASON_MIN || $length > REASON_MAX) {
        $errors['reason'] = 'Write between ' . REASON_MIN . ' and ' . REASON_MAX . ' characters.';
    }
    if ($v['declaration'] !== 'yes') {
        $errors['declaration'] = 'You must accept the declaration.';
    }

    return [$v, $errors];
}

/** Check all three rules. Every rule is evaluated, even after one fails. */
function check_eligibility(float $income, float $marks, string $category): array
{
    $checks = [
        [
            'label'  => 'Annual family income',
            'rule'   => 'Must be ₹' . format_rupees(MAX_FAMILY_INCOME) . ' or less',
            'value'  => '₹' . format_rupees($income),
            'passed' => $income <= MAX_FAMILY_INCOME,
            'why'    => 'Your family income is above the limit set for this scholarship.',
        ],
        [
            'label'  => 'Previous examination marks',
            'rule'   => 'Must be at least ' . MIN_MARKS . '%',
            'value'  => $marks . '%',
            'passed' => $marks >= MIN_MARKS,
            'why'    => 'Your marks are below the minimum set for this scholarship.',
        ],
        [
            'label'  => 'Scholarship category',
            'rule'   => 'Must be one of: ' . implode(', ', ELIGIBLE_CATEGORIES),
            'value'  => $category,
            'passed' => in_array($category, ELIGIBLE_CATEGORIES, true),
            'why'    => 'This category is not covered by this scholarship.',
        ],
    ];
    return ['eligible' => !in_array(false, array_column($checks, 'passed'), true), 'checks' => $checks];
}

/** Indian digit grouping: 250000 becomes 2,50,000. */
function format_rupees(float $amount): string
{
    [$whole, $paise] = explode('.', number_format($amount, 2, '.', ''));
    if (strlen($whole) > 3) {
        $head  = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', substr($whole, 0, -3));
        $whole = $head . ',' . substr($whole, -3);
    }
    return $paise === '00' ? $whole : "$whole.$paise";
}

/** Record an error for error.php, then redirect there. */
function fail(string $message, array $errors = [], int $status = 303): void
{
    $_SESSION['error'] = ['message' => $message, 'errors' => $errors];
    header('Location: error.php', true, $status);
    exit;
}
