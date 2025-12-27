<?php 
$menudisp = "pressrelease";
//require_once "plugins/richtexteditorphp/richtexteditor/include_rte.php" ;
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmePressrelease($db,'');
include_once "includes/pagepermission.php";

$getsize = getimagesize_large($db,'press','large');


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

$str_ed = "select * from ".tbl_pressrelease." where IsActive != '2' and pressid = '".base64_decode($id)."' ";

$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['pressid'];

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

	
   /*$rte=new RichTextEditor();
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
                            <div class="panel-heading"><h3 class="panel-title"> <?php echo $operation; ?> Press </h3></div>
                            <div class="panel-body">
                           <form id="jvalidate" name="frmpress" role="form" class="form-horizontal" action="#" method="post" enctype='multipart/form-data' >
              <input type="hidden" name="action" value="<?php echo $act; ?>" />
              <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
              <div class="form-group">
                <label class="col-sm-2 control-label">Press Title</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control jsrequired" name="presstitle" maxlength="255" id="presstitle" value="<?php echo $res_ed['presstitle']; ?>" />
                </div>
              </div>
              <div class="form-group">
                <label class="col-sm-2 control-label">Press Date (MM/DD/YYY)</label>
                <div class="col-sm-4">
                  <input type="text" class="form-control jsrequired hasDatepicker" name="pressdate" id="pressdate" value="<?php echo (isset($res_ed['pressdate']))? date("m/d/Y", strtotime($res_ed['pressdate'])) : ''; ?>" onkeypress="return isNumber(event)" readonly placeholder="click to show calendar" />
                </div>
              </div>
              <div class="form-group">
              <label class="col-sm-2 control-label">Description</label>
              <div class="col-sm-4">
              <div class="checkbox icheck">
              <label>
              <!--<textarea class="form-control" cols="35" maxlength="255" id="txtdescription" name="txtdescription"><?php echo $res_ed['description']?></textarea>-->
              <?php  //echo $rte->GetString();  ?>
              <textarea class="form-control" cols="35" name="txtdescription" id="txtdescription"  onKeyDown="limitText(this.form.txtdescription,this.form.countdown,255);" 
onKeyUp="limitText(this.form.txtdescription,this.form.countdown,255);"><?php echo $res_ed['description']?>
</textarea>
              <font size="1"><!--(Maximum characters: 255)--><br>
              You have
              <input readonly type="text" style="background-color:#FFF;border:1px solid #d2d6de" name="countdown" size="3" value="255">
              (Max 255) characters left.</font>
              </div>
              </div>
              </div>
              
              <div class="form-group" id="photos">
                <label class="col-sm-2 control-label">Photo</label>
                <div class="col-sm-4 user_info_photo">
                  <?php if (!empty($res_ed['imagename']) && ($act == 'update')) {?>
                  <span id="imghide"> <img src="../uploads/press/<?php echo $res_ed['imagename']; ?>" width="50px" align="absmiddle"/> 
                  <!-- <a href="javascript:void(0)" onclick="return deleteImage('<?php echo $res_ed['pressid'];?>')"> X </a>--> 
                  </span>
                  <?php
						   
						 } 
						 ?>
                  <input class="product_images <?php if($act != 'update'){?>jsrequired<?php }?>" multiple="multiple" accept=".jpg,.png,.gif,.PNG,.JPG,.JPEG" id="pressimage" name="pressimage" type="file" fi-type="" >
                  Allowed Extension ( jpg, png, gif )<br />
                  Image Size should be <?php echo $imgwidth .' * '. $imgheight;?> </div>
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
										
			<button class="btn submit-btn waves-effect waves-light" type="button" onClick="javascript:funSubmtWithImg('frmpress','pressrelease_actions.php','jvalidate','pressrelease','pressrelease_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
			<button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmpress','jvalidate','pressrelease','pressrelease_mng.php');" >Cancel</button>
										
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
	
	</script>
<script language="javascript" type="text/javascript">
function limitText(limitField, limitCount, limitNum) {
	if (limitField.value.length > limitNum) {
		limitField.value = limitField.value.substring(0, limitNum);
	} else {
		limitCount.value = limitNum - limitField.value.length;
	}
}

	function deleteImage(newsid){		 
	  var action = "SingledeleteImg";	
		  $.post("<?php echo BASE_URL_ADMIN;?>pressrelease_actions.php",{edit_id:newsid,action:action},function(response){	
				swal("Success!", "Image deleted suceesfully ", "success");	
				$('#imghide').hide();
		  }
	  )
}
</script>