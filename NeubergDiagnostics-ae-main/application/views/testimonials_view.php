<?php include('includes/top.php'); ?>

<body class="innerPage services-page">
  <?php include('includes/header.php'); ?>
  <section class="banner-section">
    <div class="banner-wraper">
      <div class="slider-single">
        <img src="<?php echo BASE_URL; ?>static/assets/images/banner/testimonial-banner.jpg" class="img-responsive" alt="Neuberg Diagnostics">

      </div>
      <div class="pagetitle-wraper text-white text-center">
        <div class="container">
          <div class="pagetitle">
            Testimonials
          </div>
          <div class="custom-breadcrumb">
            <ul class="list-inline">
              <li>
                <a href="<?php echo BASE_URL; ?>">home</a>
              </li>
              <li>/</li>
              <li>Testimonials</li>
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
		<div class="new-testimonials">
			<div class="container">
				<div class="col-sm-12 testimonials-list">
					<div class="row">
						<div class="col-lg-1 col-md-1 col-sm-2 col-xs-12 t">
							<div class="testimonial-image">
								<span><img src="<?php echo BASE_URL; ?>static/assets/images/user-new.png" class="img-responsive" alt="Neuberg Minerva"></span>
							</div>
						</div>
						<div class="col-lg-11 col-md-11 col-sm-10 col-xs-12">
							<div class="testimonial-content">
								<div class="testimonial-name text-pink"><span>Mrs. Rajeswari Ranganathan</span></div>
								<p>"Our heartfelt appreciation to the house visit lab technician for his heartfelt service. He has visited twice to collect the blood sample for my dad to check his Sugar, Cholesterol & Thyroid level. He is very polite, soft spoken & makes the person very comfortable. He is always on time prior to the appointment. He follows proper dress code as prescribed for a lab technician. He wears gloves during the process. Overall his service is outstanding. We really appreciate his true service.Hope Neuberg Ehrlich continues it's excellent service in the coming future."</p>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-12 testimonials-list">
					<div class="row">
						<div class="col-lg-1 col-md-1 col-sm-2 col-xs-12 t">
							<div class="testimonial-image">
								<span><img src="<?php echo BASE_URL; ?>static/assets/images/user-new.png" class="img-responsive" alt="Neuberg Minerva"></span>
							</div>
						</div>
						<div class="col-lg-11 col-md-11 col-sm-10 col-xs-12">
							<div class="testimonial-content">
                                <div class="testimonial-name text-pink"><span>Mr. Ramakrishnan Sridher</span></div>
								<p>"I am for the First Time using Home service from your Lab.The Service rendered by the technician was very nice.He was very courteous and punctual"</p>
							</div>
						</div>
					</div>
				</div>
				<div class="col-sm-12 testimonials-list">
					<div class="row">
						<div class="col-lg-1 col-md-1 col-sm-2 col-xs-12 t">
							<div class="testimonial-image">
								<span><img src="<?php echo BASE_URL; ?>static/assets/images/user-new.png" class="img-responsive" alt="Neuberg Minerva"></span>
							</div>
						</div>
						<div class="col-lg-11 col-md-11 col-sm-10 col-xs-12">
							<div class="testimonial-content">
								<div class="testimonial-name text-pink"><span>Dr. SGD. Gangadaran, (M.D., D.M)</span></div>
								<p>"Today I had a pleasant experience of availing home visit service from your lab.Blood test was done for my 74 year old mother. The technician who visited to take the sample was cordial with my mother, test was done with minimal pain as I was updated about the person visiting at appropriate time. Overall it was a great experience from a reputed lab, thanking you"</p>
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
  