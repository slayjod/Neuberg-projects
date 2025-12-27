<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Lab Test | Neuberg Minerva</title>
    <meta name="description" content=""/>
	<meta property="og:description" content="" />
	<meta property="og:image" itemprop="image" content="http://neubergdiagnostics.com/static/assets/images/neubergl.jpg">
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Neuberg Diagnostics">     
	<link rel="shortcut icon" type="image/png" href="<?php echo BASE_URL; ?>images/favicon.png"/>	
	<link rel="stylesheet" rel="preload" as="style" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
	<link href="<?php echo BASE_URL; ?>css/sweetalert.css" rel="stylesheet">	
	<link href="<?php echo BASE_URL; ?>css/style_landing.css" rel="stylesheet"> 
</head>

<body class="home-hsc">      
   <div id="load" style=" background:url(images/overly.png) repeat; width:100%; display:none; height:100%; position:fixed;top:0; left:0;z-index: 999999 !important; padding-top:1%; ">
      <table width="100%" height="100%" border="0" cellspacing="0" cellpadding="0">
         <tr>
            <td align="center" valign="middle">
               <table width="100%" align="center" style="border:0px solid #f0f0f0;" border="0" cellspacing="0" cellpadding="0">
                  <tr>
                     <td align="center" valign="middle">
                        <div align="center" class="loading" style="border:0px solid #fff;">
                           <div class="loader"> <span class="loadbg"> <img src="images/loader.gif" width=" 75px" /> </span> </div>
                        </div>
                     </td>
                  </tr>
               </table>
            </td>
         </tr>
      </table>
   </div>
   <header class="navbar-top main-header covid cont-arae" style="padding: 5px 0 5px 0;">
      <div class="container-fluid">
         <div class="header_wrapper">
            <div class="navbar-header">              
               <div class="logo-wraper" style="max-width: 250px;"><img src="images/logo.png" style="width: auto;" class="img-responsive" alt="Neuberg Diagnostics"></div>
            </div>
			<div class="phone-desktop"> <img src="<?php echo BASE_URL; ?>images/phone-icon.png" alt="Neuberg Diagnostics"> +971 5499 52125</div>
         </div>
      </div>
   </header>
   <section class="mobing-baner"> <img src="<?php echo BASE_URL; ?>images/mob-banner.jpg" class="img-responsive" alt="Neuberg Diagnostics"> <a class="phone-mobile" href="tel:+97143343727"> <img src="images/phone-icon.png" alt="Neuberg Diagnostics"> +971 4 3343727</a></section>
   <section id="top-section">
      <div class="container">
         <div class="row visible-xs" style=" "> 
         </div>
         <div class="row">
            <div class="col-md-8">
               <div class="banntxt" style="padding:0;">
                  <div class="comtiwrap customwrap">
                     <div class="commontitle">
                        <h2 style="margin-top: 0;">
                           Advanced Diagnostics.
                        </h2>
                     </div>
                  </div>
                  <div>
                     <p>
                       Personalised Preventive Health Care Packages
					   <span class="any-time">BOOK LAB TESTS</span>
					   <small style="color:#c49bdf; font-size:13px;">(Only with valid medical prescription)</small>
                     </p>
                  </div>
               </div>
            </div>
            <div class="col-md-4">
               <div class="hsc-form-title" style="border-radius: 8px 8px 0px 0;"> Get a quick call back </div>
               <div class="hsc-form-body clearfix" style="background-color: #fff;padding:22px;border-radius:0 0 8px 8px;">
                  <form role="form1" method="post" action="datasubmit.php" id="neuberghealthcare" name="neuberghealthcare">
                     <div class="hsc-form-group">
                        <input placeholder="Name"  class="form-control" required name="fname" id="fname" type="text" style="border:1px solid #ccc;">
                        <input type="hidden" name="campaginsource" id="campaginsource" value="<?php echo $_SERVER['QUERY_STRING']; ?>">
                     </div>
                     <div class="hsc-form-group">
                        <input placeholder="mobile number" class="form-control" required name="phone" style="border:1px solid #ccc;" id="phone" minlength="8" maxlength="12" minlength="8" type="tel" onkeypress="return /\d/.test(String.fromCharCode(event.keyCode || event.which))">
                     </div>
                     <div class="hsc-form-group">
                        <input placeholder="Email ID" value="" class="form-control" required name="email" id="email" type="email" style="border:1px solid #ccc;" >
                     </div>
                     <input name="package" required value="<?php echo $max_package; ?>" hidden style="display: none;">          
                     <div class="hsc-form-group filed-rgt"> <?php echo $neubergcsrf; ?>
                        <button name="Book Now" id="submit2" type="submit">Call me back</button>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
   <section class="worksecheadwrap">
      <div class="container">
         <div class="row">
            <div class="col-md-6">
               <p class="lead">
				  Book a lab test from the comfort of your home by trained & fully vaccinated phlebotomist. Quick & accurate test results. Download reports online.</p>
               <ul class="usp clearfix">
                  <li><span class="icons"><img src="<?php echo BASE_URL; ?>images/icondate.png" /></span>
                     Book a convenient 
                     time slot
                     <?//= $max_var['li1']; ?>
                  </li>
                  <li><span class="icons"><img src="<?php echo BASE_URL; ?>images/icondelivery.png" /></span>Medical professional will
                     collect sample at your home
                     <?//= $max_var['li2']; ?>
                  </li>
                  <li><span class="icons"><img src="<?php echo BASE_URL; ?>images/iconreport.png" /></span>Download your reports in 
                     24 hours
                     <?//= $max_var['li3']; ?>
                  </li>
               </ul>
            </div>
            <div class="col-md-6 ms-sideimg"> <img src="<?php echo BASE_URL; ?>images/ms.webp" style="width: 100%;"> </div>
         </div>
      </div>
   </section>
   
      <div class="health-package hidden-lg hidden-md">
          <h3>Health Check Packages</h3>
     <div class="panel-group test-accordion" id="">
         
         <div class="panel panel-default">
            <div class="panel-heading">
               <h4 class="panel-title"> <a class=" " data-toggle="collapse" data-parent="#accordion" href="#collapseOne"> Diabetic Package <span><strong>Basic</strong></span> <small>Health package to keep a track on your vital organs & check your immunity against viruses too.</small> </a> </h4>
            </div>
            <div id="" class="panel-collapse collapsed">
               <div class="panel-body">
                  <table class="table table-bordered">
                     <tbody>
                        <tr>
                           <td class="headingText">FBS, HBA1C, S.Creatinine</td>
                        </tr>
						<tr>
                           <td class="book-now"><a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <div class="panel panel-default">
            <div class="panel-heading">
               <h4 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo"> Diabetic Package <span><strong>Advanced</strong></span>  <small>Health package to keep a track on your vital organs & check your immunity against viruses too.</small></a> </h4>
            </div>
            <div id="" class="panel-collapse collapsed">
               <div class="panel-body">
                  <table class="table table-bordered">
                     <tbody>
                        <tr>
                           <td class="headingText">Glucose Fasting (FBS), Fluoride Plasma, HbA1c (Glycosylated haemoglobin A1), EDTA Blood, Lipid Profile (Standard), Insulin Resistance, ISLET Cell, Renal Function Test (Kidney profile), Urine Analysis/Routine, Microalbumin, Urine Random
						    </td>
                        </tr>
						<tr>
                           <td class="book-now"><a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <div class="panel panel-default">
            <div class="panel-heading">
               <h4 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseThree"> Vitamin <span><strong>Profile</strong></span> <small>Health package to keep a track on your vital organs & check your immunity against viruses too.</small> </a> </h4>
            </div>
            <div id="" class="panel-collapse collapsed">
               <div class="panel-body">
                  <table class="table table-bordered">
                     <tbody>
                        <tr>
                           <td class="headingText">Vitamin D, Vitamin B12, Magnesium, Zinc, HbA1c, Inflammation Profile - C-Reactive Protein (CRP), Iron Studies (Iron, TIBC, Transferrin Saturation Index), Lipid Profile</td>
                        </tr>
						<tr>
                           <td class="book-now"><a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <div class="panel panel-default">
            <div class="panel-heading">
               <h4 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseFour"> PCOS <span><strong>Package</strong></span> <small>Health package to keep a track on your vital organs & check your immunity against viruses too.</small> </a> </h4>
            </div>
            <div id="" class="panel-collapse collapsed">
               <div class="panel-body">
                  <table class="table table-bordered">
                     <tbody>
                        <tr>
                           <td class="headingText">Fasting Glucose, Fasting Insulin, Prolactin, Follicle Stimulating Hormone (FSH), Lutenizing Hormone (LH), Free Testosterone, DHEA-S, HBA1C, Sex Hormone Binding Globulin (SHBG), Thyroid Panel -  TSH, (Free) T3 and (Free) T4, Insulin Resistance, Anti Mullerian Hormone</td>
                        </tr>
						<tr>
                           <td class="book-now"><a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <div class="panel panel-default">
            <div class="panel-heading">
               <h4 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseFive"> POST-COVID Recovery <span><strong>Package</strong></span> <small>Health package to keep a track on your vital organs & check your immunity against viruses too.</small> </a> </h4>
            </div>
            <div id="" class="panel-collapse collapsed">
               <div class="panel-body">
                  <table class="table table-bordered">
                     <tbody>
                        <tr>
                           <td class="headingText">Vitamin D, Vitamin B12, Magnesium, Zinc, HbA1c, Inflammation Profile - C-Reactive Protein (CRP), Iron Studies – (Iron, TIBC, Transferrin Saturation Index), Lipid Profile</td>
                        </tr>
						<tr>
                           <td class="book-now"><a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <div class="panel panel-default">
            <div class="panel-heading">
               <h4 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseSix"> Weight Loss Male <span><strong>Package</strong></span> <small>Health package to keep a track on your vital organs & check your immunity against viruses too.</small> </a> </h4>
            </div>
            <div id="" class="panel-collapse collapsed">
               <div class="panel-body">
                  <table class="table table-bordered">
                     <tbody>
                        <tr>
                           <td class="headingText">Vitamin D, Fasting Insulin, Fasting Glucose, HBA1C, Lipid Profile, Thyroid Profile, Male Hormone Profile - Testostorone (TOTAL & FREE), Male Hormone Profile - SHBG (Sex Hormone Binding Globulin), Male Hormone Profile - Free Androgen Index (FAI), Dopamine Hormones, Female Hormone Profile - Estradiol (E2)</td>
                        </tr>
						<tr>
                           <td class="book-now"><a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <div class="panel panel-default">
            <div class="panel-heading">
               <h4 class="panel-title"> <a class="accordion-toggle" data-toggle="collapse" data-parent="#accordion" href="#collapseSeven"> Add On CARE <span><strong>Package</strong></span> <small>Health package to keep a track on your vital organs & check your immunity against viruses too.</small> </a> </h4>
            </div>
            <div id="" class="panel-collapse collapsed">
               <div class="panel-body">
                  <table class="table table-bordered">
                     <tbody>
                        <tr>
                           <td class="headingText">CBC, FBS, Lipid Profile, Vitamin D, TSH, LFT, Renal Function, Urine Routine</td>
                        </tr>
						<tr>
                           <td class="book-now"><a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a></td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
      <div class="text-center hidden-lg hidden-md" style="padding:10px 20px 30px 20px;"> <strong>Free Home Collection*</strong><br/>(All packages include CARE Report)<br/><small>* T &amp; C Apply</small> </div>
   </div>
   
   <section class="test-section hidden-sm hidden-xs">
      <div class="container">
         <div class="row">
            <div class="col-md-12">
                <h3>Health Check Packages</h3>
            </div>
            <div class="col-md-4">
                            <div class="package-border">
                                <h3>Diabetic Package <span class="text-orange">Basic</span></h3>
                                <ul style="margin-bottom: 322px;">
                                    <li>FBS</li>
                                    <li>HBA1C</li>
                                    <li>S.Creatinine</li>
                                </ul>
                                
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a>
                            </div>
                        </div>
            <div class="col-md-4">
                            <div class="package-border">
                                <h3>Diabetic Package <span class="text-orange">Advanced</span></h3>
                                <ul>
                                    <li>Glucose Fasting <small>(FBS)</small></li>
                                    <li>Fluoride Plasma</li>
                                    <li>HbA1c <small>(Glycosylated haemoglobin A1)</small></li>
                                    <li>EDTA Blood</li>
                                    <li>Lipid Profile <small>(Standard)</small></li>
                                    <li>Insulin Resistance</li>
                                    <li>ISLET Cell</li>
                                    <li>Renal Function Test <small>(Kidney Profile)</small></li>
                                    <li>Urine Analysis/Routine</li>
                                    <li>Microalbumin</li>
                                    <li>Urine Random</li>
                                </ul>
                                
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a>
                            </div>
                        </div>
            <div class="col-md-4">
                            <div class="package-border">
                                <h3> Vitamin <span class="text-orange">Profile</span></h3>
                                <ul style="margin-bottom: 87px;">
                                    <li>Vitamin D</li>
                                    <li>Vitamin B12</li>
                                    <li>Magnesium</li>
                                    <li>Zinc</li>
                                    <li>HbA1c</li>
                                    <li>Inflammation Profile - C-Reactive Protein (CRP)</li>
                                    <li>Iron Studies (Iron, TIBC, Transferrin Saturation Index)</li>
                                    <li>Lipid Profile</li>
                                </ul>
                                
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a>
                            </div>
                        </div>
         </div>
         <div class="row">
            <div class="col-md-4">
                            <div class="package-border">
                                <h3>PCOS <span class="text-orange">Package</span></h3>
                                <ul style="margin-bottom: 50px;">
                                    <li>Fasting Glucose</li>
                                    <li>Fasting Insulin</li>
                                    <li>Prolactin</li>
                                    <li>Follicle Stimulating Hormone <small>(FSH)</small></li>
                                    <li>Lutenizing Hormone <small>(LH)</small></li>
                                    <li>Free Testosterone</li>
                                    <li>DHEA-S</li>
                                    <li>HBA1C</li>
                                    <li>Sex Hormone Binding Globulin <small>(SHBG)</small></li>
                                    <li>Thyroid Panel -  TSH, (Free) T3 and (Free) T4</li>
                                    <li>Insulin Resistance</li>
                                    <li>Anti Mullerian Hormone</li>
                                </ul>
                                
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a>
                            </div>
                        </div>
            <div class="col-md-4">
                            <div class="package-border">
                                <h3>POST-COVID Recovery <span class="text-orange">Package</span></h3>
                                <ul style="margin-bottom: 156px;">
                                    <li>Vitamin D</li>
                                    <li>Vitamin B12</li>
                                    <li>Magnesium</li>
                                    <li>Zinc</li>
                                    <li>HbA1c</li>
                                    <li>Inflammation Profile - C-Reactive Protein <small>(CRP)</small></li>
                                    <li>Iron Studies – <small>(Iron, TIBC, Transferrin Saturation Index)</small></li>
                                    <li>Lipid Profile</li>
                                </ul>
                                
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a>
                            </div>
                        </div>
            <div class="col-md-4">
                            <div class="package-border">
                                <h3> Weight Loss Male <span class="text-orange">Package</span></h3>
                                <ul>
                                    <li>Vitamin D</li>
                                    <li>Fasting Insulin</li>
                                    <li>Fasting Glucose</li>
                                    <li>HBA1C</li>
                                    <li>Lipid Profile</li>
                                    <li>Thyroid Profile</li>
                                    <li>Male Hormone Profile - Testostorone <small>(TOTAL & FREE)</small></li>
                                    <li>Male Hormone Profile - SHBG <small>(Sex Hormone Binding Globulin)</small></li>
                                    <li>Male Hormone Profile - Free Androgen Index <small>(FAI)</small></li>
                                    <li>Dopamine Hormones</li>
                                    <li>Female Hormone Profile - Estradiol <small>(E2)</small></li>
                                </ul>
                                
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a>
                            </div>
                        </div>
                        <div class="col-md-4">&nbsp;</div>
                        <div class="col-md-4">
                            <div class="package-border">
                                <h3> Add On CARE <span class="text-orange">Package</span></h3>
                                <ul>
                                    <li>CBC</li>
                                    <li>FBS</li>
                                    <li>Lipid Profile</li>
                                    <li>Vitamin D</li>
                                    <li>TSH</li>
                                    <li>LFT</li>
                                    <li>Renal Function</li>
                                    <li>Urine Routine</li>
                                </ul>
                                
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#myModalneuenquirys_max_mobile">Book Now</a>
                            </div>
                        </div>
            <div class="col-md-12">
                            <div class="text-center" style="padding:10px 20px 30px 20px;"><strong>(All packages include CARE Report)</strong><br><small>* T &amp; C Apply</small> </div>
                        </div>
         </div>
      </div>
   </section>
    
   <section class="why2sec">
      <div class="container">
          <div class="row">
            <div class="col-md-12">
               <div class="comtiwrap">
                  <div class="commontitle">
                     <h2>About<br>
                        Neuberg Diagnostics
                     </h2>
                  </div>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-md-6">
               
                  <div class="whycontcap">
                     <p>Neuberg Diagnostics, is one of India’s leading diagnostic service providers, with its presence in India, UAE, South Africa and USA. The group has created accessibility to state-of-the-art diagnostic technologies and some of the finest clinical Pathologists, Biochemists, Geneticists and several other certified clinical lab professionals, with the capability to perform over 5000 varieties of pathological investigations.</p>
                     <p>The group focuses on prevention, wellness programs and Structured Processing Disease Management programs for rare diseases using the most advanced technologies assisted by Data science and AI tools. Currently, we are processing over 20 million tests every year, generating quality and accurate reports with 33 labs in India &amp; other regions.</p>
                  </div>
            </div>
            <div class="col-md-6 mb-mised"> <img src="<?php echo BASE_URL; ?>images/about1.webp" style="width:100%;"> </div>
            
         </div>
         <div class="row">
            <div class="col-md-12">
               
                  <div class="whycontcap lest-add text-center">
				  <h5> Our Location</h5>
                     <p><span><strong>Minerva Diagnostic laboratory,</strong><br></span>
						مختبر تشخيص مينيرفا,<br>
						M-07,08,09 Pyramid Center, 
						Umm Hurair Road,Oud Metha,<br>
						P.O. Box 123532 | Dubai, U.A.E.<br>
						+971 4 334 3727 |  
						+971 54 995 2125</p>
                  </div>
            </div> 
            
         </div>
		 
      </div>
      <!-- <a class="chat" href="https://wa.me/919700369700?text=Book%20a%20Lab%20Tests%20at%20Home.%20" target="_blank"><i class="fa fa-commenting" aria-hidden="true"></i></a> -->
   </section>
   <!-- <div class="btm-butn">  <a class="_top-selection_" href="#top-section">Request a Call Back</a> </div> -->
   <footer>
   <div class="copyright-wraper">
    <div class="container">
      <div class="text-center">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> &copy; <script>document.write(new Date().getFullYear())</script> Neuberg Diagnostics. All rights reserved.</div>
      </div>
    </div>
  </div>
   </footer>
   
  

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script> 
<script type="text/javascript" src="<?php echo BASE_URL; ?>js/sweetalert.min.js"></script> 
<script src="https://use.fontawesome.com/eafcbbeac7.js"></script>
<script>
   $(document).ready(function() {
     $('.modal-backdrop').removeClass('in');
      $("body").removeClass("modal-open");
   }); 
