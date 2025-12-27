<?php 
$menudisp = "pressrelease";
$baseFilename = basename($_SERVER['PHP_SELF']);
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmePressrelease($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public_url."error.php");
}
else if(trim($res_modm_prm['ViewPrm'])=="0") {
	header("Location:".admin_public_url."error.php");
}
//check permission - END
$module_title = getModuleTitle($db, $baseFilename);
?>  

     
		 
		 
		 
		 <div class="page-head">
		<div class="container-fluid">
			<!-- BEGIN PAGE TITLE -->
			<div class="page-title col-md-12">
				<h1> <?php echo (isset($module_title[0][0]))? $module_title[0][0]:'';	 ?>        
				 <span class="btn-group pull-right">
			<?php 
			  if(trim($res_modm_prm['AddPrm'])=="1") {
			 ?>
			  <a href="pressrelease_form.php"> <span class="btn blue-hoki dropdown-toggle waves-effect waves-light"><i class="fa fa-plus"></i> Add Press news</span></a>
			<?php } ?>
			
		</span></h1>
				 
			</div>
			<!-- END PAGE TITLE -->
	
		</div>
	</div>
<!-- Page-Title - START -->	
		   <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">News Clipping List</h3>
				 <input type="hidden" name="disptblname" id="disptblname" value="<?php echo "pressrelease"; ?>" />
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
					 <table id="tblresult" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Press Title</th>
						<th>Date</th> 
						<th>Description</th>
                 
                  <!--      <th>Images</th>-->
                       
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
          
<?php include "includes/footer.php"; ?>  	

 <script>
      $(function () {       
		datatblCal(dataGridHdn);
		
		
      });
  </script>	

