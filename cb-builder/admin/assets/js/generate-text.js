     $(document).ready(function () {
         $('body').tooltip({
             selector: '[data-toggle="tooltip"]'
         });
     });
     $(document).ready(function () {
         $('body').popover({
             selector: '[data-toggle="popover"]', trigger:'hover', placement:'top'
         });
     });

      // Process confirm modals actions
      function SetConfirmAction(x) {
	 if (x){
          document.listform.form_action.value = x;
          document.listform.submit();	
        }
	 else {
	   return false;
	 }
      }

     // JQuery validate form
     $(document).ready(function () {
         jQuery.validator.setDefaults({
             errorPlacement: function (error, element) {
                 if (element.parent().hasClass('input-prepend') || element.parent().hasClass('input-group')) {
                     error.insertAfter(element.parent());
                 } else {
                     error.insertAfter(element);
                 }
             },
             errorElement: "small",
             wrapper: "div",
             highlight: function (element) {
                 $(element).closest('.form-group').addClass('has-error');
             },
             success: function (element) {
                 $(element).closest('.form-group').removeClass('has-error');
             }
         });
     });

     // JQuery validate rules
     $(document).ready(function () {

         $('#generate-text').validate({
             rules: {
                 text_string: {
                     required: true
                 },
                 text_orientation: {
                     required: true
                 },
                 text_permutations: {
                     required: true
                 }
             },
             messages: {
                 text_string: {
                     required: "Please enter a string."
                 },
                 text_orientation: {
                     required: "Please select an orientation."
                 },
                 text_permutations: {
                     required: "Please enter a permutation number."
                 }
             }
         });
         $('#manual-text').validate({
             rules: {
                 manual_orientation: {
                     required: true
                 },
                 manual_names: {
                     required: true
                 }
             },
             messages: {
                 manual_orientation: {
                     required: "Please enter a permutation number."
                 },
                 manual_names: {
                     required: "Please enter at least (1) entry."
                 }
             }
         });
         $('#generate-text-twitter').validate({
             rules: {
                 text_string: {
                     required: true
                 },
                 model_status: {
                     required: true
                 },
                 text_orientation: {
                     required: true
                 },
                 text_permutations: {
                     required: true
                 }
             },
             messages: {
                 text_string: {
                     required: "Please enter a string."
                 },
                 model_status: {
                     required: "Please select a model status."
                 },
                 text_orientation: {
                     required: "Please select an orientation."
                 },
                 text_permutations: {
                     required: "Please enter a permutation number."
                 }
             }
         });
         $('#manual-text-twitter').validate({
             rules: {
                 manual_orientation: {
                     required: true
                 },
                 manual_model_status: {
                     required: true
                 },
                 manual_names: {
                     required: true
                 }
             },
             messages: {
                 manual_orientation: {
                     required: "Please enter a permutation number."
                 },
                 manual_model_status: {
                     required: "Please select a model status."
                 },
                 manual_names: {
                     required: "Please enter at least (1) entry."
                 }
             }
         });
     });

     // Display results
     function display_result(){
          nn = $('[name|=text_string]').val();
          var is_valid = $('#textTitle').valid();
          if (!is_valid) {return false;} 
          $.post("./calculate_permutations.php?flag=1",{'text_string': nn}, function(data) {
              $('#textResult').val(data);
          });
     }

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);