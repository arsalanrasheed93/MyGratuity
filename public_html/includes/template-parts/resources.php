<h3>Resources</h3>
<small>You can download QR codes, flyers, business cards and lanyards below.</small>

<?php
$username = me('username');
if (!file_exists(SITE_PATH.'content/qr-codes/'.$username.'-gratuitee-qr-code.jpg')):
    $url = 'https://api.qrserver.com/v1/create-qr-code/?data='.SITE_URL.'gratuitee/'.$username.'&amp;size=300x300';
    $img = SITE_PATH.'content/qr-codes/'.$username.'-gratuitee-qr-code.jpg';
    file_put_contents($img, file_get_contents($url));
endif;
?>

<h5 class="mt-5">Your Personal Links</h5>
<div id="personal-links" class="row mt-4">
  <div class="col-md-6">
    <div class="row">
      <div class="col-lg-4 col-md-6 col-sm-3 col-5">
        <a download="<?php echo $username; ?>-gratuitee-qr-code" href="<?php echo SITE_URL.'content/qr-codes/'.$username.'-gratuitee-qr-code.jpg'; ?>" target="_blank"><img class="mb-5" src="<?php echo SITE_URL.'content/qr-codes/'.$username.'-gratuitee-qr-code.jpg'; ?>" /></a>
      </div>
      <div class="col-lg-8 col-md-6 col-sm-9 col-7">  
        <h6 class="mt-1">User QR Code</h6>
        <p>Download this QR code to print into your own materials.</p>
        <a download="<?php echo $username; ?>-gratuitee-qr-code" href="<?php echo SITE_URL.'content/qr-codes/'.$username.'-gratuitee-qr-code.jpg'; ?>" target="_blank" class="btn btn-icon mb-5"><i class="material-icons">file_download</i>Download</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <h6 class="mt-1">Unique User URL</h6>
    <p>Use this Unique URL to share with your Gratuiters. To change your username, please send an email to support@mygratuity.co.uk.</p>
    <p><a href="<?php echo SITE_URL.'gratuitee/'.$username; ?>" target="_blank"><?php echo SITE_URL.'gratuitee/'.$username; ?></a></p>
  </div>
</div>

<?php
$jobs = mysqli_query($myg_db, "select J.id, J.position, B.name, B.slug
from `myg_jobs` J, `myg_businesses` B 
where J.business_id = B.id and J.gratuitee_id = '".me('id')."' and J.ceased != '1'") or die(mysqli_error($myg_db));
if (mysqli_num_rows($jobs)>0): ?>
  <h5 class="mt-5">Business QR Codes</h5>
    <div id="business-qr-codes" class="row mt-4">
      
    <?php while ($job = mysqli_fetch_assoc($jobs)):
    $url = SITE_URL.'business/'.$job["slug"];
    if (!file_exists(SITE_PATH.'content/qr-codes/'.$job["slug"].'-business-qr-code.jpg')):
      $qrurl = 'https://api.qrserver.com/v1/create-qr-code/?data='.$url.'&amp;size=300x300';
      $img = SITE_PATH.'content/qr-codes/'.$job["slug"].'-business-qr-code.jpg';
      file_put_contents($img, file_get_contents($qrurl));
  	endif;
    ?>

      <div class="col-md-6">
        <div class="row">
          <div class="col-lg-4 col-md-6 col-sm-3 col-5">
            <a download="<?php echo $job["slug"].'-business-qr-code'; ?>" href="<?php echo SITE_URL.'content/qr-codes/'.$job["slug"].'-business-qr-code.jpg'; ?>" target="_blank"><img class="mb-3" src="<?php echo SITE_URL.'content/qr-codes/'.$job["slug"].'-business-qr-code.jpg'; ?>" /></a>
          </div>
          <div class="col-lg-8 col-md-6 col-sm-9 col-7">
          <h6 class="mt-1"><?=$job["name"]?></h6>
            <p><?=$job["position"]?></p>
            <a download="<?php echo $job["slug"].'-business-qr-code'; ?>" href="<?php echo SITE_URL.'content/qr-codes/'.$job["slug"].'-business-qr-code.jpg'; ?>" target="_blank" class="btn btn-icon mb-3"><i class="material-icons">file_download</i>Download</a>
            <p class="mb-5"><a href="<?php echo $url; ?>" target="_blank"><?php echo $url; ?></a></p>
          </div>
        </div>
      </div>
  
    <?php endwhile; ?>
    </div>
<?php endif;

$resources = mysqli_query($myg_db, "select `id`, `type`, `image`, `file` from `myg_resources` order by `type` asc") or die(mysqli_error($myg_db));
$r = array();
$i=0;
while ($res = mysqli_fetch_assoc($resources)):
    $r[$res["type"]][$i]["id"] = $res["id"];
	  $r[$res["type"]][$i]["image"] = $res["image"];
    $r[$res["type"]][$i]["file"] = $res["file"];
    $i++;
endwhile; ?>

<?php foreach ($r as $type => $group): ?>
<h5 class="mt-5"><?php echo ucfirst($type); ?>s</h5>
<div id="<?php echo seoUrl($type); ?>s" class="flex-grid listing-grid image-grid grid-2 mt-4">
  <?php foreach($group as $item): ?>
    <div id="<?php echo $item["id"]; ?>" class="grid-item">
        <img src="<?php echo SITE_URL; ?>content/resources/<?php echo $item["image"]; ?>" />
        <a download="mygratuity-<?php echo seoUrl($type)."-".$item["id"]; ?>" href="<?php echo SITE_URL; ?>content/resources/<?php echo $item["file"]; ?>" target="_blank" class="btn btn-icon mt-3"><i class="material-icons">file_download</i>Download</a>
    </div>
  <?php endforeach; ?>
</div>
<?php endforeach; ?>