<?php
require_once dirname(__DIR__) . '/config/db.php';
header('Content-Type: application/json');

function reply(bool $ok, string $error = '', int $code = 200): void {
    http_response_code($code);
    echo json_encode($ok ? ['ok' => true] : ['ok' => false, 'error' => $error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(false, 'Method not allowed.', 405);
}
if (!csrf_ok()) {
    reply(false, 'Session expired — please refresh the page and try again.', 403);
}
// Honeypot: bots fill it, humans never see it. Pretend success.
if (!empty($_POST['website'])) {
    reply(true);
}

$name    = trim((string)($_POST['name'] ?? ''));
$phone   = trim((string)($_POST['phone'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$ptype   = (string)($_POST['property_type'] ?? '');
$service = trim((string)($_POST['service'] ?? ''));
$address = trim((string)($_POST['address'] ?? '')) ?: null;
$message = trim((string)($_POST['message'] ?? '')) ?: null;

// ---- server-side validation (never trust the browser) ----
if ($name === '' || mb_strlen($name) > 120) {
    reply(false, 'Please enter your name.');
}
if ($phone === '' || !preg_match('/^[0-9()+\-.\s]{7,30}$/', $phone)) {
    reply(false, 'Please enter a valid phone number.');
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    reply(false, 'Please enter a valid email address.');
}
if (!in_array($ptype, ['residential', 'commercial'], true)) {
    reply(false, 'Please choose a property type.');
}
if ($service === '' || mb_strlen($service) > 80) {
    reply(false, 'Please tell us what happened.');
}

$is_emergency = (stripos($service, 'water') !== false || stripos($service, 'flood') !== false
    || stripos($service, 'sewage') !== false || stripos($service, 'fire') !== false) ? 1 : 0;

try {
    $stmt = db()->prepare(
        'INSERT INTO inquiries (name, phone, email, property_type, service, address, message, is_emergency)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$name, $phone, $email, $ptype, $service, $address, $message, $is_emergency]);
    reply(true);
} catch (PDOException $ex) {
    error_log('Inquiry insert failed: ' . $ex->getMessage());
    reply(false, 'Something went wrong on our end — please call 1-800-555-0199.', 500);
}
