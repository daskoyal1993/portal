    $('.box .overlay').on('click').off('click');
    
    if($('#femaleMsg').length > 0){
        let biological_sex_val = $('[name="biological_sex"]:checked').val();
        if(biological_sex_val == 'female'){
            $('#femaleMsg').collapse('show');
            $('#stepped-form').find('[type="submit"]').attr('disabled', true);
            $('.next-step-btn').attr('disabled', true);
        } else {
            $('.next-step-btn').attr('disabled', false);
            $('#stepped-form').find('[type="submit"]').removeAttr('disabled');
            $('#femaleMsg').collapse('hide');
        }
    }
    $('.allow-only-alphabets').on("keyup", function () {
        var value = $(this).val();
        var regex_cell = /[^[a-zA-Z ]]*/gi;
        var new_value = value.replace(regex_cell, '');
        $(this).val(new_value);
    });
    //...index...
    let tempQuizObj = localStorage.getItem("quiz") ? JSON.parse(localStorage.getItem("quiz")) : {};
    //.....
    $('a.animatedscroll').on('click', function(e) {
        e.preventDefault(); // prevent the hash from appearing in the URL
        $('html, body').animate({
            scrollTop: $('#mainproduct').offset().top
        }, 600); // adjust duration as needed
    });
    //.......
    // var url_to_redirect = '';
    // let nexturl = $('#nxtpage').attr('href');
    // console.log("nexturl:",nexturl);
            $('[data-click="questions"]').on('click', function(){
                        var camID= $(this).attr('data-cam');
                        var priceVal= $(this).attr('data-price');
                        var prdctImg= $(this).attr('data-image');
                        
                        localStorage.setItem('camID',camID);
                        localStorage.setItem('priceVal',priceVal); 
                        localStorage.setItem('prdctImg',prdctImg);
                        $('.med_pop').addClass('active');
                        $('.med_body').css({'display':'none'});
                        $('#htt_navigation').css({'display':'none'});
                        $('#new_footer').css({'display':'none'});
                        $('#new_copyrights').css({'display':'none'});
                        $('body').addClass('activebody');
                        url_to_redirect = $(this).data('href');
            });
            $('.back_step').on('click', function(){ 
                if($('#step1').is(':visible')){
                    $('.med_pop').removeClass('active');
                    $('.med_body').css({'display':'block'});
                    $('#htt_navigation').css({'display':'block'});
                    $('#new_footer').css({'display':'block'});
                    $('#new_copyrights').css({'display':'block'});
                    $('body').removeClass('activebody');
                }else if($('#step2').is(':visible')){
                    $('#step2,#step3').css({'display':'none'});
                    $('#step1,.header_top_fixed').css({'display':'block'});
                    $('#progressvalue1').css({'width':'40%'});
                }
            });
            
            function handleHealthConcernChange() {
                $('input[name="health_concern"]').parent().removeClass('active');

                const selectedInput = $('input[name="health_concern"]:checked');
                if (selectedInput.length) {
                    selectedInput.parent().addClass('active');
                    let q1val = selectedInput.val();
                    if (!tempQuizObj.q1) tempQuizObj.q1 = {};
                    tempQuizObj.q1 = {
                        "As you age, what is your main health concern?": q1val,
                    };
                    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                }

                $('#step1,#step3').css({'display':'none'});
                $('#step2,.header_top_fixed').css({'display':'block'});
                $('#progressvalue1').css({'width':'80%'});
            }

            // On input change
            //$('input[name="health_concern"]').on('change', function(){
            $('input[name="health_concern"]').on('click', function () {
                console.log("clicked");
                handleHealthConcernChange();
            });

            //$('input[name="interested_with_nad"]').on('change', function(){
            $('input[name="interested_with_nad"]').on('click', function(){
                $('input[name="interested_with_nad"]').parent().removeClass('active');
                if($(this).is(':checked')){
                    $(this).parent().addClass('active');
                    let q2val = $(this).val();
                    if (!tempQuizObj.q2) tempQuizObj.q2 = {}; 
                    tempQuizObj.q2 = {
                        "interested in with NAD": q2val,
                    };
                    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));

                }
                $('#step1,#step2,.header_top_fixed').css({'display':'none'});
                $('#step3').css({'display':'block'});
                $('.med_pop').addClass('med_popstep3v1');
                setTimeout(() => {
                    // window.location.href = url_to_redirect;
                    setTimeout(() => { 
                        console.log("working");
                        

                    }, 1000);
                }, 3000);
            });
    //....health-history page...
    //....Feet value...
    $('#nextacunt').on('click', function(){
       // window.location.href = nexturl;
    });
