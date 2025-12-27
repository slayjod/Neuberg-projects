<?php include('includes/top.php'); ?>

<body class="innerPage page_about">
    <?php include('includes/header.php'); ?>
    <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <img src="<?php echo BASE_URL; ?>static/assets/images/banner/careers.jpg" class="img-responsive" alt="Neuberg Diagnostics">

            </div>
            <div class="pagetitle-wraper text-white text-center">
                <div class="container">
                    <div class="pagetitle">
                        Careers
                    </div>
                    <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li>Careers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
  <!--About Menu-->
  <?php //include('includes/abouttab.php'); ?>
  <!--Anbout Menu -->
    <div class="content-container">
        <div class="intro-content">
            <div class="container">
                 <div class="col-lg-8 col-lg-offset-2 col-md-10 col-md-offset-1 col-sm-12 col-xs-12 text-center pagedesc-wraper">
		<div class="col-lg-6 col-lg-offset-3 col-md-6 col-md-offset-3 col-sm-12 col-xs-12 black-title text-pink">
				Be part of our Team! 
		</div>
		<div class="col-lg-12 col-md-12  col-sm-12 col-xs-12 common-content">
           <p>Does the thought of being a part of a revolution in diagnostics excite you? Would you like to work alongside with a highly energized, talented team of go-getters and healthcare professionals? If YES, we would love to hear from you.</p>
		   
         </div>
	  </div>
            </div>
        </div>
        <div class="job_details">
            <div class="content_container">
                <div class="container">
                    <div class="job_header">
                        <div class="header_wrap clearfix">
                            <a href="<?php echo BASE_URL; ?>careers" class="btns_backPage"><i class="fa fa-angle-left"></i></a>
                            
                            <div class="job_title title_wrap">
                                <span class="title"><?php echo $getJobDetails['jobtitle'];?></span>
                            </div>
                            <div class="job_location title_wrap">
                                <span class="text-head">Location</span>
                                <span class="title"><?php echo $getJobDetails['cityname'];?></span>
                            </div>
                            <div class="job_code title_wrap">
                                <span class="text-head">Job Code</span>
                                <span class="title"><?php echo $getJobDetails['jobcode'];?></span>
                            </div>
                            <div class="job_apply title_wrap">
                                <p class="btns btns_apply">Apply now</p>
                            </div>
                        </div>
                    </div>

                        <div class="job_disp">
                            <div class="content_wrapper">
                              <p class="text-head">Job Role</p>
                                <p><?php echo $getJobDetails['JobName'];?></p>
                                  <p class="text-head">Job Schedule</p>
                                <p><?php echo $getJobDetails['jobschedule'];?></p>
                                 <p class="text-head">No. of Opening </p>
                                <p><?php echo $getJobDetails['noofopening'];?></p>
                                
                                <p class="text-head">Job Description</p>
                                <p><?php echo $getJobDetails['jobDescription'];?></p>
                            </div>
                        </div>
                        <div class="job_apply_form">
                            <div class="form_wrapper clearfix">
                                <p class="title-head">Apply Now</p>
                       
                                <form class="job_form" id="job_form" name="job_form" action="#" method="POST" >
                             
                                    <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                        <div class="input-wrap">
                                            <input class="input-fields jsrequired" type="text" id="fname" name="fname" placeholder="First Name">
                                        </div>
                                    </div>
                                    <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                        <div class="input-wrap">
                                            <input class="input-fields jsrequired" type="text" id="lname" name="lname" placeholder="Last Name">
                                        </div>
                                    </div>
                                    <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                        <div class="input-wrap">
                                            <input class="input-fields jsrequired" type="email" id="email" name="email" placeholder="Email">
                                        </div>
                                    </div>
                                    <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                        <div class="input-wrap">
                                            <input class="input-fields jsrequired" type="tel" id="phone" name="phone" placeholder="Phone" maxlength="13" onKeyPress="return isNumber(event)">
                                        </div>
                                    </div>
                                    <div class="form-fields col-md-12 col-sm-12 col-xs-12">
                                        <div class="input-wrap">
                                            <textarea class="input-fields" id="message" name="message" placeholder="Message"></textarea>
                                            
                                              <input  type="hidden" id="jobid" name="jobid" value="<?php echo base64_encode($getJobDetails['jobID']); ?>"  >
                                              
                                                <input  type="hidden" id="jobtitle" name="jobtitle" value="<?php echo $getJobDetails['jobtitle']; ?>" >
                                        </div>
                                    </div> 
                                    <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                        <div class="input-wrap upload">
                                            <span class="upload_text"></span>
                                            <input type="file" class="input-fields jsrequired" id="upload" name="resume" placeholder="Upload Resume" accept=".pdf,.doc,docx" />
                                         
                                        </div>
                                    </div> 
                                    <div class="form-fields col-md-6 col-sm-6 col-xs-12">
                                        <div class="input-wrap text-right">
                                            <input type="button" class="btns btns_submit" id="submit" name="submit" value="Apply Now" />
                                        </div>
                                    </div>                                    
                                </form>
                            </div>
                        </div>                    
                </div>
            </div>
        </div>
    </div>
    <?php include('includes/footer.php'); ?>
    
     
    <script type="text/javascript">
    	$('#submit').on('click', function () {
			var validator = $("#job_form").validate();
    if ($('#job_form').valid()) {
		
		var m_data = new FormData();

		var formdatas = $("#job_form").serializeArray();
		
		$.each( formdatas, function( key, value ) {
			 m_data.append( value.name, value.value);
		});
		m_data.append( 'upload_resume', $('input[name=resume]')[0].files[0]);			
		

			$.ajax({
				
			url        :"<?php echo BASE_URL; ?>ajax/applyjob",
			type	   : 'POST',
			dataType   : 'json',
			processData: false,
            contentType: false,
			data       : m_data,
			beforeSend: function() {
				loading();
 			},
			
				success: function (response) {

					//	alert(response);

					if (response.rslt == '1') {
						
						$('#fname').val('');
						$('#lname').val('');
						$('#email').val('');
						$('#phone').val('');
						$('#message').val('');
						$('#upload').val('');
						
							swal({
							title: "Career Enquiry",
							text: "Thanks! We will get in touch with you shortly.",
							type: "success",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
					//window.location.href = "https://neubergdiagnostics.com/thanks/contact";
					location.reload();
						});
					//	window.location.href = "https://neubergdiagnostics.com/thanks/contact";
						
					}
					else if (response.rslt == '3') {
						swal("Warning!", 'Invalid File formate', 'warning');
					}
					else{
						swal("Warning!", 'Failed', 'warning');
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
			
			
			//close form,
            

            
            
            </script>
    