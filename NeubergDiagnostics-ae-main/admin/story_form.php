<?php 
$menudisp = "story";
//require_once "plugins/richtexteditorphp/richtexteditor/include_rte.php" ;
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeStory($db,'');
include_once "includes/pagepermission.php";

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

$str_ed = "select * from ".tbl_story." where IsActive != '2' and storyid = '".base64_decode($id)."' ";

$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['storyid'];

$chk='';
if($res_ed['IsActive']=='1')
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
                            <div class="panel-heading"><h3 class="panel-title"> <?php echo $operation; ?> Stories       </h3></div>
                            <div class="panel-body">
                          <form id="jvalidate" name="frmpress" role="form" class="form-horizontal" action="#" method="post" enctype='multipart/form-data' >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Story Title</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="storytitle" id="storytitle" value="<?php echo $res_ed['storytitle']; ?>" />
                      </div>
                    </div>  
					
					<div class="form-group">
                      <label class="col-sm-2 control-label">Date (MM/DD/YYY)</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired hasDatepicker" name="storydate" id="storydate" value="<?php echo (isset($res_ed['storydate']))? date("m/d/Y", strtotime($res_ed['storydate'])) : ''; ?>" onkeypress="return isNumber(event)" readonly placeholder="click to show calendar" />
                      </div>
                    </div>
					
					  
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Story Url</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control" name="storyurl" id="storyurl" value="<?php echo $res_ed['storyurl']; ?>" />
                      </div>
                    </div>  
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Description</label>
                      <div class="col-sm-4">
                          <div class="checkbox icheck">
							<label>
                              <textarea class="form-control summernote" id="txtdescription" name="txtdescription"><?php echo $res_ed['description']?></textarea>
 								<?php  //echo $rte->GetString();  ?>
 						  </div>   
                         
                      </div>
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
										
										 
                  
										
										 
                    <button class="btn submit-btn waves-effect waves-light" type="button" onClick="javascript:funSubmt('frmpress','story_actions.php','jvalidate','story','story_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
					<button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmpress','jvalidate','story','story_mng.php');" >Cancel</button>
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