</script>
<!-- validation --> 
<script type="text/javascript" src="js/jquery.validate.js"></script> 
<script type="text/javascript" src="js/additional-methods.js"></script> 
<script type="text/javascript">
   $('#myModal').modal({
       backdrop: 'static',
       keyboard: false
   })
     
   		
   	
   
     function loading() {
   	
   	
   	document.getElementById("load").style.display = 'block';
   }
   function unloading() {
   	document.getElementById("load").style.display = 'none';
   	
   }
   
   
   
    $('.modal').modal({
         dismissible: true
     });
   
     $('#session_out_location').on('change',function(){$('.session_out .modal').modal('close')});
     $('#location-click').on('change',function(){$('#location-modal .modal').modal('close')});
     
   	$('.panel-collapse').on('shown.bs.collapse', function (e) {
   	var $panel = $(this).closest('.panel');
   	$('html,body').animate({
   		scrollTop: $panel.offset().top - 105 }, 
   		700);
   });
    
  
   
   
   
</script> 

   
   <script>
   $(window).scroll(function() {    
    var scroll = $(window).scrollTop();

    if (scroll >= 470) {
        $(".btm-butn").addClass("movtop");
    } else {
        $(".btm-butn").removeClass("movtop");
    }
});
$(document).ready(function(){
 $("#fname").focus();
});
$(document).on("click","._top-selection_", function(){
    console.log('sdfsdf');
    $("#fname").focus();
});
	
   </script>
   <script>      
      $('#submit2').on('click', function() {
          jQuery.validator.addMethod("lettersonly", function(value, element) {
              return this.optional(element) || /^[a-zA-Z0-9\s]+$/i.test(value);
          }, "Letters only please");
          var validator = $("#neuberghealthcare").validate({
              rules: {
                  fname: {
                      lettersonly: true
                  }
              }
          });
      
          if ($('#neuberghealthcare').valid()) {
              $("#submit2").attr('disabled', true);
              $("#submit2").html('<i class="fa fa-spinner fa-spin"></i>');
      
              $.ajax({
                  method: 'POST',
                  dataType: 'json',
                  url: "<?php echo BASE_URL; ?>ajax/neuberghealthcare",
                  data: $("#neuberghealthcare").serialize(),
                  beforesend: loading(),
                  cache: false,
                  success: function(response) {
                      if (response.rslt == '1') {
                          window.location.href = "<?php echo BASE_URL; ?>thanks/neuberghealthcare";
                      } else if (response.rslt == "-100") {
                          swal("Failure!", "Token Missing.", "warning");
                      } else if (response.rslt == '9') {
                          $('#redirect').html(response.data_details);
                          $("#redirect").submit();
                      }
                  }
              });
          } else {
              validator.focusInvalid();
              return false;
          }
      });
      
      $('#submit_neuberg').on('click', function() {
          jQuery.validator.addMethod("lettersonly", function(value, element) {
              return this.optional(element) || /^[a-zA-Z0-9\s]+$/i.test(value);
          }, "Letters only please");
      
          var validator = $("#neuberghealthcare_pop").validate({
              rules: {
                  fname: {
                      lettersonly: true
                  }
              }
          });
      
          if ($('#neuberghealthcare_pop').valid()) {
              $("#submit_neuberg").attr('disabled', true);
              $("#submit_neuberg").html('<i class="fa fa-spinner fa-spin"></i>');
              $.ajax({
                  method: 'POST',
                  dataType: 'json',
                  url: "<?php echo BASE_URL; ?>ajax/neuberghealthcare",
                  data: $("#neuberghealthcare_pop").serialize(),
                  beforesend: loading(),
                  cache: false,
                  success: function(response) {
                      if (response.rslt == '1') {
                          window.location.href = "<?php echo BASE_URL; ?>thanks/neuberghealthcare";
                      } else if (response.rslt == "-100") {
                          swal("Failure!", "Token Missing.", "warning");
                      } else if (response.rslt == '9') {
                          $('#redirect').html(response.data_details);
                          $("#redirect").submit();
                      }
                  }
              });
          } else {
              validator.focusInvalid();
              return false;
          }
      });
      
      
      $('#submit_neuberg_mobile').on('click', function() {
          jQuery.validator.addMethod("lettersonly", function(value, element) {
              return this.optional(element) || /^[a-zA-Z0-9\s]+$/i.test(value);
          }, "Letters only please");
      
          var validator = $("#neuberghealthcare_pop_mobile").validate({
              rules: {
                  fname: {
                      lettersonly: true
                  }
              }
          });
      
          if ($('#neuberghealthcare_pop_mobile').valid()) {
              $("#submit_neuberg_mobile").attr('disabled', true);
              $("#submit_neuberg_mobile").html('<i class="fa fa-spinner fa-spin"></i>');
              $.ajax({
                  method: 'POST',
                  dataType: 'json',
                  url: "<?php echo BASE_URL; ?>ajax/neuberghealthcare",
                  data: $("#neuberghealthcare_pop_mobile").serialize(),
                  beforesend: loading(),
                  cache: false,
                  success: function(response) {
                      if (response.rslt == '1') {
                          window.location.href = "<?php echo BASE_URL; ?>thanks/neuberghealthcare";
                      } else if (response.rslt == "-100") {
                          swal("Failure!", "Token Missing.", "warning");
                      } else if (response.rslt == '9') {
                          $('#redirect').html(response.data_details);
                          $("#redirect").submit();
                      }
                  }
              });
          } else {
              validator.focusInvalid();
              return false;
          }
      });
      
          
   </script>
    <div class="modal fade pdfmodal piopp hmvsst homepopups want-sme-chngs" id="myModalneuenquirys_max_mobile" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="close_btn"> 
      <a data-dismiss="modal" aria-hidden="true" href="javascript:closeiframeneuenquiry_max_mobile()" id="testclose" data-dismiss="myModalneuenquirys_max_mobile"> <img src="images/clse.png" width="30" height="30" vspace="8" border="0" align="absmiddle" /></a> </div>
      <div class="modal-body">
        <div class="col-lg-12">
          <div class="hurr-tab nopad">
            <div class="modal-header text-center"> 
            </div>
             
            <form method="post" action="#" id="neuberghealthcaretamilnadu_pop_mobile" name="neuberghealthcaretamilnadu_pop_mobile">
              <input type="hidden" name="campaginsource1" id="campaginsource1" value="<?php echo $_SERVER['QUERY_STRING'];?>">
              <div class="form-group">
                            <input placeholder="Name" class="form-control" required name="fname" id="fname" type="text" style="border:1px solid #ccc;">
                            <input type="hidden" name="campaginsource" id="campaginsource" value="<?php echo $_SERVER['QUERY_STRING']; ?>">
                        </div>
                        <div class="form-group">
                            <input placeholder="10 digit mobile number" class="form-control" required name="phone" style="border:1px solid #ccc;" id="phone"  minlength="10" maxlength="10" type="tel" onKeyPress="return CheckNumericKeyInfo(event.keyCode, event.which);">
                        </div>
                        <div class="form-group">
                            <input placeholder="Email ID" value="" class="form-control" required name="email" id="email" type="email">
                        </div>
                        <input name="package" required value="<?php echo $max_package . " (popup)"; ?>" hidden style="display: none;">
                        <div class="form-group filed-rgt">
                <input type="button" id="submit_neuberg_mobile" name="submit" value="Get a Free Call Now">
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
   </body>
   </html>