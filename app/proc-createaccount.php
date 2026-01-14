<?php
session_start();
require_once "../inc/conn.php";

if (isset($_POST['register'])) {

    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $password   = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $terms      = isset($_POST['terms']) ? $_POST['terms'] : '';

    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: create-account.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email address.";
        header("Location: create-account.php");
        exit();
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: create-account.php");
        exit();
    }

    if ($terms !== 'yes') {
        $_SESSION['error'] = "You must agree to the Terms and Conditions.";
        header("Location: create-account.php");
        exit();
    }

    // Check if email exists
    $check_email = $conn->prepare("SELECT id FROM accounts WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();

    if ($check_email->num_rows > 0) {
        $_SESSION['error'] = "An account with this email already exists. Please log in instead.";
        header("Location: create-account.php");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Generate token
    $token = bin2hex(random_bytes(32));

    // Insert account
    $insert = $conn->prepare("
        INSERT INTO accounts (firstname, lastname, email, phone, password, token)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $insert->bind_param(
        "ssssss",
        $first_name,
        $last_name,
        $email,
        $phone,
        $hashed_password,
        $token
    );

    // ✅ EXECUTE ONCE
    if ($insert->execute()) {
        include "success-preloader.php";
        exit();
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: create-account.php");
        exit();
    }

} else {
    header("Location: create-account.php");
    exit();
}
