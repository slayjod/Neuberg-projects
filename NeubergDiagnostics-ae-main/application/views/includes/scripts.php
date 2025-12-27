<script>
/*$(window).load(function(){
	$('body').addClass('loading');
		$("#pageloader .spinner").delay(2100).fadeOut("slow");
		$("#pageloader").delay(2100).fadeOut("slow");
		$('body').removeClass('loading');
});*/

		
// Wrap every letter in a span
/*$('.fadeInL').each(function(){
$(this).html($(this).text().replace(/([^\x00-\x80]|\w)/g, "<span class='letter'>$&</span>"));
});

anime.timeline({loop: false})
.add({
targets: '.fadeInL .letter',
opacity: [0,1],
easing: "easeInOutQuad",
duration: 200,
delay: function(el, i) {
  return 150 * (i+1)
}
}).add({
targets: '.fadeInL',
opacity: 1,
duration: 200,
easing: "easeOutExpo",
delay: 10
});*/
</script>

<script type="text/javascript">
	/*changing bg
	<?php if($menu_disp == "home"){?>
	packages_bg();
	function packages_bg() {
		if ($(".package-single.active").attr('data-image') !== undefined) {
			var imgSrc = $(".package-single.active").attr("data-image");
			var bg_color = $(".package-single.active").attr("data-color");
			$(".package-section").attr('class', 'package-section');
			$(".package-section").css('background-image', 'url(' + imgSrc + ')').fadeTo('slow', 1).attr('class',
				'package-section package_bg ' + bg_color);
		}
	}
	$(".package-single").on('mouseenter', function () {
		$(".package-single").removeClass("active");
		$(this).addClass("active");
		packages_bg();
	});
	<?php } ?>
	changing bg*/

$('ul.tabs').tabs({
		swipeable: true,
		responsiveThreshold: 1920,
		select_tab: function () {
			
		}
	});
	
	
	 /** Days to be disabled as an array */
var disableddates = ["16-6-2018", "17-6-2018", "22-6-2018", "21-6-2018"];
 
