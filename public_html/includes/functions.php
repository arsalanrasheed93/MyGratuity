<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('X-XSS-Protection: 0');

if ( ! defined( 'SITE_PATH' ) ) {
	die( '-1' );
}

date_default_timezone_set("Europe/London");

/* Convert string into SEO friendly URL string */
function seoUrl($string) {
    $string = trim($string); // Trim String
    $string = strtolower($string); //Unwanted:  {UPPERCASE} ; / ? : @ & = + $ , . ! ~ * ' ( )
      $chars = array ('à','å','ä','ç','č','é','è','í','ñ','ò','ø','ö','ù','ü','ß','ğ','ş','ı','Å','Ä','Ö','Ü','Ç','Ş','İ','Ğ');
    $replace = array ('a','a','a','c','c','e','e','i','n','o','o','o','u','u','sz','g','s','i','a','a','o','u','c','s','i','g');
    $string = str_replace($chars, $replace, $string);
    $string = preg_replace("/[^a-z0-9_\s-]/", "", $string);  //Strip any unwanted characters
    $string = preg_replace("/[\s-]+/", " ", $string); // Clean multiple dashes or whitespaces
    $string = preg_replace("/[\s_]/", "-", $string); //Convert whitespaces and underscore to dash
    return $string;
}

function get_option($option) {
	if ($option!=''):
		global $myg_db;
		$option = mysqli_real_escape_string($myg_db, $option);
		$query = mysqli_query($myg_db, "select `value` from `myg_options` where `option` = '".$option."' order by `id` desc limit 1") or die(mysqli_error($myg_db));
		if (mysqli_num_rows($query)>0):
			$return = mysqli_fetch_assoc($query);
			return $return["value"];
		endif;
	endif;
}

/* Put placeholder user image if no image exists */
function profile_photo($file) {
  $file = ($file!='' ? $file : 'a');
  $path = SITE_PATH.'content/avatars/'.$file;
  if (file_exists($path)):
    return SITE_URL.'content/avatars/'.$file;
  else:
		return SITE_URL.'assets/images/dummy-user.png';
  endif;
}

/* Get country and city of the visitor */
function getLocationInfoByIp(){
	$client  = @$_SERVER['HTTP_CLIENT_IP'];
	$forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
	$remote  = @$_SERVER['REMOTE_ADDR'];
	$result  = array('country'=>'', 'city'=>'');
	if(filter_var($client, FILTER_VALIDATE_IP)){
		$ip = $client;
	}elseif(filter_var($forward, FILTER_VALIDATE_IP)){
		$ip = $forward;
	}else{
		$ip = $remote;
	}
	$ip_data = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=".$ip));    
	if($ip_data && $ip_data->geoplugin_countryName != null){
		$result['country'] = $ip_data->geoplugin_countryCode;
		$result['city'] = $ip_data->geoplugin_city;
	}
	return $result;
}

/* User login check and get values */
function me( $field ) {
	global $myg_db;
	
	if (isset($_SESSION["email"])): $myemail = strip_tags($_SESSION["email"]); else: $myemail = ''; endif;
	if (isset($_SESSION["user"])): $myhash = strip_tags($_SESSION["user"]); else: $myhash = ''; endif;

	if ($myemail!='' && $myhash!=''):
		$qu = mysqli_query($myg_db,"select `".mysqli_real_escape_string($myg_db, $field)."`, `password` from `myg_gratuitees` where `email` = '".mysqli_real_escape_string($myg_db, $myemail)."'") or die(mysqli_error($myg_db));
		$usr = mysqli_fetch_assoc($qu);
		if (is_array($usr)):
			$password = $usr["password"];
		else:
			$password = '';
		endif;
		if ($myhash!=md5($myemail.$password)):
			return '';
		endif;
		return $usr[$field];
	endif;
	return '';
}

/* Sorts arrays by any sub-field */
function crm_sort_array(&$array, $subfield, $sort='asc') {
    $sortarray = array();
    foreach ($array as $key => $row):
        $sortarray[$key] = $row[$subfield];
    endforeach;

    if ($sort=='asc'):
    	array_multisort($sortarray, SORT_ASC, $array);
    else:
    	array_multisort($sortarray, SORT_DESC, $array);
    endif;
}

/* Filters arrays by any sub-field value */
function crm_filter_array($array, $subfield, $value) {
	$return = array();
	foreach ($array as $item):
		if (is_array($item[$subfield])):
			if (in_array($value, $item[$subfield])):
				$return[] = $item;
			endif;
		else:
			if ($item[$subfield]==$value):
				$return[] = $item;
			endif;
		endif;
	endforeach;
	return $return;
}

