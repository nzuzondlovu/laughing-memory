<?php

require_once __DIR__ . '/../db.php';
session_start();

$errors = [];
$old = [
    'name' => $_POST['name'] ?? '',
    'email' => $_POST['email'] ?? '',
    'phone' => $_POST['phone'] ?? '',
    'message' => $_POST['message'] ?? '',
];

// CSRF token validation
$token = $_POST['csrf_token'] ?? '';
if (!csrf_check($token)) {
    http_response_code(400);
    $errors['csrf'] = 'Invalid form submission.';
}

$name = trim($old['name']);
$email = trim($old['email']);
$phone = trim($old['phone']);
$message = trim($old['message']);

if ($name === '') {
    $errors['name'] = 'Name is required.';
} elseif (mb_strlen($name) > 255) {
    $errors['name'] = 'Name is too long.';
}

if ($email === '') {
    $errors['email'] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Invalid email address.';
} elseif (mb_strlen($email) > 255) {
    $errors['email'] = 'Email is too long.';
}

// Clean phone number: remove all non-digit characters
$digits = preg_replace('/\D+/', '', $phone);

// South African phone validation
// I can later expand this to include landlines and other formats if needed
$validPhone = false;
if (preg_match('/^0[6-8][0-9]{8}$/', $digits)) {
    // e.g. 0825551234 -> matches 0XX + 8 digits = 10 digits
    $validPhone = true;
} elseif (preg_match('/^27[6-8][0-9]{8}$/', $digits)) {
    // e.g. 27825551234
    $validPhone = true;
}

if ($phone === '') {
    $errors['phone'] = 'Phone number is required.';
} elseif (!$validPhone) {
    $errors['phone'] = 'Please supply a valid South African phone number.';
} elseif (mb_strlen($phone) > 50) {
    $errors['phone'] = 'Phone value is too long.';
}

if ($message === '') {
    $errors['message'] = 'Message is required.';
} elseif (mb_strlen($message) > 5000) {
    $errors['message'] = 'Message is too long.';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $old;
    header('Location: index.php');
    exit;
}

// Normalize phone for storage: store in international friendly format starting with +27
// This makes it so much easier should I want to integrate with SMS services later.
if (preg_match('/^0([6-8][0-9]{8})$/', $digits, $m)) {
    $storePhone = '+27' . $m[1];
} elseif (preg_match('/^27([6-8][0-9]{8})$/', $digits, $m)) {
    $storePhone = '+27' . $m[1];
} else {
    $storePhone = $phone;
}

try {
    $stmt = $pdo->prepare('INSERT INTO contacts (name, email, phone, message) VALUES (:name, :email, :phone, :message)');
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $storePhone,
        ':message' => $message,
    ]);
} catch (Exception $e) {
    $_SESSION['errors'] = ['db' => 'Unable to save your message at this time.'];
    $_SESSION['old'] = $old;
    header('Location: index.php');
    exit;
}

$_SESSION['success'] = 'Your message was submitted successfully.';
header('Location: index.php');
exit;
