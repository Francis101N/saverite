<?php
session_start();
include('config.php');

if (isset($_POST['register'])) {

    // Collect & sanitize inputs
    $fullname = trim($_POST['first_name'] . ' ' . $_POST['last_name']);
    $email = strtolower(trim($_POST['email']));
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $terms = $_POST['terms'];

    // Validation
    if (
        $fullname === '' || $email === '' ||
        $phone === '' || $password === '' || $confirm_password === ''
    ) {
        $_SESSION['error'] = 'All fields are required.';
        header("Location: create-account.php");
        exit;
    }

    if ($password != $confirm_password) {
        $_SESSION['error'] = 'Passwords do not match.';
        header("Location: create-account.php");
        exit;
    }

    if ($terms !== 'yes') {
        $_SESSION['error'] = 'You must agree to the terms and conditions.';
        header("Location: create-account.php");
        exit;
    }

    // API payload
    $payload = json_encode([
        'fullname' => $fullname,
        'email' => $email,
        'phone' => $phone,
        'password' => $password
    ]);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $api_url . '/registration-otp/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_token
        ],
    ]);

    $response = curl_exec($curl);

    if ($response === false) {
        $_SESSION['error'] = curl_error($curl);
        header("Location: create-account.php");
        exit;
    }

    curl_close($curl);

    // Decode response
    $data = json_decode($response, true);

    if ($data && $data['status'] === 'success') {

        // Success message for login page
        $_SESSION['user_token'] = $data['data']['token'];
        $_SESSION['email'] = $data['data']['email'];

        unset($_SESSION['success']);
        header("Location: verify-otp.php");
        exit;

    } else {
        $_SESSION['error'] = $data['message'] ?? 'Registration failed.';
        header("Location: create-account.php");
        exit;
    }

} else {
    $_SESSION['error'] = 'Invalid request.';
    header("Location: create-account.php");
    exit;
}
