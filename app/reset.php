<?php
session_start();
include('config.php');

// ✅ Ensure form submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: forgot-password.php");
    exit;
}

// ✅ Collect and sanitize email
$email = strtolower(trim($_POST['email'] ?? ''));

// ✅ Validate email
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Please enter a valid email address.';
    header("Location: forgot-password.php");
    exit;
}

// 🔐 Prepare API payload
$payload = json_encode([
    'email' => $email
]);

// ✅ Initialize cURL
$curl = curl_init($api_url . '/reset/');
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_token
    ],
]);

$response = curl_exec($curl);

if ($response === false) {
    $_SESSION['error'] = 'Connection error: ' . curl_error($curl);
    curl_close($curl);
    header("Location: forgot-password.php");
    exit;
}

curl_close($curl);

// ✅ Decode API response
$data = json_decode($response, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    $_SESSION['error'] = 'Invalid response from server.';
    header("Location: forgot-password.php");
    exit;
}

// ✅ Handle API response
if (!empty($data['status']) && $data['status'] === 'success') {
    $_SESSION['success'] = $data['message'] ?? 'Password reset link sent. Check your email.';
} else {
    $_SESSION['error'] = $data['message'] ?? 'Unable to send password reset link.';
}

header("Location: forgot-password.php");
exit;
?>
