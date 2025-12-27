<?php 
$menudisp = "country";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeCountry($db,'');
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

$str_ed = "select * from ".tbl_country." where isactive != '2' and cid = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['cid'];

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



<!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Country</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmountry" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Country Name</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="countryname" id="countryname" value="<?php echo $res_ed['countryname']; ?>" />
					   </div>
					  <a data-original-title="Type your country name. Avoid Duplicate entries" style="color:#000;cursor:pointer;" data-toggle="tooltip" title=""><img src="images/BlueQuestion.png" style="vertical-align: sub;margin-top: 5px;"></a>
                    </div>  
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">ISO Code(3 digit)</label>
                      <div class="col-sm-4">					  
						 <input type="text" class="form-control jsrequired" name="isocodethree" id="isocodethree" value="<?php echo $res_ed['isocodethree']; ?>" />						
                      </div>
                    </div>  
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">ISO Code(2 digit)</label>
                      <div class="col-sm-4">					  
						 <input type="text" class="form-control jsrequired" name="isocodetwo" id="isocodetwo" value="<?php echo $res_ed['isocodetwo']; ?>" />					
                      </div>
                    </div>  
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Dial Code</label>
                      <div class="col-sm-4">					  
						 <input type="text" class="form-control jsrequired" name="dialcode" id="dialcode" value="<?php echo $res_ed['dialcode']; ?>" />					
                      </div>
                    </div>  
                     <!--
					<div class="form-group">
                      <label class="col-sm-2 control-label">Sorting Order</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control" name="txtSortingorder" id="txtSortingorder" value="<?php echo $res_ed['SortingOrder']; ?>" onkeypress="return isNumber(event)" />
						
                      </div>
					  <a data-original-title="Prioritize your item by giving number Eg., Type 1 If menu need to come first(Avoid Duplicate entries)" style="color:#000;cursor:pointer;" data-toggle="tooltip" title=""><img src="images/BlueQuestion.png" style="vertical-align: sub;margin-top: 5px;"></a>
                    </div>  					
					-->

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
									 
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmt('frmcountry','country_actions.php','jvalidate','country','country_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmcountry','jvalidate','country','country_mng.php');" >Cancel</button>
                    	 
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