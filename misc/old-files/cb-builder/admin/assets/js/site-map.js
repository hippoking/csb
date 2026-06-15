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
                 enable_site_map: {
                     required: true
                 },
                 check_frequency: {
                     required: true
                 },
                 priority: {
                     required: true
                 },
                 max_records: {
                     required: true
                 },
                 ping_google: {
                     required: true
                 },
                 ping_frequency: {
                     required: true
                 }
             },
             messages: {
                 enable_site_map: {
                     required: "Please choose if enable site map.",
                 },
                 check_frequency: {
                     required: "Please enter a check frequency.",
                 },
                 priority: {
                     required: "Please enter a priority.",
                 },
                 max_records: {
                     required: "Please enter a max records.",
                 },
                 ping_google: {
                     required: "Please choose if ping google.",
                 },
                 ping_frequency: {
                     required: "Please enter a ping frequency.",
                 }
             }
         });
     });

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



