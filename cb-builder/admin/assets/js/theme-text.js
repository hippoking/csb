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

     // Collapse section 2 & show section 1
     function show_one(){
         $('#edit-theme').find('input[name="header_text_female"]').attr("disabled", "disabled");
         $('#edit-theme').find('input[name="header_text_male"]').attr("disabled", "disabled");
         $('#edit-theme').find('input[name="header_text_couple"]').attr("disabled", "disabled");
         $('#edit-theme').find('input[name="header_text_trans"]').attr("disabled", "disabled");
	  document.getElementById('header_by_category').style.display='none';
     };

     // Collapse section 1 & show section 2
     function show_two(){
         $('#edit-theme').find('input[name="header_text_female"]').removeAttr('disabled');
         $('#edit-theme').find('input[name="header_text_male"]').removeAttr('disabled');
         $('#edit-theme').find('input[name="header_text_couple"]').removeAttr('disabled');
         $('#edit-theme').find('input[name="header_text_trans"]').removeAttr('disabled');
	  document.getElementById('header_by_category').style.display='block';
     };

     // Collapse section 2 & show section 1
     function show_three(){
         $('#edit-theme').find('input[name="footer_text_female"]').attr("disabled", "disabled");
         $('#edit-theme').find('input[name="footer_text_male"]').attr("disabled", "disabled");
         $('#edit-theme').find('input[name="footer_text_couple"]').attr("disabled", "disabled");
         $('#edit-theme').find('input[name="footer_text_trans"]').attr("disabled", "disabled");
	  document.getElementById('footer_by_category').style.display='none';
     };

     // Collapse section 1 & show section 2
     function show_four(){
         $('#edit-theme').find('input[name="footer_text_female"]').removeAttr('disabled');
         $('#edit-theme').find('input[name="footer_text_male"]').removeAttr('disabled');
         $('#edit-theme').find('input[name="footer_text_couple"]').removeAttr('disabled');
         $('#edit-theme').find('input[name="footer_text_trans"]').removeAttr('disabled');
	  document.getElementById('footer_by_category').style.display='block';
     };

     // Hide and show if isset($editdata[])
     function display_header_text(status){
         if (status == "2"){
             show_one();
         }
         if (status == "1"){
             show_two();
         }
     }

     // Hide and show if isset($editdata[])
     function display_footer_text(status){
         if (status == "2"){
             show_three();
         }
         if (status == "1"){
             show_four();
         }
     }

     // Display title
     function display_title_by_cats_1(){
          nn = $('[name|=text_orientation_1]').val();
          id = $('[name|=side_id]').val();
          $.post("./meta_by_category_exec.php?flag=1",{'category': nn, 'side_id': id}, function(data) {
              var obj = data.split("++");
              var result = [];
              obj.forEach(function logArrayElements(element, index, array) {
                  var obj1=element.split("|");
                  result.push(obj1[1]);
              });
              $('[name|=header_text_category]').val(result[7]);
          });
     }

     // Display title
     function display_title_by_cats_2(){
          nn = $('[name|=text_orientation_2]').val();
          id = $('[name|=side_id]').val();
          $.post("./meta_by_category_exec.php?flag=1",{'category': nn, 'side_id': id}, function(data) {
              var obj = data.split("++");
              var result = [];
              obj.forEach(function logArrayElements(element, index, array) {
                  var obj1=element.split("|");
                  result.push(obj1[1]);
              });
              $('[name|=footer_text_category]').val(result[8]);
          });
     }

     // Display title
     function display_title_by_cats_1_mu(){
          nn = $('[name|=text_orientation_1]').val();
          id = $('[name|=side_id]').val();
          $.post("./meta_by_category_mu_exec.php?flag=1",{'category': nn, 'side_id': id}, function(data) {
              var obj = data.split("++");
              var result = [];
              obj.forEach(function logArrayElements(element, index, array) {
                  var obj1=element.split("|");
                  result.push(obj1[1]);
              });
              $('[name|=header_text_category]').val(result[7]);
          });
     }

     // Display title
     function display_title_by_cats_2_mu(){
          nn = $('[name|=text_orientation_2]').val();
          id = $('[name|=side_id]').val();
          $.post("./meta_by_category_mu_exec.php?flag=1",{'category': nn, 'side_id': id}, function(data) {
              var obj = data.split("++");
              var result = [];
              obj.forEach(function logArrayElements(element, index, array) {
                  var obj1=element.split("|");
                  result.push(obj1[1]);
              });
              $('[name|=footer_text_category]').val(result[8]);
          });
     }

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



