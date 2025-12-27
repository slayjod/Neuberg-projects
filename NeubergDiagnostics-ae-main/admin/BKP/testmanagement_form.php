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

$id=$_REQUEST['id'];
if($id!="")
{
	
//check edit permission - START	
if(trim($res_modm_prm['EditPrm'])=="0") {
?>
<script>
  window.location="error.php";
</script>
<?php	
}
//check edit permission - END	

$operation="Edit";
$act="update";
$btn='Update';

$str_ed = "select * from ".tbl_testmanagement." where isactive != '2' and tmid = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['tmid'];

//$ciid_id = $res_ed['ciid'];
//$v = explode(",",$ciid_id);


$chk='';
if($res_ed['isactive']=='1')
{
	$chk='checked';
}

 
}
else
{
	
//check edit permission - START	
if(trim($res_modm_prm['AddPrm'])=="0") {
?>
<script>
  window.location="error.php";
</script>
<?php	
}
//check edit permission - END


	$operation="Add";
	$act="insert";
	$btn='Save';
}

?>  
<?php include "common/dpselect-functions.php"; ?>


<!-- Main Content - START -->
<div class="page-content">
	<div class="container-fluid">
		<div class="col-md-12 nopad">
			<div class="panel panel-default">
                <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Test Management</h3></div>
				<div class="panel-body">
					<form id="jvalidate" name="frmtestmanagement" role="form" class="form-horizontal" action="#" method="post" >
					<input type="hidden" name="action" value="<?php echo $act; ?>" />
					<input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
			   
					<div class="form-group">
						<label class="col-md-2 control-label" for="example-email">Choose Location *</label>
						<div class="col-md-8">
						<?php  
							if($act == "insert" && $_SESSION["RoleId"] != 5) {
								echo getSelectBox_Center($db, 'location[]', 'jsrequired  ','21', 'multiple '.$disab,$res_ed['ciid']);
							} else { 
								echo getLocation_list($db, 'location', 'jsrequired  ',$res_ed['ciid'], 'value');
							}
						
						?>
						</div>
					</div>
			   
					<div class="form-group">
					  <label class="col-sm-2 control-label">Test Code *</label>
					  <div class="col-sm-8">
						<input type="text" class="form-control jsrequired" name="test_code" id="test_code" value="<?php echo $res_ed['test_code']; ?>" />
					   </div>
					</div>
				
					<div class="form-group">
					  <label class="col-sm-2 control-label">Test Title *</label>
					  <div class="col-sm-8">
						<input type="text" class="form-control jsrequired" name="testtitle" id="testtitle" value="<?php echo $res_ed['testtitle']; ?>" />
					   </div>
					</div> 

					<div class="form-group">
					  <label class="col-sm-2 control-label">Price </label>
					  <div class="col-sm-8">
						<input type="text" class="form-control" name="price" id="price" value="<?php echo $res_ed['price']; ?>"   onkeypress="return isNumberWithDOt(event)"/>
					   </div>
					</div> 
				
			  
					<div class="form-group">
					  <label class="col-md-2 control-label" for="example-email">Department </label>
					  <div class="col-md-8">
						<?php   echo getdepartment_list_multiselect($db, 'department[]', '  ',$res_ed['depid'], 'multiple '.$disab,$res_ed['depid']);?>
					  </div>
					</div>
				
					<div class="form-group">
					  <label class="col-sm-2 control-label">Specimen </label>
					  <div class="col-sm-8">
						<input type="text" class="form-control" name="specimen" id="specimen" value="<?php echo $res_ed['specimen']; ?>" />
					   </div>
					</div> 
				
					<div class="form-group">
					  <label class="col-sm-2 control-label">Test Components </label>
					  <div class="col-sm-8">
						<input type="text" class="form-control" name="testcomponents" id="testcomponents" value="<?php echo $res_ed['testcomponents']; ?>" />
					   </div>
					</div> 
				
					<div class="form-group">
					  <label class="col-sm-2 control-label">Cut Off </label>
					  <div class="col-sm-8">
						<input type="text" class="form-control" name="cutoff" id="cutoff" value="<?php echo $res_ed['cutoff']; ?>" />
					   </div>
					</div> 
				
					<div class="form-group">
					  <label class="col-sm-2 control-label">Methodology *</label>
					  <div class="col-sm-8">
						<input type="text" class="form-control jsrequired" name="method" id="method" value="<?php echo $res_ed['method']; ?>" />
					   </div>
					</div> 
			 
					<div class="form-group">
					  <label class="col-sm-2 control-label">NAL CODE *</label>
					  <div class="col-sm-8">
						<input type="text" class="form-control jsrequired" name="nal_code" id="nal_code" value="<?php echo $res_ed['nal_code']; ?>" />
					   </div>
					</div> 
				
					<div class="form-group">
					  <label class="col-sm-2 control-label">DoS CODE  </label>
					  <div class="col-sm-8">
						<input type="text" class="form-control" name="dos_code" id="dos_code" value="<?php echo $res_ed['dos_code']; ?>" />
					   </div>
					</div> 
				
					<div class="form-group">
					  <label class="col-sm-2 control-label">LIS-CODE  </label>
					  <div class="col-sm-8">
						<input type="text" class="form-control" name="lis_code" id="lis_code" value="<?php echo $res_ed['lis_code']; ?>" />
					   </div>
					</div>
					
					 <div class="form-group">
					  <label class="col-sm-2 control-label">TEST CATEGORY</label>
					  <div class="col-sm-8">
						<input type="text" class="form-control" name="test_category" id="test_category" value="<?php echo $res_ed['test_category']; ?>" />
					   </div>
					</div>
					
					<div class="form-group">
					  <label class="col-sm-2 control-label">SCHEDULE</label>
					  <div class="col-sm-8">
						<input type="text" class="form-control" name="shedule" id="shedule" value="<?php echo $res_ed['shedule']; ?>" />
					   </div>
					</div>
					
					 <div class="form-group">
					  <label class="col-sm-2 control-label">TAT *</label>
					  <div class="col-sm-8">
						<input type="text" class="form-control jsrequired" name="tat" id="tat" value="<?php echo $res_ed['tat']; ?>" />
					   </div>
					</div>
				
					<div class="form-group">
					  <label class="col-sm-2 control-label">COLLECTION INSTRUCTIONS</label>
					  <div class="col-sm-8">
						<textarea class="form-control"  name="specimen_type" id="specimen_type"><?php echo $res_ed['specimen_type']; ?></textarea>
					   </div>
					</div>  
					
					<div class="form-group">
					  <label class="col-sm-2 control-label">SPECIMEN TYPE/ VOLUME / CONTAINER</label>
					  <div class="col-sm-8">
						<textarea class="form-control"  name="collection_istruction" id="collection_istruction"><?php echo $res_ed['collection_istruction']; ?></textarea>
					   </div>
					</div>  
					
					<div class="form-group">
					  <label class="col-sm-2 control-label">REQUISITIONS AND CLINICAL PREREQUISITES</label>
					  <div class="col-sm-8">
						<textarea class="form-control"  name="requistions_prerequistites" id="requistions_prerequistites"><?php echo $res_ed['requistions_prerequistites']; ?></textarea>
					   </div>
					</div>  
					
					
					<div class="form-group">
					  <label class="col-sm-2 control-label">ACCREDITATION/ QUALITY ASSUARANCE STATEMENT</label>
					  <div class="col-sm-8">
						<textarea class="form-control"  name="quality_statement" id="quality_statement"><?php echo $res_ed['quality_statement']; ?></textarea>
					   </div>
					</div>  
					
					<div class="form-group">
					  <label class="col-sm-2 control-label">PRIORITY</label>
					  <div class="col-sm-8 p-t-8">
						  <div class="icheck">
							<div class="col-sm-3">   
							  <input type="radio" class="form-control" name="priority" id="normal" value= 0 "<?php echo  $normal; ?>" <?php  if($res_ed['priority'] == '0') { echo 'checked'; } ?> />
							  <label class=" control-label radio-inline">Top Priority</label>
							</div>
							
							<div class="col-sm-3">   
							  <input type="radio" class="form-control" name="priority" id="normal" value= 1 "<?php echo  $normal; ?>" <?php  if($res_ed['priority'] == '1') { echo 'checked'; } ?> />
							  <label class=" control-label radio-inline">Routine Test</label>					  
							</div>
							
							<div class="col-sm-3">  
							  <input type="radio" class="form-control" name="priority" id="regular" value= 2 " <?php echo  $normal; ?>" <?php  if($res_ed['priority'] == '2') { echo 'checked'; } ?> />
							  <label class=" control-label radio-inline">Routine Special</label>					
							</div>
		  
						
							<div class="col-sm-3">  
							  <input type="radio" class="form-control" name="priority" id="special" value= 3 " <?php echo  $normal; ?>" <?php  if($res_ed['priority'] == '3') { echo 'checked'; } ?> />
							  <label class=" control-label radio-inline">Special</label>
							</div>
					   
							<div class="col-sm-3">  
							  <input type="radio" class="form-control" name="priority" id="sspecial" value= 4 " <?php echo  $normal; ?>" <?php  if($res_ed['priority'] == '4') { echo 'checked'; } ?> />
							  <label class=" control-label radio-inline">Super Special</label>
							</div>
		  
						  </div>
					  </div>
					</div>  
					
					
					
				  
					<div class="form-group">
					  <label class="col-sm-2 control-label">Status</label>
					  <div class="col-sm-4 p-t-8">
						  <div class="icheck">
							<label>
							  <input type="checkbox" id="chkstatus" name="chkstatus" <?php echo $chk; ?> />
							  <a data-original-title="Check this box to make active. Uncheck for inactive" style="color:#000;cursor:pointer;" data-toggle="tooltip" title=""><img src="images/BlueQuestion.png" style="vertical-align: sub;"></a>
							</label>
						  </div>   
					  </div>
					</div>
					
				   
					<div class="form-group m-b-0">
						<div class="col-sm-offset-2 col-sm-8">
							<button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmt('frmtestmanagement','testmanagement_actions.php','jvalidate','testmanagement','testmanagement_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
							<button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmtestmanagement','jvalidate','testmanagement','testmanagement_mng.php');" >Cancel</button>
						</div>
					</div>
																 
					</form>
				</div> <!-- panel-body -->
			</div> <!-- panel -->	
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