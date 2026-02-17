<?php
include('../includes/setup.php');

if (isset($_GET["date"])): $date = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["date"]))); else: $date = ''; endif;

$query = "select * from `myg_gratuity_received` where `gratuitee_id` = '".me('id')."'";

if ($date!=''):
  $dates = explode(' - ', $date);
  $date_from = date('Y-m-d', strtotime(trim($dates[0]))). ' 00:00';
  $date_to = date('Y-m-d', strtotime(trim($dates[1]))). ' 23:59';
  $query .= " and `date` > '".$date_from."' and `date` < '".$date_to."' order by `date` desc";

  $received = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
  if (mysqli_num_rows($received)>0):
    while ($gra = mysqli_fetch_assoc($received)):
      $total_amount = ($gra["fee"]==0 ? $gra["retained_amount"] : $gra["total_amount"]); ?>
      <div class="grid-item">
        <h4>£<?php echo formatMoney($total_amount);  echo ($gra["reference_number"]!='' ? '<i class="paid" data-bs-toggle="tooltip" data-bs-placement="right" title="Paid to you">£</i>' : '<i class="unpaid" data-bs-toggle="tooltip" data-bs-placement="right" title="Unpaid to you">£</i>'); ?></h4>
        <p>by <strong><?php echo ($gra["gratuiter_name"]!='' ? stripslashes(stripslashes($gra["gratuiter_name"])) : 'Anonymous'); ?></strong></p>
        <small>on <strong><?php echo date('F j, Y', strtotime($gra["date"])); ?></strong></small>
        <span class="material-icons arrow-down">expand_more</span>
        <span class="material-icons arrow-up">expand_less</span>
        <div class="details">
          <p><strong>Total amount:</strong> £<?php echo $total = formatMoney($total_amount); ?></p>
          <p><strong>Fee:</strong> £<?php echo $fee = formatMoney($gra["fee"]).($gra["fee"]==0 ? ' (Fee paid by gratuiter)' : ''); ?></p>
          <p><strong>Retained amount:</strong> £<?php echo formatMoney($gra["retained_amount"]); ?></p>
          <?php echo ($gra["reference_number"]!='' ? '<p><strong>Reference Number:</strong> '.$gra["reference_number"].'</p>' : ''); ?>
          <p class="personal-message"><strong>Gratuiter comment:</strong> <?php echo ($gra["personal_message"]!='' ? stripslashes(stripslashes($gra["personal_message"])) : 'N/A'); ?></p>
        </div>
      </div> 
    <?php endwhile;
  else:
    echo '<p>No gratuity received within selected dates.</p>';
  endif;
endif;


?>