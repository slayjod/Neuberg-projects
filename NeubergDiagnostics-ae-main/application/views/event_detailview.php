<?php include('includes/top.php'); ?>

<body class="innerPage page_storiesDetails">
    <?php include('includes/header.php'); ?>
    <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <img src="<?php echo BASE_URL; ?>static/assets/images/banner/featured-stories.jpg" class="img-responsive" alt="Neuberg Diagnostics">

            </div>
            <div class="pagetitle-wraper text-white text-center">
                <div class="container">
                    <div class="pagetitle">
                        News Events
                    </div>
                    <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li>News Events</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
   <!--media Menu-->
  <?php // include('includes/mediatab.php'); ?>
  <!--media Menu -->
    <div class="content-container"> 
        <div class="job_details stories">
            <div class="content_container">
                <div class="container">
                    <div class="job_header">
                        <div class="header_wrap clearfix">
                            <a href="<?php echo BASE_URL; ?>events/" class="btns_backPage"><i class="fa fa-angle-left"></i></a>
                            <div class="job_title title_wrap">
                                <span class="title"> <?php echo $newsDetail[0]['eventtitle'];?></span>
                            </div> 
                            <div class="stories_date"><span class="post_date"><?php echo date('d - F - Y',strtotime($newsDetail[0]['startson']));?> </span></div>
                        </div>
                    </div> 
                        <div class="job_disp">
                            <div class="content_wrapper"> 
                                <p><br></p><div class="job_disp">
                            <div class="content_wrapper"> 
                              <p><?php echo $newsDetail[0]['description'];?></p>
                              
                              <?php if($newsImg[0]['imgname'] != '' || $newsDetail[0]['eventvideourl'] != ''){?>
				<div id="news-detail-slider" class="news-detail-slider">
                <?php 
				
				foreach($newsImg as $newsImgval){
					if($newsImgval['imgname'] != ''){?>
					<div class="item">
						<img src="<?php echo img_base_url; ?>events/large/<?php echo $newsImgval['imgname'];?>" alt="<?php echo $newsDetail[0]['eventcode'];?>" class="img-responsive">
					</div>
                  <?php }}?> 
                  
                  <?php if($newsDetail[0]['eventvideourl'] != ''){?>
	                  <div class="item">
    		              <a class="owl-video" href="<?php echo $newsDetail[0]['eventvideourl'];?>"></a>
            	      </div>
                  <?php }?>
                  
				</div>
				<?php }?>
                            </div>
                             <?php if($newsDetail[0]['eventurl'] != ''){?> 
                  <h1> <a href="<?php echo $newsDetail[0]['eventurl'];?>" target="_blank">Visit Site</a></h1>
                  <?php }?>
                        </div><p><br></p>                            </div>
                        </div>                   
                </div>
            </div>
        </div>
    </div>
    <?php include('includes/footer.php'); ?>
	<script>
		$('.news-detail-slider').owlCarousel( {
			autoplay: 1600, 
			items: 1, 
			loop: $('.news-detail-slider').children().length>1?true: false, 
			dots: false, 
			smartSpeed: 1800, 
			margin: 0, 
			nav: true, 
			navText: ["<i class='fa fa-angle-left'></i>", "<i class='fa fa-angle-right'></i>"]
}

);
	</script>


