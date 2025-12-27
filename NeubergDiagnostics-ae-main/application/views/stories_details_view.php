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
                    Feature Stories
                    </div>
                    <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li>Feature Stories</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
      <!--media Menu-->
  <?php include('includes/mediatab.php'); ?>
  <!--media Menu -->
    <div class="content-container"> 
        <div class="job_details stories">
            <div class="content_container">
                <div class="container">
                    <div class="job_header">
                        <div class="header_wrap clearfix">
                            <a href="<?php echo BASE_URL; ?>featured_stories" class="btns_backPage"><i class="fa fa-angle-left"></i></a>
                            <div class="job_title title_wrap">
                                <span class="title">   <?php //var_dump($storyDetail);
								 echo $storyDetail[0]['storytitle'];?></span>
                            </div> 
                            <div class="stories_date"><span class="post_date"><?php echo date('d',strtotime($storyDetail[0]['storydate']));?> <?php echo date('M',strtotime($storyDetail[0]['storydate']));?><?php echo date('Y',strtotime($storyDetail[0]['storydate']));?></span></div>
                        </div>
                    </div> 
                        <div class="job_disp">
                            <div class="content_wrapper"> 
                                <?php echo $storyDetail[0]['description'];?>
                            </div>
                        </div>                   
                </div>
            </div>
        </div>
    </div>
    <?php include('includes/footer.php'); ?>
    