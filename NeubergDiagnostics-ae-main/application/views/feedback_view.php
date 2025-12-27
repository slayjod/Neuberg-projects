<?php include('includes/top.php'); ?>

<body class="innerPage page_contactUs">
    <?php include('includes/header.php'); ?>
    <div class="content-wrap">
        <section class="banner-section">
            <div class="banner-wraper">
                <div class="slider-single">
                    <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/careers.jpg" class="img-responsive" alt="Neuberg Diagnostics"> -->
                </div>
                
            </div>
        </section>
        <div class="content-container">
            <div class="section-wrapper">
                <div class="container">
                    <div class="contact_details_container">
                        <div class="row">
                            <div class="col-md-6 col-sm-6 col-xs-12">
                               <div class="feedbackimg-wraper">
								<img src="<?php echo BASE_URL; ?>static/assets/images/feedback.png"  class="img-responsive center-block" alt="neuberg feedback"/>
							   </div>
                            </div>
                            <div class="contact_form col-md-6 col-sm-6 col-xs-12">
							<div class="pagetitle-wraper text-white">
                    
                        <div class="pagetitle">
                            Feedback
                        </div>
                        <div class="content-container">
                            <div class="intro-content">
                                
                                    <div class="content_wrapper">
                                        <p>Have questions about our products, support services,<br>or anything else? Let us know and we’ll get back to you.</p>
                                    </div>
                                
                            </div>
                        </div>
                    
                </div>
                                <!--<h2 class="title">Corporate Office</h2>-->
                                <form class="contact_wrapper" id="feedback" name="feedback" action="#" method="POST">
                                    <div class="form_wraps">
                                        <div class="form-fields">
                                            <input class="input-fields jsrequired" type="text" id="name" name="name" placeholder="Name" tabindex="1" />
                                        </div>
                                        <div class="form-fields">
                                            <input class="input-fields jsrequired" type="email" id="email" name="email" placeholder="Email" tabindex="2"  />
                                        </div>
                                        <div class="form-fields">
                                            <input class="input-fields jsrequired" type="tel" id="phone" name="phone" placeholder="Phone Number"  onKeyPress="return isNumber(event)" maxlength="10" tabindex="3" />
                                        </div>
										<div class="form-fields selectwraper">
                                            <select class="input-fields select2 jsrequired" name="service" id="service">
												<option>Health Checks</option>
												<option>Lab tests</option>
												<option>Support Services</option>
												<option>Business Queries</option>
												<option>Others</option>
											</select>
                                        </div>
                                        <div class="form-fields">
                                            <textarea class="input-fields " id="mesg" name="mesg" placeholder="Message" tabindex="4" ></textarea>
                                        </div> 
                                        <div class="form-fields submit">
                                             <input class="btns btns-submit" type="button" id="enqsubmit" value="submit" />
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
			var validator = $("#feedback").validate();	
    if ($('#feedback').valid()) {

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/feedback",
				data: $("#feedback").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {

					//	alert(response);

					if (response.rslt == '1') {
						
						swal({
							title: "Feedback",
							text: "Successfully Sent",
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