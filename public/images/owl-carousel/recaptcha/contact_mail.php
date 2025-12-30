<?php
//error_reporting(E_ALL & ~E_NOTICE);
// echo $_SERVER["HTTP_REFERER"];



if(isset($_REQUEST['submit']))
{ 
	
	
	


	
	

 
 
  
   
$name = $_REQUEST["name"];  
$Company_Name = $_REQUEST["Company_Name"];  
$Address = $_REQUEST["Address"];
$Phone = $_REQUEST["Phone"]."-".$_REQUEST["Phone1"]."-".$_REQUEST["Phone2"]." Extn:".$_REQUEST['ext'];
$email = $_REQUEST["Email"];
$Model = $_REQUEST["Model"];
if($Model=="")
{
die;	
}
$Des = $_REQUEST["Des"];
$Message = $_REQUEST["Message"];

//$to = "info@ansatel.com, smann@ansatel.com, bedivicky@gmail.com";
$to='shakhertyagi1@gmail.com';
$subject = "Ansatel  ENQUIRY";
  $the_message="  <html> <body>
  <table width='690' height='284'border='1' align='center'>
   
  <tr>
    <td width='227' align='right'>Name : </td>
    <td width='447'> $name </td>
  </tr>
  <tr>
    <td width='227' align='right'>Company Name : </td>
    <td width='447'> $Company_Name </td>
  </tr>
  <tr>
    <td align='right'>Address :</td>
    <td> $Address </td>
  </tr>
  <tr>
    <td align='right'>Phone :</td>
    <td>  $Phone </td>
  </tr>
  <tr>
    <td align='right'>Email-ID  : </td>
    <td> $email  </td>
  </tr>
 <tr>
    <td align='right'>Model/Brand :	</td>
    <td> $Model</td>
  </tr>
  <tr>
    <td align='right'>Des. of service/order :	</td>
    <td> $Des </td>
  </tr>
  <tr>
    <td align='right'>Message :	</td>
    <td> $Message </td>
  </tr>
  </table>  </body>
</html>";


function is_valid_email($email) {
  return preg_match('#^[a-z0-9.!\#$%&\'*+-/=?^_`{|}~]+@([0-9.]+|([^\s]+\.+[a-z]{2,6}))$#si', $email);
}

if (!is_valid_email($email)) {
  echo 'Sorry, invalid email';
 
}

	$headers = "MIME-Version: 1.0" . "\r\n";
	$headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";		
	$headers .= "From: Info <info@ansatel.com>\r\n";
	$headers .= 'To: '.$to.' <'.$to.'>'."\r\n";
	//$headers .= 'cc: Vicky Bedi <bedivicky@gmail.com>\r\n';

	//exit;

	if ( mail($to,$subject,$the_message,$headers) ) {
	header("location:index.php?msg=".urlencode("succes"));
	}else{
	echo "Mail could not be sent this time! try again.";
	header("location:contact.php");	
	}
}
else
{
header("location:contact.php");	
}	
	

?>