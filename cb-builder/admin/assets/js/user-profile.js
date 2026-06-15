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
         $('#user-profile').validate({
             rules: {
                 user_name: {
                     required: true
                 },
                 new_password: {
                     required: true,
                     minlength: 6,
                     maxlength: 25
                 },
                 new_password_2: {
                     required: true,
                     minlength: 6,
                     maxlength: 25
                 }
             },
             messages: {
                 user_name: {
                     required: "Please enter a user name.",
                 },
                 new_password: {
                     required: "Please enter a new password.",
                     minlength: "Password must consist of at least 5 characters."
                 },
                 new_password_2: {
                     required: "Please repeat your password.",
                     minlength: "Password must consist of at least 5 characters."
                 }
             }
         });
     });

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



