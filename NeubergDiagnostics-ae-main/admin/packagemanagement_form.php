<?php 
$menudisp = "packagemanagement";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmePackageManagement($db,'');
include_once "includes/pagepermission.php";

$getsize = getimagesize_large($db,'packagebannerimage','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];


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

$str_ed = "select * from ".tbl_packagemanagement." where isactive != '2' and pmid = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['pmid'];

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



<!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Package Management</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmpackagemanagement" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				   
				   <?php /*?>
				   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Choose Location *</label>
                   <div class="col-md-4">
                    <?php // echo getcity_list($db,'location','required',$res_ed['ciid'],'value'); ?> 
                    
                    <?php  
					  if($act == "insert")
					     echo getSelectBox_Center($db, 'location[]', 'required  ',$res_ed['ciid'], 'multiple '.$disab,$res_ed['ciid']);
					  
					  else
					  echo getcity_list($db, 'location', 'required  ',$res_ed['ciid'], 'value');
					
					   ?>
                  
                    
                    
                  </div>
                  </div><?php */?>
				   
				  
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Package Title *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="packagetitle" id="packagetitle" value="<?php echo $res_ed['packagetitle']; ?>" />
					   </div>
                    </div>

                   <?php /*?>   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Test Components *</label>
                   <div class="col-md-4">
                    <?php  // echo getestcomponents_list($db,'testcomponents','required',$res_ed['tmid'],'value'); ?> 
                     <?php   echo gettestmanagement_list_multiselect($db, 'testcomponents[]', 'required  ',$res_ed['tmid'], 'multiple '.$disab,$res_ed['tmid']);?>
                    
                    
                  </div>
                  </div>				<?php */?>	
                     
					  <div class="form-group">
                      <label class="col-sm-2 control-label">About Package</label>
                      <div class="col-sm-4">
					    <textarea class="form-control"  name="aboutpackages" id="aboutpackages"><?php echo $res_ed['aboutpackages']; ?></textarea>
					   </div>
                    </div>  

					<div class="form-group">
                      <label class="col-sm-2 control-label">Price *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="price" id="price" value="<?php echo $res_ed['price']; ?>"  onkeypress="return isNumberWithDOt(event)" />
					   </div>
                    </div> 
                    
                    
                    <div class="form-group">
                                        <label class="col-md-2 control-label">Banner Image</label>
                                        <div class="col-sm-4 userinfo-photo">					    
																	
							<input id="banner_photo" name="banner_photo" type="file"  class="form-control" data-show-upload="false" data-show-caption="true" accept="image/jpeg,image/png,jpg|png" />
												
												Allowed Extension ( jpg, png, gif )<br/>
                                                   Image Size should be <?php echo $imgwidth .' * '. $imgheight;?>
										  </div>
										  <div class="col-md-4"><?php 
											if (!empty($res_ed['banner_photo']) && ($act == 'update')) { 
											  ?>
													   <img id="preview_img" src="../uploads/packagebannerimage/large/<?php echo $res_ed['banner_photo']; ?>" width="35px" align="absmiddle"/>
											   <?php
											   }
											   else{  ?>
												
											   <?php }
											 
											 ?></div>
                                    </div>
                    
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Pdf </label>
                      <div class="col-sm-4">
					  <input class="form-control product_images " id="pdf" name="pdf" type="file" fi-type=".pdf"  accept=".pdf" >
                      
					   </div>
                       <div class="col-md-4">
                    <?php if (!empty($res_ed['pdf']) && ($act == 'update')) {?>
                     <a href="../uploads/packages/pdf/<?php echo $res_ed['pdftitle']; ?>" target="_blank"><?php echo $res_ed['pdf']; ?></a>
                    <?php  }?>
					</div>
                    </div> 
                    
              <!--        accept="application/pdf" -->
					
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
									 
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmtWithImg('frmpackage','packagemanagement_actions.php','jvalidate','package management','packagemanagement_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmpackage','jvalidate','package management','packagemanagement_mng.php');" >Cancel</button>
                    	 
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