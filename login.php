<?php session_start();
 if (isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] == true) {
        // If the user is not an admin, redirect to the profile page
        $_SESSION['flashSession'] = json_encode(["type" => "success", "message" => "You are already logged in"]);
        header("Location: /profile-new.php");
        exit();

}

require_once 'config/config.php';

$currentPage = 'login'; // or 'about', set dynamically

// Load meta tags
$title       = $siteSettings['pages'][$currentPage]['title'] ?? $siteSettings['defaultMeta']['title'];
$description = $siteSettings['pages'][$currentPage]['description'] ?? $siteSettings['defaultMeta']['description'];
$keywords    = $siteSettings['pages'][$currentPage]['keywords'] ?? $siteSettings['defaultMeta']['keywords'];
$siteName    = $siteSettings['siteName'];
$logo        = $siteSettings['logo'];
$favicon     = $siteSettings['favicon'];

?>
              <!DOCTYPE html>
               <head data-hook="inside_head">
                  <meta charset="utf-8">
                  <title><?= htmlspecialchars($title) ?></title>
                  <link rel="icon" type="image/png" href="<?= $favicon ?>" />
                  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1" name="viewport">
                  <link rel="stylesheet" type="text/css" href="css/all-763e2950b6538ba8e9ddd08c5b39517461914946967901c80b78ed18b1771f33.css?v=1.23">
                  <link rel="stylesheet" media="screen" href="css/default.manifest-da80439264e6caad7bd5b45e19e8562a183832cacaded6d15f0052163ce56157.css?v=490.232" />
                  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

                  <link rel="stylesheet" href="css/universal.css?987">


                  <style type="text/css">
                     /* The snackbar - position it at the bottom and in the middle of the screen */
                        #snackbar {
                          visibility: hidden; /* Hidden by default. Visible on click */
                          min-width: 250px; /* Set a default minimum width */
                          margin-left: -125px; /* Divide value of min-width by 2 */
                          background-color: #333; /* Black background color */
                          color: #fff; /* White text color */
                          text-align: center; /* Centered text */
                          border-radius: 2px; /* Rounded borders */
                          padding: 16px; /* Padding */
                          position: fixed; /* Sit on top of the screen */
                          z-index: 1; /* Add a z-index if needed */
                          left: 50%; /* Center the snackbar */
                          bottom: 30px; /* 30px from the bottom */
                        }

                        /* Show the snackbar when clicking on a button (class added with JavaScript) */
                        #snackbar.show {
                          visibility: visible; /* Show the snackbar */
                          /* Add animation: Take 0.5 seconds to fade in and out the snackbar.
                          However, delay the fade out process for 2.5 seconds */
                          -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
                          animation: fadein 0.5s, fadeout 0.5s 2.5s;
                        }

                        /* Animations to fade the snackbar in and out */
                        @-webkit-keyframes fadein {
                          from {bottom: 0; opacity: 0;}
                          to {bottom: 30px; opacity: 1;}
                        }

                        @keyframes fadein {
                          from {bottom: 0; opacity: 0;}
                          to {bottom: 30px; opacity: 1;}
                        }

                        @-webkit-keyframes fadeout {
                          from {bottom: 30px; opacity: 1;}
                          to {bottom: 0; opacity: 0;}
                        }

                        @keyframes fadeout {
                          from {bottom: 30px; opacity: 1;}
                          to {bottom: 0; opacity: 0;}
                        }

                        .successColor,.errorColor {
                           font-weight: bolder;
                        }

                        .successColor{
                           color : limegreen;
                        }
                        .errorColor {
                           color : tomato;
                        }
                        #login input[type='checkbox']:checked + label, #signup input[type='checkbox']:checked + label{
                           font-weight:500!important;
                        }
                  </style>
                  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
               </head>
               <body class='one-col  user_sessions new spree_user_sessions ' id="login" data-hook="body">

                  <div class="for-sticky-footer">
                     <div>
                        <header id="header" data-hook>
                           <style>
                              #header, #spree-header {
                              margin: 0px!important;
                              padding: 0px!important;
                              }
                              #spree-header {
                              margin-bottom: 20px!important;
                              }
                           </style>
                           <div class="global-header">
                              <div class="row">
                                 <div class="col-md-12">
                                    <div class="text-center h1">
                                        <img src="<?= $logo ?>" style="max-width:150px;">
                                    </div>
                                </div>
                              </div>
                           </div>
                        </header>

                        <div class="container">
                           <div class="row row-sm-no-padding" data-hook>
                              <div id="content" class='col-sm-12 ' data-hook>
                                 <!--Prep content for dialog-->
                                 <!--Render dialog-->
                                 <div class='row'>
                                    <div class='col-md-10 col-md-offset-1 col-xs-12'>
                                       <div class='dialog-container'>
                                          <div class='dialog-content'>
                                             <div class="panel-heading text-center">
                                                <h3 class="panel-title">Login</h3>
                                             </div>
                                             <div id="login" class="panel-body" data-hook="login">
                                                <div class="text-center mb-2" style="display: none">
                                                   <div class="alert alert-notice">Signed out successfully.</div>
                                                </div>
                                                <form class="new_spree_user" id="new_spree_user" action="/login" accept-charset="UTF-8" method="post" autocomplete="off">
                                                   <input name="utf8" type="hidden" value="&#x2713;" /><input type="hidden" name="authenticity_token" value="qGS69kINLNjqy+B+iBbA+hvw8nRiL3SFyaVmw9Cj+h3Deh9dxkasT+b/JuhF6YygbRhOiU6c1YXWNqr0DErVZQ==" />
                                                   <fieldset id="password-credentials">
                                                      <div class="form-group">
                                                         <input class="form-control" tabindex="1" placeholder="Email Address" type="email" name="spree_user[email]" id="spree_user_email" autocomplete="off" />
                                                      </div>
                                                      <div class="form-group" style="position: relative;">
                                                      <!-- <img class="eye-img" src="images/eye-hidden.png" alt="certificate" style="width:43px; cursor: pointer;" onclick="togglePassword()" id="togglePasswordIcon" /> -->
                                                         <input class="form-control" tabindex="2" placeholder="Password" type="password" name="spree_user[password]" id="spree_user_password" autocomplete="off" />
                                                         <img src="images/eye-hidden.png" alt="Show Password" class="eye-img" id="togglePasswordIcon" onclick="togglePassword()" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); width: 24px; cursor: pointer;" />
                                                      </div>
                                                      <div class="checkbox">
                                                         <div class="radio_check">
                                                            <input name="spree_user[remember_me]" type="hidden" value="0" /><input type="checkbox" value="1" name="spree_user[remember_me]" id="spree_user_remember_me" />
                                                            <label for="spree_user_remember_me">Remember me</label>
                                                         </div>
                                                      </div>
                                                      <input value="1" type="hidden" name="spree_user[store_id]" id="spree_user_store_id" />
                                                      <div class="text-left radio_check"><p> Your information is secure and private. </p></div>
                                                      <div class="form-group">
                                                         <input type="submit" name="commit" value="Let&#39;s Go!" id="login-btn" class="btn btn-block btn-success" tabindex="3" data-disable-with="Let&#39;s Go!" />
                                                      </div>
                                                   </fieldset>
                                                </form>

                                                <div class="text-center">
                                                   <a href="/sign-up.php">Create a new account</a>
                                                   or
                                                   <div style="margin-top:14px"><a href="/recover.php">Forgot Password?</a></div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div>
                     </div>
                    

                      <div style="margin-top: 40px;"></div> <!-- Adds vertical space -->
          <?php
