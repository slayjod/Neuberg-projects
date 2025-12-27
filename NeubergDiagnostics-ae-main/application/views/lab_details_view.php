<?php include('includes/top.php'); ?>

<body class="page innerPage page-labDetails">

    <?php include('includes/header.php'); ?>

    <section class="banner-section packages_banner packagesDetails_banner">
        <div class="banner-wraper">
            <div class="slider-single">
                <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <a href="<?php echo BASE_URL; ?>find_lab" class="text-dark pagetitle packageDetails_title">
                        <i class="fa fa-angle-left"></i>
                        <span class="backtolist">Back to List</span>
                    </a>
                    
					<!--<div class="homesearch-inner">
                        <?php //include('includes/search_form.php'); ?>
                       
                    </div>-->
                </div>
            </div>
        </div>
    </section>
    <div class="packages_content lab_details">
        <div class="packages_cotent_container">
            <div class="row custom">
                <div class="container">
                   <input type="hidden" name="filter_pagename" value="find_lab" id="filter_pagename" >
                   <input type="hidden" name="filter_location" value="<?php echo base64_encode($_SESSION['location']);?>" id="filter_location">
                    <div class="content_pane">
                        <div class="section_packageDetails">
                            <div class="details_wrapper">
                                <div class="details_container clearfix">
                                    <div class="package_title">
                                        <span class="lab_logo">
                                        <?php if($getLabDetails['logo']!=''){ ?>
                                             
                                    <img src="<?php echo BASE_URL; ?>uploads/locationlogo/large/<?php echo $getLabDetails['logo'];?>" alt="" />
											  <?php	}
											   else if($getLabDetails['location_logo']!=''){ ?>
                                             
                                    <img src="<?php echo BASE_URL; ?>uploads/locationlogo/large/<?php echo $getLabDetails['location_logo'];?>" alt="" />
											  <?php	}
												else{
													?>
									<img src="<?php echo BASE_URL; ?>static/assets/images/labs/logo.jpg" alt="" />
												 <?php 	} ?>
                                          
                                        </span>
                                        <h2 class="title"><?php echo $getLabDetails['labname']?></h2>
                                    </div>
									<!--
                                    <div class="price_tag">
                                        <p class="btns btns-directions">
                                        <?php// if($getLabDetails['googlemap_url']!='') { ?>
                             <a href="<?php //echo $getLabDetails['googlemap_url'];?>" target="_blank"><i class="fa fa-map-marker" aria-hidden="true"></i>
                                            <span class="btns-text">Get Direction</span></a>
                                            <?php// } else{ ?>
                                               <a href="http://maps.google.com/maps?q=loc:<?php//  echo $getLabDetails['latitude'].','.$getLabDetails['longitude'].'('.$getLabDetails['labname'].')'; ?>" target="_blank"><i class="fa fa-map-marker" aria-hidden="true"></i>
                                            <span class="btns-text">Get Direction</span></a>
                                            <?php// }?>
                                       
                                        </p>
                                    </div>
									
									-->
                                </div>
                                <div class="card_details">
                                    <ul class="details clearfix">
                                        <li class="lab_address">
                                            <address>
                                                <span><?php echo $getLabDetails['address']?></span>
                                            </address>
                                        </li>
                                   <?php /*?>     <li class="lab_available" data-avalablity="true">
                                            <div class="wrap">
                                            <?php if($getLabDetails['bookinginfo']=='0'){ ?>
                                            <span>Not Available Today</span>
                                            <?php } else { ?>
                                            <span>Available Today</span>
                                            <?php } ?>
                                            
                                                
                                            </div>
                                        </li><?php */?>
                                        <li class="lab_landmark">
                                            <div class="wrap">
                                                <span><?php echo $getLabDetails['nearby']?></span>
                                            </div>
                                        </li>
                                
                                    </ul>
                                    <ul class="details contact_details text-centerclearfix newwidth">
									 
									
                                        <li class="phone">
                                            <div class="wrap">
                                                <?php if(($getLabDetails['tollfreeno'])== ''){
								                 ?>
												<?php /*?><?php if(isset($getLabDetailsPhone['landline'])){
													$value=strrev($getLabDetailsPhone['landline']);  
                                                 
											         $labphone = strpos($value,"-");
											           $phone = strpos($value,"0");
                                         											
														  if(($labphone == 0) || ($phone == 0) ) 
														  {
															  echo "N/A";
														  }else {
														   ?>
                                                    <a href="javascript:void(0)"><?php echo $getLabDetailsPhone['landline'];?></a>
													   <?php } 
													   }?><?php */?>
                                                       
                                                       <?php  if(isset($getLabDetailsPhone['landline'])&& isset($getLabDetailsMobile['mobile']) ){ ?>
                                                        <span>  <a href="javascript:void(0)"><?php echo $getLabDetailsPhone['landline'];?></a></span>
                                                        <span>    <a href="javascript:void(0)"><?php echo $getLabDetailsMobile['mobile'];?></a></span>
                                                       <?php } else if(isset($getLabDetailsPhone['landline'])){ ?>
														<span>    <a href="javascript:void(0)"><?php echo $getLabDetailsPhone['landline'];?></a></span>
														
                                                      
                                                      <?php /*?><?php if(isset($getLabDetailsMobile['mobile'])){
														  $mobile=strrev($getLabDetailsMobile['mobile']);  
                                                  
											              $labmobile = strpos($mobile,"-");
														  $findzero = strpos($mobile,"0");
											
														  // echo $position;
														  if(($mobile == 0 ) || ($findzero == 0) )
														  {
															  echo "N/A";
														  }else {
														   ?>
                                                    <a href="javascript:void(0)"><?php echo $getLabDetailsMobile['mobile'];?></a>
													   <?php } 
													   }?><?php */?>
                                                       
                                                         <?php } else if(isset($getLabDetailsMobile['mobile'])){ ?>
														<span>   <a href="javascript:void(0)"><?php echo $getLabDetailsMobile['mobile'];?></a></span>
														 <?php  }else{?>
														  <span> N/A</span>
														   <?php } ?>
														   
												<?php }else
												       {
														 echo $getLabDetails['tollfreeno'];
												         }?>
                                                </span>
                                            </div>
                                        </li>
										
													   
										
                                        <li class="email">
                                            <div class="wrap">
                                                <span>
												
												
												<?php if(isset($getLabDetails['email'])){
											//$position = stripos($getLabDetails['email'],'-');
														   
														  if(($getLabDetails['email'])== ('-')) 
														  {
															  echo "N/A";
														  }else {
														   ?>
                                                   <?php echo $getLabDetails['email'];?>
													   <?php } 
													   }?>
												</span>
                                            </div>
                                        </li>
										
										
									
                                        <li class="person">
                                            <div class="wrap">
                                                <span class="title">Contact Person</span>
                                           <!--     <span><?php echo $getLabDetails['contactperson']?></span> -->
												<span>
												<?php if(isset($getLabDetails['contactperson'])){
										//	$position = stripos($getLabDetails['contactperson'],'-');
														   
														  														                                           if(($getLabDetails['contactperson'])== ('-')) 
														  {
															  echo "N/A";
														  }else {
														   ?>
                                                   <?php echo $getLabDetails['contactperson'];?>
													   <?php } 
													   }?>
												</span>
                                            </div>
                                        </li>
										
										
                                    </ul>
                                </div>
								<?php if(($getLabDetails['embedmap_url'])!= ''){
								?>
								<div class="card_details">
								 <ul class="details clearfix">
								 <iframe src="<?php echo $getLabDetails['embedmap_url']; ?>" width="100%" height="300" frameborder="0" style="border:0" allowfullscreen></iframe> 
							
								 </ul>
								</div>
								<?php 
								} ?>

                              
                                <div class="lab_discriptions">
                                    <div class="discription_wrapper">
                                        <ul id="tabs-swipe-demo" class="tabs">
                                            <li class="tab col s6">
                                                <a href="#swipe-1">Facilities</a>
                                            </li>
                                            <li class="tab col s6">
                                                <a href="#swipe-2">Work hours</a>
                                            </li>
                                        <?php /*?>    <li class="tab col s4">
                                                <a href="#swipe-3">Speciality</a>
                                            </li>
                                            <li class="tab col s4">
                                                <a href="#swipe-4">Department</a>
                                            </li><?php */?>
                                        </ul>
                                        <div id="swipe-1" class="col s12 test_list">
                                            <div class="conten_container clearfix">
                                                <?php echo $getLabDetails['facilities'];   ?>
                                                <br/>
                                            </div>
                                        </div>
                                        <div id="swipe-2" class="col s12 about_lab">
                                            <div class="conten_container clearfix">
                                               
                                                
                                                
                                                <?php if($getLabDetailsTiming){ 
												?>
                                                <h5>Timing :</h5>
                                                 <ul class="content_list">
                                                <?php
												
												foreach($getLabDetailsTiming as $timing){ ?>
                                                 <li><?php echo $timing['timing']; ?> - <?php echo $timing['weeks'] ?></li>
                                                <?php
                                                }
													
													?>
											<?php	}?>
                                                 
                                                </ul>
                                             
                                            </div>
                                        </div>
                                        <?php /*?><div id="swipe-3" class="col s12 lab_spl">
                                            <div class="conten_container clearfix">
                                                <ul class="content_list">
                                     
                                                   <?php echo $getLabDetailsSpeciality['disp_specialty'];   ?>
                                                </ul>
                                       
                                            </div>
                                        </div>
                                        <div id="swipe-4" class="col s12 departments">
                                            <div class="conten_container clearfix">
                                                <ul class="content_list">
                                                 <?php echo $getLabDetailsDepartment['desg'];   ?>
                                                </ul>
                                              
                                            </div>
                                        </div><?php */?>
                                    </div>
                                </div>
                            </div>
                            <div class="paginations packages_paginations">
                                <div class="pagination_wrapper clearfix">
                                    <div class="custom_breadcrumb container">
                                        <span class="link home">Home</span>
                                        <span class="link parents">Lab</span>
                                        <span class="link page"><?php echo $getLabDetails['labname']?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="right_pane">
                        <?php include('includes/right_sidebar.php'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php include('includes/footer.php'); ?>