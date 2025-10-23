<?php
  session_start();
// Check if the user is logged in
if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] != true) {
    $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Please login first"]);
    header("Location: /new/login.php");
    exit();
}

// Check user role, redirect if role is 'doc'
if ($_SESSION['currentUserData']['role'] == 'doc') {
    $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only client has access."]);
    header("Location: /new/doctor.php");
    exit();
}



if ($_SESSION['currentUserData']['role'] == 'user') {

    $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only admin has access."]);

    header("Location: /new/login.php");

    exit();

}
?>
<!DOCTYPE html>
<html lang="en">
  <head data-hook="inside_head">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta charset="utf-8" />
    <title>Invigorate</title>
    <link rel="icon" type="image/png" href="images/favicon.png?v=2.43" />
    <meta content="text/html; charset=UTF-8" http-equiv="Content-Type" />
    <meta
      content="width=device-width, initial-scale=1.0, maximum-scale=1"
      name="viewport"
    />
    <meta name="keywords" />
    <meta name="description" />
    <link
      rel="stylesheet"
      media="screen"
      href="css/all-signup.css"
    />
    <meta name="csrf-param" content="authenticity_token" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;400&display=swap" rel="stylesheet">


    <link rel="stylesheet" media="screen" href="css/popup.css?v=5.23" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" media="screen" href="css/sign-up.css?v=4.1" />
    <link rel="stylesheet" href="css/universal.css?93.65">
    <link rel="stylesheet" href="https://use.typekit.net/dxj5nct.css" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Include Select2 CSS/JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style type="text/css">
    .upper-lion{
    background-size: 100%;
    padding-top: 40px;
    padding-bottom: 20px;
    width: 150px
}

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
.radio_check input[type="checkbox"] + label:before{
  top: 9px;
}
.navbar-toggle .icon-bar{
	background: #000;
}
.main-header{
	padding: 20px 0 20px !important;
}
.main-header .logo-p-mobile {
    width: 158.21px;
    margin: 0 auto;
    margin-top: 13px;
}
.select2-container--default .select2-search--inline .select2-search__field{
	border:none!important;
	height:47px!important;
}
.select2-container--default .select2-selection--multiple{
	border-radius: 10px !important;
    border: 1px solid #dfdfdf !important;
}
.main-header{
	max-width: 1300px;
	margin-left:auto;
	margin-right:auto;

}
@media (min-width: 768px) {
	.navbar-nav > li > a{
		color:#000;
		font-style: normal;
	    font-weight: 600;
	    font-size: 16px;
	    line-height: 180%;
	    letter-spacing: 0.05em;
	    text-transform: uppercase;
	    padding: 12px 20px;
	    border: none;
	    position: relative;
	}
	.nav-header-mobile {
    display: none;
    justify-content: space-between;
	}
	img.logo-p {
    margin-top: 10px;
	}


	
}



@media(max-width:767px){

    #snackbar{
        left:0;
        right:0;
        margin:0 auto;
        width:100%;
        max-width:300px;
    }
    .main-header .logo-p {
        display: none;
    }
    .navbar-collapse {
        border: none;
        box-shadow: none;
        position: fixed;
        left: 0;
        top: 0;
        height: 100%;
        width: 100%;
        background: #474747;
        z-index: 25;
    }
    .nav.navbar-nav.navbar-right .nav-link {
        color: #fff !important;
        font-size:27px!important;
        padding: 25.2px;
    }
	.main-header .nav.navbar-nav.navbar-right {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .navbar-toggle{
    	z-index: 99999999;
    }

}

</style>
<!--<script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '1408915873204064');
  fbq('track', 'PageView');

</script> -->
<noscript><img height="1" width="1" style="display:none"
  src="https://www.facebook.com/tr?id=1408915873204064&ev=PageView&noscript=1"
