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
//check permission - END


?>  



<!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Test Management</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmtestmanagement_Bulkupload" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="bulk_upload" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
                              
							
                                    
									
                                   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Choose Location *</label>
                   <div class="col-md-8">
                    <?php  // echo getcity_list($db,'location','required',$res_ed['ciid'],'value'); ?> 
                    
                     <?php   echo getSelectBox_Center($db, 'location[]', 'jsrequired  ',$res_ed['ciid'], 'multiple '.$disab,$res_ed['ciid']);  ?>
                  </div>
                  </div> 
                                    
                                    
                                    
                                    
                                    
                                    
                                    <div class="form-group">
										<label class="control-label col-md-2">Upload File<span class="required">
										* </span>
										</label>
										<div class="col-md-8">
											<span class="help-block"> <a href="sample_file_format/sample.csv" download >Sample Format</a> </span>
											<div class="input-icon right">
												<i class="fa"></i>	
                                                <input class="form-control jsrequired" id="test_bulkupload" name="test_bulkupload" type="file" fi-type="" >
											</div>
											<span class="help-block">Please upload a file with a (.csv) extension.</span>
										</div>
									</div>	 
							
								<div class="form-group m-b-0">
                                        <div class="col-sm-offset-2 col-sm-8">
									 
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmtWithImg('frmtestmanagement','testmanagement_actions.php','jvalidate','testmanagement','testmanagement_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> Upload</span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmtestmanagement','jvalidate','testmanagement','testmanagement_mng.php');" >Cancel</button>
                    	 
										  </div>
                                    </div>
							</form>
                            </div> <!-- panel-body -->
      </div> <!-- panel -->	
	
	
		
	</div>
</div>
</div>
</div>
</div>
<!-- Main Content - End -->


  
          
<?php include "includes/footer.php"; ?>  	


<script type="text/javascript">
	$(document).ready(function(){	

	$('[data-toggle="tooltip"]').tooltip();
		
	});
</script>