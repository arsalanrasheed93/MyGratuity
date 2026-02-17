<?php
include('../includes/setup.php');

if (isset($_GET["date"])): $date = mysqli_real_escape_string($myg_db, strip_tags(trim($_REQUEST["date"]))); else: $date = ''; endif;

if ($date!=''):
    $query = '';
    $dates = explode(' - ', $date);
    $date_from = date('Y-m-d', strtotime(trim($dates[0]))). ' 00:00';
    $date_to = date('Y-m-d', strtotime(trim($dates[1]))). ' 23:59';
    $query .= " and R.date > '".$date_from."' and R.date < '".$date_to."'";
endif;

$reports = mysqli_query($myg_db, "select 
R.id, R.date, R.total_amount, R.fee, R.retained_amount, R.reference_number, R.payment_confirmation_id, G.name, G.surname, G.bank_account_name, G.sort_code, G.bank_account_number
from `myg_gratuity_received` R, `myg_gratuitees` G
where G.id = R.gratuitee_id".$query." order by R.date desc limit 500") or die(mysqli_error($myg_db));

if (mysqli_num_rows($reports)>0):
    ?>
    <div class="report-item report-header">
        <div class="date">Date</div>
        <div class="gratuitee">Name</div>
        <div class="amount">Amount</div>
        <div class="paid-status">Paid?</div>
        <div class="action"></div>
    </div>

    <?php while ($rep = mysqli_fetch_assoc($reports)): ?>

    <div class="report-item" id="gratuity-<?php echo $rep["id"]; ?>">
        <div class="date"><?php echo date('M j, Y', strtotime($rep["date"])); ?></div>
        <div class="gratuitee"><?php echo $rep["name"]; ?> <?php echo $rep["surname"]; ?></div>
        <div class="amount">£<?php echo formatMoney($rep["total_amount"]); ?></div>
        <div class="paid-status"><?php echo ($rep["reference_number"]!='' ? '<i class="paid" data-bs-toggle="tooltip" data-bs-placement="right" title="Paid">£</i>' : '<i class="unpaid" data-bs-toggle="tooltip" data-bs-placement="right" title="Unpaid">£</i>'); ?></div>
        <div class="action">
            <span class="material-icons arrow-down">expand_more</span>
            <span class="material-icons arrow-up">expand_less</span>
        </div>
        <div class="details transition">
            <p class="payment-confirmation-id"><strong>Payment Confirmation ID:</strong><br><?php echo $rep["payment_confirmation_id"]; ?></p>
            <p class="total-amount"><strong>Total Amount:</strong><br>£<?php echo $total = formatMoney($rep["total_amount"]); ?></p>
            <p class="fee"><strong>Fee:</strong><br>£<?php echo $fee = formatMoney($rep["fee"]); ?></p>
            <p class="retained-amount"><strong>Retained Amount:</strong><br>£<?php echo number_format($total-$fee, 2, '.', ','); ?></p>
            <p class="reference-number"><strong>Reference Number:</strong><br><?php echo ($rep["reference_number"]!='' ? $rep["reference_number"] : '<span class="text-black-50">Not paid yet</span>'); ?></p>
            <p class="bank-account-name"><strong>Bank Account Name:</strong><br><?php echo $rep["bank_account_name"]; ?></p>
            <p class="sort-code"><strong>Sort Code:</strong><br><?php echo $rep["sort_code"]; ?></p>
            <p class="bank-account-number"><strong>Bank Account Number:</strong><br><?php echo $rep["bank_account_number"]; ?></p>
        </div>
    </div>

    <?php endwhile;
else:
    echo '<p>No gratuity received within selected dates.</p>';
endif; ?>