/></noscript>
  </head>
  <body
    class="one-col user_registrations new spree_user_registrations"
    id="signup"
    data-hook="body"
  >
    <style type="text/css">
      input[type="text"],
      input[type="number"],
      select,
      input[type="email"],
      input[type="tel"],
      input[type="password"],
      textarea,
      input[type="date"] {
        padding-left: 3px;
        color: #333;
      }
    </style>

    <div class="for-sticky-footer">
      <div>
        <header id="header" data-hook>
          <style>
            #header,
            #spree-header {
              margin: 0px !important;
              padding: 0px !important;
            }
            #spree-header {
              margin-bottom: 20px !important;
            }
          </style>
          <div class="global-header">

               <!--<div class="row">

                  <div class="col-md-12">

                     <div class="text-center h1"><img src="images/sine_up_logo.png?v=456.76" style="max-width:200px;"></div>

                    

                  </div>

               </div>-->
               <div class="container-fluid">
				    <div class="main-header">
				        <div class="navbar-header">
				            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#AmNavbar">
				                <span class="icon-bar"></span>
				                <span class="icon-bar"></span>
				                <span class="icon-bar"></span>
				            </button>
				            <div>
				                <img class="logo-p" src="images/sine_up_logo.png?v=9.8" alt="logo" style="max-width:150px;">
				                <div class="nav-header-mobile flex-align-center">
				                    <img style="max-width: 100px;margin-left:1px;" class="logo-p-mobile" src="images/sine_up_logo.png" alt="logo">
				                </div>
				            </div>
				        </div>

				        <div class="collapse navbar-collapse" id="AmNavbar">
				            <ul class="nav navbar-nav navbar-right">
				                <li>
				                    <!-- <a class="nav-link" href="/new">Home</a> -->
				                </li>

				                <li class="show-t">

				                    <a class="nav-link" rel="nofollow" href="/new/sign-up-doctor.php">Add New Provider </a>

				                </li>

				                <li class="show-t">

				                    <a class="nav-link" rel="nofollow" href="/new/admin_dashboard.php">Assign Provider </a>
				                    <!--<a class="nav-link" rel="nofollow" href="javascript:void(0)">Assign Doctor</a>-->
				                </li>
				                <li class="show-t">

				                    <a class="nav-link" rel="nofollow" href="/new/dashboard.php">User Details</a>

				                </li>
				                <li class="show-t">
				                    <a class="nav-link" rel="nofollow" data-method="delete" href="/new/logout.php">Sign Out</a>
				                </li>
				            </ul>
				        </div>
				    </div>
				</div>	

            </div>
        </header>

        <div class="container">
          <div class="row row-sm-no-padding" data-hook>
            <div id="content" class="col-sm-12" data-hook>
              <div class="row">
                <div class="col-md-10 col-md-offset-1 col-xs-12">
                  <div class="dialog-container">
                    <div class="dialog-content">
                      <div class="row">
                        <div
                          id="new-customer "
                          class="col-md-12"
                          data-hook="login"
                        >
                          <div class="primary-text text-center">Provider Registration</div>

                          <div class="signup_subtitle text-center">
                            <p>
                             Please provide your information below to create your own provider account. List all states you are licensed in.
                            </p>
                          </div>

                          <form
                            role="form"
                            class="new_spree_user"
                            id="new_spree_user"
                            action=""
                            accept-charset="UTF-8"
                            method="post"
                          >
                            <input name="utf8" type="hidden" value="&#x2713;" />
                            <input
                              type="hidden"
                              name="authenticity_token"
                              value="kCGHQwjoaP5RGSuo7DX28sD+7COTwck9+0F3V8Z+qIqxRJo9CPcwuFxxrHF0E2xJdNlF5Ec5BQDXnF5MAMeoLw=="
                            />
                            <div data-hook="signup_inside_form">
                              <fieldset id="password-credentials">
                                <div class="form-group">
                                  <div class="form-group">
                                    <label
                                      class="control-label "
                                      for="spree_user_email"
                                      >Email</label
                                    >
                                    <input
                                      class="form-control form-control "
                                      autofocus="autofocus"
                                      autocomplete="off"
                                      type="email"
                                      name="spree_user[email]"
                                      id="spree_user_email"
                                    />
                                  </div>
                                  <p
                                    class="error email"
                                    data-error-type="email"
                                  ></p>
                                </div>
                                <div class="form-group">
                                  <div class="form-group">
                                    <label
                                      class="control-label "
                                      for="spree_user_first_name"
                                      >First Name</label
                                    >
                                    <input
                                      class="form-control form-control"
                                      autocomplete="off"
                                      type="text"
                                      name="spree_user[first_name]"
                                      id="spree_user_first_name"
                                    />
                                  </div>
                                </div>
                                <div class="form-group">
                                  <div class="form-group">
                                    <label
                                      class="control-label "
                                      for="spree_user_last_name"
                                      >Last Name</label
                                    >
                                    <input
                                      class="form-control form-control"
                                      autocomplete="off"
                                      type="text"
                                      name="spree_user[last_name]"
                                      id="spree_user_last_name"
                                    />
                                  </div>

                                  <div class="form-group">
                                    <label
                                      class="control-label "
                                      for="credentials"
                                      >Credentials</label
                                    >
                                    <select id="credentials" name="cred" class="form-control form-control-select">
                                      <option value="" disabled selected>Select Credential</option>
                                      <option value="MD">Medical Doctor</option>
                                      <option value="NP">Nurse Practitioner</option>
                                      <option value="PA">Physician's Assistant</option>
                                     
                                  </select>

                                    <!--<span class="errorcommen" id="stt"> </span>-->
                                  </div>




                                  <div class="form-group">
                                    <label
                                      class="control-label "
                                      for="spree_user_last_name"
                                      >Date of birth</label
                                    >
                                    <input
                                      class="form-control form-control"
                                      autocomplete="off"
                                      type="date"
                                      name="spree_user[dob]"
                                      id="spree_user_dob"
                                      style="height:55.36px!important;"
                                    />
                                  </div>
                                </div>
                               <div class="form-group">

                                                <div class="form-group">

                                                   <label

                                                      class="control-label "

                                                      for="spree_user_password">Password</label>

                                                   <div class="enter-pass pos-relative">

                                                      <img

                                                         class="eye-img"

                                                         src="images/eye-hidden.png"

                                                         alt="certificate"

                                                         style="width:43px; cursor: pointer;"

                                                         onclick="togglePassword()"

                                                         id="togglePasswordIcon" />

                                                      <input

                                                         class="form-control form-control"

                                                         type="password"

                                                         autocomplete="new-password"

                                                         name="spree_user[password]"

                                                         id="spree_user_password" />

                                                   </div>

                                                   <p style="font-size:11px;">Must be 8 characters and contain an upper case, lower case, numeric and special character</p>

                                                </div>

                                             </div>

                                <div class="form-group">

                                                <div class="form-group">

                                                   <label

                                                      class="control-label"

                                                      for="spree_user_password_confirmation">Password Confirmation</label>

                                                   <div class="re-enter-pass pos-relative">

                                                      <img

                                                         class="eye-img"

                                                         src="images/eye-hidden.png"

                                                         alt="certificate"

                                                         style="width:43px; cursor: pointer;"

                                                         onclick="togglePasswordre()"

                                                         id="togglePasswordIconre" />

                                                      <input

                                                         class="form-control form-control"

                                                         type="password"

                                                         autocomplete="new-password"

                                                         name="spree_user[password_confirmation]"

                                                         id="spree_user_password_confirmation" />

                                                   </div>



                                                </div>

                                             </div>
                        <div class="form-group">
                                    <label
                                      class="control-label "
                                      for="spree_user_last_name"
                                      >State</label
                                    >
                                    <select id="state" name="state[]" class="form-control form-control-select" multiple size="10">
    <option value="" disabled>Select State(s)</option>
    <option value="AL">Alabama</option>
    <option value="AK">Alaska</option>
    <option value="AS">American Samoa</option>
    <option value="AZ">Arizona</option>
    <option value="AR">Arkansas</option>
    <option value="CA">California</option>
    <option value="CO">Colorado</option>
    <option value="CT">Connecticut</option>
    <option value="DE">Delaware</option>
    <option value="DC">District of Columbia</option>
    <option value="FM">Federated States of Micronesia</option>
    <option value="FL">Florida</option>
    <option value="GA">Georgia</option>
    <option value="GU">Guam</option>
    <option value="HI">Hawaii</option>
    <option value="ID">Idaho</option>
    <option value="IL">Illinois</option>
    <option value="IN">Indiana</option>
    <option value="IA">Iowa</option>
    <option value="KS">Kansas</option>
    <option value="KY">Kentucky</option>
    <option value="LA">Louisiana</option>
    <option value="ME">Maine</option>
    <option value="MD">Maryland</option>
    <option value="MA">Massachusetts</option>
    <option value="MI">Michigan</option>
    <option value="MN">Minnesota</option>
    <option value="MS">Mississippi</option>
    <option value="MO">Missouri</option>
    <option value="MT">Montana</option>
    <option value="NE">Nebraska</option>
    <option value="NV">Nevada</option>
    <option value="NH">New Hampshire</option>
    <option value="NJ">New Jersey</option>
    <option value="NM">New Mexico</option>
    <option value="NY">New York</option>
    <option value="NC">North Carolina</option>
    <option value="ND">North Dakota</option>
    <option value="MP">Northern Mariana Islands</option>
    <option value="OH">Ohio</option>
    <option value="OK">Oklahoma</option>
    <option value="OR">Oregon</option>
    <option value="PA">Pennsylvania</option>
    <option value="PR">Puerto Rico</option>
    <option value="MH">Republic of Marshall Islands</option>
    <option value="RI">Rhode Island</option>
    <option value="SC">South Carolina</option>
    <option value="SD">South Dakota</option>
    <option value="TN">Tennessee</option>
    <option value="TX">Texas</option>
    <option value="UT">Utah</option>
    <option value="VT">Vermont</option>
    <option value="VI">Virgin Islands of the U.S.</option>
    <option value="VA">Virginia</option>
    <option value="WA">Washington</option>
    <option value="WV">West Virginia</option>
    <option value="WI">Wisconsin</option>
    <option value="WY">Wyoming</option>
