<button id="new-resource" class="btn btn-icon float-end"><i class="material-icons">add</i>Add New Resource</button>
<h3>Resources</h3>

<?php $resources = mysqli_query($myg_db, "select `id`, `type`, `image`, `file`, `name` from `myg_resources` order by `type` asc") or die(mysqli_error($myg_db));
$r = array();
$i=0;
while ($res = mysqli_fetch_assoc($resources)):
    $r[$res["type"]][$i]["id"] = $res["id"];
	  $r[$res["type"]][$i]["image"] = $res["image"];
    $r[$res["type"]][$i]["file"] = $res["file"];
    $r[$res["type"]][$i]["name"] = $res["name"];
    $i++;
endwhile;
$i=0; ?>

<div class="row mt-5">
  <div class="col-md-12">

<?php foreach ($r as $type => $group): ?>
<h5<?php echo ($i!=0 ? ' class="mt-5"' : ''); ?>><?php echo ucfirst($type); ?>s</h5>
<div id="<?php echo seoUrl($type); ?>s" class="current-resources flex-grid listing-grid image-grid grid-4">
  <?php foreach($group as $item): ?>
    <div id="<?php echo $item["id"]; ?>" class="grid-item">
        <img src="<?php echo SITE_URL; ?>content/resources/<?php echo $item["image"]; ?>" />
        <h4><?php echo $item["name"]; ?></h4>
        <span class="material-icons">close</span>
    </div>
  <?php endforeach; ?>
</div>
<?php $i++;
endforeach; ?>

  </div>
</div>

<div id="add-new-resource" class="bg-light d-none">
    <div class="row">
        <div class="col-md-12">
            <h3 class="mt-1">Add new resource</h3>
            <span class="add-new-resource-close"><i class="material-icons">close</i></span>
        </div>
        <div class="col-md-12">  
            <form enctype="multipart/form-data" method="post" class="row needs-validation" novalidate>
                <div class="col-md-12">
                    <label for="type-field" class="form-label">Resource Type</label>
                    <input type="text" autocomplete="off" name="type" class="form-control" id="type-field" required>
					<div class="invalid-feedback">
                    Please enter type.
                    </div>
					<ul class="type-suggest"></ul>
                </div>
                <div class="col-12">
                    <label for="image-field" class="form-label">Preview Image</label>
                    <input type="file" name="image" class="form-control" id="image-field" required>
                    <div class="invalid-feedback">
                        Please select image.
                    </div>
                </div>
                <div class="col-12">
                    <label for="file-field" class="form-label">File</label>
                    <input type="file" name="file" class="form-control" id="file-field" required>
                    <div class="invalid-feedback">
                        Please select file.
                    </div>
                </div>
                <div class="col-12">
                    <label for="name-field" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" id="name-field" required>
                    <div class="invalid-feedback">
                        Please enter name.
                    </div>
                </div>
                <div class="col-md-12">
                    <button id="add-new-resource-button" class="btn btn-icon" type="submit"><i class="material-icons">add</i>Add new resource</button>
                    <span class="form-loading d-none rotate"><i class="material-icons">refresh</i></span>
                </div>
            </form>
        </div>
    </div>
</div>