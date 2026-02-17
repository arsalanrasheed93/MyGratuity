<?php
include('../includes/setup.php');

require_once('../vendor/autoload.php');
require_once('../vendor/convertapi/convertapi-php/lib/ConvertApi/autoload.php');

use \ConvertApi\ConvertApi;

$query = "";
$error = $all_staff_statement_error = false;
$all_staff_statement_message = '';

$return["heic"] = false;

$biz_id = mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["biz_id"])); 
$biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select `all_staff_photo` from `myg_businesses` where `id` = '".$biz_id."'"));
if (isset($_REQUEST["all_staff_statement"])): $all_staff_statement = strip_tags($_REQUEST["all_staff_statement"]); $query .= "`all_staff_statement` = '".mysqli_real_escape_string($myg_db, strip_tags($_REQUEST["all_staff_statement"]))."',"; endif;

if (isset($_REQUEST["all_staff_statement"])):
   
    if (isset($_FILES['all_staff_photo'])):
        $file_name = $_FILES['all_staff_photo']['name'];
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
                $handle = new \Verot\Upload\Upload($_FILES['all_staff_photo']);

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
                            if ($biz['all_staff_photo']!=''):
                                $old_file = SITE_PATH."/content/avatars/".$biz['all_staff_photo'];
                            if (file_exists($old_file)):
                                    unlink($old_file);
                                endif;
                            endif;
                            $query .= "`all_staff_photo` = '".$file_name.".".$file_ext."',";
                            $handle->clean();
                        }else{
                            $error = $image_error = true;
                            $image_message = 'Error : ' . $handle->error;
                        }
                    else:
                        $handle->file_new_name_body   = $file_name;
                        $handle->process(SITE_PATH."/content/avatars/");
                        if($handle->processed) {
                            if ($biz['all_staff_photo']!=''):
                                $old_file = SITE_PATH."/content/avatars/".$biz['all_staff_photo'];
                                if (file_exists($old_file)):
                                    unlink($old_file);
                                endif;
                            endif;
                            $query .= "`all_staff_photo` = '".$file_name.".jpg',";
                            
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
                            $return["image"] = SITE_URL."/content/avatars/".$file_name.".".$file_ext;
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
	$query = "update `myg_businesses` set ".$query." `id` = '".$biz_id."' where `id` = '".$biz_id."'";
	$save = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
endif;

$return["error"] = $error;
$return["all_staff_statement_error"] = $all_staff_statement_error;
$return["all_staff_statement_message"] = $all_staff_statement_message;
$return["image_error"] = $image_error;
$return["image_message"] = $image_message;

echo json_encode($return);
?>