<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    
<title>Login | Saverite</title>
    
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


 <div class="container">
    <div class="loginPage">
        <div class="login-logo">
            <img src="images/logo.png" class="img-fluid">
        </div>
        <div class="loginPage-box">
            <div class="loginPage-box-head">Welcome Back!</div>
            <p id="loginPage-boxp">Login to continue  saving with your circle</p>

            <div class="row">
                <div class="col-md-12">
                    <div class="settings-row">
                      <p>Account Name</p>
                      <div class="settings-row-input">
                        <input type="text" placeholder="Enter account name">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="settings-row">
                      <p>Password</p>
                      <div class="settings-row-input">
                        <input type="password" name="password" placeholder="Enter your password" id="id_password">
                        <i class="far fa-eye" id="togglePassword"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="log_nav">
                        <div class="log_navL">
                            <label>
                                <input type="checkbox" name="subscribe" value="yes">
                                Remember me
                            </label>
                        </div>
                        <div class="log_navR">
                            <a href="forgot-password">Forget Password?</a>
                        </div>
                    </div>
                  </div>
            </div>
            <div class="log-btn">
                <a href="index"><button>Login</button></a>
            </div>
            <div class="hava-acct">
                Have no account? <a href="create-account">Register now</a> 
            </div>
        </div>
    </div>
 </div>


<script src="./my-scr/pass-scr.js"></script>


</body>
</html>