</select>

                                    <!--<span class="errorcommen" id="stt"> </span>-->
                                  </div>
                                <div class="form-group">
                                  <div class="checkbox">
                                    <div class="radio_check">
                                      <input
                                        name="spree_user[consent_accepted]"
                                        type="hidden"
                                        value="0"
                                      />
                                      <input
                                        class=""

                                        onchange="this.setCustomValidity(validity.valueMissing ? 'Please agree to the Terms and Conditions, Privacy Policy and consent to Telehealth by checking this box.' : '');"
                                        type="checkbox"
                                        value="1"
                                        name="spree_user[consent_accepted]"
                                        id="spree_user_consent_accepted"
                                      />
                                      <label for="spree_user_consent_accepted">
                                        I agree to
                                        <a href="http://saxumdurum.com/terms-and-conditions.php">Terms and Conditions</a>
                                        and
                                        <a href="http://saxumdurum.com/privacy-policy.php">Privacy Policy</a>, consent
                                        to Telehealth, and
                                        understand the
                                        Risk and Benefits
                                        for treatment.
                                      </label>
                                      <p class="agreement-error">
                                        Please agree to the Terms and Conditions
                                        and Privacy Policy, consent to
                                        Telehealth and understanding of Risks
                                        and benefits to continue with sign up.
                                      </p>
                                    </div>
                                  </div>
                                </div>
                              </fieldset>
                              <div
                                data-hook="signup_below_password_fields"
                              ></div>

                              <div class="">
                                <input
                                  type="submit"
                                  name="commit"
                                  value="LET&#39;S GO!"
                                  class="btn btn-block btn-warning"
                                  id="lets_go_btn"
                                  data-disable-with="LET&#39;S GO!"
                                />
                              </div>
                            </div>
                          </form>
                          <!-- <div class="text-center row">
                            <div class="panel-heading text-center">
                              or
                              <a href="#" id="login">LOGIN AS EXISTING CUSTOMER</a>
                            </div>
                            <div data-hook="login_extras"></div>
                          </div> -->
                          <div class="signup_notice">
                            <img
                              class="signup_notice__img"
                              src="images/secure90x72.gif"
                              alt="certificate"
                              style="width:43px;"
                            />
                            <p class="signup_notice__text">
                              All Saxum Durum medical evaluations and
                              prescriptions are provided by US-Licensed
                              physicians and pharmacists
                            </p>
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
      <div></div>
     

      <section class="n-footer">

        <div class="footer-row footer-container">

           <div class="w31 w50-xs">

              <div>

                 <img src="images/logo-new-white.png" alt="" class="footer-n-img" />

              </div>

           </div>

           <div class="w31 md-width-20 w50-xs">

              <div>

                 <h2 class="footer-h2">Legal</h2>

                 <ul class="footer-menu-list">

                    <li>

                       <a href="javascript:void(0);">HIPPA Notice</a>

                    </li>

                    <li>

                       <a href="https://saxumdurum.com/privacy-policy.php">Privacy Policy</a>

                    </li>

                    <li>

                       <a href="javascript:void(0);">Returns & Refund Policy</a>

                    </li>

                    <li>

                       <a href="https://saxumdurum.com/terms-and-conditions.php">Terms Of Use</a>

                    </li>

                    <li>

                       <a href="javascript:void(0);">TeleHealth Consent</a>

                    </li>

                 </ul>

              </div>

           </div>

           <div class="w31 w100-xs">

              <div class="legit-img">

                 <script src="https://static.legitscript.com/seals/23159564.js"></script>

              </div>

           </div>

        </div>

        <div class="footer-container p-t-b">

           <p class="color-white all-right">© 2025 Invigorate Health. All rights reserved.</p>

        </div>

     </section>


      
    </div>
    <!-- The Modal -->
   <div id="myModal" class="modal_n">

     <!-- Modal content -->
     <div class="modal-content_n">
       <span class="close_n">&times;</span>
          <div class="field-row">
           <label>
             Email
             <input type="text" id="emailAddress" value="" autocomplete="off" />
           </label>
           <label>
             Password
            <input type="password"  id="password" value="" autocomplete="off" />
          </label>
          </div>
       <div class="su_btn">
            <input type="button" value="Login" id="loginBtn" />
      </div>
     </div>

   </div>
