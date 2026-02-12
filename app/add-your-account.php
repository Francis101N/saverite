<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">

  <title>Add Your Account | Saverite</title>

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

<body>

  <?php include 'inc/side-nav.php'; ?>

  <main>
    <div class="menu">
      <img src="https://arsentech.github.io/source-codes/icons/menu.svg" alt="menu" width="36" height="36" id="menu">
    </div>
    <section>

      <form action="process-bank-details.php" method="POST" class="bank-details-page">

        <div class="sec-head">Add Your Account</div>
        <p id="bdP">Only add personal account that is linked to your BVN</p>

        <div class="row">

          <!-- Account Name -->
          <div class="col-md-12">
            <div class="settings-row">
              <p>Account Name</p>
              <div class="settings-row-input">
                <input type="text" name="account_name" placeholder="Enter account name" required>
              </div>
            </div>
          </div>

          <!-- Account Number -->
          <div class="col-md-12">
            <div class="settings-row">
              <p>Account Number</p>
              <div class="settings-row-input">
                <input type="text" name="account_number" placeholder="Enter account number" maxlength="10" required>
              </div>
            </div>
          </div>

          <!-- Bank Name -->
          <div class="col-md-12">
            <div class="settings-row">
              <p>Bank Name</p>
              <div class="settings-row-input">
                <select name="bank_id" class="form-select" required>
                  <option value="" disabled selected>Select bank name</option>
                  <option value="1">Access Bank</option>
                  <option value="2">GTBank</option>
                  <option value="3">Zenith Bank</option>
                </select>
              </div>
            </div>
          </div>

        </div>

        <!-- Submit Button -->
        <div class="setBtn" style="text-align: left;">
          <div class="pryBtn">
            <button type="submit" name="add_bank">
              Continue
            </button>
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