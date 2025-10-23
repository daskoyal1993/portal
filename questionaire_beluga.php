<?php session_start(); 

?>
<html class="h-full">

<head>
   
    <link rel="stylesheet" media="all" href="questionaire_assets/css/application-b26489be.css" data-turbolinks-track="reload" />

    <style type="text/css">
        iframe#_hjRemoteVarsFrame {
            display: none !important;
            width: 1px !important;
            height: 1px !important;
            opacity: 0 !important;
            pointer-events: none !important;
          }
          .label{
            text-transform: capitalize!important;
            font-weight: normal!important;
          }
          .input{
            border-radius: 10px!important;
          }
          #questionnaire .questionnaire-container{
            margin-bottom:0;
          }
          .n-footer{
            margin-top:30px;
          }
          .adding-class,.adding-class-checkbox{
            font-weight: normal!important;
          }
          .border-black{
            border-color: #dfdfdf!important;
        }
        .border-2 {
                border-width: 1px!important;
                border-radius: 10px !important;
        }
        .\!border-black{
            border-color: #dfdfdf;
            border-radius: 10px;
        }
        .active-this{
            border-radius:10px!important;
        }
        .hover\:bg-blue-500:hover {
                background-color: transparent!important;
        }
        input#full_body_image,input#identity_verification,input#prescription {
            border-radius: 4px !important;
        }
        #questionnaire .heading{
            font-weight: 600;
            line-height: 100%;
        }
        #questionnaire{
            background:#f2f2f2!important;
        }
    </style>

    <style id="kl-custom-fonts">
        @import "https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,400&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap";
    </style>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">

    <title>RX Health</title>
    <meta content="text/html; charset=UTF-8" http-equiv="Content-Type" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no"/>

    <meta name="csrf-param" content="authenticity_token" />
    <meta name="csrf-token" content="EOsh1Gmc5PrTRoHeMK+TJeNQ032sFoqIR7TcqqywkVtTul1rXp7WBQWrRp+OO+n0uxbj1PbbDdaYYfqvrjwAbQ==" />
    <link rel="stylesheet" href="css/questionaire-css-new.css?8569" />
    <link rel="stylesheet" href="css/universal.css?12098">
    <style>
        a.submit-button{
                background-color: #74b1d8;
                text-transform: uppercase;
                font-weight: bold;
                color: #0f497b;
                border: none;
                min-width: 90px;
                /* color: #fff ! Important; */
                padding-left: 30px;
                padding-right: 30px;
                border-radius: 5px;
                padding-top: 8px;
                padding-bottom: 8px;
                margin-top: 20px;
            }
            a.submit-button:hover{
                text-decoration: none;
            }
            [type="checkbox"], [type="radio"] {
                border: 1px solid #2E9BF4 !important;
            }
            [type="checkbox"]:checked:focus, [type="checkbox"]:checked:hover, [type="radio"]:checked:focus, [type="radio"]:checked:hover{
                background-color: #2E9BF4!important;
            }
            #snackbar{
                background-color: #ffdada!important;
                color: red!important;
            }
    </style>

    
</head>

