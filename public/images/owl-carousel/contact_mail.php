<?php
//error_reporting(E_ALL & ~E_NOTICE);
// echo $_SERVER["HTTP_REFERER"];

//echo phpinfo();

if (!function_exists('json_encode'))
{
    function json_encode($a=false)
    {
        if (is_null($a)) return 'null';
        if ($a === false) return 'false';
        if ($a === true) return 'true';
        if (is_scalar($a))
        {
            if (is_float($a))
            {
                // Always use "." for floats.
                return floatval(str_replace(",", ".", strval($a)));
            }

            if (is_string($a))
            {
                static $jsonReplaces = array(array("\\", "/", "\n", "\t", "\r", "\b", "\f", '"'), array('\\\\', '\\/', '\\n', '\\t', '\\r', '\\b', '\\f', '\"'));
                return '"' . str_replace($jsonReplaces[0], $jsonReplaces[1], $a) . '"';
            }
            else
            return $a;
        }
        $isList = true;
        for ($i = 0, reset($a); $i < count($a); $i++, next($a))
        {
            if (key($a) !== $i)
            {
                $isList = false;
                break;
            }
        }
        $result = array();
        if ($isList)
        {
            foreach ($a as $v) $result[] = json_encode($v);
            return '[' . join(',', $result) . ']';
        }
        else
        {
            foreach ($a as $k => $v) $result[] = json_encode($k).':'.json_encode($v);
            return '{' . join(',', $result) . '}';
        }
    }
}



///$arr = array('a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5);
 //  echo $arr['a'];
 //  echo json_encode ($arr); die;
   
   
   
   
   
   

if ( !function_exists('json_decode') ){ 
function json_decode($json) 
{  
    // Author: walidator.info 2009 
    $comment = false; 
    $out = '$x='; 

    for ($i=0; $i<strlen($json); $i++) 
    { 
        if (!$comment) 
        { 
            if ($json[$i] == '{' || $json[$i] == '[')        $out .= ' array('; 
            else if ($json[$i] == '}' || $json[$i] == ']')    $out .= ')'; 
            else if ($json[$i] == ':')    $out .= '=>'; 
            else                         $out .= $json[$i];            
        } 
        else $out .= $json[$i]; 
        if ($json[$i] == '"')    $comment = !$comment; 
    } 
    eval($out . ';'); 
    return $x; 
}  
} 



if(isset($_REQUEST['submit']))
{ 
	
	
if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response'])){
       
	   
	    //your site secret key
        $secret = '6Leup4MUAAAAABzkfzxcr7lrxVTv5Nol9SP1g1nE';
        //get verify response data
      $verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response']);

	
	//$responseData = json_decode( preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $verifyResponse), true );	
		$responseData = json_decode($verifyResponse);
      // print_r($responseData);
	    $responseData['success']; 
	    if($responseData['success']==1){

//echo "success";


	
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

$to = "info@ansatel.com, smann@ansatel.com, bedivicky@gmail.com, bobbybedi@gmail.com";
//$to='bedivicky@gmail.com';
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
else { 
echo "Invalid";
header("location:contact.php?msg=".urlencode("Invalid"));
	
}
}
else
{
header("location:contact.php?msg=".urlencode("Empty"));
}
}
else
{
echo "Empty";
header("location:contact.php");	

}	


?>