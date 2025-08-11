<?php
// Handle Quick Brief + Contact forms (same endpoint)
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

session_start();
require __DIR__ . '/mail_config.php';
require __DIR__ . '/vendor/autoload.php'; // PHPMailer via Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// --- Simple JSON responder ---
function respond($ok, $msg, $code = 200) {
    http_response_code($ok ? 200 : $code);
    echo json_encode(['ok' => $ok, 'message' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}

// --- Method check ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid method.', 405);
}

// --- Basic rate limit (per session) ---
$now = time();
if (!empty($_SESSION['last_submit']) && ($now - (int)$_SESSION['last_submit']) < 8) {
    respond(false, 'Too fast. Please wait a few seconds and try again.', 429);
}

// --- Honeypot ---
$honeypots = ['company', 'website']; // both forms have one
foreach ($honeypots as $hp) {
    if (!empty($_POST[$hp])) {
        respond(true, 'Thanks! (ignored bot)', 200); // pretend success
    }
}

// --- CSRF ---
if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    respond(false, 'Invalid CSRF token. Please refresh and try again.', 400);
}

// --- Collect & sanitize ---
function clean($k) { return trim((string)($_POST[$k] ?? '')); }

$name    = clean('name') ?: clean('full_name'); // quickBrief uses name, contact uses full_name
$email   = clean('email');
$phone   = clean('phone');
$budget  = clean('budget');
$message = clean('message') ?: clean('details');

if ($name === '' || $email === '' || $message === '') {
    respond(false, 'Please complete the required fields.', 422);
}

// Basic email format check
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Invalid email address.', 422);
}

// --- Compose mail body ---
$ip   = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$ua   = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
$when = date('Y-m-d H:i:s');

$subject = 'New Inquiry — ' . $name;
$lines = [
    "New inquiry received from your portfolio site.",
    "",
    "Name:   $name",
    "Email:  $email",
    $phone  ? "Phone:  $phone" : null,
    $budget ? "Budget: $budget" : null,
    "",
    "Message:",
    $message,
    "",
    "Meta:",
    "IP: $ip",
    "When: $when",
    "UA: $ua",
];
$bodyText = implode("\n", array_filter($lines, fn($x) => $x !== null));

// Simple HTML version
$bodyHtml = nl2br(htmlspecialchars($bodyText, ENT_QUOTES, 'UTF-8'));

// --- Send via PHPMailer ---
$mail = new PHPMailer(true);
try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;
    
    // Ito idagdag bago ka mag setFrom()
    $mail->CharSet  = 'UTF-8';
    $mail->Encoding = 'base64';
    $mail->isHTML(true);
    
    // From / To
    $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
    $mail->addAddress(MAIL_TO);

    // Reply-To user
    $mail->addReplyTo($email, $name);

    // Content
    $mail->Subject = $subject;
    $mail->isHTML(true);
    $mail->Body    = $bodyHtml;
    $mail->AltBody = $bodyText;

    $mail->send();

    $_SESSION['last_submit'] = $now;
    respond(true, 'Sent! I’ll get back to you shortly.');
} catch (Exception $e) {
    respond(false, 'Mailer error: ' . $e->getMessage(), 500);
}
