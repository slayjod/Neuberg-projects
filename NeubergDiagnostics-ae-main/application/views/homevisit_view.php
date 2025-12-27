<?php include('includes/top.php'); ?>


<body class="page innerPage page-mycart homevisit-page">

    <?php include('includes/header.php'); ?>

    <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <picture>
                            <source media="(min-width: 768px)" srcset="<?php echo BASE_URL; ?>static/assets/images/homevist-lg.jpg">
                            <img src="<?php echo BASE_URL; ?>static/assets/images/homevist-sm.jpg"  class="img-responsive"							alt="" >
                        </picture>
						<div class="banntxt homevisit-bannertop">
            <div class="comtiwrap">
              <div class="commontitle">
                <h2>Introducing health check-up at your convenience</h2>
              </div>
            </div>
            <div>
              <p>Home or work: Sample collection wherever you are. </p>
            </div>
          </div>
            </div>
          
        </div>
    </section>
	
	 <section class="worksecheadwrap">
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <div class="comtiwrap">
            <div class="commontitle">
              <h2>How<br>it works</h2>
            </div>
          </div>
        </div>
      </div>
      <div class="row workbdr">
        <div class="col-md-3 col-sm-3 ">
          <div class="workhed">
            <div class="worksecwrap">
              <div class="workclrsec">
                <div class="workimg">
                  <img src="<?php echo BASE_URL; ?>static/assets/images/work-1.png" class="img-responsive">
                </div>
              </div>
            </div>
            <div class="workcap">
              <p>Share your<br>details with us</p>
            </div>
          </div>          
        </div>
        <div class="col-md-3 col-sm-3 ">
          <div class="workhed">
            <div class="worksecwrap">
              <div class="workclrsec">
                <div class="workimg">
                  <img src="<?php echo BASE_URL; ?>static/assets/images/work-2.png" class="img-responsive">
                </div>
              </div>
            </div>
            <div class="workcap">
              <p>Schedule the test at your home/office</p>
            </div>
          </div>          
        </div>
        <div class="col-md-3 col-sm-3 ">
          <div class="workhed">
            <div class="worksecwrap">
              <div class="workclrsec">
                <div class="workimg">
                  <img src="<?php echo BASE_URL; ?>static/assets/images/work-3.png" class="img-responsive">
                </div>
              </div>
            </div>
            <div class="workcap">
              <p>Our represntative would visit your home/office</p>
            </div>
          </div>          
        </div>
        <div class="col-md-3 col-sm-3 ">
          <div class="workhed">
            <div class="worksecwrap">
              <div class="workclrsec">
                <div class="workimg">
                  <img src="<?php echo BASE_URL; ?>static/assets/images/work-4.png" class="img-responsive">
                </div>
              </div>
            </div>
            <div class="workcap">
              <p>Get your reports online</p>
            </div>
          </div>          
        </div>
      </div>
    </div>
  </section>
  
  <section class="why2sec">
    <div class="container">
      <div class="row">
        <div class="col-md-5 col-sm-6 col-xs-12">
          <div class="comtiwrap">
            <div class="commontitle">
              <h2>Why<br>Neuberg diagnostics?</h2>
            </div>
          </div>
          <div class="whyiconwrap">
            <ul class="why2ul">
              <li>
                <div class="why2bdrwrp">
                  <div class="why2bdr">
                    <div class="why2img">
                      <img src="<?php echo BASE_URL; ?>static/assets/images/why-1.png" class="img-responsive">
                    </div>
                  </div>  
                  <div class="whycap">
                    <p>5000+ Tests</p>
                  </div>                
                </div>
              </li>
              <li>
                <div class="why2bdrwrp">
                  <div class="why2bdr">
                    <div class="why2img">
                      <img src="<?php echo BASE_URL; ?>static/assets/images/why-2.png" class="img-responsive">
                    </div>
                  </div>  
                  <div class="whycap">
                    <p>200 years of combined experience</p>
                  </div>                
                </div>
              </li>
              <li>
                <div class="why2bdrwrp">
                  <div class="why2bdr">
                    <div class="why2img">
                      <img src="<?php echo BASE_URL; ?>static/assets/images/why-3.png" class="img-responsive">
                    </div>
                  </div>  
                  <div class="whycap">
                    <p>Online Reports</p>
                  </div>                
                </div>
              </li>
              <li>
                <div class="why2bdrwrp">
                  <div class="why2bdr">
                    <div class="why2img">
                      <img src="<?php echo BASE_URL; ?>static/assets/images/why-4.png" class="img-responsive">
                    </div>
                  </div>  
                  <div class="whycap">
                    <p>Home/Office<br>Visits</p>
                  </div>                
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-md-7 col-sm-6 col-xs-12">
          <div class="whycontsecwrp">
            <div class="whycontcap">
              <p>The best-in-class laboratories from across India, UAE & South Africa have united under the banner of Neuberg Diagnostics to bring the latest technology and techniques within the reach of developing countries. </p>
              <p>We strongly promote wellness and early diagnosis with most advanced technologies while ensuring ethical principles & tender loving care. </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
    
    <?php // var_dump($getcartpackage);?>

    <div class="myCart_contents mycartcustom">
        <div class="cart_wrapper">
            <div class="container">
                <div class="content-container">
                    <div class="cart_container">
                    
                                
                                <p class="section_title">Package / Test Details</p>
                                <div class="details_container">
                          
                                           <form class="confirm_book" action="#" method="post" name="confirm_book"  id="jvalidate" >
                                            <input  type="hidden" id="location" name="location"   value="<?php echo $_SESSION['location'];?>" />
                                        <div class="form_wrapper">
                                        
                                        
                                    
                    
                                
                                  <div class="row">
                                  <div class="row">
                                            
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
											<div class="custom-label">Select Package</div>
                                                <div class="input-wrap">
                                                   
                                              <?php /*?>   <input type="text" class="form-control " name="filter_search_package" id="filter_search_package" placeholder="Package Name"><?php */?><select class='form-control ' id='my_package' name='my_package' onChange="add_package();">
															<option value='' data-hidden='true' disabled selected hidden>Select Package(s)</option>
															<?php echo $package_list; ?>
														</select>
                                                        
                                                </div>
                                            </div>
                                            
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
												<div class="custom-label">Search by Test Title</div>
                                                <div class="input-wrap">
                                                
                                                 <input type="text" class="form-control" name="filter_search" id="filter_search" placeholder="Search by Test Title">
                                               <?php /*?>  <select class='input-fields select2 ' id='selectedtest' name='selectedtest[]' multiple >
                    
								</select><?php */?>
                                                
                                                </div>
                                            </div>
                                            </div>
                                            </div>
                                    
									<?php /*?><div class="row">
										<div class="row">									  
											<div class="form-fields col-md-6 col-sm-6 col-xs-12">
												<div class="custom-label">Search by Package</div>
													<div class="input-wrap">
														<select class='form-control select2' id='package' name='package' multiple >
															<!--<option value='' data-hidden='true' disabled selected hidden>Select Package(s)</option>-->
															<?php echo $package_list; ?>
														</select>
													</div>
											</div>
											<div class="form-fields col-md-6 col-sm-6 col-xs-12">
												<div class="custom-label">Search by Package</div>
													<div class="input-wrap">
														<select class='form-control ' id='my_package' name='my_package' onChange="add_package();">
															<option value='' data-hidden='true' disabled selected hidden>Select Package(s)</option>
															<?php echo $package_list; ?>
														</select>
													</div>
											</div>
                                        </div>
									</div><?php */?>
								
                                             <div class="row customadd-list add_pack" id="cart_items_home_visit">
                                             
                                             </div>
                                             
                                            <div class="row">
                                              <p class="section_title">Patient Details</p>
                                            <div class="row">
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input class="input-fields jsrequired" type="text" id="fname" name="fname" placeholder="First Name"  value="<?php echo $getProfile['firstname'];?>" tabindex="1" />
                                                </div>
                                            </div>
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input class="input-fields jsrequired" type="text" id="lname" name="lname" placeholder="Last Name"  value="<?php echo $getProfile['lastname'];?>" tabindex="2" />
                                                </div>
                                            </div>
                                            </div>
                                            <div class="row">
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input class="input-fields jsrequired" type="email" id="email" name="email" placeholder="Email"  value="<?php echo $getProfile['emailid'];?>" tabindex="3"/>
                                                </div>
                                            </div>
											  <div class="form-fields col-md-6 col-sm-6 col-xs-12 p-t-8">
												<div class="row">
												<div class="col-lg-2 col-md-2 col-sm-3 col-xs-12">
                                                <label class="booking-value">Gender</label>
												</div>
                                                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                <div class="input-groups">
                                                    <div class="input-wrap">
                                                        <input class="input-fields jsrequired for_male" type="radio"  name="gender" value="1" <?php if($getProfile['gender']=='1'){ echo 'checked=checked'; }?>   tabindex="4" >
                                                        <span>Male</span>
                                                        </input>
                                                    </div>
                                                    <div class="input-wrap">
                                                        <input class="input-fields for_female" type="radio"  name="gender" value="2" <?php if($getProfile['gender']==2){ echo 'checked=checked'; }?>  >
                                                        <span>Female</span>
                                                        </input>
                                                    </div>
                                                </div>
                                                </div>
                                                </div>
                                          
                                             
                                            </div>
                                            </div>
                                            <div class="row">
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input type="text" class="input-fields jsrequired"  onKeyPress="return isNumber(event)" maxlength="10" minlength="10"  id="phone" name="phone" placeholder="Phone Number"  value="<?php echo $getProfile['mobileno'];?>" tabindex="5"> 
                                                 
                                                </div>
                                            </div>
                                          
                                            <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                                <div class="input-wrap">
                                                    <input class="input-fields datepicker_dob jsrequired" type="text" id="dob" name="dob" placeholder="DOB (DD/MM/YYYY)" <?php if(isset($getProfile['dateofbirth'])&&$getProfile['dateofbirth']!='0000-00-00'){echo ' value="'.$dob = date('d-m-Y',strtotime($getProfile['dateofbirth'])).'"'; }?>  tabindex="6" />
                                                </div>
                                            </div>
                                            </div>
                                            <div class="row">
                                            <div class="form-fields col-md-12 col-sm-12 col-xs-12">
                                                <div class="input-wrap">
                                                    <textarea class="input-fields jsrequired" id="address" name="address" placeholder="Address" tabindex="7"><?php echo $getProfile['address']; ?></textarea>
                                                </div>
                                            </div>
                                            
                                           <?php /*?> <div class="form-fields col-md-12 col-sm-12 col-xs-12">
                                                <div class="input-wrap">
                                                    <textarea class="input-fields jsrequired" id="packagedetails" name="packagedetails" placeholder="Package/ Test Details" tabindex="8" ><?php echo $getProfile['packagedetails']; ?></textarea>
                                                </div>
                                            </div><?php */?>
                                            
                                            
                                            <div class="form-fields affordable col-md-12 col-sm-12 col-xs-12 ">
                                                <label class="input-labels">Lab Date / Timing Details</label>
                                                
                                              
           
                                                <div class="input-groups">
                                                    <div class="input-wrap date">
                                                        <input class="input-text datepicker2 jsrequired" placeholder="Select Date" type="text" id="prefered_date1" name="prefered_date" tabindex="9" />
                                                    </div>
                                                    <div class="input-wrap time">
                                                        <select class="input-text select2 jsrequired required" id="prefered_time" name="prefered_time" tabindex="10">
                                                        <option value=''> Select Time</option>
														 <option value='12AM to 2AM'>12AM to 2AM</option>
														<option value='2AM to 4AM'>2AM to 4AM</option>
														<option value='4AM to 6AM'>4AM to 6AM</option>
														<option value='6AM to 8AM'>6AM to 8AM</option>
                                                        <option value='8AM to 10AM'>8AM to 10AM</option>
														<option value='10AM to 12PM'>10AM to 12PM</option>
														<option value='12PM to 2PM'>12PM to 2PM</option>
														<option value='2PM to 4PM'>2PM to 4PM</option>
														<option value='4PM to 6PM'>4PM to 6PM</option>
                                                        <option value='6PM to 8PM'>6PM to 8PM</option>
														<option value='8PM to 10PM'>8PM to 10PM</option>
														 <option value='10PM to 12PM'>10PM to 12PM</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            
                                                </div>
                                                </div>
                                                
                                                
                                            </div>
											<div class="row">
                                            
                                                <?php if($getpaymentURL['merchant_id']!=''){ ?>
                                                
                                                
                                                <div class="row">
                                                        <div class="col-lg-2 col-md-2 col-sm-3 col-xs-12 payment_options">
                                                            <label class="booking-value">Payment Option</label>
                                                        </div>
                                                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                                                            <div class="input-groups">
                                                                <div class="input-wrap">
                                                                    <input class="input-fields jsrequired " type="radio" name="payment_mode" value="1" id="payment_mode1">
                                                                    <span>Online Payment</span>
                                                                    </input>
                                                                </div>
                                                                <div class="input-wrap">
                                                                    <input class="input-fields " type="radio" name="payment_mode" value="2" id="payment_mode2" >
                                                                    <span>Cash on Service</span>
                                                                    </input>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <?php } ?>
                                                    
                                                    <div class="alert_note_msg">
                                        <div class="alert alert-info fade in"><strong><i class="fa fa-info-circle"></i>&nbsp;Note : </strong>Cash on service applicable for all bookings.</div>
                                        </div>
                                        </div>
                                        
                     
                                            
                                            
                                            <div class="form-fields  confirm_booking text-center col-md-12 col-sm-12 col-xs-12">
                            
                                                <p class="btns btns_confirm text-center" id="homevisit_submit">
                                                    <span class="btns-text"   >Finish Booking</span>
                                                </p>
                                            </div>
                                              </form>
                                                 <form method="post" name="redirect"  id="redirect" action="<?php echo $getpaymentURL['redirecturl']; ?>"> 
