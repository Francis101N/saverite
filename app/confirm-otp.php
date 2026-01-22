<?php
session_start();
include('config.php');

if (isset($_POST['confirm_otp'])) {

    $otp = trim($_POST['otp']);
    $token = $_SESSION['user_token'];
    // Validation
    if ($otp === '' || $user_token === '') {
        $_SESSION['error'] = 'Invalid or expired verification session.';
        header("Location: verify-otp.php");
        exit;
    }

    // API payload (EXACT REQUIREMENT)
    $payload = json_encode([
        'user_token' => $token,
        'otp' => $otp
    ]);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $api_url . '/registration-otp/confirm-otp.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_token
        ],
    ]);

    $response = curl_exec($curl);

    if ($response === false) {
        $_SESSION['error'] = curl_error($curl);
        header("Location: verify-otp.php");
        exit;
    }

    curl_close($curl);

    $data = json_decode($response, true);

    if ($data && $data['status'] === 'success') {

        // OTP verified successfully
        unset($_SESSION['user_token']);

        $_SESSION['success'] = $data['message'] ?? 'OTP confirmed. Please log in.';
        header("Location: login.php");
        exit;

    } else {
        $_SESSION['error'] = $data['message'] ?? 'Invalid OTP.';
        header("Location: verify-otp.php");
        exit;
    }

} else {
    $_SESSION['error'] = 'Invalid request.';
    header("Location: verify-otp.php");
    exit;
}
