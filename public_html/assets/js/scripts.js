(function( $ ){
  /* Header 
  window.onpageshow = function(event) {
    if ($('.navbar-toggler').hasClass('collapsed')==='false') {
      $('.navbar-toggler').trigger('click');
    }
  }*/
  /* Navbar */
  $('.navbar-toggler').click(function(){
    if ($(this).hasClass('collapsed')) {
      $('body').removeClass('disable-scroll');
    } else {
      $('body').addClass('disable-scroll');
    }
  });

  /* Tooltips */
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  });
   	
   	/* Select all checkbox */
   	$(".select-all").click(function () {
	    $('.listing-grid input[type="checkbox"]').prop('checked', $(this).prop("checked"));
	});

    /* Business / Venue Suggest */
    $('.business-suggest').on("input",function() { 
        var field = $(this);
        field.removeClass('is-invalid');
        $(this).closest('div').find('input[type="hidden"]').val('');
        var keyword = field.val();
        var search = false;
        var section = $(this).closest('section').attr('id');
        if (section==='search-bar' || section==='home-hero') { search = true; }
        $.ajax({
            method: "GET",
            url: '/ajax/business-suggest.php',
            contentType: "html",
            data: { keyword: keyword, search: search },
            dataType:"text",
            beforeSend : function(){
                field.parent().find('.business-results').html('');
            },
            success:function(data) {
                field.parent().find('.business-results').html(data);
            }
        });
    });

    $('.clear-form').click(function(){
      $(this).closest('section').find('input[type="search"],input[type="hidden"]').val('').change();
      $(this).closest('section').find('.business-results').html('');
    });

    $('body').on('click', 'ul.business-results li:not(:last-child)', function () {
        $(this).closest('div').find('input[type="hidden"]').val($(this).data('id'));
        $(this).closest('div').find('input[type="search"]').val($(this).html().replace('&amp;', '&'));
        update_mobile_search();
        $(this).parent().html('');
    });

   	/* Amount to pay */
	$('#payment-amount input[type="radio"]').click(function() {
		if ($(this).attr('id')==='pay-custom') {
			$('label[for="pay-custom"]').addClass('d-none');
			$('#pay-custom-field').removeClass('d-none').find('input').prop('required', true).focus();
		} else {
			$('label[for="pay-custom"]').removeClass('d-none');
			$('#pay-custom-field').prop('required', false).addClass('d-none');
		}
	});

	/*$('.select2').select2({
		placeholder: "Start typing to search…",
		allowClear: true
	});
	$('.select2').select2().on('select2:open', function(e){
		$('.select2-search__field').attr('placeholder', 'Start typing to search…');
	})*/

  function check_signup () {
    if ($('#accept-terms').prop('checked')) {
      $('#signup').prop("disabled", false);
    } else {
      $('#signup').prop("disabled", true);
    }
  }
  check_signup ();

  /* Accept Terms Checkbox */
  $('#accept-terms').click(function() {
      check_signup ();
  });

	/* Add new business */
	$('body').on('click', 'a.add-new', function(e) {
		e.preventDefault();
        $(this).closest('.business-results').html('');
		//$('#not-in-the-list span, a#add-new').addClass('d-none');
		$('a#cancel-add-new').removeClass('d-none');
        $('#business-name-field').val($("#business-field").val());
        $("#business-field").val("").change().addClass('d-none').attr('required', false);
		$('#add-new-business').removeClass('hidden');
        $('form#add-new-job').removeClass('was-validated');
		$('#business-name-field, #business-address-first-line-field, #town-field, #postcode-field, #type-of-work-field-1, #type-of-work-field-2').attr('required', true);
	});

	$('a#cancel-add-new').click(function(e) {
		e.preventDefault();
		$(this).addClass('d-none');
		//$('#not-in-the-list span, a#add-new').removeClass('d-none');
		$('#business-field').removeClass('d-none').attr('required', true);
		$('#add-new-business').addClass('hidden');
        $('form#add-new-job').removeClass('was-validated');
		$('#business-name-field, #business-address-first-line-field, #town-field, #postcode-field, #type-of-work-field-1, #type-of-work-field-2').attr('required', false);
		$('#business-field + .invalid-feedback').removeClass('mt-1');
		$('#business-field').removeClass('is-invalid');
	});

  /* Date range picker */
	$(function() {
		var start = moment().subtract(29, 'days');
		var end = moment();

		function cb(start, end) {
			$('#datepicker span, #datepicker-admin span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
		}

		$('#datepicker, #datepicker-admin').daterangepicker({
			startDate: start,
			endDate: end,
      locale: {
            "format": "DD/MM/YYYY",
      },
			ranges: {
			'Today': [moment(), moment()],
			'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
			'Last 7 Days': [moment().subtract(6, 'days'), moment()],
			'Last 30 Days': [moment().subtract(29, 'days'), moment()],
			'This Month': [moment().startOf('month'), moment().endOf('month')],
			'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
			}
		}, cb);

		cb(start, end);
	});

  /* Date picker single */
	$(function() {
    var end = moment();
    $('#datepicker-single').daterangepicker({
    "singleDatePicker": true,
    "timePicker": true,
    "timePicker24Hour": true,
    "showCustomRangeLabel": false,
	"timePickerIncrement": 15,
    "startDate": moment(),
    "endDate": moment(),
    "minDate": moment().subtract(60, 'days'),
    "maxDate": moment()
    }, function(start, end, label) {
      $('#datepicker-single span').html(end.format('MMMM D, YYYY HH:mm'));
      $('#previous-date-time-text').val(end.format('YYYY-MM-DD HH:mm'));
    });
    $('#datepicker-single span').html(end.format('MMMM D, YYYY HH:mm'));
	});

	function formatPostcode(str) {
      str = str.toUpperCase();
      str = str.replace(/[^0-9a-z]/gi, '');
      var parts = str.match(/^([A-Z]{1,2}\d{1,2}[A-Z]?)\s*(\d[A-Z]{2})$/);
      if (parts!==null) {
          parts.shift();
          str = parts.join(' ');
      }
      return str;
  }

  $('#postcode-field').unbind('keyup change input paste').bind('keyup change input paste',function(e){
      $(this).val(formatPostcode($(this).val()));
  });

})( jQuery );

