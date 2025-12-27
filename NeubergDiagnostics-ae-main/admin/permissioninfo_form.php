<?php 
$menudisp = "permissioninfo";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmePermissioninfo($db,'');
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

$edit_id = base64_decode($id);

$resrole_name = $db->get_a_line("  select r.RoleName from ".TPLPrefix."roles r  where  r.IsActive <> 2 and r.RoleId='".$edit_id."' ");


//$str_ed = "select group_concat(`ModuleId`) as modulelist from ".TPLPrefix."modulemenus where 1=1 and `IsActive`=1 and `MenuId` =".$edit_id."  ";
//$res_ed = $db->get_a_line($str_ed);

//$module_listall = $res_ed['modulelist'];
//$module_listarray = explode(",",$module_listall); 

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
<div class="container-fluid">
<div class="row">
	<div class="col-md-12">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h4 class="panel-title"><?php echo $operation; ?> Permission</h4></div>
                            <div class="panel-body">  <form id="jvalidate" name="frmPermission" role="form" class="form-horizontal" action="#" method="post" >
				   <input type="hidden" name="action" value="<?php echo $act; ?>" />
                   <input type="hidden" name="edit_id" value="<?php echo $edit_id; ?> "  />
				   
				   
				   <div class="form-group">
                      <label class="col-sm-2 control-label">Website Name</label>
                      <div class="col-sm-4">
						<input disabled id="txtRolename" class="form-control jsrequired" type="text" value="<?php echo $resrole_name['StoreName']; ?>" name="txtRolename">
                      </div>
                    </div> 	
                    
                    <div class="form-group">
                      <label class="col-sm-2 control-label">Role Name</label>
                      <div class="col-sm-4">
						<input disabled id="txtRolename" class="form-control jsrequired" type="text" value="<?php echo $resrole_name['RoleName']; ?>" name="txtRolename">
                      </div>
                    </div> 								

					<div class="form-group">							
						<div class="col-md-12">							
							<div class="box box-default">
								<div class="box-header with-border">
									
									<h4 class="box-title permission_title"><i class="fa fa-th"></i> Permission List <a style="color:#000;cursor:pointer;" data-placement="right" data-toggle="tooltip" title="Select Menu permisssions for this Role below. Checking on 'view' should be mandatory if other permissions selected"><img src="images/BlueQuestion.png" style="vertical-align: sub;" /></a></h4>
								</div>
							</div>	
							<div class="box-body">								
    							<?php
									$mainmenu_list = $db->get_rsltset("select t1.MenuId,t2.MenuName from ".TPLPrefix."modulemenus t1 inner join ".TPLPrefix."menus t2 on t1.MenuId = t2.MenuId and t2.IsActive =1 
									 inner join ".TPLPrefix."modules t3 on t1.ModuleId = t3.ModuleId and t3.IsActive =1 and t3.IsDisplay=1
									where 1=1 and t1.IsActive = 1 group by t1.MenuId");
									foreach($mainmenu_list as $mainmenu_list_S)
									{
								?>
									<h4 class="box-title permission_subtitle"><?php echo $mainmenu_list_S['MenuName']; ?></h4>	
									<table class="table table-striped permission_info_table">
									<thead>
										<tr>
											<th width="20%" style="vertical-align:super;">Page Name</th>
											<th width="20%"><i class="fa fa-plus" style="font-size:12px;"></i> Add <br /><input type="checkbox" id="AdPrm_<?php echo $mainmenu_list_S['MenuId']; ?>" /> </th>
											<th width="20%"><i class="fa fa-pencil-square-o" style="font-size:13px;"></i> Edit <br /><input type="checkbox" id="EdPrm_<?php echo $mainmenu_list_S['MenuId']; ?>" /></th>
											<th width="20%"><i class="fa fa-trash-o" style="font-size:13px;"></i> Delete <br /><input type="checkbox" id="DePrm_<?php echo $mainmenu_list_S['MenuId']; ?>" /> </th>
											<th width="20%"><i class="fa fa-eye" style="font-size:13px;"></i> View <br /><input type="checkbox" id="ViPrm_<?php echo $mainmenu_list_S['MenuId']; ?>" /> </th>
										</tr>										
									</thead>
									<tbody>
									<?php 
									 $page_list =$db->get_rsltset("select t1.*,t2.MenuName,t3.ModuleName,t3.Description,t3.ModulePath from ".TPLPrefix."modulemenus t1 
									 inner join ".TPLPrefix."menus t2 on t1.MenuId = t2.MenuId and t2.IsActive =1 
									 inner join ".TPLPrefix."modules t3 on t1.ModuleId = t3.ModuleId and t3.IsActive =1 and t3.IsDisplay=1
									 where 1=1  and t1.ModuleId  NOT IN (1,2,3) and  t1.IsActive =1 and t1.MenuId='".$mainmenu_list_S['MenuId']."' order by t1.moduleId asc ");
									 foreach($page_list as $page_list_S)
									 {
									   $pagepermission_all = $db->get_a_line("select * from ".TPLPrefix."user_acl where 1=1 and IsActive =1 and RoleId='".$edit_id."' and  ModuleMenuId='".$page_list_S['ModuleMenuId']."' ");									   
									 ?>	 
									   
									 <tr>
										<td style="text-align:left"><?php echo $page_list_S['ModuleName']; ?></td>
										<td>
												<div class="icheck">
													<label>
													<input class="AdPrm_<?php echo $mainmenu_list_S['MenuId']; ?>" type="checkbox" name="AddPrm_<?php echo $page_list_S['ModuleMenuId']; ?>" <?php if($pagepermission_all['AddPrm'] == 1 ) echo "checked"; ?>  />
									
													</label>
												</div>
										</td>
										<td>
												<div class="icheck">
													<label>
														<input class="EdPrm_<?php echo $mainmenu_list_S['MenuId']; ?>" type="checkbox" name="EditPrm_<?php echo $page_list_S['ModuleMenuId']; ?>"  <?php if($pagepermission_all['EditPrm'] == 1 ) echo "checked"; ?>  />
									
													</label>
												</div>
										</td>
										<td>
												<div class="icheck">
													<label>
														<input class="DePrm_<?php echo $mainmenu_list_S['MenuId']; ?>" type="checkbox" name="DeletePrm_<?php echo $page_list_S['ModuleMenuId']; ?>" <?php if($pagepermission_all['DeletePrm'] == 1 ) echo "checked"; ?>  />
									
													</label>
												</div>
										</td>
										<td>
												<div class="icheck">
													<label>
														<input class="ViPrm_<?php echo $mainmenu_list_S['MenuId']; ?>" type="checkbox" name="ViewPrm_<?php echo $page_list_S['ModuleMenuId']; ?>"   <?php if($pagepermission_all['ViewPrm'] == 1 ) echo "checked"; ?> />
									
													</label>
												</div>
										</td>
									 </tr>
									 
									<?php	 
									 }
									?>
									 </tbody>
									</table>	
									<div class="clearfix"></div>
								<?php											
									}
								?>					
							
								
							</div>								
						</div>
					</div> 

									
									<div class="form-group m-b-0">
                                        <div class="col-sm-offset-3 col-sm-9">
								
                               <button class="btn btn-purple waves-effect waves-light"  type="reset" onClick="javascript:funCancel('frmPermission','jvalidate','modulemenu','permissioninfo_mng.php');" >Cancel</button>
                    <button class="btn btn-info waves-effect waves-light" type="button" onClick="javascript: funSubmt('frmPermission','permissioninfo_actions.php','jvalidate','permissioninfo','permissioninfo_mng.php');" ><span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
                     
                                		 
										  
                                        </div>
                                    </div>
                                                                     
                                </form>
                            </div> <!-- panel-body -->
      </div> <!-- panel -->	
	
	
		
	</div>
</div>
</div>
<!-- Main Content - End -->
  
          
<?php include "includes/footer.php"; ?>  	
<script type="text/javascript">  
$(function(){
	
   $(".iCheck-helper").click(function () {
	  
	    var chkid = $(this).prev('input').attr('id');	
	
		if (undefined != chkid)
		{
			if ($("#"+chkid).is(':checked')){
			  $("."+chkid).prop('checked', 'checked');
              $("."+chkid).parent('div').addClass('checked');  
			}
			else{
			  $("."+chkid).prop('checked', false);
              $("."+chkid).parent('div').removeClass('checked');  
			} 
		}	
	});
});

</script>

