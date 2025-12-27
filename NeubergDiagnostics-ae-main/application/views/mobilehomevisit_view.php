<?php include('includes/top.php'); ?>


<body class="page innerPage page-mycart">

<!--Static PAge-->
<div id="load" style=" background:url(<?php echo BASE_URL; ?>static/images/overly.png) repeat; width:100%; display:none; height:100%; position:fixed;top:0; left:0;z-index: 999999 !important; padding-top:1%; ">
  <table width="100%" height="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td align="center" valign="middle">
        <table width="100%" align="center" style="border:0px solid #f0f0f0;" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="center" valign="middle">
              <div align="center" class="loading" style="border:0px solid #fff;">
                <div class="loader">
                  <span class="loadbg">
                    <img src="<?php echo BASE_URL; ?>static/images/loader.gif" width=" 75px" />
                  </span>
                </div>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>

<!--Static PAge End-->
    <?php //include('includes/header.php'); ?>

 <?php /*?>   <section class="banner-section packages_banner">
        <div class="banner-wraper">
            <div class="slider-single">
                <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <div class="text-dark pagetitle">
                        <i class="fa fa-angle-left"></i>
                        <span>Home Visit Booking</span>
                    </div>
                    <div class="homesearch-inner">
                     <?php // include('includes/search_form.php'); ?>
                       
                    </div>
                </div>
            </div>
        </div>
    </section><?php */?>
    
    <?php // var_dump($getcartpackage);?>

    <div class="myCart_contents mycartcustom">
        <div class="cart_wrapper">
            <div class="container">
                <div class="content-container">
                    <div class="cart_container">
                    
                                
                                <p class="section_title">Book a Home Visit</p>
                                <div class="details_container">
                          
                                           <form class="confirm_book" action="#" method="post" name="confirm_book"  id="jvalidate" >
                                            <input  type="hidden" id="location" name="location"   value="<?php echo $_SESSION['location'];?>" />
                                              <input  type="hidden" id="apptrack" name="apptrack"   value="mobileapp" />
                                        <div class="form_wrapper">
                                        
                                        
                                    
                    
                                
                                  <div class="row">
                                  <div class="row">
                                            
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
											<div class="custom-label">Select Package</div>
                                                <div class="input-wrap">
                                                   
                                              <?php /*?>   <input type="text" class="form-control " name="filter_search_package" id="filter_search_package" placeholder="Package Name"><?php */?><select class='form-control ' id='my_package' name='my_package' onChange="add_package();">
															<option value='' data-hidden='true' disabled selected hidden>Select Package(s)</option>
															<?php echo $package_list; ?>
														</select>
                                                        
                                                </div>
                                            </div>
                                            
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
												<div class="custom-label">Search by Test Title</div>
                                                <div class="input-wrap">
                                                
                                                 <input type="text" class="form-control" name="filter_search" id="filter_search" placeholder="Search by Test Title">
                                               <?php /*?>  <select class='input-fields select2 ' id='selectedtest' name='selectedtest[]' multiple >
                    
								</select><?php */?>
                                                
                                                </div>
                                            </div>
                                            </div>
                                            </div>
                                    
									<?php /*?><div class="row">
										<div class="row">									  
											<div class="form-fields col-md-6 col-sm-6 col-xs-12">
												<div class="custom-label">Search by Package</div>
													<div class="input-wrap">
														<select class='form-control select2' id='package' name='package' multiple >
															<!--<option value='' data-hidden='true' disabled selected hidden>Select Package(s)</option>-->
															<?php echo $package_list; ?>
														</select>
													</div>
											</div>
											<div class="form-fields col-md-6 col-sm-6 col-xs-12">
												<div class="custom-label">Search by Package</div>
													<div class="input-wrap">
														<select class='form-control ' id='my_package' name='my_package' onChange="add_package();">
															<option value='' data-hidden='true' disabled selected hidden>Select Package(s)</option>
															<?php echo $package_list; ?>
														</select>
													</div>
											</div>
                                        </div>
									</div><?php */?>
								
                                             <div class="row customadd-list add_pack" id="cart_items_home_visit">
                                             
                                             </div>
                                             
                                            <div class="row">
                                              <p class="section_title">Patient Details</p>
                                            <div class="row">
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input class="input-fields jsrequired" type="text" id="fname" name="fname" placeholder="First Name"  value="<?php echo $getProfile['firstname'];?>" tabindex="1" />
                                                </div>
                                            </div>
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input class="input-fields jsrequired" type="text" id="lname" name="lname" placeholder="Last Name"  value="<?php echo $getProfile['lastname'];?>" tabindex="2" />
                                                </div>
                                            </div>
                                            </div>
                                            <div class="row">
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input class="input-fields jsrequired" type="email" id="email" name="email" placeholder="Email"  value="<?php echo $getProfile['emailid'];?>" tabindex="3"/>
                                                </div>
                                            </div>
											  <div class="form-fields col-md-6 col-sm-6 col-xs-12 p-t-8">
												<div class="row">
												<div class="col-lg-2 col-md-2 col-sm-3 col-xs-12">
                                                <label class="booking-value">Gender</label>
												</div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                <div class="input-groups">
                                                    <div class="input-wrap">
                                                        <input class="input-fields jsrequired for_male" type="radio"  name="gender" value="1" <?php if($getProfile['gender']=='1'){ echo 'checked=checked'; }?>   tabindex="4" >
                                                        <span>Male</span>
                                                        </input>
                                                    </div>
                                                    <div class="input-wrap">
                                                        <input class="input-fields for_female" type="radio"  name="gender" value="2" <?php if($getProfile['gender']==2){ echo 'checked=checked'; }?>  >
                                                        <span>Female</span>
                                                        </input>
                                                    </div>
                                                </div>
                                                </div>
                                                </div>
                                          
                                             
                                            </div>
                                            </div>
                                            <div class="row">
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input type="text" class="input-fields jsrequired"  onKeyPress="return isNumber(event)" maxlength="10" minlength="10"  id="phone" name="phone" placeholder="Phone Number"  value="<?php echo $getProfile['mobileno'];?>" tabindex="5"> 
                                                 
                                                </div>
                                            </div>
                                          
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input class="input-fields datepicker_dob jsrequired" type="text" id="dob" name="dob" placeholder="DOB (DD/MM/YYYY)" <?php if(isset($getProfile['dateofbirth'])&&$getProfile['dateofbirth']!='0000-00-00'){echo ' value="'.$dob = date('d-m-Y',strtotime($getProfile['dateofbirth'])).'"'; }?>  tabindex="6" />
                                                </div>
                                            </div>
                                            </div>
                                            <div class="row">
                                            <div class="form-fields col-md-12 col-sm-12 col-xs-12">
                                                <div class="input-wrap">
                                                    <textarea class="input-fields jsrequired" id="address" name="address" placeholder="Address" tabindex="7"><?php echo $getProfile['address']; ?></textarea>
                                                </div>
                                            </div>
                                            
                                           <?php /*?> <div class="form-fields col-md-12 col-sm-12 col-xs-12">
                                                <div class="input-wrap">
                                                    <textarea class="input-fields jsrequired" id="packagedetails" name="packagedetails" placeholder="Package/ Test Details" tabindex="8" ><?php echo $getProfile['packagedetails']; ?></textarea>
                                                </div>
                                            </div><?php */?>
                                            
                                            
                                            <div class="form-fields affordable col-md-12 col-sm-12 col-xs-12 ">
                                                <label class="input-labels">Lab Date / Timing Details</label>
                                                
                                              
           
                                                <div class="input-groups">
                                                    <div class="input-wrap date">
                                                        <input class="input-text datepicker2 jsrequired" placeholder="Select Date" type="text" id="prefered_date1" name="prefered_date" tabindex="9" />
                                                    </div>
                                                    <div class="input-wrap time">
                                                        <select class="input-text select2 jsrequired required" id="prefered_time" name="prefered_time" tabindex="10">
                                                        <option value=''> Select Time</option>
                                                        <option value='8AM to 10AM'>8AM to 10AM</option><option value='10AM to 12PM'>10AM to 12PM</option><option value='12PM to 2PM'>12PM to 2PM</option><option value='2PM to 4PM'>2PM to 4PM</option><option value='4PM to 6PM'>4PM to 6PM</option>
                                                           
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            
                                                </div>
                                                </div>
                                                
                                                
                                            </div>
											<div class="row">
                                            
                                                <?php if($getpaymentURL['merchant_id']!=''){ ?>
                                                
                                                
                                                <div class="row">
                                                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 payment_options">
                                                            <label class="booking-value">Payment Option</label>
                                                        </div>
                                                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                            <div class="input-groups">
                                                                <div class="input-wrap">
                                                                    <input class="input-fields jsrequired " type="radio" name="payment_mode" value="1" id="payment_mode1">
                                                                    <span>Online Payment</span>
                                                                    </input>
                                                                </div>
                                                                <div class="input-wrap">
                                                                    <input class="input-fields " type="radio" name="payment_mode" value="2" id="payment_mode2" >
                                                                    <span>Cash on Service</span>
                                                                    </input>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <?php } ?>
                                                    
                                                    <div class="alert_note_msg">
                                        <div class="alert alert-info fade in"><strong><i class="fa fa-info-circle"></i>&nbsp;Note : </strong>Cash on service applicable for all bookings.</div>
                                        </div>
                                        </div>
                                        
                     
                                            
                                            
                                            <div class="form-fields  confirm_booking text-center col-md-12 col-sm-12 col-xs-12">
                            
                                                <p class="btns btns_confirm text-center" id="homevisit_submit">
                                                    <span class="btns-text"   >Finish Booking</span>
                                                </p>
                                            </div>
                                              </form>
                                                 <form method="post" name="redirect"  id="redirect" action="<?php echo $getpaymentURL['redirecturl']; ?>"> 
