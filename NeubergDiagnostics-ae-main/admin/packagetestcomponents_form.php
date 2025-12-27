<?php 
$menudisp = "packagemanagement";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmePackageManagement($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public1_url."error.php");
}
//check permission - END


$package='';
if($_REQUEST['package']!=''){
	$package =base64_decode($_REQUEST['package']);
	}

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

$str_ed = "select * from ".tbl_packagetestcomponents." where isactive != '2' and ptcid = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['ptcid'];

//$ciid_id = $res_ed['ciid'];
//$v = explode(",",$ciid_id);


if($package==''){
   $package = $res_ed['pmid'];
  }  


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
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Package Component Management</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmpackagemanagement" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                    <input type="hidden" name="package" value="<?php echo $package; ?> "  />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				   
				   
				   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Choose Location *</label>
                   <div class="col-md-4">
                    <?php // echo getcity_list($db,'location','required',$res_ed['ciid'],'value'); ?> 
                    
                    <?php  
					 /* if($act == "insert")
					     echo getSelectBox_Center($db, 'location[]', 'required  ',$res_ed['ciid'], 'multiple '.$disab,$res_ed['ciid']);
					  
					  else*/
					  
					  
					  echo getLocation_list($db, 'location', 'required  ',$res_ed['ciid'], 'value');
					  
					
					   ?>
                  
                    
                    
                  </div>
                  </div>
				   
				  
                   

                      <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Test Components *</label>
                   <div class="col-md-4">
                    <?php  // echo getestcomponents_list($db,'testcomponents','required',$res_ed['tmid'],'value'); ?> 
                     <?php  // echo gettestmanagement_list_multiselect($db, 'testcomponents[]', 'required  ',$res_ed['tmid'], 'multiple '.$disab,$res_ed['tmid']);?>
                     
                     
                     <?php 	if(isset($res_ed['tmid']) && !empty($res_ed['tmid'])){ ?>
                                   <?php //echo gettestmanagement_list_multiselect($db, 'testcomponents[]', 'required  ',$res_ed['tmid'], 'multiple '.$disab,$res_ed['tmid'] ,$res_ed['ciid'] );?>
                     
                     <?php echo gettestmanagement_list_multiselect($db, 'testcomponents[]', '',$res_ed['tmid'], 'multiple '.$disab,$res_ed['tmid'] ,$res_ed['ciid'] );?>
                     
                     <?php }  else { ?>
                      <?php /*?>  <select class='form-control select2 jsrequired' id='testcomponents' name='testcomponents[]' multiple "<?php $onchange ?>"><?php */?>
                     <select class='form-control select2 ' id='testcomponents' name='testcomponents[]' multiple "<?php $onchange ?>">
                    
									<option value="">Select</option>
								</select>
                    <?php } ?>
                    
                  </div>
                  </div>		
                  
                  <div class="form-group">
                      <label class="col-sm-2 control-label">Optional Price </label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control " name="optional_price" id="optional_price" value="<?php echo $res_ed['optional_price']; ?>"   onkeypress="return isNumberWithDOt(event)"/>
					   </div>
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
                    
                    	
                        
                              <div class="form-group">
                                        <label class="control-label col-md-2">Meta Title</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                  <input id="meta_title" autocomplete="off" name="meta_title" value="<?php echo $res_ed['meta_title']; ?>" placeholder="Meta Title" class="form-control"  type="text"  />
                                            </div>	
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="control-label col-md-2">Meta Keyword</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                           <input id="meta_keyword" autocomplete="off" name="meta_keyword" value="<?php echo $res_ed['meta_keyword']; ?>" placeholder="Meta Keyword"  class="form-control"   type="text"  />
                                             </div>	
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="control-label col-md-2">Meta Description</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                            <textarea class="form-control" cols=40 rows=5 id="meta_desc" name="meta_desc"><?php echo $res_ed['meta_desc']; ?></textarea>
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
									 
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmtWithImg('frmpackagetestcomponents','packagetestcomponents_actions.php','jvalidate','package Test Components','packagemanagement_details.php?id=<?php echo base64_encode($package);?>');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmpackagetestcomponents','jvalidate','package Test Components','packagemanagement_details.php?id=<?php echo base64_encode($package);?>');" >Cancel</button>
                    	 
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
	


$(function(){		
	$("#location").change(function(){
		
	
			
		if($(this).val() !=''){
		   $.ajax({
				url: 'ajax_actions.php',
				type: 'POST',
				dataType : 'json',
				data: 'action=get_testComponents&location='+$(this).val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
					$("#testcomponents").html(response.rslt);
					$("#testcomponents").select2("val", "");	
				
				}
				
			});    
		}      
	});	
	
	});
</script>