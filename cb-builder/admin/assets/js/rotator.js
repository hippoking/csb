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

     // Rebuild Index
     function rebuild_index(){
          nn = 1;
          $('#refresh-table-button').attr("disabled", "disabled");
          $.post("./rotate_index_exec.php?flag=1",{'id': nn}, function(data) {
             if(data == '1'){
                 echo_response = '<div class="alert-custom alert-success fade in" role="alert"><button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button><div id="error-list-box"><div><strong>Success!</strong> The index page was rotated.</div></div></div>';
		}
		else {
                 echo_response = '<div class="alert-custom alert-success fade in" role="alert"><button type="button" class="close" data-dismiss="alert"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button><div id="error-list-box"><div><strong>Error!</strong> Could not rotate index page. Please check that /theme/index.html exists<br> and that index.shtml/index.php is schmoded to 777.</div></div></div>';
		}
              setTimeout('$("#refresh-table-button").removeAttr("disabled")', 1500);
              document.getElementById('response-message-2').innerHTML = echo_response;
          });
     }

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);
