<?php 
$menudisp = "managelab";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeManagelab($db,'');
include_once "includes/pagepermission.php";

	$disp_qua_cnt=1;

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

$str_ed = "select * from ".tbl_managelab." where isactive != '2' and mlid = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['mlid'];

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
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Manage Lab</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmmanagelab" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				   
				   <div class="form-group">
                      <label class="col-sm-2 control-label">Lab Name *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="labname" id="labname" value="<?php echo $res_ed['labname']; ?>" />
					   </div>
                    </div> 
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Address</label>
                      <div class="col-sm-4">
					    <textarea class="form-control"  name="address" id="address"><?php echo $res_ed['address']; ?></textarea>
					   </div>
                    </div>  
				   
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
									echo getstate_list($db,'stateid','required',$res_ed['sid']);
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
								
								echo getcity_list($db,'cityid','jsrequired',$res_ed['ciid']);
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
                    <label class="col-md-2 control-label" for="example-email">Locality Name *</label>
                   <div class="col-md-4">
				   
                    <?php  //echo getcity_list($db,'location','required',$res_ed['ciid'],'value'); ?> 
					<?php 
							if(isset($res_ed['ciid']) && !empty($res_ed['ciid'])){
								//echo getSelectBox_citylist($db,'cityid','jsrequired',$res_ed['cityid'],'',$res_ed['stateid']);
								
								echo getareapostcode_list($db,'areacodeid','jsrequired',$res_ed['apid']);
							}
							else{
							?>
								<select name="areacodeid" id="areacodeid" class="form-control select2 jsrequired">
									<option value="">Select</option>
								</select>
							<?php 
							}
							?>
					
                  </div>
                  </div>
                     
					  <div class="form-group">
                      <label class="col-sm-2 control-label">Google Map</label>
                      <div class="col-sm-4">
					    <textarea class="form-control"  name="googlemap" id="googlemap"><?php echo $res_ed['googlemap']; ?></textarea>
					   </div>
                    </div>  

					<div class="form-group">
                      <label class="col-sm-2 control-label">Near By *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="nearby" id="nearby" value="<?php echo $res_ed['nearby']; ?>" />
					   </div>
                    </div> 
					
					
					
					 <div class="form-group">
                  <label class="col-md-2 control-label">Timing</label>
                  <div class="col-sm-4 userinfo-photo">
                    <table class="table table-striped table-bordered" width="50%" id="iaddedRowsa">
                      <tr>
                        <td>Title</td>
                        <td>&nbsp;</td>
                      </tr>
                      <?php if($act != "update"){?>
                      <tr>
                        <td><input type="text" class="form-control" name="artist0" id="artist0" >
						  <?php echo getweeks_list($db,'areacodeid','jsrequired',$res_ed['apid']); ?>
                          <input type="hidden" name="inpcoua" id="inpcoua" value="0" /></td>
                        <td><span style="font:normal 12px agency, arial; color:blue; text-decoration:underline; cursor:pointer;" onClick="inaddMoreRowsa()"> <i class="fa fa-plus"></i> </span></td>
                      </tr>
                      <?php }
					  
					  else{			 
				 			$m = 0;
							$n = 0;  
							$artist = $db->get_rsltset("select * from ".tbl_preferredsolt_time."  where bcid = '".$res_ed['bcid']."'  and isactive = 1");
				 			if(count($artist) > 0){
								foreach($artist as $art){?>
                      <tr id="rowCounta<?php echo $m;?>">
                        <td><input type="text" class="form-control" name="artist<?php echo $n;?>" id="artist<?php echo $n;?>" value="<?php echo $art['preferredsolt'];?>">
						<?php echo getweeks_list($db,'areacodeid','jsrequired',$art['apid']); ?>
                          <input type="hidden" name="dataclienta<?php echo $n;?>" id="adataclient<?php echo $n;?>" value="<?php echo $art['pstid']?>" /></td>
                          
                          <?php if($m == 0){?>
		            <td>
                    	<span style="font:normal 12px agency, arial; color:blue; text-decoration:underline; cursor:pointer;" onClick="inaddMoreRowsa()"><i class="fa fa-plus"></i></span>
                        &nbsp;<span style="font:normal 12px agency, arial; color:blue; text-decoration:underline; cursor:pointer;" onClick="removedatabasea('<?php echo $art['pstid']?>','<?php echo $art['bcid']?>',1)">
                                <i class="fa fa-minus"></i></span>
                                
                    </td>
		            <?php } if($m > 0){?>
                 	<td>
                        <span style="font:normal 12px agency, arial; color:blue; text-decoration:underline; cursor:pointer;" onClick="inaddMoreRowsa()">
                        <i class="fa fa-plus"></i></span>&nbsp;<span style="font:normal 12px agency, arial; color:blue; text-decoration:underline; cursor:pointer;" onClick=" removedatabasea('<?php echo $art['pstid']?>','<?php echo $art['bcid']?>',0)">
                                <i class="fa fa-minus"></i></span>
                    </td>
            <?php }?>
            
             
                        
                      </tr>
                      <?php $m++;$n++;}?>
                      <input type="hidden" name="inpcoua" id="inpcoua" value="<?php echo count($artist)-1;?>" />
                      <?php }
					  else{?>
                      <tr>
                         <td><input type="text" class="form-control" name="artist0" id="artist0" >
						 <?php echo getweeks_list($db,'areacodeid','jsrequired',$res_ed['apid']); ?>
                          <input type="hidden" name="inpcoua" id="inpcoua" value="0" /></td>
                        <td><span style="font:normal 12px agency, arial; color:blue; text-decoration:underline; cursor:pointer;" onClick="inaddMoreRowsa()"> <i class="fa fa-plus"></i></span></td>
                      </tr>
                      <?php }}?>
                    </table>
                  </div>
                </div>
                
                
                <div class="form-group">
                      <label class="col-sm-2 control-label">Landline No *</label>
                      <div class="col-sm-1">
					    <input type="text" class="form-control jsrequired" name="contry_code" id="contry_code" value="<?php echo $res_ed['contry_code']; ?>" />
					   </div>
                       <div class="col-sm-1">
					    <input type="text" class="form-control jsrequired" name="city_code" id="city_code" value="<?php echo $res_ed['city_code']; ?>" />
					   </div>
                       <div class="col-sm-2">
					    <input type="text" class="form-control jsrequired" name="phone_num[]" id="phone_num" value="<?php echo $res_ed['phone_num']; ?>" />
					   </div>
                       
                        <div class="col-sm-1">
					       <a class="add-btn" href="javascript:void(0);" onClick="addLandline();"><i class="fa fa-plus"></i> Add  </a>
                    
					<input type="hidden" name="ChildLandlinerowcnt" id="ChildLandlinerowcnt" value="<?php echo $disp_qua_cnt; ?>" />	
					   </div>
                       
                    </div> 
                    
                     <div class="add-row-block clearfix" id="dvChildLandlineList"></div>
                     
                     
                       <div class="form-group">
                      <label class="col-sm-2 control-label">Mobile No *</label>
                      <div class="col-sm-1">
					    <input type="text" class="form-control jsrequired" name="contry_code" id="contry_code" value="<?php echo $res_ed['contry_code']; ?>" />
					   </div>
                      
                       <div class="col-sm-3">
					    <input type="text" class="form-control jsrequired" name="mobile_num[]" id="mobile_num" value="<?php echo $res_ed['mobile_num']; ?>" />
					   </div>
                       
                        <div class="col-sm-1">
					       <a class="add-btn" href="javascript:void(0);" onClick="addMobile();"><i class="fa fa-plus"></i> Add  </a>
                    
					<input type="hidden" name="ChildMobilerowcnt" id="ChildMobilerowcnt" value="<?php echo $disp_qua_cnt; ?>" />	
					   </div>
                       
                    </div> 
                    
                     <div class="add-row-block clearfix" id="dvChildMobileList"></div>
                     
                     
                   
                   
                    
					
					
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Contact Person *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="contactperson" id="contactperson" value="<?php echo $res_ed['contactperson']; ?>" />
					   </div>
                    </div> 
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Email ID *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="email" id="email" value="<?php echo $res_ed['email']; ?>" />
					   </div>
                    </div> 
                    
                    
					
				   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Specialty *</label>
                   <div class="col-md-4">
                    <?php   echo getspecialty_list_multiselect($db, 'specialty[]', 'required  ',$res_ed['specialty'], 'multiple '.$disab,$res_ed['specialty']);?>
                    <?php  // echo getspecialty_list($db,'specialty','required',$res_ed['spcid'],'value'); ?> 
                  </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Department *</label>
                   <div class="col-md-4">
                    <?php   echo getdepartment_list_multiselect($db, 'department[]', 'required  ',$res_ed['department'], 'multiple '.$disab,$res_ed['department']);?>
                    <?php  //echo getdepartment_list($db,'department','required',$res_ed['depid'],'value'); ?> 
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
	
	
	$("#cityid").change(function(){
		
		//alert($('#stateid').val() );
		if($(this).val() !=''){
		   $.ajax({
				url: 'ajax_actions.php',
				type: 'POST',
				dataType : 'json',
				data: 'action=city_area&val='+$(this).val(),
				beforeSend: loading(),
				success: function(response) {	 														
					unloading();										
					$("#areacodeid").html(response.rslt);
					$("#areacodeid").select2("val", "");	
				}				
			});    
		}      
	});

});



