<?php
ob_start();ob_flush();
error_reporting(0);
session_start();


 if(!empty($_SESSION["UserId"]) && $_SESSION["UserId"]!='' && $_REQUEST['err']!='ses'){
	header("location:dashboard.php");
	exit();
 }

?>
<!DOCTYPE html>
<html> 
<head>
<?php 
extract($_POST);
$error="";
if(isset($_REQUEST['err'])) {
	$err=$_REQUEST['err'];
	if($err=="invup"){
		$error = '<div class="alert alert-danger alert-dismissable"> <button class="close" aria-hidden="true" data-dismiss="alert" type="button">X</button> Invalid Username/Password!  </div>';
	}
	elseif($err=="invu"){
		$error = '<div class="alert alert-danger alert-dismissable"> <button class="close" aria-hidden="true" data-dismiss="alert" type="button">X</button> Invalid Username!  </div>';
	}
	elseif($err=="lo"){
		$error = '<div class="alert alert-success alert-dismissable"> <button class="close" aria-hidden="true" data-dismiss="alert" type="button">X</button> You have Successfully logged out !  </div>';
	}
	elseif($err=="invp"){
		$error = '<div class="alert alert-danger alert-dismissable"> <button class="close" aria-hidden="true" data-dismiss="alert" type="button">X</button> Invalid Password!  </div>';
	}
	elseif($err=="ac"){
		$error = '<div class="alert alert-info alert-dismissable"> <button class="close" aria-hidden="true" data-dismiss="alert" type="button">X</button> Not Activated Your account!  </div>';
	}
	elseif($err=="ses"){
		$error = '<div class="alert alert-info alert-dismissable"> <button class="close" aria-hidden="true" data-dismiss="alert" type="button">X</button> Session Time Out! Please ReLogin. </div>';
	}	
	elseif($err=="rstpwdsucc"){
	  	$error = '<div class="alert alert-success alert-dismissable"> <button class="close" aria-hidden="true" data-dismiss="alert" type="button">X</button> Your Password Reset Successfully!</div>';	
	}	
	elseif($err=="rstpwdfail"){
	  	$error = '<div class="alert alert-info alert-dismissable"> <button class="close" aria-hidden="true" data-dismiss="alert" type="button">X</button> Your Password Reset Not to be Done Please Try Again!</div>';	
	}
	else{
		$error="";
	}	
}
?>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="description" content=" ">
        <meta name="author" content=" ">

        <link rel="shortcut icon" href="favicon.png">

        <title>Neuberg Diagonstics : Admin CMS</title>

        <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/core.css" rel="stylesheet" type="text/css">
        <link href="assets/css/icons.css" rel="stylesheet" type="text/css">
        <link href="assets/css/components.css" rel="stylesheet" type="text/css">
        <link href="assets/css/pages.css" rel="stylesheet" type="text/css">
        <link href="assets/css/menu.css" rel="stylesheet" type="text/css">
        <link href="assets/css/responsive.css" rel="stylesheet" type="text/css">
        <script src="assets/js/modernizr.min.js"></script>
    </head>
    <body class="login-page">

       <div class="wrapper-page login-container">
            
                <div class="panel-body">
                <div class="vertical-outer">
                <div class="vertical-inner">
				<div class="logininner-wraper">
				<div class="loginlogo">
					<img src="assets/images/logo1.jpg" class="img-responsive center-block">
						<!--<h3>Login to Admin</h3>-->
				</div>
               
				<form  class="form-horizontal" id="jvalidate" role="form" action="dashboard.php" method="post">
				
					<div class="col-md-12">
					
					<div class="col-md-12">
					<div class="form-group">
                        <div class="col-xs-12">
                            <?php if($error != '' && !empty($error)) { 
								echo $error;
							}
							?>	
                        </div>
                    </div>
					
                    
                    <div class="form-group">
                        <div class="col-xs-12">
                            <input class="form-control input-lg" type="email" autocomplete="off" name="username" id="username" required="" placeholder="Username">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-xs-12">
                            <input class="form-control input-lg" type="password" autocomplete="off" name="password" id="password" required="" placeholder="Password">
                        </div>
                    </div>

                     
                    <div class="form-group text-center m-t-20">
                        <div class="col-xs-12">							
							<input type="hidden" name="submt" id="submt" value="login" />            
                            <button class="btn btn-primary btn-lg w-lg waves-effect waves-light" name="btnlogin" type="submit" value="Log In">
							LogIn							</button>							
							
                           
					</div>
					</div>
            </div>
                </form> 
				
            </div>
            </div>
            </div>
            </div>
            </div>
     
        
    	<script>
            var resizefunc = [];
        </script>

        <!-- Main  -->
        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/detect.js"></script>
        <script src="assets/js/fastclick.js"></script>
        <script src="assets/js/jquery.slimscroll.js"></script>
        <script src="assets/js/jquery.blockUI.js"></script>
        <script src="assets/js/waves.js"></script>
        <script src="assets/js/wow.min.js"></script>
        <script src="assets/js/jquery.nicescroll.js"></script>
        <script src="assets/js/jquery.scrollTo.min.js"></script>
        <script src="assets/js/jquery.app.js"></script>	
	</body>
</html>
