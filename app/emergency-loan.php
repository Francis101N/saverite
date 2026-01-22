<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <title>Emergency Loan | Saverite</title>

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
            <img src="https://arsentech.github.io/source-codes/icons/menu.svg" alt="menu" width="36" height="36"
                id="menu">
        </div>
        <section>
            <div class="name_title">
                <div class="name_title-head">Emergency Loan</div>
            </div>
            <div class="balance-details-row">
                <div class="row">
                    <div class="col-md-4">
                        <div class="balance-details-rows">
                            <div class="balance-details-rows-sub">Eligible amount</div>
                            <div class="balance-details-rows-head">
                                <div class="number-display-container">
                                    <div class="number-display-cont">
                                        <div class="number-display-cont-icon">
                                            <i class="fa-solid fa-naira-sign"></i>
                                        </div>
                                        <div id="numberDisplay" class="number-display">
                                            5,340,44
                                        </div>
                                    </div>

                                    <div id="toggleIcon" class="toggle-icon">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="state-indicator" style="display:none;">
                                <span id="stateText"></span>
                            </div>
                            <div class="value-info" style="display:none;">
                                </p>
                            </div>

                            <div class="ball_img">
                                <div class="ball_image">
                                    <img src="images/ball-img1.png" class="img-fluid">
                                </div>
                            </div>
                            <div class="ball-int">
                                Up to 23% interest per annum
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="balance-details-rows">
                            <div class="balance-details-rows-sub">Amount collected</div>
                            <div class="balance-details-rows-head">
                                <div class="number-display-container">
                                    <div class="number-display-cont">
                                        <div class="number-display-cont-icon">
                                            <i class="fa-solid fa-naira-sign"></i>
                                        </div>
                                        <div id="numberDisplay2" class="number-display2">
                                            53,400
                                        </div>
                                    </div>

                                    <div id="toggleIcon2" class="toggle-icon2">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="state-indicator2" style="display:none;">
                                <span id="stateText2"></span>
                            </div>
                            <div class="value-info2" style="display:none;">
                                </p>
                            </div>
                            <div class="ball_img">
                                <div class="ball_image">
                                    <img src="images/ball-img1.png" class="img-fluid">
                                </div>
                            </div>
                            <div class="ball-int">
                                Up to 23% interest per annum
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="balance-details-rows">
                            <div class="balance-details-rows-sub">Duration</div>
                            <div class="balance-details-rows-head">
                                <div class="number-display-container">
                                    <div class="number-display-cont">
                                        6( Months )
                                    </div>
                                </div>
                            </div>
                            <div class="state-indicator3" style="display:none;">
                                <span id="stateText3"></span>
                            </div>
                            <div class="value-info3" style="display:none;">
                                </p>
                            </div>
                            <div class="ball_img">
                                <div class="ball_image">
                                    <img src="images/ball-img1.png" class="img-fluid">
                                </div>
                            </div>
                            <div class="ball-int">
                                Up to 23% interest per annum
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form id="loanForm" action="loan.php" method="POST">
                <div class="row">
                    <div class="col-md-8">
                        <div class="saving_details_page">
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
                                <div class="col-md-12">

                                    <p>How much do you want to loan</p>
                                    <div class="saving-amount">
                                        <div id="myDIV2">
                                            <button type="button" class="btn2 active2" data-amount="500">500</button>
                                            <button type="button" class="btn2" data-amount="1000">1000</button>
                                            <button type="button" class="btn2" data-amount="2000">2000</button>
                                            <button type="button" class="btn2" data-amount="5000">5000</button>
                                        </div>
                                    </div>

                                    <p>Enter Custom amount</p>
                                    <input type="number" placeholder="Enter custom amount" name="loan_amount"
                                        id="customAmount">

                                    <p>Select plan to loan from</p>
                                    <div class="saving-mth">
                                        <div id="myDIV">
                                            <button type="button" class="btn active" data-period="360">360 Days</button>
                                            <button type="button" class="btn" data-period="180">180 Days</button>
                                            <button type="button" class="btn" data-period="90">90 Days</button>
                                            <button type="button" class="btn" data-period="30">30 Days</button>
                                        </div>
                                    </div>

                                    <!-- Hidden input to store the selected repayment period -->
                                    <input type="hidden" name="repayment_period" id="repayment_period" value="360">

                                    <p>Loan reason</p>
                                    <input type="text" placeholder="Enter reason for loan" name="loan_reason"
                                        id="loanReason">

                                    <div class="pryBtn" style="margin-top: 15px;">
                                        <button type="submit" name="apply_loan">Apply for Loan</button>
                                    </div>

                                </div>
                            </div>

                        </div>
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
<script>
    // Amount buttons logic
    const amountButtons = document.querySelectorAll('#myDIV2 .btn2');
    const customAmountInput = document.getElementById('customAmount');

    amountButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            amountButtons.forEach(b => b.classList.remove('active2'));
            btn.classList.add('active2');
            customAmountInput.value = btn.dataset.amount;
        });
    });

    const periodButtons = document.querySelectorAll('#myDIV .btn');
    const hiddenInput = document.getElementById('repayment_period');

    periodButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove 'active' from all buttons
            periodButtons.forEach(btn => btn.classList.remove('active'));
            // Add 'active' to clicked button
            button.classList.add('active');
            // Set hidden input value
            hiddenInput.value = button.dataset.period;
        });
    });


</script>

</html>