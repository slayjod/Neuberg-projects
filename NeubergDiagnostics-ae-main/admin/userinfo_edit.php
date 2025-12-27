<?php 
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeUser($db,'');



$id=$_REQUEST['id'];
if($id!="")
{
	

//check edit permission - END	

$operation="Edit";
$act="update";
$btn='Update';

$str_ed = "select * from ".TPLPrefix."users where IsActive != '2' and user_ID = '".base64_decode($id)."' ";
$res_ed = $db->get_a_line($str_ed);

$edit_id = $res_ed['user_ID'];

$chk='';
if($res_ed['IsActive']=='1')
{
	$chk='checked';
}

}
else
{

}

?>  


<!-- Main Content - START -->
<div class="row">
	<div class="col-md-12">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"><?php echo $operation; ?> User Information</h3></div>
                            <div class="panel-body">
                               <form id="jvalidate" name="frmUser" role="form" class="form-horizontal" action="#" method="post" >
							    <input type="hidden" name="action" value="<?php echo $act; ?>" />
								<input type="hidden" name="edit_id" id="edit_id" value="<?php echo $edit_id; ?>"  />
				   
                                    <div class="form-group">
                                        <label class="col-md-2 control-label">First Name</label>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control jsrequired" name="txtuser_firstname" id="txtuser_firstname" value="<?php echo $res_ed['user_firstname']; ?>" />
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="col-md-2 control-label">Last Name</label>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control jsrequired" name="txtuser_lastname" id="txtuser_lastname" value="<?php echo $res_ed['user_lastname']; ?>" />
                                        </div>
                                    </div>
									
									<div class="form-group">
                                        <label class="col-md-2 control-label">Email Id as Login Id</label>
                                        <div class="col-md-5">
                                             <input type="text" class="form-control jsrequired email" name="txtuser_email" id="txtuser_email" <?php if ($act == 'update') echo 'readonly="readonly"'; ?>  value="<?php echo $res_ed['user_email']; ?>" />
                                        </div>
                                    </div>
									
									<?php 
									if (($act == 'insert')) {
									?>									
									<div class="form-group">
                                        <label class="col-md-2 control-label">Password</label>
                                        <div class="col-md-5">
                                            <input type="password" class="form-control jsrequired password" name="txtuser_password" id="txtuser_password" value="" />
                                        </div>
                                    </div>
									<?php } ?>
									
									<?php if($edit_id!=$_SESSION['UserId'])	{ ?>	
									<div class="form-group">
                                        <label class="col-md-2 control-label">Role</label>
                                        <div class="col-md-5">
                                             <?php 
											  echo getSelectBox_rolelist($db,'txtRoleId','jsrequired',$res_ed['RoleId']);
											?>
                                        </div>
                                    </div>
								<?php } else { ?>
								<input type="hidden" id="txtRoleId" name="txtRoleId" value="<?php echo $res_ed['RoleId'] ?>" />
								<?php }	 ?>
                                 
                    
                    
									<div class="form-group">
                                        <label class="col-md-2 control-label">Photo</label>
                                        <div class="col-sm-4 userinfo-photo">					    
											<?php 
											if (!empty($res_ed['user_photo']) && ($act == 'update')) { 
											  ?>
													   <img id="preview_img" src="uploads/adminusers/<?php echo $res_ed['user_photo']; ?>" width="50px" align="absmiddle"/>
											   <?php
											   }
											   else{ ?>
												   <img id="preview_img" src="uploads/NoImageAvailable.png" width="50px" align="absmiddle"/>
											   <?php }
											 
											 ?>						
							<input id="user_photo" name="user_photo" type="file"  data-show-upload="false" data-show-caption="true" accept="image/jpeg,image/png,jpg|png" />
												
												Allowed Extension ( jpg, png, gif )
										  </div>
                                    </div>
																		
									<div class="form-group">
                                        <label class="col-md-2 control-label" for="example-email">Status</label>
                                        <div class="col-md-5">
                                            <input type="checkbox" id="chkstatus" name="chkstatus" <?php echo $chk; ?> />
                                        </div>
                                    </div>
									
									<?php
										if (($act == 'update')) { 
										?>
										<div class="form-group">
											<label class="col-md-2 col-xs-12 control-label">&nbsp;</label>
											 <div class="col-md-6 col-xs-12">                                            
												<div class="input-group">
												  <a href="javascript:void(0);" class="cpassword" data-toggle="modal" data-target="#myModal">Change Password</a>
												</div>
											 </div>
										</div>
									<?php } ?>
									
									
									<div class="form-group m-b-0">
                                        <div class="col-sm-offset-3 col-sm-9">
										
										 <button class="btn btn-purple waves-effect waves-light" type="button" onClick="javascript:funSubmtWithImg('frmUser','userinfo_actions.php','jvalidate','user','userinfo_edit.php?id=<?php echo $id; ?>');" ><span id="spSubmit"><?php echo $btn; ?></span></button>	
										 
										 <button class="btn btn-info waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmUser','jvalidate','user','userinfo_mng.php?id=<?php echo $id; ?>');" >Cancel</button>
										 
										  
                                        </div>
                                    </div>
                                                                     
                                </form>
                            </div> <!-- panel-body -->
      </div> <!-- panel -->	
	
	
		
	</div>
</div>
<!-- Main Content - End -->

 <!-- Change Password Modal - START -->
		<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title" id="myModalLabel">Change Password</h4>
					</div>
					<div class="modal-body">                
						 <div class="row">
						<div class="form-group">
						  <label class="col-md-3 col-xs-12 control-label">Password</label>
							<div class="col-md-6 col-xs-12">                                            
								<div class="input-group">
									<input type="password" class="form-control " name="newpwd" id="newpwd" value=""/>
								</div>                                            
							</div>
						</div>
						</div>
						 
						 <div class="row">
						  &nbsp;
						 </div>
						
						 <div class="row">
						<div class="form-group">
						  <label class="col-md-3 col-xs-12 control-label">Confirm Password</label>
							<div class="col-md-6 col-xs-12">                                            
								<div class="input-group">
									<input type="password" class="form-control " name="newcnfrmpwd" id="newcnfrmpwd" value=""/>
								</div>                                            
							</div>
						</div>
						</div>
						
						
					</div>
					<div class="modal-footer">
						<!--<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>-->
						<button type="button" class="btn btn-primary" onclick="pwdchange();">Update Password</button>
					</div>
				</div>
			</div>
		</div>

 <!-- Change Password Modal - END -->
    
		  
          
<?php include "includes/footer.php"; ?>  	

<script type="text/javascript"> 

$("document").ready(function(){

    $("#user_photo").change(function() {
        $("#preview_img").css("display","none");
    });
});


function pwdchange(){	  
	if($('#newpwd').val() == '' || $('#newcnfrmpwd').val() == ''){
		 alert('Please Enter password and Confirm Password Details');
	}	
	else if($('#newpwd').val()!=$('#newcnfrmpwd').val()){
		 alert('Password not matches');
	}
	else{
		var user_id = $('#edit_id').val(); 
		var user_email = $('#txtuser_email').val();
		var new_pwd = $('#newpwd').val();
		$.ajax({
			url: 'userinfo_pwdchange.php',
			type: 'POST',
			data: 'user_id='+user_id+'&user_email='+user_email+'&new_pwd='+new_pwd+'',
			success: function(result) {	 														
					if(result =='success'){	
						alert("Password has been changed successfully");						
						$('#myModal').modal('hide');						
		 		    }						
					else {
                        alert(result);	
					}   
			}
		}); 				
	}
 }

</script> 