function DisableSpecificDates(date) {
 
 var m = date.getMonth();
 var d = date.getDate();
 var y = date.getFullYear();
 
 // First convert the date in to the mm-dd-yyyy format 
 // Take note that we will increment the month count by 1 
 var currentdate = (m + 1) + '-' + d + '-' + y ;
 

 
 // We will now check if the date belongs to disableddates array 
 for (var i = 0; i < disableddates.length; i++) {
 
 // Now check if the current date is in disabled dates array. 
 if ($.inArray(currentdate, disableddates) != -1 ) {
 return [false];
 } 
 }
 
 // In case the date is not present in disabled array, we will now check if it is a weekend. 
 // We will use the noWeekends function
 var weekenddate = $.datepicker.noWeekends(date);
 return weekenddate; 
 
}

	/*$('.datepicker').pickadate({
	//	min: new Date(),
		min: 1,
// min = new Date.today().addDays(1).toString("dd-mm-yyyy"); 
		selectMonths: true, // Creates a dropdown to control month
		selectYears: 15, // Creates a dropdown of 15 years to control year,
	today: 'Tomorrow',
		clear: 'Clear',
		close: 'Ok',
		beforeShowDay: DisableSpecificDates,
	disable: [[2018,6,04],[2018,6,5],[2018,6,04]],
		//format: 'dd - mm - yyyy / dddd',
		format: 'dd-mm-yyyy',
		
		disableWeekends: true,
		closeOnSelect: false, // Close upon selecting a date, 
		onStart: function (e) {
			$('.datepicker').val('Select Date');
			//$('.datepicker').val(moment(new Date()).format('DD - MM - YYYY / dddd')); 
		},
		onOpen: function (picker) {
			$('#prefered_date_root').appendTo('.myCart_contents'); 
		},
		onClose: function () {
			$('#prefered_date_root').appendTo($('.datepicker').parent());
			$('.datepicker').focus();
		} 
		
	});*/

 
 



	$('.datepicker_dob').pickadate({
		selectMonths: true, // Creates a dropdown to control month
		selectYears: 100, // Creates a dropdown of 15 years to control year,
		today: '',
		max: new Date(),
		clear: 'Cancel',
		close: 'Set',
		format: 'dd-mm-yyyy',
		closeOnSelect: true, // Close upon selecting a date, 
		onStart: function (e) {
			
		},
		onOpen: function () {
			$('#dob_root').appendTo('.myCart_contents');
		},
		onClose: function () {
			$('#dob_root').appendTo($('.datepicker').parent());
			$('.datepicker_dob').focus();
		}
	});
	
	

	<?php if($menu_disp == "mycart"){?>





	

	// $('#booking_submit').on('click', function () {
	//     $('.myCart_contents .cart_list').addClass('bill_active');
	//     $('.patient_details').addClass('active');
	//     $('html,body').animate({
	//         scrollTop: $('.cart_container').offset().top - 160
	//     }, 1700);
	// });
	// $('.btns_cards').on('click', function () {
	//     $('.myCart_contents .cart_list').removeClass('bill_active');
	//     $('.patient_details').removeClass('active');
	// });

	$('.myCart_contents .patient_details,.myCart_contents .booking_summary').slideUp();

	function scroll_animate(_this) {
		$('html,body').animate({
			scrollTop: $('.myCart_contents').offset().top - 160
		})
	}
/*	$('.carts').each(function () {
		var _this = $(this);
		$(this).find('.btns_discard').on('click', function () {
			_this.remove();
		});
	});*/

	$('#booking_submit').on('click', function () {
		
	

		<?php if(isset($_SESSION['userID'])&& $_SESSION['userID']!='') { ?>

		$.ajax({
			method: 'POST',
			dataType: 'json',
			url: "<?php echo BASE_URL; ?>ajax/checkUserOrder",
			data: $("#jvalidate").serialize(),
			beforesend: loading(),
			cache: false,
			success: function (response) {

				//	alert(response);
				unloading();

				if (response.rslt == '1') {
					$('.myCart_contents .cart_list,.myCart_contents .booking_summary').slideUp('slow');
					$('.myCart_contents .patient_details').slideDown('slow', function () {
						scroll_animate();
					});
				} else if (response.rslt == '2') {
					swal("Warning!", 'Please Login and Continue', 'warning');

				} else if (response.rslt == '3') {
					swal("Warning!", 'Empty Cart', 'warning');
				} else {
					swal("Warning!", 'Something went wrong', 'warning');
				}

			},
			error: function (msg) {
				unloading();
			}
		});


		<?php 	} else { ?>
	//	swal("Warning!", 'Please Login and Continue', 'warning');
		swal({
  title: "<p class='swal-login form-group'>Have an account? <a href='<?php echo BASE_URL.'login'?>'><i><u>Login</u></i></a></p><p class='form-group '>Or</p><p class='swal-login form-group'><a href='<?php echo BASE_URL.'register'?>' class='mycart_pop_reg '><u>Register</u> </a></p><p class='form-group'>Or</p><p class='swal-login'><a href='<?php echo BASE_URL.'guestcheckout'?>' class='mycart_pop_reg'><u>Guest Checkout</u> </a></p>", 
  cancelButtonText: "cancel",
  showCancelButton: true,
  showConfirmButton: false,
  html: "Please Login and Continue ",  
 // confirmButtonText: "", 
});
	//	window.location = "<?php echo BASE_URL.'login'?>";
		
	

		<?php 	

			}
	?>
	
	
	}
	);
	$('.btns_cards').on('click', function () {
		$('.myCart_contents .cart_list').slideDown('slow', function () {
			scroll_animate();
		});
		$('.myCart_contents .patient_details,.myCart_contents .booking_summary').slideUp('slow');
	});
	
	$('#bill_submit').on('click', function () { 
		var validator = $("#confirm_book").validate();
		if ($('#confirm_book').valid({ignore: [] })) {
		

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/saveOrder",
				data: $("#confirm_book").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {
 
	unloading();
					if (response.rslt == '1') {
						$('#display_rest').html(response.rst_bind);

						$('.myCart_contents .cart_list,.myCart_contents .patient_details').slideUp('slow');
						$('.booking_summary').slideDown('slow', function () {
							scroll_animate();

						});
					
					}
					else if (response.rslt == '4') {
							
						swal("Warning!", 'Please Select Prefered Date ', 'warning');
							unloading();
						
					}

					else  if (response.rslt == '5') {
						swal("Warning!", 'Please Select Prefered Time ', 'warning');
							unloading();
					}
					else  if (response.rslt == '6') {
						swal("Warning!", 'Please Select DOB ', 'warning');
							unloading();
					}
					else  if (response.rslt == '7') {
						swal("Warning!", 'Please Select Lab Area ', 'warning');
							unloading();
					}
					else  if (response.rslt == '8') {
						swal("Warning!", 'Please Select Nearest Lab', 'warning');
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
	$('.btns_details').on('click', function () {
		$('.myCart_contents .patient_details').slideDown('slow', function () {
			scroll_animate();
		});
		$('.myCart_contents .cart_list,.myCart_contents .booking_summary').slideUp('slow');
	});


	$('#finish_booking').on('click', function () {

		$.ajax({
			method: 'POST',
			dataType: 'json',
			url: "<?php echo BASE_URL; ?>ajax/finishOrder",
			data: {
				action: 'add_booking'
			},
			beforesend: loading(),
			cache: false,
			success: function (response) {

				//	alert(response.rslt);
				unloading();
				
				 
				if (response.rslt == 1) {
					
					$('#redirect').html(response.data_details);
						//alert(response.data_details);
						$( "#redirect" ).submit();
					
					/*swal({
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
						*/
						
					/*swal("Booking!", 'Successfully completed Booking. Cash on service applicable for all bookings.', 'success');

					var base_url = "<?php echo BASE_URL; ?>";
					//	var cur_url = base_url + "myaccount";
					var cur_url = base_url;
					window.location.href = cur_url;*/
					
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
					
						//location.reload();
						var base_url = "<?php echo BASE_URL; ?>";
					//	var cur_url = base_url + "myaccount";
					var cur_url = base_url;
					window.location.href = cur_url;
						});
						
				} else if (response.rslt == 2) {
					swal("Warning!", 'Empty Cart', 'warning');
				} else if (response.rslt == 3) {
					swal("Warning!", 'Please Login with us', 'warning');
				} 
				// else  if (response.rslt == 4) {
				// 		swal("Warning!", 'Please Select Prefered Date ', 'warning');
				
				// 	}
				// 	else  if (response.rslt == 5) {
				// 		swal("Warning!", 'Please Select Time ', 'warning');
				
				// 	}
				// 		else  if (response.rslt == 6) {
				// 		swal("Warning!", 'Please Select DOB ', 'warning');
					
				// 	}
					
				// 		else {
				// 	swal("Warning!", 'Successfully completed Booking', 'warning');
				// }
				

			},
			error: function (msg) {
				unloading();
			}
		});
		/*$('.myCart_contents .patient_details').slideDown('slow', function () {
		    scroll_animate();
		});
		$('.myCart_contents .cart_list,.myCart_contents .booking_summary').slideUp('slow');*/
	});



	<?php } ?>





	<?php //if($menu_disp == "packages" || $menu_disp == "packages_details"){?>

	/*$('.packages_card').each(function () {
		var _this = $(this);
		_this.find('.card_title').css({
			"background-image": "url('" + _this.data('cardimg') + "')"
		});
	});*/


	<?php // } ?>


	<?php if($menu_disp == "careers_details"){?>

	$('.job_apply_form').slideUp();
	$('.job_apply').on('click', function () {
		$('.job_apply_form').slideDown('slow', function () {
			$('html,body').animate({
				scrollTop: $('.job_apply_form').offset().top - 120
			});
		});

	});
	$('input[type="file"]').change(function () {
		var filename = $(this).val().replace(/C:\\fakepath\\/i, '')
		$(this).parent().find('.upload_text').text(filename);
		$(this).parent().addClass('active');
	});

	<?php } ?>



	$(document).ready(function () {

		/*for dummy header start*/
		var hheight = $("header").height() + 13;
		//console.log(hheight);
		$("#dummyheader").height(hheight);
		/*for dummy header end*/

	});


	/********************* Cart ****************************/
	function addtocartajax(a, ishold) {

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


	/***************** end *************/

	function removeCart(shopid) {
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
						$('#carthead').html(data.cart);
						location.reload();
						// $('#add_count').html(data.cart);

						$
						/*('#cartdiv').load(location.href + ' #cartdiv');
											 $('#totaldiv').load(location.href + ' #totaldiv');*/
					}
				});
			});
	}


	//add dependent
	function editDependent(a) {


		$.ajax({
			url: "<?php echo BASE_URL; ?>ajax/editDependent", // form action url
			type: 'POST', // form submit method get/post
			dataType: 'json', // request type html/json/xml
			data: 'dependent=' + a,
			beforesend: loading(),
			success: function (data) {


				$(".dependent_form #firstname").val(data.firstname);
				$(".dependent_form #lastname").val(data.lastname);
				$(".dependent_form #emailid").val(data.email);
				$('.dependent_form #emailid').attr("readonly", "readonly");
				$(".dependent_form #mobileno").val(data.mobile);
				if (data.gender == '1') {
					//	alert('male');

					$('.dependent_form #male').attr("checked", "checked");
				}
				if (data.gender == '2') {
					//	alert('female');

					$('.dependent_form #female').attr("checked", "checked");
				}
				$(".dependent_form #profile_id").val(data.usershipaddID);



				$(".dependent_form #dob").val(data.dateofbirth);
				$(".dependent_form #address").text(data.address1);

				unloading();
				/*
					 unloading();
				  	  $('#add_count').html(data.cart);

						var contr = '';
						if(data.rslt == 1)
						{
							swal({
								title: "Cart",
								text: "Successfully added to cart",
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
						else if(data.rslt == 2)
						{
							if(data.usercart > 0){
								var msg ='Already in your cart.';
						
							}
							contr = 'warning';
 						}
						else if(data.rslt == 4)
						{
							var msg = 'No Value';
							contr = 'failure';
						}

						
 						else{
							var msg ='Error in Adding to cart.';
							contr = 'warning';
						}

					if(data.rslt != 1)
						{
						swal("Cart!", msg, contr);
						}
				*/
			}
		});
	}

	function deleteDependent(a) {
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
					url: "<?php echo BASE_URL; ?>ajax/deleteDependent", // form action url
					type: 'POST', // form submit method get/post
					dataType: 'json', // request type html/json/xml
					data: 'dependent=' + a,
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

						swal("Item!", 'Successfully removed from the Address.', 'success');
						$('#carthead').html(data.cart);
						location.reload();
						// $('#add_count').html(data.cart);

						$
						/*('#cartdiv').load(location.href + ' #cartdiv');
											 $('#totaldiv').load(location.href + ' #totaldiv');*/
					}
				});
			});
	}



	/************************ Sign / Signup ******************/
	



	function btnsendOTP() {

		if ($("#user_phone").val().length < 10) {
			swal("Failure!", "Mobile Number is not valid", "warning");
			return false;
		} else {
			$('#otpchk').val('');
			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/sendRegisterOTP",
				data: "mobileno=" + $("#user_phone").val(),
				beforesend: loading(),
				cache: false,
				success: function (response) {
					unloading();
					if (response.rslt == "0") {
						swal("success!", " OTP has been sent to your registered mobile number", "success");
						$('#otpdiv').show();
						$("#submit-step").hide();
			$("#submit-step1").show();
					} else if (response.rslt == "2") {
						swal("Failure!", "Error in sending message", "warning");
					} else {
						swal("Failure!", "Your mobile number has already been registered with us.", "warning");
						$("#user_phone").val('')
					}
				},
				error: function (msg) {
					unloading();
				}
			});

		}
	}


	$('#otpchk').change(function () {
		$.ajax({
			method: 'POST',
			dataType: 'json',
			url: "<?php echo BASE_URL; ?>ajax/checkRegisterOTP",
			data: "mobileno=" + $("#user_phone").val() + '&otpchk=' + $("#otpchk").val(),
			beforesend: loading(),
			cache: false,
			success: function (response) {
				unloading();
				if (response.rslt == "1") {
					swal("Failure!", "Oops! Incorrect OTP", "warning");
					$("#otpchk").val(' ');
					$('#reg-succtick').hide();


				} else {
					$('#reg-succtick').show();
				}
			},
			error: function (msg) {
				unloading();
			}
		});
	});


	function isNumber(evt) {
		evt = (evt) ? evt : window.event;
		var charCode = (evt.which) ? evt.which : evt.keyCode;
		if (charCode > 31 && (charCode < 48 || charCode > 57)) {
			return false;
		}
		return true;
	}


	function btnsaveOrder() {



		/*if ($('#jvalidate').valid()) {
		
			$.ajax({
					method     : 'POST',
					dataType   : 'json',
					url: "<?php echo BASE_URL; ?>ajax/saveOrder",
					data       : $("#jvalidate").serialize(),
					beforesend:loading(),
					cache: false,
					success: function(response){
						unloading();
					
					},
					error:function(msg) {
						unloading();
					}
				});

		}
		else{}*/
	}


	/************************ Sign / Signup ******************/
	function btnUpdate() {

var validator = $("#updateform").validate();	
		if ($('#updateform').valid()) {

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/updateMembers",
				data: $("#updateform").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {

					unloading();
					if (response.rslt == '6') {
						swal("Failure!", "Your email id registered with us already", "warning");
					} else if (response.rslt == '5') {
						swal("Failure!", "Your mobile number has already been registered with us.", "warning");
					} else if (response.rslt == '4') {
						swal("Failure!", "Server Busy", "warning");
					} else if (response.rslt == "1") {
						swal("Success!", "Updated! Your account Sucessfully!", "success");
						location.reload();

					} else {
						swal("Failure!", "Server Busy", "warning");
					}
				},
				error: function (msg) {
					unloading();
				}
			});

		} else {
			
			validator.focusInvalid();

        return false;}
	}


	/********************* Cart ****************************/
