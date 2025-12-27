<?php 
$menudisp = "news";
//require_once "plugins/richtexteditorphp/richtexteditor/include_rte.php" ;
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeNews($db,'');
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


$getsize = getimagesize_large($db,'news','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];


$operation="Edit";
$act="update";
$btn='Update';

$str_ed = "select * from ".tbl_news." where IsActive != '2' and newsid = '".base64_decode($id)."' ";

$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['newsid'];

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

	
 /*  $rte=new RichTextEditor();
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
                            <div class="panel-heading"><h3 class="panel-title"> <?php echo $operation; ?> News </h3></div>
                            <div class="panel-body">
                           <form id="jvalidate" name="frmNews" role="form" class="form-horizontal" action="#" method="post" enctype='multipart/form-data' >
              <input type="hidden" name="action" value="<?php echo $act; ?>" />
              <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
              <div class="form-group">
                <label class="col-sm-2 control-label">News  Name</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control jsrequired" name="txteventtitle" id="txteventtitle" value="<?php echo htmlentities($res_ed['eventtitle']); ?>" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label">News Date (MM/DD/YYY)</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control jsrequired hasDatepicker" name="txtnewsdate" id="txtnewsdate" value="<?php echo (isset($res_ed['newsdate']))? date("m/d/Y", strtotime($res_ed['newsdate'])) : ''; ?>" onkeypress="return isNumber(event)" readonly placeholder="click to show calendar" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label">Description</label>
                <div class="col-sm-4">
                  <div class="checkbox icheck">
                    <label>
                      <?php  // echo $rte->GetString();  ?>
                      <textarea class="form-control summernote" id="txtdescription" name="txtdescription"><?php echo $res_ed['description']?></textarea>
                    </label>
                  </div>
                </div>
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
                  <input type="radio" class="form-control" <?php echo ($res_ed['newsimage'] != '') ? 'checked' : '';?>  name="chooses" id="chooses" value="1"/>
                  Photo
                  <input type="radio" class="form-control" <?php echo ($res_ed['eventvideourl'] != '') ? 'checked' : '';?> name="chooses" id="chooses1" value="2"/>
                  Video </div>
              </div>
              <div class="form-group" id="photos">
                <label class="col-sm-2 control-label">Photo</label>
                <div class="col-sm-4 user_info_photo">
                  <?php 
						if (!empty($res_ed['newsimage']) && ($act == 'update')) { 
						  ?>
                  <span id="imghide"> <img src="../uploads/news/<?php echo $res_ed['newsimage']; ?>"  width="150px" align="absmiddle"/> <a href="javascript:void(0)" onclick="return deleteImage('<?php echo $res_ed['newsid'];?>')"> X </a> </span>
                  <?php
						   
						 } 
						 ?>
                  <input class="product_images <?php if($act != 'update'){?><?php }?>"  accept=".jpg,.png,.gif,.PNG,.JPG,.JPEG" id="newsimage" name="newsimage" type="file" fi-type="" >
                  Allowed Extension ( jpg, png, gif )<br />
                  Image Size should be <?php echo $imgwidth .' * '. $imgheight;?> </div>
              </div>
              <div class="form-group" id="videos">
                <label class="col-sm-2 control-label">Video URL</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control " name="txtvideourl" id="txtvideourl" value="<?php echo $res_ed['eventvideourl']; ?>" />
                  Add Embed Link </div>
              </div>
              
              <div class="form-group" id="videos">
                <label class="col-sm-2 control-label">News URL</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control " name="txturl" id="txturl" value="<?php echo $res_ed['eventurl']; ?>" />
                  <span class="">Include(http://)</span> </div>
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
                    
					<div class="form-group m-b-0">
                                        <div class="col-sm-offset-2 col-sm-8">
					<button class="btn submit-btn waves-effect waves-light " type="button" onClick="javascript:funSubmtWithImg('frmNews','news_actions.php','jvalidate','news','news_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>				 
                    <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmNews','jvalidate','news','news_mng.php');" >Cancel</button>
            
                    	 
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
		  $.post("<?php echo BASE_URL_ADMIN;?>news_actions.php",{edit_id:newsid,action:action},function(response){	
				swal("Success!", "Image deleted suceesfully ", "success");	
				$('#imghide').hide();
		  }
	  )
}
	</script>