<?php
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$queryString = http_build_query($_GET);
$redirectUrl = $scheme . "://" . $host . "/login.php";
if (!empty($queryString)) {
    $redirectUrl .= "?" . $queryString;
}
// Redirect
header("Location: " . $redirectUrl);
exit();
?>
<!DOCTYPE html>
<html lang="en-US" class="no-js">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Saxum Durum</title>
   <link rel="icon" type="image/png" href="images/favicon-new.png?v=10101010.43" />
   <!-- Stylesheets -->
   <link rel="stylesheet" href="css/e16616e83db4f09326c8f3e6dcb89dc5.css?v=<?= rand(0, 100000) ?>" data-minify="1" />
   <link rel='stylesheet' id='wpacu-combined-google-fonts-css' href='https://fonts.googleapis.com/css?family=Cormorant+Garamond:500italic|Montserrat:300,400,500,600,800|Open+Sans:300,400,600,700&amp;subset=latin,latin-ext' type='text/css' media='all' />
   <link rel='stylesheet' id='flickity-styles-css' href='css/flickity.min.css' type='text/css' media='all' />
   <link rel="stylesheet" type="text/css" href="css/style.css">
   <style>
      header.header .header__wrapper a img:nth-child(2) {
         display: none;
      }
      .header__wrapper_logo img{
         width: 150px;
      }
      header.header.header-fixed .header__wrapper a img:first-child {
         display: none;
      }
      header.header.header-fixed .header__wrapper a img:nth-child(2) {
         display: block;
      }
      .header__wrapper_menu ul {
        max-width: 688px;
        display: flex;
        justify-content: space-between;
        align-items: center;
     }
     .footer-logos{
      display: flex;
      justify-content: center;
      align-items: center;
   }
   .video-for-desktop{
      margin-top: -10px;
      /*transform: translate(0, -78px);*/
   }
   .embed-container { 
      position: relative; 
      padding-bottom: 40.25%; 
      height: 0; 
      overflow: hidden; 
      max-width: 100%; 
   } 
   .embed-container iframe, .embed-container object, .embed-container embed { 
      position: absolute; 
      top: 0; 
      left: 0; 
      width: 100% !important; 
      height: 100% !important; 
   }
   .ready-main-btn {
    position: static;
    top: auto;
    right: auto;
    transform: none;
    margin: 20px auto;
}
@media screen and (max-width:1400px){ 
 .ready{
        padding-top:0 !important
    }
    .main {
    min-height: 140px;
}
}
   @media(max-width:768px){
      .header__wrapper_logo img:first-child{
         height: 36px;
      }
   }
   @media(min-width:769px){
      .header__wrapper_menu ul li {
        margin-right: 30px!important;
        text-align: center;
     }
     a.header__wrapper_logo img:first-child {
        justify-content: center;
        display: block;
        margin: 0 auto;
     }
  }
  @media(max-width:767px){
   .footer-logos > *{
      width: 25%;
   }
   .faq_desc p{
      font-size: 14px;
   }
}
.footer-logos > *{
   margin: 1px;
}
@media only screen and (max-width: 600px){
   .footer-logos>*:not(:last-child) {
     margin-bottom: 0;
     margin-right: 10px;
  }
}
.ready__item_icon{
   background-image: url(../images/logo-white2.png)!important;
}
@media screen and (max-width: 767px){
   .sa-button{
      margin-left: auto!important;
      margin-right: auto!important;
   }
}   
@media screen and (max-width: 767px){
   .ready__item_icon{
      background-image: url(../images/logo-white2.png)!important;
   }
   .ready__item_icon{
      width: 100%;
      background-size: 150px;
   }
   a.header__wrapper_logo img:first-child{
      max-width: 200px;
   }
}
@media screen and (max-width: 576px){
   .ready__item_icon{
      width: 47%;
      visibility: hidden;
   }
   .main__wrapper_item-text {
    line-height: 136%;
 }
}
@media screen and (min-width:768px) and (max-width:768px) {
   .ready__item{
      margin-top: 0!important;
   }
   img.ready__img.d-block{
      height: 200px;
      margin: 0 auto;
   }
}
@media screen and (min-width:768px) and (max-width:1090px)  {
  .custom__title, .difference .box__title{
    font-size: 44px;
 }
}
@media screen and (max-width:992px){
   .main__video_desc {
     display: block; 
     opacity: 1; 
     visibility: visible; 
}
.video-for-desktop {
    margin-top: -6px;
}
}
.main__video_desc {
    object-fit: fill;
}
</style>
<!-- Meta Pixel Code -->
<script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '#####');
  fbq('track', 'PageView');
  fbq('track', 'ViewContent');