include('footer.php');
?>
                  </div>

                 <!-- Use a button to open the snackbar -->

                  <!-- The actual snackbar -->
                  <div id="snackbar"><span class="innerIcon"></span> <span class="innerText">Show Snackbar</span></div>
                  <script type="text/javascript">
                     let success = '<i class="fa fa-check-circle successColor"></i>';
                     let error   = '<i class="fa fa-times-circle errorColor"></i>';
                     let snackbar = $('#snackbar');
                     let snackbarText = $("#snackbar").find(".innerText");
                     let snackbarIcon = $("#snackbar").find(".innerIcon");

                      function myFunction() {
                       // Get the snackbar DIV
                       var x = document.getElementById("snackbar");

                       // Add the "show" class to DIV
                       x.className = "show";

                       // After 3 seconds, remove the show class from DIV
                       setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
                     }


                     function togglePassword() {
                     const passwordInput = document.getElementById("spree_user_password");
                     const eyeIcon = document.getElementById("togglePasswordIcon");
                     if (passwordInput.type === "password") {
                        passwordInput.type = "text";
                        eyeIcon.src = "images/eye-icon.png"; // Update with your visible-eye icon path
                     } else {
                        passwordInput.type = "password";
                        eyeIcon.src = "images/eye-hidden.png"; // Back to hidden-eye icon
                     }
                  }


                     $(document).ready(function(){



                        let email = $("#spree_user_email");
                        let pass  = $("#spree_user_password");
                        setTimeout(function(){
                          document.querySelector("#spree_user_email").value = '';
                          document.querySelector("#spree_user_password").value = '';
                        },500);

                        const re =
  /^(([^<>()[\]\.,;:\s@\"]+(\.[^<>()[\]\.,;:\s@\"]+)*)|(\".+\"))@(([^<>()[\]\.,;:\s@\"]+\.)+[^<>()[\]\.,;:\s@\"]{2,})$/i;

                  $("#login-btn").click(function(e){
                           e.preventDefault();
                           let errorCount = 0;

                           if(pass.val() == ""){
                              errorCount += 1;
                              snackbarText.text("Please fill out password");
                              snackbarIcon.html(error);
                           }

                           if(email.val() == "" || re.test(email.val()) == false){
                              snackbarText.text("Please fill out a valid email address");
                              snackbarIcon.html(error);
                              errorCount += 1;
                           }

                           if(errorCount > 0)
                                 myFunction();
                           else
                           {
                              let btn = $(this);
                              btn.attr("disabled","disabled");
                              $.ajax({
                                 url : "ajax.php",
                                 method : "POST",
                                 data : {
                                    email : email.val(),
                                    pass  : pass.val(),
                                    action : 1
                                 },
                                 success : function(res){
                                    res = JSON.parse(res);
                                    if(res.status == 'success'){
                                          var msgs = ['Validating...' , 'Generating token...' , 'Loggin you in...'];
                                          var counter = 0;
                                          snackbarIcon.html(success);

                                          setInterval(function(){
                                                if(counter <= 2)
                                                  snackbarText.text(msgs[counter]);
                                                  myFunction();
                                                counter++;
                                             },1000);
                                          setTimeout(function(){
                                             window.location.href = "/profile-new.php";
                                          },3200);
                                    }
                                    else {
                                       snackbarText.text(res.message);
                                       snackbarIcon.html(error);
                                       myFunction();
                                       btn.removeAttr('disabled');
                                    }
                                 }
                              })
                           }

                        });
                     });
                  </script>
                  <?php include("sessionFlash.php");?>


               </body>
            </html>
