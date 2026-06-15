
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

         $('#login-action').validate({
             rules: {
                 user_name: {
                     required: true
                 },
                 password: {
                     required: true
                 }
             },
             messages: {
                 user_name: {
                     required: "Please enter a username."
                 },
                 password: {
                     required: "Please enter a password."
                 }
             }
         });
     });
