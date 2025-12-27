<?php include('includes/top.php'); ?>

<body class="page innerPage page-packageDetails">

<?php include('includes/header.php'); ?>

    <section class="banner-section packages_banner packagesDetails_banner" >
        <div class="banner-wraper">
            <div class="slider-single">
                <?php /*?> <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  <?php */?>
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <a href="<?php echo BASE_URL; ?>packages" class="text-dark pagetitle packageDetails_title">
                        <i class="fa fa-angle-left"></i>
                        <span class="backtolist">Back to List</span>
                    </a>
                    <div class="homesearch-inner">
                        <span class="brandicon">
                         <?php if($getLocationImage['location_logo']!=''){ ?>
                                             
                         <img src="<?php echo BASE_URL; ?>uploads/locationlogo/large/<?php echo $getLocationImage['location_logo'];?>" alt="" />
											  <?php	} ?>
				
					   </span>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php 
		 
		 
			  $img='';
			  if($getPackageDetails['banner_photo']!=''){
				  
				$img= BASE_URL.'uploads/packagebannerimage/'.$getPackageDetails['banner_photo'];
				  }else{
					 $img=  BASE_URL.'static/assets/images/packages/packages.jpg';
					  }
              
              ?>
    <div class="packages_content">
        <div class="packages_cotent_container">
            <div class="row custom">
                <div class="container">
                 <input type="hidden" name="filter_pagename" value="packages" id="filter_pagename" >
                 <input type="hidden"  name="filter_location" id="filter_location" value="<?php echo $_SESSION['location'];?>" />
                    <div class="content_pane">
                        <div class="section_packageDetails">
                            <div class="details_wrapper ">
                                <div class="details_container package_bg bg_color1 custum-background clearfix" data-color="bg_color1" data-image="<?php echo $img; ?>">
                                    <div class="package_title">
                                        <h2 class="title"><?php echo $getPackageDetails['packagetitle'];?></h2>
                                    </div>
                                    <div class="price_tag">
                                        <div class="price_wrapper clearfix">
                                         <!--   <p class="btns btns_price">
                                                <i class="fa fa-inr" aria-hidden="true"></i>
                                                <span>52,000</span>
                                            </p>-->
                                   <div class="bottom">
                                            
                                            <p class="btns btns_add"> 
                                            
                                                <a onClick="return addtocartajax('<?php echo base64_encode(trim($getPackageDetails['pmid']));?>','<?php echo package; ?>')" href="javascript:void(0)" class="cart-btn"><span><?php echo $getPackageDetails['cart_title']; ?></span></a>
                                            </p>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="packages_detailed_content">
                                    <div class="detailed_wrapper">
                                        <div class="about_package clearfix">
                                            <div class="about_content">
                                                <h2 class="title">About Package</h2>
                                                <div class="content-container">
                                                    <p><?php echo $getPackageDetails['aboutpackages'];?></p>
                                                </div>
                                            </div>
                                            <?php if($getPackageDetails['cpdf']!='') { ?> 
                                            <div class="download_report test">
                                                <div class="download_wrapper">
                                                    <a href="<?php echo BASE_URL; ?>uploads/packages/pdf/<?php echo $getPackageDetails['cpdf'];?>" target="_blank">
                                                        <p class="title">Download PDF</p>
                                                        <p class="icon">
                                                            <img src="<?php echo BASE_URL; ?>static/assets/images/icons/icon-pdf.png" alt="" />
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>
                                               <?php } else if($getPackageDetails['pdftitle']!='') { ?> 
                                            <div class="download_report test">
                                                <div class="download_wrapper">
                                                    <a href="<?php echo BASE_URL; ?>uploads/packages/pdf/<?php echo $getPackageDetails['pdftitle'];?>" target="_blank">
                                                        <p class="title">Download PDF</p>
                                                        <p class="icon">
                                                            <img src="<?php echo BASE_URL; ?>static/assets/images/icons/icon-pdf.png" alt="" />
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>
                                            <?php } ?>
                                           
                                            <div class="download_report test">
                                                <div class="download_wrapper">
                                                    <a href="<?php echo BASE_URL; ?>static/pdf/Patients_Manual_Neuberg.pdf" target="_blank">
                                                        <p class="title">Patients Manual PDF</p>
                                                        <p class="icon">
                                                            <img src="<?php echo BASE_URL; ?>static/assets/images/icons/icon-pdf.png" alt="" />
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                           <?php if($getPackageTestDetails) { ?>
                                        <div class="detailed_content_list">
                                            <p class="title">Package Details</p>
                                            <div class="content-container clearfix">
                                           
                                                <ul class="detailed_list">
                                                <?php foreach($getPackageTestDetails as $packageTest){?>
                                            
                                                 <li><?php echo $packageTest['testtitle'];?></li>
                                                     <?php } ?>
                                                </ul>
                                            
                                            </div>
                                              
                                        </div>
                                          <?php } ?>
                                    </div>
                                </div>
                                <div class="details_container bottom clearfix">
                                    <div class="package_title">
                                     <?php if($getPackageDetails['price']!=''){ ?>
                                       <p class="price_details pricelarge"><span><img src="<?php echo BASE_URL?>static/assets/images/rich.png" alt=""></span>Price: <?php echo $getCurrencyFormat['currency_format'].' '.$getPackageDetails['price'];?></p>
                                       <?php } ?>
                                    </div>
                                    <div class="price_tag">
                                        <div class="price_wrapper clearfix">
                                            <!--<p class="btns btns_price">
                                                <i class="fa fa-inr" aria-hidden="true"></i>
                                                <span>52,000</span>
                                            </p> -->
                                            <p class="btns btns_add">
                                                <a onClick="return addtocartajax('<?php echo base64_encode(trim($getPackageDetails['pmid']));?>','<?php echo package; ?>')" href="javascript:void(0)" class="cart-btn"><span><?php echo $getPackageDetails['cart_title']; ?></span></a>
                                                
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if($getPackageList) { ?>
                        <p class="packages_results bottom">Other Packages</p>
                        
                   
                        <div class="packages_list details_packages">
                            <div class="list_wrapper clearfix">
                               <?php 
							   $i=1;
							   foreach($getPackageList as $package){ ?>  
                                <?php 
		 
		 
			  $img='';
			  if($package['banner_photo']!=''){
				  
				$img= BASE_URL.'uploads/packagebannerimage/'.$package['banner_photo'];
				  }else{
					 $img=  BASE_URL.'static/assets/images/packages/packages.jpg';
					  }
              
              ?>     
                            <div class="packages_card" data-cardimg="<?php echo $img;?>">
                                    <div class="packages_card_wrapper">
                                        <a href="<?php echo BASE_URL; ?>packages_details/<?php echo $package['city_slug'].'/'.$package['packageslug'];?>">
                                            <div class="card_title package_bg bg_color<?php echo $i; ?>" style="background-image: url('<?php echo $img; ?>');">
                                                <h2 class="title"><?php  if(strlen(strip_tags($package['packagetitle'])) > 30){ $title= substr(strip_tags($package['packagetitle']),0,30).'...';}else{$title= $package['packagetitle'];}
												echo $title; ?></h2>
                                            </div>
                                            <div class="card_details">
                                              <?php 
			   if(strlen(strip_tags($package['aboutpackages'])) > 100){ $desp= substr(strip_tags($package['aboutpackages']),0,100).'...';}else{$desp= $package['aboutpackages'];}
			   
			   echo $desp;
			  ?>
                 <?php if($package['price']!=''){ ?>
                                            <p class="price_details "><span><img src="<?php echo BASE_URL?>static/assets/images/rich.png" alt=""></span>Price: <?php echo $getCurrencyFormat['currency_format'].' '.$package['price'];?></p>     
                                            <?php } ?>
                                            </div>
                                        </a>
                                        <div class="price_tag clearfix">
                                             
                                            <p class="btns btns_add">
                                                <a onClick="return addtocartajax('<?php echo base64_encode(trim($package['pmid']));?>','<?php echo package; ?>')" href="javascript:void(0)" class="cart-btn"><span><?php echo $package['cart_title']; ?></span></a>
                                            </p>
                                        </div>
                                    </div>
                                </div> 
                                
                                         <?php  $i++;
										 } ?>
                               
                            </div>
                            <div class="paginations packages_paginations">
                                <div class="pagination_wrapper clearfix">
                                    <div class="custom_breadcrumb container">
                                        <span class="link home">Home</span>
                                        <span class="link parents">Health Packages</span>
                                        <span class="link page"><?php echo $getPackageDetails['packagetitle'];?></span>
                                    </div>
                                 
                                </div>
                            </div>
                        </div>
               
                        
                        <?php } ?>
                    </div>
                    <div class="right_pane">
                      <?php include('includes/right_sidebar.php'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php include('includes/footer.php'); ?>
<script>
    	$('.section_packageDetails .details_container.package_bg').each(function () {
		var _this = $(this);
		_this.css({
			"background-image": "url('" + _this.data('image') + "')"
		});
	});

</script>