<?php 
$menudisp = "postjob";
//require_once "plugins/richtexteditorphp/richtexteditor/include_rte.php" ;
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmepostjob($db,'');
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

$str_ed = "select * from ".tbl_postjob." where IsActive != '2' and jobID = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['jobID'];

$chk='';
if($res_ed['IsActive']=='1')
{
	$chk='checked';
}

 

 $jobstartdate =   $res_ed['jobstartdate'];
 $jobenddate =   $res_ed['jobenddate'];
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
    $rte->Text=$res_ed['jobDescription'];
   // $rte->Text="fgdfg";
    $rte->Name="jobDescription";
    $rte->Height="200px";
	$rte->EnableDragDrop=false;   
    $rte->Skin="officexpsilver";
	$rte->ShowZoomView=false;   
    $rte->Toolbar="forum";
    $rte->MvcInit();
	$rte->RenderSupportAjax=false;*/


?>

  	  
  		  <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"> <?php echo $operation; ?> Job    </h3></div>
                            <div class="panel-body">
                         <form id="jvalidate" name="frmJobpost" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Job Title</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" placeholder="Job Title" name="jobtitle" id="jobtitle" value="<?php echo $res_ed['jobtitle']; ?>" />
                      </div>
                    </div>                   
					<div class="form-group">
                      <label class="col-sm-2 control-label">Job Code</label>
                      <div class="col-sm-4">
					     <input type="text" class="form-control jsrequired" placeholder="Job Code" name="jobcode" id="jobcode" value="<?php echo $res_ed['jobcode']; ?>" />
                        
                      </div>
                    </div>
                     
                      <div class="form-group">
                      <label class="col-sm-2 control-label">No of Openings</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" onkeypress="return isNumber(event)" name="noofopening" id="noofopening" value="<?php echo $res_ed['noofopening']; ?>" />
                       </div>
                    </div>
                    
                    
                    <div class="form-group">
                    <label class="col-md-2 control-label" for="example-email">Choose Location *</label>
                   <div class="col-md-4">
                
                    
                    <?php  
					
					  
					  echo getLocation_list($db, 'location', 'required  ',$res_ed['ciid'], 'value');
					  
					
					   ?>
                  
                    
                    
                  </div>
                  </div>
				   
                  
                      <div class="form-group" id="plist">
                      <label class="col-sm-2 control-label">Function</label>
                      <div class="col-sm-4">
					     <?php 
					 	     $jobfunction = $res_ed['jobfunction'];
							 echo getSelectBox_jobfunction($db,'jobfunction','jsrequired',$jobfunction);
							?>	 	
                      </div>
                    </div>  
                    
                 	<div class="form-group">
                      <label class="col-sm-2 control-label">Job Description</label>
                      <div class="col-sm-4">
                          <div class="checkbox icheck">
							<label>
                             <textarea class="form-control summernote" id="jobDescription" name="jobDescription"><?php echo $res_ed['jobDescription']?></textarea>

                            	<?php   //echo $rte->GetString();  ?>
 							</label>
						  </div>   
                         
                      </div>
                    </div>
                    
                   <?php /*?>  <div class="form-group" id="plist">
                      <label class="col-sm-2 control-label">Experience Level</label>
                      <div class="col-sm-4">
					     <?php 
					 	     $experiencelevel = $res_ed['experiencelevel'];
							 echo getSelectBox_experiencelevel($db,'experiencelevel','jsrequired',$experiencelevel);
							?>	 	
                      </div>
                    </div>  <?php */?>
                      
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Job End Date (MM/DD/YYY)</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control hasDatepicker" name="jobdate" id="txtnewsdate" value="<?php echo (isset($res_ed['jobdate']))? date("m/d/Y", strtotime($res_ed['jobdate'])) : ''; ?>" onkeypress="return isNumber(event)" readonly placeholder="click to show calendar" />
                      </div>
                    </div>
					
                    
                    
                     
                        <div class="form-group">
                      <label class="col-sm-2 control-label">Location</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control jsrequired" name="joblocation" id="joblocation" value="<?php echo $res_ed['joblocation']; ?>" />
                       </div>
                    </div>
                    
                      <div class="form-group">
                      <label class="col-sm-2 control-label">Job Schedule</label>
                      <div class="col-sm-4">
					    <input type="text" class="form-control" name="jobschedule" id="jobschedule" value="<?php echo $res_ed['jobschedule']; ?>" /> (Walk-in)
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
										
					<button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmJobpost','jvalidate','postjob','postjob_mng.php');">Cancel</button>
                    <button class="btn submit-btn waves-effect waves-light" type="button" onClick="javascript:funSubmt('frmJobpost','postjob_actions.php','jvalidate','postjob','postjob_mng.php');"><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
										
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
 
