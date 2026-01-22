<?php
session_start();
include('config.php');

// 🔐 User must be logged in
if (!isset($_SESSION['user_token'])) {
    $_SESSION['error'] = 'Please log in first.';
    header("Location: emergency-loan.php");
    exit;
}

// 🔐 Must be POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: emergency-loan.php");
    exit;
}

// 🔐 Must be submit button
if (!isset($_POST['apply_loan'])) {
    header("Location: emergency-loan.php");
    exit;
}

// ✅ Collect inputs
$token            = $_SESSION['user_token'];
$loan_amount      = trim($_POST['loan_amount'] ?? '');
$repayment_period = trim($_POST['repayment_period'] ?? '');
$loan_reason      = trim($_POST['loan_reason'] ?? '');

// ✅ Validate
if (!$loan_amount || !$repayment_period || !$loan_reason) {
    $_SESSION['error'] = 'All fields are required.';
    header("Location: emergency-loan.php");
    exit;
}

// 🔐 API payload
$payload = json_encode([
    'user_token'       => $token,
    'loan_amount'      => $loan_amount,
    'repayment_period' => $repayment_period,
    'loan_reason'      => $loan_reason
]);

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL            => $api_url . '/loan/',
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
    $_SESSION['error'] = 'Connection error.';
    header("Location: emergency-loan.php");
    exit;
}

curl_close($curl);

$data = json_decode($response, true);

if (isset($data['status']) && $data['status'] === 'success') {
    $_SESSION['success'] = $data['message'] ?? 'Loan applied successfully.';
} else {
    $_SESSION['error'] = $data['message'] ?? 'Unable to apply for loan.';
}

header("Location: emergency-loan.php");
exit;