<body class="h-full bg-white stimulus-reflex-disconnected" id="questionnaire">
    <div></div>
    <div id="snackbar">Some text some message..</div>
    <div class="global-header text-white bg-black-charcoal py-2 fixed-top-bar" style="background-color:#000!important;padding-top:15px!important;padding-bottom:15px!important;">
        <div class="top-container-wrapper">
            <div class="col-md-12 flex">
            <img height="50" width="60" class="relative top-0 m-0 w-9 bg-no-repeat bg-center mr-2 headerLogo" src="images/logo-q-page-top.png" />
            
        </div>
        </div>
        
    </div>
    <!-- <p class="complete-ur-visit">
        Complete Your Visit

    </p> -->
    <div class="loadingContainer">
        <span class="loader"></span>
    </div>
    <div class="modal fixed z-10 inset-0 overflow-y-auto opacity-0 invisible" data-controller="modal store--cart--summary" data-modal-target="modal" data-reflex-permanent="">
        <div class="flex items-end justify-center pt-4 pb-20 text-center sm:block sm:p-0">
            <div aria-hidden="" class="modal-overlay fixed inset-0 md:bg-opacity-0 transition-opacity bg-cream" data-action="click-modal@closeModal" data-modal-target="overlay"></div>
            <!-- This element is to trick the browser into centering the modal contents. -->
            <span aria-hidden="true"></span>
            <div class="md:shadow-2xl inline-block align-center bg-cream border-black text-left overflow-hidden transform transition-all max-w-3xl w-full rounded">
                <div class="px-4 pb-4 pt-5 text-center flex items-center content-center justify-center h-[82vh] overflow-hidden">
                    <div class="mt-3 sm:mt-5">
                        <div data-modal-target="content" id="modal-content">
                            <section class="relative">
                                <img alt="information-i" class="inline-block mb-3" src="questionaire_assets/images/information-i-0c9b051b75db5bcb9e8ddfcc73fc293feb0bc5bb581090ee2f8d611a856bb902.svg">
                                <header class="mb-6">
                                    <h1 class="text-4xl font-bold tracking-wider font-saoltext headerText"></h1>
                                </header>
                                <main class="mb-6">
                                    <p class="md:w-72 mx-auto leading-10 paraText"></p>
                                </main>
                                <footer>
                                    <form class="button_to" method="post" action="#">
                                        <input class=" success w-80 pt-2 pr-5 pb-2 pl-5 border-2 border-solid border-blue-500 rounded-none text-white bg-blue-500 hover:bg-blue-400 hover:border-blue-400 h-16 text-lg uppercase" data-action="click->modal#closeModal"
                                        type="submit" value="Okay">
                                        <input type="hidden" name="authenticity_token" value="bhGEgUCm7kBrqd6x4WmEgHElNlZaKHy+I///r929a37mdSJG70+CRSDa+m8A59NYpu+yGECgfiRx0rtnlNoqYw==" autocomplete="off">
                                    </form>
                                </footer>

                                
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--<div class="checkout-progress">
        <div class="checkout-progress__bar" style="width: 0%"></div>
    </div>-->
    <input type="hidden" name="userId" value="<?= $_SESSION['userData']['email'] ?>">
    <div class="global_alert"></div>
    <div class="flex-1 flex flex-col">
        <div class="pl-0 pr-0 flex flex-row content-end justify-center" style="flex-wrap: wrap">
            <div class="questionnaire-container relative flex justify-center flex-col content-center w-full md:w-745 md:pb-20 md:mt-16" style="background:#fff!important;margin-top:65px;">
                <div class="new_heading">
                            Health History

                        </div>
                <div class="spinner invisible left-0 top-0"></div>

                <div class="block-inner-wrapper">
                    <!-- block1 -->
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm1 commonQuizForm">
                    <div class="w-full mx-auto ">
                        <!--<div class="heading c_heading">
                            First, lets make sure you're eligible for treatment.
                        </div>-->
                        <div data-controller="store--analytics--google-tag-manager--hard-stop-demographics" data-user-id="202922"></div>
                        <form accept-charset="UTF-8" method="post">
                            <div class="mb-2 text-left gap-4">
                                <label class="label" for="user_demographic_sex_of_birth">What was your sex assigned at birth?</label>
                                <label class="!border !border-black py-3 px-3 flex items-center justify-center text-sm font-medium uppercase flex-1 cursor-pointer adding-class" for="gender_male">
                                    
                                    <input required="required" class="sr-only gender male" valid="true" type="radio" value="male" name="gender" id="gender_male" />
                                    male
                                </label>
                                <label class="!border !border-black py-3 px-3 flex items-center justify-center text-sm font-medium uppercase flex-1 cursor-pointer adding-class" for="gender_female">
                                    
                                    <input class="sr-only gender female" type="radio" value="female" name="gender" id="gender_female" />
                                    female
                                </label>
                            </div>
                    </div>
                </div>
                <!-- block2 -->
               <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm2 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                            <form accept-charset="UTF-8" method="post">
                                <div class="mb-2 text-left">
                                    <label class="label" for="breastfeeding">Are you currently pregnant, breastfeeding or planning to become pregnant?</label>
                                    <ul class="answerParentSelector1 list_1">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <input class="qa-radio eachAnswer1 breastfeeding" name="breastfeeding" type="radio" value="Yes" id="breastfeeding_1" />
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="breastfeeding_1">
                                                    Yes
                                                </label>
                                                
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <input class="qa-radio breastfeeding" name="breastfeeding" type="radio" value="No" id="breastfeeding_2" />
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="breastfeeding_2">
                                                    No
                                                </label>
                                                
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- block3 -->
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm3 commonQuizForm" style="display: none">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label" for="consent_pregnancy">Consent (pregnancy):</label>
                                    <p class="common-text">
                                        Read the following for more information about this product and its potential side effects:
                                        <br/><br/> It is not safe to take these medications while pregnant or breastfeeding. The FDA advises that these medications may pose a risk to a developing fetus. Oral contraceptives alone may not be effective, as the medication
                                        can reduce their effectiveness. The FDA specifically recommends continuing oral contraception alongside a barrier method (like condoms) for the first month after starting a weight loss medication and for the first month
                                        after any dose increase. Alternatively, you can switch to a non-oral contraceptive method (such as an IUD or implant) before beginning the medication. After stopping the medication, you should continue using a backup
                                        method, such as condoms, for two months to ensure the medication has fully cleared your system before trying to conceive. Additionally, its safety during breastfeeding is unknown, so if you are nursing, consult your
                                        doctor to explore safer weight loss options.

                                    </p>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500 mt-20px">
                                                <input class="qa-radio eachAnswer1 consent_pregnancy" name="consent_pregnancy" type="radio" value="I acknowledge that I have read and understood the above information" id="consent_pregnancy1"
                                                />
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_pregnancy1">
                                                    I acknowledge that I have read and understood the above information
                                                </label>
                                                
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <input class="qa-radio consent_pregnancy" name="consent_pregnancy" type="radio" value="I have read the above information and I do not wish to continue" id="consent_pregnancy2"
                                                />
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_pregnancy2">
                                                    I have read the above information and I do not wish to continue
                                                </label>
                                                
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block4 -->
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm4 commonQuizForm">

                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="height">What is your height in feet and inches?</label>
                                    <div class="flex">
                                        <div class="flex pr-1">
                                            <input required="required" type="tel" name="heightfeet" class="input shadow-none focus:border-black before18" id="heightfeet" maxlength="2" onkeyup="this.value=this.value.replace(/[^\d]/,'')" oninput="triggerCalculateBMI()" />
                                            <p class="ft_text">ft.</p>
                                        </div>
                                        <div class="flex pl-1">
                                            <input required="required" type="tel" name="heightinch" class="input shadow-none focus:border-black before18" id="heightinch" maxlength="2" onkeyup="this.value=this.value.replace(/[^\d]/,'')" oninput="triggerCalculateBMI()" />
                                            <p class="ft_text">inch.</p>
                                        </div>
                                        <span class="incherrormessagel errorcomn"></span>
                                    </div>


                                </div>
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="weight">What is your weight in pounds?</label>
                                    <input required="required" type="tel" name="weight" id="weight" maxlength="3" class="input shadow-none focus:border-black before18" onkeyup="this.value=this.value.replace(/[^\d]/,'')" oninput="triggerCalculateBMI()" />
                                </div>
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="bmi">Your BMI is:</label>
                                    <input required="required" type="tel" name="bmi" class="input shadow-none focus:border-black before18" id="bmi" readonly="" />
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block5 -->
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm5 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="consent_bmi">Consent (BMI):</label>
                                    <p class="common-text">
                                        The traditional use of weight loss medications is for individuals with a BMI of 30 and above or to those who are overweight who have associated health conditions. Using it for someone with a BMI range (27-29) without an accompanying health condition is
                                        termed "off-label." Using a medication "off-label" refers to the practice of prescribing a drug for a purpose, age group, dosage, or form of administration that is not included in the approved labeling by regulatory
                                        agencies like the U.S. Food and Drug Administration (FDA). While a medication undergoes rigorous testing for specific uses before receiving approval, healthcare providers may discover through clinical experience or
                                        research that it can be effective for treating other conditions. There may be benefits such as weight reduction for individuals within your range. If you agree to this off-label use, it's crucial to follow the prescribed
                                        regimen and report any concerns. Please discuss any questions with us.


                                    </p>
                                    <ul class="answerParentSelector1 multiple-options-list" style="margin-top:10px;">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <input class="qa-radio eachAnswer1 consent_bmi" name="consent_bmi" type="radio" value="I acknowledge that I have read and understood the above information" id="consent_bmi1" required="required" />
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_bmi1">
                                                    I acknowledge that I have read and understood the above information
                                                </label>
                                                
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <input class="qa-radio consent_bmi" name="consent_bmi" type="radio" value="I have read the above information and I do not wish to continue" id="consent_bmi2" />
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_bmi2">
                                                    I have read the above information and I do not wish to continue
                                                </label>
                                                
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block6 -->
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm6 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label" for="past_medical_conditions">Please check all current or past medical conditions:</label>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_1">
                                                    Gastroparesis (Paralysis of your intestines)
                                                </label>
                                                <input class="qa-radio eachAnswer1 past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Gastroparesis (Paralysis of your intestines)" id="past_medical_conditions_1" required />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_2">
                                                    Triglycerides over 600 at any point
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Triglycerides over 600 at any point" id="past_medical_conditions_2" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_3">
                                                    Pancreatic cancer
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Pancreatic cancer" id="past_medical_conditions_3" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_4">
                                                    Pancreatitis
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Pancreatitis" id="past_medical_conditions_4" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_5">
                                                    Type 1 Diabetes
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Type 1 Diabetes" id="past_medical_conditions_5" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_6">
                                                    Hypoglycemia (low blood sugar)
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Hypoglycemia (low blood sugar)" id="past_medical_conditions_6" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_7">
                                                    Insulin-dependent diabetes
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Insulin-dependent diabetes" id="past_medical_conditions_7" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_8">
                                                    Thyroid cancer
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Thyroid cancer" id="past_medical_conditions_8" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_9">
                                                    Family history of thyroid cancer
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Family history of thyroid cancer" id="past_medical_conditions_10" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_2">
                                                    Personal or family history of Multiple Endocrine Neoplasia (MEN-2) syndrome
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Personal or family history of Multiple Endocrine Neoplasia (MEN-2) syndrome" id="past_medical_conditions_10" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_11">
                                                    Anorexia or bulimia
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Anorexia or bulimia" id="past_medical_conditions_11" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_12">
                                                    Current symptomatic gallstones
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Current symptomatic gallstones" id="past_medical_conditions_12" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_13">
                                                    Gallbladder disease or past removal of your gallbladder
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Gallbladder disease or past removal of your gallbladder" id="past_medical_conditions_13" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_14">
                                                    Hypertension (high blood pressure)
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Hypertension (high blood pressure)" id="past_medical_conditions_14" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_15">
                                                    Dyslipidemia (high cholesterol or triglycerides)
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Dyslipidemia (high cholesterol or triglycerides)" id="past_medical_conditions_15" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_16">
                                                    Sleep apnea
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Sleep apnea" id="past_medical_conditions_16" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_17">
                                                    Osteoarthritis
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Osteoarthritis" id="past_medical_conditions_17" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_18">
                                                    Mobility issues which are impacted by body weight
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Mobility issues which are impacted by body weight" id="past_medical_conditions_18" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_19">
                                                    Gastroesophageal reflux disease (GERD) related to body weight
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Gastroesophageal reflux disease (GERD) related to body weight" id="past_medical_conditions_19" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_20">
                                                    Polycystic Ovary Syndrome with insulin resistance
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Polycystic Ovary Syndrome with insulin resistance" id="past_medical_conditions_20" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_21">
                                                    Liver disease or conditions that affect the liver such as non-alcoholic fatty liver disease (NAFLD)
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Liver disease or conditions that affect the liver such as non-alcoholic fatty liver disease (NAFLD)" id="past_medical_conditions_21" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_22">
                                                    Heart disease or conditions that affect the heart
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Heart disease or conditions that affect the heart" id="past_medical_conditions_22" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_23">
                                                    Metabolic Syndrome
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Metabolic Syndrome" id="past_medical_conditions_23" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_24">
                                                    Chronic Kidney Disease Stage 3 or greater
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Chronic Kidney Disease Stage 3 or greater" id="past_medical_conditions_24" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_25">
                                                    Syndrome of Inappropriate Antidiuretic hormone
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Syndrome of Inappropriate Antidiuretic hormone" id="past_medical_conditions_25" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_26">
                                                    Hypothyroidism, Hyperthyroidism, or Thyroid Issues
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Hypothyroidism, Hyperthyroidism, or Thyroid Issues" id="past_medical_conditions_26" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_27">
                                                    Prediabetes
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Prediabetes" id="past_medical_conditions_27" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_28">
                                                    Type 2 Diabetes
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="Type 2 Diabetes" id="past_medical_conditions_28" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="past_medical_conditions_29">
                                                    None of the above
                                                </label>
                                                <input class="qa-radio past_medical_conditions" name="past_medical_conditions" type="checkbox" value="None of the above" id="past_medical_conditions_29" />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block7 -->
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm7 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="consent_gallbladder">Consent (gallbladder):</label>                                
                                    <p class="common-text">
                                        Read the following for more information about this product and its potential side effects.
                                      <br/><br/>


                                       Gallbladder disease information: <span class="breaker"></span>

                                       You noted that you have gallbladder disease or previous removal of our gallbladder. This medication may still be a good option.  However, this medication can affect how the body handles fats and bile. If you have had your gallbladder removed, the body's ability to store and release bile is altered. Bile is crucial for digestion and fat absorption. This medication may increase the likelihood of gastrointestinal side effects in these individuals because it can alter fat metabolism and bile flow. This can lead to symptoms such as diarrhea and stomach pain.
                                        <span class="breaker"></span>
                                        Additionally, medications that affect digestion and appetite, like this medication, might alter the absorption and metabolism of other nutrients (like fat soluble vitamins such as vitamin A, D, E, and K) and medications. This is particularly important for those without a gallbladder, as their digestive system already operates differently from those with a functioning gallbladder. If you wish to move forward, it is important to eat smaller and more frequent meals. In addition, to ensure that you're receiving enough vitamins, you should avoid processed foods while eating plenty of fruits and vegetables, as well as considering the use of a multi-vitamin unless told by your provider to avoid these for other reasons.

                                        <span class="breaker"></span>

                                        If you have asymptomatic gallstones, please note that these medications and weight loss itself may result in gallstone formation which could result in the obstruction of the normal flow of bile which can result in infection, pancreatitis, and/or emergent need for gallbladder removal.  It is important to receive prompt medical evaluation if symptoms appear as delayed action may result in serious harm or death if untreated.
                                    </p>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <input class="qa-radio eachAnswer1 consent_gallbladder" name="consent_gallbladder" type="radio" value="I acknowledge that I acknowledge that I have read and understood the above information and wish to continue" id="consent_gallbladder1" />
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_gallbladder1">
                                                    I acknowledge that I have read and understood the above information and wish to continue
                                                </label>
                                                
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <input class="qa-radio consent_gallbladder" name="consent_gallbladder" type="radio" value="I have read the above information and I do not wish to continue" id="consent_gallbladder2" />
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_gallbladder2">
                                                    I have read the above information and I do not wish to continue
                                                </label>
                                                
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block8 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm8 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="about_selectedmedical_condition">Please tell us more about your medical condition(s) that you selected</label>   
                                      <textarea
                                        class="min-w-full text-sm !break-all !border-0 !p-4 !bg-gray-100  h-full specificAnswerBox1 specificAnswerBox"
                                        rows="8"
                                        name="about_selectedmedical_condition"
                                        id="about_selectedmedical_condition"
                                        style="height: auto"
                                      ></textarea>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block9 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm9 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="medicalConditions">Please identify all your current medical conditions (Type "None" if it doesn't apply)</label>   
                                      <textarea
                                        class="min-w-full text-sm !break-all !border-0 !p-4 !bg-gray-100  h-full specificAnswerBox1 specificAnswerBox"
                                        rows="8"
                                        name="medicalConditions"
                                        id="medicalConditions"
                                        style="height: auto" required
                                      ></textarea>
                                </div>
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="selfReportedMeds">Please list all your current medications including dosages (Type "None" if it doesn't apply)</label>   
                                      <textarea
                                        class="min-w-full text-sm !break-all !border-0 !p-4 !bg-gray-100  h-full specificAnswerBox1 specificAnswerBox"
                                        rows="8"
                                        name="selfReportedMeds"
                                        id="selfReportedMeds"
                                        style="height: auto" required
                                      ></textarea>
                                </div>
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="allergies">Please list all of your known allergies dosages (Type "None" if it doesn't apply)</label>   
                                      <textarea
                                        class="min-w-full text-sm !break-all !border-0 !p-4 !bg-gray-100  h-full specificAnswerBox1 specificAnswerBox"
                                        rows="8"
                                        name="allergies"
                                        id="allergies"
                                        style="height: auto" required
                                      ></textarea>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block10 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm10 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="gastric_bypass_past_6_months">Have you had a gastric bypass in the past 6 months?</label>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup class="radio-flex">
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="gastric_bypass_past_6_months_1">
                                                    Yes
                                                </label>
                                                <input class="qa-radio eachAnswer1 gastric_bypass_past_6_months" name="gastric_bypass_past_6_months" type="radio" value="Yes" id="gastric_bypass_past_6_months_1" required />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="gastric_bypass_past_6_months_2">
                                                    No
                                                </label>
                                                <input class="qa-radio gastric_bypass_past_6_months" name="gastric_bypass_past_6_months" type="radio" value="No" id="gastric_bypass_past_6_months_2" />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block11 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm11 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="allergic_following">Are you allergic to any of the following?</label>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="allergic_1">
                                                    Ozempic (Semaglutide)
                                                </label>
                                                <input class="qa-radio eachAnswer1 allergic_following" name="allergic_following" type="checkbox" value="Ozempic (Semaglutide)" id="allergic_1" required />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="allergic_2">
                                                    Mounjaro (Tirzepatide)
                                                </label>
                                                <input class="qa-radio allergic_following" name="allergic_following" type="checkbox" value="Mounjaro (Tirzepatide)" id="allergic_2" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="allergic_3">
                                                    Wegovy (Semaglutide)
                                                </label>
                                                <input class="qa-radio allergic_following" name="allergic_following" type="checkbox" value="Wegovy (Semaglutide)" id="allergic_3" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="allergic_4">
                                                    Zepbound (Tirzepatide)
                                                </label>
                                                <input class="qa-radio allergic_following" name="allergic_following" type="checkbox" value="Zepbound (Tirzepatide)" id="allergic_4" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="allergic_5">
                                                    Saxenda (Liraglutide)
                                                </label>
                                                <input class="qa-radio allergic_following" name="allergic_following" type="checkbox" value="Saxenda (Liraglutide)" id="allergic_5" />
                                            </li>
                                             <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="allergic_6">
                                                    Trulicity (dulaglutide)
                                                </label>
                                                <input class="qa-radio allergic_following" name="allergic_following" type="checkbox" value="Trulicity (dulaglutide)" id="allergic_6" />
                                            </li>
                                             <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="allergic_7">
                                                    None of the above
                                                </label>
                                                <input class="qa-radio allergic_following" name="allergic_following" type="checkbox" value="None of the above" id="allergic_7" />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block12 --> 
                <!-- <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm12 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="following_medications">Do you take any of the following medications?</label>
                                    <ul class="list-section">
                                        <li>Insulin</li>
                                        <li>Glimepiride (Amaryl) </li>
                                        <li>Meglitinides such as repaglinide or nateglinide</li>
                                        <li>Glipizide (Glucotrol and Glucotrol XL)</li>
                                        <li>Glyburide (Micronase, Glynase, and Diabeta)</li>
                                        <li>Sitagliptin</li>
                                        <li>Saxagliptin</li>
                                        <li>Linagliptin</li>
                                        <li>Alogliptin</li>
                                    </ul>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup class="radio-flex">
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="following_medications_1">
                                                    Yes
                                                </label>
                                                <input class="qa-radio eachAnswer1 following_medications" name="following_medications" type="radio" value="Yes" id="following_medications_1" required />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="following_medications_2">
                                                    No
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="radio" value="No" id="following_medications_2" />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div> -->


            <!-- block12 new --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm12 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="following_medications">Do you take any of the following medications?</label>
                                     <!-- <ul class="list-section">
                                        <li>Insulin</li>
                                        <li>Glimepiride (Amaryl) </li>
                                        <li>Meglitinides such as repaglinide or nateglinide</li>
                                        <li>Glipizide (Glucotrol and Glucotrol XL)</li>
                                        <li>Glyburide (Micronase, Glynase, and Diabeta)</li>
                                        <li>Sitagliptin</li>
                                        <li>Saxagliptin</li>
                                        <li>Linagliptin</li>
                                        <li>Alogliptin</li>
                                    </ul>  -->
                                     <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_1">
                                                    Insulin
                                                </label>
                                                <input class="qa-radio eachAnswer1 following_medications" name="following_medications" type="checkbox" value="Insulin" id="following_medications_1" required />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_2">
                                                    Glimepiride (Amaryl)
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="checkbox" value="Glimepiride (Amaryl)" id="following_medications_2" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_3">
                                                    Meglitinides such as repaglinide or nateglinide
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="checkbox" value="Meglitinides such as repaglinide or nateglinide" id="following_medications_3" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_4">
                                                    Glipizide (Glucotrol and Glucotrol XL)
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="checkbox" value="Glipizide (Glucotrol and Glucotrol XL)" id="following_medications_4" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_5">
                                                    Glyburide (Micronase, Glynase, and Diabeta)
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="checkbox" value="Glyburide (Micronase, Glynase, and Diabeta)" id="following_medications_5" />
                                            </li>
                                             <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_6">
                                                    Sitagliptin
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="checkbox" value="Sitagliptin" id="following_medications_6" />
                                            </li>

                                         <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_7">
                                                    Saxagliptin
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="checkbox" value="Saxagliptin" id="following_medications_7" />
                                            </li>

                                              <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_8">
                                                    Linagliptin
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="checkbox" value="Linagliptin" id="following_medications_8" />
                                            </li>

                                              <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_9">
                                                    Alogliptin
                                                </label>
                                                <input class="qa-radio following_medications" name="allerfollowing_medicationsgic_following" type="checkbox" value="Alogliptin" id="following_medications_9" />
                                            </li>


                                             <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class-checkbox" for="following_medications_10">
                                                    None of the above
                                                </label>
                                                <input class="qa-radio following_medications" name="following_medications" type="checkbox" value="No" id="following_medications_10" />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>


                <!-- block13 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm13 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="currently_following_medications">Are you currently, or have you in the past two months, taken any of the following medications?</label>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="currently_following_medications_1">
                                                    Semaglutide (Ozempic, Wegovy, Rybelsus)
                                                </label>
                                                <input class="qa-radio eachAnswer1 currently_following_medications" name="currently_following_medications" type="radio" value="Semaglutide (Ozempic, Wegovy, Rybelsus)" id="currently_following_medications_1" required />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="currently_following_medications_2">
                                                    Tirzepatide (Zepbound, Mounjaro)
                                                </label>
                                                <input class="qa-radio currently_following_medications" name="currently_following_medications" type="radio" value="Tirzepatide (Zepbound, Mounjaro)" id="currently_following_medications_2" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="currently_following_medications_3">
                                                    None of these
                                                </label>
                                                <input class="qa-radio currently_following_medications" name="currently_following_medications" type="radio" value="None of these" id="currently_following_medications_3" />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block14 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm14 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="side_effects_current_medication">Have you experienced side effects from your current medication?</label>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup class="radio-flex">
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="side_effects_current_medication_1">
                                                    Yes
                                                </label>
                                                <input class="qa-radio eachAnswer1 side_effects_current_medication" name="side_effects_current_medication" type="radio" value="Yes" id="side_effects_current_medication_1" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="side_effects_current_medication_2">
                                                    No
                                                </label>
                                                <input class="qa-radio side_effects_current_medication" name="side_effects_current_medication" type="radio" value="No" id="side_effects_current_medication_2" />
                                            </li>

                                            <!--<li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">-->
                                            <!--    <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="side_effects_current_medication_2">-->
                                            <!--        N/A-->
                                            <!--    </label>-->
                                            <!--    <input class="qa-radio side_effects_current_medication" name="side_effects_current_medication" type="radio" value="No" id="side_effects_current_medication_3" />-->
                                            <!--</li>-->
                                        </radiogroup>
                                    </ul>
                                </div>
                                <div class="mb-2 text-left describe_side_effects" style="display: none;">
                                    <label class="label" for="side_effects_experienced">Please describe the side effects that you've experienced</label>
                                    <textarea
                                        class="min-w-full text-sm break-all border border-gray-300 rounded-md p-4 bg-gray-100 ring-transparent h-full specificAnswerBox1 specificAnswerBox"
                                        rows="8"
                                        name="side_effects_experienced"
                                        id="side_effects_experienced"
                                        style="height: auto"
                                      ></textarea>
                                </div>
                        </div>
                    </div>
                </div>
                <!-- block15 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm15 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="closely_matches_recent_dose">Which medication and dose most closely matches your most recent dose?</label>
                                    <ul class="list-section">
                                        <li>Tirzepatide = Mounjaro, Zepbound</li>
                                        <li>Semaglutide = Ozempic, Wegovy</li>
                                    </ul>
                                    <?php
                                    // Include the  file
                                    include('medicine_data_new.php');

                                    // Call the function to fetch the medication list and display it
                                    echo fetchMedicationList();
                                    ?>
                                </div>                                
                        </div>
                    </div>
                </div>
                <!-- block16 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm16 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="continue_treatment">How would you like to continue your treatment?</label>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="continue_treatment_1">
                                                    Stay at the same dose or equivalent dose
                                                </label>
                                                <input class="qa-radio eachAnswer1 continue_treatment" name="continue_treatment" type="radio" value="Stay at the same dose or equivalent dose" id="continue_treatment_1"/>
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="continue_treatment_2">
                                                    Increase the dose if a higher one is available, or continue with my current dose if it's already at the maximum
                                                </label>
                                                <input class="qa-radio continue_treatment" name="continue_treatment" type="radio" value="Increase the dose if a higher one is available, or continue with my current dose if it's already at the maximum" id="continue_treatment_2" />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="continue_treatment_3">
                                                    Decrease dose
                                                </label>
                                                <input class="qa-radio continue_treatment" name="continue_treatment" type="radio" value="Decrease dose" id="continue_treatment_3" />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>                                
                        </div>
                    </div>
                </div>
                <!-- block17 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm17 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                 <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="picture_current_prescription">Do you have a picture of your current prescription? We need this photograph in order to validate your current dosage.</label>
                                    <ul class="answerParentSelector1 multiple-options-list">
                                        <radiogroup class="radio-flex">
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="picture_current_prescription_1">
                                                    Yes
                                                </label>
                                                <input class="qa-radio eachAnswer1 picture_current_prescription" name="picture_current_prescription" type="radio" value="Yes" id="picture_current_prescription_1"/>
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="picture_current_prescription_2">
                                                    No
                                                </label>
                                                <input class="qa-radio picture_current_prescription" name="picture_current_prescription" type="radio" value="No" id="picture_current_prescription_2" />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>                                
                        </div>
                    </div>
                </div>
                <!-- block18 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm18 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left glpmed">
                                    <label class="label mt-20px" for="prescription">Please upload a picture of the prescription or bottle of your current GLP-1/GIP medication</label>   
                                      <input type="file"
                                        class="input shadow-none focus:border-black phoneMasking"
                                        name="prescription"
                                        id="prescription"
                                        style="padding: 0;"/>
                                </div> 
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="identity_verification">Identity Verification</label>
                                    <p class="common-text mb-15">
                                        Upload a photo of a valid government-issued photo ID such as a driver’s license or passport which has your picture, name and date of birth clearly visible.  If applicable, upload a photo of the front and the back especially when using a military ID as your date of birth is on the back of the card.  Make sure the photo is clear and legible.
                                    </p>
                                      <input type="file"
                                        class="input shadow-none focus:border-black phoneMasking"
                                        name="identity_verification"
                                        id="identity_verification"
                                        style="padding: 0;" required />
                                </div> 
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="full_body_image">Full Body Image</label>
                                    <p class="common-text mb-15">
                                        To ensure the highest quality of care during your telemedicine consultation, we kindly request your assistance in providing a full-body clothed photo of yourself (please remain clothed but avoid wearing baggy apparel).  The image should include your face to help facilitate verification of your identity. Please be assured that these images will remain private and will not be shared. The physician will use the picture solely for assessment purposes to better understand your health condition. Thank you for your cooperation and understanding in helping to provide comprehensive care remotely. (Tip: using a full length mirror can help you capture this image)
                                    </p>
                                      <input type="file"
                                        class="input shadow-none focus:border-black phoneMasking"
                                        name="full_body_image"
                                        id="full_body_image"
                                        style="padding: 0;" required />
                                </div>  
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="other_information">What other information or questions do you have for the doctor? (Type "None" if it doesn't apply)</label>   
                                      <textarea
                                        class="min-w-full text-sm !break-all !border-0 !p-4 !bg-gray-100  h-full specificAnswerBox1 specificAnswerBox"
                                        rows="8"
                                        name="other_information"
                                        id="other_information"
                                        style="height: auto" required
                                      ></textarea>
                                </div>                 
                        </div>
                    </div>
                </div>
                <!-- block19 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm19 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="consent_truthfulness">Consent (Truthfulness):</label>
                                    <p class="common-text">
                                        Read the following for more information about this product and its potential side effects:
                                        <br/> It is not safe to take these medications while pregnant or breastfeeding. The FDA advises that these medications may pose a risk to a developing fetus. Oral contraceptives alone may not be effective, as the medication
                                        can reduce their effectiveness. The FDA specifically recommends continuing oral contraception alongside a barrier method (like condoms) for the first month after starting a weight loss medication and for the first month
                                        after any dose increase. Alternatively, you can switch to a non-oral contraceptive method (such as an IUD or implant) before beginning the medication. After stopping the medication, you should continue using a backup
                                        method, such as condoms, for two months to ensure the medication has fully cleared your system before trying to conceive. Additionally, its safety during breastfeeding is unknown, so if you are nursing, consult your
                                        doctor to explore safer weight loss options.<br><br>
                                        I hereby acknowledge and agree that by selecting a 6-month or 12-month agreement,
                                        I am entering into a binding commitment for the full duration of the selected term. 
                                        I further acknowledge and agree that, in the event I terminate the program prior to the 
                                        expiration of the agreed-upon term, I will be liable for and shall pay the early termination
                                         fee as specified in the Terms and Conditions, which I have read, understood, and accepted.  

                                    </p>
                                    <ul class="answerParentSelector1 multiple-options-list mt-20px">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_truthfulness1">
                                                    I have read the above information and I do consent and wish to move forward
                                                </label>
                                                <input class="qa-radio eachAnswer1 consent_truthfulness" name="consent_truthfulness" type="radio" value="I have read the above information and I do consent and wish to move forward" id="consent_truthfulness1" required
                                                />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_truthfulness2">
                                                    I have read the above information and I do not wish to continue
                                                </label>
                                                <input class="qa-radio consent_truthfulness" name="consent_truthfulness" type="radio" value="I have read the above information and I do not wish to continue" id="consent_truthfulness2"
                                                />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                </div>
                        </div>
                    </div>
                </div>
                 <!-- block20 --> 
                <div class="questionnaire-content block text-3xl text-gray-900 text-center q1 quizForm20 commonQuizForm">
                    <div class="spinner invisible left-0 top-0"></div>
                    <div class="questionnaire-content block text-3xl text-gray-900 text-center">
                        <!-- Main content -->
                        <div class="w-full mx-auto ">
                                <div class="mb-2 text-left">
                                    <label class="label mt-20px" for="consent_glp1">Consent (GLP-1 and GLP-1/GIP):</label>
                                    <p class="common-text-bold">
                                        Indication for Use
                                    </p>
                                    <p class="common-text">
                                        You are requesting treatment with a GLP-1 (Ozempic, Wegovy, or compounded semaglutide) or GIP/GLP-1 receptor agonist (Mounjaro, Zepbound, or compounded tirzepatide) medication as part of your treatment plan for the management of weight or obesity. These medications work by mimicking the action of incretin hormones, which help regulate blood sugar levels, promote feeling full, and reduce food intake.

                                    </p>
                                    <p class="common-text-bold mt-15 mb-15">
                                        Potential Benefits
                                    </p>
                                    <ul class="list-section">
                                        <li>Weight loss or weight management</li>
                                        <li>Improved blood glucose control</li>
                                        <li>Reduced cardiovascular risk</li>
                                        <li>Potential improvement in overall metabolic health</li>
                                    </ul>
                                    <p class="common-text-bold mt-15 mb-15">
                                        Potential Side Effects
                                    </p>
                                    <p class="common-text">
                                        While these medications can be beneficial, they may also cause side effects.  Although not common, these medications can result in emergency room visits, hospitalizations, or even death. Common and serious side effects include, but are not limited to:

                                    </p>
                                    <ul class="list-section">
                                        <li>
                                            <span>Common Side Effects</span>
                                            <ul style="list-style-type: square; list-style-position: inside; margin-left: 10px;">
                                                <li>Nausea</li>
                                                <li>Vomiting</li>
                                                <li>Diarrhea</li>
                                                <li>Constipation</li>
                                                <li>Decreased appetite</li>
                                                <li>Indigestion</li>
                                            </ul>
                                        </li>
                                        <li>
                                            <span>Serious Side Effects</span>
                                            <ul style="list-style-type: square; list-style-position: inside; margin-left: 10px;">
                                                <li>Pancreatitis (inflammation of the pancreas)</li>
                                                <li>Hypoglycemia (low blood sugar), especially when used with other diabetes medications</li>
                                                <li>Gallbladder disease (e.g., gallstones)</li>
                                                <li>Kidney problems</li>
                                                <li>Allergic reactions (e.g., rash, itching, swelling)</li>
                                                <li>Gastroparesis (paralysis of the bowels)</li>
                                            </ul>
                                        </li>
                                    </ul>
                                    <p class="mb-15 common-text-bold mt-15 mb-15">
                                        Risks and Considerations
                                    </p>
                                    <ul class="riksandconsiderations" style="list-style-type: none; list-style-position: inside;">
                                        <li><b>Pancreatitis:</b> There is a risk of developing pancreatitis. If you experience severe abdominal pain, nausea, or vomiting, you should contact your healthcare provider immediately.</li>
                                        <li><b>Thyroid Tumors:</b> Animal studies have shown an increased risk of thyroid tumors with certain GLP-1 medications. Although this has not been confirmed in humans, please inform your healthcare provider if you have a history of thyroid cancer.</li>
                                        <li><b>Hypoglycemia:</b> When taken with other diabetes medications, particularly insulin or sulfonylureas, there is a risk of low blood sugar. It is important that your provider knows if any of these medications are added to your regimen. </li>
                                        <li><b>Kidney Function:</b> This medication may affect kidney function, particularly in patients with existing kidney disease. Regular monitoring of kidney function may be required.</li>
                                    </ul>
                                    <p class="common-text-bold">
                                        Monitoring and Follow-up
                                    </p>
                                    <p class="common-text">
                                        You will require regular follow-up visits to monitor your response to the medication and to assess for any side effects. We may intermittently ask for full-body selfie images to ensure that your reported weight is consistent. <br/> I acknowledge the potential benefits, risks, and side effects of GLP-1 or GIP/GLP-1 receptor agonist medications. I understand the importance of regular monitoring and follow-up appointments. I consent to the use of GLP-1 or GIP/GLP-1 receptor agonist medications as part of my treatment plan for overweight or obesity.


                                    </p>
                                    <ul class="answerParentSelector1 multiple-options-list mt-20px">
                                        <radiogroup>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_glp11">
                                                    I have read and understand the above information and I wish to continue
                                                </label>
                                                <input class="qa-radio eachAnswer1 consent_glp1" name="consent_glp1" type="radio" value="I have read and understand the above information and I wish to continue" id="consent_glp11" required
                                                />
                                            </li>
                                            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                                                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_glp12">
                                                    I have read the above information and I do not wish to continue
                                                </label>
                                                <input class="qa-radio consent_glp1" name="consent_glp1" type="radio" value="I have read the above information and I do not wish to continue" id="consent_glp12"
                                                />
                                            </li>
                                        </radiogroup>
                                    </ul>
                                    <!-- new section -->
                                     <style>
                                        .oma-section-title {
                                            font-weight: 400;
                                            font-style: italic;
                                            margin-bottom: 0;
                                            }

                                            .oma-section-text {
                                            font-weight: 400;
                                            margin-top: 0;
                                            margin-bottom: 1em;
                                            }

                                            .oma-normal-text {
                                            font-weight: 400;
                                            }

                                            .oma-certify-text {
                                            font-weight: bold;
                                            margin-top: 2em;
                                            }

                                            .oma-guarantee-title {
                                            font-weight: bold;
                                            font-size: 1.1em;
                                            margin-top: 2em;
                                            }

                                            .oma-requirement-list,
                                            .oma-excluded-list {
                                            padding-left: 1.5em;
                                            margin-bottom: 1em;
                                            }

                                            .oma-requirement-list li,
                                            .oma-excluded-list li {
                                            font-weight: 400;
                                            margin-bottom: 0.5em;
                                            }
                                            .oma-requirement-list, .oma-excluded-list{
                                                list-style:disc;
                                            }
                                            p.oma-certify-text strong {
                                                    font-weight: bold;
                                                }
                                    </style>
                                    <div class="new-section-content" style="margin-top:40px; display:none;">
                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text" style="font-weight:bold;">Membership Term</span></em>
                                        </p>
                                        <p class="oma-section-text"><span class="oma-normal-text">The term of this Agreement shall commence on the date of execution. This Agreement will automatically renew.</span></p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text"  style="font-weight:bold;">Membership Fee</span></em>
                                        </p>
                                        <p class="oma-section-text">
                                            <span class="oma-normal-text">
                                                Member agrees to pay the agreed upon monthly membership fee ("Membership Fee") for the duration of the agreement. Membership dues are charged to your credit card every month for the duration of the agreement.
                                            </span>
                                        </p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text"  style="font-weight:bold;">Cancellation Policy</span></em>
                                        </p>
                                        <p class="oma-section-text">
                                            <span class="oma-normal-text">
                                                Member agrees to provide at least forty-eight (48) hours' notice to Provider in the event of a cancellation of a scheduled appointment. Failure to provide such notice will result in a $50.00 cancellation fee, which will be charged
                                                to the Member's account.
                                            </span>
                                        </p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text"  style="font-weight:bold;">Unused Services</span></em>
                                        </p>
                                        <p class="oma-section-text"><span class="oma-normal-text">Member acknowledges that any unused services during a month will not rollover to subsequent months and will be forfeited without compensation.</span></p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text"  style="font-weight:bold;">Transfer of Services</span></em>
                                        </p>
                                        <p class="oma-section-text"><span class="oma-normal-text">Member acknowledges that services are for their sole use and may not be transferred unless approved at the sole discretion of the Provider.</span></p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text"  style="font-weight:bold;">NSF Fee</span></em>
                                        </p>
                                        <p class="oma-section-text"><span class="oma-normal-text">Member agrees to pay a $20.00 fee for any insufficient funds or returned payments.</span></p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text"  style="font-weight:bold;">Provider Cancellation</span></em>
                                        </p>
                                        <p class="oma-section-text"><span class="oma-normal-text">Provider reserves the right to cancel this Agreement at any time, for any reason, with thirty (30) days' written notice to Member.</span></p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text"  style="font-weight:bold;">Member Cancellation</span></em>
                                        </p>
                                        <p class="oma-section-text">
                                            <span class="oma-normal-text">Member may cancel this Agreement by providing at least thirty (30) days' written notice to Provider. Cancellation requests must be submitted in writing to clientcare@inv-health.com</span>
                                        </p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text"  style="font-weight:bold;">Terms and Conditions</span></em>
                                        </p>
                                        <p class="oma-section-text">
                                            <span class="oma-normal-text">
                                                Member agrees to comply with all terms and conditions set forth by Provider, including any rules, regulations, and policies governing the use of the facilities and services provided. INV Health reserves the right to adjust
                                                membership pricing or membership services with a 30-day written notice.
                                            </span>
                                        </p>

                                        <p class="oma-section-title">
                                            <em><span class="oma-normal-text">Entire Agreement</span></em>
                                        </p>
                                        <p class="oma-section-text">
                                            <span class="oma-normal-text">
                                                This Agreement, including any attachments or exhibits hereto, constitutes the entire agreement between the Parties with respect to the subject matter hereof and supersedes all prior or contemporaneous agreements, understandings,
                                                negotiations, and discussions, whether oral or written.
                                            </span>
                                        </p>

                                        <p class="oma-certify-text oma-flex"> <input type="checkbox" name="terms_membership" value="Yes" id="terms_membership"/><strong> I certify that I have read and agree to all terms in the foregoing Membership Agreement.</strong></p>

                                        <p class="oma-guarantee-title"><strong>6 MONTH MONEY BACK GUARANTEE</strong></p>

                                        <p class="oma-section-text"><span class="oma-normal-text">See the full money back guarantee terms at: </span><a href="https://inv-health.com/guarantee/" class="oma-normal-text">https://inv-health.com/guarantee/</a></p>

                                        <p><strong>In order to qualify for the 6-month money-back guarantee, members must meet the following requirements:</strong></p>

                                        <ul class="oma-requirement-list">
                                            <li><span class="oma-normal-text">Have joined the program after July 1st, 2022</span></li>
                                            <li><span class="oma-normal-text">Be a qualifying member for a minimum of 180 days since sign up</span></li>
                                            <li><span class="oma-normal-text">Upload your medical form & lab work within 5 days of joining the program</span></li>
                                            <li><span class="oma-normal-text">Take the medication every week as prescribed, and not have requested a refill in your 5th or 6th month of membership</span></li>
                                            <li><span class="oma-normal-text">Track your weight & communicate with your Invigorate Coach in at least 21 of the first 26 weeks of your membership</span></li>
                                            <li><span class="oma-normal-text">Have lost less than 10% of your starting body weight, with a starting BMI of 30 or above</span></li>
                                        </ul>

                                        <p><strong>This offer is not available to:</strong></p>

                                        <ul class="oma-excluded-list">
                                            <li><span class="oma-normal-text">Returning members</span></li>
                                            <li><span class="oma-normal-text">Members who cancel before the end of their first 180 days (6 months) of membership</span></li>
                                            <li><span class="oma-normal-text">Members who joined the program before July 31st, 2022</span></li>
                                            <li><span class="oma-normal-text">Medication payments: This program covers the core Membership payment(s), not extra Medication payments</span></li>
                                        </ul>

                                        <p class="oma-guarantee-title"><strong>WHEN CAN I REQUEST MY MONEY-BACK GUARANTEE?</strong></p>
                                        <p class="oma-section-text">
                                            <span class="oma-normal-text">Members may request a refund for the 6-month guarantee in month 7, between 181–210 days after signup, please send an email to </span>
                                            <a href="mailto:invigorate.cs@gmail.com" class="oma-normal-text">invigorate.cs@gmail.com</a>
                                            <span class="oma-normal-text"> with your refund request.</span>
                                        </p>

                                            <p class="oma-certify-text oma-flex"> <input type="checkbox" name="moneyback_membership" value="Yes" id="moneyback_membership"/> <strong> I have read and understand the terms of the 6 Month Money Back Guarantee</strong></p>

                                    </div>
                                    <!-- new section ends -->
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                </div>
                

            </div>

            <!-- block arrow -->
            <div style="background-color: transparent !important; width: 100%" class="questionnaire-content block text-3xl text-gray-900 text-center q1">
                <!-- Main content -->
                <div class="w-full mx-auto ">
                    <form>
                        <div class="arrows">
                           
                            <a class="submit-button right-arrow-anchor" href="javascript:void(0)">
                                <!-- <img alt="right-arrow-inactive" class="right-arrow arrow" src="questionaire_assets/images/right-arrow-bw-828af4f44495c1ac4f9c42e613605d5133c5bca4afea4e8cfe4ee4145d1710ca.svg"> -->
                                Continue
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--<div class="global_footer bg-white">
        <div class="container">
            <div class="row flex flex-wrap -mr-4 -ml-4 flex-row content-center justify-center">
                <div class="flex justify-center items-center">
                    <div class="hipaa-badge pt-8 pb-8" data-color="black" data-height="113px" data-type="3" data-width="144px"></div>
                    <div class="AuthorizeNetSeal">
                        <style type="text/css">
                            div.AuthorizeNetSeal {
                              text-align: center;
                              margin: 0;
                              padding: 0;
                              width: 90px;
                              font: normal 9px arial, helvetica, san-serif;
                              line-height: 10px;
                            }
                            div.AuthorizeNetSeal a {
                              text-decoration: none;
                              color: black;
                            }
                            div.AuthorizeNetSeal a:visited {
                              color: black;
                            }
                            div.AuthorizeNetSeal a:active {
                              color: black;
                            }
                            div.AuthorizeNetSeal a:hover {
                              text-decoration: underline;
                              color: black;
                            }
                            div.AuthorizeNetSeal a img {
                              border: 0px;
                              margin: 0px;
                              text-decoration: none;
                            }
                        </style>
                        <a href="#" rel="noopener noreferrer" target="_blank">
                            <img src="questionaire_assets/images/secure90x72.gif" width="90" height="72" border="0" alt="Authorize.Net Merchant - Click to Verify" />
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-colunm-container pull-center col-md-9 flex items-center flex-wrap justify-center w-full mr-auto ml-auto">
                <span class="desktop-text-right text-muted w-full mb-2 flex justify-center">
            <a
              class="text-blue-600 text-xs not-italic font-medium leading-4 tracking-wider text-center no-underline !no-underline"
              href="#"
              >Saxumdurum.com</a
            >
            <img
              alt="footer-logo"
              class="footer-logo h-8 mr-4 ml-4"
              src="questionaire_assets/images/footer-logo3-b809fa4b7ac442e576df9c9ff27207077312e795941b6223857cd1cc31651e2f.png"
            />
            <a
              class="text-blue-600 text-xs not-italic font-medium leading-4 tracking-wider text-center no-underline !no-underline"
              href="#"
              target="_blank"
              >Privacy Policy</a
            >
          </span>
                <span class="desktop-text-right text-muted mt-0 mr-auto mb-2 ml-auto">
            <a
              class="text-blue-600 text-xs not-italic font-medium leading-4 tracking-wider text-center no-underline !no-underline"
              href="#"
              target="_blank"
              >Terms Conditions</a
            >
          </span>
            </div>
            <div class="desktop-text-right text-muted mt-0 mr-auto mb-2 ml-auto">
                <a class="text-blue-600 text-xs not-italic font-medium leading-4 tracking-wider text-center no-underline !no-underline block" rel="nofollow" data-method="delete" href="/users/sign_out">Sign Out</a
          >
        </div>
      </div>
    </div>-->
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

    <!-- ✅ Load local jQuery (place jquery-3.6.3.min.js in /js/ folder) -->
<script src="js/jquery-3.6.3.min.js"></script>

<script>
  $(".adding-class").click(function () {
    $(this).parent().parent().children().find("label").removeClass("active-this");
    $(this).parent().parent().children().removeClass("add-border");
    $(this).toggleClass("active-this");
    $(this).parent().toggleClass("add-border"); 
    $(this).siblings("input").prop("checked",true);
  });

  $(".adding-class-checkbox").click(function () {
    $(this).toggleClass("active-this");
    $(this).parent().toggleClass("add-border"); 
  });

  $(document).ready(function(){
    setTimeout(function(){
      $(".loadingContainer").fadeOut();
    },1200);
  });

  $(".qa-tooltip").click(function(){
    $("#modal-content").find(".headerText").html($(this).attr("data-answer-text"))
    $("#modal-content").find(".paraText").html($(this).attr("data-helper-text"))
    $(".modal").addClass("uniqueToogleModal");
  });

  $(".button_to").submit(function(e){
    e.preventDefault();
    $('.modal').removeClass("uniqueToogleModal");
  });
</script>

<!-- ✅ Use full PHP echo to prevent short tag issues -->
<script type="text/javascript" src="js/questionaire_new.js?v=<?php echo time(); ?>"></script>

  </body>
</html>