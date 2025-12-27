<?php 
$menudisp = "city";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeCity($db,'');
include_once "includes/pagepermission.php";


$getsize = getimagesize_large($db,'bannerimage','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];

$getsize1 = getimagesize_large($db,'location_logo','large');
$imageval1 = explode('-',$getsize1);
$imgheight1 = $imageval1[1];
$imgwidth1 = $imageval1[0];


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

$str_ed = "select * from ".tbl_city." where isactive != '2' and ciid = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['ciid'];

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
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> City</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmountry" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Country Name *</label>
                   <div class="col-md-4">
                    <?php   echo getcountry_list($db,'country','required',$res_ed['cid'],'value');?> 
                  </div>
                  </div>
				  
				   <?php /*?> <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">State Name *</label>
                   <div class="col-md-4">
                    <?php   echo getstate_list($db,'state','required',$res_ed['sid'],'value',$res_ed['cid']);?> 
                  </div>
                  </div>
                    <?php */?>
                    
                    <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">State Name *</label>
                   <div class="col-md-4">
                    <?php  // echo getstate_list($db,'stateid','required',$res_ed['sid'],'value');?> 
                    <?php 
								if(isset($res_ed['cid']) && !empty($res_ed['cid'])){
									echo getstate_list($db,'state','required',$res_ed['sid'],'',$res_ed['cid']);
								}
								else{
							?>
									<select name="state" id="state" class="form-control select2 jsrequired">
										<option value="">Select</option>
									</select>
							<?php 
								}
							?>
                  </div>
                  </div>
                  
                    <div class="form-group">
                      <label class="col-sm-2 control-label">City Name *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="cityname" id="cityname" value="<?php echo $res_ed['cityname']; ?>" />
					   </div>
					  <a data-original-title="Type your State name. Avoid Duplicate entries" style="color:#000;cursor:pointer;" data-toggle="tooltip" title=""><img src="images/BlueQuestion.png" style="vertical-align: sub;margin-top: 5px;"></a>
                    </div>  
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Tele Code *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="telecode" id="telecode" value="<?php echo $res_ed['telecode']; ?>" />
					   </div>
					 
                    </div>  
                    
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Call Us *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" onkeypress="return isNumberWithDOtAddSpace(event)"name="call_us" id="call_us" value="<?php echo $res_ed['call_us']; ?>" />
					   </div>
					 
                    </div>
					
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Mail BCC Email *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control " name="aemailid" id="aemailid" value="<?php echo $res_ed['aemailid']; ?>" />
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
                                        <label class="col-md-2 control-label">Banner Image</label>
                                        <div class="col-sm-4 userinfo-photo">					    
																	
							<input id="banner_photo" name="banner_photo" type="file"  class="form-control" data-show-upload="false" data-show-caption="true" accept="image/jpeg,image/png,jpg|png" />
												
												Allowed Extension ( jpg, png, gif )<br/>
                                                   Image Size should be <?php echo $imgwidth .' * '. $imgheight;?>
										  </div>
										  <div class="col-md-4"><?php 
											if (!empty($res_ed['banner_photo']) && ($act == 'update')) { 
											  ?>
													   <img id="preview_img" src="../uploads/bannerimage/large/<?php echo $res_ed['banner_photo']; ?>" width="35px" align="absmiddle"/>
											   <?php
											   }
											   else{  ?>
												
											   <?php }
											 
											 ?></div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="col-md-2 control-label">Location logo</label>
                                        <div class="col-sm-4 userinfo-photo">					    
																	
							<input id="location_logo" name="location_logo" type="file"  class="form-control" data-show-upload="false" data-show-caption="true" accept="image/jpeg,image/png,jpg|png" />
												
												Allowed Extension ( jpg, png, gif )<br/>
                                                   Image Size should be <?php echo $imgwidth1 .' * '. $imgheight1;?>
										  </div>
										  <div class="col-md-4"><?php 
											if (!empty($res_ed['location_logo']) && ($act == 'update')) { 
											  ?>
													   <img id="preview_img" src="../uploads/locationlogo/large/<?php echo $res_ed['location_logo']; ?>" width="35px" align="absmiddle"/>
											   <?php
											   }
											   else{  ?>
												
											   <?php }
											 
											 ?></div>
                                    </div>
                                    
                                    
                                    <div class="payment_section" >
                                    
                                    <div class="form-group">
                                        <label class="control-label col-md-2">Merchant Id</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                  <input id="merchant_id" autocomplete="off" name="merchant_id" value="<?php echo $res_ed['merchant_id']; ?>" placeholder="Merchant Id" class="form-control"  type="text"  />
                                            </div>	
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="control-label col-md-2">Working Key</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                           <input id="working_key" autocomplete="off" name="working_key" value="<?php echo $res_ed['working_key']; ?>" placeholder="Working Key"  class="form-control"   type="text"  />
                                             </div>	
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="control-label col-md-2">Access Code</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                           <input id="access_code" autocomplete="off" name="access_code" value="<?php echo $res_ed['access_code']; ?>" placeholder="Access Code"  class="form-control"   type="text"  />
                                             </div>	
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label class="control-label col-md-2">Currency</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                           <input id="currency" autocomplete="off" name="currency" value="<?php echo $res_ed['currency']; ?>" placeholder="Currency"  class="form-control"   type="text"  />
                                             </div>	
                                        </div>
                                    </div>
                                    
                                    
                                     <div class="form-group">
                                        <label class="control-label col-md-2">Language</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                           <input id="language" autocomplete="off" name="language" value="<?php echo $res_ed['language']; ?>" placeholder="Language"  class="form-control"   type="text"  />
                                             </div>	
                                        </div>
                                    </div>
                                    
                                    
                                    <div class="form-group">
                                        <label class="control-label col-md-2">Payment Redirect url</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                           <input id="redirecturl" autocomplete="off" name="redirecturl" value="<?php echo $res_ed['redirecturl']; ?>" placeholder="Payment Redirect url"  class="form-control"   type="text"  />
                                             </div>	
                                        </div>
                                    </div>
                                    
                                    
                                    
                                    </div>
                                    <div class="meta_tag_for_find_a_lab" >
                                    
                                     <div class="form-group">
                                        <label class="control-label col-md-2">Meta Tag For Find Labs</label>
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
                                    
                                    </div>
                                    
                                    
                                    <div class="meta_tag_for_packages" >
                                    
                                     <div class="form-group">
                                        <label class="control-label col-md-2">Meta Tag For Packages</label>
                                      </div>
                                    
                                    <div class="form-group">
                                        <label class="control-label col-md-2">Meta Title</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                  <input id="package_meta_title" autocomplete="off" name="package_meta_title" value="<?php echo $res_ed['package_meta_title']; ?>" placeholder="Meta Title" class="form-control"  type="text"  />
                                            </div>	
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="control-label col-md-2">Meta Keyword</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                           <input id="package_meta_keyword" autocomplete="off" name="package_meta_keyword" value="<?php echo $res_ed['package_meta_keyword']; ?>" placeholder="Meta Keyword"  class="form-control"   type="text"  />
                                             </div>	
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="control-label col-md-2">Meta Description</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                            <textarea class="form-control" cols=40 rows=5 id="package_meta_desc" name="package_meta_desc"><?php echo $res_ed['package_meta_desc']; ?></textarea>
                                            </div>
                                        </div>
                                    </div>	
                                    
                                    </div>
                                    
                                    
                                    <div class="meta_tag_for_test" >
                                    
                                     <div class="form-group">
                                        <label class="control-label col-md-2">Meta Tag For Test</label>
                                      </div>
                                    
                                    <div class="form-group">
                                        <label class="control-label col-md-2">Meta Title</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                  <input id="test_meta_title" autocomplete="off" name="test_meta_title" value="<?php echo $res_ed['test_meta_title']; ?>" placeholder="Meta Title" class="form-control"  type="text"  />
                                            </div>	
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="control-label col-md-2">Meta Keyword</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                           <input id="test_meta_keyword" autocomplete="off" name="test_meta_keyword" value="<?php echo $res_ed['test_meta_keyword']; ?>" placeholder="Meta Keyword"  class="form-control"   type="text"  />
                                             </div>	
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="control-label col-md-2">Meta Description</label>
                                        <div class="col-md-4">
											<div class="input-icon right">
												<i class="fa"></i>
                                            <textarea class="form-control" cols=40 rows=5 id="test_meta_desc" name="test_meta_desc"><?php echo $res_ed['test_meta_desc']; ?></textarea>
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
							
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmtWithImg('frmcity','city_actions.php','jvalidate','city','city_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmcity','jvalidate','city','city_mng.php');" >Cancel</button>
                    	 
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
	
	
	/*function statechange() {
		var country = $("#country").val();
        var dataString = 'action=country_state&country='+ country;	
		$.ajax({
			type: "POST",
			url: "ajax_actions.php",
			dataType   : 'json',
			data:  dataString,
			cache: false,
			success: function(response)			
			{
                				
				$("#state").html(response.rslt);					
				$("#state").select2('val','');
			}
		});
	}*/
</script>

<script type="text/javascript">

$(function(){	

$("#country").change(function(){
		if($(this).val() !=''){
		   $.ajax({
				url: 'ajax_actions.php',
				type: 'POST',
				dataType : 'json',
				data: 'action=country_state&country='+$(this).val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
						$("#state").html(response.rslt);
					$("#state").select2("val", "");	
				}
				
			});    
		}      
	});	
	

	/*$("#country").change(function(){
		
	
			
		if($(this).val() !=''){
		   $.ajax({
				url: 'ajax_actions.php',
				type: 'POST',
				dataType : 'json',
				data: 'action=country_state&country='+$(this).val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
					$("#state").html(response.rslt);
					$("#state").select2("val", "");	
						
				}
				
			});    
		}      
	});	*/
	
		
	
	$("#state").change(function(){
		
		//alert($('#stateid').val() );
		if($(this).val() !=''){
		   $.ajax({
				url: 'ajax_actions.php',
				type: 'POST',
				dataType : 'json',
				data: 'action=state_city&val='+$(this).val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
					
				}				
			});    
		}      
	});

});

</script>