</form>

                                              <input type="hidden" id="refresh" value="no">
                                        </div>
                                  
                         
                        </div>
                        
                    </div>
                </div>
                <?php /*?><div class="paginations packages_paginations">
                    <div class="pagination_wrapper clearfix">
                        <div class="custom_breadcrumb container">
                            <span class="link home">Home</span>
                            <span class="link page">Home Visit </span>
                        </div>
                    </div>
                </div><?php */?>
            </div>
        </div>
    </div>

<?php //include('includes/footer.php'); ?>
    <?php include('includes/mobile_app_footer.php'); ?>
	
	
	
     <script>
	
	
	$('body').click( function() {
		$('.ui-autocomplete').hide('');
	});
	
	<!-- autocomplete function - START -->				
	
	$('#homevisit_submit').on('click', function () {

var validator = $("#jvalidate").validate();	
		if ($('#jvalidate').valid()) {

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/saveHomeVisit",
				data: $("#jvalidate").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {
					
					

					//	alert(response);

				/*	if (response.rslt == '1') {
					
						
						window.location.href = "https://neubergdiagnostics.com/thanks/homevisit";
					}*/
					if (response.rslt == 1) {
					
					
					$('#redirect').html(response.data_details);
						//alert(response.data_details);
						
					
						$( "#redirect" ).submit();
						
					
				}
					 else if (response.rslt == 10) {
						
					swal({
							title: "Successfully completed",
							text: "Successfully completed Booking. Cash on service applicable for all bookings.",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
					
					//	location.reload();
				
						});
						$("#homevisit_submit").css("display", "none");
							unloading();
				
					
				}
				else if (response.rslt == 20) {
					swal("Warning!", 'Please Select Test/Package', 'warning');
						unloading();
				}
					
					else{
						swal("Warning!", 'Booking Failed ', 'warning');
							unloading();
						}

				},
				error: function (msg) {
					unloading();
				}
			});

		} else {
			validator.focusInvalid();

        return false;
			
			}

	});
	
	 $('.datepicker2').pickadate({
	//	min: new Date(),
		min: 1,
// min = new Date.today().addDays(1).toString("dd-mm-yyyy"); 
		selectMonths: true, // Creates a dropdown to control month
		selectYears: 100, // Creates a dropdown of 15 years to control year,
		today: 'Tomorrow',
		clear: 'Clear',
		close: 'Ok',
		beforeShowDay: DisableSpecificDates,

		//format: 'dd - mm - yyyy / dddd',
		format: 'dd/mm/yyyy',
		
		disableWeekends: true,
		closeOnSelect: false, // Close upon selecting a date, 
		onStart: function (e) {
			//$('.datepicker2').val('');
			//$('.datepicker').val(moment(new Date()).format('DD - MM - YYYY / dddd')); 
		},
		onOpen: function (picker) {
			$('#prefered_date_root').appendTo('.myCart_contents'); 
		},
		onClose: function () {
			$('#prefered_date_root').appendTo($('.datepicker2').parent());
			$('.datepicker2').focus();
		} 
		
	});
	
	
	
	
	
	$('#filter_search').autocomplete({

            lookup: function (query, done) {
                //	alert('asd');			
                $.ajax({

                    url: "<?php echo BASE_URL; ?>ajax/autocomplete_testname_for_home_visit",
                    data: 'srch_keyword=' + $('#filter_search').val(),
                    dataType: "json",
                    beforeSend: function (data) {
                      
                      
                    },

                    success: function (data) {
                        //console.log(data);
											
                        done(data);
                     
                        // alert('You selected: ' + data.value + ', ' + data.data);

                        /*	$('#txt_state').removeClass('loc_ac_loader');	
                        	$('#txt_city').val('');*/
                    }

                });
            },
            onSelect: function (suggestion) {
				//alert('You selected: ' + suggestion.value + ', ' + suggestion.data);
				addtocartajaxHomeVisit(suggestion.data,'TEST');
				$('#filter_search').val('');
			
				

				
				},
            minChars: 2,
            showNoSuggestionNotice: true,
            noSuggestionNotice: 'Sorry, no matching data here, Please continue'

        });
		
		
		/*$('#filter_search_package').autocomplete({

            lookup: function (query, done) {
                //	alert('asd');			
                $.ajax({

                    url: "<?php echo BASE_URL; ?>ajax/autocomplete_packagename_for_home_visit",
                    data: 'srch_keyword=' + $('#filter_search_package').val(),
                    dataType: "json",
                    beforeSend: function (data) {
                      
                      
                    },

                    success: function (data) {
                        //console.log(data);
											
                        done(data);
                     
                      
                    }

                });
            },
            onSelect: function (suggestion) {
				//alert('You selected: ' + suggestion.value + ', ' + suggestion.data);
				addtocartajaxHomeVisit(suggestion.data,'PACKAGE');
				$('#filter_search_package').val('');
			
				

				
				},
            minChars: 2,
            showNoSuggestionNotice: true,
            noSuggestionNotice: 'Sorry, no matching data here, Please continue'

        });*/
		
		
		
	
	
	getcart_item_dynamic();
	function getcart_item_dynamic(){
		
		$.ajax({
				url: "<?php echo BASE_URL; ?>ajax/getcart_item_dynamic",
				type: 'POST',
				dataType : 'json',
				data:'location='+$('#location').val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();	
						if(response.rslt=='1'){								
						$("#cart_items_home_visit").html(response.data_details);
						}else{
						$("#cart_items_home_visit").html('');
							}
				
				}
				
			}); 
		
		}
		
		