function check_double_username ($slug) {
	global $myg_db;
	$add_query = '';
	$loop=true;
	$db_table = 'myg_gratuitees';
	while($loop==true):
		$last = substr($slug, -1);
  		$add = $last;
		$check = mysqli_query($myg_db, "select COUNT(*) from `".$db_table."` where `username` = '".mysqli_real_escape_string($myg_db, $slug)."'".$add_query." order by `id` desc limit 1") or die(mysqli_error($myg_db));
		if ($check): 
			$cnt = mysqli_fetch_assoc($check);
			if ($cnt["COUNT(*)"]>0):
				if (is_numeric($last)):
					$new = $add + 1;
					$slug = str_replace("-".$add, '', $slug)."-".$new;
					$add = $new;
				else:
					$add = '2';
					$slug = $slug."-".$add;
				endif;
			else:
				$loop=false;
			endif;
		else:
			$loop=false;
		endif;
	endwhile;
  	return $slug;
}

function check_double_filename ($path, $file_name) {
	if (file_exists($path.$file_name)):
		$ext = explode('.',$file_name);
		$file_ext=strtolower(end($ext));
		$i=0;
		$loop=true;
		while($loop==true):
			$fn = str_replace('.'.$file_ext, '', $file_name);
  			$fnn = explode('-',$fn);
  			$last=strtolower(end($fnn));
  			$add = $last;
			if (file_exists($path.$file_name)):
				/*$add = substr(md5(rand()), 0, 8);
				$file_name = $fn."-".$add.".".$file_ext;*/
				if (is_numeric($last)):
					$new = $add + 1;
					$file_name = str_replace("-".$add, '', $fn)."-".$new.".".$file_ext;
					$add = $new;
				else:
					$add = '2';
					$file_name = $fn."-".$add.".".$file_ext;
				endif;
			else:
				$loop=false;
			endif;
		endwhile;
  	endif;
  	return $file_name;
}

/* Send Email Function */
function send_email($to, $subject, $body, $from_name='', $from_email=false) {
	global $myg_db;
	
	/*require_once SITE_PATH.'/includes/php-mailer/PHPMailerAutoload.php';*/
	
	require_once SITE_PATH.'/includes/php-mailer/src/Exception.php';
	require_once SITE_PATH.'/includes/php-mailer/src/PHPMailer.php';	
	require_once SITE_PATH.'/includes/php-mailer/src/SMTP.php';

	//Create a new PHPMailer instance
	$mail = new PHPMailer;

	//Tell PHPMailer to use SMTP
	$mail->isSMTP();

	//Enable SMTP debugging
	// 0 = off (for production use)
	// 1 = client messages
	// 2 = client and server messages
	$mail->SMTPDebug = 0;

	//Ask for HTML-friendly debug output
	$mail->Debugoutput = 'html';

	$mail->CharSet = 'UTF-8';

	//Set the hostname of the mail server
	$mail->Host = 'mygratuity.co.uk';
	// use
	// $mail->Host = gethostbyname('smtp.gmail.com');
	// if your network does not support SMTP over IPv6

	//Set the SMTP port number - 587 for authenticated TLS, a.k.a. RFC4409 SMTP submission
	$mail->Port = 587;

	//Set the encryption system to use - ssl (deprecated) or tls
	$mail->SMTPSecure = 'tls';

	//Whether to use SMTP authentication
	$mail->SMTPAuth = true;

	//Username to use for SMTP authentication - use full email address for gmail
	$mail->Username = "admin@mygratuity.co.uk";

	//Password to use for SMTP authentication
	$mail->Password = "fCg4fto1|1q1";

	//Set who the message is to be sent from
	if ($from_name==''):
		$from_name = 'MyGratuity';
	endif;

	if ($from_email!=false):
		$mail->setFrom($from_email, $from_name);
	else:
		$mail->setFrom('no-reply@mygratuity.co.uk', $from_name);
	endif;

	//Set who the message is to be sent to
	$mail->addAddress($to);

	//Set the subject line
	$mail->Subject = strip_tags($subject);

	$alt_body = strip_tags($body);

	//Read an HTML message body from an external file, convert referenced images to embedded,
	//convert HTML into a basic plain-text alternative body
	$mail->msgHTML($body);

	//Replace the plain text body with one created manually
	$mail->AltBody = $alt_body;

	//send the message, check for errors
	if (!$mail->send()) {
	    //echo "Mailer Error: " . $mail->ErrorInfo;
	    return false;
	} else {
	    return true;
	}
}

