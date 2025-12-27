<?php include('includes/top.php'); ?>

<body class="innerPage services-page">
  <?php include('includes/header.php'); ?>
  <section class="banner-section">
    <div class="banner-wraper">
      <div class="slider-single">
        <img src="<?php echo BASE_URL; ?>static/assets/images/banner/quality-bg.jpg" class="img-responsive" alt="Neuberg Diagnostics">

      </div>
      <div class="pagetitle-wraper text-white text-center">
        <div class="container">
          <div class="pagetitle">
            Terms & Conditions
          </div>
          <div class="custom-breadcrumb">
            <ul class="list-inline">
              <li>
                <a href="<?php echo BASE_URL; ?>">home</a>
              </li>
              <li>/</li>
              <li>Terms & Conditions</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--About Menu-->
  <?php // include('includes/abouttab.php'); ?>
  <!--Anbout Menu -->
  
    <section>
	<div class="new-quality">
		<div class="container">
			<div class="col-sm-12 quality-text">
				<div class="row"> 
						<div class="quality-content new-bee">
							<h3>1. Introduction & Acceptance</h3>
							
						<div class="quality-title-content mb-0">
							<p>These Terms & Conditions (“Terms”) govern your access to and use of the Neuberg Diagnostics Middle East LLC website and services. By booking or using our services, you agree to abide by these Terms, along with Neuberg’s Privacy Policy and Cancellation Policy.</p>
						</div> 
						</div> 
						<div class="quality-content new-bee">
							<h3>2. Services & Packages</h3>
							
						<div class="quality-title-content mb-0">
							<p>Neuberg offers diagnostics, health checkup packages, lab testing, and reporting. Neuberg reserves the right to refuse or cancel bookings due to errors or unavailability.</p>
						</div> 
						</div> 
						<div class="quality-content new-bee">
							<h3>3. Booking, Payment & Confirmation</h3>
							
						<div class="quality-title-content mb-0">
							<p>Bookings may be made via the website or call center. Payment is required upfront. Confirmation will be shared via email or SMS.</p>
						</div> 
						</div>  
						<div class="quality-content new-bee">
							<h3> 4. Sample Collection & Customer Responsibilities</h3>
							
						<div class="quality-title-content mb-0">
							<p>You must disclose relevant medical history and follow pre-test instructions (e.g. fasting).</p>
						</div> 
						</div>  
						<div class="quality-content new-bee">
							<h3> 5. Report Generation & Delivery</h3>
							
						<div class="quality-title-content mb-0">
							<p>Reports are delivered digitally. Hard copies may be requested at designated centers.</p>
						</div> 
						</div>   
						<div class="quality-content new-bee">
							<h3> 6. Accuracy, Liability & Disclaimers</h3>
							
						<div class="quality-title-content mb-0">
							<p>Results should be interpreted by a qualified medical professional. Neuberg’s liability is limited to refund or re-testing in case of proven error.</p>
						</div> 
						</div>   
						<div class="quality-content new-bee">
							<h3> 7. Intellectual Property & Use Restrictions</h3>
							
						<div class="quality-title-content mb-0">
							<p>All website content belongs to Neuberg Diagnostics Middle East LLC or its licensors. Unauthorized reproduction or exploitation is prohibited.</p>
						</div> 
						</div>   
						<div class="quality-content new-bee">
							<h3> 8. Privacy & Data Protection</h3>
							
						<div class="quality-title-content mb-0">
							<p>Use of services is governed by Neuberg Diagnostics Middle East LLC’s Privacy Policy.</p>
						</div> 
						</div>   
						<div class="quality-content new-bee">
							<h3> 9. Cancellation, Refund & Rescheduling</h3>
							
						<div class="quality-title-content mb-0">
							<p>Subject to Neuberg’s Cancellation Policy. Refunds depend on cancellation timelines.</p>
						</div> 
						</div>  
						<div class="quality-content new-bee">
							<h3> 10. Force Majeure</h3>
							
						<div class="quality-title-content mb-0">
							<p>Neuberg is not liable for delays due to causes beyond its control.</p>
						</div> 
						</div>   
						<div class="quality-content new-bee">
							<h3> 11. Governing Law & Dispute Resolution</h3>
							
						<div class="quality-title-content mb-0">
							<p>These Terms are governed by the laws of the United Arab Emirates. Disputes will be resolved under UAE jurisdiction.</p>
						</div> 
						</div>    
						<div class="quality-content new-bee">
							<h3> 12. Miscellaneous</h3>
							
						<div class="quality-title-content mb-0">
							<p>If any clause is invalid, the remainder of the Terms remain in effect.</p>
						</div> 
						</div> 
				</div>
			</div>
		</div>
	</div>
  </section> 
 
  <?php include('includes/footer.php'); ?>

  <script>
  $('.abtus-single .common-btn').on('click', function(){
	var selectVal = $(this).val();
	$('#services').val(selectVal);
  });
  </script>
  
  <script type="text/javascript">
    	$('#enqsubmit').on('click', function () {
			var validator = $("#service_form").validate();	
    if ($('#service_form').valid()) {
         $("#enqsubmit").attr('disabled',true);	

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/service_form",
				data: $("#service_form").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {

					//	alert(response);

					if (response.rslt == '1') {
					/*	
						swal({
							title: "Service Enquiry",
							text: "Thanks for the enquiry! We will get in touch with you shortly.",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
					$('#service_form')[0].reset();
					window.location.href = "https://neubergdiagnostics.com/thanks/services";
						//location.reload();
						});*/
						
						window.location.href = "https://neubergdiagnostics.com/thanks/services";
							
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
        
          });</script>
              <script>
		
   $(document).ready(function(){
      $("html, body").animate({ scrollTop: 0 }, "slow");
    });
    $(window).load(function(){
		if(window.location.hash) {
			var hash = window.location.hash; 
			setTimeout(function(){
			$('html, body').animate({
			scrollTop: $(hash).offset().top - 110
			}, 1200, function(){
			window.location.hash = hash;
			});
			}, 1200);
		} 
	 });
	  
	  	//close form,
            
$(".modal .close").click(function(){
$(".contact_wrapper")[0].reset();
});
       
       $('.modal-header .close').click(function(){
            console.log('aaaa');
            $("#service_form")[0].reset();
            $('#service_form input').removeClass("error");
 });     
      </script>
  