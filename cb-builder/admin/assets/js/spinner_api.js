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
         $('#main-settings').validate({
             rules: {
                 use_spinned_text: {
                     required: true
                 },
                 enable_chimp_rewritter_content: {
                     required: true
                 },
                 enable_chimp_rewritter_twitter: {
                     required: true
                 },
                 cr_account_email: {
                     required: true
                 },
                 cr_api_key: {
                     required: true
                 },
                 cr_aid: {
                     required: true
                 },
                 cr_synonym_replacement_quality: {
                     required: true
                 },
                 cr_phrase_replacement_quality: {
                     required: true
                 },
                 display_auto_content: {
                     required: true
                 },
                 cr_rewrite_sentences: {
                     required: true
                 }
             },
             messages: {
                 use_spinned_text: {
                     required: "Please choose if use spinned text.",
                 },
                 enable_chimp_rewritter_content: {
                     required: "Please choose if enable Chimp Rewritter for content.",
                 },
                 enable_chimp_rewritter_twitter: {
                     required: "Please choose if enable Chimp Rewritter for twitter.",
                 },
                 cr_account_email: {
                     required: "Please enter your account email.",
                 },
                 cr_api_key: {
                     required: "Please enter your API key.",
                 },
                 cr_aid: {
                     required: "Please enter your application ID.",
                 },
                 cr_synonym_replacement_quality: {
                     required: "Please select synonym replacement quality.",
                 },
                 cr_phrase_replacement_quality: {
                     required: "Please select phrase replacement quality.",
                 },
                 display_auto_content: {
                     required: "Please choose if display auto-content.",
                 },
                 cr_rewrite_sentences: {
                     required: "Please select if automatically rewrite sentences.",
                 }
             }
         });
     });

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



