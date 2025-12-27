<?php 
$menudisp = "bookingconfig";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeBookingconfig($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public1_url."error.php");
}
//check permission - END

$edit_id = 1;
$id=$_REQUEST['id'];
if($edit_id=1)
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

$str_ed = "select * from ".tbl_bookingconfig." where isactive != '2' and bcid = 1 ";
$res_ed = $db->get_a_line($str_ed);

//$edit_id = $res_ed['brandid'];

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
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> Booking Config</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmbookingcofig" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				  
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Booking  *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="booking" id="booking" value="<?php echo $res_ed['booking']; ?>" />
					   </div>
                    </div>  
					
					
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Solt Open For *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="soltopen" id="soltopen" value="<?php echo $res_ed['soltopen']; ?>" />
					   </div>
                    </div>  
					
					
					 <div class="form-group">
                  <label class="col-md-2 control-label">Preferred Slot Timing</label>
                  <div class="col-sm-4 userinfo-photo">
                    <table class="table table-striped table-bordered" width="50%" id="iaddedRowsa">
                      <tr>
                        <td>Title</td>
                        <td>&nbsp;</td>
                      </tr>
                      <?php if($act != "update"){?>
                      <tr>
                        <td><input type="text" class="form-control" name="artist0" id="artist0" >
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
                          <input type="hidden" name="inpcoua" id="inpcoua" value="0" /></td>
                        <td><span style="font:normal 12px agency, arial; color:blue; text-decoration:underline; cursor:pointer;" onClick="inaddMoreRowsa()"> <i class="fa fa-plus"></i></span></td>
                      </tr>
                      <?php }}?>
                    </table>
                  </div>
                </div>
				
                
                 <div class="form-group">
                      <label class="col-sm-2 control-label">home visit charges will be flat  *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="flatcharges" id="flatcharges" value="<?php echo $res_ed['flatcharges']; ?>" />
					   </div>
                    </div>  
                    
                    
                     <div class="form-group">
                      <label class="col-sm-2 control-label"> No visit charge for bills more than  *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="noflatcharges" id="noflatcharges" value="<?php echo $res_ed['noflatcharges']; ?>" />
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
									 
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmtWithImg('frmbooking','bookingconfig_actions.php','jvalidate','booking','bookingconfig_form.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmbooking','jvalidate','booking','bookingconfig_form.php');" >Cancel</button>
                    	 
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
	
	
var irowCounta = 1;
function inaddMoreRowsa() {
irowCounta ++;
var inpcousa = Number($("#inpcoua").val()) + 1;
$("#inpcoua").val(inpcousa);
 var irecRowa='<tr id="rowCounta'+inpcousa+'"><td><input type="hidden" name="inpcoua" id="inpcoua" value="'+inpcousa+'" /><input type="text" class="form-control" name="artist'+inpcousa+'" id="artist'+inpcousa+'" ></td><td><a href="javascript:void(0);" onclick="inaddMoreRowsa('+inpcousa+');"><i class="fa fa-plus"></i></a>&nbsp;<a href="javascript:void(0);" onclick="inremoveRowa('+inpcousa+');"><i class="fa fa-minus"></i></a></td></tr>';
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
					if(response.rslt == "5"){
						location.reload();
						//$("#iaddedRowsa").load(location.href+" #iaddedRowsa","");				
					}
				}		
		}); 		
			
	}	
	
	
	
</script>