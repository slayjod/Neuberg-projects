<?php 
$menudisp = "role";
include "includes/header.php"; 

include "includes/Mdme-functions.php";


$mdme = getMdmeRole($db,'');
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

$str_ed = "select * from ".TPLPrefix."roles where IsActive != '2' and RoleId = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['RoleId'];

$chk='';
if($res_ed['IsActive']=='1')
{
	$chk='checked';
}

$Allper='';
if($res_ed['IsAccessALL']=='1')
{
	$Allper='checked';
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
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> User Information</h3></div>
                            <div class="panel-body">
                                 <form id="jvalidate" name="frmRole" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				
				   
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Role Name</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="txtRoleName" id="txtRoleName" value="<?php echo $res_ed['RoleName']; ?>" />
                      </div>
                    </div>   
					
				
					
                   <div class="form-group">
                      <label class="col-sm-2 control-label">Status</label>
                      <div class="col-sm-4 p-t-8">
                          <div class=" icheck">
							<label>
							  <input type="checkbox" id="chkstatus" name="chkstatus" <?php echo $chk; ?> />
							  <a data-original-title="Check this box to make Active. Uncheck for inactive" style="color:#000;cursor:pointer;" data-toggle="tooltip" title=""><img src="images/BlueQuestion.png" style="vertical-align: sub;"></a>
							</label>
						  </div>   
                      </div>
                    </div>
									
									<div class="form-group m-b-0">
                                        <div class="col-sm-offset-2 col-sm-9">
										<button class="btn submit-btn waves-effect waves-light"  
										type="button" onClick="javascript:funSubmt('frmRole','roleinfo_actions.php','jvalidate','role','roleinfo_mng.php');"><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
							
                                        <button class="btn grey waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmRole','jvalidate','role','roleinfo_mng.php');">Cancel</button>
                    
                     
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


