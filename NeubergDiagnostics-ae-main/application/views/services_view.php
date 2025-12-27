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
            Services
          </div>
          <div class="custom-breadcrumb">
            <ul class="list-inline">
              <li>
                <a href="<?php echo BASE_URL; ?>">home</a>
              </li>
              <li>/</li>
              <li>Services</li>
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
		<div class="new-services">
			<div class="container">
				<div class="service-text">
					<p>A large menu of tests is available for patients and clinicians, some tailor made to suit the need of the specific medical conditions. Investigations across a broad range of sub-specialties, in-house or through a group of collaborating international laboratories are only accepted with a doctor’s prescription or singed request.</p>
				</div>
				<div class="col-sm-12 serv">
					<div class="col-sm-12 service-list">
						<div class="row">
							<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
								<div class="service-image">
									<span><img src="<?php echo BASE_URL; ?>static/assets/images/serv1.jpg" class="img-responsive" alt="Neuberg Minerva"></span>
								</div>
							</div>
							<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
								<div class="service-content">
									<h2>Phlebotomy services</h2>
									<p>Phlebotomy services at Laboratory site, by a team of competent and caring phlebotomists. This service is available by first signed request form from your treating clinician and second by prior appointment and in coordination with our client relationship executives who will help to make it an easy and comfortable experience for the patient.</p>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-12 service-list">
						<div class="row">
						    <!--
							<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
								<div class="service-content">
									<h2>Phlebotomy services</h2>
									<p>Phlebotomy services at patient site, by a team of competent and caring phlebotomists. This service is by prior appointment and in coordination with our client relationship executives who will help to make it an easy and comfortable experience for the patient.</p>
								</div>
							</div>
							-->
							<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
								<div class="service-content">
									<h2>Home Collection</h2>
									<p>Are you tired of fighting your way through traffic on an empty stomach to the laboratory for your blood tests? At Neuberg, we believe in bringing the best of phlebotomy services to your door step. Get your blood tests done within the comforts of your home. Our contracted home healthcare provider with well-trained Phlebotomy professionals with a well-equipped kit would visit you for sample collection. Your report would be made available through our online report portal and by courier if desired</p>
								</div>
							</div>
							<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
								<div class="service-image">
									<span><img src="<?php echo BASE_URL; ?>static/assets/images/serv2.jpg" class="img-responsive" alt="Neuberg Minerva"></span>
								</div>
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
  