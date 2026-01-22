<?php
session_start();
include('config.php');

$data = []; 

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_token'])) {
    header("Location: login.php");
    exit;
}

$token = $_SESSION['user_token'];

$question_one = trim($_POST['question_one'] ?? '');
$answer_one   = trim($_POST['answer_one'] ?? '');
$question_two = trim($_POST['question_two'] ?? '');
$answer_two   = trim($_POST['answer_two'] ?? '');

// ✅ Validation
if (!$question_one || !$answer_one || !$question_two || !$answer_two) {
    $_SESSION['error'] = 'All fields are required.';
    header("Location: security-question.php");
    exit;
}

if ($question_one === $question_two) {
    $_SESSION['error'] = 'Please select two different security questions.';
    header("Location: security-question.php");
    exit;
}

// 🔐 API payload (NO HASHING, as requested)
$payload = json_encode([
    'token'             => $token,
    'secret_question1'  => $question_one,
    'secret_answer1'    => $answer_one,
    'secret_question2'  => $question_two,
    'secret_answer2'    => $answer_two
]);

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL            => $api_url . '/update_secrets/',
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

curl_close($curl);

// ✅ Decode response
$data = json_decode($response, true);

// ✅ Handle API response
if (isset($data['status']) && $data['status'] === 'success') {

    $_SESSION['success'] = $data['message'] ?? 'Security questions updated successfully.';
    header("Location: security-question.php");
    exit;

} else {
    $_SESSION['error'] = $data['message'] ?? 'Unable to update security questions.';
    header("Location: security-question.php");
    exit;
}

?>