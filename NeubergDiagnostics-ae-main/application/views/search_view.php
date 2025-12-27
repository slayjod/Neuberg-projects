<?php include('includes/top.php'); ?>

<body class="page innerPage search-page">

    <?php include('includes/header.php'); ?>

    <section class="banner-section packages_banner">
        <div class="banner-wraper">
            <div class="slider-single">
                <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <div class="text-dark pagetitle">
                        <i class="fa fa-angle-left"></i>
                        <span>Search 
                            <?php echo $_SESSION['menu_disp']; ?>
                        </span>
                    </div>
                    <div class="homesearch-inner">
                     <?php // include('includes/search_form.php'); ?>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="packages_content ">
        <div class="packages_filters">
            <div class="container">
                <div class="filter_wrapper">
                <div class="medium-title">
					Search Result For : <?php echo $getSearch['seach_key']; ?> <?php if( $getSearch['totcount']> 0) { echo '('. $getSearch['totcount'].')'; } else{ echo 'No Result Found!';}?>
                </div>
                </div>
            </div>
        </div>
        <div class="packages_cotent_container">
            <div class="row custom">
                <div class="container">
					<div class="">
                    
                    <?php if( $getSearch['packagecount']> 0) {?>
                    
                  
					<div class="searchpack-wraper">
              <?php /*?>     <div class="search-title">Health Packages (<?php echo $getSearch['packagecount'];?>)</div><?php */?>
                   <div class="search-title">Health Packages </div>
				   <div class="productcontent">
                   
                   
                   <?php 
				      $i=1;
					  foreach($getSearch['package'] as $package) { ?> 
                      
                          <?php 
		 
		 
			  $img='';
			  if($package['banner_photo']!=''){
				  
				$img= BASE_URL.'uploads/packagebannerimage/'.$package['banner_photo'];
				  }else{
					 $img=  BASE_URL.'static/assets/images/packages/packages.jpg';
					  }
              ?>
              <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
				   <div class="packages_card" data-cardimg="<?php echo $img; ?>">
                                    <div class="packages_card_wrapper">
                                      <div>
                                            <div class="card_title package_bg bg_color<?php echo $i; ?>" style="background-image: url('<?php echo $img; ?>');">
                                                <h2 class="title"><span> <?php echo $package['packagetitle'];?></span></h2>
                                            </div>
                                            <div class="card_details">
                                           <p>    <?php 
			//   if(strlen(strip_tags($package['aboutpackages'])) > 90){ $desp= substr(strip_tags($package['aboutpackages']),0,90).'...';}else{$desp= $package['aboutpackages'];}
			   $desp= $package['aboutpackages'];
			   
			   echo $desp;
			  ?> </p>
               <?php if($package['price']!='' && $package['price']>0){ ?>
              <p class="price_details "><span><img src="<?php echo BASE_URL?>static/assets/images/rich.png" alt=""></span>Price: <?php echo $getCurrencyFormat['currency_format'].' '.$package['price'];?></p>     
              <?php } ?>
                                            </div>
                                        </div>
                                        <div class="price_tag clearfix">
                                         
                                            <p class="btns btns_add" onClick="return addtocartajax('<?php echo base64_encode(trim($getPackageDetails['pmid']));?>','<?php echo package; ?>')"> <span><?php echo $package['cart_title']; ?></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                               
                            <?php $i++;
							 if($i>9){
								$i=1;
								} } ?>    
								</div>
								</div>
                                
                                </div>
                                <?php } ?>
                                
                                       
                    <?php if( $getSearch['testcount']> 0) {?>
								<div class="searchpack-wraper">
								   <div class="search-title">Tests</div>
								   <div class="productcontent"> 
                                   
                                    <?php 
							$j =1;
							foreach($getSearch['test'] as $test)  { 
							$title= $test['testtitle'];
				  $method= $test['method'];
							
							/*  if(strlen(strip_tags($test['testtitle'])) > 30){ $title= substr(strip_tags($test['testtitle']),0,30).'...';}else{$title= $test['testtitle'];}
							   if(strlen(strip_tags($test['method'])) > 30){ $method= substr(strip_tags($test['method']),0,30).'...';}else{$method= $test['method'];}*/
							   ?>
                            
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <div class="packages_card " data-cardimg="<?php echo BASE_URL; ?>static/assets/images/packages/packages.jpg">
                                    <div class="packages_card_wrapper">
                                       
                                            <div class="card_title package_bg bg_color<?php echo $j;?>" style="background-image: url('<?php echo BASE_URL; ?>static/assets/images/packages/packages.jpg');">
                                                <h2 class="title"><span><?php echo utf8_encode($title);?></span></h2>
                                            </div>
                                            <div class="card_details">
                                                <ul class="details">
                                                
                                                   
                                                    <li class="parameters">
                                                        <div class="wrap"><span>NAL Code: <?php echo $test['nal_code']?></span></div>
                                                    </li>
                                                    
													<li class="parameters">
                                                        <div class="wrap"><span>Menthodolgy: <?php echo utf8_encode($test['method'])?></span></div>
                                                    </li>
                                                    <li class="sample_time">
                                                        <div class="wrap"><span>TAT: <?php echo $test['tat']?></span></div>
                                                    </li>
                                                    
                                                  
                                                </ul>
                                                 <?php if($test['price']!='' && $test['price']>0){ ?>
              <p class="price_details "><span><img src="<?php echo BASE_URL?>static/assets/images/rich.png" alt=""></span>Price: <?php echo $getCurrencyFormat['currency_format'].' '.$test['price'];?></p>     
              <?php } ?>
                                            </div>
                                      
                                        <div class="price_tag clearfix">
                                           <?php /*?> <p class="btns btns_price">
                                                <i class="fa fa-inr" aria-hidden="true"></i>
                                                <span>52,000</span>
                                            </p><?php */?>
                                            <p class="btns btns_add">
                                                 <a onClick="return addtocartajax('<?php echo base64_encode(trim($test['tmid']));?>','<?php echo test; ?>')" href="javascript:void(0)" class="cart-btn"><span><?php echo $test['cart_title']; ?></span></a>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                </div>
                                
                                <?php
								$j++;
							 if($j>9){
								$j=1;
								}
								
								 } ?>
                                
                            
								</div>
								</div>
                                <?php } ?>
                                
                                    <?php if( $getSearch['labcount']> 0) {?>
								<div class="searchpack-wraper">
								   <div class="search-title">Labs</div>
								   <div class="productcontent"> 
							
                                 
                                 <?php
							foreach($getSearch['labs'] as $lab)  {
								
								if($lab['bookinginfo']=='0'){
                                          $avb ='Not Available Today';
                                         } else {
											  $avb ='Available Today';
                                            } 
											 ?>
                                             	 <div class="packages_card search_labpage">
                                    <div class="packages_card_wrapper">
                                      
                                        <a href="<?php echo BASE_URL; ?>lab_details/<?php echo $lab['city_slug'].'/'.$lab['labslug'];?>">
                                            <div class="card_title">
                                                <span class="title lab_logo">
                                                 <?php if($lab['logo']!=''){ ?>
                                             
                                    <img src="<?php echo BASE_URL; ?>uploads/locationlogo/large/<?php echo $lab['logo'];?>" alt="" />
											  <?php	}
											   else if($lab['location_logo']!=''){ ?>
                                             
                                    <img src="<?php echo BASE_URL; ?>uploads/locationlogo/large/<?php echo $lab['location_logo'];?>" alt="" />
											  <?php	}
												else{
													?>
									<img src="<?php echo BASE_URL; ?>static/assets/images/labs/logo.jpg" alt="" />
												 <?php 	} ?>
                                                 
                                                    
                                                </span>
                                            </div>
                                            <div class="card_details">
                                                <p class="lab_title">
                                                    <span class="lab_name"><?php echo $lab['labname'];?></span>
                                                    <span class="lab_venue"><?php echo $lab['areaname'].','.$lab['cityname'].'.';?></span>
                                                </p>
                                               
                                                <?php if($lab['nearby']!='-'&& $lab['nearby']!=''){ ?>
                                                 <ul class="details">
                                                    <li class="sample_time lanmark">
                                                        <div class="wrap"><span><?php echo $lab['nearby'];?></span></div>
                                                    </li>
                                                         </ul>
                                                    <?php }?>
                                                
                                           
                                            </div>
                                        </a>
                                        <div class="price_tag clearfix">
                                            <p class="btns btns-directions">
                                            <?php 
												if($lab['googlemap_url']!='') {?>
                                            <a href="<?php echo $lab['googlemap_url']; ?>" target="_blank">
                                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                                <span class="btns-text">Get Direction</span>
												</a>
										<?php	} else { ?>
                                       
											<a href="http://maps.google.com/maps?q=loc:<?php echo $lab['latitude'].','.$lab['longitude'].'('.$lab['labname'].')'; ?>" target="_blank">
                                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                                <span class="btns-text">Get Direction</span>
												</a>	
											<?php	}
												?>
                                                
                                            </p>
                                        </div>
                                    </div>
                                    
                                        </div>
                                     <?php
							
								 } ?>
                                
                            
								</div>
								</div>
                                
                                <?php } ?>
								</div>
								
                   
                </div>
            </div>
        </div>
    </div>
<?php include('includes/footer.php'); ?>
	
    