/* Typewriter effect */
(function ($) {
  // writes the string
  //
  // @param jQuery $target
  // @param String str
  // @param Numeric cursor
  // @param Numeric delay
  // @param Function cb
  // @return void
  function typeString($target, str, cursor, delay, cb) {
    $target.html(function (_, html) {
      return html + str[cursor];
    });
    
    if (cursor < str.length - 1) {
      setTimeout(function () {
        typeString($target, str, cursor + 1, delay, cb);
      }, delay);
    }
    else {
      cb();
    }
  }

  /* Character Limit in Textarea */
  var maxchars = 255;
  $('.character-limit').keyup(function () {
      var tlength = $(this).val().length;
      $(this).val($(this).val().substring(0, maxchars));
      var tlength = $(this).val().length;
      remain = maxchars - parseInt(tlength);
      $(this).parent().find('.remain').text(remain);
  });

  /* Change Image Preview on upload */
  function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
		var str = e.target.result;
		var str = str.substring(
			str.indexOf(":") + 1, 
			str.lastIndexOf(";")
		);
		if (str==='image/jpeg' || str==='image/png') {
			$(input).closest('.profile-photo-container').find('.image-preview').html('<img src="'+e.target.result+'" />');
		} else {
            $(input).closest('.profile-photo-container').find('.image-preview').html('<img src="/assets/images/image-pending.jpg" />');
        }
      }
      reader.readAsDataURL(input.files[0]);
    }
  }

  $(".upload-image").on('change', function(){
   readURL(this);
  });

  /* Select & Proceed Button */
  $('body').on('click', '#search-results .grid-item h4, #search-results .grid-item span', function(){
    $(this).closest('.grid-item').find('input[type="checkbox"]').trigger('click');
  });
  $('body').on('click', '#search-results .accordion-button', function(){
    var clicked = $(this);
    $('#search-results .accordion-button').removeClass('not-active');
    if (!clicked.hasClass('collapsed')) {
      $('#search-results .accordion-button').each(function() {
        if ($(this).parent().attr('id')!==clicked) {
          $(this).addClass('not-active');
        }
      });
    }
    $('#search-results .accordion-collapse').each(function(){
      $(this).find('.grid-item').removeClass('selected').find('input').prop('checked', false);
      $('#proceed-area button').prop("disabled", true);
    });
  });
  $('body').on('change', '#search-results .grid-item input', function() {
    if ($(this).prop('checked')===true) {
      $(this).closest('.grid-item').addClass('selected');
    } else {
      $(this).closest('.grid-item').removeClass('selected');
    }
    var disabled = true;
    $('#search-results input[type="checkbox"]').each(function() {
      if ($(this).prop('checked')) { disabled = false; }
    });
    $('#proceed-area button').prop("disabled", disabled);
  });

  /* Listing Personal Statement */
  $('body').on('click', '#search-results .grid-item a.statement', function(e){
    e.preventDefault();
    $(this).toggleClass('active');
    $(this).closest('.grid-item').find('small').toggleClass('show');
  });

  /* Receive Confirmation */
  $('#receive-confirmation input[type="checkbox"]').click(function() {
    if ($(this).prop('checked')) { 
      $('#receive-confirmation input[type="text"]').removeClass('d-none').focus();
    } else {
      $('#receive-confirmation input[type="text"]').addClass('d-none');
    }
  });

  /* Previous Date */
  $('#previous-date-time input[type="checkbox"]').click(function() {
    if ($(this).prop('checked')) { 
      $('#datepicker-single').removeClass('d-none').focus();
    } else {
      $('#datepicker-single').addClass('d-none');
    }
  });

  /* Make Proceed Area Sticky */
  var pro = $('#proceed-area');
  if (pro.length) {
    $(window).on("load resize scroll",function(e){
      var offset = pro.offset();
      var hei = $(pro).height();
      var pos = offset.top;
      if ($(window).scrollTop() + $( window ).height() - hei >= pos) {
        pro.removeClass('sticky');
      } else {
        pro.addClass('sticky');
      }
    });
  }

  /* Remove login hero image in short screens */
  $(window).on('resize', function() {
	var mhh = 200 + $('#login-side h1').height();
	var lhh = $('#login-hero-image').height();
	var wh = $(window).height();
	if (wh-lhh<mhh) {
		$('#login-hero-image').addClass('opacity-0');
	} else {
		$('#login-hero-image').removeClass('opacity-0');
	}
  });

  /* Save Profile */
  $("body").on("submit","#profile", function(e){
    e.preventDefault();
	e.stopImmediatePropagation();
	$('.form-loading').addClass('d-none');
	$('.form-saved').addClass('d-none');
	var formData = new FormData(this);
	var files = $('#profile-photo-field')[0].files;
    if(files.length > 0 ){ formData.append('profile_photo',files[0]); }
  	$.ajax({
		method: "POST",
		url: '/ajax/save-profile.php',
		data: formData,
		enctype: 'multipart/form-data',
		contentType: false,
        processData: false,
		beforeSend : function(){
			$('#update-profile + .form-loading').removeClass('d-none');
      $('#profile').removeClass('was-validated');
      $('#profile input, #profile textarea').removeClass('is-invalid');
		},
		success:function(data) {
            data = JSON.parse(data);
			if (data.error===true) {
                $('#profile').removeClass('was-validated');
                $('.form-loading').addClass('d-none');
                if (data.image_error===true) {
                    $('#profile-photo-field + .invalid-feedback').html(data.image_message);
                    $('#profile-photo-field').addClass('is-invalid');
                }
                if (data.name_error===true) {
                    $('#name-field + .invalid-feedback').html(data.name_message);
                    $('#name-field').addClass('is-invalid');
                }
                if (data.surname_error===true) {
                    $('#surname-field + .invalid-feedback').html(data.surname_message);
                    $('#surname-field').addClass('is-invalid');
                }
            } else {
                $('#update-profile + .form-loading').addClass('d-none');
                $('#update-profile').siblings('.form-saved').removeClass('d-none');
                if (data.heic===true) {
                    location.reload();
                }
            }
		}
	});
  });

  /* Save Business Details */
  $("body").on("submit","#business-details-form", function(e){
    e.preventDefault();
	  e.stopImmediatePropagation();
	  $('.form-loading').addClass('d-none');
	  $('.form-saved').addClass('d-none');
    var formData = new FormData(this);
  	$.ajax({
		method: "POST",
		url: '/ajax/save-business.php',
		data: formData,
		enctype: 'multipart/form-data',
		contentType: false,
        processData: false,
		beforeSend : function(){
			$('#update-business + .form-loading').removeClass('d-none');
      $('#business-details-form').removeClass('was-validated');
      $('#business-details-form input, #business-details-form textarea').removeClass('is-invalid');
		},
		success:function(data) {
      data = JSON.parse(data);
			if (data.error===true) {
          $('#business-details-form').removeClass('was-validated');
          $('.form-loading').addClass('d-none');
      } else {
          $('#update-business + .form-loading').addClass('d-none');
          $('#update-business').siblings('.form-saved').removeClass('d-none');
      }
		}
	});
  });

  /* Save Bank */
  $("body").on("submit","#bank", function(e){
    e.preventDefault();
	e.stopImmediatePropagation();
	$('.form-loading').addClass('d-none');
	$('.form-saved').addClass('d-none');
	var bank_account_name = $('#bank-name-field').val();
	var sort_code = $('#sort-code-field').val();
	var bank_account_number = $('#bank-account-number-field').val();
  	$.ajax({
		method: "GET",
		url: '/ajax/save-profile.php',
		contentType: "html",
		data: { bank_account_name: bank_account_name, sort_code: sort_code, bank_account_number: bank_account_number },
		dataType:"text",
		beforeSend : function(){
			$('#update-bank-details + .form-loading').removeClass('d-none');
            $('#bank').removeClass('was-validated');
            $('#bank input').removeClass('is-invalid');
		},
		success:function(data) {
            data = JSON.parse(data);
			if (data.error===true) {
                $('#bank').removeClass('was-validated');
                $('.form-loading').addClass('d-none');
                if (data.bank_account_name_error===true) {
                    $('#bank-name-field + .invalid-feedback').html(data.bank_account_name_message);
                    $('#bank-name-field').addClass('is-invalid');
                }
                if (data.sort_code_error===true) {
                    $('#sort-code-field + .invalid-feedback').html(data.sort_code_message);
                    $('#sort-code-field').addClass('is-invalid');
                }
                if (data.bank_account_number_error===true) {
                    $('#bank-account-number-field + .invalid-feedback').html(data.bank_account_number_message);
                    $('#bank-account-number-field').addClass('is-invalid');
                }
			} else {
                $('#update-bank-details + .form-loading').addClass('d-none');
			    $('#update-bank-details').siblings('.form-saved').removeClass('d-none');
            }
		}
	});
  });

  $('#sort-code-field').unbind('keyup change input paste').bind('keyup change input paste',function(e){
    $(this).val($(this).val().match(/\d+/g).join("").replace(/(\d{2})\-?(\d{2})\-?(\d{2})/,'$1-$2-$3'))
  });

  $('#bank-account-number-field').unbind('keyup change input paste').bind('keyup change input paste',function(e){
    var $this = $(this);
    var val = $this.val();
    var valLength = val.length;
    var maxCount = $this.attr('maxlength');
    if(valLength>maxCount){
        $this.val($this.val().substring(0,maxCount));
  }
}); 

    /* Resources */
    $('#new-resource').click(function() {
        $('#add-new-resource').removeClass('d-none');
        $('body').addClass('disable-scroll');
        
    });

    $('.add-new-resource-close').click(function(e) {
        $('#add-new-resource').addClass('d-none').find('form').removeClass('was-validated').find('input[type="file"], select, input[type="text"]').val('').change();
        $('body').removeClass('disable-scroll');
    });
  
  /* Add New Resource Form */
  if ($('#admin').length>0) {
    $("body").on("submit","#add-new-resource form", function(e){
        e.preventDefault();
        e.stopImmediatePropagation();
        $('.form-loading').addClass('d-none');
        $('.form-saved').addClass('d-none');
        var formData = new FormData(this);
		var image = $('#image-field')[0].files;
        if(image.length > 0 ){ formData.append('image',image[0]); }
        var file = $('#file-field')[0].files;
        if(file.length > 0 ){ formData.append('file',file[0]); }
        $.ajax({
            method: "POST",
            url: '/ajax/add-resource.php',
            data: formData,
            enctype: 'multipart/form-data',
            contentType: false,
            processData: false,
            beforeSend : function(){
                $('#add-new-resource-button + .form-loading').removeClass('d-none');
            },
            success:function(data) {
              //console.log(data);
                data = JSON.parse(data);
                if (data.error!==true) {
                  $('.add-new-resource-close').trigger('click');
                  $('.current-resources.'+data.type+'s').append(data.item);
                } else {
                  if (data.image_error===true) {
                    $('#image-field + .invalid-feedback').html(data.image_message);
                    $('#image-field').addClass('is-invalid');
                  }
                  if (data.file_error===true) {
                    $('#file-field + .invalid-feedback').html(data.file_message);
                    $('#file-field').addClass('is-invalid');
                  }
                  
                }
                $('.form-loading').addClass('d-none');
            }
        });
    });

	/* Type Suggest */
	$('#type-field').on("input",function() { 
        var field = $(this);
        field.removeClass('is-invalid');
        var keyword = field.val();
        $.ajax({
            method: "GET",
            url: '/ajax/type-suggest.php',
            contentType: "html",
            data: { keyword: keyword },
            dataType:"text",
            beforeSend : function(){},
            success:function(data) {
                $('.type-suggest').html(data);
				$('.type-suggest').find('li').click(function() {
					field.val($(this).html());
					$(this).parent().html('');
				});
            }
        });
    });

    $('body').on('click', '.current-resources .grid-item span', function(e) {
        e.preventDefault();
	    e.stopPropagation();
        if (confirm('Are you sure you want to delete this resource?')) {
            var res = $(this);
            var res_id = res.parent().attr('id').replace('res-', '');
             $.ajax({
                method: "GET",
                url: '/ajax/delete-resource.php',
                contentType: "html",
                data: { res_id: res_id },
                dataType:"text",
                beforeSend : function(){
                    res.parent().addClass('delete-loading');
                },
                success:function(data) {
                    //console.log(data);
                    res.parent().remove();
                }
            });
        }
    });
  }

  /* Tab linking */
  // deep linking - load tab on refresh
  let url = location.href.replace(/\/$/, '');
  if (location.hash) {
    $(location.hash+'-tab').trigger('click');
  }
  // change url based on selected tab
  const selectableTabList = [].slice.call(document.querySelectorAll('button[data-bs-toggle="tab"]'));
  selectableTabList.forEach((selectableTab) => {
    const selTab = new bootstrap.Tab(selectableTab);
    selectableTab.addEventListener('click', function () {
      var newUrl;
      const hash = selectableTab.getAttribute('data-bs-target');
      if (hash == '#gratuity-received' || hash == '#reports') {
        newUrl = url.split('#')[0];
      } else {
        newUrl = url.split('#')[0] + hash;
      }
      history.replaceState(null, null, newUrl);
	  if (hash == '#resources') {
		  if ($('#business-qr-codes > div').length != $('#current-jobs .flex-grid .grid-item').length) {
			  location.reload();
		  }
	  }
    });
  });

  /* Add new job buttons */
  $('.add-new-job').click(function() {
	  $('#add-new-job-modal').removeClass('d-none');
	  $('body').addClass('overflow-hidden');
  });

  $('.add-new-job-close').click(function() {
	  $('#add-new-job-modal').addClass('d-none');
	  $('body').removeClass('overflow-hidden');
    $('#add-new-job input').val('');
    $('#business-field').val('').trigger('change');
    $('#type-of-work-field-1').val('').trigger('change');
    $('#type-of-work-field-2').val('').trigger('change');
    $('#cancel-add-new').trigger('click');
  });

  /* Add New Job Form */
  if ($('#my-account').length>0) {
    $("body").on("submit","#add-new-job", function(e){
        e.preventDefault();
        e.stopImmediatePropagation();
        $('.form-loading').addClass('d-none');
        $('.form-saved').addClass('d-none');
        var position = $('#position-field').val();
        var business = $('#business-field').val();
		    var business_id = $('input[name="business_id"]').val();
        var business_name = $('#business-name-field').val();
        var business_address_1 = $('#business-address-first-line-field').val();
        var business_address_2 = $('#business-address-second-line-field').val();
        var town = $('#town-field').val();
        var postcode = $('#postcode-field').val();
        var type_of_work_1 = $('#type-of-work-field-1').val();
        var type_of_work_2 = $('#type-of-work-field-2').val();
        $.ajax({
            method: "GET",
            url: '/ajax/add-new-job.php',
            contentType: "html",
            data: { position: position, business: business, business_id: business_id, business_name: business_name, business_address_1: business_address_1, business_address_2: business_address_2, town: town, postcode: postcode, type_of_work_1: type_of_work_1, type_of_work_2: type_of_work_2 },
            dataType:"text",
            beforeSend : function(){
                $('#add-new-job-button + .form-loading').removeClass('d-none');
            },
            success:function(data) {
              data = JSON.parse(data);
              if (data.error!==true) {
                  $('#add-new-job-button + .form-loading').addClass('d-none');
                  $('#add-new-job-modal').addClass('d-none');
                  $('body').removeClass('overflow-hidden');
				  var status = data.status;
				  if (data.status==='Approve') { status = 'Awaiting Approval'; }
                  if ($('#current-jobs .listing-grid').find('.no-jobs').length>0) {
                    $('#current-jobs .listing-grid').html('<div class="grid-item"><h4>'+position+'</h4><small>'+data.biz_name+'<i class="status-'+data.status+'>'+status+'</i><br><br><a href="mailto:support@mygratuity.co.uk">Contact us</a> if you own this business and do not have Business Admin status.</small><a href="#" id="job-'+data.id+'" class="cease-employment">Cease employment</a></div>');
                  } else {
                    $('#current-jobs .listing-grid').append('<div class="grid-item"><h4>'+position+'</h4><small>'+data.biz_name+'<i class="status-'+data.status+'>'+status+'</i><br><br><a href="mailto:support@mygratuity.co.uk">Contact us</a> if you own this business and do not have Business Admin status.</small><a href="#" id="job-'+data.id+'" class="cease-employment">Cease employment</a></div>');
                  }
                  $('#add-new-job input').val('');
                  $('#business-field').val('').trigger('change');
                  $('#type-of-work-field-1').val('').trigger('change');
                  $('#type-of-work-field-2').val('').trigger('change');
                  $('#cancel-add-new').trigger('click');
                  if ($('#current-jobs .listing-grid .grid-item').length>2) { $('span.add-new-job').addClass('d-none'); }
				  location.reload();
              } else {
                if (data.business_error===true) {
                  $('#business-field + .invalid-feedback').html(data.business_message).addClass('mt-1');
                  $('#business-field').addClass('is-invalid');
                  $('#business-name-field').val(business);
                      $('.add-new').trigger('click');	
                }
                if (data.business_name_error===true) {
                  $('#business-name-field + .invalid-feedback').html(data.business_name_message);
                  $('#business-name-field').addClass('is-invalid');
                }
                $('.form-loading').addClass('d-none');
              }
            }
        });
    });

    /* Received Gratuity List */
    $('#datepicker').on('DOMSubtreeModified', function(e){
        e.preventDefault();
        e.stopImmediatePropagation();
        var date = $('#datepicker span').html();
        if (date!='') {
          $.ajax({
            method: "GET",
            url: '/ajax/gratuity-received.php',
            contentType: "html",
            data: { date: date },
            dataType:"text",
            beforeSend : function(){
                $('#gratuity-received-list').html('<div id="loading"><span class="material-icons rotate">refresh</span></div>');
            },
            success:function(data) {
                //console.log(data);
                $('#gratuity-received-list').html(data);

                /* Gratuity received details */
                $('#gratuity-received-list .grid-item').click(function(e){
                  e.preventDefault();
                  var grid_item = $(this);
                  $('#gratuity-received-list .grid-item').not(grid_item).removeClass('visible');
                  if (grid_item.hasClass('visible')) {
                  grid_item.removeClass('visible');  
                  } else {
                  grid_item.addClass('visible');  
                  }
                });

                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                  return new bootstrap.Tooltip(tooltipTriggerEl)
                });
            }
          });
        }
    });
    $('#datepicker').trigger('DOMSubtreeModified');
  }

  if ($('#admin').length>0) {
    /* Report details */
    $('#datepicker').on('DOMSubtreeModified', function(e){
        e.preventDefault();
        e.stopImmediatePropagation();
        var date = $('#datepicker span').html();
        if (date!='') {
          $.ajax({
            method: "GET",
            url: '/ajax/reports.php',
            contentType: "html",
            data: { date: date },
            dataType:"text",
            beforeSend : function(){
                $('#reports-table').html('<div id="loading"><span class="material-icons rotate">refresh</span></div>');
            },
            success:function(data) {
                //console.log(data);
                $('#reports-table').html(data);

                /* Report details */
                $('#reports-table .date,#reports-table .gratuitee,#reports-table .amount,#reports-table .paid-status,#reports-table .action').click(function(e){
                    e.preventDefault();
                    var report_item = $(this).parent();
                    $('#reports-table .report-item').not(report_item).removeClass('active');
                    if (report_item.hasClass('active')) {
                    report_item.removeClass('active');  
                    } else {
                    report_item.addClass('active');  
                    }
                });

                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                  return new bootstrap.Tooltip(tooltipTriggerEl)
                });
            }
          });
        }
    });
    $('#datepicker').trigger('DOMSubtreeModified');
  }

  /* Cease Employment */
  $("body").on("click",".cease-employment", function(e){
	  e.preventDefault();
	  e.stopPropagation();
	  if (confirm('Are you sure you want to cease this employment  (Note: You will still be able to see gratuity earned in this role in the Gratuity Received section of your account)?')) {
		  var job = $(this);
		  var job_id = job.attr('id').replace('job-', '');
		  $.ajax({
			method: "GET",
			url: '/ajax/cease-employment.php',
			contentType: "html",
			data: { job_id: job_id },
			dataType:"text",
			beforeSend : function(){
				job.closest('.grid-item').addClass('delete-loading');
			},
			success:function(data) {
				job.closest('.grid-item').remove();
				$('span.add-new-job').removeClass('d-none');
			}
		});
	  }
  });

  /* Save Password */
  $("body").on("submit","#password", function(e){
    e.preventDefault();
	e.stopImmediatePropagation();
    var error = false;
	$('.form-loading').addClass('d-none');
	$('.form-saved').addClass('d-none');
	var password = $('#password-field').val();
	var password2 = $('#password-confirm-field').val();
    if (password!=password2) {
        $('#password-field + .invalid-feedback').html('Passwords do not match.');
        error = true;
    }
    if ($('#password-field').val().length<8) {
        $('#password-field + .invalid-feedback').html('Your password should be at least 8 characters.');
        error = true;
    }
    if (error) {
        $('#password').removeClass('was-validated');
        $('#password').find('input').addClass('is-invalid');
    } else {
        $.ajax({
            method: "GET",
            url: '/ajax/save-profile.php',
            contentType: "html",
            data: { password: password, password2: password2 },
            dataType:"text",
            beforeSend : function(){
                $('#update-password-button + .form-loading').removeClass('d-none');
            },
            success:function(data) {
				data = JSON.parse(data);
				if (data.error===true) {
					$('#password').removeClass('was-validated');
					$('#password').find('input').addClass('is-invalid');
					$('#password-field + .invalid-feedback').html(data.password_message);
                    $('.form-loading').addClass('d-none');
				} else {
					$('#password').find('input').removeClass('is-invalid');
					$('#update-password-button').siblings('.form-saved').removeClass('d-none');
					$('#update-password-button + .form-loading').addClass('d-none');
				}
			}
        });
    }
  });

  /* Tipping Settings */
  $(document).on('change', '#personal-tipping, #all-staff-tipping', function() {
    var checked = false;
    if(this.checked) {
      checked = true;
    }
    var tipping = $(this).attr('id').replaceAll('-', '_');
    var biz_id = $(this).closest('.accordion').data('id');
	
    if ($('#all-staff-tipping').prop('checked')!==true && $('#personal-tipping').prop('checked')!==true) {
      alert('At least one type of tipping should be checked.');
      $(this).prop('checked', true);
    } else {

      $.ajax({
          method: "GET",
          url: '/ajax/tipping-setting.php',
          contentType: "html",
          data: { tipping: tipping, checked: checked, biz_id: biz_id },
          dataType:"text",
          beforeSend : function(){},
          success:function(data) {}
      });

      if ($('#all-staff-tipping').prop('checked')===true) {
        $('#all-staff-settings').removeClass('d-none');
      } else {
        $('#all-staff-settings').addClass('d-none');
      }
    }
  });

  /* Save All Staff */
  $("body").on("submit","#all-staff-settings", function(e){
    e.preventDefault();
	  e.stopImmediatePropagation();
	  $('.form-loading').addClass('d-none');
	  $('.form-saved').addClass('d-none');
    var formData = new FormData(this);
  	$.ajax({
      method: "POST",
      url: '/ajax/all-staff-settings.php',
      data: formData,
      enctype: 'multipart/form-data',
      contentType: false,
          processData: false,
      beforeSend : function(){
        $('#update-all-staff + .form-loading').removeClass('d-none');
        $('#all-staff-settings').removeClass('was-validated');
        $('#all-staff-settings input, #business-details-form textarea').removeClass('is-invalid');
      },
      success:function(data) {
        console.log(data);
        data = JSON.parse(data);
        if (data.error===true) {
            $('#all-staff-settings').removeClass('was-validated');
            $('.form-loading').addClass('d-none');
        } else {
            $('#update-all-staff + .form-loading').addClass('d-none');
            $('#update-all-staff').siblings('.form-saved').removeClass('d-none');
            if (data.heic===true) {
                $('#all-staff-settings img').attr('src', data.image);
            }
        }
      }
    });
  });

  /* Staff Listing */
  if($("#business-admin").length > 0) {
    function staff_listing(biz_id, orderby='name', order='desc') {
        $.ajax({
            method: "GET",
            url: '/ajax/staff.php',
            contentType: "html",
            data: { biz_id: biz_id, orderby: orderby, order: order },
            dataType:"text",
            beforeSend : function(){
                $('#staff-listing').html('<div class="loading"><span class="material-icons rotate">refresh</span></div>');
            },
            success:function(data) {
                $('#staff-listing').html(data);
            }
        });
    }
    staff_listing($('#business-admin .accordion').data('id'));
    
    /* Approve Staff Setting */
    $(document).on('change', '#approve-staff', function() {
        var checked = this.checked;
        var biz_id = $(this).closest('.accordion').data('id');
        var orderby = $('#order-staff').val();
        var order = $('#staff-order').val();
        if (!checked) {
            $("#order-staff option[value='J.status']").remove();
        } else {
            $('#order-staff').append($('<option>', {
                value: 'J.status',
                text: 'Status'
            }));
        }
        $.ajax({
            method: "GET",
            url: '/ajax/approve-staff.php',
            contentType: "html",
            data: { checked: checked, biz_id: biz_id },
            dataType:"text",
            beforeSend : function(){},
            success:function(data) {
                staff_listing(biz_id, orderby, order);
            }
        });
    });

    /* Staff Order */
    $(document).on('change', '#order-staff, #staff-order', function() {
        var biz_id = $(this).closest('.accordion').data('id');
        var orderby = $('#order-staff').val();
        var order = $('#staff-order').val();
        staff_listing(biz_id, orderby, order);
    });

    var previous;
    $(document).on('focus', '.status-change', function () {
        // Store the current value on focus and on change
        previous = this.value;
    }).on('change', '.status-change', function() {
      	var job_id = $(this).attr('id').replace('status-','');
		    var item = $(this);
        var status = $(this).val();
        var biz_id = $(this).closest('.accordion').data('id');
        var all_staff_disabled = false;
        var all_staff_check = $(this).closest('.grid-item').find('.all-staff').attr('id');
        var all_staff = $(this).closest('.grid-item').find('.all-staff').prop('checked');
        if (all_staff===true) {
          all_staff_disabled = true;
          $('.all-staff:not(#'+all_staff_check+')').each(function(){
            if ($(this).prop('checked')===true) {
              all_staff_disabled = false;
            }
          });
        }
        if (all_staff_disabled===true) {
          alert('At least one staff should be selected in all staff.');
          $(this).closest('.grid-item').find('.all-staff').prop('checked', true);
          $(this).val(previous);
        } else {
          $.ajax({
            method: "GET",
            url: '/ajax/status-change.php',
            contentType: "html",
            data: { job_id: job_id, biz_id: biz_id, status: status },
            dataType:"text",
            beforeSend : function(){},
            success:function(data) {
              if (status === 'Enabled') {
                item.closest('.grid-item').find('.all-staff').prop('checked', true).prop('disabled', false);
              } else if (status === 'Blocked' || status === 'Disabled') {
                item.closest('.grid-item').find('.all-staff').prop('checked', false).prop('disabled', true);
              } else if (status === 'Approve') {
                item.closest('.grid-item').find('.all-staff').prop('checked', false).prop('disabled', false);
              }
            }
          });
        }
	    });

	$(document).on('change', '.admin-setting', function() {
      	var job_id = $(this).attr('id').replace('admin-setting-','');
        var admin = $(this).val();
        var biz_id = $(this).closest('.accordion').data('id');
        $.ajax({
			method: "GET",
			url: '/ajax/admin-setting.php',
			contentType: "html",
			data: { job_id: job_id, biz_id: biz_id, admin: admin },
			dataType:"text",
			beforeSend : function(){},
			success:function(data) { console.log(data); }
		});
	});

    $(document).on('change', '.all-staff', function() {
      	var job_id = $(this).attr('id').replace('all-staff-','');
        var all_staff = $(this).prop('checked');
        var biz_id = $(this).closest('.accordion').data('id');
        var all_staff_disabled = false;
        if (all_staff===false) {
          all_staff_disabled = true;
          $('.all-staff').each(function(){
            if ($(this).prop('checked')===true) {
              all_staff_disabled = false;
            }
          });
        }
        if (all_staff_disabled===true) {
          alert('At least one staff should be selected in all staff.');
          $(this).prop('checked', true);
        } else {
          $.ajax({
            method: "GET",
            url: '/ajax/all-staff.php',
            contentType: "html",
            data: { job_id: job_id, biz_id: biz_id, all_staff: all_staff },
            dataType:"text",
            beforeSend : function(){},
            success:function(data) { console.log(data); }
          });
        }
	});
  }

  /* Mobile Search */
  $('#mobile-search-button').click(function(){
    setTimeout(function() {
      $('#mobile-search input[name="gratuitee"]').focus();
    }, 400);
    $('#map-sidebar').addClass('search-open');
  });
  $('.close-mobile-search').click(function() {
    $('#mobile-search-button').addClass('collapsed');
    $('#mobile-filter').removeClass('show');
    $('#map-sidebar').removeClass('search-open');
  });

  /* Credit Card */
  $('input[name="cardnumber"]').on("keydown", function(e) {
    var cursor = this.selectionStart;
    if (this.selectionEnd != cursor) return;
    if (e.which == 46) {
        if (this.value[cursor] == " ") this.selectionStart++;
    } else if (e.which == 8) {
        if (cursor && this.value[cursor - 1] == " ") this.selectionEnd--;
    }
  }).on("input", function() {
    var value = this.value;
    var cursor = this.selectionStart;
    var matches = value.substring(0, cursor).match(/[^0-9]/g);
    if (matches) cursor -= matches.length;
    value = value.replace(/[^0-9]/g, "").substring(0, 16);
    var formatted = "";
    for (var i=0, n=value.length; i<n; i++) {
        if (i && i % 4 == 0) {
            if (formatted.length <= cursor) cursor++;
            formatted += " ";
        }
        formatted += value[i];
    }
    if (formatted == this.value) return;
    this.value = formatted;
    this.selectionEnd = cursor;
  });

  $('input[name="cc-exp"]').on("keydown", function(e) {
    var string = $(this).val().replace(
      /^([1-9]\/|[2-9])$/g, '0$1/' // 3 > 03/
    ).replace(
      /^(0[1-9]|1[0-2])$/g, '$1/' // 11 > 11/
    ).replace(
      /^1([3-9])$/g, '01/$1' // 13 > 01/3 //UPDATED by NAVNEET
    ).replace(
      /^0\/|0+$/g, '0' // 0/ > 0 and 00 > 0 //UPDATED by NAVNEET
    ).replace(
      /[^\d|^\/]*/g, '' // To allow only digits and `/` //UPDATED by NAVNEET
    ).replace(
      /\/\//g, '/' // Prevent entering more than 1 `/`
    );
    if(string.length > 6) string = string.substring(0,6);
    $(this).val(string);
  });

  $('input[name="cvc"]').on("keydown", function(e) {
    var string = $(this).val();
    if(string.length > 3) string = string.substring(0,3);
    $(this).val(string);
  });

  /* Job Types of Work */
  $('#type-of-work-field-1').change(function() {
    var category = $(this).val();
    $('#type-of-work-field-2').empty();
    if (category=='') {
        $('#type-of-work-field-2, #type-of-work-field-2 + .invalid-feedback').addClass('d-none');
    } else {
		$('#type-of-work-field-2, #type-of-work-field-2 + .invalid-feedback').removeClass('d-none');
        $('#sub-types').children('option').each(function() {
			if ($(this).data('category').indexOf(category) >= 0) {
				var val = $(this).val();
				if (val=='') {
					val = 'Select...';
				}
				$('#type-of-work-field-2').append('<option value="'+$(this).val()+'">'+val+'</option>');
			}
        });
    }
  });

  /* Upload Report */
  $('#upload-report').on('change', function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();
    $('.form-loading').addClass('d-none');
    $('.form-saved').addClass('d-none');
    var formData = new FormData();
    var files = $('#upload-report')[0].files;
      if(files.length > 0 ){ formData.append('report',files[0]); }
      $.ajax({
      method: "POST",
      url: '/ajax/upload-report.php',
      data: formData,
      enctype: 'multipart/form-data',
      contentType: false,
          processData: false,
      success:function(data) {
              console.log(data);
              if (data!='') {
                  data = JSON.parse(data);
                  if (data.error==true) {
                      alert(data.error_message);
                  } else {
                      alert("Report has been uploaded successfully!");
                      location.reload();
                  }
              }
      }
    });
  });

  $('#invite-staff').on('submit', function(e){
    e.preventDefault();
    e.stopImmediatePropagation();
    var email = $('#invite-staff-email').val();
    var biz_id = $('#business-accordion').data('id');
    $.ajax({
        method: "GET",
        url: '/ajax/invite-staff.php',
        contentType: "html",
        data: { email: email, biz_id: biz_id },
        dataType:"text",
        beforeSend : function(){ $('#invite-staff button').html('<span class="rotate"><i class="material-icons">refresh</i></span>'); },
        success:function(data) {
            $('#invite-staff button').html('<i class="material-icons">contact_mail</i>Invite');
            if (data!='') {
                console.log(data);
                data = JSON.parse(data);
                if (data.error!==false) {
                    alert(data.error);
                } else {
                    alert('Invitation sent successfully!');
                    $('#invite-staff-email').val('');
                }
            }
        }
    });
  });

  /* Received Gratuity List */
  $('#datepicker-admin').on('DOMSubtreeModified', function(e){
      e.preventDefault();
      e.stopImmediatePropagation();
      var date = $('#datepicker-admin span').html();
      var biz_id = $('#business-accordion').data('id');
      if (date!='') {
        $.ajax({
          method: "GET",
          url: '/ajax/gratuity-received-admin.php',
          contentType: "html",
          data: { date: date, biz_id: biz_id },
          dataType:"text",
          beforeSend : function(){
              $('#gratuity-received-admin-list').html('<div id="loading"><span class="material-icons rotate">refresh</span></div>');
          },
          success:function(data) {
              //console.log(data);
              $('#gratuity-received-admin-list').html(data);

              /* Gratuity received details */
              $('#gratuity-received-admin-list .grid-item').click(function(e){
                e.preventDefault();
                var grid_item = $(this);
                $('#gratuity-received-admin-list .grid-item').not(grid_item).removeClass('visible');
                if (grid_item.hasClass('visible')) {
                grid_item.removeClass('visible');  
                } else {
                grid_item.addClass('visible');  
                }
              });

              var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
              var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
              });
          }
        });
      }
  });
  $('#datepicker-admin').trigger('DOMSubtreeModified');

  /* Modal Box */
  $(document).on('click', '.modal-box-button', function(){
    $('#'+$(this).data('modal')).removeClass('d-none');
    $('body').addClass('disable-scroll');
  });
  $(document).on('click', '.modal-box-close', function(){
    $(this).closest('.modal-box').addClass('d-none');
    $('body').removeClass('disable-scroll');
  });

}(jQuery));

