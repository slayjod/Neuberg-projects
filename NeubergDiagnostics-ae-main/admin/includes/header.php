<?php include "session.php";  ?>
<!DOCTYPE html>

<html lang="en" class="no-js">
<!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
<meta charset="utf-8">
<title>Neuberg Diagonstics : Admin CMS</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<meta http-equiv="Content-type" content="text/html; charset=utf-8">
<meta content="" name="description"/>
<meta content="" name="author"/>
<link href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700&subset=all" rel="stylesheet" type="text/css"/>
<link href="assets/global/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/global/plugins/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/global/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
<!--<link href="assets/global/plugins/jquery-ui/css/jquery-ui.css" rel="stylesheet" type="text/css"/>-->
<link href="assets/global/plugins/uniform/css/uniform.default.css" rel="stylesheet" type="text/css"/>
<link href="assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css" rel="stylesheet" type="text/css"/>
<!-- END GLOBAL MANDATORY STYLES -->

<link type="text/css" href="assets/global/scripts/sweetalert.css" rel="stylesheet" />

<!-- BEGIN PAGE LEVEL PLUGIN STYLES -->
<link href="assets/global/plugins/bootstrap-daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css"/>
<link type="text/css" rel="stylesheet" href="vendor/datepicker/jquery-ui.css">
<link href="assets/global/plugins/fullcalendar/fullcalendar.min.css" rel="stylesheet" type="text/css"/>
<link href="assets/global/plugins/jqvmap/jqvmap/jqvmap.css" rel="stylesheet" type="text/css"/>
<link href="assets/global/plugins/morris/morris.css" rel="stylesheet" type="text/css">
<link href="assets/global/css/components-md.css" id="style_components" rel="stylesheet" type="text/css"/>
<link rel="stylesheet" type="text/css" href="assets/css/datatables.min.css"/>
<!--
 END PAGE LEVEL PLUGIN STYLES -->
<!-- BEGIN PAGE STYLES -->
<link href="assets/global/plugins/jquery-file-upload/css/jquery.fileupload.css" rel="stylesheet"/>
<link href="assets/global/plugins/jquery-file-upload/css/jquery.fileupload-ui.css" rel="stylesheet"/>

<!-- END PAGE STYLES -->

<!-- BEGIN PAGE LEVEL STYLES -->
<link rel="stylesheet" type="text/css" href="plugins/select2/select2.css"/>
<link rel="stylesheet" type="text/css" href="plugins/multiselect/css/multi-select.css"/>


<link rel="stylesheet" href="css/jquery.filer.css" type="text/css"  />
	<link rel="stylesheet" href="css/jquery.filer-dragdropbox-theme.css" type="text/css"  />
	<link rel="stylesheet" href="css/jquery-filer.css" type="text/css"  />


<!-- END PAGE LEVEL STYLES -->
<link href="plugins/timepicker/jquery.ui.timepicker.css" rel="stylesheet" type="text/css" />
<link href="assets/global/css/components-rounded.css" id="style_components" rel="stylesheet" type="text/css">
<link href="assets/global/css/plugins.css" rel="stylesheet" type="text/css">
<link href="assets/global/css/jquery.mCustomScrollbar.css" rel="stylesheet" type="text/css">
<link href="assets/admin/layout3/css/layout.css" rel="stylesheet" type="text/css">
<link href="assets/admin/layout3/css/themes/default.css" rel="stylesheet" type="text/css" id="style_color">
<link href="assets/admin/layout3/css/custom.css" rel="stylesheet" type="text/css">
<link href="assets/plugins/iCheck/all.css" rel="stylesheet" type="text/css"/>
<link href="css/jquery-ui.css" rel="stylesheet" />


<link href="assets/global/plugins/bootstrap-datepicker/css/bootstrap-datepicker.css" rel="stylesheet" type="text/css"/>



<!-- END THEME STYLES -->
<link rel="shortcut icon" href="favicon.png">
</head>


<script type="text/javascript">		
function loading() {			
	document.getElementById("load").style.display = 'block';
}

function unloading() {
	document.getElementById("load").style.display = 'none';
}
</script>

</head>


<body class="page-header-fixed page-sidebar-closed-hide-logo ">


<!-- loading div - START -->	
	<div id="load" style=" background:url(images/overly.png) repeat; width:100%; display:none; height:100%; position:fixed;top:0; left:0;z-index:10000; padding-top:1%; ">
    <table width="100%" height="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="center" valign="middle"><table width="425" align="center"  style="border:0px solid #f0f0f0;"   border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td align="right" valign="middle">
         <div align="center" class="loading" style="border:0px solid #fff;">

         <img style="margin-top:150px; border-radius:6px; padding:3px; background:#fff;" src="images/loading_big.gif" alt="loading"  /> <br />  
				<br/>
				<div id="convprogress">			
									
				</div>			
				
		 
         </div>
      </td>
      </tr>
    </table></td>
      </tr>
    </table>
	
    </div>
