<!DOCTYPE html>
<html>
<head>

    <title>Gratuitee Search - MyGratuity</title>
	<?php include(SITE_PATH.'includes/head.php'); ?>

</head>

<body id="search" class="bg-light">

	<?php 
	$header_title = "Give Gratuity";
	include(SITE_PATH.'includes/header.php');
  
    $business_name = $_GET["business"];

  if (isset($_GET["business_id"]) && $_GET["business_id"]!=''): 
    $_GET["business"] = $biz_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_GET["business_id"]))); 
  endif;

  if (is_numeric($_GET["business"])):
    $biz_id = mysqli_real_escape_string($myg_db, strip_tags(trim($_GET["business"])));
    $biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select `name` from `myg_businesses` where `id` = '".$biz_id."'"));
    $business_name = $biz["name"];
  endif;

  if (isset($_GET["business-qr"])):
    $slug = mysqli_real_escape_string($myg_db, strip_tags($_GET["business-qr"]));
    $biz = mysqli_fetch_assoc(mysqli_query($myg_db, "select `name`, `id` from `myg_businesses` where `slug` = '".$slug."'"));
    $business_name = $biz["name"];
    $biz_id = $biz["id"];
    $_GET["search"] = 'Search';
    $_GET["location"] = '';
  endif; 

  $search_phrase = '';
  if ($_GET["gratuitee"]!='' || $business_name!='' || $_GET["location"]!=''):
	$search_phrase = ($_GET["gratuitee"]!='' ? $_GET["gratuitee"].'+' : '') . ($business_name!='' ? $business_name.'+' : '') . ($_GET["location"]!='' ? $_GET["location"].'' : '');
	$sp = explode('+', $search_phrase);
	$search_phrase = '';
	$i=0;
	foreach ($sp as $word):
		if($i!=0): $search_phrase .= ', '; endif;
		$search_phrase .= $word;
		$i++;
	endforeach;
  endif;

  ?>

  <div id="main">

    <section id="search-bar" class="bg-light">

      <div class="container">
        <div class="row">
          <div class="col-12">
          <!--<small class="mb-2 ms-1 d-block">Select one or multiple search criteria.</small>-->
          <form id="desktop-search" method="get" class="d-flex d-none d-md-flex" action="<?php echo SITE_URL.'search/'; ?>">
            <input value="<?php echo $_GET["gratuitee"]; ?>" class="form-control me-2 form-control-lg rounded-pill fs-6" type="search" placeholder="Gratuitee Name or ID" aria-label="Search" name="gratuitee">
            <div class="search-business-field">
                <input value="<?php echo $business_name; ?>" class="form-control me-2 form-control-lg rounded-pill fs-6 business-suggest" autocomplete="off" type="search" placeholder="Business / Venue (Start Typing...)" aria-label="Search" name="business">
                <ul class="business-results"></ul>
                <input type="hidden" name="business_id" value="<?php echo $biz_id; ?>" />
            </div>
            <input value="<?php echo $_GET["location"]; ?>" class="form-control me-2 form-control-lg rounded-pill fs-6 location" type="search" placeholder="Location" aria-label="Search" name="location">
            <span class="material-icons get-location">gps_fixed</span>
            <div class="clear-form">Clear</div>
            <input type="submit" name="search" class="btn btn-success btn-lg rounded-pill fs-6 w-100 mt-3" value="Search">
          </form>
          <form id="mobile-search" class="d-block d-md-none" action="<?php echo SITE_URL.'search/'; ?>">
            <a id="mobile-search-button" class="btn collapsed btn-lg rounded-pill" data-bs-toggle="collapse" href="#mobile-filter" role="button" aria-expanded="false" aria-controls="mobile-filter">
              <?php echo ($search_phrase!='' ? '<strong>'.$search_phrase.'</strong>' : 'Search for Gratuitee'); ?> <i class="material-icons arrow-down">search</i>
            </a>
            <div class="row collapse" id="mobile-filter">
              <div class="col-md-6">
                <input name="gratuitee" value="<?php echo $_GET["gratuitee"]; ?>" class="form-control form-control-lg rounded-pill fs-6" type="search" placeholder="Search for Gratuitee" aria-label="Search" name="gratuitee">
                <span class="material-icons close-mobile-search">close</span>
                <div class="search-business-field">
                  <input value="<?php echo $business_name; ?>" class="form-control me-2 form-control-lg rounded-pill fs-6 business-suggest" autocomplete="off" type="search" placeholder="Business / Venue (Start Typing...)" aria-label="Search" name="business">
                  <ul class="business-results"></ul>
                  <input type="hidden" name="business_id" value="<?php echo $biz_id; ?>" />
                </div>
                <input name="location" value="<?php echo $_GET["location"]; ?>" class="form-control form-control-lg rounded-pill fs-6 mt-3 location" type="search" placeholder="Location" aria-label="Location" name="location">
                <span class="material-icons get-location">gps_fixed</span>
                <div class="clear-form">Clear</div>
                <button name="search" class="btn btn-success btn-lg rounded-pill fs-6 w-100 mt-3" type="submit">Search</button>
              </div>
            </div>
          </form>
          </div>
        </div>
      </div>

    </section>

    <div id="map-sidebar">
      <div id="show-sidebar">
        <span class="material-icons">expand_less</span>
        <h6>Gratuitees in selected area</h6>
      </div>
      <form method="get" action="<?php echo SITE_URL; ?>paying-gratuity/">
      <div id="search-results"></div>
      <div id="proceed-area">
        <div class="row mx-0">
          <div class="col-12 mb-3 mt-3 d-flex">
            <button class="btn btn-icon ms-auto w-100" type="submit"<?php ($_GET["gratuitees"]=='' ? ' disabled' : ''); ?>><i class="material-icons">navigate_next</i>Proceed to payment</button>
            <input type="hidden" name="gratuitee" value="<?php echo (isset($_GET["gratuitee"]) ? $_GET["gratuitee"] : ''); ?>" />
            <input type="hidden" name="business" value="<?php echo (isset($biz_id) ? $biz_id : ''); ?>" />
            <input type="hidden" name="location" value="<?php echo (isset($_GET["location"]) ? $_GET["location"] : ''); ?>" />
            <input type="hidden" name="bounds" value="<?php echo (isset($_GET["bounds"]) ? $_GET["bounds"] : ''); ?>" />
          </div>
        </div>
      </div>
      </form>
    </div>

    <div id="search-map"></div>
    <div id="map-modals" class="d-block d-lg-none"></div>

    <a href="#" id="view-map"><span class="material-icons">place</span>Map</a>
    <a href="#" id="search-area" class="d-none"><span class="material-icons">refresh</span>Search Area</a>

  </div>

	<?php //include(SITE_PATH.'includes/footer.php'); ?>
	
  	<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
  <script src="https://maps.googleapis.com/maps/api/js?v=3&key=<?php echo GOOGLE_API_KEY; ?>"></script>
  <script type="text/javascript" src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script type="text/javascript" src="<?php echo SITE_URL; ?>assets/js/jquery.ui.touch-punch.min.js"></script>

  <script type="text/javascript" src="<?php echo SITE_URL; ?>assets/js/scripts.js"></script>

  <?php
  $lat_long = "51.5080769,-0.1281691";
  $location = mysqli_real_escape_string($myg_db, $_GET["location"]);

  if ($location!=''):
      $lat_long = explode(",", $location);
      $lat = trim(isset($lat_long[0]) ? $lat_long[0] : '');
      $long = trim(isset($lat_long[1]) ? $lat_long[1] : '');

      if ((is_numeric($lat)) and (is_numeric($long))):
          $lat_long = $location;
      else:
          $my_location = getLocationInfoByIp();
          $my_country = $my_location["country"];
          if ($my_country!='UK'): $my_country = 'UK'; endif;
      
          $location = $location.' '.$my_country;
          $lat_long = get_lat_long($location);
      endif;

      if ($lat_long==',' || $lat_long=='55.378051,-3.435973'):
          $lat_long = '51.5080769,-0.1281691';
      endif;
  endif;
  ?>

  <script>
  var count = 0;
  $( "#map-sidebar" ).draggable({
    handle: "#show-sidebar", 
    axis: "y",
    stop: function() {
      /*count++;
      if (count>200) { */
        $('#show-sidebar').trigger('click');
      //}
    },
  });

  /* Map Search */
  (function( $ ){	  
    if ($('#search-map').length>0) {
      var map, timer;
      $(document).ready(function() {
        function myMap() {
          var mapProp= { 
              center: new google.maps.LatLng(<?php echo $lat_long; ?>), 
              zoom:12, 
              mapTypeControl: false,
              streetViewControl: false,
              rotateControl: false,
              fullscreenControl: false,
              clickableIcons: false,
              maxZoom: 18,
              zoomControl: true,
              zoomControlOptions: {
                position: google.maps.ControlPosition.RIGHT_CENTER,
              },
          };
          map = new google.maps.Map(document.getElementById("search-map"),mapProp);

          map.poi = function(state){

            var styles = [
              {
                "featureType": "transit",
                "stylers": [
                  { "visibility": "off" }
                ]
              },{
                "featureType": "poi",
                "stylers": [
                  { "visibility": "off" }
                ]
              },{
                "featureType": "landscape",
                "stylers": [
                  { "visibility": "off" }
                ]
              }
            ];

            this.set("styles", (state)? {} : styles );

          }
          map.poi(false);

          function newLocation(newLat,newLng){
              if (newLat!=='' && newLng!=='') {
                map.setCenter({
                    lat : newLat,
                    lng : newLng
                });
                map.setZoom(15);
              }
          }

          			<?php if ($_GET["gratuitees"]==''): ?>
					if ($('input[name="gratuitee"]').val()+$('input[name="business"]').val()+$('input[name="location"]').val()==='') {
						if ("geolocation" in navigator){ //check geolocation available 
							navigator.geolocation.getCurrentPosition(function(position){ 
								newLocation(position.coords.latitude,position.coords.longitude);
								$('.location').each(function() {
									  $(this).val('My Location');
                    update_mobile_search();
								});
                				$('#search-area').trigger('click');
							});
						}
					}
				  <?php endif;
				  
				  if ($_GET["location"]=='My Location' || isset($_SESSION["location"])): ?>
            <?php if (isset($_SESSION["location"])): echo $_SESSION["location"]; ?>
              const loc = sessionStorage.getItem("location").split(",");
              lat = Number(loc[0]);
              long = Number(loc[1]);
              newLocation(lat,long);
              $('#search-area').trigger('click');
            <?php else: ?>
              if ("geolocation" in navigator){
                navigator.geolocation.getCurrentPosition(function(position){ 
                  newLocation(position.coords.latitude,position.coords.longitude);
                  $('#search-area').trigger('click');
                });
              }
            <?php endif; ?>
            
          <?php endif; ?>

          map.addListener('bounds_changed', function() {
            $('#search-area').removeClass('d-none');
            timer = setTimeout(function() {
              var bounds = map.getBounds();
              $('input[name="bounds"]').val(bounds);
            }, 500);
          });

          $('#view-map').click(function (e) {
            var container = document.getElementById('map-sidebar'); 
            container.scrollTop = 0;
            $('#map-sidebar').addClass('map-view').attr('style', '');
            $(this).addClass('d-none');
          });

          $('#show-sidebar').click(function (e) {
            $('#map-sidebar').removeClass('map-view');
            $('#view-map').removeClass('d-none');
          });

          $('#search-area').click(function (e) {
              e.preventDefault();
              clearTimeout(timer);
              timer = setTimeout(function() {
                  var bounds = map.getBounds();
                  refreshList(bounds, true, true);
                  var container = document.getElementById('map-sidebar'); 
                  container.scrollTop = 0;
              }, 500);
              $('#search-area').addClass('d-none');
          });

          function refreshList(bounds, refresh=false, search_area=false) {
              var gratuitee = $('input[name="gratuitee"]').val();
              var business = $('input[name="business_id"]').val();
              if (business==='') { business = $('input[name="business"]').val(); }
			  var location = $('input[name="location"]').val();
              generateList('/ajax/refresh-list.php?bounds='+bounds+'&search_area='+search_area+'&refresh='+refresh+'&gratuitee='+gratuitee+'&business='+business+'&location='+location+'&gratuitees=<?php echo $_GET["gratuitees"]; ?>', refresh, showResults);
          }

          function generateList(url, refresh, cFunction) {
              var xhttp;
              xhttp=new XMLHttpRequest();
              xhttp.onreadystatechange = function() {
                  if (this.readyState == 4 && this.status == 200) {
                  cFunction(this, refresh);
                  }
              };
              xhttp.open("GET", url, true);
              xhttp.send();
          }

          var markers = {};
          var mrkrs = {};
          var infowindows = {};
		  var fitted = false;
          
          function clearOverlays() {
            $.each(markers, function( index, mr ) {
              mr.setMap(null);
            });
            markers = {};
          }

          function closeInfowindows() {
            $.each(infowindows, function( index, infowindow ) { if (infowindow) {infowindow.close(); }});
          }
          
          function showResults(xhttp, refresh=false) {
            console.log(xhttp.responseText);
            if (xhttp.responseText!='') {
              const image = "<?php echo SITE_URL; ?>assets/images/marker.png";
              var data = JSON.parse(xhttp.responseText);
			        var bounds = new google.maps.LatLngBounds();
              clearOverlays();
              if (data.html!='') {
                document.getElementById("search-results").innerHTML =
                data.html;
                $('#map-modals').html('');
                $.each(data.map, function( index, mrkr ) {
                  const myLatLng = { lat: Number(mrkr.lat), lng: Number(mrkr.long) };
                  var marker = new google.maps.Marker({
                      position: myLatLng,
                      map,
                      title: mrkr.name,
                      icon: image,
                      id: mrkr.id,
                      lat: Number(mrkr.lat),
                      lng: Number(mrkr.long)
                  });
                  markers[mrkr.id] = marker;
                  mrkrs[mrkr.id] = mrkr;
                  bounds.extend(myLatLng);

                  var data = "<h6 class='pt-1 pb-0 px-2'>"+mrkr.name+"</h6><p class='px-2 pb-0'>"+mrkr.address_line_1+" "+mrkr.address_line_2+" "+mrkr.town+" "+mrkr.postal_code+"</p>";
                  infowindows[mrkr.id] = new google.maps.InfoWindow({
                    content: data
                  });

                  $('#map-modals').append('<div class="modal-item d-none" id="marker-'+mrkr.id+'">'+data+'<a href="#" class="modal-show px-2">View details</a></div>');

                  closeInfowindows();

                  google.maps.event.addListener(marker, 'mouseover', function() {
                    closeInfowindows();
                    if($(window).width() > 991) {
                      infowindows[mrkr.id].open(map, marker);
                    }
                  });

                  // assuming you also want to hide the infowindow when user mouses-out
                  google.maps.event.addListener(marker, 'mouseout', function() {
                    closeInfowindows();
                  });
                  
                  google.maps.event.addListener(marker, 'click', function (evt) {
                  closeInfowindows();
                  if($(window).width() > 991) {
                    infowindows[this.id].open(map, marker);
                  }
                  $.each(markers, function( index, mr ) {
                    mr.setIcon("<?php echo SITE_URL; ?>assets/images/marker.png"); 
                  });
                  marker.setIcon("<?php echo SITE_URL; ?>assets/images/marker-highlighted.png"); 
                  var id = this.id;
                  //console.log(id);
                  $('#map-modals .modal-item').addClass('d-none');
                  $('#map-modals #marker-'+id).removeClass('d-none');
                  $('#search-results .accordion-collapse').each(function(){
                    //$(this).collapse('hide');
                    $(this).find('.grid-item').removeClass('selected').find('input').prop('checked', false);
                    $('#proceed-area button').prop("disabled", true);
                  });
                  var clicked = $('#flush-'+id);
                  clicked.collapse('show');
                  $('#search-results .accordion-button').removeClass('not-active');
                  if (!clicked.hasClass('collapsed')) {
                    $('#search-results .accordion-button').each(function() {
                      if ($(this).parent().attr('id')!==clicked) {
                        $(this).addClass('not-active');
                      }
                    });
                  }
                      if($(window).width() > 991) {
                        setTimeout(function(){
                          var scrollTo = document.getElementById('business-'+id);
                          $("#map-sidebar").animate({ scrollTop: scrollTo.offsetTop-68 }, 200);
                        }, 200);
                      }
                    });
                  
                  $('.accordion-button').click(function (e) {
                      e.preventDefault();
                      closeInfowindows();
                      var markerid = $(this).parent().attr('id').replace('business-', '');
                      $('#map-modals .modal-item').addClass('d-none');
                      $('#map-modals #marker-'+markerid).removeClass('d-none');
                      $.each(markers, function( index, mr ) {
                        mr.setIcon("<?php echo SITE_URL; ?>assets/images/marker.png"); 
                      });
                      if (!$(this).hasClass('collapsed')) {
                        infowindows[markerid].open(map,markers[markerid]);
                        markers[markerid].setIcon("<?php echo SITE_URL; ?>assets/images/marker-highlighted.png"); 
                        /*newLocation(markers[markerid].lat, markers[markerid].lng);
                        timer = setTimeout(function() {
                        var bounds = map.getBounds();
                        $('input[name="bounds"]').val(bounds);
                        }, 500);*/
                      }
                      $('.accordion-collapse').each(function() { $(this).collapse('hide'); });
                    });

                    $('.modal-show').click(function(e){
                      e.preventDefault();
                      var markerid = $(this).parent().attr('id').replace('marker-', '');
                      $('#show-sidebar').trigger('click');
                      setTimeout(function(){
                        var scrollTo = document.getElementById('business-'+markerid);
                        $("#map-sidebar").animate({ scrollTop: scrollTo.offsetTop-68 }, 200);
                      }, 200);
                    });
                });
                
                if (refresh===false) {
                  map.fitBounds(bounds);
                }

				
              } else {
                document.getElementById("search-results").innerHTML =
                '<div class="row no-results"><div class="col-12"><h3>Not Found</h3><p>We can not find any result for this query. Please broaden your search.</p></div></div>'
              }
            }
			<?php if (isset($_GET["bounds"]) && $_GET["bounds"]!=''):
				$bn = explode(',', str_replace(array('(', ')', ' '), array('','',''), $_GET["bounds"]));
				$lat_from = $bn[0];
				$lat_to = $bn[2];
				$long_from = $bn[1];
				$long_to = $bn[3]; ?>
				if (!fitted) {
					var bounds = new google.maps.LatLngBounds();
					const bfrom = { lat: Number(<?php echo $lat_from; ?>), lng: Number(<?php echo $long_from; ?>) };
					bounds.extend(bfrom);
					const bto = { lat: Number(<?php echo $lat_to; ?>), lng: Number(<?php echo $long_to; ?>) };
					bounds.extend(bto);
					map.fitBounds(bounds);
					$('#search-area').trigger('click');
					fitted = true;
				}
			<?php endif; ?>
            <?php if ($_GET["gratuitees"]==''): ?>
            	$('#proceed-area button').prop("disabled", true);
			<?php else:
				$grat = explode('-', $_GET["gratuitees"]);
				$biz_id = $grat[0]; ?>
				setTimeout(function(){
					var container = document.getElementById('map-sidebar'); 
					var scrollTo = document.getElementById('business-<?php echo $biz_id; ?>');
          $('#map-modals #marker-<?php echo $biz_id; ?>').removeClass('d-none');
					container.scrollTop = scrollTo.offsetTop;
				}, 300);
            <?php endif; ?>
          }

		    $(document).ready(function() {
            clearTimeout(timer);
            timer = setTimeout(function() {
                var bnd = false;
                <?php if (isset($_GET["bounds"])): ?>bnd = true;<?php endif; ?>
                if (bnd) {
                  var bounds = map.getBounds();
                } else if ($('input[name="location"]').val()!=='') {
                  var bounds = map.getBounds();
                } else { var bounds=''; }
                refreshList(bounds);
            }, 500);
            setTimeout(function() {
              $('#search-area').addClass('d-none');
            }, 1500);
         });

         $('#mobile-filter input').on("input",function() {
            update_mobile_search();
         });

          $(".get-location").click(function () { //user clicks button
              if ("geolocation" in navigator){ //check geolocation available 
                  //try to get user current location using getCurrentPosition() method
                  navigator.geolocation.getCurrentPosition(function(position){ 
                      $('.location').each(function() {
                          $(this).val('My Location');
                          update_mobile_search();
                      });
                      newLocation(position.coords.latitude,position.coords.longitude);
                      $('#search-area').trigger('click');
                  }, function(error){
					if (error.message==='User denied Geolocation') {
						alert("You have denied geolocation for your browser. Please allow location access in your browser settings.")
					} else {
						alert(error.message);
					}
				  });
              }else{
                  alert("Browser doesn't support geolocation!");
              }
          });
        }
        myMap();
      });
    }
  }(jQuery));
  </script>

</body>
</html>