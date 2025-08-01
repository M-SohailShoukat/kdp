<!DOCTYPE html>
<html>
  <head>
    <title><?php echo $title; ?> | KDP Illustrations</title>
    <meta charset="UTF-8">
    <meta name="description" content="<?php echo $meta; ?>"/>
    <meta name="keywords" content="HTML, CSS, JavaScript">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css">
    <link rel="icon" href="images/favicon.png" type="image/png" sizes="">
    <link href="css/custom.css" rel="stylesheet" type="text/css">
    <link href="css/owl.carousel.min.css" rel="stylesheet" type="text/css">
    <link href="css/owl.theme.default.min.css" rel="stylesheet" type="text/css">
    <link href="css/slick.css" rel="stylesheet" type="text/css">
    <link href="css/slick-theme.css" rel="stylesheet" type="text/css">
    <link href="https://site-assets.fontawesome.com/releases/v6.0.0/css/all.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css"/>
   <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
   
  </head>
  <body>
    <div id="smooth-wrapper">
    <div id="smooth-content">
    <header>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-sm-12 col-md-11 col-lg-11 col-xl-11 col-xxl-11">
              <div class="row align-items-center">
          <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3 col-xxl-3">
            <div class="logoimg">
                <a href="https://crazyillustrations.com/">
              <img src="images/logo.png" class="img-fluid" alt="img">
              </a>
            </div>
          </div>
          <div class="col-12 col-sm-12 col-md-9 col-lg-9 col-xl-9 col-xxl-9">
            <nav class="navbar navbar-expand-lg navbar-light">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                  <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                      <a class="nav-link active" aria-current="page" href="https://crazyillustrations.com/">Home</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="about.php">About Us</a>
                    </li>
                     <li class="nav-item dropdown">
                      <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Services</a>
                      <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                  <li><a class="dropdown-item" href="modren_creative_illustration.php">Modern creative illustrations</a></li>
                  <li><a class="dropdown-item" href="children_book_illustration.php">Children Book Illustration</a></li>
                  <li><a class="dropdown-item" href="book_layout_cover_design.php">Book Layout And Cover Design</a></li>
                  </ul>
                    </li>
                     <li class="nav-item">
                      <a class="nav-link" href="portfolio.php">Portfolio </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="pricing.php"> Pricing   </a>
                    </li>
                    <!-- <li class="nav-item">-->
                    <!--  <a class="nav-link" href="contact.php">  Contact Us </a>-->
                    <!--</li>-->
                    <!--   <li class="nav-item">-->
                    <!--  <a class="nav-link view-more-banner modal_quote bts-popup-trigger" id="get-quote" href="javascript:;">  Get Quote </a>-->
                    <!--</li>-->
                    <!--<li  class="nav-item phone_icon">-->
                    <!--  <a class="nav-link" href="contact.php"> <i class="fa-solid fa-phone"></i>  </a>-->
                    <!--</li>-->
          
                   
                   
                  </ul>
                  <div class="d-flex quotelist">
                      <ul>
                          <li>
                              <a href="#" class="view-more-banner modal_quote bts-popup-trigger" id="get-quote">Get Quote</a>
                          </li>
                          <li class="phone_icon">
                              <a href="contact.php"><i class="fa-solid fa-phone"></i> </a>
                          </li>
                      </ul>
                  </div>
                </div>
           
            </nav>
          </div>
        </div>
          </div>
        </div>
      
      </div>
    </header>
    
    
    



<div class="bts-popup" role="alert">
    <div class="bts-popup-container">
        <div class="row align-items-center">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                <div class="lottieimg">
                    <lottie-player src="images//animation.json" background="transparent" speed="1" loop="true" autoplay="true"></lottie-player>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                 <div class="indOfferWrap">
            <div class="formHead">
                <p class="indText blinking">Sign-up Now to Avail Discounts!</p>
            </div>
            <!-- action="javascript:;" -->
            <form method="post" action="sendmail.php">
                <!--                <form id="PoPup" class="form-get-quotes" action="sending/index.php" method="POST">-->
                <div class="col-md-12">
                    <div class="form-group">
                        <input name="name" type="text" placeholder="Enter Name" required="" class="signup-form">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <input name="email" type="email" placeholder="Enter Email" required="" class="signup-form">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <input name="phone" type="number" placeholder="Enter Phone Number" required="" class="signup-form">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <textarea placeholder="Description" name="message" class="signup-form"></textarea>
                    </div>
                </div>
                <div class="col-md-12">
                   
                    <input type="hidden" name=" lead_source " value="crazyillustrations.com//">
                   
                    <span class="form-extra-data"></span>
                    <div class="form-group plan2 ">
                        <input type="submit" name="submit" value="Submit Now" class="btn btn-primary hide-coustomer">
                    </div>
                </div>
                <a href="javascript:;" class="bts-popup-close img-replace">Close</a>
            </form>
        </div>
            </div>
        </div>
       
        <img data-src="images/flag-bg.webp" class="img-fluid leftFlag" alt="America Flag">
    </div>