<?php /*?>	function bookaHomeVisit() {
		<?php unset($_SESSION['home_vist']); 
				$_SESSION['home_vist']=1;
				?>


		var base_url = "<?php echo BASE_URL; ?>";
		var cur_url = base_url + "packages";
		//	var cur_url = base_url;
		window.location.href = cur_url;
	}<?php */?>



	
</script>

<script type="text/javascript">
	$(document).ready(function () {

		$('#otpdiv').hide();

		$('#otpdiv').hide();
		$('#fotpdiv').hide();
		$('#reg-succtick').hide();
		$('#reg-succtickf').hide();
		$('#ref-succtick').hide();
		$('#holddiv').hide();
		$('#fpassword,#fcpassword').hide();


	});



	function changePassword() {
		var validator = $("#frmuserProfilepass").validate();	
		if ($('#frmuserProfilepass').valid()) {
			$.ajax({
				url: "<?php echo BASE_URL; ?>ajax/changePassword", // form action url
				method: 'POST',
				type: 'POST', // form submit method get/post
				dataType: 'html', // request type html/json/xml
				data: $("#frmuserProfilepass").serialize(),
				beforeSend: function () {
					loading();
				},
				success: function (response) {
					unloading();
					if (response == 1) {
						swal("Success!", 'Password Changed Successfully.', 'success');
						var base_url = "<?php echo BASE_URL; ?>profile";
						window.location.href = base_url;
					} else if (response == 2) {
						swal("Error!", 'Your passwords do not seem to match!', 'warning');
					} else if (response == 3) {
						swal("Error!", 'Enter a new password that is different from the previous one.', 'warning');
					}
					 else if (response == 4) {
						swal("Error!", 'Enter a correct current password.', 'warning');
					}
				}
			});
		}
		 else {
			
			validator.focusInvalid();

        return false;
			}
	//	return false;
	}

	/************ Forgot password ***********/
	function btnsavePassword() {
		
	//	alert($('#fotpchk').val());

		if ($('#fotpchk').val() == '') {
			
			

			sendforgotOTP();
			return false;
		}


		var opttr = $('#otptrue').val();
	
		if ($('#frmforgotpwd').valid() && opttr == 1) {
			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/saveforgotPWD",
				data: $("#frmforgotpwd").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {
					unloading();
					<?php //if(strtolower(basename($_SERVER['REQUEST_URI'])) == 'ashvita' || strtolower(basename($_SERVER['REQUEST_URI'])) == ''){?>
					var base_url = "<?php echo BASE_URL; ?>";
					var cur_url = base_url + "profile";
					window.location.href = cur_url;
					<?php //}else{?>
					//location.reload();
					<?php //}?>

				},
				error: function (msg) {
					unloading();
				}
			});
		}
		return false;
	}

	function sendforgotOTP() {

		if ($("#femail").val() == '') {
			swal("Failure!", "Please enter your registered email id", "warning");
			return false;
		} else {
			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/sendforgotOTP",
				data: "femail=" + $("#femail").val(),
				beforesend: loading(),
				cache: false,
				success: function (response) {
					unloading();
					if (response.rslt == "0") {
						swal("success!", " OTP has been sent to your email id", "success");
						$('#fotpdiv').show();
						$('#fpwddiv').hide();
						$('#fpassword,#fcpassword').hide();
					} else {
						swal("Failure!", "You are not registered with us. Please sign up.", "warning");
						$('#fpassword,#fcpassword').hide();
						$('#fpwddiv').hide();
					}

				},
				error: function (msg) {
					unloading();
				}
			});

		}
	}
	
	<!-- Forgot password otp -->
	function checkForgototp() {


		if ($("#femail").val() != '') {
			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/checkforgotOTP",
				data: "femail=" + $("#femail").val() + '&otpchk=' + $("#fotpchk").val(),
				beforesend: loading(),
				cache: false,
				success: function (response) {
					unloading();

					if (response.rslt == "1") {
						swal("Failure!", "Oops! Incorrect OTP", "warning");
						$("#fotpchk").val(' ');
						$('#reg-succtickf').hide();
						$('#fpassword,#fcpassword').hide();
						$('#fpwddiv').hide();
						$('#otptrue').val(0);
					} else {
						$('#otptrue').val(1);
						$('#reg-succtickf').show();
						$('#fpwddiv').show();
						$('#fpassword,#fcpassword').show();
					}
				},
				error: function (msg) {
					unloading();
				}
			});
		}
	}
	/************************ Sign / Signup ******************/
	/*for login/register popup */



	/**/


	$("#user_email").blur(function (e) {
		if ($(this).val() != "") {

			$.ajax({
				type: "POST",
				data: {
					emailid: $(this).val()
				},
				dataType: 'json',
				beforesend: loading(),
				url: '<?php echo BASE_URL; ?>ajax/emailalreadyCheck',
				success: function (response) {
					if (response.rslt == '1') {
						swal("Alert!", "Your email id has already been registered with us.", "warning");
						$("#user_email").val('');
					}
					unloading();
				},
			});
		}
	});



	$('#submitbtndependent').on('click', function () {
		
		var validator = $("#dependent_form").validate();	
		if ($('#dependent_form').valid()) {

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/saveDependent",
				data: $("#dependent_form").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {

					//	alert(response);

					if (response.rslt == '1') {
						swal("success!", " Your Dependency Address Added", "success");
						document.getElementById("dependent_form").reset(); 
						location.reload();
						
						
						//location.reload();
					} else if (response.rslt == '2') {

						swal("success!", " Your Dependency Address Updated", "success");
						location.reload();
					} else if (response.rslt == '6') {

						swal("Alert!", "Your email id has already been registered with us.", "warning");
					} else if (response.rslt == '5') {

						swal("Alert!", "Your Mobile number has already been registered with us.", "warning");
					} else {
						swal("Alert!", "Something went wrong", "warning");
					}
					//  $('#display_rest').html(response.rst_bind);


					unloading();


				},
				error: function (msg) {
					alert(msg);
					unloading();
				}
			});

		} else {
			
			validator.focusInvalid();

        return false;
			}

	});
	