</script>
<noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=#####&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
</head>
<body>
   <header class="header" id="header">
      <div class="container">
         <div class="row">
            <div class="col-12 d-flex justify-content-center position-relative">
               <div class="header__wrapper">
                  <a href="index.php" class="header__wrapper_logo"> 
                     <img src="images/logo-white2.png?v=1.23" />
                     <img src="images/logo-mountain.png" />
                  </a> 
                  <!-- <span class="header__wrapper_mob-info"></span> -->
                  <div class="hamburger"> <span class="bar"></span> 
                     <span class="bar"></span> <span class="bar"></span>
                  </div>
                  <nav class="header__wrapper_menu">
                     <ul id="menu-main" class="menu">
                        <li id="menu-item-223" class="menu-sign-up right signup menu-item menu-item-type-custom menu-item-object-custom menu-item-223"><a href="signup.php">Sign Up</a></li>
                        <li id="menu-item-1832" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1832"><a href="products.php">Products</a></li>
                        <li id="menu-item-1705" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1705"><a href="faqs.php">FAQs</a></li>
                        <li id="menu-item-222" class="menu-not-sign-up right menu-item menu-item-type-custom menu-item-object-custom menu-item-222"><a href="login.php">Members</a></li>
                     </ul>
                  </nav>
               </div>
            </div>
         </div>
      </div>
   </header>
   <section class="main">
      <h1 class="taghHide">Live Spontaneously</h1>
 <div class='embed-container'>
         <iframe class="main__video_desc video-for-desktop safari_12" src="https://player.vimeo.com/video/744208885?autoplay=1&loop=1&autopause=0&background=1&color=ffffff&controls=0&portrait=0" frameborder="0" webkitallowfullscreen="" mozallowfullscreen="" class="main__video_desc" allowfullscreen=""></iframe>
      </div>
         
      </section>
      <section class="ready position-relative">
         <a href="signup.php" class="sa-button ready-main-btn d-xl-none d-flex justify-content-center align-items-center">Get Started</a>
         <div class="main-box">
            <div class="container">
               <div class="row">
                  <div class="col-12">
                     <div class="main__wrapper">
                        <article class="main__wrapper_item">
                           <div class="mwi_div">
                              <span></span>
                              <h2 class="main__wrapper_item-title">Works 5x faster</h2>
                              <p class="main__wrapper_item-text">Saxum Durum’s unique combo gets you to peak 5x faster than other treatments.</p>
                           </div>
                        </article>
                        <article class="main__wrapper_item">
                           <div class="mwi_div">
                              <span></span>
                              <h2 class="main__wrapper_item-title">A Trusted Combo</h2>
                              <p class="main__wrapper_item-text">We craft a blend of 3 all-star treatments in every dose: Si + Ta + APO.</p>
                           </div>
                        </article>
                        <article class="main__wrapper_item">
                           <div class="mwi_div">
                              <span></span>
                              <h2 class="main__wrapper_item-title">Custom Dosages</h2>
                              <p class="main__wrapper_item-text">Our doctors work with you to craft the perfect dosage for your needs.</p>
                           </div>
                        </article>
                        <article class="main__wrapper_item">
                           <div class="mwi_div">
                              <span></span>
                              <h2 class="main__wrapper_item-title">Great taste</h2>
                              <p class="main__wrapper_item-text">Saxum Durum tastes like a breath mint. No more bitter pills to <br class="d-sm-none"> chew or swallow.</p>
                           </div>
                        </article>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="main-ready newEdits" style="cursor: default;">
            <div class="container">
               <div class="row">
                  <div class="col-md-6 col-12 d-flex justify-content-md-end justify-content-center pe-md-5 px-3">
                     <!--<img class="ready__img d-block"  alt="" src="images/sd-ready-img.png">
                        <img class="ready__img d-xxl-none"  alt="" src="images/sd-blaster-mob.png"> -->
                        <img class="ready__img d-block"  alt="" src="images/sd-ready-img.png">
                     </div>
                     <div class="col-md-6 col-12 ps-md-5 px-3">
                        <div class="ready__item">
                           <h1 class="taghHide">Saxum Durum Ready</h1>
                           <span class="ready__item_icon"></span> <a href="signup.php" class="sa-button">Buy Now</a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <section class="tips">
            <div class="container">
               <div class="row">
                  <div class="col-12 p-lg-0">
                     <div class="tips__wrapper">
                        <div class="tips__wrapper_item">
                           <div class="tips__video1">
                              <div class="position-relative tips__video1_box">
                                 <video style="visibility: visible;" width="100%" muted loop playsinline autoplay="autoplay" controls="false" id="autoplay">
                                    <source src="video/Graph_Animation_New.webm" type="video/webm">
                                       <source src="video/Graph_Animation_New.mp4" type="video/mp4">
                                          Sorry, your browser doesn't support embedded videos.
                                       </video>
                                       <div class="tips__video1_item item-1"> <span class="tips-info"></span></div>
                                       <div class="tips__video1_item item-2"> <span class="tips-info"></span></div>
                                       <div class="tips__video1_item item-3"> <span class="tips-info"></span></div>
                                       <article class="tips-hover hover-1">
                                          <div class="tips-hover__popup">
                                             <button class="tips-hover__close"></button>
                                             <h3 class="tips-hover__title">Sildenafil</h3>
                                             <p class="tips-hover__text"> Sildenafil is the generic form of a little brand known as Viagra. It’s now included as a trusty ingredient in Saxum Durum Ready’s formula. Sildenafil has become a world-famous, trusted ED treatment since it hit the market in 1998. Known for its fast peak-action, sildenafil is a PDE5 inhibitor. PDE5 inhibitors work as vasodilators (aka blood vessel dilators) allowing increased blood flow. Following sexual stimulation, blood flows to the penis causing it to engorge and become erect.</p>
                                          </div>
                                       </article>
                                       <article class="tips-hover hover-2">
                                          <div class="tips-hover__popup">
                                             <button class="tips-hover__close"></button>
                                             <h3 class="tips-hover__title">Tadalafil</h3>
                                             <p class="tips-hover__text"> Tadalafil (the generic of Cialis) is one of the trusted ingredients in Saxum Durum Ready. Since it hit the market in 2003, tadalafil has become a titan in the world of ED treatment. Tadalafil is a PDE5 inhibitor. PDE5 inhibitors are vasodilators, which dilate the blood vessels, causing increased blood flow. The blood flow to the penis then increases following sexual stimulation. The results? A strong, lasting erection. Tadalafil stays in your system longer. So, depending on your dosage, you can enjoy its effects for 24-36 hours when stimulated.</p>
                                          </div>
                                       </article>
                                       <article class="tips-hover hover-3">
                                          <div class="tips-hover__popup">
                                             <button class="tips-hover__close"></button>
                                             <h3 class="tips-hover__title">APO</h3>
                                             <p class="tips-hover__text"> It's the latest ingredient in the Saxum Durum formula --APO. <br class="d-none d-lg-block"> APO is a dopamine promoter (not a pain killer). It primes the brain for sexual arousal by activating the dopamine receptors in the brain involved with erection production. It's pure bliss.</p>
                                          </div>
                                       </article>
                                    </div>
                                 </div>
                                 <div class="item-box item-box-main">
                                    <h1 class="item-box__title"> <span></span> set the new standard for E.D. treatment.</h1>
                                    <div class="item-box__desc d-none d-xl-block">
                                       <p> Saxum Durum Ready + APO is the only E.D. treatment on the market offering sildenafil +tadalafil + APO in one sublingual dose. Other treatments make you choose. Sildenafil is the active ingredient in Viagra, tadalafil is the active ingredient in Cialis, and APO is a dopamine promoter. When combined, the result is a fast-acting and long-lasting effect.</p>
                                    </div>
                                 </div>
                                 <div class="item-box__desc d-xl-none">
                                    <p> Saxum Durum Ready + APO is the only E.D. treatment on the market offering sildenafil + tadalafil + APO in one sublingual dose. Other treatments make you choose. Sildenafil is the active ingredient in Viagra, tadalafil is the active ingredient in Cialis, and APO is a dopamine promoter. When combined, the result is a fast-acting and long-lasting effect.</p>
                                 </div>
                              </div>
                              <div class="tips__wrapper_item">
                                 <div class="item-box">
                                    <div class="item-box__subtitle">
                                       <p> What makes Saxum Durum different from other treatments?</p>
                                       <span></span>
                                    </div>
                                    <h2 class="item-box__title"> Sublingual</h2>
                                    <div class="item-box__desc">
                                       <p><span> If this is your first time hearing this word, it won't be your last.</span></p>
                                       <p> Sublinguals (sub-lin-gual) are one of the fastest and most effective ways to administer the ingredients included in Saxum Durum Ready. Sublingual delivery allows Saxum Durum Ready to take effect up to 5x faster than pills or chewables.</p>
                                       <p> Saxum Durum isn't the first to make a sublingual troche, but we certainly do it best, and are the only ones that don't have a strong, bitter taste.</p>
                                       <p> <span> How does it work? </span></p>
                                       <p class="d-none d-xl-block"> When you place a sublingual troche under your tongue, it begins to dissolve.</p>
                                    </div>
                                 </div>
                                 <div class="tips__video1 tips__right">
                                    <div class="tips__right_modal">
                                       <p> Here, the medicine directly enters the bloodstream through the mucous membranes under the tongue.</p>
                                       <p>With a sublingual troche, the medicine bypasses the digestive system and liver.</p>
                                       <p><span> That's how you see results in 15 min. or less </span> after it dissolves.</p>
                                       <p> Our formula includes 3 all-star ingredients: sildenafil (Viagra) + tadalafil (Cialis) + APO (a dopamine promoter).</p>
                                       <p>We combine these in ratios fit for your unique needs. It's a one-stop-shop.</p>
                                    </div>
                                    <button type="button" class="tips__right_readmore" data-bs-toggle="modal" data-bs-target="#tips__right_modal-1"> <span></span> Read more </button>
                                    <div class="modal fade tips__right_modal-popup" id="tips__right_modal-1" tabindex="-1" aria-labelledby="tips__right_modal-1Label" aria-hidden="true">
                                       <div class="modal-dialog modal-fullscreen">
                                          <div class="modal-content">
                                             <div class="modal-header"> <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                                             <div class="modal-body">
                                                <h3> Sublingual</h3>
                                                <p> When you place a sublingual troche under your tongue, it begins to dissolve.</p>
                                                <p> Here, the medicine directly enters the bloodstream through the mucous membranes under the tongue.</p>
                                                <p> With a sublingual troche, the medicine bypasses the digestive system and liver.</p>
                                                <p> That's how you see results in 15 min. or less after it dissolves. Our formula includes up to 3 all-star ingredients: sildenafil (Viagra) + tadalafil (Cialis) + APO (a dopamine promoter).</p>
                                                <p> We combine these in ratios fit for your unique needs. <br class="d-md-none"> It's a one-stop-shop.</p>
                                             </p>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="tips__right_image-subl">
                                    <img alt="Sublingual animation." src="images/meter.gif">
                                 </div>
                              </div>
                           </div>
                           <div class="tips__wrapper_item">
                              <div class="item-box">
                                 <div class="item-box__subtitle">
                                    <p> What makes Saxum Durum different from other treatments?</p>
                                    <span></span>
                                 </div>
                                 <h2 class="item-box__title"> Custom <br> Dosages</h2>
                                 <div class="item-box__desc">
                                    <p> <span> Saxum Durum Ready + APO isn’t just a “fire and forget” treatment. </span> Our doctors work closely with you to ensure you’re getting the correct dosage. <span> Need to make some adjustments with your order? </span> Just let your doctor know through the Member’s Portal, and they’ll get you squared away.</p>
                                    <p> We craft a custom blend of 3 trusted ingredients in 1 sublingual troche. In each little blue square, you get a tailored combo of sildenafil (Viagra), tadalafil (Cialis), and APO (a dopamine promoter).</p>
                                 </div>
                              </div>
                              <div class="tips__video1 tips__right">
                                 <div class="tips__right_modal">
                                    <p> Saxum Durum combines these meds for a custom-tailored fit for your unique needs.</p>
                                    <p> When you submit your answers to the online medical questionnaire through our HIPAA compliant server, one of our board-certified doctors evaluates it to ensure that you get the most optimized treatment possible.</p>
                                 </div>
                                 <button type="button" class="tips__right_readmore" data-bs-toggle="modal" data-bs-target="#tips__right_modal-2"> <span></span> Read more </button>
                                 <div class="modal fade tips__right_modal-popup" id="tips__right_modal-2" tabindex="-1" aria-labelledby="tips__right_modal-2Label" aria-hidden="true">
                                    <div class="modal-dialog modal-fullscreen">
                                       <div class="modal-content">
                                          <div class="modal-header"> <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                                          <div class="modal-body">
                                             <h3> Custom Dosages</h3>
                                             <p> Saxum Durum combines these meds for a custom-tailored fit for your unique needs.</p>
                                             <p> When you submit your answers to the online medical questionnaire through our HIPAA compliant server, one of our board-certified doctors evaluates it to ensure that you get the most optimized treatment possible.</p>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <img class="tips__right_img d-none d-md-block" alt="Custom Dosages image" width="500px" src="images/CustomDosagesDesktop.png">
                                 <img class="tips__right_img d-md-none d-block" alt="Custom Dosages image" width="300px" src="images/CustomDosagesMobile@2.png">
                              </div>
                           </div>
                        </div>
                        <div class="tips__nav d-xl-block d-none"> <span class="tips__nav_item"> Revolutionary Combo </span> <span class="tips__nav_item"> Sublingual </span> <span class="tips__nav_item"> Custom Dosages </span></div>
                     </div>
                  </div>
               </div>
            </section>
            <section class="started">
               <div class="container">
                  <div class="row">
                     <div class="col-12 d-flex justify-content-center">
                        <div class="started__wrapper">
                           <h1 class="started__wrapper_title">Experience <span></span> Difference</h1>
                           <a href="signup.php" class="sa-button">Get Started</a>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
            <section class="reviews">
               <div class="container">
                  <div class="row">
                     <div class="col-12">
                        <h1 class="reviews__title">Lots of love on Social Media</h1>
                        <div class="reviews__wrapper">
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="Jason review. Desktop version image." class="item-box__bg_768" src="images/D01.png">
                                    <img alt="Jason review. Mobile version image." src="images/01.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="Kenneth review. Desktop version image." class="item-box__bg_768" src="images/D02.png">
                                    <img alt="Kenneth review. Mobile version image." src="images/02.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="Steven review. Desktop version image." class="item-box__bg_768" src="images/D03.png">
                                    <img alt="Steven review. Mobile version image." src="images/03.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="Larry review. Desktop version image." class="item-box__bg_768" src="images/D04.png">
                                    <img alt="Larry review. Mobile version image." src="images/04.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="Matt review. Desktop version image." class="item-box__bg_768" src="images/D05.png">
                                    <img alt="Matt review. Mobile version image." src="images/05.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="John review. Desktop version image." class="item-box__bg_768" src="images/D06.png">
                                    <img alt="John review. Mobile version image." src="images/06.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="Kenneth M. review. Desktop version image." class="item-box__bg_768" src="images/D07.png">
                                    <img alt="Kenneth M. review. Mobile version image." src="images/07.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="Allen review. Desktop version image." class="item-box__bg_768" src="images/D08.png">
                                    <img alt="Allen review. Mobile version image." src="images/08.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="K. Padraig review. Desktop version image." class="item-box__bg_768" src="images/D09.png">
                                    <img alt="K. Padraig review. Mobile version image." src="images/09.png">
                                 </div>
                              </span>
                           </div>
                           <div class="reviews__wrapper_item">
                              <span class="item-box__border">
                                 <div class="item-box__bg">
                                    <img alt="Tom review. Desktop version image." class="item-box__bg_768" src="images/D10.png">
                                    <img alt="Tom review. Mmobile version image." src="images/10.png">
                                 </div>
                              </span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
            <section class="custom">
               <div class="container">
                  <div class="row">
                     <div class="col-lg-6 col-12 d-lg-block d-flex justify-content-center mb-lg-0 mb-4">
                        <div class="custom__wrapper">
                           <h1 class="custom__title">Custom combinations of sildenafil + tadalafil + APO personalized for you.</h1>
                           <p class="custom__desc"> Saxum Durum doctors work with you to ensure the perfect dosage. If your first month’s dosage doesn’t meet your needs, just let the doctor know and they’ll remedy the issue.</p>
                           <a href="signup.php" class="sa-button d-lg-flex d-none">Get Started</a>
                        </div>
                     </div>
                     <div class="col-lg-6 col-12 d-lg-block d-flex justify-content-center">
                        <div class="custom__wrapper">
                           <div class="custom__text">
                              <p> You get a crafted blend of 3 trusted ingredients.</p>
                              <span></span>
                           </div>
                           <img class="custom__img_first" alt="Saxum Durum three elements" src="images/siden-tada-apo.svg">
                           <img class="custom__img_second" alt="Saxum Durum diagram" src="images/apo-diagram-new.png">
                           <div class="custom__mob_info">
                              <p class="custom__desc"> Saxum Durum’s doctors work with you to ensure the perfect dosage. If your first month’s dosage doesn’t meet your needs, just let the doctor know and they’ll remedy the issue.</p>
                              <a href="signup.php" class="sa-button d-lg-none">Get Started</a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
            <section class="difference">
               <div class="container">
                  <div class="row">
                     <div class="col-12 d-flex justify-content-center">
                        <div class="difference__info">
                           <h1 class="difference__info_title"> <span></span> Difference</h1>
                           <p class="difference__info_subtitle"> Starts with our doctors</p>
                        </div>
                     </div>
               <!-- <div class="col-12 px-md-3 px-0">
                  <div class="difference__photo">
                     <img alt="" src="images/difference-img.jpg">
                     <ul class="difference__photo_list">
                        <div class="photo_list-item">
                           <li>Dr. Vipul Khanpara</li>
                        </div>
                        <div class="photo_list-item">
                           <li>Dr. Ken Bains</li>
                        </div>
                        <div class="photo_list-item">
                           <li>Dr. Eric Miller</li>
                        </div>
                        <div class="photo_list-item">
                           <li>Dr. Carlos Sanchez</li>
                        </div>
                     </ul>
                  </div>
               </div> -->
            </div>
            <article class="row">
               <div class="col-lg-5 col-12 mb-lg-0 mb-lg-5 mb-4">
                  <h1 class="box__title">
                     <div> We make custom <br class="d-sm-none"> compounded <br class="d-sm-none"> medicines, <span class="box__title_ital">but</span> <br class="d-md-none"> <span class="box__title_gold">we’re a people <br class="d-sm-none"> company first.</span></div>
                  </h1>
               </div>
               <div class="col-lg-7 col-12" style="display: flex;align-items: center;">
                  <p class="box__desc_1"> Our doctors are changing the mindset of big pharma by providing individualized treatments directly to their patients. They saw a need to humanize the telemedicine industry, so they built it. At Saxum Durum, your doctor engages with you directly instead of sitting behind a boardroom table. Your doctor is never more than a quick message away. They work with you to make sure you receive the best treatment possible.</p>
                  <!-- <p class="box__desc_2"> “We hope all who suffer from E.D. find the right solution for them, whether it be a commercialized product or a customized one like Saxum Durum Ready — <br class="d-md-none"> nobody should suffer from E.D. any longer” <br> --Vikas Patel, CEO.</p> -->
               </div>
            </article>
         </div>
      </section>
      <section class="faq">
         <div class="container">
            <div class="row faq-row">
               <div class="col-12">
                  <h1 class="faq__title"> FAQ</h1>
               </div>
               <div class="col-12">
                  <div class="faq__wrapper">
                     <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                           <h2 class="accordion-header" id="headingTwo"> <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo"> What is Saxum Durum Ready + APO? </button></h2>
                           <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                              <div class="accordion-body"> Saxum Durum Ready is a fast-acting, long-lasting E.D. medication combining the active ingredient in Viagra (sildenafil) and Cialis (tadalafil). It also includes APO, a dopamine promoter that primes the brain for arousal. Saxum Durum dissolves under your tongue, bypassing your liver and stomach, which creates a fast onset.</div>
                           </div>
                        </div>
                        <div class="accordion-item">
                           <h2 class="accordion-header" id="headingTwo"> <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseApo" aria-expanded="false" aria-controls="collapseApo"> WHAT IS APO? </button></h2>
                           <div id="collapseApo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                              <div class="accordion-body"> APO is a dopamine promoter. It activates the dopamine receptors in the brain to create erections by priming the brain for sexual arousal. <br> It's not an analgesic (pain reliever).<br> Other uses include treatment for Parkinson's Disease. May cause drowsines</div>
                           </div>
                        </div>
                        <div class="accordion-item">
                           <h2 class="accordion-header" id="headingThree"> <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree"> How is Saxum Durum Ready + APO different than other E.D. products? </button></h2>
                           <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                              <div class="accordion-body"> Saxum Durum Ready + APO goes beyond the little blue pill. It is a sublingual product that easily diffuses under the tongue. It is fast-acting, easy to use, requires a lower dosage and has shown to be very effective. <br> Saxum Durum Ready + APO is made in a USA-licensed compounding pharmacy using only trusted pharmaceutical-grade ingredients: a combination of sildenafil (Viagra), tadalafil (Cialis), and APO (a dopamine promoter).</div>
                           </div>
                        </div>
                        <div class="accordion-item">
                           <h2 class="accordion-header" id="headingFourth"> <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourth" aria-expanded="false" aria-controls="collapseFourth"> HOW MUCH DOES Saxum Durum Ready COST? </button></h2>
                           <div id="collapseFourth" class="accordion-collapse collapse" aria-labelledby="headingFourth" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                                 MAX STRENGTH $140 <br> Si 110mg + Ta 22mg + APO 3mg <br> <br> MOST POPULAR $120 <br> Si 80mg + Ta 22mg + APO 3mg <br> <br> MEDIUM STRENGTH $100<br> Si 65mg + Ta 22mg + APO 2mg <br> <br> LOW STRENGTH $80<br> Si 40mg + Ta 14mg + APO 2mg
                                 <div style="margin-top: 20px; max-width: 600px;">
                                    <p style="margin-bottom: 10px !important; font-size: 17px;">Members who subscribe to the 90-day plan, or have an active 30-day subscription, get FREE shipping. Plus, 90-day subscribers save $70 on every order.</p>
                                    <p> Shipping costs $10 for those who choose a one-time purchase, or have paused a 30-day subscription plan. All subscribers get a FREE consultation.</p>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="accordion-item">
                           <h2 class="accordion-header" id="headingFifth"> <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFifth" aria-expanded="false" aria-controls="collapseFifth"> Is Saxum Durum Ready + APO available in my state? </button></h2>
                           <div id="collapseFifth" class="accordion-collapse collapse" aria-labelledby="headingFifth" data-bs-parent="#accordionExample">
                              <div class="accordion-body"> Saxum Durum is currently available to ship to the following states: AL, AZ, AR, CA, CO, CT, FL, GA, HI, IL, IA, KY, LA, ME, MD, MA, MI, MN, MO, NE, NV, NJ, NM, NY, NC, OH, OK, OR, PA, RI, SD, TN, TX, VT, VA, WA, WV, WI & WY. </br> Also available to ship to Washington D.C.</div>
                           </div>
                        </div>
                        <div class="accordion-item">
                           <h2 class="accordion-header" id="headingFifth2"> <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFifth2" aria-expanded="false" aria-controls="collapseFifth"> WHERE IS MY ORDER? </button></h2>
                           <div id="collapseFifth2" class="accordion-collapse collapse" aria-labelledby="headingFifth2" data-bs-parent="#accordionExample">
                              <div class="accordion-body"> Saxum Durum ships within 48 hours after your order is processed, depending on the day you order.</br> New Members: A Saxum Durum doctor will review your health questionnaire within 24 hours to determine if Saxum Durum Ready is right for you. Once reviewed, if no other information is needed by your doctor and a prescription is approved, then your order will be processed immediately. Please make sure to provide all necessary information to avoid delays. </br> Florida Residents: Mon-Thurs. Fridays are possible if UPS offers Saturday delivery to your area. </br> Other States: Mon-Wed. Thursdays are possible if UPS offers Saturday delivery to your area. </br> *If you are expecting a Saturday delivery, but UPS is unable to fulfill it, you will get your order on Monday.</div>
                           </div>
                        </div>
                        <div class="accordion-item">
                           <h2 class="accordion-header" id="headingSix"> <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix"> HOW DO I CANCEL MY ORDER? </button></h2>
                           <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                              <div class="accordion-body">
                              To cancel your order before the doctor has begun the consultation, login to the Members Portal and click ‘Cancel Order’. If the doctor has already begun or finished the consultation, please contact Customer Care. It's a time sensitive request, so please act promptly. </br> <a href="tel:+18888717942">1 (888) 871-7942</a> / <a href="mailto:info@saxumdurum.com">info@saxumdurum.com </a>
                              <div> 8am - 8:30pm CT Mon-Fri </br> 9am - 1pm CT Sa</div>
                              <div style="margin-top: 10px;">
                                 To pause your subscription...
                                 <ul class="pauseSubscrip">
                                    <li> 1. Log into your Members Portal.</li>
                                    <li> 2. Go to 'My Subscription'.</li>
                                    <li> 3. Click 'Change Subscription'.</li>
                                    <li> 4. Click 'Pause Subscription'.</li>
                                    <li> 5. Select a reason for pausing your subscription.</li>
                                    <li>6. Click 'Submit'.</li>
                                 </ul>
                                 <style>.pauseSubscrip{margin-top:5px}.pauseSubscrip li{list-style:none}</style>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-12 text-center">
               <div class="faq_desc">
                  <p> Still have questions? <br class="d-md-none"> Check out the full <a href="faqs.php">FAQ</a> page, or <br class="d-sm-none"> contact Customer Care by phone or email at:</p>
                  <p> <a href="tel:+18888717942">1 (888) 871-7942</a> / <a href="mailto:info@saxumdurum.com">info@saxumdurum.com </a> <br> 8am - 8:30pm CT Mon-Fri <br> 9am - 1pm CT Sat</p>
               </div>
            </div>
         </div>
      </div>
   </section>
   <div id="footer-outer" data-midnight="light" data-cols="4" data-custom-color="true" data-disable-copyright="false" data-matching-section-color="true" data-copyright-line="false" data-using-bg-img="false" data-bg-img-overlay="1.0" data-full-width="false" data-using-widget-area="false" data-link-hover="default">
      <div class="row" id="copyright" data-layout="centered">
         <div class="container">
            <div class="col span_5">
               <div class="widget"></div>
               <p>
                  <div class="footer-logos">
                     <div class="hipaa-badge">
                        <img src="images/badge3-white.svg" width="200px" height="120px">
                     </div>
                     <a href="index.php">
                        <img class="stnd dark-version" alt="Saxum Durum" src="images/footer-logo.png?v=2.32" />
                     </a>
                    <!--  <div class="legitscript-badge">
                        <a href="#" title="Verify LegitScript Approval">
                           <img alt="LegitScript approved" src="images/4527727.png" />
                        </a>
                     </div> -->
                  </div>
                  <div class="footer-links">
                     <a href="signup.php">SIGN UP</a> <a href="products.php">PRODUCTS</a> <a href="faqs.php">FAQ</a> <a href="contact.php">CONTACT</a> <br> <a href="story.php">OUR STORY</a> <a href="science.php">SCIENCE</a> <a href="login.php">MEMBERS</a> <a href="privacy-policy.php">PRIVACY POLICY</a> <a href="terms-and-conditions.php">TERMS &amp; CONDITIONS</a>
                     <div class="footer-social-icons" style="display: none;">
                        <a href="#">
                           <img alt="ig-icon" src="images/ig_icon.svg" />
                        </a>
                        <a href="#">
                           <img alt="fb-icon" src="images/fb_icon.svg" />
                        </a>
                     </div>
                  </div>
               </p>
            </div>
            <div class="col span_7 col_last">
               <ul class="social"></ul>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript" src="js/slick.js"></script>
