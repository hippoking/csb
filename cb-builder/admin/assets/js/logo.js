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
         $('#manual-text').validate({
             rules: {
                 enable_logo_image: {
                     required: true
                 }
             },
             messages: {
                 enable_logo_image: {
                     required: "Please select if enable logo image.",
                 }
             }
         });
     });

     // Collapse section 2 & show section 1
     function show_one(){
         $('#manual-text').find('input[name="creative_file"]').attr("disabled", "disabled");
         $('#manual-text').find('input[name="logo_text"]').removeAttr('disabled');
	  document.getElementById('div_upload_logo').style.display='none';
	  document.getElementById('div_logo_text').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_two(){
         $('#manual-text').find('input[name="logo_text"]').attr("disabled", "disabled");
         $('#manual-text').find('input[name="creative_file"]').removeAttr('disabled');
	  document.getElementById('div_logo_text').style.display='none';
	  document.getElementById('div_upload_logo').style.display='block';
     };

     // Hide and show if isset($editdata[])
     function display_logo_image(status){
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