//.........Gender..
    $('select[name="GenderID"]').on('change', function() {
    // if ($(this).val() !== "") {
    //                 $(".sawlasterror").html(""); 
    //             }

    let selectedValue = $(this).val();
    if (!tempQuizObj.q15) tempQuizObj.q15 = {};
    tempQuizObj.q15 = {
        'Biological Sex at Birth': selectedValue
    };
    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
});
$('input[name="pregnant_curnt[]"]').on('change', function () {
    var selectedValue = $('input[name="pregnant_curnt[]"]:checked').val();
    if (!tempQuizObj.q16) tempQuizObj.q16 = {};
    tempQuizObj.q16 = {
        'Are you currently pregnant, breastfeeding or planning to become pregnant?': selectedValue
    };
    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));

});
$('input[name="therapy_curnt[]"]').on('change', function () {
    var selectedValue = $('input[name="therapy_curnt[]"]:checked').val();
    if (!tempQuizObj.q17) tempQuizObj.q17 = {};
    tempQuizObj.q17 = {
        'Are you currently undergoing treatment for cancer, including chemotherapy or radiation therapy?': selectedValue
    };
    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));

});

var hrightdata = {};

$(document).on('input', '#GeneralIntakeQuestionnaire_Questions_1__Answer_Feet', function () {
   var secndqstn = 'What is your height?';
   var secndqstnfeet = $(this).val();
   //hrightdata.push(secndqstnfeet);
   hrightdata["feet"] = secndqstnfeet;
   if (!tempQuizObj.q3) tempQuizObj.q3 = {};
   tempQuizObj.q3 = {
      [secndqstn]: hrightdata,
   }
   localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
});

//....Inches value...
$(document).on('input', '#GeneralIntakeQuestionnaire_Questions_1__Answer_Inches', function () {
   var secndqstninches = $(this).val();
   hrightdata["inch"] = secndqstninches;
   var secndqstn = 'What is your height?';
   //var finalhight =

      tempQuizObj.q3 = {
         [secndqstn]: hrightdata,
      }
   localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
});
//....weight in pound...
$(document).on('input', '#GeneralIntakeQuestionnaire_Questions_2__Answer', function () {
   var thrdweightans = $(this).val();
   let thrdweightqstn = 'weight in pounds';
   if (!tempQuizObj.q4) tempQuizObj.q4 = {};
    tempQuizObj.q4 = {
      [thrdweightqstn]: thrdweightans + ' pound',
    }
   localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
});
//....Q5/Please indicate all the areas you are interested in:...
$('input[name="interested_areas[]"]').on('change', function() {
    var selectedCount = $('input[name="interested_areas[]"]:checked').length;

    if (selectedCount === 1) {
        $('.areaintrsterror').html("");
    } 
    let value = $(this).val();
    let isChecked = $(this).is(':checked');
    handleInterestArea(value, isChecked);
});
//....q5...
function handleInterestArea(value, isChecked) {  
    console.log("Selected Value:", value);
    console.log("Checked:", isChecked);

    var fourthqstn = 'Areas you are interest';
    var texttargetID = "interested_areas_other";

    if (!tempQuizObj.q5) {
        tempQuizObj.q5 = {};
    }
    if (!tempQuizObj.q5[fourthqstn]) {
        tempQuizObj.q5[fourthqstn] = [];  // Initialize as array
    }

    if (value.trim() !== "" && isChecked) { 
        if (value == "other") {
            // Handle 'other' field separately
            $(document).off("keyup", `#${texttargetID}`).on("keyup", `#${texttargetID}`, function (event) {
                var textareaValue = event.target.value.trim();
                var subquestionLabelText = 'Which other concerns do you have';

                if (textareaValue !== "") {
                    tempQuizObj.q5[subquestionLabelText] = textareaValue;
                } else {
                    delete tempQuizObj.q5[subquestionLabelText];
                }
                localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                console.log("Saved to localStorage (other):", tempQuizObj.q5);
            });
        }

        // Push value if not already in array
        if (!tempQuizObj.q5[fourthqstn].includes(value)) {
            tempQuizObj.q5[fourthqstn].push(value);
        }
    } else {
        // Remove unchecked value from the array
        tempQuizObj.q5[fourthqstn] = tempQuizObj.q5[fourthqstn].filter(item => item !== value);

        // If array becomes empty, delete q5
        if (tempQuizObj.q5[fourthqstn].length === 0) {
            delete tempQuizObj.q5;
        }
    }

    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
    console.log("Saved to localStorage:", tempQuizObj.q5);
}

