<?php
session_start();
include('config.php');

$data = []; // response array

if (isset($_POST['login_btn'])) {

    $login    = strtolower(trim($_POST['login']));
    $password = trim($_POST['password']);

    if ($login === '' || $password === '') {
        $data = [
            'status'  => false,
            'message' => 'Please enter your login details.'
        ];
        return;
    }

    $payload = json_encode([
        'email'    => $login,
        'password' => $password
    ]);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL            => $api_url.'/login/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/json',
            'Authorization: Bearer '.$api_token
        ],
    ]);

    $response = curl_exec($curl);

    if ($response === false) {
        $data = [
            'status'  => false,
            'message' => curl_error($curl)
        ];
    } else {
        // Decode JSON response into array
        $data = json_decode($response, true);

        //var_dump($data);

        if($data['status'] == 'success')
            {
               $_SESSION['user_token'] = $data['data']['token'];
               $_SESSION['first_name'] = $data['data']['first_name'];
                $_SESSION['last_name'] = $data['data']['last_name'];
                $_SESSION['email'] = $data['data']['email'];


                header ("Location: index.php");
            }
            else{
                $_SESSION['error'] = $data['message'];
                header ("Location: login.php");
            }
    }

    curl_close($curl);

} else {
    $data = [
        'status'  => false,
        'message' => 'Invalid request'
    ];
}