<script>jQuery(document).ready(function ($) {
   $(document).ready(function () {
    $(window).resize(function() {
     console.log('window was resized');
  });
    var vids = $("video");
    $.each(vids, function(){
     this.controls = false;
  });
        
         
         $(".tips__wrapper").slick({
           infinite: true,
           arrows: false,
           accessibility: false,
           draggable: false,
           asNavFor: ".tips__nav",
           responsive: [
           {
             breakpoint: 1200,
             settings: "unslick",
          },
          ],
       });
         $(".tips__nav").slick({
           slidesToShow: 3,
           infinite: false,
           arrows: false,
           dots: false,
           asNavFor: ".tips__wrapper",
           focusOnSelect: true,
        });
         
         var video = $("#autoplay");
         $(window).scroll(function () {
           if (!video.hasClass("playnow")) {
            if ($(this).scrollTop() > video.offset().top - 200) {
             video.get(0).play().currentTIme -= 5;
             video.addClass("playnow");
             $(".tips__video1").addClass("videoPlayStart");
                
              }
           }
        });
         const screenWidth = window.screen.width;
         
         if(screenWidth > 1200){
           $(".item-1 .tips-info").hover(function () {
            $(".hover-1").toggleClass("hover-active");
         });
           $(".item-2 .tips-info").hover(function () {
            $(".hover-2").toggleClass("hover-active");
         });
           $(".item-3 .tips-info").hover(function () {
            $(".hover-3").toggleClass("hover-active");
         });
        }else{
           $(".item-1 .tips-info").click(function () {
            $(".hover-2, .hover-3").removeClass("hover-active");
            $(".hover-1").toggleClass("hover-active");
            $(".tips .col-12").toggleClass("px-0");
            $("body, html").toggleClass("overflow-hidden");
            $('.tips-hover__popup').toggleClass("popup-active");
         });
           $(".item-2 .tips-info").click(function () {
            $(".hover-1, .hover-3").removeClass("hover-active");
            $(".hover-2").toggleClass("hover-active");
            $(".tips .col-12").toggleClass("px-0");
            $("body, html").toggleClass("overflow-hidden");
            $('.tips-hover__popup').toggleClass("popup-active");
         });
           $(".item-3 .tips-info").click(function () {
            $(".hover-2, .hover-1").removeClass("hover-active");
            $(".hover-3").toggleClass("hover-active");
            $(".tips .col-12").toggleClass("px-0");
            $("body, html").toggleClass("overflow-hidden");
            $('.tips-hover__popup').toggleClass("popup-active");
         });
        };
        $('.tips-hover__close').on('click',function(){
           $('.tips-hover').removeClass('hover-active');
           $(".tips .col-12").removeClass("px-0");
           $("body, html").removeClass("overflow-hidden");
           $('.tips-hover__popup').removeClass("popup-active");
           if($("video").pause){
            $("video").play();
         };
      });
        $('.tips__right_readmore').on('click',function(){
           $(".tips__right_modal-content").toggleClass("show-text");
        })
     });
   $(document).ready(function () {
           // Sticky MENU
           var header = document.querySelector("#header");
           var menuLi = document.querySelectorAll(".header nav ul li"); // select all li
           var menuLiSum = menuLi.length - 1; // plus all li and minus 1
           var lastchild = menuLi[0]; // last li
           // var headerHeight = header.clientHeight;
           const screenWidth = window.screen.width;
           if (header) {
              $(window).scroll(function () {
               var sticky = $(".header"),
               scroll = $(window).scrollTop();
               if (scroll >= 650) {
                if(screenWidth >= 576){
                 $("body").css("margin-top", "288px");
              }else {
                 $("body").css("margin-top", "64px");
              }
              sticky.addClass("header-fixed");
              lastchild.style.order = menuLiSum;
           } else {
             sticky.removeClass("header-fixed");
             $("body").css("margin-top", "0px");
             lastchild.style.order = "unset";
          }
       });
           }
           // Tips right Slider
           $(".tips__wrapper_slider").slick({
              infinite: true,
              dots: true,
              arrows: false,
              autoplay: true,
              autoplaySpeed: 6000,
              responsive: [
              {
                breakpoint: 992,
                settings: "unslick",
             },
             ],
          });
           // Reviews Slider
           $(".reviews__wrapper").slick({
              infinite: true,
              arrows: true,
              autoplay: true,
              autoplaySpeed: 5000,
              prevArrow:
              "<button type='button' class='slick-prev slick-arrow'></button>",
              nextArrow:
              "<button type='button' class='slick-next slick-arrow'></button>",
           });
           $('.reviews__wrapper').on('touchstart', e => {
              $('.reviews__wrapper').slick('slickPlay');
           });
           $(".main__wrapper").slick({
              infinite: true,
              arrows: false,
              dots: false,
             // centerMode: true,
             // centerPadding: "25px",
             slidesToShow: 1,
             slidesToScroll: 1,
             autoplay: true,
             autoplaySpeed: 3000,
             mobileFirst: true,
             responsive: [
             {
                breakpoint: 1250,
                settings: "unslick",
             },
             {
                breakpoint: 992,
                settings: {
                 slidesToShow: 2,
              },
           },
           {
             breakpoint: 768,
             settings: {
              slidesToShow: 1,
           },
        },
        ],
     });
           $('.main__wrapper').on('touchstart', e => {
              $('.main__wrapper').slick('slickPlay');
           });
           $(".difference__photo_list").slick({
              infinite: false,
              arrows: false,
              dots: false,
              autoplay: true,
              autoplaySpeed: 2000,
              mobileFirst: true,
              responsive: [
              {
                breakpoint: 992,
                settings: "unslick",
             },
             ],
          });
           $('.difference__photo_list').on('touchstart', e => {
              $('.difference__photo_list').slick('slickPlay');
           });
           // Product page Slider
           $(".shiping__slider").slick({
              infinite: true,
              arrows: false,
              dots: true,
              autoplay: true,
              autoplaySpeed: 2500,
              responsive: [
              {
                breakpoint: 992,
                settings: {
                 arrows: true,
                 prevArrow:
                 "<button type='button' class='slick-prev slick-arrow'></button>",
                 nextArrow:
                 "<button type='button' class='slick-next slick-arrow'></button>",
                 dots: false,
              },
           },
           ],
        });
           // Maverick page Slider
           $(".maverick__slider").slick({
              infinite: true,
              arrows: false,
              dots: true,
              autoplay: true,
              autoplaySpeed: 3500,
              responsive: [
              {
                breakpoint: 992,
                settings: "unslick",
             },
             ],
          });
           
        });
$(document).ready(function () {
           // Mobile MENU
           const hamburger = document.querySelector(".hamburger");
           const navMenu = document.querySelector(".header__wrapper_menu");
           const html = document.querySelector("html");
           const body = document.querySelector("body");
           const header = document.querySelector("header");
           const navLink = document.querySelectorAll(".header__wrapper_menu ul li a");
           hamburger.addEventListener("click", mobileMenu);
           function mobileMenu() {
              hamburger.classList.toggle("active");
              navMenu.classList.toggle("active");
              body.classList.toggle("mobMenuActive");
              html.classList.toggle("mobMenuActive");
              header.classList.toggle("active");
           }
           navLink.forEach((n) => n.addEventListener("click", closeMenu));
           function closeMenu() {
              hamburger.classList.remove("active");
              navMenu.classList.remove("active");
              body.classList.remove("mobMenuActive");
              html.classList.remove("mobMenuActive");
              header.classList.remove("active");
           }
           // END MOBILE
        });
});
$(document).ready(function () {
    // custom accordion
    $(function () {
        if ($('.accordion').length) {
            $('.accordion').on('click', '.accordion-header', function (e) {
                e.preventDefault();
                // remove siblings activities
                $(this).closest('.accordion-item').siblings().removeClass('open').find('.accordion-collapse').slideUp();
                
                // add slideToggle into this
                $(this).closest('.accordion-item').toggleClass('open').find('.accordion-collapse').slideToggle();
                
            });
        }
    });
});       
       
    </script>
    
 </body>
 </html>
