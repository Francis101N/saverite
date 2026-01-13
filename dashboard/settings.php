<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    
<title>Settings | Saverite</title>
    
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
    
    <div class="settingsBody">
        <div class="settingsBody-head">Settings</div>

        <div class="settingsTab">
            <div class="tab">
                <button class="tablinks" onclick="openCity(event, 'Edit')" id="defaultOpen"><i class="fa-solid fa-user"></i> Edit Profile</button>
                <button class="tablinks" onclick="openCity(event, 'Change')"><i class="fa-solid fa-lock"></i> Change PIn</button>
                <button class="tablinks" onclick="openCity(event, 'Bank')"><i class="fa-solid fa-money-check"></i> Bank Details</button>
                <button class="tablinks" onclick="openCity(event, 'Support')"><i class="fa-solid fa-headset"></i> Support</button>
                <button class="tablinks" onclick="openCity(event, 'Privacy')"><i class="fa-solid fa-shield-halved"></i> Privacy Policy</button>
            </div>

            <div id="Edit" class="tabcontent">
                <div class="row">
                  <div class="col-md-6">
                    <div class="settings-row">
                      <p>First name</p>
                      <div class="settings-row-input">
                        <input type="text" placeholder="Enter your name">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="settings-row">
                      <p>Last name</p>
                      <div class="settings-row-input">
                        <input type="text" placeholder="Enter your name">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="settings-row">
                      <p>Email</p>
                      <div class="settings-row-input">
                        <input type="email" placeholder="Email">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="settings-row">
                      <p>Phone</p>
                      <div class="settings-row-input">
                        <input type="text" placeholder="Enter your num">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="settings-row">
                      <p>Date of Birth</p>
                      <div class="settings-row-input">
                        <input type="date" style="color:#0000004D;">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="settings-row">
                      <p>Gender</p>
                      <div class="settings-row-input">
                        <select class="form-select" >
                          <option selected>Select gender</option>
                          <option value="1">Male</option>
                          <option value="2">Female</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="sec-head">Security</div>
                <div class="sec-link">
                  <div class="sec-linkL">Change Password</div>
                  <div class="sec-linkR">
                    <a href="create-new-password"><i class="fa-solid fa-angle-right"></i></a>
                  </div>
                </div>
                <div class="sec-link">
                  <div class="sec-linkL">Change Security Question</div>
                  <div class="sec-linkR">
                    <a href="security-question"><i class="fa-solid fa-angle-right"></i></a>
                  </div>
                </div>
                <div class="setBtn">
                  <a href="">
                    <div class="pryBtn">
                      <button>Save Changes</button>
                    </div>
                  </a>
                </div>
            </div>

            <div id="Change" class="tabcontent">
              <div class="sec-head">Security</div> 
              <div class="row">
                <div class="col-md-4">
                    <div class="settings-row">
                      <p>Old PIN</p>
                      <div class="settings-row-input">
                        <input type="password" name="password" placeholder="Enter old PIN" id="id_password">
                        <i class="far fa-eye" id="togglePassword"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="settings-row">
                      <p>New PIN</p>
                      <div class="settings-row-input">
                        <input type="password" name="password" placeholder="Enter new PIN" id="id_password">
                        <i class="far fa-eye" id="togglePassword"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="settings-row">
                      <p>Confirm new PIN</p>
                      <div class="settings-row-input">
                        <input type="password" name="password" placeholder="Enter new PIN" id="id_password">
                        <i class="far fa-eye" id="togglePassword"></i>
                      </div>
                    </div>
                  </div>
              </div>
              <div class="setBtn">
                  <a href="">
                    <div class="pryBtn">
                      <button>Save Changes</button>
                    </div>
                  </a>
                </div>
            </div>

            <div id="Bank" class="tabcontent">
              <div class="bank-details-page">
                <div class="sec-head">Add Your Account</div>
                <p id="bdP">Only add personal account that is linked your BVN</p>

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
                      <p>Account Number</p>
                      <div class="settings-row-input">
                        <input type="text" placeholder="Enter account number">
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="settings-row">
                      <p>Bank Name</p>
                      <div class="settings-row-input">
                        <select class="form-select" >
                              <option selected>Select bank name</option>
                              <option value="1">1</option>
                              <option value="2">2</option>
                            <option value="3">3</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="setBtn" style="text-align: left;">
                  <a href="">
                    <div class="pryBtn">
                      <button>Continue</button>
                    </div>
                  </a>
                </div>
              </div>
            </div>

            <div id="Support" class="tabcontent">
              <div class="bank-details-page">
                <div class="support-head">House 4, Road 3 Unilag Estate Idimu, Lagos</div>
                <div class="support-sub">Contact Support</div>
                <div class="support-p">Phone number : 09042002222</div>
                <div class="support-p">Email : <span>enquiries@saveriteapp.com.ng</span></div>
              </div>
            </div>

            <div id="Privacy" class="tabcontent">
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Odit est repellendus ullam minus, adipisci deserunt fugit itaque sapiente quidem? Earum, laudantium dolor magni dolorum laborum rerum. Accusamus illum error ea.
            </div>


        </div>
    </div>
    
    <?php include 'inc/live-chat.php'; ?>
  </section>
</main>

<script src="./my-scr/pass-scr.js"></script>
<script src="./my-scr/tab-scr.js"></script>
<script src="./my-scr/div-scr2.js"></script>
<script src="./my-scr/div-scr.js"></script>
<script src="./my-scr/nav-scr.js"></script>
<script src="./my-scr/price-scr.js"></script>
<script src="./my-scr/price-scr2.js"></script>
<script src="./my-scr/price-scr3.js"></script>



</body>
</html>