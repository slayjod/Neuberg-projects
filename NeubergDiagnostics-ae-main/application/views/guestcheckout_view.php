<?php 
header("Cache-Control: no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

include('includes/top.php'); ?>


<body class="page innerPage page-mycart">

    <?php include('includes/header.php');
	
	$total_amount=0;
	 ?>

    <section class="banner-section packages_banner">
        <div class="banner-wraper">
            <div class="slider-single">
                <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <div class="text-dark pagetitle">
                        <i class="fa fa-angle-left"></i>
                        <span>Guest Cart</span>
                  </div>
                    <div class="homesearch-inner">
                        <?php // include('includes/search_form.php'); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php // var_dump($getcartpackage);?>
    
        <div class="myCart_contents">
        <div class="cart_wrapper">
            <div class="container">
            <div class="content-container">
                    <div class="cart_container">
            
            
    
    <div class="booking_summary section_top">
                        <div class="summary_wrapper">
                            <div class="summary-container">
                              <?php if($getcartcount>0){ ?>
                                <form class="summary_form" id="summary_form" name="summary_form" action="" novalidate>
                                    <div class="content_container">
                                        <div class="cart_summary">
                                            <p class="title">Test Details</p>
                                         
                                            
                                            <div class="cart_list section_top">
                            <div class=cart_list_wrapper>
                                <ul class="cart_list_container">

                                    <?php if($getcartpackage) { 
								
								
								foreach($getcartpackage as $package){
										$total_amount +=$package['price'];
										?>



                                    <li class="carts">
                                        <div class="carts_wrapper">
                                            <div class="card_title">
                                                <h2 class="packages_title">
                                                    <?php echo $package['packagetitle']; ?><span class="label-sm package-label"> <?php echo $package['product_type']; ?></span>
                                                </h2>
                                            </div>
                                            <div class="card_price price_tag">
                                            
                                                    <?php /*?>
                                                    <i class="fa fa-inr" aria-hidden="true"></i>
                                                    <?php */?>
                                                      <?php if($package['price']>0){ ?>
                                                          <p class="btns btns_price">
                                                    <span>
                                                        <?php echo $getCurrencyFormat['currency_format'].' '.$package['price']; ?>
                                                        
                                                    </span>
                                                        </p>
                                                    <?php } ?>
                                                    <?php /*?>
                                                    <input class="card_price" type="hidden" value="52,000" />
                                                    <?php */?>
                                            
                                            
                                            </div>
                                        </div>
                                    </li>

                                    <?php } } ?>

                                    <?php if($getCartTests) { 
								
								
								foreach($getCartTests as $tests){
									$total_amount +=$tests['price'];
									?>



                                    <li class="carts">
                                        <div class="carts_wrapper">
                                            <div class="card_title">
                                                <h2 class="packages_title">
                                                    <?php echo $tests['testtitle']; ?><span class="label-sm test-label"> <?php echo $tests['product_type']; ?></span>
                                                </h2>
                                            </div>
                                            <div class="card_price price_tag">
												<?php if($tests['price']>0){ ?>
                                                <p class="btns btns_price">
                                                    <?php /*?>
                                                    <i class="fa fa-inr" aria-hidden="true"></i>
                                                    <?php */?>
                                                    
                                                    <span>
                                                        <?php echo $getCurrencyFormat['currency_format'].' '.$tests['price']; ?>
                                                       
                                                    </span>
                                                    
                                                    <?php /*?>
                                                    <input class="card_price" type="hidden" value="52,000" />
                                                    <?php */?>
                                                </p>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </li>

                                    <?php } } ?>


                                </ul>
                                
                                <div class="add_pack">
                                    <div class="pack_wrapper clearfix">
										<!--
                                        <div class="add_pack_action">
                                            <a href="<?php //echo BASE_URL; ?>packages" class="btns btns_add">
                                                <span class="btns-text">Add more Packages</span>
                                            </a>
                                        </div>
										-->
                                        <div class="add_pack_action">
                                            <a href="<?php echo BASE_URL; ?>test" class="btns btns_add">
                                                <span class="btns-text">Add more Test</span>
                                            </a>
                                        </div>
                                        
                                       <?php /*?> <div class="carts_charges">
                                            <span class="title">Adds on charges</span>
                                            <p class="charges">
                                                <i class="fa fa-inr" aria-hidden="true"></i>
                                                <span>5,00,000</span>
                                            </p>
                                        </div><?php */?>
                                        
                                    </div>
                                    
                                    <?php if($total_amount>0){ ?>
                                    <div class="total_charges text-right">
                                        <span class="title">Total Amount </span>
                                        <p class="charges">
                                          <!--  <i class="fa fa-inr" aria-hidden="true"></i>-->
                                            <span><?php //echo round($total_amount,2); 
										echo $getCurrencyFormat['currency_format'].' '.number_format((float)$total_amount, 2, '.', ''); ?></span>
                                        </p>
                                    </div>
                                    <?php } ?>
                                    
                                    
                                </div>
                                

                            </div>
                        </div>
                                              <br/>
                                              <div class="row">
                                                <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                    <div class="input-wrap">
                                                        <input class="input-fields jsrequired" type="text" id="fname" name="fname" placeholder="First Name" value="<?php echo $getProfile['firstname'];?>" />
                                                    </div>
                                                </div>
                                                <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                    <div class="input-wrap">
                                                        <input class="input-fields jsrequired" type="text" id="lname" name="lname" placeholder="Last Name" value="<?php echo $getProfile['lastname'];?>" />
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="row">
                                                <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                    <div class="input-wrap">
                                                          <input class="input-fields jsrequired" type="email" id="email" name="email" placeholder="Email" value="<?php echo $getProfile['emailid'];?>" />
                                                    </div>
                                                </div>
                                                <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                    <div class="input-wrap">
                                                       <input type="phone" class="input-fields jsrequired" onKeyPress="return isNumber(event)" maxlength="10" id="phone" name="phone"
                                                            placeholder="Phone Number" value="<?php echo $getProfile['mobileno'];?>" >
                                                    </div>
                                                </div>
                                            </div>
                                            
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
                                                    
                                           <?php /*?> <div class="row">
                                            
                                             <div class="form-fields col-md-12 col-sm-12 col-xs-12 payment_options" >
                                             <label class="input-labels">Payment Option </label>
                                             <div class="input-groups">
                                                    <div class="input-wrap ">
                                                    
                                                    
                                                        <label class="radio-inline">
                                                        <input class="input-fields " id="payment_mode2" name="payment_mode" value="1"  type="radio"><span>Online Payment</span>
                                                      </label>
                                                      <label class="radio-inline">
                                                          <input class="input-fields jsrequired "  name="payment_mode" id="payment_mode1" value="2"  type="radio"><span>Cash on Service</span>
                                                        </label>
                                              	
                                                        
                                                    </div>
                                                    
                                                </div>
                                            
                                            </div>
                                            </div><?php */?>
                                            
                                            <?php } ?>
                                            
                                            
                                        </div>






										<!--
                                        <div class="display-details" id="display_rest"></div>
                                        <?php //if($getpaymentURL['merchant_id']==''){ ?>
                                         <div class="alert_note_msg">
                                        <div class="alert alert-info fade in"><strong><i class="fa fa-info-circle"></i>&nbsp;Note : </strong>Cash on service applicable for all bookings.</div>
                                        </div>
										<?php //} ?>
										-->
                                        <p class="btns btns_confirm text-center" id="finish_guest_booking" >
                                          <?php /*?>  <span class="btns-text"><?php if($getpaymentURL['merchant_id']!=''){ echo 'Pay Now'; } else { echo 'Finish Booking'; }?></span><?php */?>
                                          
                                          <span class="btns-text">Finish Booking</span>
                                        </p>
                                    </div>
                                </form>
                                
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    
                    
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>
                    
                     <form method="post" name="redirect"  id="redirect" action="<?php echo $getpaymentURL['redirecturl']; ?>"> 
</form>
<input type="hidden" id="refresh" value="no">

    <?php include('includes/footer.php'); ?>
    <script type="text/javascript">


    $('#finish_guest_booking').on('click', function () {
		
		var validator = $("#summary_form").validate();	
		if ($('#summary_form').valid()) {

		$.ajax({
			method: 'POST',
			dataType: 'json',
			url: "<?php echo BASE_URL; ?>ajax/finishGuestOrder",
			data: $("#summary_form").serialize(),
			beforesend: loading(),
			cache: false,
			success: function (response) {

				//	alert(response);
			unloading();
				
				 
				if (response.rslt == 1) {
					
					
					$('#redirect').html(response.data_details);
						//alert(response.data_details);
						
					
						$( "#redirect" ).submit();
						
					
				} else if (response.rslt == 10) {
						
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
					
						location.reload();
						});
				
					
				}
				else if (response.rslt == 2) {
					swal("Warning!", 'Empty Cart', 'warning');
				} else {
					swal("Warning!", 'Booking Failed', 'warning');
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


/*check payment Oprions*/

$("#payment_mode1").click(function () {
	    $("#finish_guest_booking .btns-text").html("Pay Now");
		 $(".alert_note_msg").hide();
	}
	);
	
	$("#payment_mode2").click(function () {
	 $("#finish_guest_booking .btns-text").html("Finish Booking");
			  $(".alert_note_msg").show();
	}
	);
/*	$('.payment_options input').on('change', function() {
   var selected_opt =$('input[name=payment_mode]:checked', '#summary_form').val(); 
   
   alert(selected_opt);
   
   if(selected_opt=='1'){
	    $("#finish_guest_booking .btns-text").html("Pay Now");
		 $(".alert_note_msg").hide();
	   }
	   else{
		      $("#finish_guest_booking .btns-text").html("Finish Booking");
			  $(".alert_note_msg").show();
			  
		   }
});*/
  
  /*check payment end*/
    </script>
    
   
