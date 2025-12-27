<?php 
$menudisp = "areacode";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeAreaPost($db,'');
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

$str_ed = "select * from ".tbl_areapost." where isactive != '2' and apid = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['apid'];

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
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Area Post</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmountry" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Country Name *</label>
                   <div class="col-md-4">
                   
                    <?php   echo getcountry_list($db,'countryid','required',$res_ed['cid']);?> 
                  </div>
                  </div>
				  
				    <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">State Name *</label>
                   <div class="col-md-4">
                    <?php  // echo getstate_list($db,'stateid','required',$res_ed['sid'],'value');?> 
                    <?php 
								if(isset($res_ed['cid']) && !empty($res_ed['cid'])){
									echo getstate_list($db,'stateid','required',$res_ed['sid'],'',$res_ed['cid']);
								}
								else{
							?>
									<select name="stateid" id="stateid" class="form-control select2 jsrequired">
										<option value="">Select</option>
									</select>
							<?php 
								}
							?>
                  </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">City Name *</label>
                   <div class="col-md-4">
                   
                   <?php 
							if(isset($res_ed['sid']) && !empty($res_ed['sid'])){
								//echo getSelectBox_citylist($db,'cityid','jsrequired',$res_ed['cityid'],'',$res_ed['stateid']);
								
								echo getcity_list($db,'cityid','jsrequired',$res_ed['ciid'],'',$res_ed['sid']);
							}
							else{
							?>
								<select name="cityid" id="cityid" class="form-control select2 jsrequired">
									<option value="">Select</option>
								</select>
							<?php 
							}
							?>
                    <?php  // echo getcity_list($db,'cityid','required',$res_ed['ciid'],'value');?> 
                  </div>
                  </div>
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Area Name</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="areaname" id="areaname" value="<?php echo $res_ed['areaname']; ?>" />
					   </div>
                    </div>  
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Post Code</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="postcode" id="postcode" value="<?php echo $res_ed['postcode']; ?>" />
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
									 
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmt('frmarea','areapostcode_actions.php','jvalidate','area','areapostcode_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmarea','jvalidate','area','areapostcode_mng.php');" >Cancel</button>
                    	 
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

$(function(){	

	$("#countryid").change(function(){
		if($(this).val() !=''){
		   $.ajax({
				url: 'ajax_actions.php',
				type: 'POST',
				dataType : 'json',
				data: 'action=country_state&country='+$(this).val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
					$("#stateid").html(response.rslt);
					$("#stateid").select2("val", "");	
					
					$("#cityid").html('<option value="">Select</option>');
					$("#cityid").select2("val", "");	
				}
				
			});    
		}      
	});	
	
		
	
	$("#stateid").change(function(){
		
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
					$("#cityid").html(response.rslt);
					$("#cityid").select2("val", "");	
				}				
			});    
		}      
	});

});


	$(document).ready(function(){	

	$('[data-toggle="tooltip"]').tooltip();
		
	});
	
	
	
/*function statechange() {
	//alert("state");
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
	}
	
	
	function cityfunction() {
		//var val= $("#state").val();
		var val=document.getElementById("state").value;
	alert("city");
		var dataString = 'action=state_city&val='+ val;	
		$.ajax({
			type: "POST",
			url: "ajax_actions.php",
			dataType   : 'json',
			data:  dataString,
			cache: false,
			success: function(response)			
			{
                				
				$("#city").html(response.rslt);					
				$("#city").select2('val','');
			}
		});
	}*/
	
</script>