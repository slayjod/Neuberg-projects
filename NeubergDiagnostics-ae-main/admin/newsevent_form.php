<?php 
$menudisp = "newsevent";
//require_once "plugins/richtexteditorphp/richtexteditor/include_rte.php" ;
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeNewsevent($db,'');
include_once "includes/pagepermission.php";

$getsize = getimagesize_large($db,'newsevents','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public_url."error.php");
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

$str_ed = "select * from ".tbl_news_events." where IsActive != '2' and newseventid = '".base64_decode($id)."' ";

$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['newseventid'];

$chk='';
if($res_ed['IsActive']=='1')
{
	$chk='checked';
}

$chkmain = '';
if($res_ed['chkmain']=='0')
{
	$chkmain='checked';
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
<?php

	
  /* $rte=new RichTextEditor();
    $rte->Text=$res_ed['description'];
   // $rte->Text="fgdfg";
    $rte->Name="txtdescription";
    $rte->Height="200px";
	$rte->EnableDragDrop=false;   
    $rte->Skin="officexpsilver";
	$rte->ShowZoomView=false;   
    $rte->Toolbar="forum";
    $rte->MvcInit();
	$rte->RenderSupportAjax=false;
*/

?>



      
		  
		  
		  
		  <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"> <?php echo $operation; ?>  Event  </h3></div>
                            <div class="panel-body">
                              
<form id="jvalidate" name="frmNewevent" role="form" class="form-horizontal" action="#" method="post" enctype='multipart/form-data' >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Event Name</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="txteventtitle" id="txteventtitle" value="<?php echo $res_ed['eventtitle']; ?>" />
                      </div>
                    </div>  
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Start on (MM/DD/YYY)</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired hasDatepicker" name="txtstartson" id="txtstartson" value="<?php echo (isset($res_ed['startson']))? date("m/d/Y", strtotime($res_ed['startson'])) : ''; ?>" onkeypress="return isNumber(event)" readonly placeholder="click to show calendar" />
                      </div>
                    </div>
					
				<!--	<div class="form-group">
                      <label class="col-sm-2 control-label">Ends on (MM/DD/YYY)</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired hasDatepicker" name="txtendson" id="txtendson" value="<?php echo  (isset($res_ed['endson']))? date("m/d/Y", strtotime($res_ed['endson'])) : ''; ?>" onkeypress="return isNumber(event)" readonly placeholder="click to show calendar" />
                      </div>
                    </div>-->
					
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Description</label>
                      <div class="col-sm-4">
                        <!--  <div class="checkbox icheck">-->
							<label>
                            
							<?php   //echo $rte->GetString();  ?>
							  <textarea class="form-control summernote" id="txtdescription" name="txtdescription"><?php echo $res_ed['description']?></textarea>
							</label>
						  </div>   
                         
                  <!--    </div>-->
                    </div>
                    
					<!--<div class="form-group">
                      <label class="col-sm-2 control-label">Description</label>
                      <div class="col-sm-4">					  
						<textarea class="form-control" name="txtdescription" id="txtdescription"><?php echo $res_ed['description']; ?></textarea>						
                      </div>
                    </div>  -->
                    
                     <div class="form-group">
                      <label class="col-sm-2 control-label">Choose</label>
                      <div class="col-sm-4">
					  <label>
					    <input type="radio" class="form-control" <?php echo ($res_ed['newsimage'] != '') ? 'checked' : '';?>  name="chooses" id="chooses" value="1"/>
						
						<span>Photo</span>
						</label>
						<label>
                 <input type="radio" class="form-control" <?php echo ($res_ed['eventvideourl'] != '') ? 'checked' : '';?> name="chooses" id="chooses1" value="2"/> 
				 <span>Video</span>
				 </label>
                       </div>
                    </div>  
                    
                    <div class="form-group" id="photos">
                      <label class="col-sm-2 control-label">Photo</label>
                      <div class="col-sm-4 user_info_photo">					    
						<?php 
						if (!empty($res_ed['newsimage']) && ($act == 'update')) { 
						   ?> <span id="imghide">
		         				   <img src="../uploads/events/<?php echo $res_ed['newsimage']; ?>" width="150px" align="absmiddle"/>
                                     <a href="javascript:void(0)" onclick="return deleteImage('<?php echo $res_ed['newseventid'];?>')"> X </a>
                                     </span>
						   <?php } ?>							
						
                            <input class="form-control product_images <?php if($act != 'update'){?><?php }?>" id="newsimage"  accept=".jpg,.png,.gif,.PNG,.JPG,.JPEG" name="newsimage" type="file" fi-type="" >
							<div>
							Allowed Extension ( jpg, png, gif )<br />Image Size should be <?php echo $imgwidth .' * '. $imgheight;?>
							</div>
                      </div>
                    </div>
                                         
                    <div class="form-group" id="videos">
                      <label class="col-sm-2 control-label">Video URL</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control" name="txtvideourl" id="txtvideourl" value="<?php echo $res_ed['eventvideourl']; ?>" />
                      </div>
                    </div>  
                    
                   
                    
                     <div class="form-group" id="videos">
                      <label class="col-sm-2 control-label">News URL</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control " name="txturl" id="txturl" value="<?php echo $res_ed['eventurl']; ?>" />
                      </div>
                      <span class="">Include(http://)</span>
                    </div>     
                    
                    
           
					  										
                   <div class="form-group">
                      <label class="col-sm-2 control-label">Status</label>
                      <div class="col-sm-4">
                          <div class="checkbox icheck">
							<label>
							  <input type="checkbox" id="chkstatus" name="chkstatus" <?php echo $chk; ?> />
							</label>
						  </div>   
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
                    
                    
					<div class="form-group m-b-0">
                                        <div class="col-sm-offset-2 col-sm-8">
					 <button class="btn submit-btn waves-effect waves-light" type="button" onClick="javascript:funSubmtWithImg('frmNewevent','newsevent_actions.php','jvalidate','newsevent','newsevent_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>				 
                    <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmNewevent','jvalidate','newsevent','newsevent_mng.php');" >Cancel</button>
                   
                    	 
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
          
<?php include "includes/footer.php"; ?>  	 

<script type="application/javascript">
	var editor;
	function RichTextEditor_OnLoad(rteeditor) {
		editor = rteeditor;	
	
	}	
	
	function deleteImage(newsid){		 
	  var action = "SingledeleteImg";	
		  $.post("<?php echo BASE_URL_ADMIN;?>newsevent_actions.php",{edit_id:newsid,action:action},function(response){	
				swal("Success!", "Image deleted suceesfully ", "success");	
				$('#imghide').hide();
		  }
	  )
}
</script>
     