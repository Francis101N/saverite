<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    
<title>Complete Subscription | Saverite</title>
    
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="dist/css/bootstrap.css">

<link href="dist/font-awesome/css/all.css" rel="stylesheet" type="text/css">

<link rel="icon" href="./images/logo.png" />

<link href="dist/css/animate.css" rel="stylesheet">

<link href="dist/css/owl.carousel.css" rel="stylesheet">

<link href="dist/css/owl.theme.default.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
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
  <section >
    
    <div class="row">
        <div class="col-md-7">
            <div class="saving_details_page">
                <div class="saving_details_page-head">Complete Subscription</div>
                <br><br>
                <div class="row">
                    <div class="col-md-10">

                    <div class="pay-check">Paystack Checkout</div>    
                    <p id="comp-p">Use one of the payment methods below to pay NGN 50 to EASTWOOD (IDIMU) CORPORATIVE MULTIPURPOSE SOCIETY </p>
                        
                    <div class="complete_page">
                        
                        <button type="button" data-toggle="modal" data-target="#exampleModal" ><span><i class="ph ph-credit-card"></i></span> Pay with Card</button>
                        
                    </div>    
                        
                    <div class="complete_page">
                        <button><span><i class="ph ph-device-mobile"></i></span> Pay with Transfer</button>
                    </div>
                        
                    <div class="complete_page">
                        <button><span><i class="ph ph-asterisk"></i></span> Pay with USSD</button>
                    </div>
                        

                        
                        <a href="savings-summary">
                            <div class="pryBtn">
                                <button><i class="ph ph-x"></i>  Cancel Payment</button>
                            </div>
                        </a>

                        <div class="securedp">
                          <i class="fa-solid fa-lock"></i>  Secured by <span>Paystack</span>
                        </div>
                    </div>
                </div>
            </div>            
        </div>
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

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">      
      <div class="modal-body">
        <div class="modal-body-box">
            <div class="modal-email">Josephoye@gmail.com</div>
            <div class="modal-pay">
                <span id="modal-span1">Pay</span>
                <span id="modal-span2">NGN</span>
                <span id="modal-span2">5000</span>
            </div>
            <div class="ent-dts">Enter your card details to pay</div>
            <div class="modal-input">
                <div class="modal-input-head">Card Number</div>
                <input type="text" placeholder="0000 0000 0000 0000">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="modal-input">
                        <div class="modal-input-head">Card Expire</div>
                        <input type="text" placeholder="MM / YY">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="modal-input">
                        <div class="modal-input-head">CVV</div>
                        <input type="text" placeholder="123">
                    </div>
                </div>
            </div>
            <button>Pay NGN 5000</button>
        </div>        
      </div>      
    </div>
  </div>
</div>

</body>
</html>