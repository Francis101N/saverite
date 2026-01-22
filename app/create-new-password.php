<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">

  <title>Create New Password | Saverite</title>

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

  .form-alert {
    padding: 12px 15px;
    margin-bottom: 18px;
    border-radius: 6px;
    font-size: 14px;
    line-height: 1.5;
}

/* ✅ Success styling */
.form-alert.success {
    background-color: #e6ffed;   /* light green background */
    color: #0f5132;               /* dark green text */
    border-left: 4px solid #28a745; /* green accent on the left */
}
</style>

<body>

  <?php include 'inc/side-nav.php'; ?>

  <main>
    <div class="menu">
      <img src="https://arsentech.github.io/source-codes/icons/menu.svg" alt="menu" width="36" height="36" id="menu">
    </div>
    <section>

      <div class="bank-details-page">
        <div class="sec-head" style="text-align: center;">Create New Password</div>
        <p id="bdP" style="text-align: center;">Create a new password and secure your account</p>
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


        <form action="change-password.php" method="POST">

          <div class="row">
            <div class="col-md-12">
              <div class="settings-row">
                <p>Old Password</p>
                <div class="settings-row-input">
                  <input type="password" name="old_password" placeholder="Enter old password" required>
                </div>
              </div>
            </div>

            <div class="col-md-12">
              <div class="settings-row">
                <p>New Password</p>
                <div class="settings-row-input">
                  <input type="password" name="new_password" placeholder="Enter new password" required>
                </div>
              </div>
            </div>

            <div class="col-md-12">
              <div class="settings-row">
                <p>Confirm New Password</p>
                <div class="settings-row-input">
                  <input type="password" name="confirm_password" placeholder="Retype new password" required>
                </div>
              </div>
            </div>
          </div>

          <div class="setBtn">
            <div class="pryBtn">
              <button type="submit" name="change_password">Save Changes</button>
            </div>
          </div>

        </form>

      </div>

      <?php include 'inc/live-chat.php'; ?>
    </section>
  </main>


  <script src="./my-scr/div-scr2.js"></script>
  <script src="./my-scr/div-scr.js"></script>
  <script src="./my-scr/nav-scr.js"></script>
  <script src="./my-scr/price-scr.js"></script>
  <script src="./my-scr/price-scr2.js"></script>
  <script src="./my-scr/price-scr3.js"></script>


</body>

</html>