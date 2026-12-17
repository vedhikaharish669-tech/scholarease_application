<?php
/** Receives the form, validates it and decides eligibility on the server. */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/database.php';
start_secure_session();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    fail('This page only accepts a submitted application form.');
}

$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
    fail('Your form session has expired or is invalid. Please reload the form and try again.');
}

[$data, $errors] = validate_application($_POST);

if ($errors) {
    unset($_SESSION['result']);
    $_SESSION['old'] = $data;          // contains no passwords
    fail('Please correct the following and submit again.', $errors);
}

// Eligibility is calculated here only; nothing sent by the browser is trusted.
$result = check_eligibility((float) $data['income'], (float) $data['marks'], $data['category']);
$result['id']      = 'SE-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
$result['time']    = time();
$result['data']    = $data;

save_application($result);             // does nothing unless MySQL is configured

session_regenerate_id(true);           // prevents session fixation
unset($_SESSION['old'], $_SESSION['csrf']);
$_SESSION['result'] = $result;

// Redirect so that refreshing the result page does not resubmit the form.
header('Location: success.php', true, 303);
exit;
