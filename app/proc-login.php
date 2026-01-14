<?php
session_start();
require_once "../inc/conn.php";

if (isset($_POST['login_btn'])) {

    $login    = strtolower(trim($_POST['login'])); // lowercase email
    $password = trim($_POST['password']);

    if ($login === '' || $password === '') {
        $_SESSION['error'] = "Please enter your login details.";
        header("Location: login.php");
        exit();
    }

    // Fetch user by email
    $stmt = $conn->prepare("
        SELECT id, firstname, email, password
        FROM accounts
        WHERE email = ?
        LIMIT 1
    ");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $result = $stmt->get_result();

    if (!$result || $result->num_rows === 0) {
        $_SESSION['error'] = "Invalid login credentials.";
        header("Location: login.php");
        exit();
    }

    $user = $result->fetch_assoc();

    // Trim hash just in case (sometimes DB stores extra spaces)
    $hash = trim($user['password']);

    if (!password_verify($password, $hash)) {
        $_SESSION['error'] = "Invalid login credentials.";
        header("Location: login.php");
        exit();
    }

    session_regenerate_id(true); // prevent session fixation

    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['firstname'];
    $_SESSION['user_email'] = $user['email'];

    header("Location: index.php");
    exit();

} else {
    header("Location: login.php");
    exit();
}
