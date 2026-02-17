<?php
include('../includes/setup.php');

require_once('../vendor/autoload.php');
require_once('../vendor/convertapi/convertapi-php/lib/ConvertApi/autoload.php');

use \ConvertApi\ConvertApi;

$query = "";
$error = $name_error = $surname_error = $password_error = $image_error = $bank_account_name_error = $sort_code_error = $bank_account_number_error = false;
$name_message = $surname_message = $password_message = $image_message = $bank_account_name_message = $sort_code_message = $bank_account_number_message = '';
$email = me('email');
$meid = me('id');

$return["heic"] = false;

if (isset($_REQUEST["name"])): $name = strip_tags($_REQUEST["name"]); $query .= "`name` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["name"]))."',"; endif;
if (isset($_REQUEST["surname"])): $surname = strip_tags($_REQUEST["surname"]); $query .= "`surname` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["surname"]))."',"; endif;
if (isset($_REQUEST["personal-statement"])): $query .= "`personal_statement` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["personal-statement"]))."',"; endif;
if (isset($_REQUEST["nickname"])): $nickname = strip_tags($_REQUEST["nickname"]); $query .= "`nickname` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["nickname"]))."',"; endif;
if (isset($_REQUEST["bank_account_name"])): $bank_account_name = strip_tags($_REQUEST["bank_account_name"]); $query .= "`bank_account_name` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["bank_account_name"]))."',"; endif;
if (isset($_REQUEST["sort_code"])): $sort_code = strip_tags($_REQUEST["sort_code"]); $query .= "`sort_code` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["sort_code"]))."',"; endif;
if (isset($_REQUEST["bank_account_number"])): $bank_account_number = strip_tags($_REQUEST["bank_account_number"]); $query .= "`bank_account_number` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["bank_account_number"]))."',"; endif;
if (isset($_REQUEST["password"])):
	$password = $_REQUEST["password"];
	$password2 = $_REQUEST["password2"];
    if ($password!=$password2):
        $error = $password_error = true;
        $password_message = "Password do not match";
	elseif (strlen($password) < '8' || !preg_match("#[0-9]+#",$password) || !preg_match("#[a-z]+#",$password) || !preg_match('/[\'^£$%&*()}!{@#~?><>,|=_+¬-]/', $password)):
		$error = $password_error = true;
		$password_message = "Your Password must contain at least 8 characters, at least 1 letter, 1 number and 1 special character";
	endif;
	if (!$password_error):
		$password = md5($password);
		$query .= "`password` = '".$password."',"; 
		$_SESSION['user'] = md5($email.$password);
		$_SESSION['email'] = $email;
		$_SESSION['tries'] = 0;
	endif;
endif;

if (isset($_REQUEST["bank_account_name"])):
    if (preg_match('~[0-9]+~', $bank_account_name)):
		$error = $bank_account_name_error = true;
		$bank_account_name_message = "Bank account name must not contain numbers.";
	endif;
    if (strlen($sort_code)<8):
		$error = $sort_code_error = true;
		$sort_code_message = "Sort code must be 6 digits";
	endif;
    if (strlen($bank_account_number)<8):
		$error = $bank_account_number_error = true;
		$bank_account_number_message = "Bank account number must have 8 numbers.";
	endif;
endif;

if (isset($_REQUEST["name"])):
    
    if (strlen($name)<2):
		$error = $name_error = true;
		$name_message = "First name must have minimum of 2 characters.";
	endif;

	if (preg_match('~[0-9]+~', $name)):
		$error = $name_error = true;
		$name_message = "First name must not contain numbers.";
	endif;

	if (strlen($surname)<2):
		$error = $surname_error = true;
		$surname_message = "Surname must have minimum of 2 characters.";
	endif;

	if (preg_match('~[0-9]+~', $surname)):
		$error = $surname_error = true;
		$surname_message = "Surname must not contain numbers.";
	endif;

    if (isset($_FILES['profile_photo'])):
        $file_name = $_FILES['profile_photo']['name'];
        if ($file_name!=''):

            $ext = explode('.',$file_name);
            $file_ext=strtolower(end($ext));
            $extensions= array("jpeg","jpg","png","heic");
            if(in_array($file_ext,$extensions)=== false):
                $error = $image_error = true;
                $image_message .= "Please choose an image file (JPEG, PNG, HEIC).";
            endif;

            if (!$error):
                include(SITE_PATH.'includes/class.upload.php');

                // Initiate the upload object based on the uploaded file field
                $handle = new \Verot\Upload\Upload($_FILES['profile_photo']);

                $file_name = md5(rand());

                // Only proceed if the file has been uploaded
                if($handle->uploaded) {
                    if ($file_ext!='heic'):
                        // Set the new filename of the uploaded image
                        $handle->file_new_name_body   = $file_name;
                        $handle->image_resize         = true;
                        $handle->image_x              = 400;
                        $handle->image_ratio_y        = true;
                        $handle->process(SITE_PATH."/content/avatars/");
                        if($handle->processed) {
                            if (me('profile_photo')!=''):
                                $old_file = SITE_PATH."/content/avatars/".me('profile_photo');
                            if (file_exists($old_file)):
                                    unlink($old_file);
                                endif;
                            endif;
                            $query .= "`profile_photo` = '".$file_name.".".$file_ext."',";
                            $handle->clean();
                        }else{
                            $error = $image_error = true;
                            $image_message = 'Error : ' . $handle->error;
                        }
                    else:
                        $handle->file_new_name_body   = $file_name;
                        $handle->process(SITE_PATH."/content/avatars/");
                        if($handle->processed) {
                            if (me('profile_photo')!=''):
                                $old_file = SITE_PATH."/content/avatars/".me('profile_photo');
                                if (file_exists($old_file)):
                                    unlink($old_file);
                                endif;
                            endif;
                            $query .= "`profile_photo` = '".$file_name.".jpg',";
                            
                            ConvertApi::setApiSecret('UpebuLD9LWCNWXvx');
                            $result = ConvertApi::convert('jpg', [
                                    'File' => SITE_PATH."/content/avatars/".$file_name.".".$file_ext,
                                ], 'heic'
                            );
                            $result->saveFiles(SITE_PATH.'content/avatars/');
                            $heic_file = SITE_PATH."/content/avatars/".$file_name.".".$file_ext;
                            if (file_exists($heic_file)):
                                unlink($heic_file);
                            endif;
							              $img = resize_image(SITE_PATH."/content/avatars/".$file_name.".jpg", 400, 400, true);
                            
                            $handle->clean();
                            $return["heic"] = true;
                        }else{
                            $error = $image_error = true;
                            $image_message = 'Error : ' . $handle->error;
                        }
                    endif;
                }
            endif;
        endif;
    endif;
endif;

if ($query!='' && !$error):
	$query = "update `myg_gratuitees` set ".$query." `id` = '".$meid."' where `id` = '".$meid."'";
	$save = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
endif;

$return["error"] = $error;
$return["password_error"] = $password_error;
$return["password_message"] = $password_message;
$return["bank_account_name_error"] = $bank_account_name_error;
$return["bank_account_name_message"] = $bank_account_name_message;
$return["sort_code_error"] = $sort_code_error;
$return["sort_code_message"] = $sort_code_message;
$return["bank_account_number_error"] = $bank_account_number_error;
$return["bank_account_number_message"] = $bank_account_number_message;
$return["name_error"] = $name_error;
$return["name_message"] = $name_message;
$return["surname_error"] = $surname_error;
$return["surname_message"] = $surname_message;
$return["image_error"] = $image_error;
$return["image_message"] = $image_message;

echo json_encode($return);
?>