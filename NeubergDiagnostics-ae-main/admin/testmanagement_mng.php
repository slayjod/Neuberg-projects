<?php 
$menudisp = "testmanagement";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeTestManagement($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public1_url."error.php");
}
else if(trim($res_modm_prm['ViewPrm'])=="0") {
	header("Location:".admin_public1_url."error.php");
}
//check permission - END

?>  



<div class="page-head">
		<div class="container-fluid">
			<!-- BEGIN PAGE TITLE -->
			<div class="page-title col-md-12">
				<h1>Manage Test Management
				 <span class="btn-group pull-right">
			<?php 
			  if(trim($res_modm_prm['AddPrm'])=="1" && $_SESSION["RoleId"]=='1') {
			 ?>
             <a href="testmanagement_bulk.php" class="btn blue-hoki dropdown-toggle waves-effect waves-light" style="margin-right: 10px;">
				<i class="fa fa-plus"></i> <span class="m-l-5" ></span> Bulk Upload
				</a>
						<?php } ?>
					
        		<?php 
			  if(trim($res_modm_prm['AddPrm'])=="1") {
			 ?>      
						
                
				<a href="testmanagement_form.php" class="btn blue-hoki dropdown-toggle waves-effect waves-light">
				<i class="fa fa-plus"></i> <span class="m-l-5"></span> Add Test Management 
				</a>
								
			<?php } ?>
			
		</span></h1>
				 
			</div>
			<!-- END PAGE TITLE -->
	
		</div>
	</div>
<!-- Page-Title - START -->

<!-- Page-Title - START -->



 <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">Test Management List</h3>
				<input type="hidden" name="disptblname" id="disptblname" value="<?php echo "testmanagement"; ?>" />
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<table id="tblresult" class="table table-striped table-bordered">
							<thead>
								<tr>
                                  <th>Test Name</th>
								  <th>Price</th>
								  <th>Location</th>
                                  <th>Status</th>
                                  <th>Actions</th>
							   </tr>
							</thead>  
						 </table>
					</div>
			   </div>
		   </div>
	   </div>
	</div>
</div>
</div>

<!-- Main Content - End -->      
          
<?php include "includes/footer.php"; ?>  	

 <script>
      $(function () {       
		datatblCal(dataGridHdn);
      });
  </script>