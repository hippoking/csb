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
                 enable_auto_twitting: {
                     required: true
                 },
                 add_model_name: {
                     required: true
                 },
                 model_name_ratio: {
                     required: true
                 },
                 hashtag_ratio: {
                     required: true
                 },
                 link_ratio: {
                     required: true
                 },
                 content_ratio: {
                     required: true
                 }
             },
             messages: {
                 enable_auto_twitting: {
                     required: "Please choose if enable auto-twitting.",
                 },
                 add_model_name: {
                     required: "Please choose if add model's name.",
                 },
                 model_name_ratio: {
                     required: "Please select add name ratio.",
                 },
                 hashtag_ratio: {
                     required: "Please select add hashtag ratio.",
                 },
                 link_ratio: {
                     required: "Please select add link ratio.",
                 },
                 content_ratio: {
                     required: "Please select add filler content ratio.",
                 }
             }
         });
     });

     // Collapse section 2 & show section 1
     function show_one(){
         $('#main-settings').find('input[name="model_name_ratio"]').removeAttr('disabled');
	  document.getElementById('div_name_ratio').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_two(){
         $('#main-settings').find('input[name="model_name_ratio"]').attr("disabled", "disabled");
	  document.getElementById('div_name_ratio').style.display='none';
     };

     // Hide and show if isset($editdata[])
     function display_name_ratio(status){
         if (status == "1"){
             show_one();
         }
         if (status == "2"){
             show_two();
         }
     }

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



