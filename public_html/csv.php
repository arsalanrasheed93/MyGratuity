<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET["date"])): $date = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["date"]))); else: $date = ''; endif;

$limit = ' limit 50';
if ($date!=''):
    $addquery = '';
    $dates = explode('-', $date);
    $date_from = date('Y-m-d', strtotime(trim($dates[0]))). ' 00:00';
    $date_to = date('Y-m-d', strtotime(trim($dates[1]))). ' 23:59';
    $addquery .= " and R.date > '".$date_from."' and R.date < '".$date_to."'";
    $limit = '';
endif;

if (isset($_GET["admin"])):
    if (me('is_admin')==''):
        header("Location: ".SITE_URL.'admin/');
        exit;
    endif;

    $query = "select 
    R.id, R.date, R.total_amount, R.fee, R.gratuiter_fee, R.retained_amount, R.payment_confirmation_id, R.reference_number, G.id as `receiver_id`, G.name, G.surname, G.bank_account_name, G.sort_code, G.bank_account_number
    from `myg_gratuity_received` R, `myg_gratuitees` G
    where G.id = R.gratuitee_id".$addquery." order by R.date desc".$limit;
    //echo $query;
    $reports = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
else:
    if (me('id')==''):
        header("Location: ".SITE_URL.'my-account/');
        exit;
    endif;

    $query = "select 
    R.id, R.date, R.total_amount, R.fee, R.gratuiter_fee, R.retained_amount, R.gratuiter_name, R.personal_message, R.reference_number, G.name, G.surname, G.bank_account_name, G.sort_code, G.bank_account_number
    from `myg_gratuity_received` R, `myg_gratuitees` G
    where G.id = R.gratuitee_id and `gratuitee_id` = '".me('id')."'".$addquery." order by R.date desc";
    //echo $query;
    $reports = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
endif;

$data = array();
$i=0;
$temp = md5(time());

if (mysqli_num_rows($reports)>0):
    if (isset($_GET["admin"])):

        $data[$i]["reference_number"] = "reference_number";
        $data[$i]["payment_confirmation_id"] = "payment_confirmation_id";
        $data[$i]["transaction_id"] = "transaction_id";
        $data[$i]["date"] = "date";
        $data[$i]["time"] = "time";
        $data[$i]["receiver_id"] = "receiver_id";
        $data[$i]["receiver_name"] = "receiver_name";
        $data[$i]["receiver_surname"] = "receiver_surname";
        $data[$i]["total_amount"] = "total_amount";
        $data[$i]["fee"] = "fee";
		$data[$i]["gratuiter_fee"] = "gratuiter_fee";
        $data[$i]["retained_amount"] = "retained_amount";
        $data[$i]["bank_account_name"] = "bank_account_name";
        $data[$i]["sort_code"] = "sort_code";
        $data[$i]["bank_account_number"] = "bank_account_number";

        while ($rep = mysqli_fetch_assoc($reports)):
        
            $i++;
            $data[$i]["reference_number"] = $rep["reference_number"];
            $data[$i]["payment_confirmation_id"] = $rep["payment_confirmation_id"];
            $data[$i]["transaction_id"] = $rep["id"];
            $data[$i]["date"] = date('Y-m-d', strtotime($rep["date"]));
            $data[$i]["time"] = date('H:i', strtotime($rep["date"]));
            $data[$i]["receiver_id"] = $rep["receiver_id"];
            $data[$i]["receiver_name"] = $rep["name"];
            $data[$i]["receiver_surname"] = $rep["surname"];
            $data[$i]["total_amount"] = formatMoney($rep["total_amount"]);
            $data[$i]["fee"] = formatMoney($rep["fee"]);
			$data[$i]["gratuiter_fee"] = formatMoney($rep["gratuiter_fee"]);
            $data[$i]["retained_amount"] = formatMoney($rep["retained_amount"]);
            $data[$i]["bank_account_name"] = $rep["bank_account_name"];
            $data[$i]["sort_code"] = str_replace('-', ' ', $rep["sort_code"]);
            $data[$i]["bank_account_number"] = $rep["bank_account_number"];
            
        endwhile;
    else:

        $data[$i]["reference_number"] = "reference_number";
        $data[$i]["status"] = "status";
        $data[$i]["transaction_id"] = "transaction_id";
        $data[$i]["date"] = "date";
        $data[$i]["total_amount"] = "total_amount";
        $data[$i]["fee"] = "fee";
        $data[$i]["retained_amount"] = "retained_amount";
        $data[$i]["given_by"] = "given_by";
        $data[$i]["personal_message"] = "personal_message";

        while ($rep = mysqli_fetch_assoc($reports)):
            $i++;
            $data[$i]["reference_number"] = $rep["reference_number"];
            $data[$i]["status"] = ($rep["reference_number"]=='' ? 'Not Paid' : 'Paid');
            $data[$i]["transaction_id"] = $rep["id"];
            $data[$i]["date"] = date('Y-m-d H:i:s', strtotime($rep["date"]));
            $data[$i]["total_amount"] = formatMoney($rep["total_amount"]);
            $data[$i]["fee"] = formatMoney($rep["fee"]);
            $data[$i]["retained_amount"] = formatMoney($rep["retained_amount"]);
            $data[$i]["given_by"] = $rep["gratuiter_name"];
            $data[$i]["personal_message"] = $rep["personal_message"];
        endwhile;

    endif;

    $filename = SITE_PATH.'content/temp/'.$temp.'.csv';

    // open csv file for writing
    $f = fopen($filename, 'w');

    if ($f === false) {
        die('Error opening the file ' . $filename);
    }

    // write each row at a time to a file
    foreach ($data as $row) {
        fputcsv($f, $row);
    }

    // close the file
    fclose($f);

    header('Content-Type: application/octet-stream');
    header("Content-Transfer-Encoding: Binary"); 
    header("Content-disposition: attachment; filename=\"mygratuity-report-".date('Y-m-d_H-i', time()).".csv\""); 
    readfile(SITE_PATH.'content/temp/'.$temp.'.csv');

    if (file_exists($filename)):
        unlink($filename);
    endif;
else:
    echo 'Error';
endif;
?>