/*	$("#country").change(function(){
		if($(this).val() !=''){
		   $.ajax({
				url: 'ajax_actions.php',
				type: 'POST',
				dataType : 'json',
				data: 'action=country_state&country='+$(this).val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
						$("#state").html(response.rslt);
					$("#state").select2("val", "");	
				}
				
			});    
		}      
	});	*/
	
	/*check payment Oprions*/

$("#payment_mode1").click(function () {
	    $("#homevisit_submit .btns-text").html("Pay Now");
		 $(".alert_note_msg").hide();
	}
	);
	
	$("#payment_mode2").click(function () {
	 $("#homevisit_submit .btns-text").html("Finish Booking");
			  $(".alert_note_msg").show();
	}
	);
	/*check payment Oprions*/
	
	
	/*Auto Refresh*/
	$(document).ready(function(e) {
	
    var $input = $('#refresh');


					if($input.val() == 'yes'){
						
		
					 
						var base_url = "<?php echo BASE_URL; ?>";
					//	var cur_url = base_url + "myaccount";
					var cur_url = base_url;
					window.location.href = cur_url;
				
						}else{
						$input.val('yes');
						}
					
   // $input.val() == 'yes' ? location.reload(true) : $input.val('yes');
});


  function addtocartajaxHomeVisit(a, ishold) {

		$('.cart-count').show();

		$.ajax({
			url: "<?php echo BASE_URL; ?>ajax/addtocart", // form action url
			type: 'POST', // form submit method get/post
			dataType: 'json', // request type html/json/xml
			data: 'cartpid=' + a + '&ishold=' + ishold,
			beforesend: loading(),
			success: function (data) {
				unloading();
				$('#add_count').html(data.cart);
				var titletext='';
				
				if(ishold=='PACKAGE')
				{
					titletext='Your Package';
				}
				else if(ishold=='TEST'){
					titletext='Your Test';
					}

				var contr = '';
				if (data.rslt == 1) {
					swal({
							title: titletext,
							text: "Successfully added to cart",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
							
							// $('#timerk').load(location.href + ' #timerk');
						//	$('#add_count').html(data.cart);
						//	location.reload();
						});
							getcart_item_dynamic();

					/*var msg ='Your Product is successfully added to cart';
					contr = 'success';*/

				} else if (data.rslt == 2) {
					if (data.usercart > 0) {
					//	var msg = 'Already in your cart.';
					var msg = '';
						
						if(ishold=='PACKAGE')
				{
					msg='Package already in cart.';
				}
				else if(ishold=='TEST'){
					msg='Test already in cart.';
					}
						/*}else{
							var msg ='Already added to another customers cart.';*/
					}
					contr = 'warning';
				} else if (data.rslt == 4) {
					var msg = 'No Value';
					contr = 'failure';
				} else {
					var msg = 'Error in Adding to cart.';
					contr = 'warning';
				}

				if (data.rslt != 1) {
					swal("Cart!", msg, contr);
				}
			}
		});
	} 
	
	
	function removeCartHomeVisit(shopid) {
		swal({
				title: "Are you sure?",
				text: "Do you want to remove?",
				type: "warning",
				showCancelButton: true,
				confirmButtonColor: "#DD6B55",
				confirmButtonText: "Yes, Remove it!",
				closeOnConfirm: true
			},
			function () {
				$.ajax({
					url: "<?php echo BASE_URL; ?>ajax/removecart", // form action url
					type: 'POST', // form submit method get/post
					dataType: 'json', // request type html/json/xml
					data: 'shopid=' + shopid,
					beforeSend: function () {
						loading();
					},
					success: function (data) {
						unloading();

						if (data.cart == 0) {
							//  $('#add_count').html(data.cart);
							/*	$('.cart-count').hide();
								$('.cartpagehide').hide();*/
						} else {
							/*$('.cart-count').show();
					    $('.cartpagehide').show();*/
						}

						swal("Item!", 'Successfully removed from the cart.', 'success');
						getcart_item_dynamic();
					}
				});
			});
	}
	
	/*
	$('#package').on('select2:select', function (e) {
		//alert("Add");
		//var id = $("#package option:checked").val();
		var id = $(this).last("option:selected").val();
		//var name = $("#package option:selected").text();
		var name = $(this).last("option:selected").text();
		alert(id+" - "+name);
	});
	
	$('#package').on('select2:unselect', function (e) {
		//alert("Remove");
		var id = $(this).last("option:selected").val();
		var name = $("#package option:selected").text();
		//var name = $(this).last("option:selected").text();
		alert(id+" - "+name);
	});
	*/
	
	function add_package() {
		var id = $("#my_package option:selected").val();
		var pack = $("#my_package option:selected").text();
		
		if(id!=''){
			addtocartajaxHomeVisit(id,'PACKAGE');
				//$('#filter_search_package').val('');
				$('select option[value=""]').attr("selected",true);
			}
		//alert(id+" - "+pack);
		//var pack_slct = {"id":id,"pack":pack};
		//alert(id);
	}
 </script>
	
 