var irowCounta = 1;
function inaddMoreRowsa() {
irowCounta ++;
var inpcousa = Number($("#inpcoua").val()) + 1;
$("#inpcoua").val(inpcousa);
/*

var irecRowa='<tr id="rowCounta'+inpcousa+'"><td><input type="hidden" name="inpcoua" id="inpcoua" value="'+inpcousa+'" /><input type="text" class="form-control" name="artist'+inpcousa+'" id="artist'+inpcousa+'" >'+<?php echo getweeks_list($db,"areacodeid","jsrequired","1"); ?>+' </td><td><a href="javascript:void(0);" onclick="inaddMoreRowsa('+inpcousa+');"><i class="fa fa-plus"></i></a>&nbsp;<a href="javascript:void(0);" onclick="inremoveRowa('+inpcousa+');"><i class="fa fa-minus"></i></a></td></tr>';
*/
 var irecRowa="<tr id='rowCounta"+inpcousa+"'><td><input type='hidden' name='inpcoua' id='inpcoua' value='"+inpcousa+"' /><input type='text' class='form-control' name='artist"+inpcousa+"' id='artist"+inpcousa+"' ><?php echo getweeks_list($db,'areacodeid','jsrequired',$res_ed['apid']); ?> </td><td><a href='javascript:void(0);' onclick='inaddMoreRowsa("+inpcousa+");'><i class='fa fa-plus'></i></a>&nbsp;<a href='javascript:void(0);' onclick='inremoveRowa("+inpcousa+");'><i class='fa fa-minus'></i></a></td></tr>";
 /*
 var irecRowa="<tr id='rowCounta"+inpcousa+"'><td><input type='hidden' name='inpcoua' id='inpcoua' value='"+inpcousa+"' /><input type='text' class='form-control' name='artist"+inpcousa+"' id='artist"+inpcousa+"' ><select  class='form-control select2 jsrequired' id='areacodeid' name='areacodeid'   ><option value=''>Select..</option><option value=1>Weekdays</option><option value=2 >Weekend</option></select></td><td><a href='javascript:void(0);' onclick='inaddMoreRowsa("+inpcousa+");'><i class='fa fa-plus'></i></a>&nbsp;<a href='javascript:void(0);' onclick='inremoveRowa("+inpcousa+");'><i class='fa fa-minus'></i></a></td></tr>";
*/
	jQuery('#iaddedRowsa').append(irecRowa);		
}

