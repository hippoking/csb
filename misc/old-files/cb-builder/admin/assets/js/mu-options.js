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

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);

     // Collapse section 2 & show section 1
     function show_one(){
         $('#main-options').find('input[name="snippet_number_thumbs"]').removeAttr('disabled');
         $('#main-options').find('input[name="snippet_title_top"]').removeAttr('disabled');
         $('#main-options').find('input[name="snippet_title_bottom"]').removeAttr('disabled');
	  document.getElementById('div_country').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_two(){
         $('#main-options').find('input[name="snippet_number_thumbs"]').attr("disabled", "disabled");
         $('#main-options').find('input[name="snippet_title_top"]').attr("disabled", "disabled");
         $('#main-options').find('input[name="snippet_title_bottom"]').attr("disabled", "disabled");
	  document.getElementById('div_country').style.display='none';
     };

     // Hide and show if isset($editdata[])
     function display_snippet(status){
         if (status == "1"){
             show_one();
         }
         if (status == "2"){
             show_two();
         }
     }