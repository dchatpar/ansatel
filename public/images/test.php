

<script src="https://www.google.com/recaptcha/api.js"></script>

<form  action="query.php" method="post">  

  <div class="g-recaptcha" data-theme="light" data-sitekey="6Leup4MUAAAAABtDxzEdKHtFMRnZTVMbBkdpMdKv" style="transform:scale(0.55);-webkit-transform:scale(0.55);transform-origin:0 0;-webkit-transform-origin:0 0;"></div>
    <input type="text" name="name">
  <input  type="submit" name="submit" id="button" value="ZatwierdÅº">
</form>

<script src="js/bootstrap.min.js"></script>

<!-- start datepicker -->
<link rel="stylesheet" href="http://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>

<script>
$(document).ready(function(){
		$('#button').click(function(){
			
    	$captcha = $( '#recaptcha' );
        response = grecaptcha.getResponse();

  if (response.length === 0) {
	  alert("please fill captcha code");
    return false;
  } else {
   alert("success");
   	 return true;
  }
	});
 });
</script>
