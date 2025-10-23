var totalPage = 22;
let quizObject = localStorage.getItem("quiz") ? JSON.parse(localStorage.getItem("quiz")): {};
let allergic_following = [];
let following_medications = [];
let past_medical_conditions = [];

function updateDisqualifyAnswers(question, answer, condition) {
    let disqualifyAnswers = JSON.parse(localStorage.getItem("disqualifyAnswers")) || [];

    // Remove any existing entry for this question
    disqualifyAnswers = disqualifyAnswers.filter(entry => entry.question !== question);

    if (condition) {
        disqualifyAnswers.push({ question, answer });
    }

    localStorage.setItem("disqualifyAnswers", JSON.stringify(disqualifyAnswers));
}



function validateRadioGroup(fieldName, errorMessage) {
    if ($(`input[name='${fieldName}']:checked`).length === 0) {
        $(`#${fieldName}_error`).text(errorMessage);
       // $(`input[name='${fieldName}']`).first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
       // $(`input[name='${fieldName}']`).addClass("error-required");
        return false;
    }
    return true;
}
function handleFormUpdate(element) {
      let fieldName = element.attr("name"); // Get field name
    let fieldValue;
    // Handle checkboxes separately since they use `prop("checked")`
    if (element.is(":checkbox")) {
        fieldValue = element.prop("checked") ? element.val() : "unchecked";
    }
    // Handle radio buttons by getting the selected value
    else if (element.is(":radio")) {
        fieldValue = $(`input[name="${fieldName}"]:checked`).val();
    }
    // For other fields (text, textarea, select, number, etc.)
    else {
        fieldValue = element.val();
    }
    // ✅ Debugging Output
    console.log(`Field Updated: ${fieldName}, Value: ${fieldValue}`);
    if (!fieldName) {
        console.error("❌ ERROR: Field Name is undefined! Check input's name attribute.");
        return;
    }
      let quizObject = localStorage.getItem("quiz") ? JSON.parse(localStorage.getItem("quiz")): {};
  switch (fieldName) {
    case "gender":
        //console.log("Executing gender case"); // Debugging
      var gender = $("input[name='gender']:checked").val();
      if(gender != undefined && gender !=''){
        if (!quizObject.q1) quizObject.q1 = {};
        quizObject.q1['What was your sex assigned at birth?'] = gender;
        localStorage.setItem("quiz",JSON.stringify(quizObject));
        if(gender =='male'){
            //console.log('Male it is');
          $(".quizForm2, .quizForm3").hide();
        }
        else if(gender =='female'){
          $(".quizForm2, .quizForm3").show();
          validateRadioGroup("breastfeeding", "Please select an option.");
        }
        //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "breastfeeding":
        //console.log("Executing breastfeeding case"); // Debugging
      var breastfeeding = $("input[name='breastfeeding']:checked").val();
      if(breastfeeding != undefined && breastfeeding != ''){
        if(breastfeeding =='Yes'){
          updateDisqualifyAnswers("Are you currently pregnant, breastfeeding or planning to become pregnant?", breastfeeding, true);
          showSnackbar("It Looks like you may not qualify");
          return;
        }
        else if(breastfeeding =='No'){
         disqualificationMessageShown = false;
         $(".quizForm3").show();
        }
        if (!quizObject.q2) quizObject.q2 = {};
        quizObject.q2['Are you currently pregnant, breastfeeding or planning to become pregnant?'] = breastfeeding;
        localStorage.setItem("quiz",JSON.stringify(quizObject));
        //nextPage(currentStep);
      }
      else{
        ////showSnackbar("All fields are required");
      }
      break;
    case "consent_pregnancy":
      var consent_pregnancy = $("input[name='consent_pregnancy']:checked").val();
      if(consent_pregnancy != undefined && consent_pregnancy != ''){
         if(consent_pregnancy =='I have read the above information and I do not wish to continue'){
          updateDisqualifyAnswers("Consent (pregnancy)", consent_pregnancy, true);
            showSnackbar("It Looks like you may not qualify");
            return;
          }
          else if(consent_pregnancy =='I acknowledge that I have read and understood the above information'){
                    disqualificationMessageShown = false;
          }
          if (!quizObject.q3) quizObject.q3 = {};
          quizObject.q3['Consent (pregnancy)'] = consent_pregnancy;
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          //nextPage(currentStep);
      }
      else{
        ////showSnackbar("All fields are required");
      }
      break;
    case "heightfeet":
    case "heightinch":
    //   if(quizObject && quizObject.q4 && quizObject.q4['Height'] != '' && quizObject.q4['Weight'] != ''){
     let heightFeet = $("input[name='heightfeet']").val().trim();
    let heightInch = $("input[name='heightinch']").val().trim();
    let weight = $("input[name='weight']").val().trim();
    if (heightFeet !== "" && heightInch !== "" && weight !== "") {
          triggerCalculateBMI();
        // if (quizObject.q4['bmi'] <= 27) {
        //   showSnackbar("Your BMI is " + quizObject.q4['bmi'] +".Our doctors can only prescribe if your BMI is over 27.");
        //    return
        // }
        // setPreviousPage(currentStep);
        // currentStep =  currentStep + 1;
        // nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "consent_bmi":
      var consent_bmi = $("input[name='consent_bmi']:checked").val();
      if(consent_bmi != undefined && consent_bmi != ''){
          if(consent_bmi =='I have read the above information and I do not wish to continue'){
            updateDisqualifyAnswers("Consent (BMI)", consent_bmi, true);
            showSnackbar("It Looks like you may not qualify");
            return;
          }
               else if(consent_bmi =='I acknowledge that I have read and understood the above information'){
                    disqualificationMessageShown = false;
          }
          if (!quizObject.q5) quizObject.q5 = {};
          quizObject.q5['Consent (BMI)'] = consent_bmi;
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
        $("input[name='past_medical_conditions']").on("change", function () {
          let value = $(this).val();
          if (value === "None of the above" && $(this).is(":checked")) {
            // Uncheck all others
            $("input[name='past_medical_conditions']").not(this).prop("checked", false);
          } else if ($(this).is(":checked")) {
            // If another is checked, uncheck "None of the above"
            $("input[name='past_medical_conditions'][value='None of the above']").prop("checked", false);
          }
        });
          //   case "past_medical_conditions":
          // var past_medical_conditions = $("input[name='past_medical_conditions']:checked")
          //                                 .map(function() { return $(this).val(); })
          //                                 .get();
          // if (past_medical_conditions != undefined && past_medical_conditions.length > 0) {
          //   // If "None of the above" is selected, override any other selections and hide forms.
          //   if (past_medical_conditions.includes('None of the above')) {
          //     $(".quizForm7, .quizForm8").hide();
          //     disqualificationMessageShown = false;
          //     if (!quizObject.q6) quizObject.q6 = {};
          //     quizObject.q6['Please check all current or past medical conditions'] = ['None of the above'];
          //     localStorage.setItem("quiz", JSON.stringify(quizObject));
          //     return;  // Stop further processing.
          //   }
          //   if (past_medical_conditions.some(condition => [
          //         'Gastroparesis (Paralysis of your intestines)', 'Triglycerides over 600 at any point',
          //         'Pancreatic cancer', 'Pancreatitis', 'Type 1 Diabetes', 'Hypoglycemia (low blood sugar)',
          //         'Insulin-dependent diabetes', 'Thyroid cancer', 'Family history of thyroid cancer',
          //         'Personal or family history of Multiple Endocrine Neoplasia (MEN-2) syndrome',
          //         'Anorexia or bulimia', 'Current symptomatic gallstones'
          //       ].includes(condition))) {
          //         updateDisqualifyAnswers("Please check all current or past medical conditions", past_medical_conditions.join(", "), true);
          //     showSnackbar("It Looks like you may not qualify");
          //     return;
          //   }
          //   else if (past_medical_conditions.some(condition => [
          //         'Gallbladder disease or past removal of your gallbladder'
          //       ].includes(condition))) {
          //     $(".quizForm7, .quizForm8").show();
          //     disqualificationMessageShown = false;
          //     // currentStep =  currentStep + 1;
          //   }
          //   else if (past_medical_conditions.some(condition => [
          //         'Hypertension (high blood pressure)', 'Dyslipidemia (high cholesterol or triglycerides)',
          //         'Sleep apnea', 'Osteoarthritis', 'Mobility issues which are impacted by body weight',
          //         'Gastroesophageal reflux disease (GERD) related to body weight',
          //         'Polycystic Ovary Syndrome with insulin resistance',
          //         'Liver disease or conditions that affect the liver such as non-alcoholic fatty liver disease (NAFLD)',
          //         'Heart disease or conditions that affect the heart', 'Metabolic Syndrome',
          //         'Chronic Kidney Disease Stage 3 or greater', 'Syndrome of Inappropriate Antidiuretic hormone',
          //         'Hypothyroidism, Hyperthyroidism, or Thyroid Issues', 'Prediabetes', 'Type 2 Diabetes'
          //       ].includes(condition))) {
          //     $(".quizForm7").hide();
          //     disqualificationMessageShown = false;
          //     $(".quizForm8").show();
          //     // currentStep =  currentStep + 2;
          //   }
          //   // Save the quiz results for other cases.
          //   if (!quizObject.q6) quizObject.q6 = {};
          //   quizObject.q6['Please check all current or past medical conditions'] = past_medical_conditions;
          //   localStorage.setItem("quiz", JSON.stringify(quizObject));
          //   // nextPage(currentStep);
          // }
          // else {
          //   //showSnackbar("All fields are required");
          // }
          // break;

           case "past_medical_conditions":
   past_medical_conditions = $("input[name='past_medical_conditions']:checked")
      .map(function () {
         return $(this).val();
      })
      .get();

   if (past_medical_conditions && past_medical_conditions.length > 0) {
      // If "None of the above" is selected
      if (past_medical_conditions.includes('None of the above')) {
         $(".quizForm7, .quizForm8").hide();
         disqualificationMessageShown = false;
         if (!quizObject.q6) quizObject.q6 = {};
         quizObject.q6['Please check all current or past medical conditions'] = ['None of the above'];
         localStorage.setItem("quiz", JSON.stringify(quizObject));
         return;
      }

       const disqualifyList = [
         "Gastroparesis (Paralysis of your intestines)", "Triglycerides over 600 at any point",
         "Pancreatic cancer", "Pancreatitis", "Type 1 Diabetes", "Hypoglycemia (low blood sugar)",
         "Insulin-dependent diabetes", "Thyroid cancer", "Family history of thyroid cancer",
         "Personal or family history of Multiple Endocrine Neoplasia (MEN-2) syndrome",
         "Anorexia or bulimia", "Current symptomatic gallstones"
      ];

      if (past_medical_conditions.some(condition => disqualifyList.includes(condition))) {
         disqualificationMessageShown = true; // ✅ Ensure submit handler knows they are disqualified
         console.log(disqualificationMessageShown);
         updateDisqualifyAnswers("Please check all current or past medical conditions", past_medical_conditions.join(", "), true);
          showSnackbar("It Looks like you may not qualify");
        // return;
      }

      if (past_medical_conditions.includes('Gallbladder disease or past removal of your gallbladder')) {
         $(".quizForm7, .quizForm8").show();
         disqualificationMessageShown = false;
      } else if (past_medical_conditions.some(condition => [
         'Hypertension (high blood pressure)', 'Dyslipidemia (high cholesterol or triglycerides)',
         'Sleep apnea', 'Osteoarthritis', 'Mobility issues which are impacted by body weight',
         'Gastroesophageal reflux disease (GERD) related to body weight',
         'Polycystic Ovary Syndrome with insulin resistance',
         'Liver disease or conditions that affect the liver such as non-alcoholic fatty liver disease (NAFLD)',
         'Heart disease or conditions that affect the heart', 'Metabolic Syndrome',
         'Chronic Kidney Disease Stage 3 or greater', 'Syndrome of Inappropriate Antidiuretic hormone',
         'Hypothyroidism, Hyperthyroidism, or Thyroid Issues', 'Prediabetes', 'Type 2 Diabetes'
      ].includes(condition))) {
         $(".quizForm7").hide();
         $(".quizForm8").show();
         disqualificationMessageShown = false;
      }

      if (!quizObject.q6) quizObject.q6 = {};
      quizObject.q6['Please check all current or past medical conditions'] = past_medical_conditions;
      localStorage.setItem("quiz", JSON.stringify(quizObject));
   }
   break;
    case "consent_gallbladder":
      var consent_gallbladder = $("input[name='consent_gallbladder']:checked").val();
      if(consent_gallbladder != undefined && consent_gallbladder != ''){
          if(consent_gallbladder =='I have read the above information and I do not wish to continue'){
        disqualificationMessageShown = true;
        updateDisqualifyAnswers("Consent (Gallbladder)", consent_gallbladder, true);
            showSnackbar("It Looks like you may not qualify");
            return;
          }
            else if(consent_gallbladder =='I acknowledge that I acknowledge that I have read and understood the above information and wish to continue'){
                    disqualificationMessageShown = false;
          }
          if (!quizObject.q7) quizObject.q7 = {};
          quizObject.q7['Consent (gallbladder)'] = consent_gallbladder;
          localStorage.setItem("quiz",JSON.stringify(quizObject));
         //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "about_selectedmedical_condition":
      var about_selectedmedical_condition = $("textarea[name='about_selectedmedical_condition']").val();
      if(about_selectedmedical_condition != undefined && about_selectedmedical_condition != ''){
          if (!quizObject.q8) quizObject.q8 = {};
          quizObject.q8['Please tell us more about your medical condition(s) that you selected'] = about_selectedmedical_condition;
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          //setPreviousPage(currentStep);
          //currentStep =  currentStep + 1;
          //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "medicalConditions":
    case "selfReportedMeds":
    case "allergies":
      var medicalConditions = $("textarea[name='medicalConditions']").val();
      var selfReportedMeds = $("textarea[name='selfReportedMeds']").val();
      var allergies = $("textarea[name='allergies']").val();
      if(medicalConditions != undefined && selfReportedMeds != undefined && allergies != undefined && medicalConditions != '' && selfReportedMeds != '' && allergies != ''){
          if (!quizObject.q9) quizObject.q9 = {};
          quizObject.q9['Please identify all your current medical conditions'] = medicalConditions;
          quizObject.q9['Please list all your current medications including dosages'] = selfReportedMeds;
          quizObject.q9['Please list all of your known allergies dosages'] = allergies;
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          //setPreviousPage(currentStep);
          //currentStep =  currentStep + 1;
          //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "gastric_bypass_past_6_months":
      var gastric_bypass_past_6_months = $("input[name='gastric_bypass_past_6_months']:checked").val();
      if(gastric_bypass_past_6_months != undefined && gastric_bypass_past_6_months != ''){
          if(gastric_bypass_past_6_months =='Yes'){
            updateDisqualifyAnswers("Gastric Bypass in Past 6 Months", gastric_bypass_past_6_months, true);
            showSnackbar("It Looks like you may not qualify");
            return;
          }
           else if(gastric_bypass_past_6_months =='No'){
             disqualificationMessageShown = false;
           }
          if (!quizObject.q10) quizObject.q10 = {};
          quizObject.q10['Have you had a gastric bypass in the past 6 months?'] = gastric_bypass_past_6_months;
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    // case "allergic_following":
    //   var allergic_following = $("input[name='allergic_following']:checked").map(function() { return $(this).val();}).get();
    //   if (allergic_following != undefined && allergic_following.length > 0) {
    //       if(allergic_following.some(condition => ['Ozempic (Semaglutide)', 'Mounjaro (Tirzepatide)', 'Wegovy (Semaglutide)', 'Zepbound (Tirzepatide)', 'Saxenda (Liraglutide)', 'Trulicity (dulaglutide)'].includes(condition))){
    //         updateDisqualifyAnswers("Are you allergic to any of the following?", allergic_following.join(", "), true);
    //         showSnackbar("It Looks like you may not qualify");
    //         return;
    //       }
    //        else if(allergic_following.some(condition => ['None of the above'])){
    //         disqualificationMessageShown = false;
    //           if (!quizObject.q11) quizObject.q11 = {};
    //       quizObject.q11['Are you allergic to any of the following?'] = allergic_following;
    //        }
    //       if (!quizObject.q11) quizObject.q11 = {};
    //       quizObject.q11['Are you allergic to any of the following?'] = allergic_following;
    //       localStorage.setItem("quiz",JSON.stringify(quizObject));
    //       //nextPage(currentStep);
    //   }
    //   else{
    //     //showSnackbar("All fields are required");
    //   }
    //   break;

 case "allergic_following":
         allergic_following = $("input[name='allergic_following']:checked").map(function () {
            return $(this).val();
         }).get();

         if (allergic_following && allergic_following.length > 0) {
            const disqualifyingAllergies = [
               'Ozempic (Semaglutide)', 'Mounjaro (Tirzepatide)', 'Wegovy (Semaglutide)',
               'Zepbound (Tirzepatide)', 'Saxenda (Liraglutide)', 'Trulicity (dulaglutide)'
            ];

            if (allergic_following.some(condition => disqualifyingAllergies.includes(condition))) {
               updateDisqualifyAnswers("Are you allergic to any of the following?", allergic_following.join(", "), true);
               showSnackbar("It Looks like you may not qualify");
               return;
            }

            // Save in quizObject if needed for localStorage
            if (!quizObject.q11) quizObject.q11 = {};
            quizObject.q11['Are you allergic to any of the following?'] = allergic_following;

            localStorage.setItem("quiz", JSON.stringify(quizObject));
         }
         break;

//     case "following_medications":
    
//  var following_medications = $("input[name='following_medications']:checked").map(function() { return $(this).val();}).get();

//       if (following_medications != undefined && following_medications.length > 0) {

//           if(following_medications.some(condition => ['Insulin', 'Glimepiride (Amaryl)', 'Meglitinides such as repaglinide or nateglinide', 'Glipizide (Glucotrol and Glucotrol XL)', 'Glyburide (Micronase, Glynase, and Diabeta)', 'Sitagliptin', 'Saxagliptin', 'Linagliptin', 'Alogliptin'].includes(condition))){

//             showSnackbar("It Looks like you may not qualify");

//             return;

//           }

//            else if(following_medications.includes('No')){

//             disqualificationMessageShown = false;
//               if (!quizObject.q12) quizObject.q12 = {};

//           quizObject.q12['Do you take any of the following medications?'] = following_medications;

//            }

//           if (!quizObject.q12) quizObject.q12 = {};

//           quizObject.q12['Do you take any of the following medications?'] = following_medications;

//           localStorage.setItem("quiz",JSON.stringify(quizObject));

//           //nextPage(currentStep);

//       }

//       else{
//         //showSnackbar("All fields are required");
//       }
//       break;

 case "following_medications":
   following_medications = $("input[name='following_medications']:checked").map(function () {
      return $(this).val();
   }).get();

   if (following_medications && following_medications.length > 0) {
      const disqualifyingMeds = [
         'Insulin', 'Glimepiride (Amaryl)', 'Meglitinides such as repaglinide or nateglinide',
         'Glipizide (Glucotrol and Glucotrol XL)', 'Glyburide (Micronase, Glynase, and Diabeta)',
         'Sitagliptin', 'Saxagliptin', 'Linagliptin', 'Alogliptin'
      ];

      if (following_medications.some(med => disqualifyingMeds.includes(med))) {
         updateDisqualifyAnswers("Do you take any of the following medications?", following_medications.join(", "), true);
         showSnackbar("It Looks like you may not qualify");
         return;
      }

      disqualificationMessageShown = false;
      if (!quizObject.q12) quizObject.q12 = {};
      quizObject.q12['Do you take any of the following medications?'] = following_medications;

      localStorage.setItem("quiz", JSON.stringify(quizObject));
   }
   break;
    // case 13:
    //   var currently_following_medications = $("input[name='currently_following_medications']:checked").val();
    //   if(currently_following_medications != undefined && currently_following_medications != ''){
    //       if(['Semaglutide (Ozempic, Wegovy, Rybelsus)', 'Tirzepatide (Zepbound, Mounjaro)'].includes(currently_following_medications)){
    //         setPreviousPage(currentStep);
    //         currentStep =  currentStep + 1;
    //       }
    //       else if(currently_following_medications =='None of these'){
    //         setPreviousPage(currentStep);
    //         currentStep =  currentStep + 3;
    //       }
    //       if (!quizObject.q13) quizObject.q13 = {};
    //       quizObject.q13['Are you currently, or have you in the past two months, taken any of the following medications?'] = currently_following_medications;
    //       localStorage.setItem("quiz",JSON.stringify(quizObject));
    //       nextPage(currentStep);
    //   }
    //   else{
    //     //showSnackbar("All fields are required");
    //   }
    //   break;
    case "currently_following_medications":
      var currently_following_medications = $("input[name='currently_following_medications']:checked").val();
      var bmi = parseFloat(quizObject.q4?.['bmi']); // Retrieve stored BMI value
      if(currently_following_medications != undefined && currently_following_medications != ''){
          if (['Semaglutide (Ozempic, Wegovy, Rybelsus)', 'Tirzepatide (Zepbound, Mounjaro)'].includes(currently_following_medications) && bmi < 23) {
              showSnackbar("Your BMI is " + bmi + ". You do not meet the minimum BMI requirement which is 23.");
        $(".quizForm14").show();
        $(".quizForm15").show();
        $(".quizForm16").show();
        $(".quizForm17").show();
         $(".glpmed").show();
         disqualificationMessageShown = true;
         updateDisqualifyAnswers("You do not meet the minimum BMI requirement which is 23", bmi, true);
              return;
          }
          
          else if (['Semaglutide (Ozempic, Wegovy, Rybelsus)'].includes(currently_following_medications)) {
              $(".quizForm14").show();
            $(".quizForm15").show();
             $(".quizForm16").show();
              $(".quizForm17").show();
              $(".glpmed").show();
              
               // Show only sema variant radios
            $(".quizForm15 li").hide(); // Hide all initially
            $(".quizForm15 li input[data-variant='sema']").closest("li").show(); // Show only sema
               disqualificationMessageShown = false;
          }
          
           else if (['Tirzepatide (Zepbound, Mounjaro)'].includes(currently_following_medications)) {
              $(".quizForm14").show();
            $(".quizForm15").show();
             $(".quizForm16").show();
              $(".quizForm17").show();
              $(".glpmed").show();
              
               // Show only tirz variant radios
            $(".quizForm15 li").hide(); // Hide all initially
            $(".quizForm15 li input[data-variant='tirz']").closest("li").show(); // Show only sema
               disqualificationMessageShown = false;
          }
          
          else if (currently_following_medications == 'None of these' && bmi < 27) {
              showSnackbar("Your BMI is " + bmi + ". You do not meet the minimum BMI requirement which is 27.");
                 $(".quizForm14").show();
            $(".quizForm15").show();
             $(".quizForm16").show();
              $(".quizForm17").show();
              $(".glpmed").show();
                disqualificationMessageShown = true;
                updateDisqualifyAnswers("You do not meet the minimum BMI requirement which is 27", bmi, true);
              return;
          }
          else if (currently_following_medications == 'None of these') {
            $(".quizForm14").hide();
            $(".quizForm15").hide();
             $(".quizForm16").hide();
              $(".quizForm17").hide();
               $(".glpmed").hide();
            //$(".quizForm15").hide();
             disqualificationMessageShown = false;
        }
           else {
               //setPreviousPage(currentStep);
                $(".quizForm14").show();
            $(".quizForm15").show();
             $(".quizForm16").show();
              $(".quizForm17").show();
              $(".glpmed").show();
               disqualificationMessageShown = true;
           }
          if (!quizObject.q13) quizObject.q13 = {};
          quizObject.q13['Are you currently, or have you in the past two months, taken any of the following medications?'] = currently_following_medications;
          localStorage.setItem("quiz", JSON.stringify(quizObject));
          //nextPage(currentStep);
      }
      else {
          //showSnackbar("All fields are required");
      }
  break;
    case "side_effects_current_medication":
      var side_effects_current_medication = $("input[name='side_effects_current_medication']:checked").val();
      if(side_effects_current_medication != undefined && side_effects_current_medication != ''){
        if (!quizObject.q14) quizObject.q14 = {};
        if(side_effects_current_medication == 'Yes'){
            $("#side_effects_experienced").show();
          var side_effects_experienced = $("textarea[name='side_effects_experienced']").val();
          if(side_effects_experienced != undefined && side_effects_experienced != ''){
            // setPreviousPage(currentStep);
            // currentStep =  currentStep + 1;
            quizObject.q14['Please describe the side effects that you\'ve experienced'] = side_effects_experienced;
          }
          else{
            //showSnackbar("All fields are required");
          }
        }
        else if(side_effects_current_medication == 'No'){
          $("#side_effects_experienced").hide();
          disqualificationMessageShown = false;
          // setPreviousPage(currentStep);
          // currentStep =  currentStep + 1;
        }
        quizObject.q14['Have you experienced side effects from your current medication?'] = side_effects_current_medication;
        localStorage.setItem("quiz",JSON.stringify(quizObject));
        //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "closely_matches_recent_dose":
      var closely_matches_recent_dose = $("input[name='closely_matches_recent_dose']:checked").val();
      if(closely_matches_recent_dose != undefined && closely_matches_recent_dose != ''){
        //setPreviousPage(currentStep);
        var variant = $("input[name='closely_matches_recent_dose']:checked").attr('data-variant');
        var staterdose = $("input[name='closely_matches_recent_dose'][data-variant='" + variant + "'][data-staterdose='1']").val();
       //currentStep =  currentStep + 1;
        if (!quizObject.q15) quizObject.q15 = {};
        quizObject.q15['Which medication and dose most closely matches your most recent dose?'] = closely_matches_recent_dose;
        quizObject.q15['Staterdose'] = staterdose;
        localStorage.setItem("quiz",JSON.stringify(quizObject));
        //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "continue_treatment":
      var continue_treatment = $("input[name='continue_treatment']:checked").val();
      if(continue_treatment != undefined && continue_treatment != ''){
        //setPreviousPage(currentStep);
        //currentStep =  currentStep + 1;
        if (!quizObject.q16) quizObject.q16 = {};
        quizObject.q16['How would you like to continue your treatment?'] = continue_treatment;
        localStorage.setItem("quiz",JSON.stringify(quizObject));
       // nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "picture_current_prescription":
      var picture_current_prescription = $("input[name='picture_current_prescription']:checked").val();
      if(picture_current_prescription != undefined && picture_current_prescription != ''){
        if(picture_current_prescription =='Yes'){
          //setPreviousPage(currentStep);
         // currentStep =  currentStep + 1;
         $(".glpmed").show();
        }
        else if(picture_current_prescription =='No'){
          quizObject.q15['Which medication and dose most closely matches your most recent dose?'] = quizObject.q15['Staterdose'];
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          $(".glpmed").hide();
         // setPreviousPage(currentStep);
          //currentStep =  currentStep + 1;
        }
        if (!quizObject.q17) quizObject.q17 = {};
        quizObject.q17['Do you have a picture of your current prescription? We need this photograph in order to validate your current dosage.'] = picture_current_prescription;
        localStorage.setItem("quiz",JSON.stringify(quizObject));
        //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "other_information":
      var other_information = $("textarea[name='other_information']").val();
      if(quizObject && quizObject.q18 && quizObject.q18['Please upload a picture of the prescription or bottle of your current GLP-1/GIP medication'] != '' && quizObject.q18['Identity Verification'] != '' && quizObject.q18['Full Body Image'] != '' && other_information != undefined && other_information != ''){
        //setPreviousPage(currentStep);
        //currentStep =  currentStep + 1;
        if (!quizObject.q18) quizObject.q18 = {};
        quizObject.q18['What other information or questions do you have for the doctor?'] = other_information;
        localStorage.setItem("quiz",JSON.stringify(quizObject));
        //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "consent_truthfulness":
      var consent_truthfulness = $("input[name='consent_truthfulness']:checked").val();
      if(consent_truthfulness != undefined && consent_truthfulness != ''){
          if(consent_truthfulness =='I have read the above information and I do consent and wish to move forward'){
          disqualificationMessageShown = false;
            //setPreviousPage(currentStep);
            //currentStep =  currentStep + 1
          }
          else if(consent_truthfulness =='I have read the above information and I do not wish to continue'){
            updateDisqualifyAnswers("Consent (Truthfulness)", consent_truthfulness, true);
            showSnackbar("It Looks like you may not qualify");
            return;
          }
          if (!quizObject.q19) quizObject.q19 = {};
          quizObject.q19['Consent (Truthfulness)'] = consent_truthfulness;
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          //nextPage(currentStep);
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    case "consent_glp1":
      var consent_glp1 = $("input[name='consent_glp1']:checked").val();
      if(consent_glp1 != undefined && consent_glp1 != ''){
          if(consent_glp1 =='I have read the above information and I do not wish to continue'){
            updateDisqualifyAnswers("Consent (GLP-1 and GLP-1/GIP)", consent_glp1, true);
            showSnackbar("It Looks like you may not qualify");
            return;
          }
         else if(consent_glp1 =='I have read and understand the above information and I wish to continue'){
          disqualificationMessageShown = false;
            //setPreviousPage(currentStep);
            //currentStep =  currentStep + 1
          }
          if (!quizObject.q20) quizObject.q20 = {};
          quizObject.q20['Consent (GLP-1 and GLP-1/GIP)'] = consent_glp1;
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          //saveData();
      }
      else{
        //showSnackbar("All fields are required");
      }
      break;
    default:
      console.log(fieldName);
      break;
  }
}
$("input[name='past_medical_conditions']").on("change", function () {
  const $this = $(this);
  const value = $this.val();
  if (value === "None of the above" && $this.is(":checked")) {
    // Uncheck others
    $("input[name='past_medical_conditions']").not(this).prop("checked", false);
  } else if ($this.is(":checked")) {
    // Uncheck "None of the above"
    $("input[name='past_medical_conditions'][value='None of the above']").prop("checked", false);
  }
  // ✅ Add slight delay to ensure DOM updates are applied
  setTimeout(() => {
    handleFormUpdate($this[0]);  // Pass the DOM element itself (not just the name)
  }, 0);
});
//new change for checking fields has got values or checked
function checkFormFields() {
    $("input, textarea, select").each(function () {
        let $el = $(this); // Ensure jQuery object
        let fieldName = $el.attr("name");
        if (!fieldName) return; // Skip elements without name attribute
        if ($el.is(":checkbox")) {
            // Call handleFormUpdate only if checkbox is checked
            if ($el.prop("checked")) {
                handleFormUpdate($el);
            }
        } else if ($el.is(":radio")) {
            // Call handleFormUpdate only once per radio group if a value is selected
            if ($(`input[name="${fieldName}"]:checked`).length > 0) {
                handleFormUpdate($(`input[name="${fieldName}"]:checked`)); // Call for selected radio
            }
        } else {
            // Call handleFormUpdate for other inputs only if they have a value
            if ($el.val().trim() !== "") {
               // console.log('hii');
                handleFormUpdate($el);
            }
        }
    });
}
    function getFeetAndInches(heightInInches) {
      var feet = Math.floor(heightInInches / 12); // Get whole feet
      var inches = heightInInches % 12; // Get remaining inches
      return { feet, inches };
  }
$(document).ready(function () {

const medicationInputs = $("input[name='following_medications']");
    
    medicationInputs.on("change", function () {
        const value = $(this).val();

        if (value === "No" && $(this).is(":checked")) {
            // Deselect all others when "No" is selected
            medicationInputs.not(this).prop("checked", false);
        } else if (value !== "No" && $(this).is(":checked")) {
            // Deselect "No" if any other option is selected
            medicationInputs.filter("[value='No']").prop("checked", false);
        }
    });


    $(document).on("change input", "input, textarea, select", function () {
        handleFormUpdate($(this)); // Pass the updated field to the function
    });
// Get URL parameters
let urlParams = new URLSearchParams(window.location.search);
let encodedData = urlParams.get("data");
if (encodedData) {
try {
// First, decode Base64
let decodedString = atob(decodeURIComponent(encodedData));
// Then, parse JSON
let decodedParams = JSON.parse(decodedString);
let quizDt = decodedParams.quizDt;
//new change product name user bought
let productName = decodedParams.productName;
console.log(quizDt);
var q1_old = quizDt.q1["What was your gender at birth?"];
var q13_old = quizDt.q13["Do you take any of the following medications?"];
var q14_old = quizDt.q14["Are you allergic to any of the following?"];
var q15_old = quizDt.q15["Have you had a gastric bypass surgery in the past 6 months?"];
var q16a_old = quizDt.q16a["Height"];
var q16b_old = quizDt.q16b["Weight"];
var q16c_old = quizDt.q16c["BMI"];
// var q1_old = quizDt?.q1?.["What was your gender at birth?"];
// var q13_old = quizDt?.q13?.["Do you take any of the following medications?"];
// var q14_old = quizDt?.q14?.["Are you allergic to any of the following?"];
// var q15_old = quizDt?.q15?.["Have you had a gastric bypass surgery in the past 6 months?"];
// var q16a_old = quizDt?.q16a?.["Height"];
// var q16b_old = quizDt?.q16b?.["Weight"];
// var q16c_old = quizDt?.q16c?.["BMI"];
//console.log(q1_old);
//console.log(q2_old);
if (q1_old) {
    let genderRadio = document.querySelector(`input[name="gender"][value="${q1_old}"]`);
    if (genderRadio) {
        genderRadio.checked = true;
    }
}
if (q13_old) {
    // Convert the first letter to uppercase
    let formattedValue = q13_old.charAt(0).toUpperCase() + q13_old.slice(1);
    console.log(formattedValue);
  let medicationradio = document.querySelector(`input[name="following_medications"][value="${formattedValue}"]`);
  if (medicationradio) {
    medicationradio.checked = true;
  }
}
if (q14_old) {
    // Convert the first letter to uppercase
    let formattedValueq14 = (q14_old.toLowerCase() === "no") ? "None of the above" : q14_old.charAt(0).toUpperCase() + q14_old.slice(1);
    console.log(formattedValueq14);
  let aleergycheckbox = document.querySelector(`input[name="allergic_following"][value="${formattedValueq14}"]`);
  if (aleergycheckbox) {
    aleergycheckbox.checked = true;
  }
}
if (q15_old) {
    // Convert the first letter to uppercase
    let formattedValueq15 = q15_old.charAt(0).toUpperCase() + q15_old.slice(1);
    console.log(formattedValueq15);
  let gastricbypassradio = document.querySelector(`input[name="gastric_bypass_past_6_months"][value="${formattedValueq15}"]`);
  if (gastricbypassradio) {
    gastricbypassradio.checked = true;
  }
}
if (q16a_old) {
  var result = getFeetAndInches(q16a_old);
   // Populate input fields
   $("#heightfeet").val(result.feet);
   $("#heightinch").val(result.inches);
   $("#weight").val(q16b_old);
   $("#bmi").val(q16c_old);
}
} catch (err) {
console.error("Invalid encoded data:", err);
}
}
 checkFormFields();
});
// $(".back-button").click(function(){
//   previousPage();
// });
$(document).on('click', "input[name='past_medical_conditions']", function() {
  var parentVal = $(this).val();
  setTimeout(() => {
    $("input[name='past_medical_conditions']").each(function() {
      if ((parentVal === 'None of the above' && !($(this).val() === 'None of the above')) ||  (parentVal !== 'None of the above' && ($(this).val() === 'None of the above'))) {
        $(this).prop('checked', false).siblings(".adding-class-checkbox").removeClass("active-this").parent().removeClass("add-border");
      }
    });
  }, 10);
});
$(document).on('click', "input[name='allergic_following']", function() {
  var parentVal = $(this).val();
  setTimeout(() => {
    $("input[name='allergic_following']").each(function() {
      if ((parentVal === 'None of the above' && !($(this).val() === 'None of the above')) ||  (parentVal !== 'None of the above' && ($(this).val() === 'None of the above'))) {
        $(this).prop('checked', false).siblings(".adding-class-checkbox").removeClass("active-this").parent().removeClass("add-border");
      }
    });
  }, 10);
});
$("input[name='side_effects_current_medication']").click(function(){
  if($(this).val() == 'Yes'){
    $(".describe_side_effects").show();
  }
  else if($(this).val() == 'No'){
    $(".describe_side_effects").hide();
  }
});
$('#prescription').on('change', function (event) {
  saveFile('Please upload a picture of the prescription or bottle of your current GLP-1/GIP medication', 18);
});
$('#identity_verification').on('change', function (event) {
  saveFile('Identity Verification', 18);
});
$('#full_body_image').on('change', function (event) {
  saveFile('Full Body Image', 18);
});
function saveFile(key, step) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            // 🔥 Retrieve existing quizObject to prevent overwriting
            let quizObject = JSON.parse(localStorage.getItem("quiz")) || {};
            // 🔥 Ensure the step key exists
            if (!quizObject['q' + step]) quizObject['q' + step] = {};
            // 🔥 Merge the new file data without removing previous values
            quizObject['q' + step][key] = e.target.result;
            // 🔥 Save updated quizObject back to localStorage
            localStorage.setItem("quiz", JSON.stringify(quizObject));
            console.log(`✅ File saved: ${key}, Step: ${step}`);
        };
        reader.readAsDataURL(file); // Convert file to Base64
    }
}
function totalCompletedTrackbar(step){
   let completed = (step/ totalPage)*100;
   $(".checkout-progress__bar").css("width",`${completed}%`);
}
let disqualificationMessageShown = false;
function showSnackbar(msg) {
  var x = document.getElementById("snackbar");
  $("#snackbar").text(msg);
  x.className = "show";
  setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
  // Check if the message contains "It Looks like you may not qualify"
    if (msg.includes("It Looks like you may not qualify")) {
        disqualificationMessageShown = true; // Set flag to true
    }
    else {
        disqualificationMessageShown = false; // Set flag to true
        console.log(disqualificationMessageShown);
    }
}
// function nextPage(currentStep) {
//   $('.quizForm'+previousStep[previousStep.length - 1]).hide();
//   if(currentStep == 0){
//     $('.left-arrow-default').hide();
//   }
//   else{
//     $('.left-arrow-default').show();
//   }
//   $('.quizForm'+currentStep).show();
//   totalCompletedTrackbar(currentStep);
//   localStorage.setItem("currentStep", currentStep);
// }
// function previousPage() {
//   var lastStep = previousStep[previousStep.length - 1];
//   $('.quizForm'+lastStep).show();
//   if(lastStep == 1){
//     $('.left-arrow-default').hide();
//   }
//   else{
//     $('.left-arrow-default').show();
//   }
//   $('.quizForm'+currentStep).hide();
//   console.log('hidden');
//   totalCompletedTrackbar(currentStep);
//   localStorage.setItem("currentStep", lastStep);
//   previousStep.pop();
//   localStorage.setItem("previousStep", JSON.stringify(previousStep));
// }
// function setPreviousPage(currentStep) {
//   if (!previousStep.includes(currentStep)) {
//     previousStep.push(currentStep);
//   }
//   localStorage.setItem("previousStep",JSON.stringify(previousStep));
// }
function triggerCalculateBMI() {
    var feet = parseInt($("input[name='heightfeet']").val()) || 0;
    var inches = parseInt($("input[name='heightinch']").val()) || 0;
    var weight = parseFloat($("input[name='weight']").val()) || 0;
    var heightInInches = feet * 12 + inches;
    // 🔥 Retrieve existing quizObject, or initialize an empty object
    let quizObject = JSON.parse(localStorage.getItem("quiz")) || {};
    // 🔥 Ensure q4 exists without deleting existing data
    if (!quizObject.q4) quizObject.q4 = {};
    // Store values in q4
    quizObject.q4['Height'] = heightInInches;
    quizObject.q4['Weight'] = weight;
    var bmi = (weight / Math.pow(heightInInches, 2)) * 703;
    var bmi = isNaN(bmi) ? 0 : bmi;
    var bmiVal = bmi.toFixed(2);
    quizObject.q4['bmi'] = bmiVal;
    $("input[name='bmi']").val(bmiVal);
   disqualificationMessageShown = false;
    // 🔥 Save merged object back to localStorage
    localStorage.setItem("quiz", JSON.stringify(quizObject));
    console.log("Updated localStorage:", quizObject); // Debugging
}
 $(".submit-button").on("click", function (event) {
        event.preventDefault(); // Prevent form submission

          // ✅ Grab stored disqualifyAnswers safely
const disqualifyAnswerscheck = JSON.parse(localStorage.getItem("disqualifyAnswers") || "[]");
        // 1️⃣ ✅ Check if disqualification message was shown
        //if (disqualificationMessageShown) {
        if (disqualifyAnswerscheck.length > 0) {
            console.log("❌ Submission Blocked: User does not qualify.");
            console.log(disqualificationMessageShown);
            showSnackbar("You are not qualified");

//store the disqualification answers in database

    const disqualifyAnswers = JSON.parse(localStorage.getItem("disqualifyAnswers") || "[]");
    const email = localStorage.getItem("email") || "";

// Send to backend
    $.ajax({
        url: "api/save_disqualified_data.php",
        method: "POST",
        data: {
            email: email,
            disqualified_reasons: JSON.stringify(disqualifyAnswers)
        },
        success: function(response) {
            try {
                //const result = JSON.parse(response);
                if (response.status === "disqualified") {
                    showSnackbar("You are not qualified. Your response has been saved.");
                    localStorage.clear(); // ✅ Optional: clear data after saving
                    setTimeout(() => {
                        window.location.href = "/disqualified.php"; // Change if needed
                    }, 1000);
                } else {
                    showSnackbar("You are not qualified.");
                }
            } catch (err) {
                console.error("Invalid JSON:", response);
                //showSnackbar("Error processing disqualification data.");
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX error:", error);
           // showSnackbar("Failed to save disqualification. Please try again.");
        }
    });

    return; // Stop form submission

        }
       const gender = $("input[name='gender']:checked").val();
    // ✅ Female-specific validation
    if (gender === "female") {
        let missingRadioGroup = null;
        let seenGroups = new Set();
        // Go through ALL radios in quizForm2 and quizForm3
        $(".quizForm2 input[type='radio'], .quizForm3 input[type='radio']").each(function () {
            const groupName = $(this).attr("name");
            // Skip if this group was already validated
            if (seenGroups.has(groupName)) return;
            seenGroups.add(groupName);
            // Validate group
            if ($(`input[name='${groupName}']:checked`).length === 0) {
                missingRadioGroup = groupName;
                return false; // Break loop
            }
        });
        if (missingRadioGroup) {
            //showSnackbar("All fields are required");
            $(`input[name='${missingRadioGroup}']`).first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
        }
    }
     const currentMeds = $("input[name='currently_following_medications']:checked").val();
const medsRequiringMoreInfo = ['Semaglutide (Ozempic, Wegovy, Rybelsus)', 'Tirzepatide (Zepbound, Mounjaro)'];
if (medsRequiringMoreInfo.includes(currentMeds)) {
    let missingRadioGroup = null;
    let seenGroups = new Set();
    // ✅ Validate radios in quizForm14–17
    $(".quizForm14 input[type='radio'], .quizForm15 input[type='radio'], .quizForm16 input[type='radio'], .quizForm17 input[type='radio']").each(function () {
        const groupName = $(this).attr("name");
        if (seenGroups.has(groupName)) return;
        seenGroups.add(groupName);
        if ($(`input[name='${groupName}']:checked`).length === 0) {
            missingRadioGroup = groupName;
            return false;
        }
    });
    if (missingRadioGroup) {
        showSnackbar("Please answer all required questions related to your current medication.");
        $(`input[name='${missingRadioGroup}']`).first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
        return;
    }
    // ✅ Only validate file if user selected "Yes"
    const prescriptionAnswer = $("input[name='picture_current_prescription']:checked").val();
    if (prescriptionAnswer === "Yes") {
        const prescriptionFile = $("#prescription")[0];
        if (!prescriptionFile || !prescriptionFile.files || prescriptionFile.files.length === 0) {
            showSnackbar("Please upload your current prescription.");
            prescriptionFile.scrollIntoView({ behavior: "smooth", block: "center" });
            return;
        }
    }
}
        // 2️⃣ ✅ Check for empty required fields (input, select, textarea)
        let emptyFields = [];
        $("input[required], select[required], textarea[required]").each(function () {
            if ($(this).val().trim() === "") {
                emptyFields.push($(this).attr("name"));
            }
        });
                // ✅ Check checkbox groups like past_medical_conditions
        $("input[type='checkbox'][required]").each(function () {
            let groupName = $(this).attr("name");
            if ($(`input[name='${groupName}']:checked`).length === 0) {
                emptyFields.push(groupName);
            }
        });
        // 3️⃣ ✅ Check required radio buttons (Ensure one option is selected)
        $("input[type='radio'][required]").each(function () {
            let groupName = $(this).attr("name");
            if ($(`input[name='${groupName}']:checked`).length === 0) {
                emptyFields.push(groupName);
            }
        });
        // 4️⃣ ✅ If any required field is empty, prevent submission
        if (emptyFields.length > 0) {
            console.log("❌ Submission Blocked: Missing Fields -", emptyFields.join(", "));
            showSnackbar("All fields are required.");
            return; // Stop submission
        }
           const breastfeed = $("input[name='breastfeeding']:checked").val();
         if(breastfeed =='Yes'){
        disqualificationMessageShown = true;
            showSnackbar("You are not qualified");
    $("input[name='breastfeeding']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }
            const consentpregnancy = $("input[name='consent_pregnancy']:checked").val();
         if(consentpregnancy =='I have read the above information and I do not wish to continue'){
        disqualificationMessageShown = true;
            showSnackbar("You are not qualified");
    $("input[name='consent_pregnancy']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }
       const bmiconsent = $("input[name='consent_bmi']:checked").val();
         if(bmiconsent =='I have read the above information and I do not wish to continue'){
        disqualificationMessageShown = true;
            showSnackbar("You are not qualified");
    $("input[name='consent_bmi']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }
        // 5️⃣ ✅ Check if Gallbladder condition is selected but consent is not checked
    const pastMedicalConditions = $("input[name='past_medical_conditions']:checked").map(function () {
        return $(this).val();
    }).get();
    const consentGallbladder = $("input[name='consent_gallbladder']:checked").val();
    if (pastMedicalConditions.some(condition => [
        'Gallbladder disease or past removal of your gallbladder'
    ].includes(condition)) && !consentGallbladder) {
        showSnackbar("You must provide consent for gallbladder conditions.");
        $("input[name='consent_gallbladder']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
        return; // Prevent submission
    }
     if(consentGallbladder =='I have read the above information and I do not wish to continue'){
        disqualificationMessageShown = true;
            showSnackbar("You are not qualified");
    $("input[name='consent_gallbladder']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }
          // 6️⃣ ✅ Check if "about_selectedmedical_condition" textarea is empty
    var about_selectedmedical_condition = $("textarea[name='about_selectedmedical_condition']").val();
    if (pastMedicalConditions.some(condition => [
        'Gallbladder disease or past removal of your gallbladder'
    ].includes(condition)) && (!about_selectedmedical_condition || about_selectedmedical_condition.trim() === "")) {
        showSnackbar("Please provide information about your selected medical condition.");
        $("textarea[name='about_selectedmedical_condition']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
        return; // Prevent submission
    }
if (pastMedicalConditions.some(condition => [
                  'Hypertension (high blood pressure)', 'Dyslipidemia (high cholesterol or triglycerides)',
                  'Sleep apnea', 'Osteoarthritis', 'Mobility issues which are impacted by body weight',
                  'Gastroesophageal reflux disease (GERD) related to body weight',
                  'Polycystic Ovary Syndrome with insulin resistance',
                  'Liver disease or conditions that affect the liver such as non-alcoholic fatty liver disease (NAFLD)',
                  'Heart disease or conditions that affect the heart', 'Metabolic Syndrome',
                  'Chronic Kidney Disease Stage 3 or greater', 'Syndrome of Inappropriate Antidiuretic hormone',
                  'Hypothyroidism, Hyperthyroidism, or Thyroid Issues', 'Prediabetes', 'Type 2 Diabetes'
                ].includes(condition)) && (!about_selectedmedical_condition || about_selectedmedical_condition.trim() === "")) {
                    showSnackbar("Please provide information about your selected medical condition.");
        $("textarea[name='about_selectedmedical_condition']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
        return; // Prevent submission
    }
      const gastricbypass = $("input[name='gastric_bypass_past_6_months']:checked").val();
         if(gastricbypass =='Yes'){
        disqualificationMessageShown = true;
            showSnackbar("You are not qualified");
    $("input[name='gastric_bypass_past_6_months']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }
     const isallergic = $("input[name='allergic_following']:checked").map(function() { return $(this).val();}).get();
          if(isallergic.some(condition => ['Ozempic (Semaglutide)', 'Mounjaro (Tirzepatide)', 'Wegovy (Semaglutide)', 'Zepbound (Tirzepatide)', 'Saxenda (Liraglutide)', 'Trulicity (dulaglutide)'].includes(condition))){
        disqualificationMessageShown = true;
            showSnackbar("You are not qualified");
    $("input[name='allergic_following']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }
    //              const havemedications = $("input[name='following_medications']:checked").val();
    //      if(havemedications =='Yes'){
    //     disqualificationMessageShown = true;
    //         showSnackbar("You are not qualified");
    // $("input[name='following_medications']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
    //         return;
    //  }


 const havemedications = $("input[name='following_medications']:checked").map(function() { return $(this).val();}).get();

          if(havemedications.some(condition => ['Insulin', 'Glimepiride (Amaryl)', 'Meglitinides such as repaglinide or nateglinide', 'Glipizide (Glucotrol and Glucotrol XL)', 'Glyburide (Micronase, Glynase, and Diabeta)', 'Sitagliptin', 'Saxagliptin', 'Linagliptin', 'Alogliptin'].includes(condition))){


        disqualificationMessageShown = true;

            showSnackbar("You are not qualified");
    $("input[name='following_medications']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }


             const truthconsent = $("input[name='consent_truthfulness']:checked").val();
         if(truthconsent =='I have read the above information and I do not wish to continue'){
        disqualificationMessageShown = true;
            showSnackbar("You are not qualified");
    $("input[name='consent_truthfulness']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }
         const glpconsent = $("input[name='consent_glp1']:checked").val();
         if(glpconsent =='I have read the above information and I do not wish to continue'){
        disqualificationMessageShown = true;
            showSnackbar("You are not qualified");
    $("input[name='consent_glp1']").first()[0].scrollIntoView({ behavior: "smooth", block: "center" });
            return;
     }
        // 5️⃣ ✅ If all checks pass, call saveData()
        console.log("✅ No issues, proceeding with saveData().");
        saveData();
    });
// API
function saveData(){
   console.log("favicon called");
   $(".loadingContainer").fadeIn();
   let quizObject = localStorage.getItem("quiz") ? JSON.parse(localStorage.getItem("quiz")) : {};
   //var userId = $("input[name='userId']").val();
   var userId = localStorage.getItem("email") || "";
   console.log(userId);
   console.log(quizObject);
   var address = '';
   var city = '';
   var state = '';
   var zip = '';
   // console.log("quizObject.q1:", quizObject.q1);
   // console.log("quizObject.q9:", quizObject.q9);
   var sex = $("input[name='gender']:checked").val();
   var feet = parseInt($("input[name='heightfeet']").val());
   var inches = parseInt($("input[name='heightinch']").val());
   //var weight = quizObject.q4['Weight'];
   var weight = $("input[name='weight']").val().trim();
   var consentsSigned = "true";
   var selfReportedMeds = quizObject.q9["Please list all your current medications including dosages"];
   //console.log(selfReportedMeds);
   var allergies = quizObject.q9["Please list all of your known allergies dosages"];
   //console.log(allergies);
   var medicalConditions = quizObject.q9["Please identify all your current medical conditions"];
   // console.log(medicalConditions);
   var fullBodyImage = quizObject.q18["Full Body Image"];
   var identityVerification = quizObject.q18["Identity Verification"];
   var prescriptionImage = quizObject.q18["Please upload a picture of the prescription or bottle of your current GLP-1/GIP medication"];

 var side_effects_current_medication_question = $("input[name='side_effects_current_medication']:checked").val();
         if (side_effects_current_medication_question != undefined && side_effects_current_medication_question != '') {
              if (side_effects_current_medication_question == 'Yes') {
              
               var side_effects_current_medication_question = $("textarea[name='side_effects_experienced']").val();
              
            }
            else{
               var side_effects_current_medication_question = $("input[name='side_effects_current_medication']:checked").val();
            }

         }

   var questionaire = [ {
         "Q": "Are you currently pregnant, breastfeeding or planning to become pregnant?",
         "A": $("input[name='breastfeeding']:checked").val() ?? 'Not Applicable'
      },
      {
         "Q": "Consent (pregnancy)",
         "A": $("input[name='consent_pregnancy']:checked").val() ?? 'Not Applicable'
      },
      {
      "Q": "Height",
      "A": `${feet}' ${inches}"`
      },
      {
      "Q": "Weight",
      "A": weight || 'Not Applicable'
      },
      {
      "Q": "bmi",
      "A": $("input[name='bmi']").val().trim() || 'Not Applicable'
      },
      // {
      //    "Q": "Height",
      //    "A": quizObject.q4?.["Height"] ?? 'N/A'
      // },
      // {
      //    "Q": "Weight",
      //    "A": quizObject.q4?.["Weight"] ?? 'N/A'
      // },
      // {
      //    "Q": "bmi",
      //    "A": quizObject.q4?.["bmi"] ?? 'N/A'
      // },
      {
         "Q": "Consent (BMI)",
         "A": $("input[name='consent_bmi']:checked").val() ?? 'Not Applicable'
      },
      {
         "Q": "Please check all current or past medical conditions",
         "A": (past_medical_conditions && past_medical_conditions.length > 0) ? past_medical_conditions.join(', ') : 'Not Applicable'
      },
      {
         "Q": "Consent (gallbladder)",
         "A": $("input[name='consent_gallbladder']:checked").val() ?? 'Not Applicable'
      },
      {
         "Q": "Please tell us more about your medical condition(s) that you selected",
         "A": quizObject.q8?.["Please tell us more about your medical condition(s) that you selected"] ?? 'Not Applicable'
      },
      {
         "Q": "Have you had a gastric bypass in the past 6 months?",
         "A": $("input[name='gastric_bypass_past_6_months']:checked").val() ?? 'Not Applicable'
      },
      {
         "Q": "Are you allergic to any of the following?",
         "A": (allergic_following && allergic_following.length > 0) ? allergic_following.join(', ') : 'Not Applicable'
      },
      {
         "Q": "Do you take any of the following medications?",
         "A": (following_medications && following_medications.length > 0) ? following_medications.join(', ') : 'Not Applicable'
      },
      {
         "Q": "Are you currently, or have you in the past two months, taken any of the following medications?",
         "A": quizObject.q13?.["Are you currently, or have you in the past two months, taken any of the following medications?"] ?? 'Not Applicable'
      },
      {
         "Q": "Have you experienced side effects from your current medication?",
         "A": side_effects_current_medication_question ?? 'Not Applicable'
      },
      {
         "Q": "Which medication and dose most closely matches your most recent dose?",
         "A": quizObject.q15?.["Which medication and dose most closely matches your most recent dose?"] ?? 'Not Applicable'
      },
      {
         "Q": "How would you like to continue your treatment?",
         "A": $("input[name='continue_treatment']:checked").val() ?? 'Not Applicable'
      },
      {
         "Q": "Do you have a picture of your current prescription? We need this photograph in order to validate your current dosage.",
         "A":  $("input[name='picture_current_prescription']:checked").val() ?? 'Not Applicable'
      },
      {
         "Q": "What other information or questions do you have for the doctor?",
         "A": $("textarea[name='other_information']").val() ?? 'Not Applicable'
      },
      {
         "Q": "Consent (Truthfulness)",
         "A": $("input[name='consent_truthfulness']:checked").val() ?? 'Not Applicable'
      },
      {
         "Q": "Consent (GLP-1 and GLP-1/GIP)",
         "A": $("input[name='consent_glp1']:checked").val() ?? 'Not Applicable'
      }
   ];


  /*  To store all options questionwise  */

         const questionaireAllOptionsByQuestion = {};

         function storeAllOptionsIfChecked(name, questionText) {
            const selected = $(`input[name='${name}']:checked`).map(function () {
               return $(this).val();
            }).get();

            const all = $(`input[name='${name}']`).map(function () {
               return $(this).val();
            }).get();

            if (selected.length > 0) {
               questionaireAllOptionsByQuestion[questionText] = all;
            }

            return selected;
         }

         const past_medical_conditionsoption = storeAllOptionsIfChecked(
            'past_medical_conditions',
            "Please check all current or past medical conditions"
         );

         const allergic_followingoption = storeAllOptionsIfChecked(
            'allergic_following',
            "Are you allergic to any of the following?"
         );

         const following_medicationsoption = storeAllOptionsIfChecked(
            'following_medications',
            "Do you take any of the following medications?"
         );

         const currently_following_medicationsoption = storeAllOptionsIfChecked(
            'currently_following_medications',
            "Are you currently, or have you in the past two months, taken any of the following medications?"
         );

         const continue_treatmentoption = storeAllOptionsIfChecked(
            'continue_treatment',
            "How would you like to continue your treatment?"
         );

//console.log (questionaireAllOptionsByQuestion);
console.log("Sending data:", {
  questionaireAllOptionsByQuestion: JSON.stringify(questionaireAllOptionsByQuestion)
});


 function continueSave(productName) {
      $.ajax({
         url: 'api/get_starter_dose.php',
         method: 'GET',
         data: { productName },
         success: function (response) {
            if (response.strength) {
               if (!quizObject.q15) quizObject.q15 = {};
               quizObject.q15["Which medication and dose most closely matches your most recent dose?"] = productName + " " + response.strength;

               const doseQuestion = questionaire.find(q => q.Q === "Which medication and dose most closely matches your most recent dose?");
               if (doseQuestion) {
                  doseQuestion.A = quizObject.q15["Which medication and dose most closely matches your most recent dose?"];
               }

               sendData(productName);
            } else {
               console.error("❌ Starter dose missing:", response.error);
               $(".loadingContainer").fadeOut();
            }
         },
         error: function (xhr, status, error) {
            console.error("❌ Error in starter dose fetch:", error);
            $(".loadingContainer").fadeOut();
         }
      });
   }


    function sendData(productName) {

      //new section for agreement
   const termsMembership = $("#terms_membership").is(":checked") ? "Yes" : "No";
   const moneybackMembership = $("#moneyback_membership").is(":checked") ? "Yes" : "No";

      $.ajax({
         url: "api/data_insert.php",
         method: "POST",
        data: {
                userId: userId,
                address: address,
                city: city,
                state: state,
                zip: zip,
                sex: $('input[name="gender"]:checked').val(),
                feet: feet,
                inches: inches,
                weight: weight,
                selfReportedMeds: selfReportedMeds,
                allergies: allergies,
                medicalConditions: medicalConditions,
                fullBodyImage: fullBodyImage,
                identityVerification: identityVerification,
                prescriptionImage: prescriptionImage,
                questionaire: JSON.stringify(questionaire),
                questionaireAllOptionsByQuestion: JSON.stringify(questionaireAllOptionsByQuestion),
              },
         success: function (result) {
            console.log("Response:", result);
            result = JSON.parse(result);
            if (result.status === 'Database updated') {
               localStorage.clear();
               window.location.href = '/profile-new.php';
            } else {
               $(".loadingContainer").fadeOut();
            }
         }
      });
   }





console.log(userId);
console.log(quizObject.q13?.["Are you currently, or have you in the past two months, taken any of the following medications?"]); 
//new addition for the logic of product purchased and medication choose
// Insert BEFORE $.ajax call
if (quizObject.q13?.["Are you currently, or have you in the past two months, taken any of the following medications?"] === "None of these") {
  console.log("test");
  let urlParams = new URLSearchParams(window.location.search);
  let encodedData = urlParams.get("data");
  console.log("encodedData: ",encodedData); 
  if (encodedData) {
    let decodedString = atob(decodeURIComponent(encodedData));
    let decodedParams = JSON.parse(decodedString);
    console.log("decodedParams:",decodedParams);
    let productName = decodedParams.productName;
    if (productName) {
      // Now make an AJAX call to get starter dose
      $.ajax({
        url: 'api/get_starter_dose.php',
        method: 'GET',
        data: { productName: productName },
        success: function(response) {
          if (response.strength) {
            // IMPORTANT: Make sure quizObject.q15 exists first
            if (!quizObject.q15) quizObject.q15 = {};
            // Update the quiz object
            quizObject.q15["Which medication and dose most closely matches your most recent dose?"] = productName + " " + response.strength;
            // Also update questionaire array
            let doseQuestion = questionaire.find(q => q.Q === "Which medication and dose most closely matches your most recent dose?");
            if (doseQuestion) {
              doseQuestion.A = quizObject.q15["Which medication and dose most closely matches your most recent dose?"];
            }
            console.log(questionaire);
            // Now continue your main saveData() flow (i.e., call the main $.ajax POST to insert data)
            $.ajax({
              url: "api/data_insert.php",
              method: "POST",
              data: {
                userId: userId,
                address: address,
                city: city,
                state: state,
                zip: zip,
                sex: $('input[name="gender"]:checked').val(),
                feet: feet,
                inches: inches,
                weight: weight,
                selfReportedMeds: selfReportedMeds,
                allergies: allergies,
                medicalConditions: medicalConditions,
                fullBodyImage: fullBodyImage,
                identityVerification: identityVerification,
                prescriptionImage: prescriptionImage,
                questionaire: JSON.stringify(questionaire),
                questionaireAllOptionsByQuestion: JSON.stringify(questionaireAllOptionsByQuestion),
              },
              success: function(result) {
                console.log("Response:", result);
                result = JSON.parse(result);
                if (result.status == 'Database updated') {
                  localStorage.clear();
                  window.location.href = '/profile-new.php';
                } else {
                  $(".loadingContainer").fadeOut();
                }
              }
            });
          } else {
            console.error("Starter dose not found:", response.error);
            $(".loadingContainer").fadeOut();
          }
        },
        error: function(xhr, status, error) {
          console.error("Error fetching starter dose:", error);
          $(".loadingContainer").fadeOut();
        }
      });
      // stop further execution here, it will continue inside success callback
      return;
    }

    else {
         console.warn("❌ Product name missing — fallback to getquizdata.php");

         $.post("../getquizdata.php", { email: userId }, function (response) { console.log(response);

              // Ensure JSON
               if (typeof response === "string") {
                  try {
                     response = JSON.parse(response);
                  } catch (e) {
                     console.error("❌ JSON parse failed:", e, response);
                     $(".loadingContainer").fadeOut();
                     return;
                  }
               }

            if (Array.isArray(response) && response.length > 0 && response[0].productName) {
               console.log("✅ Fallback productName:", response[0].productName);
               continueSave(response[0].productName);
            } else {
               console.error("❌ No valid productName in fallback response");
               $(".loadingContainer").fadeOut();
            }
         }, "json");
      }



  }
}
else {
console.log("from else");
  let urlParams = new URLSearchParams(window.location.search);
  let encodedData = urlParams.get("data");
    let decodedString = atob(decodeURIComponent(encodedData));
    let decodedParams = JSON.parse(decodedString);
    let productName = decodedParams.productName;
    // userId: decodedParams.email,
    //   address: decodedParams.shippingAddress1,
    //   city: decodedParams.shippingCity,
    //   state: decodedParams.shippingState,
    //   zip: decodedParams.shippingZip,

    //....Insert order table...
    $.ajax({
      url: "api/data_order_insert_cs.php",
      method: "POST",
      data: {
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
        sex: $('input[name="gender"]:checked').val(),
       feet: feet,
       inches: inches,
       weight: weight,
      },
      success: function(result) {
        console.log("Response:", result);
        // result = JSON.parse(result);
        // if (result.status == 'Database updated') {
        //   localStorage.clear();
        //   window.location.href = '/profile-new.php';
        // } else {
        //   $(".loadingContainer").fadeOut();
        // }
      }
  });
    //..........GHL data update..........


  // If not "None of these", just continue normally
  $.ajax({
    url: "api/data_insert_cs.php",
    method: "POST",
    data: {
      userId: decodedParams.email,
      address: decodedParams.shippingAddress1,
      city: decodedParams.shippingCity,
      state: decodedParams.shippingState,
      zip: decodedParams.shippingZip,
      sex: $('input[name="gender"]:checked').val(),
      feet: feet,
      inches: inches,
      weight: weight,
      selfReportedMeds: selfReportedMeds,
      allergies: allergies,
      medicalConditions: medicalConditions,
      fullBodyImage: fullBodyImage,
      identityVerification: identityVerification,
      prescriptionImage: prescriptionImage,
      productName: productName,
      questionaire: JSON.stringify(questionaire),
      questionaireAllOptionsByQuestion: JSON.stringify(questionaireAllOptionsByQuestion),
    },
    success: function(result) {
      console.log("Response:", result);
      result = JSON.parse(result);
      if (result.status == 'Database updated') {
        localStorage.clear();
        window.location.href = '/profile-new.php';
      } else {
        $(".loadingContainer").fadeOut();
      }
    }
  });
}
}
