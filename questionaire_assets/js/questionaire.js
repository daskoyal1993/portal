/*
 Follow the below structure : 
data-form-type="personalData"
data-index="1"
data-next="2"
data-prev="null"
data-validation="validate"
data-status = 'completed'
common Class : quizForm1
 id=quizStepTracker
 commonQuizForm

== Parent Container
data-form-type="mcq"
data-index="2"
data-next="3"
data-prev="1"
data-validation="validate"
data-form-status = "pending"
data-questions-box-base-name = "eachQuestion"
data-totalQuestion-box = "5"

  ===class="eachQuestion1" 
     data-question="How confident are you in getting/keeping"
     data-possible-answers = "Not confident@@Low confidence@@Somewhat confident@@Mostly confident@@Very confident" data-selection-type = "single" 
     data-answer-box-base="eachAnswer"
     data-answer-parentSelector=".answerParentSelector1"
     data-total-answers="5"
      === For the answers
        data-parent-section=".quizForm2"
        data-question-target=".eachQuestion1"
        class = eachAnswer1
        data-specific-answer="true" // optional . Use it with textarea for specific answer
        data-specific-answer-box-target=".specificAnswerBox1"
        class=specificAnswer // Add this class with the input
         , specificAnswerBox== Add this to textarea input
         specificAnswerBox1 === NOTE : In this name , the '1' will be the index of the  position number of the answer. Lets say the 2nd answer is specific one , then you will pass specificAnswerBox2
        data-question-no = '1'
        data-parent-section=".quizForm2"
*/

 function showSnackbar(msg) {
        // Get the snackbar DIV
        var x = document.getElementById("snackbar");
        $("#snackbar").text(msg);
        // Add the "show" class to DIV
        x.className = "show";

        // After 3 seconds, remove the show class from DIV
        setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
}



 function setFormStatus(start, end){
 	let localStorageData = JSON.parse(localStorage.getItem("quiz"));
 	for(let i = start ; i <= end ; i++){
 		if(localStorageData && localStorageData[`q${i}`] && localStorageData[`q${i}`].status){
 			$(`.quizForm${i}`).attr("data-form-status",localStorageData[`q${i}`].status);
 		}
 	}
 }

 function totalCompletedTrackbar(){
   let length = 0;
   let totalQuestions = $("#quizTotalQuestions").val()
   for(let i = 1 ; i <= parseInt(totalQuestions) ; i++){
    if($(`.quizForm${i}`).attr("data-form-status") == 'completed'){
      length++;
    }
   }
   let completed = (length/ parseInt(totalQuestions))*100;
   $(".checkout-progress__bar").css("width",`${completed}%`);
 }

 



  // All the quiz in a object
      let quizObject = localStorage.getItem("quiz") ? JSON.parse(localStorage.getItem("quiz")): 
      {
        q1 : {gender : 'male', type:'personalData'}
      };

      // Arrows classes
      let activeRightArrow = '/questionaire_assets/images/right-arrow-active-70be34bb256e8c26e85143fbe2e11777aa52b83907f047093762b9b767dec96c.svg';
      let inactiveRightArrow = '/questionaire_assets/images/right-arrow-bw-828af4f44495c1ac4f9c42e613605d5133c5bca4afea4e8cfe4ee4145d1710ca.svg';
      let inactiveLeftArrow = 'questionaire_assets/images/left-arrow-bw-dcaf5030845432e3aad8ef033b4e1411.svg';
      let activeLeftArrow   = 'questionaire_assets/images/left-arrow-active-cfa545aa437b49f0ed8c5b29b212f0f0.svg';
      let leftArrowSelector = $(".left-arrow-anchor");
      let rightArrowSelector = $(".right-arrow-anchor");

      function getSetQuizData(parentContainer, quizNo){
      let parent = $(parentContainer);
      let storedData = JSON.parse(localStorage.getItem("quiz"));
      

      for(let i = 1 ; i <= parseInt($("#quizTotalQuestions").val()); i++){
        if(storedData && storedData[`q${i}`] && storedData[`q${i}`].status == 'completed'){
          $(`.quizForm${i}`).attr("data-form-status",'completed');
        }
      }
      totalCompletedTrackbar();

      if(!storedData || !storedData[`q${quizNo}`]) {
        console.log("NO data found");
        return;
      }

      quizObject[`q${quizNo}`] = storedData[`q${quizNo}`];
      // For the mcq type questions
      if(parent.attr("data-form-type") == 'mcq'){
        if(parent.attr("data-form-status") == 'completed'){
          activateNextButton();
        }else{
          deactivateNextButton();
        }
        let totalQuestions = parent.attr("data-totalQuestion-box");
        for(let i = 1 ; i <= parseInt(totalQuestions); i++){
            let questionInput = "."+parent.attr("data-questions-box-base-name")+i;
            let answerInput   = parent.find(questionInput).attr("data-answer-parentSelector");
            let baseAnswerInput = parent.find(questionInput).attr("data-answer-box-base");
            let totalAnswers  = parent.find(questionInput).attr("data-total-answers");

            // For such questions where there is no possible answers
            if(storedData[`q${quizNo}`] && storedData[`q${quizNo}`][`possibleAnswers${i}`] == ''){
              if(storedData[`q${quizNo}`].status == 'completed'){
                 console.log(storedData[`q${quizNo}`][`specificAnswer${i}`]);
                 console.log(parent.find(`.specificAnswerBox${i}`).attr("classs"));
                 parent.find(`.specificAnswerBox${i}`).val(storedData[`q${quizNo}`][`specificAnswer${i}`]);
              }
            }

            // For single type questions
            else if(!storedData[`q${quizNo}`][`selectionType${i}`] ||storedData[`q${quizNo}`][`selectionType${i}`]  == 'single'){
            	for(let j = 1 ; j <= parseInt(totalAnswers); j++){
	              if(parent.find(answerInput).find(`.${baseAnswerInput}${j}`).val() == storedData[`q${quizNo}`][`selectedAnswer${i}`] && 
	              	 !storedData[`q${quizNo}`][`specificAnswer${i}`]
	              ){
	                parent.find(answerInput).find(`.${baseAnswerInput}${j}`).siblings("label").addClass('active-this');
	                parent.find(answerInput).find(`.${baseAnswerInput}${j}`).prop("checked",true);
	              }
	              else if(
	              	parent.find(answerInput).find(`.${baseAnswerInput}${j}`).val() == storedData[`q${quizNo}`][`selectedAnswer${i}`] && 
	              	 storedData[`q${quizNo}`][`specificAnswer${i}`]
	              	){
	              	parent.find(answerInput).find(`.${baseAnswerInput}${j}`).siblings("label").addClass('active-this');
	                parent.find(answerInput).find(`.${baseAnswerInput}${j}`).prop("checked",true);
	                parent.find(
	                	parent.find(answerInput).find(`.${baseAnswerInput}${j}`).attr("data-specific-answer-box-target")
	                ).val(storedData[`q${quizNo}`][`specificAnswer${i}`]);
	                parent.find(
	                	parent.find(answerInput).find(`.${baseAnswerInput}${j}`).attr("data-specific-answer-box-target")
	                ).show();
	              }
	            }
            }else{
            	let allAnswerArray = storedData[`q${quizNo}`][`selectedAnswer${i}`].split("@@");
            	for(let j = 1 ; j <= parseInt(totalAnswers); j++){
	              if(allAnswerArray.includes(parent.find(answerInput).find(`.${baseAnswerInput}${j}`).val())){
	                parent.find(answerInput).find(`.${baseAnswerInput}${j}`).siblings("label").addClass('active-this');
	                parent.find(answerInput).find(`.${baseAnswerInput}${j}`).prop("checked",true);
                  if(storedData && storedData[`q${quizNo}`] && storedData[`q${quizNo}`][`specificAnswer${i}`]){
                    (parent.find(parent.find(answerInput).find(`.eachAnswer${j}`).attr('data-specific-answer-box-target')).val(storedData[`q${quizNo}`][`specificAnswer${i}`]));
                  }
	              }
	            }
            }
        }
      }

      
    }

      //Some common methods 
      $(document).ready(function() {
            // For limiting the date before 18
            var maxDate = new Date();
            maxDate.setFullYear(maxDate.getFullYear() - 18);
            var maxDateString = maxDate.toISOString().split('T')[0];
            $('.before18').attr('max', maxDateString);

            // For masking the phone number 
            $('.phoneMasking').on('input', function() {
              var input = $(this).val();
              input = input.replace(/\D/g, ''); // Remove non-numeric characters
              var formatted = '';
              if (input.length >= 1) {
                formatted += '(' + input.substring(0, 3);
              }
              if (input.length >= 4) {
                formatted += ') ' + input.substring(3, 6);
              }
              if (input.length >= 7) {
                formatted += '-' + input.substring(6, 10);
              }
              $(this).val(formatted);
            });

            $("#quizStepTracker").val(localStorage.getItem("currentPage") ? localStorage.getItem('currentPage'): 1);

            //On initial loading , check if the current form is filled up or not ?
            let currentStep = $("#quizStepTracker").val();
            let storedData = JSON.parse(localStorage.getItem("quiz"));
            setFormStatus(1,10);
            getSetQuizData(`.quizForm${currentStep}`, currentStep);
            if(storedData && storedData[`q${currentStep}`]){
              $(`.quizForm${currentStep}`).attr("data-form-status",storedData[`q${currentStep}`].status);
            }

            if($(`.quizForm${currentStep}`).attr("data-form-status") == 'pending'){
              rightArrowSelector.addClass("inactive");
              rightArrowSelector.find("img").attr("src",inactiveRightArrow);
            }else if($(`.quizForm${currentStep}`).attr("data-form-status") == 'completed'){
              rightArrowSelector.removeClass("inactive");
              rightArrowSelector.find("img").attr("src",activeRightArrow);
            }
            if($(`.quizForm${currentStep}`).attr("data-prev") == 'null'){
              leftArrowSelector.hide();
            }else{
              leftArrowSelector.show();
            }

            if($(`.quizForm${currentStep}`).attr("data-next") == 'null'){
              rightArrowSelector.hide();
            }else{
              rightArrowSelector.show();
            }

            $(".gender").parent("label").removeClass('bg-link-active text-white');

            if(quizObject.q1.gender =='male'){
              $(".male").parents("label").addClass("bg-link-active text-white")
            }else if(quizObject.q1.gender == 'female'){
              $(".female").parents("label").addClass("bg-link-active text-white")
            }

            if(quizObject.q1.status == 'completed'){
              $("#user_demographic_date_of_birth").val(quizObject.q1.dob);
              $("#user_demographic_phone").val(quizObject.q1.phone);
              $("#user_demographic_state_id").val(quizObject.q1.state);
            }
            
            if(!localStorage.getItem("currentPage")){
              localStorage.setItem("currentPage", '1');
            }

            $(".commonQuizForm").hide(function(){
                $(`.quizForm${localStorage.getItem("currentPage")}`).show();
            });            
      });

      // For changing the gender 
      $(".gender").click(function(){
        $(".gender").parent("label").removeClass('bg-link-active text-white');
        $(this).parents("label").addClass("bg-link-active text-white")
        quizObject.q1.gender = $(this).val();
      })



      $(".quizForm1 input, .quizForm1 select").change(function(){
          // Checking each field is all are field
          if($("#user_demographic_date_of_birth").val() != '' && $("#user_demographic_phone").val() != ''
              && $("#user_demographic_state_id").val() != ''
            ){
            rightArrowSelector.removeClass("inactive");
            rightArrowSelector.find("img").attr("src",activeRightArrow);
            $(".quizform1").attr("data-form-status","completed");
            quizObject.q1.dob=$("#user_demographic_date_of_birth").val();
            quizObject.q1.phone = $("#user_demographic_phone").val();
            quizObject.q1.state = $("#user_demographic_state_id").val();
          }else{
            rightArrowSelector.addClass("inactive");
            rightArrowSelector.find("img").attr("src",inactiveRightArrow);
            $(".quizform1").attr("data-form-status","pending");
          }
          totalCompletedTrackbar();
      });

      function activateNextButton(){
          rightArrowSelector.removeClass("inactive");
          rightArrowSelector.find("img").attr("src",activeRightArrow);
          rightArrowSelector.show();        
      }

      function deactivateNextButton(){
        rightArrowSelector.addClass("inactive");
        rightArrowSelector.find("img").attr("src",inactiveRightArrow);
        rightArrowSelector.show();
      }

      function showPrevButton(){
          leftArrowSelector.removeClass("inactive");
          leftArrowSelector.css("background-image",activeLeftArrow);
          leftArrowSelector.show();
      }

      function hidePrevButton(){
        leftArrowSelector.hide();
      }

      function nextQuizPage(currentPage, pageToShow){
        if(pageToShow != 1){
          let storedData = JSON.parse(localStorage.getItem("quiz"));
      		if(storedData && storedData[`q${pageToShow}`]) {
          		getSetQuizData(`.quizForm${pageToShow}`, pageToShow);
      		}
        }
        $(`.quizForm${currentPage}`).fadeOut(400,function(){
          $(`.quizForm${pageToShow}`).fadeIn(300, function(){
              $('html, body').animate({
                  scrollTop:  $(`.quizForm${pageToShow}`).offset().top
              }, 200);
          });
          quizObject[`q${currentPage}`].status = 'completed';
          $("#quizStepTracker").val(pageToShow);
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          localStorage.setItem("currentPage",pageToShow);
        });

        if($(`.quizForm${pageToShow}`).attr("data-prev") != 'null'){
          showPrevButton();
        }
        if($(`.quizForm${pageToShow}`).attr("data-form-status") == 'completed' ||
            (quizObject && quizObject[`q${pageToShow}`] &&  quizObject[`q${pageToShow}`].status == 'completed')
          ){
          activateNextButton();
          $(`.quizForm${pageToShow}`).attr("data-form-status","completed");
        }else{
          deactivateNextButton();
          $(`.quizForm${pageToShow}`).attr("data-form-status","pending");
        }
      }

      function prevQuizPage(currentPage, pageToShow){
      	if(pageToShow != 1){
          let storedData = JSON.parse(localStorage.getItem("quiz"));
      		if(storedData && storedData[`q${pageToShow}`]) {
          		getSetQuizData(`.quizForm${pageToShow}`, pageToShow);
      		}
        }
        $(`.quizForm${currentPage}`).fadeOut(400, function(){
          $(`.quizForm${pageToShow}`).fadeIn(300, function(){
            $('html, body').animate({
                  scrollTop:  $(`.quizForm${pageToShow}`).offset().top
              }, 200);
          });
          // quizObject[`q${currentPage}`].status = 'completed';
          $("#quizStepTracker").val(pageToShow);
          localStorage.setItem("quiz",JSON.stringify(quizObject));
          localStorage.setItem("currentPage",pageToShow);
        });

        if($(`.quizForm${pageToShow}`).attr("data-prev") != 'null'){
          showPrevButton();
        }
        else{
          hidePrevButton();
        }
        if($(`.quizForm${pageToShow}`).attr("data-form-status") == 'completed' || 
          (quizObject && quizObject[`q${pageToShow}`] &&  quizObject[`q${pageToShow}`].status == 'completed')
          ){
          activateNextButton();
          $(`.quizForm${pageToShow}`).attr("data-form-status","completed");
        }else{
          deactivateNextButton();
          $(`.quizForm${pageToShow}`).attr("data-form-status","pending");
        }
      }

      rightArrowSelector.click(function(){
        if($(this).hasClass("inactive") || $(`.quizForm${$(".quizStepTracker").val()}`).attr("data-form-status") === 'pending'){
          showSnackbar("All fields are required");
        }
        else{
          let totalQuiz = $("#quizTotalQuestions").val();
          if(totalQuiz == $("#quizStepTracker").val()){
            $(".loadingContainer").fadeIn();
            showSnackbar("Please wait");
            $.ajax({
              url : "../../saveQuestionaire.php",
              method : "POST",
              data : {
                questionaires : localStorage.getItem("quiz")
              },
              success : function(res){
                res = JSON.parse(res);
                if(res.status == 'updated'){
                  localStorage.clear();
                  window.location.href = '/checkout';
                  return;
                }else{
                  $(".loadingContainer").fadeOut();
                  snackbar(res.error);
                }
              }
            })
          }
          if($(`.quizForm${$("#quizStepTracker").val()}`).attr("data-next") != 'null'){
            nextQuizPage($("#quizStepTracker").val(),$(`.quizForm${$("#quizStepTracker").val()}`).attr("data-next"));
          }
        }
      });


      leftArrowSelector.click(function(){
        if($(`.quizForm${$("#quizStepTracker").val()}`).attr("data-prev") != 'null'){
          prevQuizPage($("#quizStepTracker").val(),$(`.quizForm${$("#quizStepTracker").val()}`).attr("data-prev"))
        }
      })

    function setQuizData(parentContainer , quizNo){
      // console.log("CALLED");
      let parent = $(parentContainer);
      // For the mcq type questions
      if(parent.attr("data-form-type") == 'mcq'){
        if(parent.attr("data-form-status") == 'completed'){
          activateNextButton();
        }else{
          deactivateNextButton();
        }

        
        setTimeout(function(){
        	if(parent.hasClass(parentContainer.replace(".",""))){
            let totalQuestions = parent.attr("data-totalQuestion-box");
            let tempAnsCount = 0;
            quizObject[`q${quizNo}`]  ={};
            for(let i = 1 ; i <= parseInt(totalQuestions); i++){
                let questionInput = "."+parent.attr("data-questions-box-base-name")+i;
                if(parent.find(questionInput).attr("data-possible-answers") == ''){
                  if(parent.find(`.specificAnswerBox${i}`).val() != '')  {
                    quizObject[`q${quizNo}`][`question${i}`] = parent.find(questionInput).attr("data-question");
                    quizObject[`q${quizNo}`][`possibleAnswers${i}`] = '';
                    quizObject[`q${quizNo}`][`specificAnswer${i}`] = parent.find(`.specificAnswerBox${i}`).val();
                    tempAnsCount++;
                  }
                }
                else if(parent.find(questionInput).attr("data-selection-type") == 'single'){
                  // console.log("Under single ");
                	let answerInput   = parent.find(questionInput).attr("data-answer-parentSelector");
	                let baseAnswerInput = parent.find(questionInput).attr("data-answer-box-base");
	                let totalAnswers  = parent.find(questionInput).attr("data-total-answers");
	                quizObject[`q${quizNo}`]['question'+i] = parent.find(questionInput).attr("data-question");
	                quizObject[`q${quizNo}`][`possibleAnswers${i}`] = parent.find(questionInput).attr("data-possible-answers");
	                quizObject[`q${quizNo}`][`selectedAnswer${i}`] = '';
	                for(let j = 1 ; j <= parseInt(totalAnswers); j++){
	                  if(parent.find(answerInput).find(`.${baseAnswerInput}${j}`).prop('checked') && 
	                  	 !parent.find(answerInput).find(`.${baseAnswerInput}${j}`).attr('data-specific-answer') 
	                  	){ // For non specific answers
	                    quizObject[`q${quizNo}`][`selectedAnswer${i}`] = parent.find(answerInput).find(`.${baseAnswerInput}${j}`).val();
	                    tempAnsCount++;
	                  }
	                  else if(parent.find(answerInput).find(`.${baseAnswerInput}${j}`).prop('checked') && 
	                  	 parent.find(answerInput).find(`.${baseAnswerInput}${j}`).attr('data-specific-answer') == 'true'){
	                  	// For specific answers
	                  	if(
	                  		parent.find(`.specificAnswerBox${j}`).val()
	                  		!= ''
	                  	  ){
	                  	  	quizObject[`q${quizNo}`][`selectedAnswer${i}`] = parent.find(answerInput).find(`.${baseAnswerInput}${j}`).val();
	                  	  	quizObject[`q${quizNo}`][`specificAnswer${i}`] = parent.find(`.specificAnswerBox${j}`).val();
	                  		tempAnsCount++;
	                  	}
          						else if(
          							parent.find(`.specificAnswerBox${j}`).val()
          	                  		== ''
          	                  		&& parent.find(answerInput).find(`.${baseAnswerInput}${j}`).prop('checked')
          						){
          	                  		console.log("EMPTY");

          							quizObject[`q${quizNo}`][`selectedAnswer${i}`] = parent.find(answerInput).find(`.${baseAnswerInput}${j}`).val();
          	                    	quizObject[`q${quizNo}`][`specificAnswer${i}`] = parent.find(`.specificAnswerBox${j}`).val();
          						}	                  	
	                  }
	                }
                }else{
                	let answerInput   = parent.find(questionInput).attr("data-answer-parentSelector");
	                let baseAnswerInput = parent.find(questionInput).attr("data-answer-box-base");
	                let totalAnswers  = parent.find(questionInput).attr("data-total-answers");
	                quizObject[`q${quizNo}`]['question'+i] = parent.find(questionInput).attr("data-question");
	                quizObject[`q${quizNo}`][`possibleAnswers${i}`] = parent.find(questionInput).attr("data-possible-answers");
	                quizObject[`q${quizNo}`][`selectedAnswer${i}`] = '';
	                quizObject[`q${quizNo}`][`selectionType${i}`] = 'multiple';

	                for(let j = 1 ; j <= parseInt(totalAnswers); j++){

	                  if(parent.find(answerInput).find(`.${baseAnswerInput}${j}`).prop('checked')){
	                    quizObject[`q${quizNo}`][`selectedAnswer${i}`] += parent.find(answerInput).find(`.${baseAnswerInput}${j}`).val()+"@@";
                      if(parent.find(answerInput).find(`.${baseAnswerInput}${j}`).val() =='Other'){
                        if(parent.find(`.specificAnswerBox${j}`).val() != ''){
                          quizObject[`q${quizNo}`][`specificAnswer${i}`] = parent.find(`.specificAnswerBox${j}`).val();
                          tempAnsCount++;
                        }
                      }else{
	                     tempAnsCount++;
                      }
	                  }
	                }
                }
            }  
            console.log(tempAnsCount , totalQuestions)          ;
            if(tempAnsCount >= totalQuestions){
              activateNextButton();
              parent.attr("data-form-status",'completed');
              quizObject[`q${quizNo}`].status="completed";
            }else{
              deactivateNextButton();
              parent.attr("data-form-status",'pending');
              quizObject[`q${quizNo}`].status="pending";
            }
            localStorage.setItem("quiz",JSON.stringify(quizObject));
            totalCompletedTrackbar();
        }	
        },300);
        
      }
    }





$(".quizForm2 input, .quizForm3 input, .quizForm4 input , .quizForm5 input, .quizForm6 input , .quizForm7 input , .quizForm8 input , .quizForm9 input , .quizForm10 input , .quizForm11 input, .quizForm12 input , .quizForm13 input , .quizForm14 input  , .quizForm16 input").click(function(){
      let parent = $(this).attr('data-parent-section');
      console.log("RUNNING FOR QUIZFORM3");
      setQuizData(parent, $("#quizStepTracker").val());
    })


var specificAnswerIdentifier ;

$(document).ready(function(){
	$(".specificAnswerBox").keyup(function(e){
		clearTimeout(specificAnswerIdentifier);
		let currentQuiz = $("#quizStepTracker").val();
    let self = $(this);
		if(quizObject[`q${currentQuiz}`]){
			quizObject[`q${currentQuiz}`][`specificAnswer${$(this).attr("data-question-no")}`] = e.target.value;
		}
		
		 specificAnswerIdentifier = setTimeout(function(){
			localStorage.setItem("quiz",JSON.stringify(quizObject));
			let parent = self.attr('data-parent-section');
			setQuizData(parent, $("#quizStepTracker").val());		
		},1000);
	})	
})
