<?php
include('../includes/setup.php');

$return["error"] = false;
$return["error_message"] = '';

if (isset($_FILES['report'])):
    $file_name = $_FILES['report']['tmp_name'];
    $csv_content = array_map('str_getcsv', file($file_name));
    if (!is_array($csv_content)):
        $return["error"] = true;
        $return["error_message"] = "Invalid report format!";
    endif;

    if ($csv_content[0][2]!='transaction_id' || $csv_content[0][0]!='reference_number'):
        $return["error"] = true;
        $return["error_message"] = "Invalid report format!";
    endif;

    if (!$return["error"]):
        $i=0;
        $gratuitees = array();
        foreach ($csv_content as $ent):
            if ($i!=0):
                $id = strip_tags($ent[2]);
                $check = mysqli_query($myg_db, "select G.id,G.email,G.name,R.reference_number,R.payment_confirmation_id,R.date from `myg_gratuity_received` R, `myg_gratuitees` G where R.gratuitee_id = G.id and R.id = '".$id."'") or die(mysqli_error($myg_db));
                if (mysqli_num_rows($check)>0):
                    $query = "";
                    $old = mysqli_fetch_assoc($check);
                    if (strip_tags($ent[0])!=$old["reference_number"]):
                        $query .= "`reference_number` = '".strip_tags($ent[0])."'";
                        if ($old["reference_number"]==''):
                            $gratuitees[$old["id"]]["reference_number"] = $ent[0];
                            $gratuitees[$old["id"]]["email"] = $old["email"];
                            $gratuitees[$old["id"]]["name"] = $old["name"];
                            $gratuitees[$old["id"]]["gratuities"][$ent[2]]["transaction_id"] = $ent[2];
                            $gratuitees[$old["id"]]["gratuities"][$ent[2]]["date"] =date('Y-m-d H:i:s',strtotime($old["date"]));// date('Y-m-d H:i:s', $old["date"]);
                            $gratuitees[$old["id"]]["gratuities"][$ent[2]]["gratuitee_received"] = formatMoney($ent[8]);
                            $gratuitees[$old["id"]]["gratuities"][$ent[2]]["fee"] = formatMoney($ent[9]);
							$gratuitees[$old["id"]]["gratuities"][$ent[2]]["gratuiter_fee"] = formatMoney($ent[10]);
                            $gratuitees[$old["id"]]["gratuities"][$ent[2]]["amount_retained"] = formatMoney($ent[11]);
                        endif;
                    endif;
                    /*if (strip_tags($ent[1])!=$old["payment_confirmation_id"]):
                        if ($query!=''): $query .= ','; endif;
                        $query .= "`payment_confirmation_id` = '".strip_tags($ent[1])."'";
                    endif;*/
                    if ($query!=''):
                        mysqli_query($myg_db, "update `myg_gratuity_received` set ".$query." where `id` = '".$id."'");
                    endif;
                endif;
            endif;
            $i++;
        endforeach;

        //print_r($gratuitees);
        foreach ($gratuitees as $per):
            $name = $per["name"];
            $body = "<p><a href='".SITE_URL."'><img src='https://mygratuity.co.uk/assets/images/mygratuity-logo.png' width='150'></a></p>
            <p>Hello".($name!='' ? ' '.$name : '').",</p>
            <p>Your Gratuity's have been paid into your chosen bank account.</p>
            <p>Here is a breakdown of the gratuities that have been paid:</p>
            <table style='margin:20px 0;border:1px solid #ccc;'>
            <tr>
                <th style='text-align:left;padding:5px'>ID</th>
                <th style='text-align:left;padding:5px'>Date</th>
                <th style='text-align:left;padding:5px'>Gratuity Received</th>
                <th style='text-align:left;padding:5px'>Fee</th>
                <th style='text-align:left;padding:5px'>Transfered to You</th>
            <tr>";
            $total = $fee = $retained = 0;
            foreach($per["gratuities"] as $gra):
                $total = $total + floatval($gra["gratuitee_received"]);
                $fee = $fee + floatval($gra["fee"]);
                $retained = $retained + floatval($gra["amount_retained"]);
                $body .= "<tr>
                    <td style='text-align:left;padding:5px'>#".$gra["transaction_id"]."</td>
                    <td style='text-align:left;padding:5px'>".$gra["date"]."</td>
                    <td style='text-align:left;padding:5px'>£".number_format($gra["gratuitee_received"], 2, '.', ',')."</td>
                    <td style='text-align:left;padding:5px'>£".number_format(($gra["fee"]==0 ? $gra["gratuiter_fee"].' (Paid by gratuiter)' : $gra["fee"]), 2, '.', ',')."</td>
                    <td style='text-align:left;padding:5px'>£".number_format($gra["amount_retained"], 2, '.', ',')."</td>
                <tr>";
            endforeach;
            $body .= "<tr>
                <th style='text-align:left;padding:5px'><strong>Total</strong></th>
                <th style='text-align:left;padding:5px'></th>
                <th style='text-align:left;padding:5px'><strong>£".number_format($total, 2, '.', ',')."</strong></th>
                <th style='text-align:left;padding:5px'><strong>£".number_format($fee, 2, '.', ',')."</strong></th>
                <th style='text-align:left;padding:5px'><strong>£".number_format($retained, 2, '.', ',')."</strong></th>
            <tr>";
            $body .= "</table>
            <p>You will see this in your bank account with reference #".$per["reference_number"]."</p>
            <p>Great work on earning your Gratuity and we hope that you receive more soon</p>
            <p>Log in to your account to see all Gratuity you have received</p>
            <p><a style='background-color:#3fc1c9;border-radius:50px;color:#fff;padding:10px 30px;text-decoration:none;font-size:16px;margin:20px 0;display:inline-block' href='".SITE_URL."login'>Log in now</a></p>
            <p>Best Wishes</p>
            <p>The MyGratuity Team</p>";
            send_email($per["email"], "Your Gratuity is in Your Bank Account", $body);
        endforeach;
    endif;
endif;

echo json_encode($return);
?>