</div>
    <style>
      .hide-coustomer {
     background: linear-gradient(45deg,#FF5722 0,#CDDC39 42%,#FF5722 100%);
      border: none;
      font-family: 'Rajdhani';
      font-weight: 600;
      text-transform: uppercase;
      font-size: 25px;
      }
      .btn-primary:hover {
      color: #fff;
      background-color: #000;
      border-color: #000;
      }
      .img-replace {
      /* replace text with an image */
      display: inline-block;
      overflow: hidden;
      text-indent: 100%;
      color: transparent;
      white-space: nowrap;
      }
      .bts-popup {
      position: fixed;
      left: 0;
      top: 0;
      height: 100%;
      width: 100%;
      background-color: #272146e6;
      opacity: 0;
      visibility: hidden;
      -webkit-transition: opacity 0.3s 0s, visibility 0s 0.3s;
      -moz-transition: opacity 0.3s 0s, visibility 0s 0.3s;
      transition: opacity 0.3s 0s, visibility 0s 0.3s;
      z-index: 0;
      }
      .bts-popup.is-visible {
      opacity: 1;
      visibility: visible;
      -webkit-transition: opacity 0.3s 0s, visibility 0s 0s;
      -moz-transition: opacity 0.3s 0s, visibility 0s 0s;
      transition: opacity 0.3s 0s, visibility 0s 0s;
      z-index: 9999;
      }
      .bts-popup-container .indOfferWrap {
      max-width: 400px;
      width: 100%;
      padding: 4px 23px
      /*margin-left: 140px;*/
      }
      .form-group {
    margin: 8px 4px;
}
      .bts-popup-container .date sup {
      position: absolute;
      top: 55px;
      left: 75px;
      }
      .bts-popup-container .date sub {
      bottom: 15px;
      left: 7px;
      }
      .bts-popup-container .formHead {
      line-height: 1;
      margin: 21px 0 12px;
      }
      .bts-popup-container .formHead h2 {
      font-family: 'Rajdhani';
      font-weight: 400;
      color: #fff;
      font-size: 124px;
      text-transform: Uppercase;
      line-height: 0.9;
      }
      .bts-popup-container .formHead .date {
      font-family: 'Rajdhani';
      font-weight: 600;
      color: #fd000e;
      font-size: 133px;
      position: relative;
      }
      .bts-popup-container .formHead h2 sub,
      .bts-popup-container .formHead h2 sup {
      font-family: 'Rajdhani';
      font-weight: 600;
      color: #fff;
      font-size: 42px;
      }
      .bts-popup-container .formHead .indText {
      font-family: 'Rajdhani';
      font-weight: bold;
      color: #fd000e;
      font-size: 35px;
      text-transform: Uppercase;
      padding: 0;
      text-align:center;
      }
      .blinking {
      animation: blinkingText 1.7s infinite;
      }
      @keyframes blinkingText {
      0% {
      color: #fff;
      }
      30% {
      color: #fff;
      }
      60% {
      color: #fff;
      }
      100% {
      color: #fff;
      }
      }
      .bts-popup-container .formHead .discText {
      font-family: 'Rajdhani';
      font-weight: 500;
      color: #fff;
      font-size: 34px;
      text-transform: Uppercase;
      padding: 0;
      line-height: 1.5;
      letter-spacing: 6px;
      }
      .bts-popup-container h3 {
      font-size: 25px;
      padding: 24px 0px;
      background: #ff5725;
      color: #fff;
      margin-bottom: 26px;
      border-radius: 8px;
      }
      .bts-popup-container input {
      outline: none;
      }
      .bts-popup.is-visible input {
      width: 100%;
      padding: 8px 10px;
      border-radius: 8px;
      /*border: 1px solid #c5c5c5;*/
      }
      .bts-popup.is-visible textarea {
      width: 100%;
      padding: 8px 10px;
      border-radius: 8px;
      border: 1px solid #c5c5c5;
      resize: none;
      }
      .bts-popup-container .leftFlag {
      position: absolute;
      top: 0px;
      left: 0;
      z-index: -1;
      height: 100%;
      display: none;
      }
      .bts-popup-container {
      position: relative;
      width: 100%;
      max-width: 800px;
      max-height: 450px;
      height: 100%;
      margin: 4em auto;
      background: #01011b;
      border-radius: none;
      text-align: center;
      box-shadow: 0 0 2px rgba(0, 0, 0, 0.2);
      -webkit-transform: translateY(-40px);
      -moz-transform: translateY(-40px);
      -ms-transform: translateY(-40px);
      -o-transform: translateY(-40px);
      transform: translateY(-40px);
      /* Force Hardware Acceleration in WebKit */
      -webkit-backface-visibility: hidden;
      -webkit-transition-property: -webkit-transform;
      -moz-transition-property: -moz-transform;
      transition-property: transform;
      -webkit-transition-duration: 0.3s;
      -moz-transition-duration: 0.3s;
      transition-duration: 0.3s;
      /*border-radius: 10px 10px 0 0;*/
      overflow: hidden;
      border-radius: 20px;
      }
      .bts-popup-container img {
      padding: 0;
      }
      .bts-popup-container p {
      color: white;
      padding: 10px 40px;
      }
      .bts-popup-container .bts-popup-button {
      padding: 5px 25px;
      border: 2px solid white;
      display: inline-block;
      margin-bottom: 10px;
      }
      .bts-popup-container a {
      color: white;
      text-decoration: none;
      text-transform: uppercase;
      }
      .bts-popup-container .bts-popup-close {
      position: absolute;
      top: 8px;
      right: 8px;
      width: 30px;
      height: 30px;
      }
      .bts-popup-container .bts-popup-close::before,
      .bts-popup-container .bts-popup-close::after {
      content: '';
      position: absolute;
      top: 12px;
      width: 16px;
      height: 3px;
      background-color: white;
      }
      .bts-popup-container .bts-popup-close::before {
      -webkit-transform: rotate(45deg);
      -moz-transform: rotate(45deg);
      -ms-transform: rotate(45deg);
      -o-transform: rotate(45deg);
      transform: rotate(45deg);
      left: 8px;
      }
      .bts-popup-container .bts-popup-close::after {
      -webkit-transform: rotate(-45deg);
      -moz-transform: rotate(-45deg);
      -ms-transform: rotate(-45deg);
      -o-transform: rotate(-45deg);
      transform: rotate(-45deg);
      right: 6px;
      top: 13px;
      }
      .is-visible .bts-popup-container {
      -webkit-transform: translateY(0);
      -moz-transform: translateY(0);
      -ms-transform: translateY(0);
      -o-transform: translateY(0);
      transform: translateY(0);
      }
      
     .bts-popup-container:before {
    content: "";
    position: absolute;
    background-image: url(../images/right_blue_layer.png);
    position: absolute;
    background-position: right center;
    height: 118%;
    width: 43%;
    background-repeat: no-repeat;
    top: -15%;
    z-index: -1;
    background-size: cover;
    left: -1%;
    filter: invert(1);
}
      @media only screen and (max-width: 768px) {
      .bts-popup-container {
      margin: 2em auto;
      }
      .bts-popup-container .indOfferWrap {
      margin: 0 auto;
      }
      .bts-popup-container {
      max-width: 450px;
      }
      .bts-popup-container .formHead h2 {
      font-size: 100px;
      }
      .bts-popup-container .formHead .date {
      font-size: 100px;
      }
      .bts-popup-container .formHead h2 sub,
      .bts-popup-container .formHead h2 sup {
      text-shadow: 1px 2px #fd000e;
      }
      .bts-popup-container .date sup {
      position: absolute;
      top: 40px;
      left: 55px;
      }
      .bts-popup-container .date sub {
      bottom: 10px;
      left: 5px;
      }
      .bts-popup-container .formHead .indText {
      font-size: 29px;
      }
      .bts-popup-container .formHead .discText {
      font-size: 29px;
      letter-spacing: 5.5px;
      }
      }
      @media only screen and (max-width: 480px) {
      .bts-popup-container {
      max-width: 380px;
      }
      .bts-popup-container .indOfferWrap {
      max-width: 350px;
      }
      .bts-popup-container .formHead {
      margin: 40px 0 20px;
      }
      .bts-popup-container .formHead h2 {
      font-size: 80px;
      }
      .bts-popup-container .formHead .date {
      font-size: 80px;
      }
      .bts-popup-container .formHead h2 sub,
      .bts-popup-container .formHead h2 sup {
      font-size: 25px;
      }
      .bts-popup-container .date sup {
      top: 35px;
      left: 45px;
      }
      .bts-popup-container .date sub {
      bottom: 5px;
      left: 2px;
      }
      .bts-popup-container .formHead .indText {
      font-size: 24px;
      }
      .bts-popup-container .formHead .discText {
      font-size: 24px;
      letter-spacing: 4.5px;
      }
      }
      @media only screen and (max-width: 320px) {
      .bts-popup-container {
      max-width: 300px;
      }
      .bts-popup-container .formHead {
      margin: 60px 0 20px;
      }
      }
    </style>


