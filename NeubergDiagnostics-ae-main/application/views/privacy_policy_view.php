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
            Privacy Policy
          </div>
          <div class="custom-breadcrumb">
            <ul class="list-inline">
              <li>
                <a href="<?php echo BASE_URL; ?>">home</a>
              </li>
              <li>/</li>
              <li>Privacy Policy</li>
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
							<h3>1. Introduction</h3>
							
						<div class="quality-title-content mb-0">
							<p>Neuberg Diagnostics Middle East LLC (“Neuberg,” “we,” “our”) respects your privacy and complies with applicable UAE laws. This Privacy Policy explains how we collect, use, share, and protect your personal data.</p>
						</div> 
						</div>  
						<div class="quality-content new-bee">
							<h3>2. Data We Collect</h3> 
							<ul>
								<li> Personal Information: Name, contact details, Emirates ID, passport details. </li>
								<li> Health Data: Medical history, test results, reports, prescriptions. </li>
								<li> Service Data: Bookings, usage logs, payment history. </li>
								<li> Technical Data: Device/browser details, cookies, analytics. </li>
							</ul>
						</div>  
						<div class="quality-content new-bee">
							<h3>3. How We Use Your Data</h3> 
							<ul>
								<li> Deliver diagnostic and health services. </li>
								<li> Communicate confirmations, reminders, and reports. </li>
								<li> Fulfil legal/regulatory requirements. </li>
								<li> Improve services, analytics, and research (in anonymized form). </li>
								<li> Send marketing/promotional materials if you have consented. </li>
							</ul>
						</div>   
						<div class="quality-content new-bee">
							<h3>4. Data Sharing</h3> 
							<div class="quality-title-content mb-0">
							<p>We may share data with:</p>
						</div>
							<ul>
								<li> Partner labs, hospitals, or healthcare providers (for processing services). </li>
								<li> Regulators, authorities, or insurers (as required). </li>
								<li> Technology and payment service providers. </li>
								<li> Affiliates or contractors under confidentiality obligations. </li>
							</ul>
						</div>  
						<div class="quality-content new-bee">
							<h3>5. International Transfers</h3>
							
						<div class="quality-title-content mb-0">
							<p>Data may be transferred outside UAE, subject to contractual and legal safeguards.</p>
						</div> 
						</div>   
						<div class="quality-content new-bee">
							<h3>6. Data Retention</h3>
							
						<div class="quality-title-content mb-0">
							<p>We retain data only as long as necessary for service as per Dubai Health Authority (DHA), compliance, or other relevant UAE health regulators as per applicable laws.</p>
						</div> 
						</div>    
						<div class="quality-content new-bee">
							<h3>7. Security</h3>
							
						<div class="quality-title-content mb-0">
							<p>We implement encryption, secure servers, and strict access controls to protect your data.</p>
						</div> 
						</div>    
						<div class="quality-content new-bee">
							<h3>8. Your Rights</h3>
							
						<div class="quality-title-content mb-0">
							<p>Under UAE law, you may have rights to access, correct, delete, or restrict processing of your data. You may withdraw consent where applicable.</p>
						</div> 
						</div>     
						<div class="quality-content new-bee">
							<h3>9. Cookies & Analytics</h3>
							
						<div class="quality-title-content mb-0">
							<p>We use cookies and tracking tools to improve experience. You may manage them in browser settings.</p>
						</div> 
						</div>     
						<div class="quality-content new-bee">
							<h3>10. Children & Minors</h3>
							
						<div class="quality-title-content mb-0">
							<p>Services for minors require parental/guardian consent. We do not knowingly collect health data of minors without it.</p>
						</div> 
						</div>      
						<div class="quality-content new-bee">
							<h3>11. Updates to Policy</h3>
							
						<div class="quality-title-content mb-0">
							<p>This policy may be updated periodically. The latest version on the site is binding.</p>
						</div> 
						</div>       
						<div class="quality-content new-bee">
							<h3>12. Contact & Complaints</h3>
							
						<div class="quality-title-content mb-0">
							<p>For queries or complaints regarding this Privacy Policy or your data, please contact Neuberg Diagnostics Middle East LLC Data Protection Officer [drsekhar.m@neubergdiagnostics.com].
In addition, you have the right to escalate any unresolved complaints to the Dubai Health Authority (DHA) or other relevant UAE health regulators as per applicable laws.
</p>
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
  