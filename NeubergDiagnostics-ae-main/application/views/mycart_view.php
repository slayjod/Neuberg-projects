<?php
header("Cache-Control: no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

 include('includes/top.php'); ?>


<body class="page innerPage page-mycart">

    <?php include('includes/header.php');
	
	$total_amount=0; ?>

    <section class="banner-section packages_banner">
        <div class="banner-wraper">
            <div class="slider-single">
                <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <div class="text-dark pagetitle">
                        <i class="fa fa-angle-left"></i>
                        <span>My Cart</span>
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
                                                    
                                                
                                                    
                                              
                                                <p class="btns btns_discard">
                                                    <span class="btns-text">
                                                        <a onClick="return removeCart('<?php echo base64_encode(trim($package['shopID'])); ?>')"
                                                            href="javascript:void(0)" class="cart-btn">
                                                            <span>x</span>
                                                        </a>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </li>

                                    <?php } } ?>

                                    <?php if($getCartTests) { 
								
								
								foreach($getCartTests as $tests){
									$total_amount +=$tests['price'];?>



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
                                                    
                                                   
                                                    
                                                </p>
												<?php } ?>
                                                <p class="btns btns_discard">
                                                    <span class="btns-text">
                                                        <a onClick="return removeCart('<?php echo base64_encode(trim($tests['shopID'])); ?>')"
                                                            href="javascript:void(0)" class="cart-btn">
                                                            <span>x</span>
                                                        </a>
                                                    </span>
                                                </p>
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
                                    <?php if($getcartcount>0){ ?>
                                    <div class="confirm_booking text-center">
                                        <p class="btns btns_confirm" id="booking_submit">
                                            <span class="btns-text">Confirm Booking</span>
                                        </p>
                                    </div>
                                    <?php } ?>
                                </div>

                            </div>
                        </div>
                        <div class="patient_details section_top">
                            <div class="patient_details_wrapper">
                                <p class="btns btns_cards">
                                    <span class="btns-text">My Enquiry Cart</span>
                                </p>
                                <p class="section_title">Patient Details</p>
                                <div class="details_container">

                                    <form class="confirm_book" action="#" method="post" name="confirm_book" id="confirm_book">
                                        <div class="form_wrapper">

                                            <div class="form-fields boorking_type col-md-12 col-sm-12 col-xs-12 nopad">
                                                <label class="input-labels">Booking for</label>
                                                <div class="input-groups">
                                                    <div class="input-wrap">
                                                        <input class="input-fields jsrequired booking_for_me for_me" type="radio" checked name="booking_for" value="1">
                                                        <span>Me</span>
                                                        </input>
                                                    </div>
                                                    <div class="input-wrap">
                                                        <input class="input-fields booking_for_dependent for_dependent" type="radio" name="booking_for" value="2">
                                                        <span>Dependent</span>
                                                        </input>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                    <div class="input-wrap">
                                                        <input class="input-fields jsrequired" type="text" id="fname" name="fname" placeholder="First Name" value="<?php echo $getProfile['firstname'];?>"
                                                            readonly />
                                                    </div>
                                                </div>
                                                <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                    <div class="input-wrap">
                                                        <input class="input-fields jsrequired" type="text" id="lname" name="lname" placeholder="Last Name" value="<?php echo $getProfile['lastname'];?>"
                                                            readonly/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                    <div class="input-wrap">
                                                        <input class="input-fields jsrequired" type="email" id="email" name="email" placeholder="Email" value="<?php echo $getProfile['emailid'];?>"
                                                            readonly/>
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
                                                                    <input class="input-fields jsrequired for_male" type="radio" name="gender" value="1" <?php if($getProfile[ 'gender']=='1'
                                                                        ){ echo 'checked=checked'; }?> >
                                                                    <span>Male</span>
                                                                    </input>
                                                                </div>
                                                                <div class="input-wrap">
                                                                    <input class="input-fields for_female" type="radio" name="gender" value="2" <?php if($getProfile[ 'gender']==2){ echo
                                                                        'checked=checked'; }?> >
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
                                                        <input type="phone" class="input-fields jsrequired" onKeyPress="return isNumber(event)" maxlength="10" id="phone" name="phone"
                                                            placeholder="Phone Number" value="<?php echo $getProfile['mobileno'];?>" readonly>

                                                    </div>
                                                </div>

                                                <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                    <div class="input-wrap">


                                                        <input class="input-fields datepicker_dob jsrequired" type="text" id="dob" name="dob" placeholder="DOB (DD/MM/YYYY)" <?php if($getProfile['dateofbirth']!='0000-00-00'){echo 'value="'.$dob = date('d-m-Y',strtotime($getProfile['dateofbirth'])).'"';}?> 
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="form-fields col-md-12 col-sm-12 col-xs-12">
                                                    <div class="input-wrap">
                                                        <textarea class="input-fields jsrequired" id="address" name="address" placeholder="Address"><?php echo $getProfile['address'];?></textarea>
                                                    </div>
                                                </div>

                                                <div class="form-fields locations col-md-12 col-sm-12 col-xs-12">
                                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 nopad">
                                                        <div class="input-groups">
                                                            <div class="input-wrap">
                                                                <label>
                                                                    <input type="checkbox" class="filled-in" name="home_vist" id="home_vist" />
                                                                    <span>
                                                                        <img src="<?php echo BASE_URL; ?>static/assets/images/homepickup.png" class="img-responsive" alt="Neuberg Diagnostics">
                                                                    </span>
                                                                    <span>Home Checkup </span>

                                                                </label>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-fields locations col-md-12 col-sm-12 col-xs-12 withouthomevisit">
                                                    <label class="input-labels">Lab Location Details</label>
                                                    <div class="input-groups choose_location">
                                                        <?php // var_dump($getLocationLabDetails); ?>
                                                        <?php if($getLocationLabDetails) { 
												foreach($getLocationLabDetails as $locations){ ?>
                                                        <div class="input-wrap">
                                                            <input class="input-choice jsrequired chose_location" type="radio" id="area" name="area" value="<?php echo $locations['apid'];?>">
                                                            <span>
                                                                <?php echo $locations['areaname'];?>
                                                            </span>
                                                            </input>
                                                        </div>
                                                        <?php } } ?>

                                                    </div>

                                                    <div class="input-groups choose_area" id="choose_area">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-fields affordable col-md-12 col-sm-12 col-xs-12 nopad">
                                            <label class="input-labels">Lab Date / Timing Details</label>


                                            <div class="input-groups">
                                                <div class="input-wrap date">
                                                    <input class="input-text datepicker jsrequired" type="text" id="prefered_date" name="prefered_date" />
                                                    <input class="input-text datepicker1 jsrequired" type="text" id="prefered_date1" name="prefered_date1" />
                                                </div>
                                                <div class="input-wrap time">
                                                    <select class="input-text select2 jsrequired" id="prefered_time" name="prefered_time"> 


                                                    </select>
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
                             
                                            <?php } ?>
                                            

                                        <div class="form-fields  confirm_booking text-center col-md-12 col-sm-12 col-xs-12">

                                            <p class="btns btns_confirm text-center" id="bill_submit">
                                                <span class="btns-text">Continue</span>
                                            </p>
                                        </div>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="booking_summary section_top">
                        <div class="summary_wrapper">
                            <div class="summary-container">
                                <p class="btns btns_cards">
                                    <span class="btns-text">My Enquiry Cart</span>
                                </p>
                                <p class="btns btns_details">
                                    <span class="btns-text">Patient Details</span>
                                </p>
                                <p class="section_title">Booking Summary</p>
                                <form class="summary_form" id="summary_form" name="summary_form" action="" novalidate>
                                    <div class="content_container">
                                        <div class="cart_summary">
                                            <p class="title">Test Details</p>
                                            <div class="packages content_wrapper clearfix">
                                                <p class="title">Test Name</p>
                                                <div class="list_table  selectedlist-wraper">
                                                    <ul class="packages_list">
                                                        <?php if($getcartpackage) { 
								
								foreach($getcartpackage as $package) {?>
                                                        <li class="list_content">
                                                            <span class="selectedlist-services">
                                                                <?php echo $package['packagetitle']; ?> 
																<span class="1 package-label">  <?php echo $package['product_type']; ?></span>
                                                            </span>
                                                            <?php if($package['price']>0){ ?>
                                                             <span class="item-price"><?php echo $getCurrencyFormat['currency_format'].' '.$package['price']; ?> </span>
                                                             <?php } ?>
                                                            <input class="hidden_inputs" type="hidden" />
                                                        </li>
                                                        <?php 
															} 
															} ?>


                                                        <?php
						
							 if($getCartTests) {                             
								foreach($getCartTests as $tests) {?>
                                                            <li class="list_content">
                                                                <span class="selectedlist-services">
                                                                    <?php echo $tests['testtitle']; ?> <span class="label-sm test-label">  <?php echo $tests['product_type']; ?></span>
                                                                   
                                                                </span>
                                                                <?php if($tests['price']>0){ ?>
                                                                <span class="item-price"><?php echo $getCurrencyFormat['currency_format'].' '.$tests['price']; ?> </span>
                                                                
                                                                <?php } ?>
                                                                
                                                                <input class="hidden_inputs" type="hidden" />
                                                            </li>
                                                            <?php 
															} 
															} ?>



                                                    </ul>
                                                     <?php if($total_amount>0){ ?>
                                                    
                                                    <div class="totalprice-wraper">Total Amount : <span><?php //echo round($total_amount,2);
													echo $getCurrencyFormat['currency_format'].' '.number_format((float)$total_amount, 2, '.', ''); ?></span></div>
                                                    <?php } ?>
                                              
                                                </div>
                                            </div>
                                        </div>





    
                                        <div class="display-details" id="display_rest"></div>
                                        <?php //if($getpaymentURL['merchant_id']==''){ ?>
                                           <div class="alert_note_msg">
                                        <!--
										<div class="alert alert-info fade in"><strong><i class="fa fa-info-circle"></i>&nbsp;Note : </strong>Cash on service applicable for all bookings.</div>
										-->
                                      </div>
                                        <?php // } ?>
                                        <p class="btns btns_confirm text-center" id="finish_booking">
                                            <span class="btns-text">Finish Booking</span>
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="paginations packages_paginations">
                <div class="pagination_wrapper clearfix">
                    <div class="custom_breadcrumb container">
                        <span class="link home">Home</span>
                        <span class="link page">Cart</span>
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

                                                    <!-- <?php //echo $getProfile['dateofbirth']; ?> -->

    <script>
        $('#prefered_time').val('').select2();
		
	
        $("#prefered_date1").hide();
        $(".for_me").click(function () {
			
			
			
			

            //address
            $("input[name=fname]").val("<?php echo $getProfile['firstname'];?>");
            $("input[name=lname]").val("<?php echo $getProfile['lastname'];?>");
            $("input[name=email]").val("<?php echo $getProfile['emailid'];?>");
            $("input[name=phone]").val("<?php echo $getProfile['mobileno'];?>");
            
            $("input[name=dob]").val("<?php if($getProfile['dateofbirth'] != "0000-00-00"){echo date('d-m-Y',strtotime($getProfile['dateofbirth']));}?>");
            $("#address").val("<?php echo $getProfile['address'];?>");
            $(".for_male").val("1");
            $(".for_female").val("2");

            <?php if($getProfile['gender']=='1') { ?>


            $(".for_male").attr("checked", true);

            <?php } ?>

            <?php if($getProfile['gender']=='2') { ?>


            $(".for_female").attr("checked", true);
            <?php } ?>
			
			/*  $('.for_male').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%' // optional
     });	

  $('.for_female').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%' // optional
     });
*/

        });

        $(".for_dependent").click(function () {

            //alert();

            $(".input-fields").val("");

            $("#fname, #lname, #email, #phone").removeAttr("readonly");
			//	$(".for_male").prop('checked', '');
	//	$(".for_female").prop('checked', '');
           $('.for_female, .for_male'). attr("checked", false);



            //	$(".input-fields").attr("readonly","readonly");
            //$("#fname").addClass("autosugest");

        });


        /*$(".autosugest").keypu(function(){
        	alert("kpres");
            autosugest();
        });*/

        $(".for_me").click(function () {
            //alert();
            $('#fname').removeClass('loc_ac_loader');
            $("#fname, #lname, #email, #phone").prop('readonly', true);
        });

        $('body').click(function () {
            $('.ui-autocomplete').hide('');
        });


        $('#fname').autocomplete({

            lookup: function (query, done) {
                //	alert('asd');			
                $.ajax({

                    url: "<?php echo BASE_URL; ?>ajax/autocomplete_name",
                    data: 'srch_keyword=' + $('#fname').val(),
                    dataType: "json",
                    beforeSend: function (data) {
                        $('#fname').addClass('loc_ac_loader');
                      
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

                $.ajax({
                    url: "<?php echo BASE_URL; ?>ajax/dependentData",
                    data: "selected_key=" + suggestion.data,


                    dataType: "json",
                    beforeSend: function () {
                        loading();
                    },

                    success: function (loaddata) {

                        //	alert(loaddata);
                        console.log(loaddata);

                        gp_stateid = '-1';
                        gp_cityid = '-1';



                        $("#fname").val(loaddata.firstname);
                        $("#lname").val(loaddata.lastname);
                        $("#email").val(loaddata.email);

                        $("#phone").val(loaddata.mobile);
                        if (loaddata.gender == '1') {
                            //	alert('male');
                            $(".for_male").val("1");
                            $('.for_male').attr("checked", "checked");
                        }
                        if (loaddata.gender == '2') {
                            //	alert('female');
                            $(".for_female").val("2");
                            $('.for_female').attr("checked", "checked");
                        }



                        $("#dob").val(loaddata.dateofbirth);
                        // $("#address").text(loaddata.address1);
                        $("#address").val(loaddata.address1);


                        unloading();


                    }


                });


            },
            minChars: 2,
            showNoSuggestionNotice: true,
            noSuggestionNotice: 'Sorry, no matching data here, Please continue'

        });

        $('#home_vist').click(function () {

            if ($(this).prop("checked") == true) {
                //	alert('asd');

                $(".withouthomevisit").css("display", "none");

                $("#prefered_time").html('').val('');
                $("#prefered_time").html(
                    "<option value='8AM to 10AM'>8AM to 10AM</option><option value='10AM to 12PM'>10AM to 12PM</option><option value='12PM to 2PM'>12PM to 2PM</option><option value='2PM to 4PM'>2PM to 4PM</option><option value='4PM to 6PM'>4PM to 6PM</option>"
                ).val('');
                $("#prefered_time").select2({
                    placeholder : 'Select Timings'
                });
                $("#prefered_date1").show();
                $("#prefered_date").hide(); 
               // $('#jvalidate').valid();

            } else if ($(this).prop("checked") == false) {
                $(".withouthomevisit").css("display", "block");
                $("#prefered_time").html('').val('');
                $('.chose_location').each(function(){
                    if ($(this).prop("checked") == true) {
                        $(this).attr('checked',false)
                    }
                });
                // $("#prefered_time").html('<option >Select</option>').val('').attr('placeholder','Select Timings');
                $("#prefered_time").select2({
                    placeholder : 'Select Timings'
                });

                $("#prefered_date").show();
                $("#prefered_date1").hide(); 
               // $('#jvalidate').valid();
            }

        });
    </script>

    <script>
        $('.datepicker').pickadate({
            //	min: new Date(),
            min: 1,
            // min = new Date.today().addDays(1).toString("dd-mm-yyyy"); 
            selectMonths: true, // Creates a dropdown to control month
            selectYears: 15, // Creates a dropdown of 15 years to control year,
            today: 'Tomorrow',
            clear: 'Clear',
            close: 'Ok',
            beforeShowDay: DisableSpecificDates,
            disable: [<?php echo $getdatePicker  ?>],
            //format: 'dd - mm - yyyy / dddd',
            format: 'dd-mm-yyyy',

            disableWeekends: true,
            closeOnSelect: false, // Close upon selecting a date, 
            onStart: function (e) {
                $('.datepicker').val('').attr('placeholder','Select Date');
                //$('.datepicker').val(moment(new Date()).format('DD - MM - YYYY / dddd')); 
            },
            onOpen: function (picker) {
                $('#prefered_date_root').appendTo('.myCart_contents');
            },
            onClose: function () {
                $('#prefered_date_root').appendTo($('.datepicker').parent());
                $('.datepicker').focus();
            }

        });

        $('.datepicker1').pickadate({
            //	min: new Date(),
            min: 1,
            // min = new Date.today().addDays(1).toString("dd-mm-yyyy"); 
            selectMonths: true, // Creates a dropdown to control month
            selectYears: 15, // Creates a dropdown of 15 years to control year,
            today: 'Tomorrow',
            clear: 'Clear',
            close: 'Ok',
            beforeShowDay: DisableSpecificDates,

            //format: 'dd - mm - yyyy / dddd',
            format: 'dd-mm-yyyy',

            disableWeekends: true,
            closeOnSelect: false, // Close upon selecting a date, 
            onStart: function (e) {
                $('.datepicker1').val('').attr('placeholder','Select Date');
                //$('.datepicker').val(moment(new Date()).format('DD - MM - YYYY / dddd')); 
            },
            onOpen: function (picker) {
                $('#prefered_date_root').appendTo('.myCart_contents');
            },
            onClose: function () {
                $('#prefered_date_root').appendTo($('.datepicker1').parent());
                $('.datepicker1').focus();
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

   // $input.val() == 'yes' ? location.reload() : $input.val('yes');
});	



/*check payment Oprions*/

$("#payment_mode1").click(function () {
	    $("#finish_booking .btns-text").html("Pay Now");
		 $(".alert_note_msg").hide();
	}
	);
	
	$("#payment_mode2").click(function () {
	 $("#finish_booking .btns-text").html("Finish Booking");
			  $(".alert_note_msg").show();
	}
		);

	/*$('.payment_options input').on('change', function() {
   var selected_opt =$('input[name=payment_mode]:checked', '#summary_form').val(); 
   
   //alert(selected_opt);
   
   if(selected_opt=='1'){
	    $("#finish_booking .btns-text").html("Pay Now");
		 $(".alert_note_msg").hide();
	   }
	   else{
		      $("#finish_booking .btns-text").html("Finish Booking");
			  $(".alert_note_msg").show();
			  
		   }
});*/
  
  /*check payment end*/
	
    </script>
    
    
   