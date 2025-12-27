<?php 
$menudisp = "services";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeServices($db,'');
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
				<h1>Manage Services Enquires</h1>
				 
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
				<h3 class="panel-title">Manage Enquires List</h3>
				<input type="hidden" name="disptblname" id="disptblname" value="<?php echo "services"; ?>" />
                <input type="hidden" name="autoid" id="autoid" value="<?php echo $_REQUEST['id']; ?>" />
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<table id="tblresult" class="table table-striped table-bordered">
							<thead>
								<tr>
                                  <th>Name</th>
                    <th>Email id</th>
                    <th>Phone</th>
                    <th>Services</th>
                    <th>Address</th>
                    <th>Message</th>
                    <th>Created Date</th>
                    
                    <th>Options</th>
                    
                
                  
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
  
 