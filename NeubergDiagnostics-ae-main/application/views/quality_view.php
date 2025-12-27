<?php include('includes/top.php'); ?>
<body class="innerPage page_about">
<?php include('includes/header.php'); ?>
<section class="banner-section">
    <div class="banner-wraper">
      <div class="slider-single">
        <img src="<?php echo BASE_URL; ?>static/assets/images/banner/quality-bg.jpg" class="img-responsive" alt="Neuberg Diagnostics">

      </div>
      <div class="pagetitle-wraper text-white text-center">
        <div class="container">
          <div class="pagetitle">
            Quality
          </div>
          <div class="custom-breadcrumb">
            <ul class="list-inline">
              <li>
                <a href="<?php echo BASE_URL; ?>">home</a>
              </li>
              <li>/</li>
              <li>Quality</li>
            </ul>
          </div>
        </div>
      </div>
	  <!--About Menu-->
	  <?php include('includes/abouttab.php'); ?>
	  <!--Anbout Menu -->
    </div>
  </section>

	<section>
	<div class="new-quality">
		<div class="container">
			<div class="col-sm-12 quality-text">
				<div class="row">
					<div class="col-sm-7">
						<div class="quality-title-content">
							<p>Neuberg Diagnostics (Middle East) was accredited under ISO 15189-2007 within two years of being commissioned. In continued pursuit of quality and excellence, Neuberg Diagnostics (Middle East) subsequently achieved the ISO 15189-2012 accreditation by Dubai Accreditation Center, a first in this region.</p>
						</div>
						<div class="quality-content">
							<h3>Our Quality Measures Include:</h3>
							<ul>
								<li>Automated platforms with verified and validated methods as per Clinical Laboratory Standards Institute.</li>
								<li>Internal quality processes in alignment to international standards.</li>
								<li>External quality assurance through several programmes, including EQAS and RIQAS.</li>
								<li>Bar coding and multi-level sample identification systems for ensuring patient safety goals.</li>
								<li>Interface of laboratory instruments with Laboratory information systems and direct ‘sample to result’ flow with minimal human intervention.</li>
								<li>Online reporting to transmit results to relevant physicians or clinicians.</li>
								<li>Automated and traceable logistics information through usage of sophisticated technology.</li>
							</ul>
						</div>
					</div>
					<div class="col-sm-5">
						<div class="quality-image">
							<a data-fancybox="gallery" href="<?php echo BASE_URL; ?>static/assets/images/iso-certificate.jpg">
								<div class="card_wrapper">
								<div class="vertical-outer">
									<div class="stories_thumb">                                        
											<img src="<?php echo BASE_URL; ?>static/assets/images/iso-certificate.jpg" class="img-responsive" alt=""/>     
									</div>
								</div>
								</div>
							</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
  </section>


  
  
  
  
  
  
   
  
<?php include('includes/footer.php'); ?>
<script>

	$(document).ready(function(){
		console.log("ready");
		$('.teamscrollcontent').mCustomScrollbar({
			theme:"light"
		});
		
		
		
		$(".team-trigger").click(function(){
			console.log("team clicked");
			var currentId = $(this).attr("dataId");
			console.log("modal"+currentId);
			$("#modal"+currentId).fadeIn(800);
		});
		$(".modal-close").click(function(){
			$(".custom-modal").fadeOut(800);
		});
		
	});

</script>