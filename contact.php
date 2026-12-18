<?php
// Contact form handler (hardened). Set $to to your mailbox; $from_domain to your domain.
ini_set('display_errors', '0');
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

$to          = 'vedantsh2005@gmail.com';
$from_domain = 'yourdomain.com'; // <- CHANGE to your Hostinger domain (fixed value, not taken from the request)
$from        = 'no-reply@' . $from_domain;

function fail($code, $msg) { http_response_code($code); echo json_encode(['ok' => false, 'error' => $msg]); exit; }

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') fail(405, 'Method not allowed');

// Same-origin check (blocks cross-site posts)
$host = preg_replace('/^www\./', '', strtolower(parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST) ?: ''));
$orig = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
if ($orig !== '') {
    $oh = preg_replace('/^www\./', '', strtolower(parse_url($orig, PHP_URL_HOST) ?: ''));
    if ($oh !== $host) fail(403, 'Forbidden');
}

// Body size cap
$raw = file_get_contents('php://input', false, null, 0, 10001);
if ($raw === false || strlen($raw) > 10000) fail(413, 'Too large');
$d = json_decode($raw, true);
if (!is_array($d)) $d = $_POST;

// Honeypot
if (!empty($d['website'])) { echo json_encode(['ok' => true]); exit; }

// Basic per-IP rate limit: 1 message / 30s
$ip  = $_SERVER['REMOTE_ADDR'] ?? 'x';
$lock = sys_get_temp_dir() . '/cf_' . md5($ip);
if (is_file($lock) && time() - filemtime($lock) < 30) fail(429, 'Too many requests');

foreach (['name', 'email', 'message'] as $k) {
    if (!isset($d[$k]) || !is_string($d[$k])) fail(422, 'Invalid input');
}
$name  = trim(strip_tags($d['name']));
$email = trim($d['email']);
$msg   = trim(strip_tags($d['message']));
if ($name === '' || $msg === '' || strlen($name) > 100 || strlen($msg) > 5000
    || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) fail(422, 'Invalid input');

// Strip CR/LF everywhere that ends up in a header
$clean = fn($s) => str_replace(["\r", "\n", "%0a", "%0d"], ' ', $s);
$headers = "From: $from\r\nReply-To: " . $clean($email) . "\r\nContent-Type: text/plain; charset=UTF-8\r\nX-Mailer: portfolio-contact";
$ok = @mail($to, 'Portfolio contact: ' . $clean($name), "From: " . $clean($name) . " <" . $clean($email) . ">\n\n" . $msg, $headers);
if ($ok) @touch($lock);
http_response_code($ok ? 200 : 500);
echo json_encode(['ok' => $ok]);
