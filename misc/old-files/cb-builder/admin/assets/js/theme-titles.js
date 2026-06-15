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

     // Collapse section 2 & show section 1
     function show_one(){
         $('#edit-theme').find('input[name="top_title_category"]').attr("disabled", "disabled");
         $('#edit-theme').find('input[name="top_content_title_top"]').attr("disabled", "disabled");
	  document.getElementById('title_by_category').style.display='none';
	  document.getElementById('top_content').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_two(){
         $('#edit-theme').find('input[name="top_title_category"]').removeAttr('disabled');
         $('#edit-theme').find('input[name="top_content_title_top"]').removeAttr('disabled');
	  document.getElementById('title_by_category').style.display='block';
	  document.getElementById('top_content').style.display='none';
     };

     // Hide and show if isset($editdata[])
     function display_hidden(status){
         if (status == "2"){
             show_one();
         }
         if (status == "1"){
             show_two();
         }
     }

     // Display title
     function display_title_by_cats(){
          nn = $('[name|=text_orientation]').val();
          id = $('[name|=side_id]').val();
          $.post("./meta_by_category_exec.php?flag=1",{'category': nn, 'side_id': id}, function(data) {
              var obj = data.split("++");
              var result = [];
              obj.forEach(function logArrayElements(element, index, array) {
                  var obj1=element.split("|");
                  result.push(obj1[1]);
              });
              $('[name|=top_title_category]').val(result[6]);
          });
     }

     // Display title
     function display_title_by_cats_mu(){
          nn = $('[name|=text_orientation]').val();
          id = $('[name|=side_id]').val();
          $.post("./meta_by_category_mu_exec.php?flag=1",{'category': nn, 'side_id': id}, function(data) {
              var obj = data.split("++");
              var result = [];
              obj.forEach(function logArrayElements(element, index, array) {
                  var obj1=element.split("|");
                  result.push(obj1[1]);
              });
              $('[name|=top_title_category]').val(result[6]);
          });
     }

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



