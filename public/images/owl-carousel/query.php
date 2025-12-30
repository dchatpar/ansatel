<?php
phpinfo();
?><?php
ini_set('allow_url_fopen', 'On');
$fcontents = file_get_contents("http://www.myothersite.com/canvar.php?tid=635");
echo $fcontents; 



 if(isset($_POST['g-recaptcha-response'])){  
    $captcha=$_POST['g-recaptcha-response'];  
}  
$recaptcha_secret = '6Leup4MUAAAAABzkfzxcr7lrxVTv5Nol9SP1g1nE';  
$response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$recaptcha_secret."&response=".$captcha);  
$response = json_decode($response, true);  
if(!empty($response["success"]))  
{  
    echo 'Thanks for your message!';  
} else {  
    echo 'Error';  
}  