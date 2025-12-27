<?php 
$menudisp = "banner";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeBanner($db,'');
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

$str_ed = "select * from ".tbl_banner." where isactive != '2' and bid = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['bid'];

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
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Banner</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmountry" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Section / Page *</label>
                   <div class="col-md-4">
                    <?php   echo getsection_list($db,'section','required',$res_ed['secid'],'value');?> 
                  </div>
                  </div>
				  
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Title</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="title" id="title" value="<?php echo $res_ed['title']; ?>" />
					   </div>
                    </div>  
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">URL</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="url" id="url" value="<?php echo $res_ed['url']; ?>" />
					   </div>
                    </div>  
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Liners</label>
                      <div class="col-sm-4">
					    <textarea class="form-control" required name="liners" id="liners"><?php echo $res_ed['liners']; ?></textarea>
					   </div>
                    </div>  
					
					<div class="form-group">
                                        <label class="col-md-2 control-label">Image</label>
                                        <div class="col-sm-4 userinfo-photo">					    
																	
							<input id="image" name="image" type="file"  class="form-control" data-show-upload="false" data-show-caption="true" accept="image/jpeg,image/png,jpg|png" />
												
												Allowed Extension ( jpg, png, gif )
										  </div>
										  <div class="col-md-4"><?php 
											if (!empty($res_ed['image']) && ($act == 'update')) { 
											  ?>
													   <img id="preview_img" src="<?php echo image_baseurl; ?>banner/<?php echo $res_ed['image']; ?>" width="35px" align="absmiddle"/>
											   <?php
											   }
											   
											 
											 ?></div>
                                    </div>
					
					
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Sorting Order</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control" name="sortingorder" id="sortingorder" value="<?php echo $res_ed['sortingorder']; ?>" onkeypress="return isNumber(event)" />
						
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
									 
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmtWithImg('frmbanner','banner_actions.php','jvalidate','banner','banner_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmbanner','jvalidate','banner','banner_mng.php');" >Cancel</button>
                    	 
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