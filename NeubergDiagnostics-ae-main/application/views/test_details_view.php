<?php include('includes/top.php'); ?>

<body class="page innerPage page-packageDetails">

<?php include('includes/header.php'); ?>

    <section class="banner-section packages_banner packagesDetails_banner">
        <div class="banner-wraper">
            <div class="slider-single">
                <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <a href="<?php echo BASE_URL; ?>test" class="text-dark pagetitle packageDetails_title">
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
    <div class="packages_content">
        <div class="packages_cotent_container">
            <div class="row custom">
                <div class="container">
                   <input type="hidden" name="filter_pagename" value="test" id="filter_pagename" >
                   <input type="hidden" name="filter_location" value="<?php echo base64_encode($_SESSION['location']);?>" id="filter_location">
                    <div class="content_pane">
                        <div class="section_packageDetails test_details">
                            <div class="details_wrapper testcustom-detailwrap">
                                <div class="details_container top clearfix">
                                    <div class="package_title">
                                        <h2 class="title"><?php echo $getPackageDetails['testtitle'];?>
                                        </h2>
                                    </div>
                                    <div class="price_tag">
                                        <div class="price_wrapper text-right clearfix">
                                        <p class="btns btns_add"> 
                                            
                                               <a onClick="return addtocartajax('<?php echo base64_encode(trim($getPackageDetails['tmid']));?>','<?php echo test; ?>')" href="javascript:void(0)" class="cart-btn"><span><?php echo $getPackageDetails['cart_title']; ?></span></a>
                                            </p>
                                            <?php /*?><span class="pricespan-btn">
                                                <i class="fa fa-inr" aria-hidden="true"></i>
                                                <span><?php echo $getPackageDetails['price'];?></span>
                                            </span><?php */?>
                                            
                                            
                                          <?php /*?>  <p class="btnrs btns_rsprices"> 
											
                                                <span>RS. <?php echo $getPackageDetails['price'];?></span>
                                            </p><?php */?>
                                        </div>
                                    </div>
                                </div>
								<!--
                                <div class="card_details">
                                    <ul class="details clearfix">
                                        <li class="fasting">
                                        
                                      
                                        <div class="wrap">
                                        <span>Schedule: <?php //echo $getPackageDetails['shedule'];?></span>
                                           </div>
                                        </li>
                                    <!--    <li class="sample_time"><div class="wrap">
                                         <span>Department: <?php //echo $getPackageDetails['department'];?></span>
                                         </div>
                                            
                                        </li> -->
							 <!--			<li class="sample_time"><div class="wrap">
                                         <span>TAT: <?php //echo $getPackageDetails['tat'];?></span>
                                         </div>
                                            
                                        </li>
                                        <li class="parameters"><div class="wrap">
                                            <span>Method: <?php //echo $getPackageDetails['method'];?></span></div>
                                        </li>
                                        <li class="blood"><div class="wrap">
                                        
                                            <span>Cut-off: <?php //echo $getPackageDetails['cutoff'];?></span></div>
                                        </li>
                  <!--                   <li class="blood"><div class="wrap">
                                        
                                            <span>Specimen: <?php //echo $getPackageDetails['specimen'];?></span></div>
                                        </li>	 -->									
                            <!--         </ul>
                                </div>
                                -->
                                <div class="packages_detailed_content">
                                    <div class="detailed_wrapper">
                                         <!--<div class="about_package clearfix">
                                            <?php /*?><div class="about_content">
                                                <h2 class="title">Test Overview</h2>
                                                <div class="content-container">
                                                    <p><?php echo $getPackageDetails['testoverview'];?></p>
                                                </div>
                                            </div><?php */?>
                                           <div class="download_report">
                                                <div class="download_wrapper">
                                                    <a href="#" target="_blank">
                                                        <p class="title">Report Download</p>
                                                        <p class="icon">
                                                            <img src="<?php //echo BASE_URL; ?>static/assets/images/icons/icon-pdf.png" alt="" />
                                                        </p>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>-->
										<!--
                                           <div class="detailed_content_list">
                                            <p class="title">Department</p>
                                            <div class="content-container clearfix">
                                      
                                                <ul class="content_list">
                                     
                                                   <?php// echo $getTestDepartment['disp_department'];   ?>
                                                </ul>
                                            
                                            </div>
                                        </div>
                                        
                                   -->
								   
                                           <?php /*?>    <div class="detailed_content_list">
                                            <p class="title">Specialty</p>
                                            <div class="content-container clearfix">
                                                <ul class="content_list">
                                     
                                                   <?php echo $getTestSpecialty['disp_specialty'];   ?>
                                                </ul>
                                            
                                            </div>
                                        </div>
                                        
                                   
                                                <div class="detailed_content_list">
                                            <p class="title">Condition</p>
                                            <div class="content-container clearfix">
                                                <ul class="content_list">
                                     
                                                   <?php echo $getTestCondition['disp_conditionname'];   ?>
                                                </ul>
                                            
                                            </div>
                                        </div><?php */?>
                                        
                                        
                                        <div class="detailed_content_list">
                                            <p class="title">Test Details</p>
                                            <div class="content-container clearfix">
                                
                                                <ul class="test_detailed_list testlist-wraper">
                             
                                            <?php /*?>
                                             <?php if($getPackageDetails['pretestinfo']!=''){ ?>
											 <li>
											 <span class="title">Pre Test info</span>
											 <span class="title_desc"><?php echo $getPackageDetails['pretestinfo'];?></span>
											 </li>
											 <?php } ?>
                                              <?php if($getPackageDetails['code']!=''){ ?> 
											  <li>
											  <span class="title">Code</span>
											  <span class="title_desc"><?php echo $getPackageDetails['code'];?></span></li><?php } ?>
                                              <?php if($getPackageDetails['specimen']!=''){ ?>
											  <li><span class="title">Specimen</span>
											  <span class="title_desc"><?php echo $getPackageDetails['specimen'];?></span></li><?php } ?><?php */?>
                                           <?php /*?>    <?php if($getPackageDetails['stabilityroom']!=''){ ?> 
											   <li>
											   <span class="title">Stability Room</span>
											   <span class="title_desc"><?php echo $getPackageDetails['stabilityroom'];?></span></li><?php } ?>
                                                <?php if($getPackageDetails['stabilityrefrigerated']!=''){ ?> 
												<li>
												<span class="title">Stability Refrigerated</span>
												<span class="title_desc"><?php echo $getPackageDetails['stabilityrefrigerated'];?></span></li>
												<?php } ?>
                                               <?php if($getPackageDetails['stabilityfrozen']!=''){ ?> 
											   <li>
											   <span class="title">Stability Frozen</span>
											   <span class="title_desc"><?php echo $getPackageDetails['stabilityfrozen'];?></span>
											   </li><?php } ?><?php */?>
											   <?php if($getPackageDetails['testtitle']!=''){ ?> 
											   <li>
											   <span class="title">Test Name</span>
											   <span class="title_desc"><?php echo $getPackageDetails['testtitle'];?></span>
											   </li><?php } ?>
                                               <?php if($getPackageDetails['testcomponents']!=''){ ?> 
											   <li>
											   <span class="title">Test Components</span>
											   <span class="title_desc"><?php echo $getPackageDetails['testcomponents'];?></span>
											   </li><?php } ?>
											   <?php /*?>
                                               <?php if($getPackageDetails['groups']!=''){ ?>
											   <li>
											   <span class="title">Groups</span>
											   <span class="title_desc"><?php echo $getPackageDetails['groups'];?></span>
											   </li><?php } ?>
											   
                                               <?php if($getPackageDetails['section']!=''){ ?> <li><span class="title">Section</span><span class="title_desc"><?php echo $getPackageDetails['section'];?></span></li><?php } ?>
												<?php if($getPackageDetails['section']!=''){ ?> 
												<li>
												<span class="title">Section</span>
												<span class="title_desc"><?php echo $getPackageDetails['section'];?></span></li>
												<?php } ?>
												<?php if($getPackageDetails['shippingtemp']!=''){ ?> 
												<li><span class="title">Shipping Temp</span>
												<span class="title_desc"><?php echo $getPackageDetails['shippingtemp'];?></span>
												</li><?php } ?><?php */?>
										<?php /*?>	<?php if($getPackageDetails['test_category']!=''){ ?> 
											<li>
											<span class="title">Test category </span>
											<span class="title_desc"><?php echo $getPackageDetails['test_category'];?></span>
											</li><?php } ?>
											<?php if($getPackageDetails['cutoff']!=''){ ?> 
											<li>
											<span class="title">Cut off </span>
											<span class="title_desc"><?php echo $getPackageDetails['cutoff'];?></span>
											</li><?php } ?>
                                          <?php if($getPackageDetails['comments']!=''){ ?> 
										  <li>
										  <span class="title">Comments </span>
										  <span class="title_desc"><?php echo $getPackageDetails['comments'];?></span>
										  </li><?php } ?><?php */?>
                                           <?php if($getPackageDetails['method']!=''){ ?> <li><span class="title">Method </span><span class="title_desc"><?php echo $getPackageDetails['method'];?></span></li><?php } ?>
                                           
                                           <?php /*?>  <?php if($getPackageDetails['nal_code']!=''){ ?> <li><span class="title">NAL Code </span><span class="title_desc"><?php echo $getPackageDetails['nal_code'];?></span></li><?php } ?><?php */?>
                                             
                                               <?php if($getPackageDetails['collection_istruction']!=''){ ?> <li><span class="title">Patient Instuctions </span><span class="title_desc"><?php echo $getPackageDetails['collection_istruction'];?></span></li><?php } ?>
                                               <?php /*?>
                                                <?php if($getPackageDetails['lis_code']!=''){ ?> <li><span class="title">LIS Code </span><span class="title_desc"><?php echo $getPackageDetails['lis_code'];?></span></li><?php } ?>
                                               
                                                 <?php if($getPackageDetails['specimen_type']!=''){ ?> <li><span class="title">Specimen Type </span><span class="title_desc"><?php echo $getPackageDetails['specimen_type'];?></span></li><?php } ?>
                                                         
                                                         
                                             <?php if($getPackageDetails['collection_istruction']!=''){ ?> <li><span class="title">Collection Istruction </span><span class="title_desc"><?php echo $getPackageDetails['collection_istruction'];?></span></li><?php } ?><?php */?>
											 
											 <?php if($getPackageDetails['shedule']!=''){ ?> <li><span class="title">Schedule</span><span class="title_desc"><?php echo $getPackageDetails['shedule'];?></span></li><?php } ?>
                                                  
                                             <?php if($getPackageDetails['tat']!=''){ ?> <li><span class="title">TAT</span><span class="title_desc"><?php echo $getPackageDetails['tat'];?></span></li><?php } ?>
                                         

                                           										
                                             
                                                  <?php /*?><?php if($getPackageDetails['shedule']!=''){ ?> <li><span class="title">Schedule</span><span class="title_desc"><?php echo $getPackageDetails['shedule'];?></span></li><?php } ?><?php */?>
                                                  
                                                   <?php /*?>   <?php if($getPackageDetails['tat']!=''){ ?> <li><span class="title">TAT</span><span class="title_desc"><?php echo $getPackageDetails['tat'];?></span></li><?php } ?>
                                                      <?php */?>
													  <?php /*?>
                                                       <?php if($getPackageDetails['requistions_prerequistites']!=''){ ?> <li><span class="title">Requisition and Clinical Prerequisites </span><span class="title_desc"><?php echo $getPackageDetails['requistions_prerequistites'];?></span></li><?php } ?>
                                                       
                                                       
                                                 <?php if($getPackageDetails['quality_statement']!=''){ ?> <li><span class="title">Accreditation/ Quality Assurance Statement</span><span class="title_desc"><?php echo $getPackageDetails['quality_statement'];?></span></li><?php } ?>
                                                     <?php */?>                                 
                                                 
                                                </ul>
                                             
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="details_container bottom clearfix">
                                    <div class="package_title">
                                    <?php if($getPackageDetails['price']!=''){ ?>
                                       <p class="price_details pricelarge"><span><img src="<?php echo BASE_URL?>static/assets/images/rich.png" alt=""></span>Price: <?php echo $getCurrencyFormat['currency_format'].' '.$getPackageDetails['price'];?></p>   
                                       <?php } ?>
                                        <!-- <h2 class="title">Swasth Plus Basic Health Checkup</h2> -->
                                    </div>
                                    <div class="price_tag">
                                        <div class="price_wrapper clearfix">
                                        
                                            <!--<p class="btns btns_price">
                                                <i class="fa fa-inr" aria-hidden="true"></i>
                                                <span>52,000</span>
                                            </p> -->
                                            <p class="btns btns_add">
                                            
                                                <a onClick="return addtocartajax('<?php echo base64_encode(trim($getPackageDetails['tmid']));?>','<?php echo test; ?>')" href="javascript:void(0)" class="cart-btn"><span><?php echo $getPackageDetails['cart_title']; ?></span></a>
                                                
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php if($getTestList) { ?>
                        <p class="packages_results bottom">Other Tests</p>
                        <div class="packages_list details_packages">
                            <div class="list_wrapper clearfix">
                            
                            <?php 
							$i =1;
							foreach($getTestList as $test)  { 
							 if(strlen(strip_tags($test['testtitle'])) > 30){ $title= substr(strip_tags($test['testtitle']),0,30).'...';}else{$title= $test['testtitle'];}
							  if(strlen(strip_tags($test['method'])) > 30){ $method= substr(strip_tags($test['method']),0,30).'...';}else{$method= $test['method'];}
							 ?>
                 
                
                            <div class="packages_card" data-cardimg="<?php echo BASE_URL; ?>static/assets/images/packages/packages.jpg">
                                    <div class="packages_card_wrapper">
                                        <a href="<?php echo BASE_URL; ?>test_details/<?php echo $test['city_slug'].'/'.$test['testslug'];?>">
                                            <div class="card_title package_bg bg_color<?php echo $i;?>" style="background-image: url('<?php echo BASE_URL; ?>static/assets/images/packages/packages.jpg');">
                                                <h2 class="title"><?php echo $title;?></h2>
                                            </div>
                                            <div class="card_details">
                                                <ul class="details">
                                                 <!--   <li class="fasting">
                                                        <div class="wrap"><span>Department: <?php //echo $test['department']?></span></div>
                                                    </li> -->
													<li class="sample_time">
                                                        <div class="wrap"><span>Test Name: <?php echo $title; ?></span></div>
                                                    </li>
													
													<li class="parameters">
                                                        <div class="wrap"><span>Schedule: <?php echo $test['shedule']; ?></span></div>
                                                    </li>
													
                                                    
                                                    
                                                </ul>
                                                <?php if($test['price']!=''){ ?>
                                                  <p class="price_details "><span><img src="<?php echo BASE_URL?>static/assets/images/rich.png" alt=""></span>Price: <?php echo $getCurrencyFormat['currency_format'].' '.$test['price'];?></p>   
                                                  <?php }?>
                                            </div>
                                        </a>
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
                                
                                <?php $i++; } ?>
                                 
                                
                            </div>
                            <div class="paginations packages_paginations">
                                <div class="pagination_wrapper clearfix">
                                    <div class="custom_breadcrumb container">
                                        <span class="link home">Home</span>
                                        <span class="link parents">Health Test</span>
                                        <span class="link page"><?php echo $getPackageDetails['testtitle'];?></span>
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