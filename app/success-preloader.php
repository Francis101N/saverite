<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
</head>
<style>
    .success-loader {
        position: fixed;
        inset: 0;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        font-family: 'Segoe UI', sans-serif;
    }

    .loader-circle {
        width: 55px;
        height: 55px;
        border: 5px solid #e0e0e0;
        border-top: 5px solid #1a73e8;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 20px;
    }

    .success-loader h3 {
        font-size: 20px;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .success-loader p {
        font-size: 14px;
        color: #555;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }
</style>

<body>
    <div class="success-loader">
        <div class="loader-circle"></div>
        <h3>Account created successfully</h3>
        <p>Redirecting to login<span id="dots">...</span></p>
    </div>

</body>
<script>
    setTimeout(() => {
        window.location.href = "login.php";
    }, 5000);

    // animated dots
    let dots = document.getElementById("dots");
    setInterval(() => {
        dots.textContent = dots.textContent.length < 3 ? dots.textContent + "." : ".";
    }, 500);
</script>

</html>