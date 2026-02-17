<?php
include('../includes/setup.php');

require_once('../vendor/autoload.php');
require_once('../vendor/convertapi/convertapi-php/lib/ConvertApi/autoload.php');

use \ConvertApi\ConvertApi;

$error = $image_error = $file_error = false;
$image_message = $file_message = $query = $file = $image = '';

if (isset($_REQUEST["type"])): $type = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["type"]))); else: $type = ''; endif;
if (isset($_REQUEST["name"])): $name = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["name"]))); else: $name = ''; endif;

if (isset($_FILES['image'])):
    $file_name = $_FILES['image']['name'];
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
            $handle = new \Verot\Upload\Upload($_FILES['image']);

            $file_name = md5(rand());

            // Only proceed if the file has been uploaded
            if($handle->uploaded) {
                if ($file_ext!='heic'):
                    // Set the new filename of the uploaded image
                    $handle->file_new_name_body   = $file_name;
                    $handle->image_resize         = true;
                    $handle->image_x              = 400;
                    $handle->image_ratio_y        = true;
                    $handle->process(SITE_PATH."/content/resources/");
                    if($handle->processed) {
                        $image = $file_name.".".$file_ext;
                        $handle->clean();
                    }else{
                        $error = $image_error = true;
                        $image_message = 'Error : ' . $handle->error;
                    }
                else:
                    $handle->file_new_name_body   = $file_name;
                    $handle->process(SITE_PATH."/content/resources/");
                    if($handle->processed) {
                        $image = $file_name.".jpg";
                        
                        ConvertApi::setApiSecret('UpebuLD9LWCNWXvx');
                        $result = ConvertApi::convert('jpg', [
                                'File' => SITE_PATH."/content/resources/".$file_name.".".$file_ext,
                            ], 'heic'
                        );
                        $result->saveFiles(SITE_PATH.'content/resources/');
                        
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

if (!$error):
    if (isset($_FILES['file'])):
        $file_name = $_FILES['file']['name'];
        if ($file_name!=''):

            $ext = explode('.',$file_name);
            $file_ext=strtolower(end($ext));
            $extensions= array("pdf","jpeg","jpg","png","heic","doc","docx","ppt","pptx");
            if(in_array($file_ext,$extensions)=== false):
                $error = $image_error = true;
                $image_message .= "Please choose an image or document file (PDF, JPEG, PNG, HEIC, DOC[X], PPT[X]).";
            endif;

            if (!$error):

                // Initiate the upload object based on the uploaded file field
                $handle = new \Verot\Upload\Upload($_FILES['file']);

                $file_name = md5(rand());

                // Only proceed if the file has been uploaded
                if($handle->uploaded) {
                    // Set the new filename of the uploaded file
                    $handle->file_new_name_body   = $file_name;
                    $handle->image_resize         = false;
                    /*$handle->image_x              = 400;
                    $handle->image_ratio_y        = true;*/
                    $handle->process(SITE_PATH."/content/resources/");
                    if($handle->processed) {
                        $file = $file_name.".".$file_ext;
                        $handle->clean();
                    }else{
                        $error = $image_error = true;
                        $image_message = 'Error : ' . $handle->error;
                    }
                }
            endif;
        endif;
    endif;
endif;


if (!$error):
	$query = "insert into `myg_resources` (`type`, `image`, `file`, `name`) values ('".$type."','".$image."','".$file."','".$name."')";
	$save = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
    $new_id = mysqli_insert_id($myg_db);
endif;

$return["error"] = $error;
$return["image_error"] = $image_error;
$return["file_error"] = $file_error;
$return["image_message"] = $image_message;
$return["file_message"] = $file_message;
$return["type"] = $type;
$return["item"] = '<div id="res-'.$new_id.'" class="grid-item"><img src="'.SITE_URL."/content/resources/".$image.'" /><h4>'.$name.'</h4><span class="material-icons">close</span></div>';

echo json_encode($return);