<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">

  <title>Set your security question | Saverite</title>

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
    background-color: #e6ffed;
    /* light green background */
    color: #0f5132;
    /* dark green text */
    border-left: 4px solid #28a745;
    /* green accent on the left */
  }
</style>

<body>

  <?php include 'inc/side-nav.php'; ?>

  <main>
    <div class="menu">
      <img src="https://arsentech.github.io/source-codes/icons/menu.svg" alt="menu" width="36" height="36" id="menu">
    </div>
    <section>

      <form action="update_secrets.php" method="POST">

        <div class="bank-details-page">
          <div class="sec-head">Set Up Your Security Questions</div>
          <p id="bdP">
            Select security questions and provide answers that will be used to verify your identity
            when performing sensitive actions on your Saverite account.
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

          <div class="row">

            <!-- Question 1 -->
            <div class="col-md-12">
              <div class="settings-row">
                <p>Security Question 1</p>
                <div class="settings-row-input">
                  <select class="form-select" name="question_one" required>
                    <option value="" disabled selected>Select a security question</option>
                    <option value="favorite_food">What is your favorite food?</option>
                    <option value="childhood_nickname">What was your childhood nickname?</option>
                    <option value="birth_city">In which city were you born?</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Answer 1 -->
            <div class="col-md-12">
              <div class="settings-row">
                <p>Answer</p>
                <div class="settings-row-input">
                  <input type="text" name="answer_one" placeholder="Enter your answer" required>
                </div>
              </div>
            </div>

            <!-- Question 2 -->
            <div class="col-md-12">
              <div class="settings-row">
                <p>Security Question 2</p>
                <div class="settings-row-input">
                  <select class="form-select" name="question_two" required>
                    <option value="" disabled selected>Select a security question</option>
                    <option value="mother_middle_name">What is your mother’s middle name?</option>
                    <option value="first_school">What is the name of your first school?</option>
                    <option value="favorite_teacher">What is the name of your favorite teacher?</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Answer 2 -->
            <div class="col-md-12">
              <div class="settings-row">
                <p>Answer</p>
                <div class="settings-row-input">
                  <input type="text" name="answer_two" placeholder="Enter your answer" required>
                </div>
              </div>
            </div>

          </div>

          <!-- Submit -->
          <div class="setBtn" style="text-align: left;">
            <a href="">
              <div class="pryBtn">
                <button>Save</button>
              </div>
            </a>
          </div>
        </div>

      </form>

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