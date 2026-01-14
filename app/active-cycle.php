<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    
<title>Active Cycle | Saverite</title>
    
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
    <div class="name_title">
        <div class="name_title-head">My Savings </div>        
    </div>
    <div class="activP">
        <p>Track all your active and completed saving plans</p>
    </div>
    <div class="balance-details-row">
        <div class="row">
            <div class="col-md-4">
                <div class="balance-details-rows">
                    <div class="balance-details-rows-sub">Total Savings</div>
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
                    <div class="value-info" style="display:none;"></p>
                    </div>
                    <div class="avail_ball">Available Balance</div>
                    <a href="savings-details">
                        <button>Start Saving</button>
                    </a>
                    <div class="ball_img">
                        <div class="ball_image">
                            <img src="images/ball-img1.png" class="img-fluid">
                        </div>
                    </div>
                    <div class="ball-int">
                        Up to 23%  interest per annum
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="balance-details-rows">
                    <div class="balance-details-rows-sub">Total Interest</div>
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
                    <div class="value-info2" style="display:none;"></p>
                    </div>
                    <div class="avail_ball">Available Balance</div>
                    <div class="ball_img">
                        <div class="ball_image">
                            <img src="images/ball-img1.png" class="img-fluid">
                        </div>
                    </div>
                    <div class="ball-int">
                        Up to 23%  interest per annum
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="balance-details-rows">
                    <div class="balance-details-rows-sub">Total Rewards</div>
                    <div class="balance-details-rows-head">
                        <div class="number-display-container">
                            <div class="number-display-cont">
                                <div class="number-display-cont-icon">
                                    <i class="fa-solid fa-naira-sign"></i>
                                </div>
                                <div id="numberDisplay3" class="number-display3">
                              5,000
                            </div>
                            </div>                            
                            <div id="toggleIcon3" class="toggle-icon3">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                    </div>
                    <div class="state-indicator3" style="display:none;">
                        <span id="stateText3"></span>
                    </div>        
                    <div class="value-info3" style="display:none;"></p>
                    </div>
                    <div class="avail_ball">Available Balance</div>
                    <div class="ball_img">
                        <div class="ball_image">
                            <img src="images/ball-img1.png" class="img-fluid">
                        </div>
                    </div>
                    <div class="ball-int">
                        Up to 23%  interest per annum
                    </div>
                </div>
            </div>
        </div>
    </div>
        
    <div class="actice_circle-page">
        <div class="tab">
            <button class="tablinks" onclick="openCity(event, 'Activec')" id="defaultOpen">Active Cycle</button>
            <button class="tablinks" onclick="openCity(event, 'Completedc')">Completed Cycle</button>
        </div>

        <div id="Activec" class="tabcontent">
            <div class="actice_circle-page-row">
                <div class="row">
                    <div class="col-md-3">
                        <div class="actice_circle-page-rows">
                            <div class="actice_circle-page-rows-head">360 Days</div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Target  Amount</div>
                                <div class="actice_circle-tabs">100,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Saved so far</div>
                                <div class="actice_circle-tabs">70,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Status</div>
                                <div class="actice_circle-tab2">Active</div>
                            </div>
                            <div class="act-line"></div>
                            <div class="actice_circle-link">
                                <a href="active-cycle-details">View detalis</a>
                            </div>
                        </div>                        
                    </div>
                    <div class="col-md-3">
                        <div class="actice_circle-page-rows">
                            <div class="actice_circle-page-rows-head">180 Days</div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Target  Amount</div>
                                <div class="actice_circle-tabs">100,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Saved so far</div>
                                <div class="actice_circle-tabs">70,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Status</div>
                                <div class="actice_circle-tab2">Active</div>
                            </div>
                            <div class="act-line"></div>
                            <div class="actice_circle-link">
                                <a href="active-cycle-details">View detalis</a>
                            </div>
                        </div>                        
                    </div>
                    <div class="col-md-3">
                        <div class="actice_circle-page-rows">
                            <div class="actice_circle-page-rows-head">90 Days</div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Target  Amount</div>
                                <div class="actice_circle-tabs">100,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Saved so far</div>
                                <div class="actice_circle-tabs">70,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Status</div>
                                <div class="actice_circle-tab2">Active</div>
                            </div>
                            <div class="act-line"></div>
                            <div class="actice_circle-link">
                                <a href="active-cycle-details">View detalis</a>
                            </div>
                        </div>                        
                    </div>
                    <div class="col-md-3">
                        <div class="actice_circle-page-rows">
                            <div class="actice_circle-page-rows-head">30 Days</div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Target  Amount</div>
                                <div class="actice_circle-tabs">100,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Saved so far</div>
                                <div class="actice_circle-tabs">70,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Status</div>
                                <div class="actice_circle-tab2">Active</div>
                            </div>
                            <div class="act-line"></div>
                            <div class="actice_circle-link">
                                <a href="active-cycle-details">View detalis</a>
                            </div>
                        </div>                        
                    </div>
                </div>
                <div class="startNew">
                    <div class="startNewL">Start a New Cycle</div>
                    <div class="startNewR">
                        <a href="index"><i class="fa-solid fa-plus"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div id="Completedc" class="tabcontent">
            <div class="actice_circle-page-row">
                <div class="row">
                    <div class="col-md-3">
                        <div class="actice_circle-page-rows">
                            <div class="actice_circle-page-rows-head">360 Days</div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Target  Amount</div>
                                <div class="actice_circle-tabs">100,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Saved so far</div>
                                <div class="actice_circle-tabs">70,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Status</div>
                                <div class="actice_circle-tab2">Matured</div>
                            </div>
                            <div class="act-line"></div>
                            <div class="actice_circle-link">
                                <a href="withdraw-funds">Withdraw</a>
                            </div>
                        </div>                        
                    </div>
                    <div class="col-md-3">
                        <div class="actice_circle-page-rows">
                            <div class="actice_circle-page-rows-head">180 Days</div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Target  Amount</div>
                                <div class="actice_circle-tabs">100,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Saved so far</div>
                                <div class="actice_circle-tabs">70,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Status</div>
                                <div class="actice_circle-tab2">Matured</div>
                            </div>
                            <div class="act-line"></div>
                            <div class="actice_circle-link">
                                <a href="withdraw-funds">Withdraw</a>
                            </div>
                        </div>                        
                    </div>
                    <div class="col-md-3">
                        <div class="actice_circle-page-rows">
                            <div class="actice_circle-page-rows-head">90 Days</div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Target  Amount</div>
                                <div class="actice_circle-tabs">100,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Saved so far</div>
                                <div class="actice_circle-tabs">70,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Status</div>
                                <div class="actice_circle-tab2">Matured</div>
                            </div>
                            <div class="act-line"></div>
                            <div class="actice_circle-link">
                                <a href="withdraw-funds">Withdraw</a>
                            </div>
                        </div>                        
                    </div>
                    <div class="col-md-3">
                        <div class="actice_circle-page-rows">
                            <div class="actice_circle-page-rows-head">30 Days</div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Target  Amount</div>
                                <div class="actice_circle-tabs">100,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Saved so far</div>
                                <div class="actice_circle-tabs">70,000</div>
                            </div>
                            <div class="actice_circle-tab">
                                <div class="actice_circle-tabs">Status</div>
                                <div class="actice_circle-tab2">Matured</div>
                            </div>
                            <div class="act-line"></div>
                            <div class="actice_circle-link">
                                <a href="withdraw-funds">Withdraw</a>
                            </div>
                        </div>                        
                    </div>
                </div>
                <div class="startNew">
                    <div class="startNewL">Start a New Cycle</div>
                    <div class="startNewR">
                        <a href="index"><i class="fa-solid fa-plus"></i></a>
                    </div>
                </div>
            </div> 
        </div>
    </div>

    
    <?php include 'inc/live-chat.php'; ?>
  </section>
</main>

<script src="./my-scr/tab-scr.js"></script>
<script src="./my-scr/div-scr2.js"></script>
<script src="./my-scr/div-scr.js"></script>
<script src="./my-scr/nav-scr.js"></script>
<script src="./my-scr/price-scr.js"></script>
<script src="./my-scr/price-scr2.js"></script>
<script src="./my-scr/price-scr3.js"></script>


</body>
</html>