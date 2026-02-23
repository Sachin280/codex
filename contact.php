<?php

declare(strict_types=1);

// ---- Configuration ----
$recipientEmail = 'your-email@example.com'; // Change this
$subjectPrefix = '[Website Contact]';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

/**
 * Reject values that could be used for header injection.
 */
function hasHeaderInjection(string $value): bool
{
    return (bool) preg_match('/(?:\r|\n|%0A|%0D|Content-Type:|Bcc:|Cc:|To:|MIME-Version:|Content-Transfer-Encoding:)/i', $value);
}

/**
 * Normalize and sanitize text input.
 */
function cleanText(?string $value): string
{
    $value = trim((string) $value);
    // Strip tags to reduce chance of script/html injection in emails/logs.
    $value = strip_tags($value);
    // Replace excessive whitespace.
    $value = preg_replace('/\s+/u', ' ', $value) ?? '';
    return $value;
}

$name = cleanText($_POST['name'] ?? null);
$email = cleanText($_POST['email'] ?? null);
$phone = cleanText($_POST['phone'] ?? null);
$message = trim((string) ($_POST['message'] ?? ''));
$message = strip_tags($message);

$errors = [];

// Required checks
if ($name === '') {
    $errors['name'] = 'Name is required.';
}
if ($email === '') {
    $errors['email'] = 'Email is required.';
}
if ($phone === '') {
    $errors['phone'] = 'Phone is required.';
}
if ($message === '') {
    $errors['message'] = 'Message is required.';
}

// Length checks
if (mb_strlen($name) > 80) {
    $errors['name'] = 'Name is too long.';
}
if (mb_strlen($email) > 120) {
    $errors['email'] = 'Email is too long.';
}
if (mb_strlen($phone) > 25) {
    $errors['phone'] = 'Phone is too long.';
}
if (mb_strlen($message) > 2000) {
    $errors['message'] = 'Message is too long.';
}

// Format checks
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Invalid email format.';
}
if ($phone !== '' && !preg_match('/^[0-9+()\-\s]{7,25}$/', $phone)) {
    $errors['phone'] = 'Invalid phone format.';
}

// Header injection checks
if (hasHeaderInjection($name) || hasHeaderInjection($email) || hasHeaderInjection($phone)) {
    $errors['security'] = 'Suspicious input detected.';
}

if ($errors !== []) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Validation failed.',
        'errors' => $errors,
    ]);
    exit;
}

$emailSubject = sprintf('%s New message from %s', $subjectPrefix, $name);
$emailBody = "You received a new contact form submission:\n\n"
    . "Name: {$name}\n"
    . "Email: {$email}\n"
    . "Phone: {$phone}\n\n"
    . "Message:\n{$message}\n";

// Build safe headers.
$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: no-reply@example.com',
    'Reply-To: ' . $email,
    'X-Mailer: PHP/' . phpversion(),
];

$sent = mail($recipientEmail, $emailSubject, $emailBody, implode("\r\n", $headers));

if (!$sent) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Could not send email. Check mail server configuration.',
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Message sent successfully.',
]);