/*$("#selectcountry").change(function(){
		if($(this).val() !=''){
			
		   $.ajax({
			   	url: "<?php echo BASE_URL; ?>ajax/country_state",
			
				type: 'POST',
				dataType : 'json',
				data: {
					country: $(this).val()
				},
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
				
				$("#session_out_location").html(response.rslt);
					$("#session_out_location").select2("val", "");	
				}
				
			});    
		}      
	});	*/
	
	<?php /*?>$("#selectState").change(function(){
		var country=$('#selectcountry').val();
		
		if($(this).val() !=''){
			
		   $.ajax({
			   	url: "<?php echo BASE_URL; ?>ajax/state_city",
			
				type: 'POST',
				dataType : 'json',
				data: {
					state: $(this).val(),
					country: country
				},
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();
					
				//	alert(response);
														
					$("#session_out_location").html(response.rslt);
					$("#session_out_location").select2("val", "");	
					
				
				}
				
			});    
		}      
	});	<?php */?>


		//alert();
	var bannerHeight = $(".banner-section").height();
	function pageMenuFix() {
		if ($(document).scrollTop() > bannerHeight){
			$('body').addClass('fixmenu');
		} else {
			$('body').removeClass('fixmenu');
		}	
	}
	$(window).scroll(function () {
		pageMenuFix();
	});


	$(document).ready( function() {
	    /* Check width on page load*/
	    if ( $(window).width() < 767) {
	     $('.testimonial-section .bottomfixed-link div:first-child').removeClass("container");
$(".aboutsection").css("display", "block");
$(".play-bg").css("display", "block");
$(".newsevent-section").css("display", "block");
$(".map-section").css("display", "block");

	    }
	    else {
		
			
			}
 });
</script>