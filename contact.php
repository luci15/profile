<?php
// Contact form handler. Set $to / $from to addresses on your Hostinger domain.
header('Content-Type: application/json');
$to   = 'vedantshah@gmail.com';
$from = 'no-reply@' . preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
$d = json_decode(file_get_contents('php://input'), true) ?: $_POST;
if (!empty($d['website'])) { echo '{"ok":true}'; exit; } // honeypot

$name = trim(strip_tags($d['name'] ?? ''));
$email = trim($d['email'] ?? '');
$msg = trim(strip_tags($d['message'] ?? ''));
if ($name === '' || $msg === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($msg) > 5000) {
    http_response_code(422); echo '{"ok":false,"error":"Invalid input"}'; exit;
}
$headers = "From: $from\r\nReply-To: " . str_replace(["\r","\n"], '', $email) . "\r\nContent-Type: text/plain; charset=UTF-8";
$ok = mail($to, 'Portfolio contact: ' . str_replace(["\r","\n"], ' ', $name), "From: $name <$email>\n\n$msg", $headers);
http_response_code($ok ? 200 : 500);
echo json_encode(['ok' => $ok]);
