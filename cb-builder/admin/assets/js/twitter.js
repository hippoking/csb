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
         $('#twitter-auth').validate({
             rules: {
                 account_name: {
                     required: true
                 },
                 api_key: {
                     required: true
                 },
                 api_secret: {
                     required: true
                 },
                 access_token: {
                     required: true
                 },
                 access_token_secret: {
                     required: true
                 }
             },
             messages: {
                 account_name: {
                     required: "Please enter an account name.",
                 },
                 api_key: {
                     required: "Please enter an api_key.",
                 },
                 api_secret: {
                     required: "Please enter an api secret.",
                 },
                 access_token: {
                     required: "Please enter an access token.",
                 },
                 access_token_secret: {
                     required: "Please enter an access token_secret.",
                 }
             }
         });
         $('#twitter-settings').validate({
             rules: {
                 select_account: {
                     required: true
                 },
                 tweet_by_models: {
                     required: true
                 },
                 tweet_frequency: {
                     required: true
                 },
                 image_ratio: {
                     required: true
                 },
                 select_twitter_traffic: {
                     required: true
                 },
                 custom_url: {
                     required: true
                 }
             },
             messages: {
                 select_account: {
                     required: "Please select an account.",
                 },
                 tweet_by_models: {
                     required: "Please choose if tweet by models.",
                 },
                 tweet_frequency: {
                     required: "Please select a tweet frequency.",
                 },
                 image_ratio: {
                     required: "Please select an image ratio.",
                 },
                 select_twitter_traffic: {
                     required: "Please select where to send traffic to.",
                 },
                 custom_url: {
                     required: "Please enter a custom URL.",
                 }
             }
         });
         $('#twitter-delete').validate({
             rules: {
                 delete_account: {
                     required: true
                 }
             },
             messages: {
                 delete_account: {
                     required: "Please select an account.",
                 }
             }
         });
         $('#twitter-edit').validate({
             rules: {
                 account_id: {
                     required: true
                 },
                 edit_api_key: {
                     required: true
                 },
                 edit_api_secret: {
                     required: true
                 },
                 edit_access_token: {
                     required: true
                 },
                 edit_access_token_secret: {
                     required: true
                 },
                 edit_tweet_by_models: {
                     required: true
                 },
                 edit_tweet_frequency: {
                     required: true
                 },
                 edit_image_ratio: {
                     required: true
                 },
                 edit_select_twitter_traffic: {
                     required: true
                 },
                 edit_custom_url: {
                     required: true
                 }
             },
             messages: {
                 account_id: {
                     required: "Please select an account.",
                 },
                 edit_api_key: {
                     required: "Please enter an api_key.",
                 },
                 edit_api_secret: {
                     required: "Please enter an api secret.",
                 },
                 edit_access_token: {
                     required: "Please enter an access token.",
                 },
                 edit_access_token_secret: {
                     required: "Please enter an access token_secret.",
                 },
                 edit_tweet_by_models: {
                     required: "Please choose if tweet by models.",
                 },
                 edit_tweet_frequency: {
                     required: "Please select a tweet frequency.",
                 },
                 edit_image_ratio: {
                     required: "Please select an image ratio.",
                 },
                 edit_select_twitter_traffic: {
                     required: "Please select where to send traffic to.",
                 },
                 edit_custom_url: {
                     required: "Please enter a custom URL.",
                 }
             }
         });
     });

     // Category_targeting - Check all checkbox by default
     function category_checkbox(status){
	 if (status=="off"){
           $(".firstCategoT").prop('checked', true);
	 }
     }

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

     // Check and Uncheck all Categories
     $(document).ready(function(){

        $("#checkAllCategoriesTE").attr("data-type", "check");
        $("#checkAllCategoriesTE").click(function(){
           if ($("#checkAllCategoriesTE").attr("data-type")==="check"){
              $(".firstCategoTE").prop("checked", true);
           }
           else {
              $(".firstCategoTE").prop("checked", false);
		$("#checkAllCategoriesTE").attr("data-type", "check");
           }
	 }) 
        $('#uncheckAllCategoriesTE').click(function(){
           $(".firstCategoTE").prop('checked', false);
        })
     });

     // Collapse section 2 & show section 1
     function show_one(){
         $('#twitter-settings').find('input[name="custom_url"]').removeAttr('disabled');
	  document.getElementById('div_custom_url').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_two(){
         $('#twitter-settings').find('input[name="custom_url"]').attr("disabled", "disabled");
	  document.getElementById('div_custom_url').style.display='none';
     };

     // Hide and show if isset($editdata[])
     function display_aggregator(status){
         if (status == "1"){
             show_one();
         }
         if (status == "2"){
             show_two();
         }
     }

     // Collapse section 2 & show section 1
     function show_three(){
         $('#twitter-edit').find('input[name="custom_url"]').removeAttr('disabled');
	  document.getElementById('div_edit_custom_url').style.display='block';
     };

     // Collapse section 1 & show section 2
     function show_four(){
         $('#twitter-edit').find('input[name="custom_url"]').attr("disabled", "disabled");
	  document.getElementById('div_edit_custom_url').style.display='none';
     };

     // Hide and show if isset($editdata[])
     function display_aggregator_2(status){
         if (status == "1"){
             show_three();
         }
         if (status == "2"){
             show_four();
         }
     }

     function submit_form(){
         var is_valid = $('#deleteAccount').valid();
         if (!is_valid) {return false;} 
	  $('form#twitter-delete').submit();
    }

     // Display account
     function display_account(){
          nn = $('[name|=account_id]').val();
          var is_valids = $('#accountId').valid();
          if (!is_valids) {return false;} 
          $.post("./twitter_edit_exec.php?flag=1",{'account_id': nn}, function(data) {
              var obj = data.split("=");
              var result = [];
              obj.forEach(function logArrayElements(element, index, array) {
                  var obj1=element.split("|");
                  result.push(obj1[1]);
              });
              $('[name|=edit_account_name]').val(result[1]);
              $('[name|=edit_account_proxy]').val(result[2]);
              $('[name|=edit_api_key]').val(result[3]);
              $('[name|=edit_api_secret]').val(result[4]);
              $('[name|=edit_access_token]').val(result[5]);
              $('[name|=edit_access_token_secret]').val(result[6]);
              $('[name|=edit_bitly_api_key]').val(result[8]);
              $('[name|=edit_tweet_frequency]').val(result[9]);
              $('[name|=edit_image_ratio]').val(result[10]);
              $('[name|=edit_tweet_by_models]').val(result[13]);
              $('[name|=edit_select_twitter_traffic]').val(result[14]);
              $('[name|=edit_custom_url]').val(result[15]);
		if (result[14] == 4){
             		show_three();
		}
          });
          $.post("./twitter_checkbox_exec.php?flag=1",{'account_id': nn}, function(datas) {
              var objs = datas.split("|");
              $(".firstCategoTE").prop('checked', false);
              objs.forEach(function logArrayElements(element, index, array) {
                  var objs1=element.split("|");
                  $("input[value='" + objs1 + "']").prop('checked', true);
              });
          });
     }

     // Close alert
     setTimeout(function() {
        $('#alert-box .close').alert('close');
     }, 4000);



