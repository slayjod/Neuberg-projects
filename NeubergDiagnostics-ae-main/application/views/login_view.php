<?php include('includes/top.php'); ?>

<body class="page innerPage page-login">

    <?php include('includes/header.php'); ?>

    <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">

            </div>
            <div class="pagetitle-wraper text-white text-center">
                <div class="container">
                    <div class="pagetitle">
                        Login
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
                <li class="active">
                    <a href="<?php echo BASE_URL; ?>login">Login</a>
                </li>
                <li>
                    <a href="<?php echo BASE_URL; ?>register">Register</a>
                </li>
            </ul>
        </div>
    </section>

    <section class="section_login">
        <div class="section-wrapper">
            <div class="container">
                <div class="login_form_container">
                    <form class="login_form" action="#" method="post" name="login_form" id="frmlogin" onsubmit="return btnLoginUser()">
                        <div class="form-fields">
                            <input type="text" class="form-control jsrequired" id="user_id" name="user_id" placeholder="Email ID">
                        </div>
                        <div class="form-fields">
                            <input type="password" class="form-control jsrequired" id="user_password" name="user_password" placeholder="Password">
                        </div>
                        <div class="form-fields">
                            <input class="btns btns-submit" type="submit" id="submit" name="submit" value="Login" />
                        </div>
                        <div class="form-fields forget_link text-center">

                            <p class="text-right forgot-pwd">
                                <a href="javascript:void(0);" data-toggle="modal" data-target="#forgotpwd-modal">forgot password?</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <div class="modal fade changepwd-wraper" id="forgotpwd-modal" role="dialog">

        <div class="modal-dialog" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="medium-title text-pink">Forgot Password</h4>
                </div>
                <div class="modal-body">
                    <form id="frmforgotpwd" onsubmit="return btnsavePassword()" name="frmforgotpwd" class="login-form" action="#" method="post"
                        enctype="multipart/form-data">
                        <div class="form-group">
                            <!--onChange="return sendforgotOTP()" -->
                            <input type="email" name="femail" id="femail" class="jsrequired email form-control" autocomplete="off" placeholder="EMAIL">
                        </div>

                        <div id="fotpdiv">
                            <div class="form-group">
                                <input type="hidden" name="otptrue" id="otptrue" />
                                <input type="text" name="fotpchk" id="fotpchk" onChange="return checkForgototp()" class="form-control jsrequired" placeholder="OTP sent to your email id">
                                <span id="reg-succtickf" class="successtick">
                                    <img src="<?php echo BASE_URL;?>static/images/greenarrow.png">
                                </span>
                            </div>

                            <div class="form-group" id="fpwddiv">

                                <div class="pwd-dropdown">
                                    <div class="input-groups">
                                        <input type="password" name="fpassword" tabindex="3" id="fpassword" class="form-control pwcheck jsrequired" placeholder="PASSWORD">
                                        <div class="input-group-btn password_note">
                                            <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-info-circle"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-right">
                                                <li>1. Must contain at least one digit :0-9</li>
                                                <li>2. Must contain at least one Upper case character : A-Z</li>
                                                <li>3. Must contain lower case character : a-z</li>
                                                <li>4. Password Length minimum should be : 8</li>
                                            </ul>
                                        </div>
                                        <!-- /btn-group -->
                                    </div>
                                    <!-- /input-group -->
                                    <span id="strength_message1"></span>
                                </div>

                            </div>

                            <div class="form-group">
                                <input type="password" tabindex="4" name="fcpassword" id="fcpassword" class="form-control jsrequired" placeholder="CONFIRM PASSWORD"
                                    equalto="#fpassword">
                            </div>

                        </div>
                        <!--  <div class="form-group">
                <input type="password" name="fpassword" id="fpassword" class="jsrequired form-control pwcheck" autocomplete="off"  placeholder="Set New Password">
              </div>-->
                        <div class="text-center">
                            <div class="form-group">
                                <input type="button" value="Submit" onClick="return btnsavePassword();" class="submit-btn form-btn purple-btn">
                            </div>
                        </div>
                    </form>
                </div>

            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->

    </div>
    <!-- /.modal -->



    <?php include('includes/footer.php'); ?>
    <script type="text/javascript">
        function btnLoginUser() {
            /*	var notifyval = $('#notifytext').val();
            	var productid = 	$('#producttext').val();
            		*/
            if ($('#frmlogin').valid()) {
                $.ajax({
                    method: 'POST',
                    dataType: 'json',
                    url: "<?php echo BASE_URL; ?>ajax/signinuser",
                    data: $("#frmlogin").serialize(),
                    beforesend: loading(),
                    cache: false,
                    success: function (response) {
                        unloading();
                        if (response.rslt == "1") {


                            <?php   //$link_array = explode('/',$getPreviousPage);
   //  $page = end($link_array);
	//if(strtolower(basename($_SERVER['REQUEST_URI'])) == 'login'){
	//	if($page!= 'login' && $page!= 'register' ){
		
		?>
                            //	var base_url = "<?php // echo BASE_URL; ?>";
                            //var cur_url = base_url + "mycart";
                            //	var cur_url = base_url;
                            var cur_url = '<?php echo $getPreviousPage; ?>';
                            //	alert(cur_url);
                            window.location.href = cur_url;
                            <?php /*?>
                            <?php }else{?>
                            location.reload();
                            <?php }?>
                            <?php */?>


                        } else {
                            swal("Failure!", "Incorrect username or password", "warning");
                        }
                    },
                    error: function (msg) {
                        unloading();
                    }
                });
            }
            return false;
        }
    </script>