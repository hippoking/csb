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
                 display_footer_links: {
                     required: true
                 },
                 display_randomly: {
                     required: true
                 }
             },
             messages: {
                 display_footer_links: {
                     required: "Please select if display footer links.",
                 },
                 display_randomly: {
                     required: "Please select if display randomly.",
                 }
             }
         });
     });

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



