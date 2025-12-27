<?php 
$menudisp = "jobfunction";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeJobFunc($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public_url."error.php");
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

$str_ed = "select * from ".tbl_jobfunction." where IsActive != '2' and JobId = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['JobId'];

$chk='';
if($res_ed['IsActive']=='1')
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

	   
	   
  		  <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"> <?php echo $operation; ?> Job Function    </h3></div>
                            <div class="panel-body">
                          <form id="jvalidate" name="frmJob" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Function Name</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="txtjobname" id="txtjobname" value="<?php echo $res_ed['JobName']; ?>" />
                      </div>
                    </div>  
					
							
                   <div class="form-group">
                      <label class="col-sm-2 control-label">Status</label>
                      <div class="col-sm-4">
                          <div class="checkbox icheck">
							<label>
							  <input type="checkbox" id="chkstatus" name="chkstatus" <?php echo $chk; ?> />
							</label>
						  </div>   
                      </div>
                    </div>
                    
					<div class="form-group m-b-0">
                                        <div class="col-sm-offset-2 col-sm-8">
										
										 
                    <button class="btn submit-btn waves-effect waves-light" type="button" onClick="javascript:funSubmt('frmJob','jobfunction_actions.php','jvalidate','jobfunction','jobfunction_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					<button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmJob','jvalidate','jobfunction','jobfunction_mng.php');" >Cancel</button>
					
										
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
          
<?php include "includes/footer.php"; ?>  	


