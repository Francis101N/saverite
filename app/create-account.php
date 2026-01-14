<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">

  <title>Create Account | Saverite</title>

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="dist/css/bootstrap.css">

  <link href="dist/font-awesome/css/all.css" rel="stylesheet" type="text/css">

  <link rel="icon" href="./images/logo.png" />

  <link href="dist/css/animate.css" rel="stylesheet">

  <link href="dist/css/owl.carousel.css" rel="stylesheet">

  <link href="dist/css/owl.theme.default.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <script src="dist/js/jquery.3.4.1.min.js"></script>

  <script src="dist/js/popper.js" type="text/javascript"></script>

  <script src="dist/js/bootstrap.js" type="text/javascript"></script>

  <script src="dist/js/owl.carousel.js"></script>

  <script src="https://unpkg.com/@phosphor-icons/web"></script>


  <!-- Main Stylesheet -->

  <link href="dist/style.css" rel="stylesheet" type="text/css" media="all">

  <script src="dist/js/wow.min.js"></script>
  <script>
    new WOW().init();
  </script>
</head>
<style>
  .form-alert {
    padding: 12px 15px;
    margin-bottom: 18px;
    border-radius: 6px;
    font-size: 14px;
    line-height: 1.5;
  }

  .form-alert.error {
    background-color: #ffecec;
    color: #b30000;
    border-left: 4px solid #ff4d4d;
  }
</style>

<body>


  <div class="container">
    <div class="loginPage">
      <div class="login-logo">
        <img src="images/logo.png" class="img-fluid">
      </div>

      <form action="proc-createaccount.php" method="POST" class="loginPage-box">

        <div class="loginPage-box-head">Create Account</div>
        <p id="loginPage-boxp">Welcome to the future savings.</p>

        <?php if (isset($_SESSION['error'])): ?>
          <div class="form-alert error">
            <?= $_SESSION['error'];
            unset($_SESSION['error']); ?>
          </div>
        <?php endif; ?>

        <div class="row">

          <div class="col-md-6">
            <div class="settings-row">
              <p>First name</p>
              <div class="settings-row-input">
                <input type="text" name="first_name" placeholder="Enter your first name" required>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="settings-row">
              <p>Last name</p>
              <div class="settings-row-input">
                <input type="text" name="last_name" placeholder="Enter your last name" required>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="settings-row">
              <p>Email</p>
              <div class="settings-row-input">
                <input type="email" name="email" placeholder="Enter your email address" required>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="settings-row">
              <p>Phone</p>
              <div class="settings-row-input">
                <input type="text" name="phone" placeholder="Enter your phone number" required>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="settings-row">
              <p>Password</p>
              <div class="settings-row-input">
                <input type="password" name="password" placeholder="Enter your password" id="password" required>
                <i class="far fa-eye" id="togglePassword"></i>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="settings-row">
              <p>Retype Password</p>
              <div class="settings-row-input">
                <input type="password" name="confirm_password" placeholder="Re-enter your password"
                  id="confirm_password" required>
                <i class="far fa-eye" id="toggleConfirmPassword"></i>
              </div>
            </div>
          </div>

          <div class="col-md-12">
            <div class="log_nav">
              <div class="log_navL">
                <label>
                  <input type="checkbox" name="terms" value="yes" required>
                  I agree with <span><a href="terms">Terms and Conditions</a></span>
                </label>
              </div>
            </div>
          </div>

        </div>

        <div class="log-btn">
          <button type="submit" name="register">Create Account</button>
        </div>

        <div class="log-already">
          Already have an account? <a href="login">Login</a>
        </div>

      </form>

    </div>
  </div>


  <script src="./my-scr/pass-scr.js"></script>


</body>

</html>