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
                 current_url: {
                     required: true
                 },
                 image_folder: {
                     required: true
                 },
                 select_aggregator: {
                     required: true
                 },
                 white_label_url: {
                     required: true
                 },
                 affiliate_url: {
                     required: true
                 },
                 enable_sub_directory: {
                     required: true
                 },
                 sub_directory_folder: {
                     required: true
                 },
                 program_type: {
                     required: true
                 },
                 display_type: {
                     required: true
                 },
                 not_found_display_type: {
                     required: true
                 }
             },
             messages: {
                 current_url: {
                     required: "Please enter your site URL.",
                 },
                 image_folder: {
                     required: "Please enter an image folder.",
                 },
                 select_aggregator: {
                     required: "Please select where to send traffic.",
                 },
                 white_label_url: {
                     required: "Please enter a white label URL.",
                 },
                 affiliate_url: {
                     required: "Please enter an affiliate code.",
                 },
                 enable_sub_directory: {
                     required: "Please select if enable sub-directory.",
                 },
                 sub_directory_folder: {
                     required: "Please enter a folder name.",
                 },
                 program_type: {
                     required: "Please choose program type.",
                 },
                 display_type: {
                     required: "Please select display type.",
                 },
                 not_found_display_type: {
                     required: "Please select if you want to display an image or an iframe.",
                 }
             }
         });
     });

     // Category_targeting - Check all checkbox by default
     function category_checkbox(status){
	 if (status=="off"){
           $(".firstCatego").prop('checked', true);
	 }
     }

     // Category_targeting - Check all checkbox by default
     function category_checkbox_t(status){
	 if (status=="off"){
           $(".firstCategoT").prop('checked', true);
	 }
     }

     // Check and Uncheck all Categories
     $(document).ready(function(){

        $("#checkAllCategories").attr("data-type", "check");
        $("#checkAllCategories").click(function(){
           if ($("#checkAllCategories").attr("data-type")==="check"){
              $(".firstCatego").prop("checked", true);
           }
           else {
              $(".firstCatego").prop("checked", false);
		$("#checkAllCategories").attr("data-type", "check");
           }
	 }) 
        $('#uncheckAllCategories').click(function(){
           $(".firstCatego").prop('checked', false);
        })
     });

     // Check and Uncheck all Categories
     $(document).ready(function(){

        $("#checkAllCategoriesT").attr("data-type", "check");
        $("#checkAllCategoriesT").click(function(){
           if ($("#checkAllCategoriesT").attr("data-type")==="check"){
              $(".firstCategoT").prop("checked", true);
           }
           else {
              $(".firstCategoT").prop("checked", false);
		$("#checkAllCategoriesT").attr("data-type", "check");
           }
	 }) 
        $('#uncheckAllCategoriesT').click(function(){
           $(".firstCategoT").prop('checked', false);
        })
     });

     // Collapse section 2 & show section 1
     function show_one(){
         $('#main-settings').find('input[name="white_label_url"]').removeAttr('disabled');
         $('#main-settings').find('input[name="tracking_code"]').removeAttr('disabled');
         $('#main-settings').find('input[name="program_type"]').attr("disabled", "disabled");
	  document.getElementById('div_program_type').style.display='none';
	  document.getElementById('div_white_label').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_two(){
         $('#main-settings').find('input[name="white_label_url"]').attr("disabled", "disabled");
         $('#main-settings').find('input[name="tracking_code"]').attr("disabled", "disabled");
         $('#main-settings').find('input[name="program_type"]').removeAttr('disabled');
	  document.getElementById('div_white_label').style.display='none';
	  document.getElementById('div_program_type').style.display='block';
     };

     // Reset forms on button click
     function clear_form(){
         $('#main-settings').find('input[name="white_label_url"]').attr("disabled", "disabled");
         $('#main-settings').find('input[name="tracking_code"]').attr("disabled", "disabled");
         $('#main-settings').find('input[name="program_type"]').attr("disabled", "disabled");
	  document.getElementById('div_program_type').style.display='none';
	  document.getElementById('div_white_label').style.display='none';
     };

     // Collapse section 2 & show section 1
     function show_three(){
         $('#main-settings').find('input[name="which_filler_content"]').attr("disabled", "disabled");
         $('#main-settings').find('input[name="truncate_filler_content"]').attr("disabled", "disabled");
	  document.getElementById('div_filler_content').style.display='none';
     };

     // Collapse section 1 & show section 2
     function show_four(){
         $('#main-settings').find('input[name="which_filler_content"]').removeAttr('disabled');
         $('#main-settings').find('input[name="truncate_filler_content"]').removeAttr('disabled');
	  document.getElementById('div_filler_content').style.display='block';
     };

     // Reset forms on button click
     function clear_forms(){
         $('#main-settings').find('input[name="which_filler_content"]').attr("disabled", "disabled");
         $('#main-settings').find('input[name="truncate_filler_content"]').attr("disabled", "disabled");
	  document.getElementById('div_white_label').style.display='none';
	  document.getElementById('div_affiliate_url').style.display='none';
     };

     // Collapse section 2 & show section 1
     function show_five(){
         $('#main-settings').find('input[name="sub_directory_folder"]').removeAttr('disabled');
	  document.getElementById('div_sub_directory').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_six(){
         $('#main-settings').find('input[name="sub_directory_folder"]').attr("disabled", "disabled");
	  document.getElementById('div_sub_directory').style.display='none';
     };

     // Collapse section 2 & show section 1
     function show_seven(){
	  document.getElementById('div_fillers').style.display='none';
     };

     // Collapse section 1 & show section 2
     function show_height(){
	  document.getElementById('div_fillers').style.display='block';
     };

     // Collapse section 2 & show section 1
     function show_thirteen(){
	  document.getElementById('div_auto_size').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_fourteen(){
	  document.getElementById('div_auto_size').style.display='none';
     };

     // Collapse section 2 & show section 1
     function show_fithteen(){
	  document.getElementById('div_filler_iframe').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_sixteen(){
	  document.getElementById('div_filler_iframe').style.display='none';
     };

     // Collapse section 2 & show section 1
     function show_seventeen(){
	  document.getElementById('div_clean_database').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_eightteen(){
	  document.getElementById('div_clean_database').style.display='none';
     };

     // Collapse section 2 & show section 1
     function show_nineteen(){
	  document.getElementById('div_404_display_type').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_twenty(){
	  document.getElementById('div_404_display_type').style.display='none';
     };

     // Hide and show if isset($editdata[])
     function display_404_type(status){
         if (status == "1"){
             show_nineteen();
         }
         if (status == "2"){
             show_twenty();
         }
     }

     // Hide and show if isset($editdata[])
     function display_back_up(status){
         if (status == "1"){
             show_seventeen();
         }
         if (status == "2"){
             show_eightteen();
         }
     }

     // Hide and show if isset($editdata[])
     function display_filler_iframe(status){
         if (status == "1"){
             show_fithteen();
         }
         if (status == "2"){
             show_sixteen();
         }
     }

     // Hide and show if isset($editdata[])
     function display_auto_size(status){
         if (status == "1"){
             show_thirteen();
         }
         if (status == "2"){
              show_fourteen();
         }
     }

     // Hide and show if isset($editdata[])
     function display_fillers(status){
         if (status == "1"){
             show_seven();
         }
         if (status == "2"){
             show_height();
         }
     }

     // Hide and show if isset($editdata[])
     function display_aggregator(status){
         if (status == "1"){
             show_one();
         }
         if (status == "2"){
             show_two();
         }
     }

     // Hide and show if isset($editdata[])
     function display_filler(status){
         if (status == "1"){
             show_three();
         }
         if (status == "2"){
             show_four();
         }
     }

     // Hide and show if isset($editdata[])
     function display_sub(status){
         if (status == "1"){
             show_five();
         }
         if (status == "2"){
             show_six();
         }
     }

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



