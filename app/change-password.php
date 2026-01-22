<?php
session_start();
include('config.php');

$data = []; // response array

if (!isset($_SESSION['user_token'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_POST['change_password'])) {
    header("Location: settings.php");
    exit;
}

$token = $_SESSION['user_token'];
$old_password = trim($_POST['old_password'] ?? '');
$new_password = trim($_POST['new_password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

// ✅ Validation
if (!$old_password || !$new_password || !$confirm_password) {
    $_SESSION['error'] = 'All fields are required.';
    header("Location: create-new-password.php");
    exit;
}

if ($new_password !== $confirm_password) {
    $_SESSION['error'] = 'New passwords do not match.';
    header("Location: create-new-password.php");
    exit;
}

// 🔐 API payload
$payload = json_encode([
    'token' => $token,
    'old_password' => $old_password,
    'new_password' => $new_password
]);

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $api_url . '/change_password/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($payload),
        'Authorization: Bearer ' . $api_token
    ],
]);

$response = curl_exec($curl);

if ($response === false) {
    $_SESSION['error'] = curl_error($curl);
    curl_close($curl);
    header("Location: create-new-password.php");
    exit;
}

curl_close($curl);

// ✅ Decode response
$data = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    $_SESSION['error'] = 'Invalid response from server.';
    header("Location: create-new-password.php");
    exit;
}

if (isset($data['status']) && $data['status'] === 'success') {

    // Optional: destroy session to force logout
    session_unset();
    session_destroy();

    // Start a new session to pass a success message to login page
    session_start();
    $_SESSION['success'] = 'Password changed successfully.';

    header("Location: create-new-password.php");
    exit;

} else {
    $_SESSION['error'] = $data['message'] ?? 'Unable to change password.';
    header("Location: create-new-password.php");
    exit;
}

?>