<!-- ends -->

    <!-- The actual snackbar -->
    <div id="snackbar"><span class="innerIcon"></span> <span class="innerText">Show Snackbar</span></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js"></script>
    <script type="text/javascript">

    	$('.navbar-toggle').click(function(){
      		$('.navbar-collapse').toggleClass('collapse');
    		})
    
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




         function togglePasswordre() {
            const passwordInputre = document.getElementById("spree_user_password_confirmation");
            const eyeIconre = document.getElementById("togglePasswordIconre");
            if (passwordInputre.type === "password") {
               passwordInputre.type = "text";
               eyeIconre.src = "images/eye-icon.png"; // Update with your visible-eye icon path
            } else {
               passwordInputre.type = "password";
               eyeIconre.src = "images/eye-hidden.png"; // Back to hidden-eye icon
            }
         }
    
              function validateStates() {
        let selectedStates = $("#state").val(); // gets selected values (as an array)
        
        if (!selectedStates || selectedStates.length === 0) {
          $("#stt").text("Please select at least one state.").show();
          $("#state").addClass("is-invalid");
          return false;
        } else {
          $("#stt").text("").hide();
          $("#state").removeClass("is-invalid");
          return true;
        }
      }

    
    
        $(document).ready(function(){
            localStorage.clear();

            $('#state').select2({
            placeholder: "Select State(s)",
            allowClear: true,
            width: '100%'
          });

          $('#credentials').select2({
            placeholder: "Select Credential",
            allowClear: true,
            width: '100%'
          });

          // Hook validation
          $('#state').on('change', validateStates);

            setTimeout(function(){document.querySelector("#spree_user_dob").value='';},800);
            $("#spree_user_dob").change(function(){
              if(moment().diff(moment($(this).val()),'years') < 18)
              {
                $(this).val('');
                document.querySelector("#spree_user_dob").value="";
                myFunction("Must be atleast 18 years old");
              }
            });

            let max_date = moment().subtract(18, 'years');
            let today    = moment();
            $("#spree_user_dob").attr("max",(max_date.format('YYYY-MM-DD')));

            $("#new_spree_user").submit(function(e){
                e.preventDefault();
                let emailReg = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                let nameReg = /^[A-Za-z]{2,}$/;
                let lnameReg = /^[A-Za-z]{2,}$/;
                let passReg = /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/g;
                let confirmReg = /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/g;

                // Fields
                let fName = $("#spree_user_first_name").val();
                let lName = $("#spree_user_last_name").val();
                let email = $("#spree_user_email").val();
                let password = $("#spree_user_password").val();
                let confirmPassword = $("#spree_user_password_confirmation").val();
                let terms   = $("#spree_user_consent_accepted");
                let selectedCred = $("#credentials").val();
                let dateOfBirth    = $("#spree_user_dob");
                let selectedStates = $("#state").val(); // this gives an array: ['TX', 'NY', 'FL']
                let statesCSV = selectedStates ? selectedStates.join(',') : '';

                if(emailReg.test(email) == false){
                  myFunction("Must provide a valid email address");
                  return false;
                }
                if(nameReg.test(fName) == false){
                  myFunction("First name must contain only letters");
                  return false;
                }
                if(lnameReg.test(lName) == false){
                  myFunction("Last name must contain only letters");
                  return false;
                }

                if (!selectedCred) {
                  alert("Please select a credential.");
                  return false;
              }
                  if(dateOfBirth.val() === ''){
                  myFunction("Must select your date of birth");
                  return false;
                }
                if(today.diff(moment(dateOfBirth.val()) , 'years') < 18){
                  myFunction("Must be atleast 18 years old");
                  return false;
                }
                if(passReg.test(password) == false){
                  myFunction("Must provide password contains letters, special characters and digits");
                  return false;
                }
                if(confirmReg.test(confirmPassword) == false || password != confirmPassword){
                  myFunction("Confirm password must be same as password");
                  return false;
                }
                
                 if (!validateStates()) {
                      myFunction("Must select atleast one state");
                   return false; // stop form if invalid
                  }
                
                
                if(terms.prop('checked') == false){
                  myFunction("Must accept the T&C & privacy policy");
                  return false;
                }


                $("#lets_go_btn").attr("disabled","disabled");
                $("#lets_go_btn").text("Please wait...");
                $.ajax({
                  url : "api/doctor_insert.php",
                  method : "POST",
                  data : {
                    action : 99,
                    email ,
                    fName,
                    lName,
                    password,
                    dob : dateOfBirth.val(),
                    states: statesCSV,
                    cred: selectedCred
                  },
                  success : function(res){
                    res = JSON.parse(res);

                    if(res.status == 'failed'){
                      myFunction(res.message);

                    }else {
                      //fbq('track', 'Lead');
                      window.location.href="/new/profile-new.php";
                    }
                    $("#lets_go_btn").removeAttr("disabled");
                    $("#lets_go_btn").text("LET'S GO!");
                  }
                })
            });
        });


        $("#login").click(function(){
            $("#emailAddress").val('');
            $("#password").val('');

            $("#myModal").fadeIn();
        });

        $(".close_n").click(function(){
          console.log("Closing the modal");
          $("#myModal").fadeOut();
        })

        $("#loginBtn").click(function(){
          let emailReg = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
          if(emailReg.test($("#emailAddress").val()) == false){
            myFunction("Please enter valid email and password");
          }
          else {
            $.ajax({
              url : "ajax.php",
              method : "POST",
              data : {
                action : 91,
                email : $("#emailAddress").val(),
                pass  : $("#password").val()
              },
              success : function(res){
                res = JSON.parse(res);
                console.log(res);
                if(res.status == 'success'){

                   window.location.href="/profile.php";
                }
                else {
                  myFunction("Invalid Credentials");
                }
              }
            });
          }
        });

         let success = '<i class="fa fa-check-circle successColor"></i>';
         let error   = '<i class="fa fa-times-circle errorColor"></i>';
         let snackbar = $('#snackbar');
         let snackbarText = $("#snackbar").find(".innerText");
         let snackbarIcon = $("#snackbar").find(".innerIcon");

        function myFunction(msg) {
          // Get the snackbar DIV
          var x = document.getElementById("snackbar");
          snackbarText.text(msg);
          // Add the "show" class to DIV
          x.className = "show";

          // After 3 seconds, remove the show class from DIV
          setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
        }
    </script>
    <?php include("sessionFlash.php");?>
  </body>
</html>
