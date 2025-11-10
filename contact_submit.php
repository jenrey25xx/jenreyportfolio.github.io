<?php
// Simple non-email contact handler: appends messages to storage/messages.txt
// For production, consider server mail (SMTP) or database storage.

date_default_timezone_set('UTC');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: /contact.php');
	exit;
}

function sanitize($value) {
	return trim((string)($value ?? ''));
}

$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$message = sanitize($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
	header('Location: /contact.php');
	exit;
}

$record = sprintf(
	"[%s] Name: %s | Email: %s\nMessage:\n%s\n----\n",
	date('Y-m-d H:i:s'),
	$name,
	$email,
	$message
);

$storageDir = __DIR__ . '/storage';
if (!is_dir($storageDir)) {
	@mkdir($storageDir, 0775, true);
}

$file = $storageDir . '/messages.txt';
file_put_contents($file, $record, FILE_APPEND);

// Redirect with a simple success flag
header('Location: /contact.php?sent=1');
exit;