//send_email("demircanbora@gmail.com", "Test Email", "Lorem ipsum dolor sit amet.", $from_name='', $from_email=false);

/* Lat - Long from Address */

function get_lat_long($address){

    $address = str_replace(" ", "+", $address);

	$json = file_get_contents("https://maps.google.com/maps/api/geocode/json?address=".$address."&sensor=false&key=".GOOGLE_API_KEY);
    $json = json_decode($json);

	//print_r($json);

    /*stdClass Object ( [results] => Array ( 
        [0] => stdClass Object ( 
            [address_components] => Array ( 
                [0] => stdClass Object ( 
                    [long_name] => PE9 1UA 
                    [short_name] => PE9 1UA 
                    [types] => Array ( 
                        [0] => postal_code 
                    ) 
                ) 
                [1] => stdClass Object ( 
                    [long_name] => Stamford 
                    [short_name] => Stamford 
                    [types] => Array ( 
                        [0] => postal_town 
                    ) 
                ) 
                [2] => stdClass Object ( 
                    [long_name] => Lincolnshire 
                    [short_name] => Lincolnshire 
                    [types] => Array ( 
                        [0] => administrative_area_level_2 
                        [1] => political 
                    ) 
                ) 
                [3] => stdClass Object ( 
                    [long_name] => England 
                    [short_name] => England 
                    [types] => Array ( 
                        [0] => administrative_area_level_1 
                        [1] => political 
                    ) 
                ) 
                [4] => stdClass Object ( 
                    [long_name] => United Kingdom 
                    [short_name] => GB 
                    [types] => Array ( 
                        [0] => country 
                        [1] => political 
                    ) 
                ) 
            ) 
            [formatted_address] => Stamford PE9 1UA, UK 
            [geometry] => stdClass Object ( 
                [bounds] => stdClass Object ( 
                    [northeast] => stdClass Object ( 
                        [lat] => 52.6559011 
                        [lng] => -0.4677564 
                    ) 
                    [southwest] => stdClass Object ( 
                        [lat] => 52.6545456 
                        [lng] => -0.4695176 
                    ) 
                ) 
                [location] => stdClass Object ( 
                    [lat] => 52.6553897 
                    [lng] => -0.4687393 
                ) 
                [location_type] => APPROXIMATE 
                [viewport] => stdClass Object ( 
                    [northeast] => stdClass Object ( 
                        [lat] => 52.656572330292 
                        [lng] => -0.4672880197085 
                    ) 
                    [southwest] => stdClass Object ( 
                        [lat] => 52.653874369708 
                        [lng] => -0.4699859802915 
                    )
                ) 
            ) 
            [place_id] => ChIJ-VlnRsqLd0gRUO0Hl1MFvcY 
            [types] => Array ( 
                [0] => postal_code 
            ) 
        ) 
    ) 
    [status] => OK )*/

    $lat = $json->{'results'}[0]->{'geometry'}->{'location'}->{'lat'};
    $long = $json->{'results'}[0]->{'geometry'}->{'location'}->{'lng'};
    return $lat.','.$long;
}

/* Resize Image */
function resize_image($file, $w, $h, $crop=FALSE) {
    list($width, $height) = getimagesize($file);
    $r = $width / $height;
    if ($crop) {
        if ($width > $height) {
            $width = ceil($width-($width*abs($r-$w/$h)));
        } else {
            $height = ceil($height-($height*abs($r-$w/$h)));
        }
        $newwidth = $w;
        $newheight = $h;
    } else {
        if ($w/$h > $r) {
            $newwidth = $h*$r;
            $newheight = $h;
        } else {
            $newheight = $w/$r;
            $newwidth = $w;
        }
    }
    $src = imagecreatefromjpeg($file);
    $dst = imagecreatetruecolor($newwidth, $newheight);
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);

    imagejpeg($dst, $file);

    return $dst;
}

/* Generate Random Reference Number */
function generateRefNumber($length = 10) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

/* Format Money */
function formatMoney($number, $roundup=false) {
  if (is_numeric($number)) { 
	$rem = fmod($number * 1000, 10);
	if ($roundup==false):
		if ($rem >= 5 && $rem <9):
			$number = $number-0.01;
		endif;
	else:
		if ($rem < 5 && $rem > 0):
			$number = $number+0.01;
		endif;
	endif;
    return number_format($number, 2, '.', ',');
  }
  return $number;
}
?>