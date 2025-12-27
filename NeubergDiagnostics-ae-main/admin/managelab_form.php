<?php 
$menudisp = "managelab";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeManagelab($db,'');
include_once "includes/pagepermission.php";

$getsize1 = getimagesize_large($db,'location_logo','large');
$imageval1 = explode('-',$getsize1);
$imgheight1 = $imageval1[1];
$imgwidth1 = $imageval1[0];


	$disp_timing=1;
	$disp_landline=1;
	$disp_mobile=1;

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


$get_Timings = "select * from ".tbl_managelab_timing." where isactive = '1' and mlid = '".base64_decode($id)."' ";
$timing = $db->get_rsltset($get_Timings);

/*echo $get_Timings;
exit;*/

$get_Landline = "select * from ".tbl_managelab_landline." where isactive = '1' and mlid = '".base64_decode($id)."' ";


$landline = $db->get_rsltset($get_Landline);

$get_Mobile = "select * from ".tbl_managelab_mobile." where isactive = '1' and mlid = '".base64_decode($id)."' ";
$mobile = $db->get_rsltset($get_Mobile);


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
                    <label class="col-md-2 control-label" for="example-email">Locality Name *</label>
                   <div class="col-md-4">
				   
                    <?php  //echo getcity_list($db,'location','required',$res_ed['ciid'],'value'); ?> 
					<?php 
							if(isset($res_ed['ciid']) && !empty($res_ed['ciid'])){
								//echo getSelectBox_citylist($db,'cityid','jsrequired',$res_ed['cityid'],'',$res_ed['stateid']);
								
								echo getareapostcode_list($db,'areacodeid','jsrequired',$res_ed['apid'],'',$res_ed['ciid']);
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
                     <!--
					  <div class="form-group">
                      <label class="col-sm-2 control-label">Google Map</label>
                      <div class="col-sm-4">
					    <textarea class="form-control"  name="googlemap" id="googlemap"><?php echo $res_ed['googlemap']; ?></textarea>
					   </div>
                     </div>  
                     -->
					 <div class="form-group">
					<label class="col-sm-2 control-label">Embed a Map </label>
						<div class="col-sm-4">
								
								<input class="form-control url"  id="embedmap_url" name="embedmap_url" type="textbox" value="<?php echo $res_ed['embedmap_url']; ?>" >
                             
<a data-original-title="Add Google Map iframe code" style="color:#000;cursor:pointer;" data-toggle="tooltip" title=""><img src="images/BlueQuestion.png" style="vertical-align: sub;"></a>
							
						</div>
				</div>
					 
					 
                       <div class="form-group">
					<label class="col-sm-2 control-label">Location Map Url</label>
						<div class="col-sm-4">
									<input class="form-control "  id="googlemap_url" name="googlemap_url" type="textbox" value="<?php echo $res_ed['googlemap_url']; ?>"  >
                              
							
						</div>
				</div>
                
                 <div class="form-group">
                 <p>Or</p>
                 </div>
                
					  <div class="form-group">
					<label class="col-sm-2 control-label">Location Map</label>
						<div class="col-sm-4">
									<input class="form-control "  id="city_country" name="city_country" type="textbox" value="<?php echo $res_ed['googlemap']; ?>" onChange="chgAddress()" onKeyup="chgAddress()" >
                                    <span id="errormsg" class="smalltext" style="color:#F00"></span>
							
						</div>
				</div>
				
				 <div class="form-group">
					<label class="col-sm-2 control-label">Latitude </label>
						<div class="col-sm-4">
								<input type="text" class="form-control " required maxlength="25" readonly="readonly" name="latitude" id="latitude" value="<?php echo $res_ed['latitude']; ?>" />
											
						</div>
				</div>
                                    
                     
                                    <div class="form-group">
										<label class="col-sm-2 control-label">Longitude </label>
										<div class="col-sm-4">
											
											  <input type="text" class="form-control " required readonly="readonly" maxlength="25" name="longitude" id="longitude" value="<?php echo $res_ed['longitude']; ?>" />
											
										</div>
									</div>
				
				
				<div class="form-group" id="mapdiv">
										<label class="col-sm-2 control-label">Map *</label>
										<div class="col-sm-4">
											
														  <div id="mapCanvas"></div>
                                                           <div id="infoPanel">
                                                            <b>Marker status:</b>
                                                            <div id="markerStatus"><i>Click and drag the marker.</i></div>
                                                            <b>Current position:</b>
                                                            <div id="info"></div>
                                                            <b>Closest matching address:</b>
                                                            <div id="address"></div>
                                                            </div>
                                                            
											
										</div>
									</div>
					 
					 
					<div class="form-group">
                      <label class="col-sm-2 control-label">Near By *</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="nearby" id="nearby" value="<?php echo $res_ed['nearby']; ?>" />
					   </div>
                    </div> 
					
                    
                    <?php if(!empty($timing)){
						$disp_timing=count($timing)+1;
						$i=1;
						foreach($timing as $r_t){
							?>
                            
                            <div style="clear:both" class="add-row" id="ChildTimingrowcntrow-<?php echo $i; ?>"><div class="form-group"><label class="col-sm-2 control-label">Timing *</label><div class="col-sm-2"><input type="text" class="form-control jsrequired" name="time_slat[]" id="time_slat" value="<?php echo $r_t['timing']; ?>" /></div><div class="col-sm-2"><?php echo getweeks_list($db,'week_id[]','jsrequired',$r_t['wid']); ?></div><div class="col-sm-1">
                            <a href="javascript:void(0);" class="row-delet" onclick="deleteTiming('<?php echo $i;?>');"><i class="fa fa-trash-o"></i></a>
                            </div></div></div>
                            
                            
                           <?php 
						   	$i++;
							
						}
					}else{
						?>
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Timing *</label>
                      <div class="col-sm-2">
					    <input type="text" class="form-control jsrequired" name="time_slat[]" id="time_slat" value="<?php echo $res_ed['time_slat']; ?>" />
					   </div>
                       <div class="col-sm-2">
					  	<?php echo getweeks_list($db,'week_id[]','jsrequired',$art['week_id']); ?>
					   </div>
                      
                       
                    <!--    <div class="col-sm-1">
					       <a class="add-btn" href="javascript:void(0);" onClick="addTiming();"><i class="fa fa-plus"></i> Add  </a>
                    
					<input type="hidden" name="ChildTimingrowcnt" id="ChildTimingrowcnt" value="<?php echo $disp_timing; ?>" />	
					   </div>-->
                       
                    </div> 
                    	 <?php } ?>
                          <div class="col-sm-1">
					       <a class="add-btn" href="javascript:void(0);" onClick="addTiming();"><i class="fa fa-plus"></i> Add  </a>
                    
					<input type="hidden" name="ChildTimingrowcnt" id="ChildTimingrowcnt" value="<?php echo $disp_timing; ?>" />	
					   </div>
                    
                     <div class="add-row-block clearfix" id="dvChildTimingList"></div>
					
					 <?php if(!empty($landline)){
						$disp_landline=count($landline)+1;
						$j=1;
						foreach($landline as $r_l){
							?>
				
                <div style="clear:both" class="add-row" id="ChildLandlinerowcntrow-<?php echo $j;?>"><div class="form-group"><label class="col-sm-2 control-label">Landline No *</label><div class="col-sm-1"><input type="text" class="form-control contry_code" readonly="readonly"  name="contry_code" id="contry_code" value="<?php echo $r_l['contry_code']; ?>" /></div><div class="col-sm-1"><input type="text" class="form-control" readonly="readonly"  name="city_code" id="city_code" value="<?php echo $r_l['city_code']; ?>" /></div><div class="col-sm-2"><input type="text" class="form-control jsrequired" name="phone_num[]" id="phone_num" value="<?php echo $r_l['landline']; ?>" /></div><div class="col-sm-1">  
                 <a href="javascript:void(0);" class="row-delet" onclick="deleteLandline('<?php echo $j;?>');"><i class="fa fa-trash-o"></i></a>
             
                
                </div></div></div>
                
                
                 
                    
                    
                            <?php 
								$j++;
							
						}
					}else{
						?>
                        
                        <div class="form-group">
                      <label class="col-sm-2 control-label">Landline No *</label>
                      <div class="col-sm-1">
					    <input type="text" class="form-control contry_code" readonly="readonly"  name="contry_code"  id="contry_code" value="<?php echo $res_ed['contry_code']; ?>" />
					   </div>
                       <div class="col-sm-1">
					    <input type="text" class="form-control" readonly="readonly" name="city_code" id="city_code" value="<?php echo $res_ed['city_code']; ?>" />
					   </div>
                       <div class="col-sm-2">
					    <input type="text" class="form-control" name="phone_num[]" id="phone_num" value="<?php echo $res_ed['phone_num']; ?>" />
					   </div>
                       
                      
                       
                    </div>
                    
                    	 <?php } ?>
                         
                           <div class="col-sm-1">
					       <a class="add-btn" href="javascript:void(0);" onClick="addLandline();"><i class="fa fa-plus"></i> Add  </a>
                    
					<input type="hidden" name="ChildLandlinerowcnt" id="ChildLandlinerowcnt" value="<?php echo $disp_landline; ?>" />	
					   </div>
                       
                     <div class="add-row-block clearfix" id="dvChildLandlineList"></div>
                     
                     
                     
                      <?php if(!empty($mobile)){
						$disp_mobile=count($mobile)+1;
						$k=1;
						foreach($mobile as $r_m){
							?>
				
                <div style="clear:both" class="add-row" id="ChildMobilerowcntrow-<?php echo $k;?>"><div class="form-group"><label class="col-sm-2 control-label">Mobile No *</label><div class="col-sm-1"><input type="text" class="form-control contry_code" readonly="readonly"  name="contry_code" id="contry_code" value="<?php echo $r_m['contry_code']; ?>" /></div><div class="col-sm-3"><input type="text" class="form-control jsrequired" name="mobile_num[]" id="mobile_num" value="<?php echo $r_m['mobile']; ?>" /></div><div class="col-sm-1"><a href="javascript:void(0);" class="row-delet" onclick="deleteMobile('<?php echo $k;?>');"><i class="fa fa-trash-o"></i></a></div></div></div>
                
                
                 
                    
                    
                            <?php 
							$k++;
							
						}
					}else{
						?>
                        
                        
                       <div class="form-group">
                      <label class="col-sm-2 control-label">Mobile No *</label>
                      <div class="col-sm-1">
					    <input type="text" class="form-control contry_code" name="contry_code" id="contry_code" readonly="readonly"  value="<?php echo $res_ed['contry_code']; ?>" />
					   </div>
                      
                       <div class="col-sm-3">
					    <input type="text" class="form-control" name="mobile_num[]" id="mobile_num" value="<?php echo $res_ed['mobile_num']; ?>" />
					   </div>
                       
                    
                       
                    </div> 
                    
                    <?php } ?>
                    
                        <div class="col-sm-1">
					       <a class="add-btn" href="javascript:void(0);" onClick="addMobile();"><i class="fa fa-plus"></i> Add  </a>
                    
					<input type="hidden" name="ChildMobilerowcnt" id="ChildMobilerowcnt" value="<?php echo $disp_mobile; ?>" />	
					   </div>
                    
                     <div class="add-row-block clearfix" id="dvChildMobileList"></div>
                     
                     
                   
                   
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Toll Free Number </label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control " name="tollfreeno" id="tollfreeno" value="<?php echo $res_ed['tollfreeno']; ?>" />
					   </div>
                    </div> 
					
					
					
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
                <label class="col-sm-2 control-label">facilities</label>
                <div class="col-sm-4">
                  <div class="checkbox icheck">
                    <label>
                      <?php  // echo $rte->GetString();  ?>
                      <textarea class="form-control summernote" id="facilities" name="facilities"><?php echo $res_ed['facilities']?></textarea>
                    </label>
                  </div>
                </div>
              </div>
                    
					
				   <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Specialty</label>
                   <div class="col-md-4">
                    <?php   echo getspecialty_list_multiselect($db, 'specialty[]', 'required  ',$res_ed['spcid'], 'multiple '.$disab,$res_ed['spcid']);?>
                    <?php  // echo getspecialty_list($db,'specialty','required',$res_ed['spcid'],'value'); ?> 
                  </div>
                  </div>
				  
				  <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Department</label>
                   <div class="col-md-4">
                    <?php   echo getdepartment_list_multiselect($db, 'department[]', 'required  ',$res_ed['depid'], 'multiple '.$disab,$res_ed['depid']);?>
                    <?php  //echo getdepartment_list($db,'department','required',$res_ed['depid'],'value'); ?> 
                  </div>
                  </div>
				  
                   
                    
                    <input type="hidden" name="contryTeleCode" id="contryTeleCode" value="" />
                    <input type="hidden" name="cityTeleCode" id="cityTeleCode" value="" />
                    
                    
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
									 
                    <button class="btn submit-btn waves-effect waves-light"   type="button" onClick="javascript:funSubmtWithImg('frmlab','managelab_actions.php','jvalidate','managelab','managelab_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					  <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmlab','jvalidate','managelab','managelab_mng.php');" >Cancel</button>
                    	 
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

<!-- FOr Google Map LAtLong-->
<script src="https://maps.google.com/maps/api/js?sensor=false&key=AIzaSyAINYxjzS5XqkZQCdQ-KSe4JRsoo5TTL44"></script> 
<script type="text/javascript">

	var geocoder;
	var map;
	var marker;
  codeAddress=function() {
	$('#mapdiv').show();
    geocoder = new google.maps.Geocoder();  
	  
 	var address = document.getElementById('city_country').value;
    geocoder.geocode( { 'address': address}, function(results, status) {
    if (status == google.maps.GeocoderStatus.OK) {		
		if( document.getElementById('latitude').value!=''){
			results[0].geometry.location = new google.maps.LatLng(document.getElementById('latitude').value, document.getElementById('longitude').value);;
		}
		
      map = new google.maps.Map(document.getElementById('mapCanvas'), {
      zoom: 16,
      streetViewControl: false,
      mapTypeControlOptions: {
      style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR,
       mapTypeIds:[google.maps.MapTypeId.HYBRID, google.maps.MapTypeId.ROADMAP] 
    },
    center: results[0].geometry.location,
    mapTypeId: google.maps.MapTypeId.ROADMAP
  });
      map.setCenter(results[0].geometry.location);
      marker = new google.maps.Marker({
          map: map,
          position: results[0].geometry.location,
          draggable: true,
          title: 'My Title'
      });
	  
     updateMarkerPosition(results[0].geometry.location);
     geocodePosition(results[0].geometry.location);        
     // Add dragging event listeners.
     google.maps.event.addListener(marker, 'dragstart', function() {
     updateMarkerAddress('Dragging...');
  });
      
  google.maps.event.addListener(marker, 'drag', function() {
    updateMarkerStatus('Dragging...');
    updateMarkerPosition(marker.getPosition());
  });
  
  google.maps.event.addListener(marker, 'dragend', function() {
    updateMarkerStatus('Drag ended');
    geocodePosition(marker.getPosition());
      map.panTo(marker.getPosition()); 
  });
  
  google.maps.event.addListener(map, 'click', function(e) {
    updateMarkerPosition(e.latLng);
    geocodePosition(marker.getPosition());
    marker.setPosition(e.latLng);
 	 map.panTo(marker.getPosition()); 
  }); 
  
  $("#errormsg").html(' ');
    } else {
		$("#errormsg").html('Geocode was not successful for the following reason: ' + status);
      // alert('Geocode was not successful for the following reason: ' + status);
    }
  });
}


function geocodePosition(pos) {
  geocoder.geocode({
    latLng: pos
  }, function(responses) {
    if (responses && responses.length > 0) {
		  for (var i=0; i<responses[0].address_components.length; i++) {
            for (var b=0;b<responses[0].address_components[i].types.length;b++) {
 
            //there are different types that might hold a city admin_area_lvl_1 usually does in come cases looking for sublocality type will be more appropriate
                if (responses[0].address_components[i].types[b] == "postal_code") {
                    //this is the object you are looking for
                    postal_code= responses[0].address_components[i];
                    break;
                }
				 if (responses[0].address_components[i].types[b] == "political") {
                    //this is the object you are looking for
                    city= responses[0].address_components[i];
                    break;
                }
            }
        }
        //city data
      //  alert(city.short_name + " " + city.long_name)
	//  document.getElementById('location').value = city.long_name;
		document.getElementById('pincode').value = postal_code.long_name;
      updateMarkerAddress(responses[0].formatted_address);
    } else {
       updateMarkerAddress('Cannot determine address at this location.');
    }
  });
}

function updateMarkerStatus(str) {
  document.getElementById('markerStatus').innerHTML = str;
}

function updateMarkerPosition(latLng) {
  document.getElementById('info').innerHTML = [
    latLng.lat(),
    latLng.lng()
  ].join(', ');
  document.getElementById('latitude').value = latLng.lat();
  document.getElementById('longitude').value = latLng.lng();
}

function updateMarkerAddress(str) {
  document.getElementById('address').innerHTML = str;
  //document.getElementById('city_country').value = str;
}

function chgAddress()
{
	$('#mapdiv').show();
    geocoder = new google.maps.Geocoder();
  
  
  var address = document.getElementById('city_country').value;
  
  
  
  geocoder.geocode( { 'address': address}, function(results, status) {
    if (status == google.maps.GeocoderStatus.OK) {	
	
		
      map = new google.maps.Map(document.getElementById('mapCanvas'), {
    zoom: 16,
            streetViewControl: false,
          mapTypeControlOptions: {
        style: google.maps.MapTypeControlStyle.HORIZONTAL_BAR,
              mapTypeIds:[google.maps.MapTypeId.HYBRID, google.maps.MapTypeId.ROADMAP] 
    },
    center: results[0].geometry.location,
    mapTypeId: google.maps.MapTypeId.ROADMAP
  });
      map.setCenter(results[0].geometry.location);
      marker = new google.maps.Marker({
          map: map,
          position: results[0].geometry.location,
          draggable: true,
          title: 'My Title'
      });
	  
      updateMarkerPosition(results[0].geometry.location);
	  
	  
      geocodePosition(results[0].geometry.location);
        
      // Add dragging event listeners.
  google.maps.event.addListener(marker, 'dragstart', function() {
    updateMarkerAddress('Dragging...');
  });
      
  google.maps.event.addListener(marker, 'drag', function() {
    updateMarkerStatus('Dragging...');
    updateMarkerPosition(marker.getPosition());
  });
  
  google.maps.event.addListener(marker, 'dragend', function() {
    updateMarkerStatus('Drag ended');
    geocodePosition(marker.getPosition());
      map.panTo(marker.getPosition()); 
  });
  
  google.maps.event.addListener(map, 'click', function(e) {
    updateMarkerPosition(e.latLng);
    geocodePosition(marker.getPosition());
    marker.setPosition(e.latLng);
 	 map.panTo(marker.getPosition()); 
  }); 
  
  $("#errormsg").html(' ');
    } else {
		$("#errormsg").html('Geocode was not successful for the following reason: ' + status);
      // alert('Geocode was not successful for the following reason: ' + status);
    }
  });
	
}

</script>

<style type="text/css">
#mapCanvas {
    width: 580px;
    height: 300px;
    float: left;
  }
  #infoPanel {
    float: left;
    margin-left: 10px; display:none
  }
  #infoPanel div {
    margin-bottom: 5px;
  }
  </style>
  <script type="text/javascript">
  <?php  if($act=="update"){?> 
 codeAddress();
  <?php  } else { ?>
  $('#mapdiv').hide();
  <?php } ?>
 </script>	


