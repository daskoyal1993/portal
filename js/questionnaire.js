let quizData = localStorage.getItem('quiz');
let quizObj = JSON.parse(quizData);
//...height..
var height = quizObj.q3["What is your height?"];
var feet = height.feet;
var inch = height.inch;
document.getElementById("GeneralIntakeQuestionnaire_Questions_1__Answer_Feet").value = feet;
document.getElementById("GeneralIntakeQuestionnaire_Questions_1__Answer_Inches").value = inch;
//....Weight..
var weight = quizObj.q4["weight in pounds"];
var numericWeight = parseInt(weight); // Extracts 220 from "220 pound"

document.getElementById("GeneralIntakeQuestionnaire_Questions_2__Answer").value = numericWeight;
//.....areainterest...
var areainterest = quizObj.q5["Areas you are interest"];
var otherConcern = quizObj.q5["Which other concerns do you have"];

// Set all regular checkboxes
document.querySelectorAll('input[name="interested_areas[]"]').forEach(function(checkbox) {
    checkbox.disabled = true;
});
document.getElementsByName("interested_areas[]").forEach(function(checkbox) {
  if (areainterest.includes(checkbox.value)) {
    checkbox.checked = true;
  }
});

// Handle "other" checkbox
if (areainterest.includes("other")) {
  // Wait for the DOM to be fully loaded and ready
  document.addEventListener("DOMContentLoaded", function() {
    if (otherConcern) {
      var otherTextarea = document.getElementById("interested_areas_otherrr");
      
      if (otherTextarea) {
        //console.log("Found Textarea");
        // Set the value directly, not using setAttribute
        otherTextarea.value = otherConcern;
        otherTextarea.disabled = true;

        // Make the parent div visible by removing the 'd-none' class
        var otherDiv = document.querySelector('.interested_areas_other_div');
        if (otherDiv) {
          otherDiv.classList.remove('d-none', 'interested_areas_other_div');
        }
      } else {
        //console.error("Textarea not found!");
      }
    }
  });
}
//...NAD in the past...
var naspasr = quizObj.q6["Have you used NAD in the past?"];
document.querySelectorAll('input[name="use_nad_before[]"]').forEach(function(checkbox) {
    checkbox.disabled = true;
});
document.getElementsByName("use_nad_before[]").forEach(function(checkbox) {
  if (naspasr.includes(checkbox.value)) {
    checkbox.checked = true;
  }
});
//....When did you last see a doctor?..
var lastSawDoc = quizObj.q7['When did you last see a doctor?'];
var selectElement = document.querySelector('select[name="saw_doctor_last_time"]');
if (selectElement) {
  selectElement.value = lastSawDoc;
  selectElement.disabled = true;
  console.log("Select value set and disabled:", selectElement.value);
} else {
  console.error('Select element not found!');
}
//...kidneys...
var lastSawDoc = quizObj.q8['Please describe your kidney condition'];
document.querySelectorAll('input[name="kidney_describe_apply[]"]').forEach(function(checkbox) {
    checkbox.disabled = true;
});
document.getElementsByName("kidney_describe_apply[]").forEach(function(checkbox) {
  if (lastSawDoc.includes(checkbox.value)) {
    checkbox.checked = true;
    if(checkbox.value != 'no_problem'){ 
            document.querySelector('.more_info_about_kidneys_div').classList.remove('d-none');
            var q8more = quizObj.q8more['More info about kidney condition'];
            if(q8more) {
                document.querySelectorAll('input[name="more_info_about_kidneys[]"]').forEach(function(checkbox) {
                    checkbox.disabled = true;
                });
                //...
                document.getElementsByName("more_info_about_kidneys[]").forEach(function(checkbox) {
                if (q8more.includes(checkbox.value)) {
                     checkbox.checked = true;
                     if(checkbox.value == 'describe') {
                           document.addEventListener("DOMContentLoaded", function() {
                            var otherdesTextarea = document.getElementById("more_info_about_kidneys_describeee");
                                
                                if (otherdesTextarea) {
                                    // Set thevalue directly, not using setAttribute
                                    otherdesTextarea.value = otherConcern;
                                    otherdesTextarea.disabled = true;
                                    var otherdesDiv = document.querySelector('.more_info_about_kidneys_describe_div');
                                    if (otherdesDiv) {
                                    otherdesDiv.classList.remove('d-none');
                                    }
                                } else {
                                    //console.error("Textarea not found!");
                                }
                                
                            });
                     }
                }
                });
                //....consent part where image uploads...
                var q8labconsent = quizObj.q8labconsent['Lab consent'];
                document.querySelector('.more_info_about_kidneys_labs_result_div').classList.remove('d-none');
                //...
                var selectElementlab = document.querySelector('select[name="more_info_about_kidneys_labs_result"]');
                if (selectElementlab) {
                  selectElementlab.value = q8labconsent;
                  selectElementlab.disabled = true;
                  //console.log("Select value set and disabled:", selectElementlab.value);
                  if(selectElementlab.value == 'yes_upload') {
                    var q8lanupload = quizObj.q8lanupload['Lab Result Image'];
                    document.querySelector('.tdtdt').classList.remove('d-none');
                    document.querySelector('.more_info_about_kidneys_labs_result_img_div').classList.remove('d-none');
                    document.getElementById('previewHolder').classList.remove('d-none');
                    document.getElementById('previewHolder').src = q8lanupload;
                    $("#more_info_about_kidneys_labs_result_img_id").hide();
                  }
                } else {
                  console.error('Select element not found!');
                }
            }
    }
  }
});
//...liver problem...
var liverPRob = quizObj.q9['any problems with your liver'];
var selectElementliver = document.querySelector('select[name="about_liver"]');
if (selectElementliver) {
  selectElementliver.value = liverPRob;
  selectElementliver.disabled = true;
  //console.log("Select value set and disabled:", selectElement.value);
  if(selectElementliver.value == 'other') {
      document.querySelector('.about_liver_other_div').classList.remove('d-none');
      document.addEventListener("DOMContentLoaded", function() {
          var q9other = quizObj.q9other['Other liver problems'];
        var otherTextarealiver = document.getElementById("about_liver_other");
        
        if (otherTextarealiver) {
            otherTextarealiver.value = q9other;
            otherTextarealiver.disabled = true;

        } else {
            //console.error("Textarea not found!");
        }
      
    });
  }
} else {
  //console.error('Select element not found!');
}
//...medical problems...
var q10 = quizObj.q10['Please describe your medical problems'];
document.querySelectorAll('input[name="medical_problems[]"]').forEach(function(checkbox) {
    checkbox.disabled = true;
});
document.getElementsByName("medical_problems[]").forEach(function(checkbox) {
  if (q10.includes(checkbox.value)) {
    checkbox.checked = true;
    if(checkbox.value =='thyroid') {
           document.querySelector('.medical_problems_thyroid_div').classList.remove('d-none');
            var q10thyr = quizObj.q10thyr['Please describe your thyroid problems'];
            document.querySelectorAll('input[name="medical_problems_thyroid[]"]').forEach(function(checkbox) {
                checkbox.disabled = true;
            });
            //...
            document.getElementsByName("medical_problems_thyroid[]").forEach(function(checkbox) {
                if (q10thyr.includes(checkbox.value)) {
                   checkbox.checked = true;
                   if(checkbox.value == 'other') {
                       document.querySelector('.medical_problems_thyroid_other_div').classList.remove('d-none');
                       document.addEventListener("DOMContentLoaded", function() {
                            var otherthy = document.getElementById("medical_problems_thyroid_otherrrr");
                                var q10thyrother = quizObj.q10thyrother['Describe thyroid problem'];
                                if (otherthy) {
                                    // Set thevalue directly, not using setAttribute
                                    otherthy.value = q10thyrother;
                                    otherthy.disabled = true;
                                    
                                } else {
                                    //console.error("Textarea not found!");
                                }
                                
                            });
                   }
                }
            });
    }
  }
});
//....currently using any NAD precursors?..
var q11 = quizObj.q11['currently using any NAD precursors?'];
var selectElementq11 = document.querySelector('select[name="using_nad_precursors_currently"]');
if (selectElementq11) {
  selectElementq11.value = q11;
  selectElementq11.disabled = true;
  //console.log("Select value set and disabled:", selectElement.value);
} else {
  console.error('Select element not found!');
}
//....taking any medications?..
var q12 = quizObj.q12['taking any medications?'];
var selectElementq12 = document.querySelector('select[name="taking_medications"]');
if (selectElementq12) {
  selectElementq12.value = q12;
  selectElementq12.disabled = true;
  //console.log("Select value set and disabled:", selectElement.value);
  if(selectElementq12.value == 'yes') {

       document.querySelector('.taking_medications_details_div').classList.remove('d-none');
                       document.addEventListener("DOMContentLoaded", function() {
                            var otherthymed = document.getElementById("taking_medications_details");
                                var q12medic = quizObj.q12medic['Describe Allergies'];
                                if (otherthymed) {
                                    // Set thevalue directly, not using setAttribute
                                    otherthymed.value = q12medic;
                                    otherthymed.disabled = true;
                                    
                                } else {
                                    //console.error("Textarea not found!");
                                }
                                
                            });

  }
} else {
  //console.error('Select element not found!');
}
//...
var q13 = quizObj.q13['have any allergies or intolerances?'];
var selectElementq13 = document.querySelector('select[name="allergies"]');
if (selectElementq13) {
  selectElementq13.value = q13;
  selectElementq13.disabled = true;
  //console.log("Select value set and disabled:", selectElement.value);
  if(selectElementq13.value == 'yes') {

       document.querySelector('.allergies_details_div').classList.remove('d-none');
                       document.addEventListener("DOMContentLoaded", function() {
                            var otherthymed = document.getElementById("allergies_details");
                                var q13alergy = quizObj.q13alergy['Describe Allergies'];
                                if (otherthymed) {
                                    // Set thevalue directly, not using setAttribute
                                    otherthymed.value = q13alergy;
                                    otherthymed.disabled = true;
                                    
                                } else {
                                    //console.error("Textarea not found!");
                                }
                                
                            });

  }
} else {
  //console.error('Select element not found!');
}
//...
var q14 = quizObj.q14['Describe first message to your doctor'];
document.addEventListener("DOMContentLoaded", function() {
                            var otherthymed = document.getElementById("first_message");
                                if (otherthymed) {
                                    // Set thevalue directly, not using setAttribute
                                    otherthymed.value = q14;
                                    otherthymed.disabled = true;
                                    
                                } else {
                                    //console.error("Textarea not found!");
                                }
                                
                            });

//.......



