     $(document).ready(function () {
         $('body').tooltip({
             selector: '[data-toggle="tooltip"]'
         });
     });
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
             },
             success: function (element) {
                 $(element).closest('.form-group').removeClass('has-error');
             }
         });
     });

     // JQuery validate rules
     $(document).ready(function () {

         $('#disable-model').validate({
             rules: {
                 user_email: {
                     required: true
                 }
             },
             messages: {
                 user_email: {
                     required: "Please enter a model name."
                 }
             }
         });

         $('#enable-model').validate({
             rules: {
                 user_email: {
                     required: true
                 }
             },
             messages: {
                 user_email: {
                     required: "Please enter a model name."
                 }
             }
         });
     });

     // Autocomplete search
     $(function() {
         $( "#modelEnabled" ).autocomplete({
             source: 'model_enable_exec.php'
         });
         $( "#modelDisabled" ).autocomplete({
             source: 'model_disable_exec.php'
         });
     });

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);