</form>

                                              <input type="hidden" id="refresh" value="no">
                                        </div>
                                  
                         
                        </div>
                        
                    </div>
                </div>
                <div class="paginations packages_paginations">
                    <div class="pagination_wrapper clearfix">
                        <div class="custom_breadcrumb container">
                            <span class="link home">Home</span>
                            <span class="link page">Home Visit </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	
	<section class="testimonial-section text-center">
    <div class="container">
      <div class="black-title text-pink">
       #CustomerSpeaks
      </div>
      <div class="col-lg-10 col-lg-offset-1">
        <div class="testimonial-slider">
          <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/ehrilch.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
              "Our heartfelt appreciation to the house visit lab technician for his heartfelt service. He has visited twice to collect the blood sample for my dad to check his Sugar, Cholesterol & Thyroid level.  He is very polite, soft spoken & makes the person very comfortable. He is always on time prior to the appointment. He  follows proper dress code as prescribed for a lab technician. He wears gloves during the process. Overall his service is outstanding.  We really appreciate his true service.Hope Neuberg Ehrlich continues it's excellent service in the coming future." 
            </div>
            <div class="testimonial-name text-pink">
              <i class="fa fa-facebook"></i> Mrs. Rajeswari Ranganathan
            </div>
          </div>
          <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/ehrilch.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
              "I am for the First Time using Home service from your Lab.The Service rendered by the technician was very nice.He was very courteous and punctual" 
            </div>
            <div class="testimonial-name text-pink">
              <i class="fa fa-facebook"></i>  Mr. Ramakrishnan Sridher
            </div>
          </div>
          <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/ehrilch.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
              "Today I had a pleasant experience of availing home visit service from your lab.Blood test was done for my 74 year old mother.  The technician who visited to take the sample was cordial with my mother, test was done with minimal pain as  I was updated about the person visiting at appropriate time. Overall it was a great experience from a reputed lab, thanking you" 
            </div>
            <div class="testimonial-name text-pink">
              <i class="fa fa-facebook"></i> Dr. SGD. Gangadaran, (M.D., D.M)
            </div>
          </div>
      <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/anandlab.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
              "Very warm experience. Proactive staff. Very good experience" 
            </div>
            <div class="testimonial-name text-pink">
              Mr. Tridib Swain
            </div>
          </div> 
      <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/anandlab.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
              ADL has created a trust in the doctors and patients alike for high quality and reliability in diagnostics. Keep up the good work. Wishing you all, all the best.
            </div>
            <div class="testimonial-name text-pink">
              Dr. Satyakrishna (General Surgeon)
            </div>
          </div>
      <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/anandlab.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
              "Very Much I Am Impressed At The Entrance. Reception &Amp; Other Staff Gave A Very Good Welcome. At The Time Of Giving Sample- 'The Staff Are Outstanding'. 'Anand Diagnostic Lab' Is Very Clean &Amp; Arrangements Are Excellent.(For Cghs Retired People, Very Good Treatment Is Given).  I Am Very Much Thankful To All The Staff And Doctors. Keep It Up In Future Also, – With Warm Regards"
            </div>
            <div class="testimonial-name text-pink">
              Mrs. Ranjana U. Bansode
            </div>
          </div>
      <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/anandlab.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
              Quality is excellent, reaching reports on promised time sample pick up is good.
            </div>
            <div class="testimonial-name text-pink">
              Nandi Multispecialty Hospital
            </div>
          </div> 
      <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/anandlab.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
              Congratulations to Anand Diagnostic Laboratory as it completes 40 years and marches towards its Golden Jubilee ! In our long association with Anand the attribute which we admire most,is their passion for excellence. This passion is exemplified in a unique focus for quality both in their products as well as service. Patients' convenience and comfort is a priority and no effort is spared in continuously improving their facilities. As a trendsetter in the industry they occupy a unique position with numerable innovations to their credit.<br>
        It has been our privilege to be associated with Anand and we look forward to their continued contribution to the healthcare industry
            </div>
            <div class="testimonial-name text-pink">
              CPC Diagnostics Team
            </div>
          </div>
      <div class="testimonial-single">
      <div>
        <span class="testimage">
        <img src="<?php echo BASE_URL; ?>static/assets/images/brands/anandlab.png" class="img-responsive" alt="Neuberg Diagnostics">
        </span>
      </div>
            <div class="content">
             Its been 8years that i have been working for Anand Diagnostic Laboratory, with great experience. Have been able to develop myself both Personally and Professionally. My director's are always there to encourage and support us . ADL believes in Quality work. We at ADL have opportunity to learn and to improve our skills.The management team is very good in making sure that the suggestions and opinions of employees are included in the improvement of the organisation .ADL is environment surrounded with people<br>
      that are professional, hardworking, dedicated, and extremely friendly at the same time. One can hardly find a place, where you can learn something new every day that will help on a personal and professional level. Blessed to be a member of ADL.
            </div>
            <div class="testimonial-name text-pink">
              Ms. Vanitha R (Corporate Customer Relations)
            </div>
          </div>
        </div>
      </div>
   </div>
  <div class="col-lg-12  col-md-12   col-sm-12  col-xs-12 nopad bottomfixed-link">
    <div class="container">
    <div class="col-lg-12  col-md-12   col-sm-12  col-xs-12 nopad bannerlinks-wraper">
            <div class="bannerlinks text-center">
              <ul class="list-inline">
                <li class="bannerlinks-single">
                  <a href="<?php echo BASE_URL; ?>homehealth" >
                    <span>
                      <img src="<?php echo BASE_URL; ?>static/assets/images/icons/list.png" alt="">
                    </span>
                    <span>Book a Home Visit</span>
                  </a>
                </li>
                <li class="bannerlinks-single">
                  <a href="<?php echo BASE_URL; ?>test">
                    <span>
                      <img src="<?php echo BASE_URL; ?>static/assets/images/icons/labsearch.png" alt="">
                    </span>
                    <span>Book Tests</span>
                  </a>
                </li>
                <li class="bannerlinks-single">
                  <a href="<?php echo BASE_URL; ?>packages">
                    <span>
                      <img src="<?php echo BASE_URL; ?>static/assets/images/icons/package.png" alt="">
                    </span>
                    <span>Book Packages</span>
                  </a>
                </li>
                <li class="bannerlinks-single">
         <a href="<?php echo BASE_URL; ?>downloadreport">                  
                    <span>
                      <img src="<?php echo BASE_URL; ?>static/assets/images/icons/download.png" alt="">
                    </span>
                    <span>Download Report</span>
                  </a>
                </li>
                <li class="bannerlinks-single">
                  <a href="<?php echo BASE_URL; ?>find_lab">
                    <span>
                      <img src="<?php echo BASE_URL; ?>static/assets/images/icons/findlab.png" alt="">
                    </span>
                    <span>Locate a Lab</span>
                  </a>
                </li>

              </ul>
            </div>
          </div>
          </div>
          </div>
  </section>


    <?php include('includes/footer.php'); ?>
	
	
	
     <script>
	
	
	$('body').click( function() {
		$('.ui-autocomplete').hide('');
	});
	
	<!-- autocomplete function - START -->				
	
	$('#homevisit_submit').on('click', function () {

var validator = $("#jvalidate").validate();	
		if ($('#jvalidate').valid()) {

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/saveHomeVisit",
				data: $("#jvalidate").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {
					
					

					//	alert(response);

				/*	if (response.rslt == '1') {
					
						
						window.location.href = "https://neubergdiagnostics.com/thanks/homevisit";
					}*/
					if (response.rslt == 1) {
					
					
					$('#redirect').html(response.data_details);
						//alert(response.data_details);
						
					
						$( "#redirect" ).submit();
						
					
				}
					 else if (response.rslt == 10) {
						
					swal({
							title: "Successfully completed",
							text: "Successfully completed Booking. Cash on service applicable for all bookings.",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
					
						location.reload();
						});
				
					
				}
				else if (response.rslt == 20) {
					swal("Warning!", 'Please Select Test/Package', 'warning');
						unloading();
				}
					
					else{
						swal("Warning!", 'Booking Failed ', 'warning');
							unloading();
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

	});
	
	 $('.datepicker2').pickadate({
	//	min: new Date(),
		min: 1,
// min = new Date.today().addDays(1).toString("dd-mm-yyyy"); 
		selectMonths: true, // Creates a dropdown to control month
		selectYears: 100, // Creates a dropdown of 15 years to control year,
		today: 'Tomorrow',
		clear: 'Clear',
		close: 'Ok',
		beforeShowDay: DisableSpecificDates,

		//format: 'dd - mm - yyyy / dddd',
		format: 'dd/mm/yyyy',
		
		disableWeekends: true,
		closeOnSelect: false, // Close upon selecting a date, 
		onStart: function (e) {
			//$('.datepicker2').val('');
			//$('.datepicker').val(moment(new Date()).format('DD - MM - YYYY / dddd')); 
		},
		onOpen: function (picker) {
			$('#prefered_date_root').appendTo('.myCart_contents'); 
		},
		onClose: function () {
			$('#prefered_date_root').appendTo($('.datepicker2').parent());
			$('.datepicker2').focus();
		} 
		
	});
	
	
	
	
	
	$('#filter_search').autocomplete({

            lookup: function (query, done) {
                //	alert('asd');			
                $.ajax({

                    url: "<?php echo BASE_URL; ?>ajax/autocomplete_testname_for_home_visit",
                    data: 'srch_keyword=' + $('#filter_search').val(),
                    dataType: "json",
                    beforeSend: function (data) {
                      
                      
                    },

                    success: function (data) {
                        //console.log(data);
											
                        done(data);
                     
                        // alert('You selected: ' + data.value + ', ' + data.data);

                        /*	$('#txt_state').removeClass('loc_ac_loader');	
                        	$('#txt_city').val('');*/
                    }

                });
            },
            onSelect: function (suggestion) {
				//alert('You selected: ' + suggestion.value + ', ' + suggestion.data);
				addtocartajaxHomeVisit(suggestion.data,'TEST');
				$('#filter_search').val('');
			
				

				
				},
            minChars: 2,
            showNoSuggestionNotice: true,
            noSuggestionNotice: 'Sorry, no matching data here, Please continue'

        });
		
		
		/*$('#filter_search_package').autocomplete({

            lookup: function (query, done) {
                //	alert('asd');			
                $.ajax({

                    url: "<?php echo BASE_URL; ?>ajax/autocomplete_packagename_for_home_visit",
                    data: 'srch_keyword=' + $('#filter_search_package').val(),
                    dataType: "json",
                    beforeSend: function (data) {
                      
                      
                    },

                    success: function (data) {
                        //console.log(data);
											
                        done(data);
                     
                      
                    }

                });
            },
            onSelect: function (suggestion) {
				//alert('You selected: ' + suggestion.value + ', ' + suggestion.data);
				addtocartajaxHomeVisit(suggestion.data,'PACKAGE');
				$('#filter_search_package').val('');
			
				

				
				},
            minChars: 2,
            showNoSuggestionNotice: true,
            noSuggestionNotice: 'Sorry, no matching data here, Please continue'

        });*/
		
		
		
	
	
	getcart_item_dynamic();
	function getcart_item_dynamic(){
		
		$.ajax({
				url: "<?php echo BASE_URL; ?>ajax/getcart_item_dynamic",
				type: 'POST',
				dataType : 'json',
				data:'location='+$('#location').val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();	
						if(response.rslt=='1'){								
						$("#cart_items_home_visit").html(response.data_details);
						}else{
						$("#cart_items_home_visit").html('');
							}
				
				}
				
			}); 
		
		}
		
		
/*	$("#country").change(function(){
		if($(this).val() !=''){
		   $.ajax({
				url: 'ajax_actions.php',
				type: 'POST',
				dataType : 'json',
				data: 'action=country_state&country='+$(this).val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
						$("#state").html(response.rslt);
					$("#state").select2("val", "");	
				}
				
			});    
		}      
	});	*/
	
	/*check payment Oprions*/

$("#payment_mode1").click(function () {
	    $("#homevisit_submit .btns-text").html("Pay Now");
		 $(".alert_note_msg").hide();
	}
	);
	
	$("#payment_mode2").click(function () {
	 $("#homevisit_submit .btns-text").html("Finish Booking");
			  $(".alert_note_msg").show();
	}
	);
	/*check payment Oprions*/
	
	
	/*Auto Refresh*/
	$(document).ready(function(e) {
	
    var $input = $('#refresh');


					if($input.val() == 'yes'){
						
		
					 
						var base_url = "<?php echo BASE_URL; ?>";
					//	var cur_url = base_url + "myaccount";
					var cur_url = base_url;
					window.location.href = cur_url;
				
						}else{
						$input.val('yes');
						}
					
   // $input.val() == 'yes' ? location.reload(true) : $input.val('yes');
});


  function addtocartajaxHomeVisit(a, ishold) {

		$('.cart-count').show();

		$.ajax({
			url: "<?php echo BASE_URL; ?>ajax/addtocart", // form action url
			type: 'POST', // form submit method get/post
			dataType: 'json', // request type html/json/xml
			data: 'cartpid=' + a + '&ishold=' + ishold,
			beforesend: loading(),
			success: function (data) {
				unloading();
				$('#add_count').html(data.cart);
				var titletext='';
				
				if(ishold=='PACKAGE')
				{
					titletext='Your Package';
				}
				else if(ishold=='TEST'){
					titletext='Your Test';
					}

				var contr = '';
				if (data.rslt == 1) {
					swal({
							title: titletext,
							text: "Successfully added to cart",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
							
							// $('#timerk').load(location.href + ' #timerk');
						//	$('#add_count').html(data.cart);
						//	location.reload();
						});
							getcart_item_dynamic();

					/*var msg ='Your Product is successfully added to cart';
					contr = 'success';*/

				} else if (data.rslt == 2) {
					if (data.usercart > 0) {
					//	var msg = 'Already in your cart.';
					var msg = '';
						
						if(ishold=='PACKAGE')
				{
					msg='Package already in cart.';
				}
				else if(ishold=='TEST'){
					msg='Test already in cart.';
					}
						/*}else{
							var msg ='Already added to another customers cart.';*/
					}
					contr = 'warning';
				} else if (data.rslt == 4) {
					var msg = 'No Value';
					contr = 'failure';
				} else {
					var msg = 'Error in Adding to cart.';
					contr = 'warning';
				}

				if (data.rslt != 1) {
					swal("Cart!", msg, contr);
				}
			}
		});
	} 
	
	
	function removeCartHomeVisit(shopid) {
		swal({
				title: "Are you sure?",
				text: "Do you want to remove?",
				type: "warning",
				showCancelButton: true,
				confirmButtonColor: "#DD6B55",
				confirmButtonText: "Yes, Remove it!",
				closeOnConfirm: true
			},
			function () {
				$.ajax({
					url: "<?php echo BASE_URL; ?>ajax/removecart", // form action url
					type: 'POST', // form submit method get/post
					dataType: 'json', // request type html/json/xml
					data: 'shopid=' + shopid,
					beforeSend: function () {
						loading();
					},
					success: function (data) {
						unloading();

						if (data.cart == 0) {
							//  $('#add_count').html(data.cart);
							/*	$('.cart-count').hide();
								$('.cartpagehide').hide();*/
						} else {
							/*$('.cart-count').show();
					    $('.cartpagehide').show();*/
						}

						swal("Item!", 'Successfully removed from the cart.', 'success');
						getcart_item_dynamic();
					}
				});
			});
	}
	
	/*
	$('#package').on('select2:select', function (e) {
		//alert("Add");
		//var id = $("#package option:checked").val();
		var id = $(this).last("option:selected").val();
		//var name = $("#package option:selected").text();
		var name = $(this).last("option:selected").text();
		alert(id+" - "+name);
	});
	
	$('#package').on('select2:unselect', function (e) {
		//alert("Remove");
		var id = $(this).last("option:selected").val();
		var name = $("#package option:selected").text();
		//var name = $(this).last("option:selected").text();
		alert(id+" - "+name);
	});
	*/
	
	function add_package() {
		var id = $("#my_package option:selected").val();
		var pack = $("#my_package option:selected").text();
		
		if(id!=''){
			addtocartajaxHomeVisit(id,'PACKAGE');
				//$('#filter_search_package').val('');
				$('select option[value=""]').attr("selected",true);
			}
		//alert(id+" - "+pack);
		//var pack_slct = {"id":id,"pack":pack};
		//alert(id);
	}
 </script>
	
 