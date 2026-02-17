<?php
include('../includes/setup.php');

if (isset($_GET["date"])): $date = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["date"]))); else: $date = ''; endif;
$biz_id = strip_tags(mysqli_real_escape_string($myg_db, $_REQUEST["biz_id"]));

$query = "select C.* from `myg_checkouts` C, `myg_jobs` J where C.gratuitees LIKE CONCAT('%', J.gratuitee_id, '%') and J.business_id = C.business_id and J.business_id = '".$biz_id."' and C.business_id != '0' and C.all_staff= '1'";

if ($date!=''):
  $dates = explode(' - ', $date);
  $date_from = date('Y-m-d', strtotime(trim($dates[0]))). ' 00:00';
  $date_to = date('Y-m-d', strtotime(trim($dates[1]))). ' 23:59';
  $query .= " and C.date > '".$date_from."' and C.date < '".$date_to."' group by C.id order by C.date desc";

  //echo $query;

  $received = mysqli_query($myg_db, $query) or die(mysqli_error($myg_db));
  if (mysqli_num_rows($received)>0):
    while ($gra = mysqli_fetch_assoc($received)): ?>
      <div class="grid-item" data-bizid="<?php echo $gra["business_id"]; ?>">
        <h4>£<?php echo formatMoney($gra["amount"]); ?></h4>
        <p>by <strong><?php echo ($gra["name"]!='' ? stripslashes(stripslashes($gra["name"])) : 'Anonymous'); ?></strong></p>
        <small>on <strong><?php echo date('F j, Y', strtotime($gra["date"])); ?></strong></small>
        <?php //echo ($gra["personal_message"]!='' ? '<p class="personal-message"><strong>Personal message:</strong> '.stripslashes(stripslashes($gra["personal_message"])).'</p>' : ''); ?>
        <?php /*<span class="material-icons arrow-down">expand_more</span>
        <span class="material-icons arrow-up">expand_less</span>
        <div class="details">
          <p><strong>Total amount:</strong> £<?php echo $total = formatMoney($gra["amount"]); ?></p>
        </div>*/ ?>
      </div> 
    <?php endwhile;
  else:
    echo '<p>No gratuity received within selected dates.</p>';
  endif;
endif;
?>