/* Bootstrap Form Validation */
(function () { 'use strict'
	var forms = document.querySelectorAll('.needs-validation')

	Array.prototype.slice.call(forms).forEach(function (form) {
		form.addEventListener('submit', function (event) {
			if (!form.checkValidity()) {
				event.preventDefault()
				event.stopPropagation()
			}
			form.classList.add('was-validated')
		}, false)
	});	

  /* Testimonials */
  if ($('#testimonials-carousel').length>0) {
    var myCarousel = document.querySelector('#testimonials-carousel')
    var carousel = new bootstrap.Carousel(myCarousel, {
      interval: 10000
    });
  }
})();

/* Get Location */
if ($('#home-hero').length>0) {
    $(".get-location").click(function () { //user clicks button
        if ("geolocation" in navigator){ //check geolocation available 
            //try to get user current location using getCurrentPosition() method
            navigator.geolocation.getCurrentPosition(function(position){ 
                $('.location').each(function() {
                    $(this).val('My Location');
                });
				sessionStorage.setItem("location", position.coords.latitude+','+position.coords.longitude);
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

function update_mobile_search() {
    var search_phrase = '';
    var i = 0;
    $('#mobile-filter input:not([type="hidden"])').each(function(){
      if ($(this).val()!='') { if (i!=0) {  search_phrase = search_phrase + ', '; } i = i+1; }
      search_phrase = search_phrase + $(this).val();
    });
    if (search_phrase==='') { search_phrase = 'Search for Gratuitee'; } else { search_phrase = '<strong>'+search_phrase+'</strong>'; }
    $('#mobile-search-button').html(search_phrase+'<i class="material-icons arrow-down">search</i>')
  }