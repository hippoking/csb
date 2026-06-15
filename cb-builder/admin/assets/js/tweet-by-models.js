     // Tooltips
     $(document).ready(function () {
         $('body').tooltip({
             selector: '[data-toggle="tooltip"]'
         });
     });

     // Popovers
     $(document).ready(function () {
         $('body').popover({
             selector: '[data-toggle="popover"]', trigger:'hover', placement:'right'
         });
     });

      // Process confirm modals actions
      function SetConfirmAction(x) {
        if (x){
	   if (x == 'Delete'){
            document.listforms.form_actions.value = x;
            document.listforms.submit();
	   }
	   if (x == 'Fetch'){
            document.listform.form_action.value = x;
            document.listform.submit();
	   }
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
		   return false
             },
             success: function (element) {
                 $(element).closest('.form-group').removeClass('has-error');
		   return false
             }
         });
     });

     // JQuery validate rules
     $(document).ready(function () {
         $('#manual-text').validate({
             rules: {
                 manual_category: {
                     required: true
                 },
                 manual_names: {
                     required: true
                 }
             },
             messages: {
                 manual_category: {
                     required: "Please select a category.",
                 },
                 manual_names: {
                     required: "Please enter at least one model name.",
                 }
             }
         });
     });

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



