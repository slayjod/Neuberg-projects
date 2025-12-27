<?php 
$menudisp = "packagemanagement";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmePackageManagement($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public1_url."error.php");
}
else if(trim($res_modm_prm['ViewPrm'])=="0") {
	header("Location:".admin_public1_url."error.php");
}
//check permission - END
$id=$_REQUEST['id'];
if($id!=""){
	
	 $str_ed = "select * from ".tbl_packagemanagement." where isactive != '2' and pmid = '".base64_decode($id)."' ";
    $res_ed = $db->get_a_line($str_ed);
	
}
?>  



<?php /*?><div class="page-head">
		<div class="container-fluid">
			<!-- BEGIN PAGE TITLE -->
			<div class="page-title col-md-12">
				<h1>Manage Package Management
				 </h1>
				 
			</div>
			<!-- END PAGE TITLE -->
	
		</div>
	</div><?php */?>
<!-- Page-Title - START -->

<!-- Page-Title - START -->



 <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">Test Components List  -  <?php  echo $res_ed['packagetitle']; ?></h3>
			<!--	<input type="hidden" name="disptblname" id="disptblname" value="<?php // echo "packagemanagement"; ?>" />-->
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						
                        
                        <div class="wrapper">
  <div class="container"> 
     <div class="col-md-12">
  
                        <div class="tabs-vertical-env">
                            <ul class="nav tabs-vertical">
                                <li class="<?php if(!isset($_REQUEST['section'])){ echo 'active'; }?>"><a href="#v-overview" data-toggle="tab" aria-expanded="true">Basic</a></li>
                             
                             
                            </ul>

                            <div class="tab-content">
							
                                <div class="tab-pane <?php if(!isset($_REQUEST['section'])){ echo 'active'; }?> " id="v-overview">
                                
                             	<?php include_once "packagetestcomponents_mng.php";?>
                              
								</div>
							
                                   
                                </div>
         
                         </div>
        </div>
        </div>
        </div>
					</div>
			   </div>
		   </div>
	   </div>
	</div>
</div>
</div>

<!-- Main Content - End -->      
          
<?php include "includes/footer.php"; ?>  	

<!-- <script>
      $(function () {       
		datatblCal(dataGridHdn);
      });
  </script>-->