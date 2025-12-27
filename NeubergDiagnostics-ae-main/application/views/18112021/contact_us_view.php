<?php include('includes/top.php'); ?>

<body class="innerPage page_contactUs">
    <?php include('includes/header.php'); ?>
    <div class="content-wrap">
        
        <section class="map-layout">
	
	<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3608.682924099245!2d55.3065241153816!3d25.24760243584854!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f432a041e46bb%3A0x8613d24d39625a14!2sMinerva%20Diagnostic%20Lab!5e0!3m2!1sen!2sin!4v1597730140393!5m2!1sen!2sin" width="100%" height="350" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
	
	</section>
        
        <section class="banner-section">
            <div class="banner-wraper">
                <div class="slider-single">
                    <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/careers.jpg" class="img-responsive" alt="Neuberg Diagnostics"> -->
                </div>
                <div class="pagetitle-wraper text-white text-center">
                    <div class="container">
                        <div class="pagetitle">
                            Contact Us
                        </div>
                        <div class="content-container">
                            <div class="intro-content">
                                <div class="container">
                                    <div class="content_wrapper text-center">
                                        <p>Have questions about our products, support services,<br>or anything else? Let us know and we’ll get back to you.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="content-container">
            <div class="section-wrapper">
                <div class="container">
                    <div class="contact_details_container">
                        <div class="row">
                            <div class="contact_cotnent col-md-6 col-sm-6 col-xs-12">
                                <h2 class="title">Corporate Office</h2>
                                <div class="contacts site_address">
                                    <div class="content_wrapper">
                                   <!--     <address>
                                            <span>Minerva Diagnostic Laboratory</span>
                                            <span>M-13, Umm Hurair Building</span>
                                            <span>PO Box 123532</span>
											<span>Al Zabeel Road, Karama</span>
											<span>Dubai, United Arab Emirates</span>
                                        </address> -->
                                         <address>
                                            <span>Neuberg Minerva Diagnostic Lab</span>
                                            <span>Umm Hurirer Builing, Mezzainine Floor,</span><span> Al Karama, Bur Dubai, Dubai</span>
                                            <span>Landmark: Near Karama Centre</span>
											<span>P.O.Box: 123532, Dubai</span>
											<span>Tel: +971 4 3343727</span>
											<span>Fax: +971 4 3343726</span>
                                        </address>
                                    </div>
                                </div>
                                <div class="contacts email">
                                    <div class="content_wrapper">
                                        <p class="contact_email">
                                            <a href="mailto: info@neubergdiagnostics.com">info@neubergdiagnostics.com</a>
                                        </p>
                                    </div>
                                </div>
                                <div class="contacts phone">
                                    <div class="content_wrapper">
                                        <p class="contact_phone">
                                            <a href="tel: +971 4 3343727">+971 4 3343727</a>
                                        </p>
                                    </div>
                                </div>
								<div class="contacts timing">
                                    <div class="content_wrapper">
                                        <address>
											<span>Sat - Thu  :  8 am to 9:30 pm</span>
											<span>Friday         :  Closed</span>
										</address>									
                                    </div>
                                </div>
                            </div>
                            <div class="contact_form col-md-6 col-sm-6 col-xs-12">
                                <h2 class="title">Send an Enquiry</h2>
                                <form class="contact_wrapper" id="contactus" name="contactus" action="#" method="POST" >
                                    <div class="form_wraps">
                                        <div class="form-fields">
                                            <input class="input-fields jsrequired"  type="text" id="name" name="name" placeholder="Name" />
                                        </div>
                                        <div class="form-fields">
                                            <input class="input-fields jsrequired" type="email" id="email" name="email" placeholder="Email" />
                                        </div>
                                        <div class="form-fields">
                                            <input class="input-fields jsrequired" type="tel" id="phone" onKeyPress="return isNumber(event)" maxlength="10"  name="phone" placeholder="Phone Number" oncut="return false" onpaste="return false"/>
                                        </div>
                                        <div class="form-fields">
                                            <textarea class="input-fields"  id="mesg" name="mesg" placeholder="Message" ></textarea>
                                        </div> 
                                        <div class="form-fields submit">
                                             <input class="btns btns-submit" type="button" id="enqsubmit" value="Send an Enquiry" />
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('includes/footer.php'); ?>
	<script type="text/javascript">
    	$('#enqsubmit').on('click', function () {
			var validator = $("#contactus").validate();
    if ($('#contactus').valid()) {

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/contactus",
				data: $("#contactus").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {

					//	alert(response);

					if (response.rslt == '1') {
						
						
						/*	swal({
							title: "Enquiry",
							text: "Thanks for contacting us! We will get in touch with you shortly.",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
					window.location.href = "https://neubergdiagnostics.com/thanks/contact";
						//location.reload();
						});*/
						window.location.href = "http://https://neubergdiagnostics.ae/thanks/contact";
						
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
			
			
			//close form,
            
$(".modal .close").click(function(){
$(".contact_wrapper")[0].reset();
});
            
            
            </script>