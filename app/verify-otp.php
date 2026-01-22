<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
</head>
<style>
    /* Container */
    .otp-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f5f7fa, #e4e9f0);
        padding: 20px;
    }

    /* Card */
    .otp-card {
        background: #ffffff;
        width: 100%;
        max-width: 420px;
        padding: 35px 30px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    /* Headings */
    .otp-card h2 {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #1f2937;
    }

    .otp-subtitle {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 25px;
    }

    /* Input */
    .otp-input-group input {
        width: 90%;
        padding: 14px;
        font-size: 18px;
        letter-spacing: 6px;
        text-align: center;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        outline: none;
        transition: 0.3s ease;
    }

    .otp-input-group input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    /* Button */
    .otp-btn {
        margin-top: 25px;
        width: 100%;
        padding: 14px;
        background: #38b6ff;
        border: none;
        border-radius: 8px;
        color: #ffffff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .otp-btn:hover {
        background: #1e40af;
    }

    /* Alerts */
    .form-alert {
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .form-alert.error {
        background: #fee2e2;
        color: #991b1b;
    }

    .form-alert.success {
        background: #dcfce7;
        color: #166534;
    }

    /* Footer */
    .otp-footer {
        margin-top: 20px;
        font-size: 14px;
        color: #6b7280;
    }

    .otp-footer a {
        color: #2563eb;
        font-weight: 500;
        text-decoration: none;
    }

    .otp-footer a:hover {
        text-decoration: underline;
    }

    /* Mobile tweaks */
    @media (max-width: 480px) {
        .otp-card {
            padding: 28px 20px;
        }

        .otp-card h2 {
            font-size: 22px;
        }
    }
</style>

<body>
    <div class="otp-container">
        <form action="confirm-otp.php" method="POST" class="otp-card">

            <h2>Verify Your Account</h2>
            <p class="otp-subtitle">
                Enter the 4-digit verification code sent to your email or phone number.
            </p>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="form-alert error">
                    <?= $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="form-alert success">
                    <?= $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <div class="otp-input-group">
                <input type="text" name="otp" maxlength="6" inputmode="numeric" placeholder="Enter OTP" required>
            </div>

            <button type="submit" name="confirm_otp" class="otp-btn">
                Verify OTP
            </button>

        </form>
    </div>

</body>

</html>