<script type="text/javascript">


	
	var country_code,city_code;
	
<?php if($operation=="Edit"){?>

/* country_code = $("#contryTeleCode").val();
	 city_code = $("#contryTeleCode").val();*/	
	 
	 country_code = $("#contry_code").val();
	 city_code = $("#city_code").val();

//
<?php } ?>
	
$(function(){
	
	
	// Iframe Url
	$("#embedmap_url").change(function(){
		//alert('testr');
		  var url =  $($("#embedmap_url").val()).attr('src');
if (url !== undefined){
	
	$("#embedmap_url").val(url)
	}
	else{
		
		}

	});	
	// Iframe Url end
	
	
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
					
					country_code = response.contry_code;
//alert(country_code);
					$( "input[name*='contry_code']" ).val(country_code);
				  $("#contryTeleCode").val(response.contry_code);
					
					
					
					$("#cityid").html('<option value="">Select</option>');
					$("#cityid").select2("val", "");
					
					$("#areacodeid").html(response.rslt);
					$("#areacodeid").select2("val", "");	
					
					//alert(response.contry_code);
					
						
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
					
					$("#areacodeid").html(response.rslt);
					$("#areacodeid").select2("val", "");	
					
					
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
				
					
						
					city_code = response.tele_code ;
					$( "input[name*='city_code']" ).val(response.tele_code);
					$("#cityTeleCode").val(response.tele_code);
					
						$("#areacodeid").html(response.rslt);
					$("#areacodeid").select2("val", "");	
				}				
			});    
		}      
	});

});



	$(document).ready(function(){	

	$('[data-toggle="tooltip"]').tooltip();
		
	});
	
	
	
	 function addLandline(){


	var rowLandline = $('#ChildLandlinerowcnt').val();	
	//var country_code = $("#contryTeleCode").val(response.contry_code);
	//var city_code = $("#contryTeleCode").val(response.contry_code);	
	
	//alert(country_code);
   // alert(city_code);

    //  console.log(country_code); console.log(city_code);
   var dynamic_html='<div style="clear:both" class="add-row" id="ChildLandlinerowcntrow-'+rowLandline+'"><div class="form-group"><label class="col-sm-2 control-label">Landline No *</label><div class="col-sm-1"><input type="text" class="form-control contry_code" readonly="readonly"  name="contry_code" id="contry_code" value="'+country_code+'" /></div><div class="col-sm-1"><input type="text" class="form-control" readonly="readonly"  name="city_code" id="city_code" value="'+city_code+'" /></div><div class="col-sm-2"><input type="text" class="form-control jsrequired" name="phone_num[]" id="phone_num" value="" /></div><div class="col-sm-1"><a class="add-btn" href="javascript:void(0);" onClick="addLandline();"><i class="fa fa-plus"></i> Add  </a><input type="hidden" name="ChildLandlinerowcnt" id="ChildLandlinerowcnt" value="<?php echo $disp_landline; ?>" />&nbsp;<a class="del-btn" href="javascript:void(0);" onclick="deleteLandline('+rowLandline+');"><i class="fa fa-trash-o"></i> delete</a></div></div></div>';
  
  
	
	$( "#dvChildLandlineList" ).append(dynamic_html);	
	rowLandline = parseInt(rowLandline)+1;	
	$('#ChildLandlinerowcnt').val(rowLandline);
}
function deleteLandline(rowLandline){
	
      document.getElementById("ChildLandlinerowcntrow-"+rowLandline).remove();	  
}


 function addMobile(){

	var rowMobile = $('#ChildMobilerowcnt').val();	


   var dynamic_html='<div style="clear:both" class="add-row" id="ChildMobilerowcntrow-'+rowMobile+'"><div class="form-group"><label class="col-sm-2 control-label">Mobile No *</label><div class="col-sm-1"><input type="text" class="form-control contry_code" readonly="readonly"  name="contry_code" id="contry_code" value="'+country_code+'" /></div><div class="col-sm-3"><input type="text" class="form-control jsrequired" name="mobile_num[]" id="mobile_num" value="" /></div><div class="col-sm-1"><a class="add-btn" href="javascript:void(0);" onClick="addMobile();"><i class="fa fa-plus"></i> Add  </a><input type="hidden" name="ChildMobilerowcnt" id="ChildMobilerowcnt" value="<?php echo $disp_mobile; ?>" />&nbsp;<a class="del-btn" href="javascript:void(0);" onclick="deleteMobile('+rowMobile+');"><i class="fa fa-trash-o"></i> delete</a></div></div></div>';
  
  
	
	$( "#dvChildMobileList" ).append(dynamic_html);	
	rowMobile = parseInt(rowMobile)+1;	
	$('#ChildMobilerowcnt').val(rowMobile);
}
function deleteMobile(rowMobile){
	
      document.getElementById("ChildMobilerowcntrow-"+rowMobile).remove();	  
}


function addTiming(){
	

	
	

	var rowTiming = $('#ChildTimingrowcnt').val();	
	
	 var dynamic_html='<div style="clear:both" class="add-row" id="ChildTimingrowcntrow-'+rowTiming+'"><div class="form-group"><label class="col-sm-2 control-label">Timing *</label><div class="col-sm-2"><input type="text" class="form-control jsrequired" name="time_slat[]" id="time_slat" value="<?php echo $res_ed['time_slat']; ?>" /></div><div class="col-sm-2"><?php echo getweeks_list($db,'week_id[]','jsrequired',$art['week_id']); ?></div><div class="col-sm-1"><a class="add-btn" href="javascript:void(0);" onClick="addTiming();"><i class="fa fa-plus"></i> Add  </a><input type="hidden" name="ChildTimingrowcnt" id="ChildTimingrowcnt" value="<?php echo $disp_timing; ?>" /></div></div></div>';

	$( "#dvChildTimingList" ).append(dynamic_html);	
	rowTiming = parseInt(rowTiming)+1;	
	$('#ChildTimingrowcnt').val(rowTiming);

}
function deleteTiming(rowTiming){
	
      document.getElementById("ChildTimingrowcntrow-"+rowTiming).remove();	  
}

 

</script>