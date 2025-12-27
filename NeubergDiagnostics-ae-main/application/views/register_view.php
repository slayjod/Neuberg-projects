<?php include('includes/top.php'); ?>

<body class="page innerPage page-register">

<?php include('includes/header.php'); ?>

   <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">

            </div>
            <div class="pagetitle-wraper text-white text-center">
                <div class="container">
                    <div class="pagetitle">
                        Register
                    </div>
                    <!-- <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li>about us</li>
                        </ul>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
    <section class="custom navigation-section b-b-1">
        <div class="container">
            <ul class="list-inline">
                <li>
                    <a href="<?php echo BASE_URL; ?>login">Login</a>
                </li>
                <li class="active">
                    <a href="<?php echo BASE_URL; ?>register">Register</a>
                </li> 
            </ul>
        </div>
    </section>
 

    <section class="section_login">
            <div class="section-wrapper">
                <div class="container">
                    <div class="login_form_container">
               
              
                  <!--  id="register_form"-->
                        <form class="register_form" action="#" method="post" name="register_form"  id="register_form" >
                            <div class="form-fields">
                                <input type="text" class="form-control jsrequired" id="user_name" name="user_name" placeholder="First Name" tabindex="1"> 
                            </div> 
                            <div class="form-fields">
                                <input type="text" class="form-control jsrequired" id="user_lname" name="user_lname" placeholder="Last Name" tabindex="2"> 
                            </div> 
                            <div class="form-fields">
                                <input type="email" class="form-control jsrequired" id="user_email" name="user_email" placeholder="Email" tabindex="3"> 
                            </div>
                            <div class="form-fields">
                                <input type="phone" class="form-control jsrequired"  onKeyPress="return isNumber(event)" maxlength="10"  id="user_phone" name="user_phone" placeholder="Phone Number" tabindex="4" > 
                           <!--     onChange="return btnsendOTP()" -->
                            </div> 
                            
                             
              
                            <div class="form-fields">
                                <input type="password" class="form-control jsrequired pwcheck" id="user_password" name="user_password" placeholder="Create Password" tabindex="5"> 
                                <div class="input-group-btn password_note">
                      <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-info-circle"></i></button>
                      <ul class="dropdown-menu dropdown-menu-right">
                        <li>1. Must contain at least one digit :0-9</li>
                        <li>2. Must contain at least one Upper case character : A-Z</li>
                        <li>3. Must contain lower case character : a-z</li>
                        <li>4. Password Length minimum should be : 8</li>
                      </ul>
                    </div>
                            </div>
                            
                            
                            <div class="form-group">
                <div class="formgrp-inner" id="otpdiv"  style="display: none;">
                  <input type="text" name="otpchk" id="otpchk" class="form-control jsrequired" placeholder="OTP" tabindex="6">
                  <span id="reg-succtick" class="successtick"> <img src="<?php echo BASE_URL;?>static/images/greenarrow.png"></span> </div>
              </div>
                            
                    
                            
                           
              
                  
                            <div class="form-fields">
                             <input class="btns btns-submit" type="button" id="submit-step" name="submit" value="Register" onClick="btnsaveRegister_step()"  />
                                    <input class="btns btns-submit" type="button" id="submit-step1" name="submit" value="Complete Registration " onClick="btnsaveRegister()"  />
                            </div>                             
                            <div class="form-fields forget_link text-center">
                                    <a href="<?php echo BASE_URL; ?>login" >Have an account?<span class="">Login</span></a>
                            </div>
                        </form>
                        
                     <?php /*?>   <input type="hidden" name="getPreviousPage" id="getPreviousPage" value="<?php echo getPreviousPage;?>" ><?php */?>
                    </div>
                </div>
            </div>
        </section>          
<?php include('includes/footer.php'); ?>
<script type="text/javascript">
function btnsaveRegister_step() {
		var validator = $("#register_form").validate();	
		if ($('#register_form').valid()) {
			
			
			btnsendOTP();
			
			
			} else {
			
			validator.focusInvalid();

        return false;
			}


}


function btnsaveRegister() {
	
	


	var validator = $("#register_form").validate();	
		if ($('#register_form').valid()) {
			
		
			$(".termsError").html("");
			$.ajax({
				method: 'POST',
				dataType: 'json',
				url: "<?php echo BASE_URL; ?>ajax/signupuser",
				data: $("#register_form").serialize(),
				beforesend: loading(),
				cache: false,
				success: function (response) {
					unloading();
					if (response.rslt == '6') {
						swal("Failure!", "Your email id registered with us already", "warning");
					} else if (response.rslt == '5') {
						swal("Failure!", "Your mobile number has already been registered with us.", "warning");
					} else if (response.rslt == '4') {
						swal("Failure!", "Server Busy", "warning");
					} else if (response.rslt == "1") {
						swal("Success!", "User Register Successfully", "success");
					/*	swal({
								title: "Welcome! Your account has been created!",
								text: " ",
								type: "success",
								showCancelButton: false,
								confirmButtonColor: "#66A342",
								confirmButtonText: "Ok",
								closeOnConfirm: true
							});
							*/
							
						/*	,
							function () {
						
		var cur_url = '<?php // echo $getPreviousPage; ?>';
	
							
								window.location.href = cur_url;
							});*/
												
		var cur_url = '<?php echo $getPreviousPage; ?>';
	
							
								window.location.href = cur_url;
					} else {
						swal("Failure!", "Server Busy", "warning");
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
	}



</script>