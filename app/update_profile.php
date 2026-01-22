<?php
session_start();
include('config.php'); 

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_token'])) {
    header("Location: login.php");
    exit;
}

// ✅ Ensure form submission
if (!isset($_POST['save_changes'])) {
    header("Location: settings.php");
    exit;
}

$token = $_SESSION['user_token'];

// ✅ Collect and trim form inputs
$first_name   = trim($_POST['first_name'] ?? '');
$last_name    = trim($_POST['last_name'] ?? '');
$email        = trim($_POST['email'] ?? '');
$phone        = trim($_POST['phone'] ?? '');
$dob          = trim($_POST['dob'] ?? '');
$address      = trim($_POST['address'] ?? '');
$city         = trim($_POST['city'] ?? '');
$state        = trim($_POST['state'] ?? '');
$country      = trim($_POST['country'] ?? '');
// $id_type      = trim($_POST['id_type'] ?? '');
// $id_number    = trim($_POST['id_number'] ?? '');
// $id_file      = trim($_POST['id_file'] ?? '');
// $bank_name    = trim($_POST['bank_name'] ?? '');
// $account_no   = trim($_POST['account_no'] ?? '');
// $account_name = trim($_POST['account_name'] ?? '');

// ✅ Optional: validate required fields
if (!$first_name || !$last_name || !$email || !$phone) {
    $_SESSION['error'] = 'Please fill in all required fields.';
    header("Location: settings.php");
    exit;
}

// 🔐 Prepare API payload
$payload = json_encode([
    'token'        => $token,
    'fullname'     => $first_name . ' ' . $last_name, 
    'date_of_birth'=> $dob,
    'email'        => $email,
    'phone'        => $phone,
    'address'      => $address,
    'city'         => $city,
    'state'        => $state,
    'country'      => $country,
    'id_type'      => null,
    'id_number'    => null,
    'id_file'      => null,
    'bank_name'    => null,
    'account_no'   => null,
    'account_name' => null
]);

// ✅ Initialize cURL
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL            => $api_url . '/update_profile/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST  => 'POST',
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($payload),
        'Authorization: Bearer ' . $api_token
    ],
]);

$response = curl_exec($curl);

if ($response === false) {
    $_SESSION['error'] = 'Connection error: ' . curl_error($curl);
    curl_close($curl);
    header("Location: settings.php");
    exit;
}

curl_close($curl);

// ✅ Decode API response
$data = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    $_SESSION['error'] = 'Invalid response from server.';
    header("Location: settings.php");
    exit;
}

// ✅ Handle API response
if (isset($data['status']) && $data['status'] === 'success') {
    $_SESSION['success'] = $data['message'] ?? 'Profile updated successfully.';
    header("Location: settings.php");
    exit;
} else {
    $_SESSION['error'] = $data['message'] ?? 'Unable to update profile.';
    header("Location: settings.php");
    exit;
}
?>
