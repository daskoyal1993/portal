<?php require_once 'config/config.php'; ?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no"/>
    <meta http-equiv="X-UA-Compatible"content="IE=edge">
    <title>Invigorate</title>
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w=="
        crossorigin="anonymous"/>
        <link rel="icon" type="image/png" href="images/favicon.png" /> 
    <!-- Bootstrap CSS -->
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css"
        integrity="sha384-B0vP5xmATw1+K9KRQjQERJvTumQW0nPEzvF6L/Z6nronJ3oUOFUFpCjEUQouq2+l"crossorigin="anonymous">
    <link href="css/app_v2.css"rel="stylesheet">
    <link href="css/styles.css"rel="stylesheet">
    <link href="css/style.css?67s"rel="stylesheet">
    <link href="css/datepicker.min.css"rel="stylesheet"/>
    <link href="css/pe2.css"rel="stylesheet">
    <link href="css/met1flowcss.css"rel="stylesheet"/>

    
    <link href="css/nad-product.css"rel="stylesheet">

    <link href="css/table-desing-model-1.css"rel="stylesheet">
    <link href="css/app.css"rel="stylesheet">

    <style>
        body { padding-bottom: 0 !important; }
        .questionnaire-form .form-check .form-check-input { width: 1.22rem; height: 1.22rem; }
        .questionnaire-form .form-check { padding-left: 30px !important; }
    
        input[type="file"]{ height: calc(1.5em + 1.1rem + 2px); }
        .clear { position: absolute; right: 227px; z-index: 95; cursor: pointer; display: none; color: #fd2525; font-size: large; margin-top: 10px; }
        .more_info_about_kidneys_labs_result_img_div { text-align: center; }
        .more_info_about_kidneys_labs_result_img_div img.img-fluid { width: 60%; border: 3px solid #b8d6f0; border-radius: 5px; }
        @media  screen and (max-width: 990px) {
            .more_info_about_kidneys_labs_result_img_div img.img-fluid { width: 75%; }
            .clear { right: 117px; }
        }
        @media  screen and (max-width: 770px) {
            .clear { right: 88px; }
        }
        @media  screen and (max-width: 440px) {
            .more_info_about_kidneys_labs_result_img_div img.img-fluid { width: 90%; }
            .clear { right: 46px; }
        }
        .questionnaire-form>.form-group label.upload, .questionnaire-form a>.form-group label.upload {
            font-weight: normal;
            font-size: 14px;
            line-height: 16px;
            text-transform: uppercase !important;
            color: #5d5d5d;
        }
        .questionnaire-form .form-check .intake-form-checkbox-list-label { 
            line-height: 22px !important;
            font-size: 0.9rem !important;
            width: 90%;
        }
        .questionnaire-form .form-check { align-items: flex-start !important; }
        .questionnaire-form .form-check { display:block; position: relative; padding-left:30px; }
        .questionnaire-form .form-check label { line-height:20px; }
        .questionnaire-form .form-check .form-check-input { position: absolute; left: 0; top: 0;margin: 0 0.5rem 0 0; }
        .banner-text {font-size: 22px;
            font-size: 22px;
            margin-top: 51px !important;
            padding-top: 0;
            padding-bottom: 0;
            font-weight: bold;
            font-family: 'Open Sans', sans-serif !important;
        }
         .top-container{
                    display: grid;
                    grid-template-columns: 1fr 1fr 1fr;
                    align-items: center;
            }
            .banner.container-fluid {
                    padding-top: 0;
                    padding-bottom: 0;
                }
                a.logo img {
                    width: 150px;
                }
                .row.intake-text {
                    margin-top: 40px;
                }
                .banner{
                    margin-bottom:0;
                    font-size: 22px;
                    font-family: "Open Sans", sans-serif !important;
                    font-weight: 800;
                    padding-top: 5px;
                    padding-bottom: 5px;
                }

                @media(max-width:1080px){
                    .top-container {
                            display: grid;
                            grid-template-columns: 30% 70%;
                            align-items: center;
                        }
                        a.logo img {
                            width: 100px;
                        }
                        h1.display-5.text-center.banner{
                            font-size: 12px;
                            margin-bottom: 0;
                            text-align:right!important;
                             padding-right: 0;
                        }
                        .banner.container-fluid .container {
                            padding: 0;
                        }
                        main .content-section .card-header{
                            padding-top:20px;
                        }
                }
                ul.answerParentSelector1.multiple-options-list {
                    list-style: none;
                    padding-left: 0;
                }
    </style>
    

</head>

<body>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;600;700&display=swap"rel="stylesheet">
    <!--<div id="htt_navigation"class="p_v2_flow met_flow_header">
        <div class="top_white_header">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="text-left">
                            <a href="#"class="logo">
                                <img src="images/logo-white.png"alt="">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>-->

    <div class="metformin_sectuion">
        <main role="main">
           <!-- <h1 class="display-5 text-center banner banner-text">Complete Your Visit</h1>-->
            <div class="banner container-fluid">
                <div class="container">
                    <div class="top-container">
                    <div>
                        <div class="text-left">
                            <a href="#"class="logo">
                                <img src="images/logo-white.png"alt="">
                            </a>
                        </div>
                    </div>
                    <div>
                        <h1 class="display-5 text-center banner">Complete Your Visit</h1>
                    </div>
                    <div></div>

                </div>
                </div>
                
            </div>
            <div class="container-fluid p-0 m-0">
                <div class="container">
                    <form method="post"id="infoForm">
                        <input type="hidden"name="_token"value="yhDhfoeH8UWplXJ4fh9vx7g7HrEUFgUxpyaaRwlS">
                        <input type="hidden"name="_method"value="POST">
                        <div class="row intake-text">
                            <div class="col">
                                <div class="card content-section mb-4">
                                    <div class="card-header">
                                        <h3 class="text-uppercase font-weight-bolder">Please review all answers and Health History</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="d-none"></div>
                                                <div class="questionnaire-form">

                                                <div class="form-group">
                                                        <label for="GenderID" style="font-size:16px!important;">Biological Sex at Birth</label>

                                                        <select
                                                            class="form-control "
                                                            data-val="true"
                                                            data-val-required="&#39;Biological Sex at Birth&#39; must not be empty."
                                                            id="GenderID"
                                                            name="GenderID"
                                                            ><option></option>
                                                            <option value="Female"
                                                            >Female</option
                                                            >
                                                            <option value="Male"
                                                            >Male</option
                                                            >
                                                        </select>
                                                       <span class="gendererror"></span>

                                                </div>
                                                <div class="form-group isPregnant" style="display:none;">
                                                        <div class="question-container" data-question-id="q15" data-question-text="Are you currently pregnant, breastfeeding or planning to become pregnant?">
                                                            <p class="question-label"> Are you currently pregnant, breastfeeding or planning to become pregnant?</p>
                                                            <div class="form-check">
                                                                <input name="pregnant_curnt[]" id="pregnant-yes" class="form-check-input required-group" type="radio" value="Yes" data-disqualify="1">
                                                                <label class="intake-form-checkbox-list-label" for="pregnant-yes">Yes</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="pregnant_curnt[]" id="pregnant-no" class="form-check-input required-group" type="radio" value="No">
                                                                <label class="intake-form-checkbox-list-label" for="pregnant-no">No</label>
                                                            </div>
                                                        </div>
                                                        <span class="pregnanterror"></span>
                                                    </div>
                                                    <div class="form-group isUndertreatment" style="display:none;">
                                                        <div class="question-container" data-question-id="q16" data-question-text="Are you currently undergoing treatment for cancer, including chemotherapy or radiation therapy?">
                                                            <p class="question-label"> Are you currently undergoing treatment for cancer, including chemotherapy or radiation therapy?</p>
                                                            <div class="form-check">
                                                                <input name="therapy_curnt[]" id="cancer-yes" class="form-check-input required-group" type="radio" value="Yes" data-disqualify="1">
                                                                <label class="intake-form-checkbox-list-label" for="cancer-yes">Yes</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="therapy_curnt[]" id="cancer-no" class="form-check-input required-group" type="radio" value="No">
                                                                <label class="intake-form-checkbox-list-label" for="cancer-no">No</label>
                                                            </div>
                                                           
                                                        </div>
                                                        <span class="therapyerror"></span>
                                                        
                                                    </div>


                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">What is your height?</p>
                                                            <input
                                                        id="GeneralIntakeQuestionnaire_Questions_1__Answer_Feet"
                                                        type="number"
                                                        min="0"
                                                        max="10"
                                                        class="form-control height"
                                                        style="display: inline-block; width: 75px;"
                                                        name="height_ft"
                                                        />
                                                            <span> ft</span>
                                                           
                                                            <input
                                                id="GeneralIntakeQuestionnaire_Questions_1__Answer_Inches"
                                                type="number"
                                                min="0"
                                                max="11"
                                                class="form-control height"
                                                style="display: inline-block; width: 75px;"
                                                name="height_in"
                                                />

                                                            <span> in</span>
                                                        </div>
                                                        <span class="heighterror"></span> 
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">What is your weight in pounds? (Enter numbers only)</p>
                                                            
                                                <input
                                                name="GeneralIntakeQuestionnaire.Questions[2].Answer"
                                                id="GeneralIntakeQuestionnaire_Questions_2__Answer"
                                                type="number"
                                                min="1"
                                                class="form-control weight"
                                                style="display: inline-block; width: 90px;"
                                                data-val="true"
                                                data-val-required="'What is your weight in pounds? (Enter numbers only)' must not be empty."
                                                data-qstn = "What is your weight in pounds?"
                                                />
                                                        </div>
                                                        <span class="weighterror"></span> 
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">Please indicate all the areas you are interested in:</p>
                                                            <div class="form-check">
                                                                <input name="interested_areas[]" id="interested_areas_physical_endurance" class="form-check-input required-group" type="checkbox" value="physical_endurance" />
                                                                <label class="intake-form-checkbox-list-label" for="interested_areas_physical_endurance">Physical endurance</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="interested_areas[]" id="interested_areas_energy_recovery" class="form-check-input required-group" type="checkbox" value="energy_recovery" />
                                                                <label class="intake-form-checkbox-list-label" for="interested_areas_energy_recovery">Energy recovery</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="interested_areas[]" id="interested_areas_longevity" class="form-check-input required-group" type="checkbox" value="longevity" />
                                                                <label class="intake-form-checkbox-list-label" for="interested_areas_longevity">Longevity</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="interested_areas[]" id="interested_areas_metabolism" class="form-check-input required-group" type="checkbox" value="metabolism" />
                                                                <label class="intake-form-checkbox-list-label" for="interested_areas_metabolism">Metabolism</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="interested_areas[]" id="interested_areas_other" class="form-check-input required-group" type="checkbox" value="other" />
                                                                <label class="intake-form-checkbox-list-label" for="interested_areas_other">Other</label>
                                                            </div>
                                                        </div>
                                                        <div class="question-container interested_areas_other_div d-none mt-3 mb-3">
                                                            <p class="question-label">
                                                                Which 'other' concerns do you have? <br />
                                                                Provide a general explanation so the doctor can help.
                                                            </p>
                                                            <textarea name="interested_areas_other" class="form-control" spellcheck="false" id="interested_areas_other" ></textarea>
                                                        </div>
                                                        <span class="areaintrsterror"></span>  
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">Have you used NAD in the past?</p>
                                                            <div class="form-check">
                                                                <input name="use_nad_before[]" id="use_nad_before_never" class="form-check-input required-group" type="checkbox" value="never" />
                                                                <label class="intake-form-checkbox-list-label" for="use_nad_before_never">Never</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="use_nad_before[]" id="use_nad_before_nasal_spray" class="form-check-input required-group" type="checkbox" value="nasal_spray" />
                                                                <label class="intake-form-checkbox-list-label" for="use_nad_before_nasal_spray">Nasal spray</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="use_nad_before[]" id="use_nad_before_transdermal_patches" class="form-check-input required-group" type="checkbox" value="transdermal_patches" />
                                                                <label class="intake-form-checkbox-list-label" for="use_nad_before_transdermal_patches">Transdermal patches</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="use_nad_before[]" id="use_nad_before_intravenous" class="form-check-input required-group" type="checkbox" value="intravenous" />
                                                                <label class="intake-form-checkbox-list-label" for="use_nad_before_intravenous">IV (Intravenous)</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="use_nad_before[]" id="use_nad_before_intramuscular" class="form-check-input required-group" type="checkbox" value="intramuscular" />
                                                                <label class="intake-form-checkbox-list-label" for="use_nad_before_intramuscular">IM (Intramuscular)</label>
                                                            </div>
                                                        </div>
                                                        <span class="nadpasterror"></span>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">When was the last time you saw a primary care doctor?</p>
                                                            <select name="saw_doctor_last_time" class="form-control follow-up-input valid">
                                                                <option value=""></option>
                                                                <option value="less_than_one_year">Less than 1 year ago</option>
                                                                <option value="one_three_years">One to 3 years</option>
                                                                <option value="more_than_three_year">More than 3 years ago</option>
                                                            </select>
                                                            <span class="sawlasterror"></span>
                                                        </div>
                                                        <div class="question-container saw_doctor_last_time_acknowledge_div d-none mt-3 mb-3">
                                                            <p class="question-label">
                                                                Please acknowledge the following: <br />
                                                                There are limitations to telemedicine. We are not a replacement for primary care. We recommend that you establish a relationship with a primary care doctor. Please contact your insurance provider for
                                                                assistance in obtaining a physician in your area. You may also search using the following governmental database: https://findahealthcenter.hrsa.gov
                                                            </p>
                                                            <div class="form-check">
                                                                <input name="saw_doctor_last_time_acknowledge[]" id="saw_doctor_last_time_acknowledge_i_read" class="form-check-input required-group" type="checkbox" value="i_read" />
                                                                <label class="intake-form-checkbox-list-label" for="saw_doctor_last_time_acknowledge_i_read">I have read and acknowledge the above</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">
                                                                Please tell us about your kidneys: <br />
                                                                Select all that apply
                                                            </p>
                                                            <div class="form-check">
                                                                <input name="kidney_describe_apply[]" id="kidney_describe_apply_no_problem" class="form-check-input required-group" type="checkbox" value="no_problem" />
                                                                <label class="intake-form-checkbox-list-label" for="kidney_describe_apply_no_problem">I've NEVER had a problem with my kidneys or been told there is a problem with my kidney function/labs.</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="kidney_describe_apply[]" id="kidney_describe_apply_some_problem" class="form-check-input required-group" type="checkbox" value="some_problem" />
                                                                <label class="intake-form-checkbox-list-label" for="kidney_describe_apply_some_problem">I've been told there were some problems with my kidney labs</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="kidney_describe_apply[]" id="kidney_describe_apply_chronic_kidney_disease" class="form-check-input required-group" type="checkbox" value="chronic_kidney_disease" />
                                                                <label class="intake-form-checkbox-list-label" for="kidney_describe_apply_chronic_kidney_disease">I have known Chronic Kidney Disease</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="kidney_describe_apply[]" id="kidney_describe_apply_one_kidney_stone_past" class="form-check-input required-group" type="checkbox" value="one_kidney_stone_past" />
                                                                <label class="intake-form-checkbox-list-label" for="kidney_describe_apply_one_kidney_stone_past">I have had a kidney stone in the past</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="kidney_describe_apply[]" id="kidney_describe_apply_many_kidney_stone_past" class="form-check-input required-group" type="checkbox" value="many_kidney_stone_past" />
                                                                <label class="intake-form-checkbox-list-label" for="kidney_describe_apply_many_kidney_stone_past">I have had MANY kidney stones in the past</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="kidney_describe_apply[]" id="kidney_describe_apply_one_kidney" class="form-check-input required-group" type="checkbox" value="one_kidney" />
                                                                <label class="intake-form-checkbox-list-label" for="kidney_describe_apply_one_kidney">I have only ONE kidney</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="kidney_describe_apply[]" id="kidney_describe_apply_dialysis_on" class="form-check-input required-group" type="checkbox" value="dialysis_on" />
                                                                <label class="intake-form-checkbox-list-label" for="kidney_describe_apply_dialysis_on">I am on dialysis</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="kidney_describe_apply[]" id="kidney_describe_apply_other" class="form-check-input required-group" type="checkbox" value="other" />
                                                                <label class="intake-form-checkbox-list-label" for="kidney_describe_apply_other">Other kidney problems</label>
                                                            </div>
                                                            <span class="kidnyerror"></span>
                                                        </div>
                                                        <div class="question-container more_info_about_kidneys_div d-none mt-3 mb-3">
                                                            <p class="question-label">
                                                                Please make sure to tell the doctor as much as possible about your kidneys: <br />
                                                                Please include any lab values you may know of such as:
                                                            </p>
                                                            <div class="form-check">
                                                                <input name="more_info_about_kidneys[]" id="more_info_about_kidneys_creatinine" class="form-check-input required-group" type="checkbox" value="creatinine" />
                                                                <label class="intake-form-checkbox-list-label" for="more_info_about_kidneys_creatinine">Creatinine (Cr)</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="more_info_about_kidneys[]" id="more_info_about_kidneys_creatinine_clearance" class="form-check-input required-group" type="checkbox" value="creatinine_clearance" />
                                                                <label class="intake-form-checkbox-list-label" for="more_info_about_kidneys_creatinine_clearance">Creatinine Clearance (CrCl)</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="more_info_about_kidneys[]" id="more_info_about_kidneys_glomerular_filtration_rate" class="form-check-input required-group" type="checkbox" value="glomerular_filtration_rate" />
                                                                <label class="intake-form-checkbox-list-label" for="more_info_about_kidneys_glomerular_filtration_rate">Glomerular filtration rate (GFR)</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="more_info_about_kidneys[]" id="more_info_about_kidneys_describe" class="form-check-input required-group" type="checkbox" value="describe" />
                                                                <label class="intake-form-checkbox-list-label" for="more_info_about_kidneys_describe">Or simply describe more about your kidney problems</label>
                                                            </div>
                                                            <div class="question-container more_info_about_kidneys_describe_div d-none mt-3 mb-3">
                                                                <p class="question-label">Please describe</p>
                                                                <textarea name="more_info_about_kidneys_describe" id="more_info_about_kidneys_describe" class="form-control" spellcheck="false"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="question-container more_info_about_kidneys_labs_result_div d-none mt-3 mb-3">
                                                            <p class="question-label">
                                                                Do you have any labs that you can upload (now or later) to help your doctor? <br />
                                                                These labs need to have been performed within the last 365 days.
                                                            </p>
                                                            <select name="more_info_about_kidneys_labs_result" class="form-control follow-up-input valid" id="more_info_about_kidneys_labs_result">
                                                                <option value=""></option>
                                                                <option value="yes_upload">Yes, I can upload them right now</option>
                                                                <option value="yes_later">Yes, but I'll need to upload them later</option>
                                                                <option value="no">No, I don't. (Your doctor may not be able to prescribe for you).</option>
                                                            </select>
                                                        </div>
                                                        <div class="question-container more_info_about_kidneys_labs_result_img_div td11 d-none mt-1 mb-3">
                                                            <p class="question-label" style="text-align:center;">
                                                                Please upload a photo of your recent laboratory test.
                                                                <br />
                                                                <span class="hide-desktop mt-1"> <strong>Tip: </strong> If using a mobile device, click the button to access your Photo Library or use camera to take a photo. </span>
                                                                <br />
                                                                <strong>Accepted file types:</strong> JPG, PNG &amp; GIF
                                                            </p>
                                                            <input type="file" class="form-control d-none" id="more_info_about_kidneys_labs_result_img_id" name="more_info_about_kidneys_labs_result_img" accept=".jpg,.jpeg,.png,.gif" />
                                                        </div>
                                                        <div class="question-container more_info_about_kidneys_labs_result_img_div td22 d-none mt-1 mb-3">
                                                            <div class="clear">
                                                                <i class="fa fa-trash"></i>
                                                            </div>
                                                            <span class="invalid-feedback field-validation-error d-none mb-3" id="more_info_about_kidneys_labs_result_img_error"></span>
                                                            <div class="w-100 text-center">
                                                                <img id="previewHolder" class="img-fluid justify-content-center d-none" src="#" />
                                                            </div>
                                                            <label for="more_info_about_kidneys_labs_result_img_id" class="btn btn-sm btn-secondary upload mt-3 text-uppercase">
                                                                <span class="hide-mobile">
                                                                    <img class="icon" src="images/upload-icon.svg" alt="upload" />
                                                                    Choose a File to Upload
                                                                </span>
                                                                <span class="hide-desktop">
                                                                    <img class="icon" src="images/upload-icon.svg" alt="upload" />
                                                                    Choose or Take a Photo
                                                                </span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">
                                                                Do you have any problems with your liver? <br />
                                                                We want to make sure it is safe to prescribe you NAD+.
                                                            </p>
                                                            <select name="about_liver" class="form-control follow-up-input valid">
                                                                <option value=""></option>
                                                                <option value="no_liver_problem">I've never been told I have a problem with my liver.</option>
                                                                <option value="cirrhosis">I have a history of cirrhosis (alcoholic, autoimmune, or other)</option>
                                                                <option value="seeing_specialist">I am currently seeing a specialist about my liver.</option>
                                                                <option value="other">Other</option>
                                                            </select>
                                                        </div>
                                                        <span class="livererror"></span>
                                                        <div class="question-container about_liver_other_div d-none mt-3 mb-3">
                                                            <p class="question-label">Please tell the doctor about any liver problems you have had.</p>
                                                            <textarea name="about_liver_other" class="form-control" id="about_liver_other" spellcheck="false"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">Do you have any of the following medical problems?</p>
                                                            <div class="form-check">
                                                                <input name="medical_problems[]" id="medical_problems_heart_disease" class="form-check-input required-group" type="checkbox" value="heart_disease" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_heart_disease">Heart disease (arrythmias, coronary disease, pacemaker, CHF, heart valve problems)</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems[]" id="medical_problems_thyroid" class="form-check-input required-group" type="checkbox" value="thyroid" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_thyroid">Thyroid problems</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems[]" id="medical_problems_cancer" class="form-check-input required-group" type="checkbox" value="cancer" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_cancer">Cancer (active or previous)</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems[]" id="medical_problems_vascular_disease" class="form-check-input required-group" type="checkbox" value="vascular_disease" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_vascular_disease">Vascular disease (stroke, DVTs, pulmonary embolism)</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems[]" id="medical_problems_high_blood_pressure" class="form-check-input required-group" type="checkbox" value="high_blood_pressure" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_high_blood_pressure">Uncontrolled high blood pressure</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems[]" id="medical_problems_none" class="form-check-input required-group" type="checkbox" value="none" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_none">NONE of the above</label>
                                                            </div>
                                                            <span class="medproberror"></span>
                                                        </div>
                                                        <div class="question-container medical_problems_thyroid_div d-none mt-3 mb-3">
                                                            <p class="question-label">What problem do you have with your thyroid?</p>
                                                            <div class="form-check">
                                                                <input name="medical_problems_thyroid[]" id="medical_problems_thyroid_hypothyroidism" class="form-check-input required-group" type="checkbox" value="hypothyroidism" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_thyroid_hypothyroidism">Hypothyroidism</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems_thyroid[]" id="medical_problems_thyroid_hyperthyroidism" class="form-check-input required-group" type="checkbox" value="hyperthyroidism" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_thyroid_hyperthyroidism">Hyperthyroidism</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems_thyroid[]" id="medical_problems_thyroid_graves_disease" class="form-check-input required-group" type="checkbox" value="graves_disease" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_thyroid_graves_disease">Graves disease</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems_thyroid[]" id="medical_problems_thyroid_hashimotos_thyoriditis" class="form-check-input required-group" type="checkbox" value="hashimotos_thyoriditis" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_thyroid_hashimotos_thyoriditis">Hashimotos thyoriditis</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems_thyroid[]" id="medical_problems_thyroid_thyroid_nodule" class="form-check-input required-group" type="checkbox" value="thyroid_nodule" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_thyroid_thyroid_nodule">Thyroid nodule</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems_thyroid[]" id="medical_problems_thyroid_thyroid_cancer" class="form-check-input required-group" type="checkbox" value="thyroid_cancer" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_thyroid_thyroid_cancer">Thyroid Cancer</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input name="medical_problems_thyroid[]" id="medical_problems_thyroid_other" class="form-check-input required-group" type="checkbox" value="other" />
                                                                <label class="intake-form-checkbox-list-label" for="medical_problems_thyroid_other">Other thyroid condition</label>
                                                            </div>
                                                            <div class="question-container medical_problems_thyroid_other_div d-none mt-3 mb-3">
                                                                <p class="question-label">Please tell the doctor more about your thyroid problem:</p>
                                                                <textarea name="medical_problems_thyroid_other" class="form-control" id="medical_problems_thyroid_other" spellcheck="false"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group d-none" style="display: none;">
                                                        <div class="question-container">
                                                            <p class="question-label">
                                                                Do you feel comfortable giving yourself an injection with a very small insulin needle? <br />
                                                                You will be expected to do the following: <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;Clean your skin with an alcohol swab. <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;Draw up the correct amount of medication listed as instructed by the doctor. <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;Inject the medication into the muscle layer of your abdomen, thigh, or upper arm. <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;Dispose of the needle in a hard plastic container (ex: soda bottle).
                                                            </p>
                                                            <select name="comfortable_with_injection" class="form-control follow-up-input valid">
                                                                <option value=""></option>
                                                                <option value="yes">Yes, I can give myself an injection.</option>
                                                                <option value="learn_more">I'd like to learn more about how to give myself an injection.</option>
                                                                <option value="no">No, I don't feel comfortable giving myself an injection.</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">
                                                                Are you currently using any NAD precursors? <br />
                                                                These include: <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;NMN (nicotinamide mononucleotide) <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;Niacin <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;NR (nicotinamide riboside)
                                                            </p>
                                                            <select name="using_nad_precursors_currently" class="form-control follow-up-input valid">
                                                                <option value=""></option>
                                                                <option value="yes">Yes</option>
                                                                <option value="no">No</option>
                                                            </select>
                                                        </div>
                                                        <span class="nadprecursorserror"></span>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">Are you taking any medications?</p>
                                                            <select name="taking_medications" class="form-control follow-up-input valid">
                                                                <option value=""></option>
                                                                <option value="yes">Yes - Please list the names and dosages</option>
                                                                <option value="no">No - I affirm I'm not taking any medications</option>
                                                            </select>
                                                            <p class="question-label mt-3">Note: Many medications have interactions. Your doctor needs to know every medication that you take to help avoiding any harmful interactions.</p>
                                                            <span class="takemederror"></span>
                                                        </div>
                                                        <div class="question-container taking_medications_details_div d-none mt-3 mb-3">
                                                            <p class="question-label">Current Medications</p>
                                                            <textarea name="taking_medications_details" class="form-control" id="taking_medications_details" spellcheck="false"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">Do you have any allergies or intolerances?</p>
                                                            <select name="allergies" class="form-control follow-up-input valid">
                                                                <option value=""></option>
                                                                <option value="yes">Yes - Please list your allergies and any known reaction</option>
                                                                <option value="no">No - I affirm I have no known drug allergies</option>
                                                            </select>
                                                            <span class="alrgyerror"></span>
                                                        </div>
                                                        <div class="question-container allergies_details_div d-none mt-3 mb-3">
                                                            <p class="question-label">Allergies</p>
                                                            <textarea name="allergies_details" class="form-control" id="allergies_details" spellcheck="false"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group d-none" style="display: none;">
                                                        <div class="question-container">
                                                            <p class="question-label">
                                                                Consent to use NAD+: <br />
                                                                We want to ensure you know that NAD+ is NOT an FDA-approved treatment. There is scientific literature that hypothesizes that NAD+ treatment may have benefits including cellular metabolism, mitochondrial
                                                                function, and biological processes of aging. <a href="#" data-toggle="modal" data-target="#consentNadPopUpModal">See More</a> <br />
                                                                <br />
                                                                Please type your name to affirm you understand the above and would like to proceed with treatment, understanding that this treatment has not been evaluated formally by the US Food and Drug Administration.
                                                            </p>
                                                            <textarea name="consent_nad" class="form-control" spellcheck="false"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">
                                                                Here’s your first message to your doctor. Please introduce yourself and feel free to: <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;Ask any questions you have <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;List any medical problem you have which were not discussed above <br />
                                                                &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;Include anything else you would like the doctor to know.
                                                            </p>
                                                            <textarea name="first_message" class="form-control" id="first_message" spellcheck="false"></textarea>
                                                        </div> 
                                                    </div>
                                                    <span class="lastmsgerror"></span>
                                                </div>

                                                <div class="form-group">
                                                <label style="display:block;margin-bottom:8px;" for="uploadId"><strong>Please Upload Your ID:</strong>
                                                </label>
                                                    <input type="file" id="uploadId" name="uploadId" accept="image/*"> 
                                                    <div id="previewContainer"></div>
                                                    <span class="uploadIderror" style="color:red;"></span>
                                                </div>


<div class="form-group">
                                                        <div class="question-container">
                                                            <p class="question-label">
                                                                <strong>Consent (Informed Consent Statement):</strong><br>
                                                                Please read the following regarding safety information regarding this product. The products referenced—Glutathione, Metformin, and/or NAD+—are intended solely for lifestyle enhancement and are not approved by the U.S. Food and Drug Administration (FDA). This means that they have not undergone the FDA's rigorous evaluation process to verify their safety, effectiveness, or quality for treating or preventing any medical conditions. These products are not designed to diagnose, treat, cure, or prevent any disease, and individual results may vary.

                                                            </p>
                                                            <p class="question-label"><strong>Purpose of This Consent Form</strong><br>
                                                                The purpose of this consent form is to ensure that you understand:
                                                            </p>
                                                            <ul>
                                                                <li>The reasons for using these products</li>
                                                                <li> The potential benefits and risks</li>
                                                                <li>The monitoring plan</li>
                                                                <li>Your responsibilities during treatment</li>
                                                            </ul>
                                                            <p class="question-label">
                                                                <strong>Background Information</strong><br>
                                                                Nicotinamide Adenine Dinucleotide (NAD) and Glutathione are essential substances naturally found in your body that play critical roles in maintaining health and cellular function.
                                                            </p>
                                                            <ul>
                                                                <li><strong>NAD and Glutathione:</strong> Together, NAD and glutathione help to maintain cellular health, boost energy levels, and protect the body from potential harm.</li>
                                                                <li><strong>Metformin:</strong> Commonly used for managing diabetes, metformin has shown potential anti-aging benefits. It works by:
                                                                    <ul>
                                                                        <li>Improving cellular metabolism and reducing oxidative stress
                                                                        </li>
                                                                        <li>Enhancing insulin sensitivity, which helps lower blood sugar and reduces inflammation</li>
                                                                        <li>Activating AMPK (adenosine monophosphate-activated protein kinase), an enzyme involved in cellular energy regulation, promoting longevity and healthy aging
                                                                        </li>
                                                                    </ul>
                                                                </li>
                                                            </ul>
                                                            <p class="question-label">
                                                                <strong>Off-Label Use Notice</strong><br>
                                                                The use of these products for anti-aging purposes is considered off-label. While they may be legally prescribed, they are not FDA-approved for the treatment of disease and are intended solely for health and wellness purposes.

                                                            </p>
                                                            <p class="question-label">
                                                                <strong>Potential Benefits</strong><br>
                                                                The potential benefits of these therapies include:
                                                            </p>
                                                            <ul>
                                                                <li>Anti-aging effects</li>
                                                                <li>Improved cellular health and energy levels</li>
                                                                <li>Reduced risk of age-related diseases</li>
                                                            </ul>
                                                            <p class="question-label">
                                                                <strong>Potential Risks and Side Effects</strong><br>
                                                                While these products may offer health benefits, side effects may occur:
                                                            </p>
                                                            <ul>
                                                              
                                                                     <li style="list-style: none;"><strong>NAD Therapy:</strong></li>
                                                                        <li>Common side effects: nausea, headaches, fatigue, abdominal cramping, flushing, dizziness</li>
                                                                        <li>Injection site reactions: pain or swelling</li>
                                                                        <li>Less common: muscle cramps, anxiety, and sweating</li>
                                                                     <br>
                                                                    <li style="list-style: none;"><strong>Glutathione Therapy:</strong> </li>
                                                                        <li>Common side effects: gastrointestinal discomfort, headaches, skin reactions (e.g., rashes, itching)</li>
                                                                        <li>Rare but possible: allergic reactions, skin lightening</li>
                                                                    <br>
                                                                    
                                                                       <li style="list-style: none;"> <strong>Metformin:</strong></li>
                                                                        <li>Common side effects: gastrointestinal upset</li>
                                                                        <li>Rare but serious: lactic acidosis</li>
                                                                        <li>Long-term use may lead to vitamin B12 deficiency</li>
                                                                    
                                                                 </ul>    
                                                                    <p class="question-label">
                                                                        <strong>Monitoring Plan</strong><br>
                                                                        To ensure safety and effectiveness, regular monitoring will be required:
                                                                        <ul>
                                                                            <li>
                                                                                <b>Symptom Assessments:</b> Periodic evaluations to gauge improvement
                                                                            </li>
                                                                            <li>
                                                                                <b>Follow-Up Visits:</b> Opportunities to discuss progress, side effects, and potential treatment adjustments
                                                                            </li>
                                                                            <li>
                                                                                <b>Alternative Treatments:</b> Patients may discuss options such as lifestyle changes in exercise, diet, and stress management
                                                                            </li>
                                                                        </ul>
                                                                    </p>
                                                                    <p class="question-label">
                                                                        <strong>Patient Responsibilities</strong><br>
                                                                        As a patient, you are responsible for:
                                                                        <ul>
                                                                            <li>
                                                                                Attending all scheduled follow-up appointments
                                                                            </li>
                                                                            <li>Reporting any side effects or new symptoms</li>
                                                                            <li>Adhering to the prescribed dosage without making independent changes</li>
                                                                        </ul>
                                                                    </p>
                                                                     <p class="question-label">
                                                                         <strong>Patient Acknowledgment and Consent</strong><br>
                                                                         <ul>
                                                                             <li>
                                                                                 I have read and understood the information provided in this consent form.
                                                                             </li>
                                                                             <li>
                                                                                 I understand the potential risks and benefits of using this product and the off-label nature of this treatment.
                                                                             </li>
                                                                             <li>
                                                                                 I agree to adhere to the monitoring plan and to inform my healthcare provider of any side effects or concerns.
                                                                             </li>
                                                                         </ul>
                                                                     </p>     
                                                                     
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <p class="question-label">By selecting below, I voluntarily consent to the use of this product for the treatment of my symptoms.</p> 
                                                        <ul class="answerParentSelector1 multiple-options-list">
                                                            <radiogroup>
                                                                <li class="relative border-solid border-2 border-black hover:bg-blue-500 read_">
                                                                    <input class="qa-radio eachAnswer1 consent_gallbladder" name="consent_gallbladder" type="radio" value="I have read the above information, I understand the risks and would like to proceed" id="consent_gallbladder1">
                                                                    <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_gallbladder1">
                                                                        I have read the above information, I understand the risks and would like to proceed
                                                                    </label>
                                                                    
                                                                </li>
                                                                <li class="relative border-solid border-2 border-black hover:bg-blue-500 read_">
                                                                    <input class="qa-radio consent_gallbladder" name="consent_gallbladder" type="radio" value="I have read the above information and I do not wish to continue" id="consent_gallbladder2">
                                                                    <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="consent_gallbladder2">
                                                                        I have read the above information and I do not wish to continue
                                                                    </label>
                                                                    
                                                                </li>
                                                            </radiogroup>
                                                        </ul>
                                                        </ul>
                                                    <span class="consenterror" style="color:red;"></span>

                                                    </div>




                                                <div class="modal fade" id="consentNadPopUpModal" tabindex="-1" role="dialog" aria-labelledby="consentNadPopUpModal" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-body">
                                                                <p>
                                                                    <b>Side effects may include nausea, indigestion, diarrhea, abdominal cramping, agitation, and insomnia.</b><br />
                                                                    <br />
                                                                    <br />
                                                                    Literature supporting the benefits and risks can be found here: <br />
                                                                    <br />
                                                                    Radenkovic D, Reason, Verdin E. Clinical Evidence for Targeting NAD Therapeutically. Pharmaceuticals (Basel). 2020 Sep 15;13(9):247. doi: 10.3390/ph13090247. PMID: 32942582; PMCID: PMC7558103.<br />
                                                                    Xie, N., Zhang, L., Gao, W. et al. NAD+ metabolism: pathophysiologic mechanisms and therapeutic potential. Sig Transduct Target Ther 5, 227 (2020). https://doi.org/10.1038/s41392-020-00311-7<br />
                                                                    <br />
                                                                    <br />
                                                                    What FDA approval means:<br />
                                                                    <br />
                                                                    https://www.fda.gov/consumers/consumer-updates/it-really-fda-approved
                                                                </p>
                                                            </div>
                                                            <div class="modal-footer border-0 justify-content-center">
                                                                <button type="button" class="btn btn-primary btn-lg text-uppercase" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="float-right">
                                                    <button type="button" class="btn btn-primary btn-lg text-uppercase" id="nxtpageee">Continue</button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    <!-- State not allowed validation modal start -->
    <div class="modal fade"id="notAllowedStateModal"tabindex="-1"role="dialog"aria-labelledby="
                                                    notAllowedStateModal"aria-hidden="true">
        <div class="modal-dialog"role="document">
            <div class="modal-content">
                <button type="button"class="close"data-dismiss="modal"aria-label="Close"style="
                                                    position:absolute;right:17px;top:8px;z-index:999999;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body p-4">
                    <p>Unfortunately we are unable to ship NAD+ Injections to your state !</p>

                </div>
            </div>
        </div>
    </div>
    <!-- Smarty address validation modal start -->
    <div class="modal fade"id="addressValidationModal"tabindex="-1"role="dialog"aria-labelledby="
                                                    exampleModalLabel"aria-hidden="true">
        <div class="modal-dialog"role="document">
            <div class="modal-content">
                <button type="button"class="close"data-dismiss="modal"aria-label="Close"style="position:
                                                    absolute;right: 10px;top: 10px;z-index: 999999;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body add-valid-msg">Please check your billing address!</div>
            </div>
        </div>
    </div>
    <!-- The Modal -->
    <div class="modal address_ship"id="addressModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <button type="button"class="close"data-dismiss="modal">Close &times;</button>
                <!-- Modal body -->
                <div class="modal-body text-center">
                    <h4 class="modal-title">Verify Address</h4>
                    <p>We have found a similar address that may help the delivery of your order.</p>
                    <p class="text-danger">Please select one.</p>
                    <div class="added_n_address">
                        <h4>Suggested Address</h4>
                        <div class="added_n_address_card">
                            <div class="added_n_address_inn d-flex text-left align-items-center">
                                <div class="">
                                    <div class="check_radio">
                                        <input class="form-check-input m-0"type="radio"name="
                                                    select_address_from_modal"value="suggested"checked>
                                    </div>
                                </div>
                                <div class="suggested-address-div">Akshya Nagar 1st Block 1st Cross, <br>Rammurthy
                                    nagar, Bangalore-560016</div>
                            </div>
                            <button type="button"class="btn btn-secondary btn-block mt-3 ship_to_this_address">Ship
                                to this address</button>
                        </div>
                    </div>
                    <input type="hidden"name="address_type">
                    <input type="hidden"name="suggested_address1">
                    <input type="hidden"name="suggested_address2">
                    <input type="hidden"name="suggested_city">
                    <input type="hidden"name="suggested_state">
                    <input type="hidden"name="suggested_zip">
                    <div class="added_n_address added_n_address1 mt-4">
                        <h4> Address as Entered</h4>
                        <div class="added_n_address_card">
                            <div class="added_n_address_inn d-flex text-left align-items-center">
                                <div class="">
                                    <div class="check_radio">
                                        <input class="form-check-input m-0"type="radio"name="
                                                    select_address_from_modal"value="entered">
                                    </div>
                                </div>
                                <div class="shipping-addresss-div">Akshya Nagar 1st Block 1st Cross, <br>Rammurthy
                                    nagar, Bangalore-560016</div>
                            </div>
                        </div>
                        <button type="button"class="btn btn-light btn-block mt-3 ship_to_this_address">Ship to this
                            address</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
          const BASE_URL = "<?= $baseUrl ?>";
    </script>
    <!-- Smarty address validation modal end -->
    <!-- Footer -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- <script src="js/app.js"></script> -->
    <script src="js/nadHealthHistoryFormV1.js?v=<?php echo rand();?>"></script> 
    <script src="js/script.js?v=<?php echo rand();?>"></script>
    <script>
        document.getElementById('uploadId').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const previewDiv = document.getElementById('previewContainer');

            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                previewDiv.innerHTML = `<img src="${e.target.result}" alt="Uploaded Image" style="max-width: 100%; height: auto;">`;
                };
                reader.readAsDataURL(file);
            } else {
                previewDiv.innerHTML = "Please select a valid image file.";
            }
        });




        $(document).ready(function () {
            // Global object to store disqualified answers
            let disqualifiedAnswers = {};

            // Handle input changes
            $('input[type="radio"], input[type="checkbox"]').on('change', function () {
                let $input = $(this);
                let questionID = $input.closest('[data-question-id]').data('question-id'); // Assuming container has data-question-id
                let questionText = $input.closest('[data-question-id]').data('question-text'); // For readable logging
                let selectedVal = $input.val().trim();
                // Only for radio groups: remove other values
                if ($input.is(':radio')) {
                    delete disqualifiedAnswers[questionID];
                }
                // If this input has data-disqualify="1" and is checked, store it
                if ($input.is(':checked') && $input.data('disqualify') === 1) {
                    disqualifiedAnswers[questionID] = {
                        question: questionText,
                        answer: selectedVal
                    };
                } else if ($input.is(':radio') || ($input.is(':checkbox') && !$input.is(':checked'))) {
                    // Remove if no longer selected
                    delete disqualifiedAnswers[questionID];
                }
            });

            $('#GenderID').on('change', function () {
                var gender = $(this).val();
                if (gender === 'Female') {
                  $('.isPregnant').show();
                  $('.isUndertreatment').show(); 
                } else {
                  $('.isPregnant').hide();
                  $('.isUndertreatment').show(); 
                }
              });
            //............
            let uploadedFilePath = '';
            let Idfilepath = '';
            $('#more_info_about_kidneys_labs_result_img_id').off('change').on('change', function (event) {
                var file = event.target.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var base64Image = e.target.result;
                        //...
                        $.ajax({
                            url: 'upload_nad_lab_image.php',
                            type: 'POST',
                            data: { image: base64Image },
                            success: function (response) {
                                console.log(typeof response);
                                //let jsonResponse = JSON.parse(response);
                                let jsonResponse = response;
                                if (jsonResponse.status === "success") {
                                    console.log("Uploaded File Name:", jsonResponse.url);
                                    var filepath = '<?= $baseUrl ?>/' + jsonResponse.url;
                                    uploadedFilePath = '<?= $baseUrl ?>/' + jsonResponse.url;

                                } else {
                                    console.error("Upload Failed:", jsonResponse.message);
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error("Upload Error:", error);
                            }
                        });
                    };
                    reader.readAsDataURL(file);
                }
            });
            //...........
                

            $('#uploadId').off('change').on('change', function (event) {
                var file = event.target.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        var base64Image = e.target.result;
                        // Send Base64 image via AJAX
                        $.ajax({
                            url: 'upload_id_image.php',
                            type: 'POST',
                            data: { image: base64Image},
                            success: function (response) { console.log(typeof response);
                                let jsonResponse = response;
                                if (jsonResponse.status === "success") {
                                    console.log("Uploaded File Name:", jsonResponse.url);
                                    Idfilepath = '<?= $baseUrl ?>/'+jsonResponse.url;
                                } else {
                                    console.error("Upload Failed:", jsonResponse.message);
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error("AJAX Error:", error);
                            }
                        });
                    };
                    reader.readAsDataURL(file);
                }
            });

            function getSpecificOptionsMap(targetQuestions) {
            const questionContainers = document.querySelectorAll('.question-container');
            const result = {};

            questionContainers.forEach(container => {
                const questionLabel = container.querySelector('.question-label')?.innerText.trim().replace(/\s+/g, ' ');
                if (!questionLabel || !targetQuestions.includes(questionLabel)) return;

                const options = container.querySelectorAll('input[type="checkbox"], input[type="radio"]');
                const select = container.querySelector('select');

                let valuesMap = {};
                let isNumbered = false;

                if (options.length) {
                    options.forEach((opt, idx) => {
                        const label = container.querySelector(`label[for="${opt.id}"]`);
                        if (!label) return;
                        const labelText = label.innerText.trim();

                        const match = labelText.match(/^(\d+)[).\-]?\s*(.*)/);
                        if (match) {
                            isNumbered = true;
                            valuesMap[match[1]] = match[2];
                        } else {
                            valuesMap[idx] = labelText;
                        }
                    });

                    result[questionLabel] = isNumbered ? valuesMap : Object.values(valuesMap);

                } else if (select) {
                    const optionsArray = Array.from(select.options)
                        .filter(opt => opt.value.trim() !== "")
                        .map(opt => opt.text.trim());

                    result[questionLabel] = optionsArray;
                }
            });

            return result;
        }





            // Submit button click
           $(document).on('click', '#nxtpageee', function (event) {
            event.preventDefault();
            console.log(typeof disqualifiedAnswers);
            let hasError = false;

            // Clear all previous errors
            $(".heighterror, .weighterror, .areaintrsterror, .nadpasterror, .sawlasterror, .kidnyerror, .livererror, .medproberror, .nadprecursorserror, .takemederror, .alrgyerror, .lastmsgerror, .gendererror, .uploadIderror, .consenterror").html("");

            try {


                 const selectedQuestions = [
                    "Please indicate all the areas you are interested in:",
                    "Have you used NAD in the past?",
                    "When was the last time you saw a primary care doctor?",
                    "Please tell us about your kidneys:",
                    "Please make sure to tell the doctor as much as possible about your kidneys:",
                    "Do you have any labs that you can upload (now or later) to help your doctor? These labs need to have been performed within the last 365 days.",
                    "Do you have any problems with your liver? We want to make sure it is safe to prescribe you NAD+.",
                    "Do you have any of the following medical problems?"
                ];

                const alloptions = getSpecificOptionsMap(selectedQuestions);



                if (!$('#GenderID').val()) {
                    $(".gendererror").html("Please select your biological sex").css("color", "red");
                    console.log("Gender validation failed");
                    hasError = true;
                }

                if (!$('#GeneralIntakeQuestionnaire_Questions_1__Answer_Feet').val() ||
                    !$('#GeneralIntakeQuestionnaire_Questions_1__Answer_Inches').val()) {
                    $(".heighterror").html("Please enter your valid height").css("color", "red");
                    console.log("Height validation failed");
                    hasError = true;
                }

                if (!$('#GeneralIntakeQuestionnaire_Questions_2__Answer').val()) {
                    $(".weighterror").html("Please enter your valid weight").css("color", "red");
                     console.log("Weight validation failed");
                    hasError = true;
                }

                if ($('input[name="interested_areas[]"]:checked').length === 0) {
                    $(".areaintrsterror").html("Please select an option").css("color", "red");
                     console.log("area validation failed");
                    hasError = true;
                }

                if ($('input[name="use_nad_before[]"]:checked').length === 0) {
                    $(".nadpasterror").html("Please select an option").css("color", "red");
                    console.log("nappast validation failed");
                    hasError = true;
                }

               if (!$('select[name="saw_doctor_last_time"]').val()) {
                $(".sawlasterror").html("Please select an option").css("color", "red");
                console.log("sawlast validation failed");
                hasError = true;
                }

                if ($('input[name="kidney_describe_apply[]"]:checked').length === 0) {
                    $(".kidnyerror").html("Please select an option").css("color", "red");
                    console.log("kidney validation failed");
                    hasError = true;
                }

               if (!$('select[name="about_liver"]').val()) {
                    $(".livererror").html("Please select an option").css("color", "red");
                    console.log("liver validation failed");
                    hasError = true;
                }

                if ($('input[name="medical_problems[]"]:checked').length === 0) {
                    $(".medproberror").html("Please select an option").css("color", "red");
                    console.log("medprobe validation failed");
                    hasError = true;
                }


                 if (!$('select[name="using_nad_precursors_currently"]').val()) {
                    $(".nadprecursorserror").html("Please select an option").css("color", "red");
                    console.log("nadprecursor validation failed");
                    hasError = true;
                }


                 if (!$('select[name="taking_medications"]').val()) {
                    $(".takemederror").html("Please select an option").css("color", "red");
                    console.log("takemed validation failed");
                    hasError = true;
                }


                 if (!$('select[name="allergies"]').val()) {
                    $(".alrgyerror").html("Please select an option").css("color", "red");
                    console.log("alrgy validation failed");
                    hasError = true;
                }


                if (!$('#first_message').val()) {
                    $(".lastmsgerror").html("Please write an answer").css("color", "red");
                    console.log("lastmsg validation failed");
                    hasError = true;
                }

                if ($('#uploadId').get(0).files.length === 0) {
                    $(".uploadIderror").html("Please upload your ID").css("color", "red");
                    console.log("upload validation failed");
                    hasError = true;
                }

                if ($("input[name='consent_gallbladder']:checked").length === 0) {
                    $(".consenterror").html("Please select an option to proceed").css("color", "red");
                    console.log("consent validation failed");
                    hasError = true;
                }

                if (hasError) {
                    console.log("Validation failed");
                    return;
                }

                console.log("Validation passed. Proceeding with AJAX...");

                //..............
                         const genderID = document.getElementById("GenderID")?.value || "";
                        const pregnant = document.querySelector('input[name="pregnant_curnt[]"]:checked')?.value || "";
                        const cancer = document.querySelector('input[name="therapy_curnt[]"]:checked')?.value || "";

                        const height_feet = parseInt(document.getElementById("GeneralIntakeQuestionnaire_Questions_1__Answer_Feet")?.value || 0);
                        const height_inches = parseInt(document.getElementById("GeneralIntakeQuestionnaire_Questions_1__Answer_Inches")?.value || 0);
                        const current_height = (height_feet * 12) + height_inches;

                        const current_weight = parseFloat(document.getElementById("GeneralIntakeQuestionnaire_Questions_2__Answer")?.value || 0);
                        const medicationSelect = document.querySelector('select[name="taking_medications"]')?.value || "";

                        const interested_areas_arr = Array.from(document.querySelectorAll('input[name="interested_areas[]"]:checked')).map(el => el.value);
                        const otherIndex = interested_areas_arr.indexOf('other');

                        if (otherIndex !== -1) {
                            const otherInput = document.querySelector('textarea[name="interested_areas_other"]');
                            const otherText = otherInput?.value.trim();
                            if (otherText) {
                                interested_areas_arr[otherIndex] = otherText;
                            } else {
                                interested_areas_arr.splice(otherIndex, 1);
                            }
                        }
                        const interested_areas = interested_areas_arr.join(',');

                        const selectedNADArr = Array.from(document.querySelectorAll('input[name="use_nad_before[]"]:checked')).map(el => el.value);
                        const selectedNAD = selectedNADArr.join(',');

                        const selectedDoctorTime = document.querySelector('select[name="saw_doctor_last_time"]')?.value || "";

                        const selectedKidneyValuesArr = Array.from(document.querySelectorAll('input[name="kidney_describe_apply[]"]:checked')).map(el => el.value);
                        const selectedKidneyValues = selectedKidneyValuesArr.join(',');

                        const selectedKidneyMoreValuesArr = Array.from(document.querySelectorAll('input[name="more_info_about_kidneys[]"]:checked')).map(el => el.value);
                        const selectedKidneyMoreValues = selectedKidneyMoreValuesArr.join(',');

                        const selectedkidneyLab = document.querySelector('select[name="more_info_about_kidneys_labs_result"]')?.value || "";
                        const selectedMedicationVal = document.getElementById('taking_medications_details')?.value || "";
                        const selectedalergyVal = document.getElementById('allergies_details')?.value || "";
                        const selectedMessageVal = document.getElementById('first_message')?.value || "";

                        let selectedLiver = document.querySelector('select[name="about_liver"]')?.value || "";
                        let selectedLiverOther = "";

                        if (selectedLiver === 'other') {
                            selectedLiverOther = document.querySelector('textarea[name="about_liver_other"]')?.value.trim() || "";
                        }

                        const selectedMedicalProblemsArr = Array.from(document.querySelectorAll('input[name="medical_problems[]"]:checked')).map(el => el.value);
                        const selectedMedicalProblems = selectedMedicalProblemsArr.join(',');

                        const usingNadValue = document.querySelector('select[name="using_nad_precursors_currently"]')?.value || "";
                        const allergiesValue = document.querySelector('select[name="allergies"]')?.value || "";


                        console.log("genderID:",genderID);
                        console.log("selectedMedicationVal:",selectedMedicationVal);
                        console.log("selectedalergyVal:",selectedalergyVal);
                        console.log("selectedLiverOther:",selectedLiverOther);


                
                //................

                // Continue with the AJAX as before
                let getQuizData = JSON.parse(localStorage.getItem("quiz"));
                let urlParams = new URLSearchParams(window.location.search);
                let encodedData = urlParams.get("data");
                let decodedString = atob(decodeURIComponent(encodedData));
                let decodedParams = JSON.parse(decodedString);
                const imageInput = document.getElementById('uploadId');
                const imageFile = imageInput.files[0];
                const emailimg = decodedParams.email;
                if (!getQuizData) {
                    alert("No data found in localStorage.");
                    return;
                }
                //............
                if (Object.keys(disqualifiedAnswers).length > 0) {
                    console.log("disqualifiedAnswers:", disqualifiedAnswers);
                   // showCustomPopup();
                        $.ajax({
                            url: 'set_disqualified.php',
                            type: 'POST',
                            data: {
                                disqualifiedAnswers: JSON.stringify(disqualifiedAnswers),
                                email: decodedParams.email
                            },
                            success: function (response) {
                                console.log("Session set successfully:", response);
                                showCustomPopup();
                                let res = JSON.parse(response);
                                console.log(res);
                            }
                        });
                } else {
                    console.log("No disqualified answers.");
                }
                //............
                console.log("Idfilepath: ",Idfilepath);

                        var dataToSend = {
                            firstName: decodedParams.firstName,
                            lastName: decodedParams.lastName,
                            email: decodedParams.email,
                            phone: decodedParams.phone,
                            shippingAddress1: decodedParams.shippingAddress1,
                            shippingCity: decodedParams.shippingCity,
                            shippingState: decodedParams.shippingState,
                            shippingZip: decodedParams.shippingZip,
                            customerId: decodedParams.customerId,
                            status: decodedParams.status,
                            role: decodedParams.role,
                            orderid: decodedParams.orderid,
                            items: decodedParams.items,
                            sourcedata: decodedParams.sourcedata,
                            sex: $('#GenderID').val(),
                            feet: $('#GeneralIntakeQuestionnaire_Questions_1__Answer_Feet').val(),
                            inches: $('#GeneralIntakeQuestionnaire_Questions_1__Answer_Inches').val(),
                            weight: $('#GeneralIntakeQuestionnaire_Questions_2__Answer').val(),
                            quizObj: getQuizData,
                            uploadedFilePath: uploadedFilePath,
                            Idfilepath: Idfilepath,
                            genderID: genderID,
                            pregnant: pregnant,
                            cancer: cancer,
                            current_height: current_height,
                            current_weight: current_weight,
                            medicationSelect: medicationSelect,
                            interested_areas: interested_areas,
                            alloptions: alloptions,
                            selectedNAD: selectedNAD,
                            selectedDoctorTime: selectedDoctorTime,
                            selectedKidneyValues: selectedKidneyValues,
                            selectedLiver: selectedLiver,
                            selectedMedicalProblems: selectedMedicalProblems,
                            usingNadValue: usingNadValue,
                            allergiesValue: allergiesValue,
                            selectedKidneyMoreValues: selectedKidneyMoreValues,
                            selectedkidneyLab: selectedkidneyLab,
                            selectedMedicationVal: selectedMedicationVal,
                            selectedalergyVal: selectedalergyVal,
                            selectedMessageVal: selectedMessageVal,
                            selectedLiverOther: selectedLiverOther
                        };

                        // Check if any field is empty or undefined
                        let missingFields = [];
                        Object.entries(dataToSend).forEach(([key, value]) => {
                            if (value === undefined || value === null || value === '') {
                                missingFields.push(key);
                            }
                        });
                        $.ajax({
                                url: "save_nad_quiz_data.php",
                                type: "POST",
                                data: dataToSend,
                                beforeSend: function () {
                                    console.log("before send");
                                },
                                success: function (response) {
                                    console.log("DB save response:", response);
                                    window.location.href = "/profile-new.php";
                                },
                                error: function (jqXHR, textStatus, errorThrown) {
                                    console.error("AJAX Error:", textStatus, errorThrown);
                                }
                            });

                        // if (missingFields.length > 0) {
                        //     console.warn("Missing or empty fields:", missingFields);
                        //     alert("Please fill all required fields: " + missingFields.join(", "));
                        // } else {
                            
                        // }


            } catch (error) {
                console.error("Validation error:", error);
            }
           });
        });
    </script>

</body>

</html>