//....q6..Have you used NAD in the past...
$('input[name="use_nad_before[]"]').on('change', function() {
    //...
    var selectedCount = $('input[name="use_nad_before[]"]:checked').length;
                
                if (selectedCount > 0) {
                    $('.nadpasterror').html(""); // Clear error message only if at least one checkbox is checked
                }
    let q6value = $(this).val();
    let isq6Checked = $(this).is(':checked');
    let questionText = 'Have you used NAD in the past?';

    // Make sure tempQuizObj.q6 and tempQuizObj.q6[questionText] are properly initialized
    if (!tempQuizObj.q6) {
        tempQuizObj.q6 = {};
    }
    if (!Array.isArray(tempQuizObj.q6[questionText])) {
        tempQuizObj.q6[questionText] = [];
    }

    if (q6value.trim() !== "" && isq6Checked) {
        // Add value if not already in array
        if (!tempQuizObj.q6[questionText].includes(q6value)) {
            tempQuizObj.q6[questionText].push(q6value);
        }
    } else {
        // Remove unchecked value
        tempQuizObj.q6[questionText] = tempQuizObj.q6[questionText].filter(item => item !== q6value);

        // If array becomes empty, delete q6
        if (tempQuizObj.q6[questionText].length === 0) {
            delete tempQuizObj.q6;
        }
    }

    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
    console.log("Saved q6 to localStorage:", tempQuizObj.q6);
});

//...........
$('select[name="saw_doctor_last_time"]').on('change', function() {
    if ($(this).val() !== "") {
                    $(".sawlasterror").html(""); 
                }

    let selectedValue = $(this).val();
    console.log("Selected value:", selectedValue);
    if (!tempQuizObj.q7) tempQuizObj.q7 = {};
    tempQuizObj.q7 = {
        'When did you last see a doctor?': selectedValue
    };
    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
});
//...Please tell us about your kidneys....


$('input[name="kidney_describe_apply[]"]').on('change', function() { 
    var selectedCount = $('input[name="kidney_describe_apply[]"]:checked').length;
    console.log("kid errer ",selectedCount);
                if (selectedCount === 1) { console.log("blank");
                    $('.kidnyerror').html("");
                } 

    let q8value = $(this).val();
    let q8isChecked = $(this).is(':checked');
    handleKidneyArea(q8value, q8isChecked);
});