<!-- loading div - END -->

<!-- BEGIN HEADER -->
<div class="page-header">

	<!-- BEGIN HEADER MENU -->
	<div class="page-header-menu ">
		<div class="container-fluid">
			<div class="col-md-2 nopad">
			<div class="page-logo">
				<a href="dashboard.php">
				<img src="images/logo1.jpg" alt="logo" class="logo-default"></a>
			</div>
			</div>
			<a href="javascript:;" class="menu-toggler"></a>
			<!-- BEGIN MEGA MENU -->
			<!-- DOC: Apply "hor-menu-light" class after the "hor-menu" class below to have a horizontal menu with white background -->
			<!-- DOC: Remove data-hover="dropdown" and data-close-others="true" attributes below to disable the dropdown opening on mouse hover -->
			<div class="hor-menu col-md-8">
			<?php include_once "navmenu-functions.php"; $reslt_mnu = getTopMenuArray($db, $_SESSION['RoleId'],$admin_id); 	
?>
				
				<ul class="nav navbar-nav" data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200">
				<li class="<?php  if(strpos(strtolower($_SERVER['REQUEST_URI']), '/'.$menudisp) !== false){?> active<?php }?>">
					<a href="dashboard.php">
					<i class="icon-home"></i>
					<span class="title">Home</span>
					</a>
				</li>
					<?php 
					
							for($ii=0;$ii<count($reslt_mnu);$ii++) {								
							?>
							<li class="menu-dropdown classic-menu-dropdown">
								<a data-hover="megamenu-dropdown" data-close-others="true" data-toggle="dropdown" href="javascript:;"><i class="<?php echo $reslt_mnu[$ii]['Description']; ?>"></i><span class="title"> <?php echo $reslt_mnu[$ii]['MenuName']; ?> </span>
					 </a>
								<ul class="dropdown-menu pull-left">
									<?php 
									$mnuid = $reslt_mnu[$ii]['MenuId']; 
									$reslt_modm = getTopMenuModuleArray($db, $_SESSION['RoleId'],$admin_id,$mnuid);				
									for($nn=0;$nn<count($reslt_modm);$nn++)
									{
										$mdlnam = $reslt_modm[$nn]['ModuleName'];
										$mdlpath = $reslt_modm[$nn]['ModulePath'];	
										$mdldispname = $reslt_modm[$nn]['ModuleName'];
									?>
									<li class=""><a href="<?php echo $mdlpath; ?>"><i class="<?php echo $reslt_modm[$nn]['Description'];?>"></i><?php echo $mdldispname; ?></a></li>    	
									<?php	
									}	
									?>
								</ul>
							</li>	
							<?php	
							}	
							?>	
							<!--
							<li class="">
                                <a href="userinfo_form.php?act=edit&id=<?php echo base64_encode($_SESSION["UserId"]); ?>" ><i class="fa fa-user"></i> <span class="title"> Edit Profile </span> </a>
                            </li>		
						      -->
							</ul>
				
			</div>
			<div class="page-header-top navbar-right">
			<div class="top-menu">
							<?php 
$cls='active';
if($_SESSION["userPhoto"] != '')
	$usr_photo = $_SESSION["userPhoto"];
else 	
	$usr_photo = "NoImageAvailable.png";
	
	
?>
				<ul class="custom-navright">
					<!-- BEGIN USER LOGIN DROPDOWN -->
					<li >
						<a href="userinfo_form.php?act=edit&id=<?php echo base64_encode($_SESSION["UserId"]); ?>" class="dropdown-toggle" >
						<img src="../uploads/adminusers/<?php echo $usr_photo; ?>" alt="user-img" class="img-circle user-img">
						<span class="username username-hide-on-mobile">
						<?php echo $_SESSION["UName"]; ?> <?php echo $_SESSION["LName"]; ?> 
						<?php echo " &nbsp;<small>[".$_SESSION["RoleName"]."]</small>"; ?>	 </span>
						</a>
						
					</li>
					<!-- END USER LOGIN DROPDOWN -->
					<!-- BEGIN USER LOGIN DROPDOWN -->
					<li >
	                    <a href="logout.php">
	                    <i class="icon-logout"></i></a>
	                </li>
					<!-- END USER LOGIN DROPDOWN -->
				</ul>
			</div>
			</div>
			<!-- END MEGA MENU -->
		</div>
	</div>
	<!-- END HEADER MENU -->
</div>

<!-- BEGIN CONTAINER -->
<div class="page-container pagemain-container">
	<div class="page-content-wrapper">
		
      