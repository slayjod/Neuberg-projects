<?php include('includes/top.php'); ?>
<body class="innerPage page_about">
<?php include('includes/header.php'); ?>
<section class="banner-section">
    <div class="banner-wraper">
      <div class="slider-single">
        <img src="<?php echo BASE_URL; ?>static/assets/images/banner/gallery-bg.jpg" class="img-responsive" alt="Neuberg Diagnostics">

      </div>
      <div class="pagetitle-wraper text-white text-center">
        <div class="container">
          <div class="pagetitle">
            Gallery
          </div>
          <div class="custom-breadcrumb">
            <ul class="list-inline">
              <li>
                <a href="<?php echo BASE_URL; ?>">home</a>
              </li>
              <li>/</li>
              <li>Gallery</li>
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
	<div class="new-gallery">
		<div class="container">
			<div class="col-sm-12 gallery-list">
				<div class="row">
					<div class="col-sm-4">
						<div class="gallery-image">
							<a data-fancybox="gallery" href="<?php echo BASE_URL; ?>static/assets/images/gallery-1.jpg">
								<div class="card_wrapper">
								<div class="vertical-outer">
									<div class="stories_thumb">                                        
											<img src="<?php echo BASE_URL; ?>static/assets/images/gallery-1.jpg" class="img-responsive" alt=""/> 
											<div class="image-icon"><i class="fa fa-search-plus" aria-hidden="true"></i></div>	
									</div>
								</div>
								</div>
							</a>
						</div>
					</div>
					
					<div class="col-sm-4">
						<div class="gallery-image">
							<a data-fancybox="gallery" href="<?php echo BASE_URL; ?>static/assets/images/gallery-2.jpg">
								<div class="card_wrapper">
								<div class="vertical-outer">
									<div class="stories_thumb">                                        
											<img src="<?php echo BASE_URL; ?>static/assets/images/gallery-2.jpg" class="img-responsive" alt=""/> 
											<div class="image-icon"><i class="fa fa-search-plus" aria-hidden="true"></i></div>	
									</div>
								</div>
								</div>
							</a>
						</div>
					</div>
					
					<div class="col-sm-4">
						<div class="gallery-image">
							<a data-fancybox="gallery" href="<?php echo BASE_URL; ?>static/assets/images/gallery-3.jpg">
								<div class="card_wrapper">
								<div class="vertical-outer">
									<div class="stories_thumb">                                        
											<img src="<?php echo BASE_URL; ?>static/assets/images/gallery-3.jpg" class="img-responsive" alt=""/> 
											<div class="image-icon"><i class="fa fa-search-plus" aria-hidden="true"></i></div>	
									</div>
								</div>
								</div>
							</a>
						</div>
					</div>
					
					<div class="col-sm-4">
						<div class="gallery-image">
							<a data-fancybox="gallery" href="<?php echo BASE_URL; ?>static/assets/images/gallery-4.jpg">
								<div class="card_wrapper">
								<div class="vertical-outer">
									<div class="stories_thumb">                                        
											<img src="<?php echo BASE_URL; ?>static/assets/images/gallery-4.jpg" class="img-responsive" alt=""/> 
											<div class="image-icon"><i class="fa fa-search-plus" aria-hidden="true"></i></div>	
									</div>
								</div>
								</div>
							</a>
						</div>
					</div>
					
					<div class="col-sm-4">
						<div class="gallery-image">
							<a data-fancybox="gallery" href="<?php echo BASE_URL; ?>static/assets/images/gallery-5.jpg">
								<div class="card_wrapper">
								<div class="vertical-outer">
									<div class="stories_thumb">                                        
											<img src="<?php echo BASE_URL; ?>static/assets/images/gallery-5.jpg" class="img-responsive" alt=""/> 
											<div class="image-icon"><i class="fa fa-search-plus" aria-hidden="true"></i></div>	
									</div>
								</div>
								</div>
							</a>
						</div>
					</div>
					
					<div class="col-sm-4">
						<div class="gallery-image">
							<a data-fancybox="gallery" href="<?php echo BASE_URL; ?>static/assets/images/gallery-6.jpg">
								<div class="card_wrapper">
								<div class="vertical-outer">
									<div class="stories_thumb">                                        
											<img src="<?php echo BASE_URL; ?>static/assets/images/gallery-6.jpg" class="img-responsive" alt=""/> 
											<div class="image-icon"><i class="fa fa-search-plus" aria-hidden="true"></i></div>	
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