function inremoveRowa(iremoveNuma) {
  irowCounta --;
  jQuery('#rowCounta'+iremoveNuma).remove();
  var inpcousa = Number($("#inpcoua").val());
}


function removedatabasea(id,residencyid,forid){
  	 	$.ajax({		
				url        : 'bookingconfig_actions.php',
				method     : 'POST',
				dataType   : 'json',		
				data 	   : 'action=del&residencyid='+residencyid+'&id='+id+'&forid='+forid,				
				beforeSend: function() {
					loading();
				},
				success: function(response){ 
					unloading();
					if(response == 1){
						$("#iaddedRowsa").load(location.href+" #iaddedRowsa","");				
					}
				}		
		}); 		
			
	}	



	$(document).ready(function(){	

	$('[data-toggle="tooltip"]').tooltip();
		
	});
	
	
	
	 function addLandline(){

	var rowLandline = $('#ChildLandlinerowcnt').val();	


   var dynamic_html='<div style="clear:both" class="add-row" id="ChildLandlinerowcntrow-'+rowLandline+'"><div class="form-group"><label class="col-sm-2 control-label">Landline No *</label><div class="col-sm-1"><input type="text" class="form-control jsrequired" name="contry_code" id="contry_code" value="<?php echo $res_ed['contry_code']; ?>" /></div><div class="col-sm-1"><input type="text" class="form-control jsrequired" name="city_code" id="city_code" value="<?php echo $res_ed['city_code']; ?>" /></div><div class="col-sm-2"><input type="text" class="form-control jsrequired" name="phone_num[]" id="phone_num" value="<?php echo $res_ed['phone_num']; ?>" /></div><div class="col-sm-1"><a class="add-btn" href="javascript:void(0);" onClick="addLandline();"><i class="fa fa-plus"></i> Add  </a><input type="hidden" name="ChildLandlinerowcnt" id="ChildLandlinerowcnt" value="<?php echo $disp_qua_cnt; ?>" />&nbsp;<a class="del-btn" href="javascript:void(0);" onclick="deleteLandline('+rowLandline+');"><i class="fa fa-trash-o"></i> delete</a></div></div></div>';
  
  
	
	$( "#dvChildLandlineList" ).append(dynamic_html);	
	rowLandline = parseInt(rowLandline)+1;	
	$('#ChildLandlinerowcnt').val(rowLandline);
}
function deleteLandline(rowLandline){
	
      document.getElementById("ChildLandlinerowcntrow-"+rowLandline).remove();	  
}


 function addMobile(){

	var rowMobile = $('#ChildMobilerowcnt').val();	


   var dynamic_html='<div style="clear:both" class="add-row" id="ChildMobilerowcntrow-'+rowMobile+'"><div class="form-group"><label class="col-sm-2 control-label">Mobile No *</label><div class="col-sm-1"><input type="text" class="form-control jsrequired" name="contry_code" id="contry_code" value="<?php echo $res_ed['contry_code']; ?>" /></div><div class="col-sm-3"><input type="text" class="form-control jsrequired" name="mobile_num[]" id="mobile_num" value="<?php echo $res_ed['mobile_num']; ?>" /></div><div class="col-sm-1"><a class="add-btn" href="javascript:void(0);" onClick="addMobile();"><i class="fa fa-plus"></i> Add  </a><input type="hidden" name="ChildMobilerowcnt" id="ChildMobilerowcnt" value="<?php echo $disp_qua_cnt; ?>" />&nbsp;<a class="del-btn" href="javascript:void(0);" onclick="deleteMobile('+rowMobile+');"><i class="fa fa-trash-o"></i> delete</a></div></div></div>';
  
  
	
	$( "#dvChildMobileList" ).append(dynamic_html);	
	rowMobile = parseInt(rowMobile)+1;	
	$('#ChildMobilerowcnt').val(rowMobile);
}
function deleteMobile(rowMobile){
	
      document.getElementById("ChildMobilerowcntrow-"+rowMobile).remove();	  
}




</script>