function handleKidneyArea(value, isChecked) {
    let questionText = 'Please describe your kidney condition';

    if (!tempQuizObj.q8) {
        tempQuizObj.q8 = {};
    }
    if (!Array.isArray(tempQuizObj.q8[questionText])) {
        tempQuizObj.q8[questionText] = [];
    }

    if (value.trim() !== "" && isChecked) {
        console.log("in q value");
        // Add value if not already in array
        if (!tempQuizObj.q8[questionText].includes(value)) {
            tempQuizObj.q8[questionText].push(value);

            if (value !== 'no_problem') {
                console.log("value no problem");
                // Now also handle more_info_about_kidneys[]
                $('input[name="more_info_about_kidneys[]"]').on('change', function() {
                    let moreValue = $(this).val();
                    let moreChecked = $(this).is(':checked');
                    handleKidneyMore(moreValue, moreChecked);
                });
            }
            //..
            let uploadedFilePath = '';
            //...any labs that you can upload....
                $('select[name="more_info_about_kidneys_labs_result"]').on('change', function() {
                    console.log("on change");
                    let selectedValue = $(this).val();
                    console.log("Selected upload value:", selectedValue);
                    if (!tempQuizObj.q82) tempQuizObj.q82 = {};
                    
                    tempQuizObj.q82['Lab consent'] = selectedValue;
                    localStorage.setItem('quiz', JSON.stringify(tempQuizObj)); 
                    //...
                    if(selectedValue == 'yes_upload'){
                           $('#more_info_about_kidneys_labs_result_img_id').on('change', function (event) {
                                var file = event.target.files[0];
                                if (file) {
                                    var reader = new FileReader();
                                    reader.onload = function (e) {
                                        var base64Image = e.target.result;
                                        $.ajax({
                                            url: 'upload_lab_image.php',
                                            type: 'POST',
                                            data: { image: base64Image },
                                            success: function (response) {
                                                console.log(typeof response);
                                                //let jsonResponse = JSON.parse(response);
                                                let jsonResponse = response;
                                                if (jsonResponse.status === "success") {
                                                    
                                                    var filepath = BASE_URL+'/' + jsonResponse.url;
                                                    uploadedFilePath = BASE_URL+'/' + jsonResponse.url;
                                                    if (!tempQuizObj.q83) tempQuizObj.q83 = {};
                                                    tempQuizObj.q83['Lab Result Image'] = uploadedFilePath;
                                                    console.log("uploadedFilePath:", uploadedFilePath);
                                                    localStorage.setItem('quiz', JSON.stringify(tempQuizObj));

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
                    } else {
                        delete tempQuizObj.q83;
                        localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                    }
                    
                });
        }
    } else {
        // Remove value if checkbox is unchecked
        tempQuizObj.q8[questionText] = tempQuizObj.q8[questionText].filter(item => item !== value);

        // If array becomes empty, delete q8
        if (tempQuizObj.q8[questionText].length === 0) {
            delete tempQuizObj.q8;
        }
    }

    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
    console.log("Saved q8 to localStorage:", tempQuizObj.q8);
}

function handleKidneyMore(value, isChecked) {
    let moreQuestionText = 'More info about kidney condition';

    if (!tempQuizObj.q81) {
        tempQuizObj.q81 = {};
    }
    if (!Array.isArray(tempQuizObj.q81[moreQuestionText])) {
        tempQuizObj.q81[moreQuestionText] = [];
    }

    if (value.trim() !== "" && isChecked) {
        if (!tempQuizObj.q81[moreQuestionText].includes(value)) {
            tempQuizObj.q81[moreQuestionText].push(value);
            console.log("valueother: ",value);
            //....other and describe..
            if (value == 'describe') {
                if (!tempQuizObj.q84) {
                    tempQuizObj.q84 = {};
                }
                var texttargetID ='more_info_about_kidneys_describe';
                $(document).off("keyup", `#${texttargetID}`).on("keyup", `#${texttargetID}`, function (event) {
                    var textareaValue = event.target.value.trim();
                    console.log("textareaValue: ",textareaValue);
                    var subquestionLabelText = 'Describe kidney problem';

                    if (textareaValue !== "") {
                        tempQuizObj.q84[subquestionLabelText] = textareaValue;
                    } else {
                        delete tempQuizObj.q84[subquestionLabelText];
                    }
                    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                    console.log("Saved to localStorage (other):", tempQuizObj.q84);
                });
            }
        }
    } else {
        tempQuizObj.q81[moreQuestionText] = tempQuizObj.q81[moreQuestionText].filter(item => item !== value);
        //console.log("other q81", value);
        if(value == 'describe'){
           delete tempQuizObj.q84;
        }
        if (tempQuizObj.q81[moreQuestionText].length === 0) {
            delete tempQuizObj.q81;
        }
    }

    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
    console.log("Saved q81 to localStorage:", tempQuizObj.q81);
}
//........q9...Do you have any problems with your liver?....
$('select[name="about_liver"]').on('change', function() {
    if ($(this).val() !== "") {
                    $(".livererror").html(""); 
                }
    console.log("about liver");
    let liverSValue = $(this).val();
    if (!tempQuizObj.q9) tempQuizObj.q9 = {};
    tempQuizObj.q9['any problems with your liver'] = liverSValue;
    localStorage.setItem('quiz', JSON.stringify(tempQuizObj)); 
    if(liverSValue == 'other') {
           if (!tempQuizObj.q9other) tempQuizObj.q9other = {};
            var texttargetID ='about_liver_other';
                $(document).off("keyup", `#${texttargetID}`).on("keyup", `#${texttargetID}`, function (event) {
                    var textareaValue = event.target.value.trim();
                    console.log("textareaValue: ",textareaValue);
                    var subquestionLabelText = 'Other liver problems';

                    if (textareaValue !== "") {
                        tempQuizObj.q9other[subquestionLabelText] = textareaValue;
                    } else {
                        delete tempQuizObj.q9other[subquestionLabelText];
                    }
                    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                    console.log("Saved to localStorage (other):", tempQuizObj.q9other);
                });
    }
});
//....q10....
$('input[name="medical_problems[]"]').on('change', function() {
    var selectedCount = $('input[name="medical_problems[]"]:checked').length;
                if (selectedCount === 1) {
                    $('.medproberror').html("");
                } 

    let q8value = $(this).val();
    let q8isChecked = $(this).is(':checked');
    medicalProblem(q8value, q8isChecked);
});
function medicalProblem(value, isChecked) {
    let questionText = 'Please describe your medical problems';
    if (!tempQuizObj.q10) {
        tempQuizObj.q10 = {};
    }
    if (!Array.isArray(tempQuizObj.q10[questionText])) {
        tempQuizObj.q10[questionText] = [];
    }
    if (value.trim() !== "" && isChecked) {
        if (!tempQuizObj.q10[questionText].includes(value)) {
            tempQuizObj.q10[questionText].push(value);
            //...
            if(value == 'thyroid') {
                    $('input[name="medical_problems_thyroid[]"]').on('change', function() {
                        let thryvalue = $(this).val();
                        let thryChecked = $(this).is(':checked');
                        medicalthyroid(thryvalue, thryChecked);
                    });
            } else {

            }
        }
    } else {
        tempQuizObj.q10[questionText] = tempQuizObj.q10[questionText].filter(item => item !== value);
        if (tempQuizObj.q10[questionText].length === 0) {
            delete tempQuizObj.q10;
        }
    }

    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
    console.log("Saved q10 to localStorage:", tempQuizObj.q10);
}
//..
function medicalthyroid(value, isChecked){
    let questionText = 'Please describe your thyroid problems';
    if (!tempQuizObj.q101) {
        tempQuizObj.q101 = {};
    }
    if (!Array.isArray(tempQuizObj.q101[questionText])) {
        tempQuizObj.q101[questionText] = [];
    }

    if (value.trim() !== "" && isChecked) {
        if (!tempQuizObj.q101[questionText].includes(value)) {
            tempQuizObj.q101[questionText].push(value);
            if(value == 'other'){
                if (!tempQuizObj.q102) {
                    tempQuizObj.q102 = {};
                }
                var texttargetID ='medical_problems_thyroid_other';
                $(document).off("keyup", `#${texttargetID}`).on("keyup", `#${texttargetID}`, function (event) {
                    var textareaValue = event.target.value.trim();
                    console.log("textareaValue: ",textareaValue);
                    var subquestionLabelText = 'Describe thyroid problem';

                    if (textareaValue !== "") {
                        tempQuizObj.q102[subquestionLabelText] = textareaValue;
                    } else {
                        delete tempQuizObj.q102[subquestionLabelText];
                    }
                    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                });
            }
        }
    } else {
        // Remove value if checkbox is unchecked
        if(value=='other') {
            delete tempQuizObj.q102;
        }
        tempQuizObj.q101[questionText] = tempQuizObj.q101[questionText].filter(item => item !== value);

        // If array becomes empty, delete q10thyr
        if (tempQuizObj.q101[questionText].length === 0) {
            delete tempQuizObj.q101;
        }
    }

    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
    console.log("Saved q10thyr to localStorage:", tempQuizObj.q10thyr);
}
//....q11....
$('select[name="using_nad_precursors_currently"]').on('change', function() {
    if ($(this).val() !== "") {
                    $(".nadprecursorserror").html(""); 
                }

    let selectednadValue = $(this).val();
    console.log("selectednadValue:", selectednadValue);
    if (!tempQuizObj.q11) tempQuizObj.q11 = {};
    tempQuizObj.q11 = {
        'currently using any NAD precursors?': selectednadValue
    };
    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
});
//....q12....
$('select[name="taking_medications"]').on('change', function() {
    if ($(this).val() !== "") {
                    $(".takemederror").html(""); 
                }

    let selectedmediValue = $(this).val();
    console.log("selectedmediValue:", selectedmediValue);
    if (!tempQuizObj.q12) tempQuizObj.q12 = {};
    tempQuizObj.q12 = {
        'taking any medications?': selectedmediValue
    };
    if(selectedmediValue== 'yes'){
                if (!tempQuizObj.q121) {
                    tempQuizObj.q121 = {};
                }
                var texttargetID ='taking_medications_details';
                $(document).off("keyup", `#${texttargetID}`).on("keyup", `#${texttargetID}`, function (event) {
                    var textareaValue = event.target.value.trim();
                    console.log("textareaValue: ",textareaValue);
                    var subquestionLabelText = 'Describe Allergies';

                    if (textareaValue !== "") {
                        tempQuizObj.q121[subquestionLabelText] = textareaValue;
                    } else {
                        delete tempQuizObj.q121[subquestionLabelText];
                    }
                    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                });
    } else {
        delete tempQuizObj.q121;
    }
    //....
    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
});
//....q13....
$('select[name="allergies"]').on('change', function() {
    if ($(this).val() !== "") {
                    $(".alrgyerror").html(""); 
                }
    let selectedalrgyValue = $(this).val();
    console.log("selectedalrgyValue:", selectedalrgyValue);
    if (!tempQuizObj.q13) tempQuizObj.q13 = {};
    tempQuizObj.q13 = {
        'have any allergies or intolerances?': selectedalrgyValue
    };
    if(selectedalrgyValue== 'yes'){
                if (!tempQuizObj.q131) {
                    tempQuizObj.q131 = {};
                }
                var texttargetID ='allergies_details';
                $(document).off("keyup", `#${texttargetID}`).on("keyup", `#${texttargetID}`, function (event) {
                    var textareaValue = event.target.value.trim();
                    console.log("textareaValue: ",textareaValue);
                    var subquestionLabelText = 'Describe Allergies';

                    if (textareaValue !== "") {
                        tempQuizObj.q131[subquestionLabelText] = textareaValue;
                    } else {
                        delete tempQuizObj.q131[subquestionLabelText];
                    }
                    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                });
    } else {
        delete tempQuizObj.q131;
    }
    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
});
//....q14..first_message
if (!tempQuizObj.q14) tempQuizObj.q14 = {};

                var texttargetID ='first_message';
                $(document).off("keyup", `#${texttargetID}`).on("keyup", `#${texttargetID}`, function (event) {
                    var textareaValue = event.target.value.trim();
                    console.log("textareaValue: ",textareaValue);
                    var subquestionLabelText = 'Describe first message to your doctor';

                    if (textareaValue !== "") {
                        tempQuizObj.q14[subquestionLabelText] = textareaValue;
                    } else {
                        delete tempQuizObj.q14[subquestionLabelText];
                    }
                    localStorage.setItem("quiz", JSON.stringify(tempQuizObj));
                });

//...........


