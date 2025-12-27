<?php include('includes/top.php'); ?>

<body class="innerPage services-page mothercare-page">
  <?php include('includes/header.php'); ?>
  
  <!--About Menu-->
  <?php // include('includes/abouttab.php'); ?>
  <!--Anbout Menu -->

  <section class="headsec">
    <div class="container">
      <div class="row">
        <div class="col-md-8 col-sm-7 col-xs-12">
          <div class="banntxt">
            <div class="comtiwrap">
              <div class="commontitle">
                <h2>captain maa </h2>
              </div>
            </div>
            <div>
              <p>A new era of healthcare starts with her</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-sm-5 col-xs-12">
          <div class="hedform">
            <div class="panel-group common-panel">
                <div class="panel panel-default">
                  <div class="panel-heading">Schedule a Visit</div>
                  <div class="panel-body">
                    <div class="formsec">
                         
                           <form class="contact_wrapper" id="healthpage" name="healthpage" action="#" method="POST" >            
                    <div class="form-group">
                      <input type="text" class="form-control jsrequired" id="name" name="name" placeholder="Name">
                    </div>
                    <div class="form-group">
                      <input type="text" class="form-control jsrequired" onKeyPress="return isNumber(event)" maxlength="10" id="phone" name="phone" placeholder="Phone Number">
                    </div>
                     <div class="form-group">
                      <input type="email" class="form-control jsrequired" id="email" name="email" placeholder="E-Mail Id">
                    </div>
                     <div class="form-group">
                      <input type="text" class="form-control jsrequired" id="city" name="city" placeholder="City" readonly value="<?php echo $_SESSION['location_name']; ?>">
                    </div>
                     <div class="form-group">      
                      <input type="text" class="form-control jsrequired" id="package" name="package" value="Mother's Day Package <?php if($getBasicPackagePrice!='') { echo ' - '.$getBasicPackagePrice; }?>" readonly>
                    </div>
                  </form>
                    </div>                  
                  </div>
                </div>
            </div>
            <div class="commonreadmore">
            
                  <a href="javascript:void(0);" id="requestPackage" >Submit</a>
                </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="packagesec">
    <div class="container">
      <div class="row">
        <div class="col-md-4 col-sm-4 col-xs-12">
          <div class="comtiwrap">
            <div class="commontitle">
              <h2>home sample collection packages</h2>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-sm-5 col-xs-12">
          <div class="panel-group common-panel">
              <div class="panel panel-default">
                <div class="panel-heading custum-sec">Mother Care</div>
                <div class="panel-body pbht cust-amt">
				<div class="caredetails">FBS, Hba1c, CBC, Urine routine, Total Bilirubin,SGPT, Alkaline Phosphatase, Creatinine, TSH,Lipid Profile, Vitamin D, Total Calcium</div>
              <?php if($getBasicPackagePrice!='') { ?>
                  <h2>Rs. <?php echo $getBasicPackagePrice;?></h2>
                  <?php } ?>
                  <!--<div class="commonreadmore">
                    <a href="javascript:void(0);">Know More</a>
                  </div>-->
				  <div class="session-validity">Valid from 12<sup>th</sup> to 31<sup>st</sup> May, 2019</div>
                </div>
              </div>
          </div>
        </div>
        <?php /*?><div class="col-md-4 col-sm-4 col-xs-12">
          <div class="panel-group common-panel">
              <div class="panel panel-default">
                <!--<div class="panel-heading">GENERAL<br>HEALTH PACKAGE</div>-->
                <div class="panel-body pbht">
                <h2>GENERAL<br>HEALTH PACKAGE</h2>
                 <h2>Rs. 2700/-</h2>
                  <!-- <div class="commonreadmore">
                    <a href="javascript:void(0);">Know More</a>
                  </div>-->
                </div>
              </div>
          </div>
        </div><?php */?>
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
 <!--  <section class="testimonialsec">
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <div class="comtiwrap">
            <div class="commontitle">
              <h2>testimonial</h2>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="testimonialtxt">
          <div class="testimonial">
            <div>
              <div class="testconwrp">
                <div class="testimg">
                  <img src="<?php echo BASE_URL; ?>static/assets/images/test-1.png" class="img-responsive">
                </div>
                <div class="testcont">                
                  <p>ADL has created a trust in the doctors and patients alike for high quality and reliability in diagnostics. Keep up the good work. Wishing you all, all the best.</p>
                </div>
              </div>
            </div>
            <div>
              <div class="testconwrp">
                <div class="testimg">
                  <img src="<?php echo BASE_URL; ?>static/assets/images/test-1.png" class="img-responsive">
                </div>
                <div class="testcont">                
                  <p>ADL has created a trust in the doctors and patients alike for high quality and reliability in diagnostics. Keep up the good work. Wishing you all, all the best.</p>
                </div>
              </div>
            </div>
            <div>
              <div class="testconwrp">
                <div class="testimg">
                  <img src="<?php echo BASE_URL; ?>static/assets/images/test-1.png" class="img-responsive">
                </div>
                <div class="testcont">                
                  <p>ADL has created a trust in the doctors and patients alike for high quality and reliability in diagnostics. Keep up the good work. Wishing you all, all the best.</p>
                </div>
              </div>
            </div>
            <div>
              <div class="testconwrp">
                <div class="testimg">
                  <img src="<?php echo BASE_URL; ?>static/assets/images/test-1.png" class="img-responsive">
                </div>
                <div class="testcont">                
                  <p>ADL has created a trust in the doctors and patients alike for high quality and reliability in diagnostics. Keep up the good work. Wishing you all, all the best.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
    </div>
  </section> -->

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
                  <a href="<?php echo BASE_URL; ?>homevisit" >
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
 <form method="post" name="redirect"  id="redirect" action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction"> 
</form>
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
						
						swal({
							title: "Service Enquiry",
							text: "Successfully Sent",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
					$('#service_form')[0].reset();
						location.reload();
						});
							/*swal("Success!", "Enquiry Successfully Sent!", "success");
							$('#service_form')[0].reset();
							setTimeout(function(){},3000);
					
						unloading();*/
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
 
 
 $('#requestPackage').on('click', function () {
			var validator = $("#healthpage").validate();
    if ($('#healthpage').valid()) {

			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/motherpage",
				data: $("#healthpage").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {

					//	alert(response);

					if (response.rslt == '1') {
						
						
						/*	swal({
							title: "Enquiry",
							text: "Thanks for contacting us! We will get in touch with you shortly.",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
					window.location.href = "https://neubergdiagnostics.com/thanks/contact";
						//location.reload();
						});*/
						window.location.href = "https://neubergdiagnostics.com/thanks/contact";
						
					}
					else if (response.rslt == '9') {
						$('#redirect').html(response.data_details);
					//	alert(response.data_details)
						$( "#redirect" ).submit();
						
						}
							//window.location.href = "https://neubergdiagnostics.com/booking_thanks?order_id="+rslt_order_id+"&transaction_id="+transaction_id+"&order_status="+order_status;
						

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
      </script>
  