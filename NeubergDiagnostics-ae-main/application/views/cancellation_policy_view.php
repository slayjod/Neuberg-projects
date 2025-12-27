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
            Cancellation Policy
          </div>
          <div class="custom-breadcrumb">
            <ul class="list-inline">
              <li>
                <a href="<?php echo BASE_URL; ?>">home</a>
              </li>
              <li>/</li>
              <li>Cancellation Policy</li>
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
							<h3>1. Overview</h3>
							
						<div class="quality-title-content mb-0">
							<p>This policy governs cancellations and rescheduling of diagnostic services booked with Neuberg Diagnostics Middle East LLC.</p>
						</div> 
						</div>  
						<div class="quality-content new-bee">
							<h3>2. Timelines & Refunds</h3> 
							<ul>
								<li> More than 24 hours before collection- Full refund or free reschedule. Rescheduling Flexibility - Patients may reschedule once free of charge if notice is given more than 24 hours before the scheduled collection.</li>
								<li> Before collection or Less than 2 hours before collection - No test charges will apply.  If a phlebotomist has already been dispatched and cancellation is requested upon arrival, only the phlebotomy and transport charges will apply. </li>
								<li> After sample collection and test completion- No cancellation or refund. </li>
								<li> No-show without notice- No refund.</li>
							</ul>
						</div> 
						<div class="quality-content new-bee">
							<h3>3. Request Procedure</h3>
							
						<div class="quality-title-content mb-0">
							<p>Cancellations and reschedules must be made via Neuberg Diagnostics Middle East LLC website or call center. Confirmation will be shared by email or SMS.</p>
						</div> 
						</div> 
						<div class="quality-content new-bee">
							<h3>4. Refund Processing</h3>
							
						<div class="quality-title-content mb-0">
							<p>Refunds will be processed to the original payment method. Timelines may vary depending on banks or payment providers.</p>
						</div> 
						</div> 
						<div class="quality-content new-bee">
							<h3>5. Special Situations</h3>
							
						<div class="quality-title-content mb-0">
							<p>Neuberg Diagnostics Middle East LLC may waive charges in case of emergencies or operational issues. The company also reserves the right to cancel bookings due to laboratory or compliance constraints.</p>
						</div> 
						</div>  
						<div class="quality-content new-bee">
							<h3>6. Policy Updates</h3>
							
						<div class="quality-title-content mb-0">
							<p>This policy may be updated periodically. The latest version published on the website will apply to all bookings.</p>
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
  