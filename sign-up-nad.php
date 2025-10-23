<?php
session_start();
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
      name="viewport" />
   <meta name="keywords" />
   <meta name="description" />
   <link
      rel="stylesheet"
      media="screen"
      href="css/all-signup.css?4599.87" />
   <meta name="csrf-param" content="authenticity_token" />
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;400&display=swap" rel="stylesheet">
   <link rel="stylesheet" media="screen" href="css/popup.css?v=5.23" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   <link rel="stylesheet" media="screen" href="css/sign-up.css?v=9001.1" />
   <link rel="stylesheet" href="css/universal.css?93.65">
   <link rel="stylesheet" href="https://use.typekit.net/dxj5nct.css" />
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
   <style type="text/css">
      .upper-lion {
         background-size: 100%;
         padding-top: 40px;
         padding-bottom: 20px;
         width: 150px
      }
      /* The snackbar - position it at the bottom and in the middle of the screen */
      #snackbar {
         visibility: hidden;
         /* Hidden by default. Visible on click */
         min-width: 250px;
         /* Set a default minimum width */
         margin-left: -125px;
         /* Divide value of min-width by 2 */
         background-color: #333;
         /* Black background color */
         color: #fff;
         /* White text color */
         text-align: center;
         /* Centered text */
         border-radius: 2px;
         /* Rounded borders */
         padding: 16px;
         /* Padding */
         position: fixed;
         /* Sit on top of the screen */
         z-index: 1;
         /* Add a z-index if needed */
         left: 50%;
         /* Center the snackbar */
         bottom: 30px;
         /* 30px from the bottom */
      }
      /* Show the snackbar when clicking on a button (class added with JavaScript) */
      #snackbar.show {
         visibility: visible;
         /* Show the snackbar */
         /* Add animation: Take 0.5 seconds to fade in and out the snackbar.
         However, delay the fade out process for 2.5 seconds */
         -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
         animation: fadein 0.5s, fadeout 0.5s 2.5s;
      }
      /* Animations to fade the snackbar in and out */
      @-webkit-keyframes fadein {
         from {
            bottom: 0;
            opacity: 0;
         }
         to {
            bottom: 30px;
            opacity: 1;
         }
      }
      @keyframes fadein {
         from {
            bottom: 0;
            opacity: 0;
         }
         to {
            bottom: 30px;
            opacity: 1;
         }
      }
      @-webkit-keyframes fadeout {
         from {
            bottom: 30px;
            opacity: 1;
         }
         to {
            bottom: 0;
            opacity: 0;
         }
      }
      @keyframes fadeout {
         from {
            bottom: 30px;
            opacity: 1;
         }
         to {
            bottom: 0;
            opacity: 0;
         }
      }
      .radio_check input[type="checkbox"]+label:before {
         top: 9px;
      }
      @media(max-width:767px) {
         #snackbar {
            left: 0;
            right: 0;
            margin: 0 auto;
            width: 100%;
            max-width: 300px;
         }
      }
   </style>
   <script>
      ! function(f, b, e, v, n, t, s)
      {
         if (f.fbq) return;
         n = f.fbq = function() {
            n.callMethod ?
               n.callMethod.apply(n, arguments) : n.queue.push(arguments)
         };
         if (!f._fbq) f._fbq = n;
         n.push = n;
         n.loaded = !0;
         n.version = '2.0';
         n.queue = [];
         t = b.createElement(e);
         t.async = !0;
         t.src = v;
         s = b.getElementsByTagName(e)[0];
         s.parentNode.insertBefore(t, s)
      }(window, document, 'script',
         'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '1408915873204064');
      fbq('track', 'PageView');
   </script>
   <noscript><img height="1" width="1" style="display:none"
         src="https://www.facebook.com/tr?id=1408915873204064&ev=PageView&noscript=1" /></noscript>
</head>
<body
   class="one-col user_registrations new spree_user_registrations"
   id="signup"
   data-hook="body">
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
               <div class="row">
                  <div class="col-md-12">
                     <div class="text-center h1"><img src="images/sine_up_logo.png?v=456.76" style="max-width:200px;"></div>
                     <!--  <div class="upper-lion" style="max-width: 100px"></div> -->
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
                                    data-hook="login">
                                    <div class="primary-text text-center">Sign Up</div>
                                    <div class="signup_subtitle text-center">
                                       <p>
                                          Invigorate is a new way to manage your health, but we
                                          still need some old fashioned information to get
                                          started.
                                       </p>
                                    </div>
                                    <form
                                       role="form"
                                       class="new_spree_user"
                                       id="new_spree_user"
                                       action=""
                                       accept-charset="UTF-8"
                                       method="post">
                                       <input name="utf8" type="hidden" value="&#x2713;" />
                                       <input
                                          type="hidden"
                                          name="authenticity_token"
                                          value="kCGHQwjoaP5RGSuo7DX28sD+7COTwck9+0F3V8Z+qIqxRJo9CPcwuFxxrHF0E2xJdNlF5Ec5BQDXnF5MAMeoLw==" />
                                       <div data-hook="signup_inside_form">
                                          <fieldset id="password-credentials">
                                             <div class="form-group">
                                                <div class="form-group">
                                                   <label
                                                      class="control-label "
                                                      for="spree_user_email">Email</label>
                                                   <input
                                                      class="form-control form-control "
                                                      autofocus="autofocus"
                                                      autocomplete="off"
                                                      type="email"
                                                      name="spree_user[email]"
                                                      id="spree_user_email" readonly />
                                                </div>
                                                <p
                                                   class="error email"
                                                   data-error-type="email"></p>
                                             </div>
                                             <div class="form-group">
                                                <div class="form-group">
                                                   <label
                                                      class="control-label "
                                                      for="spree_user_first_name">First Name</label>
                                                   <input
                                                      class="form-control form-control"
                                                      autocomplete="off"
                                                      type="text"
                                                      name="spree_user[first_name]"
                                                      id="spree_user_first_name" readonly />
                                                </div>
                                             </div>
                                             <div class="form-group">
                                                <div class="form-group">
                                                   <label
                                                      class="control-label "
                                                      for="spree_user_last_name">Last Name</label>
                                                   <input
                                                      class="form-control form-control"
                                                      autocomplete="off"
                                                      type="text"
                                                      name="spree_user[last_name]"
                                                      id="spree_user_last_name" readonly />
                                                </div>
                                                <div class="form-group">
                                                   <label
                                                      class="control-label "
                                                      for="spree_user_phone">Phone</label>
                                                   <input
                                                      class="form-control form-control "
                                                      autocomplete="off"
                                                      type="tel"
                                                      data-min-length="10"
                                                      data-max-length="15"
                                                      name="spree_user[phone]"
                                                      id="spree_user_phone" />
                                                </div>
                                                <p
                                                   class="error phone"
                                                   data-error-type="phone"></p>
                                                <div class="form-group">
                                                   <label
                                                      class="control-label "
                                                      for="spree_user_last_name">Date of birth</label>
                                                   <input
                                                      class="form-control form-control"
                                                      type="date"
                                                      name="spree_user[dob]"
                                                      id="spree_user_dob"
                                                      style="height:55.36px!important;"
                                                      value="<?php echo isset($_GET['dob']) ? $_GET['dob'] : ''; ?>" />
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
                                                <div class="checkbox">
                                                   <div class="radio_check">
                                                      <input
                                                         name="spree_user[consent_accepted]"
                                                         type="hidden"
                                                         value="0" />
                                                      <input
                                                         class=""
                                                         onchange="this.setCustomValidity(validity.valueMissing ? 'Please agree to the Terms and Conditions, Privacy Policy and consent to Telehealth by checking this box.' : '');"
                                                         type="checkbox"
                                                         value="1"
                                                         name="spree_user[consent_accepted]"
                                                         id="spree_user_consent_accepted" />
                                                      <label for="spree_user_consent_accepted">
                                                         I agree to
                                                         <a href="http://yourdomain.com/terms-and-conditions.php">Terms and Conditions</a>
                                                         and
                                                         <a href="http://yourdomain.com/privacy-policy.php">Privacy Policy</a>, consent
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
                                             data-hook="signup_below_password_fields"></div>
                                          <div class="">
                                             <input
                                                type="submit"
                                                name="commit"
                                                value="LET&#39;S GO!"
                                                class="btn btn-block btn-warning"
                                                id="lets_go_btn"
                                                data-disable-with="LET&#39;S GO!" />
                                          </div>
                                       </div>
                                    </form>
                                    <div class="text-center row">
                                       <div class="panel-heading text-center">
                                          or
                                          <a href="#" id="login">LOGIN AS EXISTING CUSTOMER</a>
                                       </div>
                                       <div data-hook="login_extras"></div>
                                    </div>
                                    <div class="signup_notice">
                                       <img
                                          class="signup_notice__img"
                                          src="images/secure90x72.gif"
                                          alt="certificate"
                                          style="width:43px;" />
                                       <p class="signup_notice__text">
                                          All Invigorate medical evaluations and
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
                           <a href="https://yourdomain.com/privacy-policy.php">Privacy Policy</a>
                        </li>
                        <li>
                           <a href="javascript:void(0);">Returns & Refund Policy</a>
                        </li>
                        <li>
                           <a href="https://yourdomain.com/terms-and-conditions.php">Terms Of Use</a>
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
                  <input type="password" id="password" value="" autocomplete="off" />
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
         // Function to convert MM/DD/YYYY to YYYY-MM-DD
         function formatDateToISO(dateString) {
            let parts = dateString.split("/");
            if (parts.length === 3) {
               let month = parts[0].padStart(2, "0");
               let day = parts[1].padStart(2, "0");
               let year = parts[2];
               return `${year}-${month}-${day}`; // Convert to YYYY-MM-DD format
            }
            return dateString; // Return as is if the format is unexpected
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
         $(document).ready(function() {
            
            
               function formatPhoneNumber(phone) {
                   console.log("in phone format function");
                   phone = phone.replace(/\D/g, ""); // Remove all non-digit characters
                   console.log("phone: ", phone);
                   if (phone.length > 10) {
                       phone = phone.substring(0, 10); // Limit to 10 digits
                   }
                   return phone.replace(/(\d{3})(\d{3})(\d{4})/, "$1-$2-$3"); // Return formatted
               }
                  // Format phone number on page load
                  //formatPhoneNumber();
            $("#spree_user_dob").change(function() {
               if (moment().diff(moment($(this).val()), 'years') < 18)
               {
                  $(this).val('');
                  document.querySelector("#spree_user_dob").value = "";
                  myFunction("Must be atleast 18 years old");
               }
            });
            let max_date = moment().subtract(18, 'years');
            let today = moment();
            $("#spree_user_dob").attr("max", (max_date.format('YYYY-MM-DD')));
            //...format phno...
            $("#spree_user_phone").on("input", function() {
               formatPhoneNumber();
            });
            //..get value from URL....
            // Get URL parameters
            let urlParams = new URLSearchParams(window.location.search);
            let encodedData = urlParams.get("data");
            
            if (encodedData) {
               try {
                  let decodedString = atob(decodeURIComponent(encodedData));
                  // Then, parse JSON
                  let decodedParams = JSON.parse(decodedString);
                  let firstName = decodedParams.firstName;
                  let lastName = decodedParams.lastName;
                  let email = decodedParams.email;
                  let phone = decodedParams.phone;
                  let formattedPhone = formatPhoneNumber(phone);
                  let dob = decodedParams.dob;
                  //...CS source...
                  console.log("ss: ",decodedParams.sourcedata);
                  if(decodedParams.sourcedata) {
                     var soucefrom = decodedParams.sourcedata;
                  }
                  //..............
                  if (document.getElementById("spree_user_dob") && dob) {
                     let formattedDob = formatDateToISO(dob); // Convert to YYYY-MM-DD
                     document.getElementById("spree_user_dob").value = formattedDob;
                  }
                  let shippingAddress1 = decodedParams.shippingAddress1;
                  let shippingCity = decodedParams.shippingCity;
                  let shippingState = decodedParams.shippingState;
                  let shippingZip = decodedParams.shippingZip;
                  // let quizDt = decodedParams.quizDt;
                  // console.log(quizDt);
                  // AJAX request to check email
                  if (email) {
                     fetch("check-email.php", {
                           method: "POST",
                           headers: {
                              "Content-Type": "application/x-www-form-urlencoded"
                           },
                           body: "email=" + encodeURIComponent(email),
                        })
                        .then(response => response.json())
                        .then(data => {
                           if (data.status === "found") {
                              // Redirect if found
                              window.location.href = "login.php";
                           } else {
                              console.log("Email not found.");
                           }
                        })
                        .catch(error => console.error("Error:", error));
                  }
                  // Populate input fields
                  $("#spree_user_email").val(email);
                  $("#spree_user_first_name").val(firstName);
                  $("#spree_user_last_name").val(lastName);
                  $("#spree_user_phone").val(formattedPhone);
                  // Store in localStorage
                  localStorage.setItem("firstName", firstName);
                  localStorage.setItem("lastName", lastName);
                  localStorage.setItem("email", email);
                  localStorage.setItem("phone", phone);
                  localStorage.setItem("dob", dob);
                  localStorage.setItem("shippingAddress1", shippingAddress1);
                  localStorage.setItem("shippingCity", shippingCity);
                  localStorage.setItem("shippingState", shippingState);
                  localStorage.setItem("shippingZip", shippingZip);
                  localStorage.setItem("soucefrom", soucefrom);
               } catch (err) {
                  console.error("Invalid encoded data:", err);
               }
            }
            $("#new_spree_user").submit(function(e) {
               e.preventDefault();
               let emailReg = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
               let nameReg = /([A-Za-z]){2,}\w+/g;
               let lnameReg = /([A-Za-z]){2,}\w+/g;
               let passReg = /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/g;
               let confirmReg = /^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/g;
               var phonefilter = /^([0-9\-\+\(\)]{10,22})+$/;
               // Fields
               let fName = $("#spree_user_first_name").val();
               let lName = $("#spree_user_last_name").val();
               let email = $("#spree_user_email").val();
               let phone = $("#spree_user_phone").val();
               let password = $("#spree_user_password").val();
               let confirmPassword = $("#spree_user_password_confirmation").val();
               let terms = $("#spree_user_consent_accepted");
               let dateOfBirth = $("#spree_user_dob");
               if (emailReg.test(email) == false) {
                  myFunction("Must provide a valid email address");
                  return false;
               }
               if (phone == '') {
                  myFunction("Must enter your phone number!");
                  return false;
               } else if (phone.length != 12 || !phonefilter.test(phone)) {
                  myFunction("Must provide a valid phone number");
                  return false;
               }
               if (dateOfBirth.val() === '') {
                  myFunction("Must select your date of birth");
                  return false;
               }
               if (today.diff(moment(dateOfBirth.val()), 'years') < 18) {
                  myFunction("Must be atleast 18 years old");
                  return false;
               }
               if (passReg.test(password) == false) {
                  myFunction("Must provide password contains letters, special characters and digits");
                  return false;
               }
               if (confirmReg.test(confirmPassword) == false || password != confirmPassword) {
                  myFunction("Confirm password must be same as password");
                  return false;
               }
               if (terms.prop('checked') == false) {
                  myFunction("Must accept the T&C & privacy policy");
                  return false;
               }
               $("#lets_go_btn").attr("disabled", "disabled");
               $("#lets_go_btn").text("Please wait...");
               $.ajax({
                  url: "api/partial_insert_nad.php",
                  method: "POST",
                  data: {
                     action: 7,
                     email,
                     fName,
                     lName,
                     phone,
                     password,
                     dob: dateOfBirth.val()
                  },
                  success: function(res) {
                     res = JSON.parse(res);
                     if (res.status == 'failed') {
                        myFunction(res.message);
                     } else {
                        let urlParams = new URLSearchParams(window.location.search);
                        let encodedData = urlParams.get("data");
                        var soucefrom = localStorage.getItem("soucefrom");
                        console.log("soucefrom: ",soucefrom); 
                        
                         window.location.href = `questionaire_nad.php?data=${encodedData}`;

                        
                     }
                     $("#lets_go_btn").removeAttr("disabled");
                     $("#lets_go_btn").text("LET'S GO!");
                  }
               })
            });
         });
         $("#login").click(function() {
            $("#emailAddress").val('');
            $("#password").val('');
            $("#myModal").fadeIn();
         });
         $(".close_n").click(function() {
            console.log("Closing the modal");
            $("#myModal").fadeOut();
         })
         $("#loginBtn").click(function() {
            let emailReg = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            if (emailReg.test($("#emailAddress").val()) == false) {
               myFunction("Please enter valid email and password");
            } else {
               $.ajax({
                  url: "ajax.php",
                  method: "POST",
                  data: {
                     action: 1,
                     email: $("#emailAddress").val(),
                     pass: $("#password").val()
                  },
                  success: function(res) {
                     res = JSON.parse(res);
                     console.log(res);
                     if (res.status == 'success') {
                        window.location.href = "/profile-new.php";
                     } else {
                        myFunction("Invalid Credentials");
                     }
                  }
               });
            }
         });
         let success = '<i class="fa fa-check-circle successColor"></i>';
         let error = '<i class="fa fa-times-circle errorColor"></i>';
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
            setTimeout(function() {
               x.className = x.className.replace("show", "");
            }, 3000);
         }
      </script>
      <?php include("sessionFlash.php"); ?>
</body>
</html>