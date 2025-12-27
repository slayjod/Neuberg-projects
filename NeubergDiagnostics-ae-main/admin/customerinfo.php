<?php 
include "includes/header.php"; 
include "includes/Mdme-functions.php";
 
$mdme = getMdmeCustomer($db,'');
include_once "includes/pagepermission.php";
//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public_url."error.php");
}
else if(trim($res_modm_prm['ViewPrm'])=="0") {
	header("Location:".admin_public_url."error.php");
}

 $strQry =" select a.* from ".tbl_registeruser." a   where a.IsActive=1 and a.UserID = '".$_REQUEST['id']."'";
 $getProfile=$db->get_a_line($strQry);		
?>

<!-- BEGIN HEADER -->
<?php include "includes/top.php";?>
<!-- END HEADER -->
<div class="clearfix"> </div>
<!-- BEGIN CONTAINER -->
<div class="page-container"> 
  <!-- BEGIN SIDEBAR -->
  <?php include "includes/sidebar.php";?>
  <!-- BEGIN SIDEBAR --> 
  
  <!-- BEGIN CONTENT -->
  <div class="page-content-wrapper">
    <div class="page-content"> 
      <!-- BEGIN SAMPLE PORTLET CONFIGURATION MODAL FORM--> 
      <!-- BEGIN PAGE HEAD -->
      <div class="page-head"> 
        <!-- BEGIN PAGE TITLE -->
        <div class="page-title">
          <h1>Manage Customer</h1>
        </div>
        <!-- END PAGE TITLE --> 
        
      </div>
      <!-- END PAGE HEAD --> 
      <!-- BEGIN PAGE BREADCRUMB -->
      <ul class="page-breadcrumb breadcrumb">
        <li> <a href="dashboard.php">Home</a> <i class="fa fa-circle"></i> </li>
        <li> <a href="#">Customer</a> </li>
      </ul>
      <!-- END PAGE BREADCRUMB --> 
      <!-- END PAGE HEADER--> 
      
      <!-- BEGIN PAGE CONTENT-->
      <div class="row">
        <div class="col-md-12"> 
          <!-- Begin: life time stats -->
          <div class="portlet light">
            <div class="portlet-title">
              <div class="caption"> <i class="icon-basket font-green-sharp"></i> <span class="caption-subject font-green-sharp bold uppercase"> Customer Information </span> </div>
              <div class="actions"> <a href="customer_mng.php" class="btn btn-default btn-circle"> <i class="fa fa-angle-left"></i> <span class="hidden-480"> Back </span> </a> </div>
            </div>
            <div class="portlet-body">
              <div class="tabbable">
                <ul class="nav nav-tabs nav-tabs-lg">
                  <li class="active"> <a href="#tab_1" data-toggle="tab"> Profile </a> </li>
                  <li> <a href="#tab_5" data-toggle="tab"> Shipping information</a> </li>
                </ul>
                <div class="tab-content">
                  <div class="tab-pane active" id="tab_1">
                    <div class="col-md-12 col-sm-12 col-xs-12 myprofile-main nopad">
                      <div class="col-md-12 col-sm-12 col-xs-12  filterby neris-semibold">
                        <div class="col-md-12 col-sm-12 col-xs-12"><span class="pull-right"><a class="view-order" href="javascript:void(0);" id="showuedit">edit profile</a></span></div>
                      </div>
                      <div class="col-md-8 col-sm-12 col-xs-12 nopad myaccfrom-wrapper"  id="uprofileedit" style="display:none">
                        <form id="frmuserProfile" name="frmuserProfile" class="signup-form" action="#" method="post">
                          <input type="hidden" name="action" value="profileupdate" />
                          <input type="hidden" name="edit_id" value="<?php echo $_REQUEST['id']; ?> "  />
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">first name <span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="text" name="userfirstname" id="userfirstname"  value="<?php echo $getProfile['firstname'];?>" class="form-control jsrequired">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">last name <span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="text" name="userlastname" id="userlastname" value="<?php echo $getProfile['lastname'];?>" class="form-control jsrequired">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">email address <span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="email" name="useremail" id="useremail" value="<?php echo $getProfile['emailid'];?>" class="form-control jsrequired">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">mobile no <span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="text" name="usermobileno" id="usermobileno" onKeyPress="return isNumber(event)" value="<?php echo $getProfile['mobileno'];?>" class="form-control jsrequired" readonly>
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">date of birth<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="text" name="userdob" id="userdob" value="<?php echo ($getProfile['dateofbirth'] != '0000-00-00') ? formatdate($getProfile['dateofbirth']) : ''; ?>" class="form-control datepick">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">gender<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <div class="col-md-4 col-sm-6 col-xs-4 nopad">
                                
                                  <label>
                                    <input type="radio" name="usergender" id="usergender" <?php echo ($getProfile['gender'] == 2) ? 'checked="checked"' : '';?> value="2" >
                                    <span class="circle"></span><span class="check"></span> Female </label>
                                
                              </div>
                              <div class="col-md-4 col-sm-6 col-xs-4 nopad">
                                
                                  <label>
                                    <input type="radio" id="usergender" name="usergender" <?php echo ($getProfile['gender'] == 1) ? 'checked="checked"' : '';?>  value="1" >
                                    <span class="circle"></span><span class="check"></span> Male </label>
                                
                              </div>
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">City<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="text" name="cityid" id="cityid" value="<?php echo $getProfile['cityid'];?>" class="form-control jsrequired">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Pincode<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="text" name="pincode" id="pincode" onKeyPress="return isNumber(event)" maxlength="6" value="<?php echo $getProfile['pincode'];?>" class="form-control jsrequired">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">State<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="text" name="stateid" id="stateid" value="<?php echo $getProfile['stateid'];?>" class="form-control jsrequired">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Country<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <input type="text" name="countryid" id="countryid" value="<?php echo $getProfile['countryid'];?>" class="form-control jsrequired">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Address<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <textarea name="useraddress" id="useraddress" class="form-control jsrequired"><?php echo $getProfile['address'];?></textarea>
                            </div>
                          </div>
                          
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Interest<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <select name="interest[]" id="interest" class="form-control multiselect" multiple>
                    <?php 
					$interest = $db->get_rsltset("select * from ".tbl_category." where IsActive = 1");
					$selectedInterest = $db->get_a_line("select group_concat(categoryid) as categoryid from ".tbl_interest." where userid = '".$getProfile['userID']."' and isactive = 1 ");
 					foreach($interest as $interestlist){?>
                    <option value="<?php echo $interestlist['categoryID'];?>" <?php if(in_array($interestlist['categoryID'],explode(',',$selectedInterest['categoryid']))){?> selected <?php }?>><?php echo $interestlist['categoryname'];?></option>
                    <?php }?>
                  </select>
                            </div>
                          </div>
                          
                          
                          <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Are you GST register<span class="pull-right">:</span> </div>
                            <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                              <div class="col-md-4 col-sm-6 col-xs-4 nopad">
                                
                                  <label>
                                     <input type="radio" name="gstchk" id="gstchk" <?php echo ($getProfile['gstchk'] == 1) ? 'checked="checked"' : '';?> value="1" >
                                    <span class="circle"></span><span class="check"></span> Yes </label>
                                
                              </div>
                              <div class="col-md-4 col-sm-6 col-xs-4 nopad">
                                
                                  <label>
                                   <input type="radio" id="gstchk" name="gstchk" <?php echo ($getProfile['gstchk'] == 2) ? 'checked="checked"' : '';?>  value="2" >
                                    <span class="circle"></span><span class="check"></span> No </label>
                                
                              </div>
                            </div>
                          </div>
                          
                          
                          
              
              <div class="form-group" id="gstdiv">
                <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Enter Gst Number<span class="pull-right">:</span> </div>
                <div class="col-md-6 col-sm-6 col-xs-12 form-field">
                  <input type="text" name="gstno" id="gstno" class="form-control <?php echo ($getProfile['gstchk'] == 1) ? 'jsrequired' : '';?>" value="<?php echo $getProfile['gstno'];?>">
                </div>
              </div>
              
              
                          
                          
                          <div class="col-md-12 col-sm-12 col-xs-12 nopad form-group">
                            <div class="row">
                              <div class="col-md-6 col-sm-6 col-xs-6 ">
                                <input type="button" id="cancelprofile" class="cart-btn" value="cancel">
                              </div>
                              <div class="col-md-6 col-sm-6 col-xs-6 ">
                                <div class="col-md-12 col-sm-12 col-xs-12 nopad-left">
                                  <input type="button" onClick="return Saveprofile()" class="cart-btn" value="save changes">
                                </div>
                              </div>
                            </div>
                          </div>
                        </form>
                      </div>
                      
                      <!-- Profile View-->
                      <div class="col-md-8 col-sm-12 col-xs-12 nopad myaccfrom-wrapper" id="uprofileview">
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">first name <span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright"><?php echo $getProfile['firstname'];?></span> </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">last name <span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright"><?php echo $getProfile['lastname'];?></span> </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">email address <span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright"><?php echo $getProfile['emailid'];?></span> </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">mobile no <span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright"><?php echo $getProfile['mobileno'];?></span> </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">date of birth<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright"><?php echo formatdate($getProfile['dateofbirth']);?></span> </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">gender<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright">
                            <?php  if($getProfile['gender'] == 2){
									echo 'Female' ;
							   }else if($getProfile['gender'] == 1){ 
							   		echo  'Male';
							   }else{ 
							   		echo '-';
							   }
						?>
                            </span> </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">City<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright"><?php echo $getProfile['cityid'];?> </span></div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Zipcode<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright"><?php echo $getProfile['pincode'];?></span> </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">State<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"> <span class="labelright"><?php echo $getProfile['stateid'];?></span> </div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Country<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"><span class="labelright"> <?php echo $getProfile['countryid'];?> </span></div>
                        </div>
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Address<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"><span class="labelright"> <?php echo $getProfile['address'];?></span> </div>
                        </div>
                        
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Interest<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"><span class="labelright"> <?php  
						   
 					$selectedInterest = $db->get_a_line("select group_concat(a.categoryname) as categoryname from ".tbl_interest." i inner join ".tbl_category." a on a.categoryID = i.categoryid and i.isactive = 1 where i.userid = '".$getProfile['userID']."' and i.isactive = 1 ");
 					echo $selectedInterest['categoryname'];
					?></span> </div>
                        </div>
                        
                        
                        <div class="form-group">
                          <div class="col-md-6 col-sm-6 col-xs-12 form-label nopad">Gst No<span class="pull-right">:</span> </div>
                          <div class="col-md-6 col-sm-6 col-xs-12 form-field"><span class="labelright"> <?php echo $getProfile['gstno'];?></span> </div>
                        </div>
                        
                      </div>
                      
                   
                      <!-- Profile view end --> 
                      
                    </div>
                  </div>
                  
                  <!--- Tab second --->
                  <div class="tab-pane" id="tab_5">
                    <div class="row">
                      <div class="col-md-12">
                        <div align="center" class="<?php echo $_SESSION['class'];?>"> <?php echo $_SESSION["msg"];?></div>
                        <!-- BEGIN EXAMPLE TABLE PORTLET-->
                        <div class="portlet box grey-cascade">
                          <div class="portlet-title">
                            <div class="caption"> </div>
                          </div>
                          <div class="portlet-body">
                            <div class="table-toolbar">
                              <input type="hidden" name="disptblname" id="disptblname" value="<?php echo "shippinginfo"; ?>" />
                              <input type="hidden" name="autoid" id="autoid" value="<?php echo $_REQUEST['id']; ?>" />
                            </div>
                            <table class="table table-striped table-bordered table-hover" id="tblresult">
                              <thead>
                                <tr>
                                   <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Mobile</th>						
                                    <th>Email</th>
                                    <th>Address</th>
                                </tr>
                              </thead> 
                            </table>
                          </div>
                        </div>
                        <!-- END EXAMPLE TABLE PORTLET--> 
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- End: life time stats --> 
        </div>
      </div>
      
      <!-- END PAGE CONTENT--> 
    </div>
  </div>
  <!-- END CONTENT --> 
</div>
<!-- END CONTAINER --> 
<!-- BEGIN FOOTER -->
<?php include "includes/footer.php";?>
 <script>
      $(function () {       
		datatblCal(dataGridHdn);
		
		
      });
  </script>	


<script type="text/javascript">
 
 function Saveprofile(){
			if ($('#frmuserProfile').valid()) {
				$.ajax({
						method     : 'POST',
						dataType   : 'json',
						url: "<?php echo admin_public_url; ?>customer_actions.php",
						data       : $("#frmuserProfile").serialize(),
						beforesend:loading(), 		
						cache: false,			
						success: function(response){ 
						unloading();
						if(response.rslt == '6'){						
							swal("Failure!", "Email Already Exists", "warning");	
						}	
						else if(response.rslt == '5'){						
							swal("Failure!", "Mobile Number Already Exists", "warning");	
						}
						else if(response.rslt == '4'){						
							swal("Failure!", "Server Busy", "warning");	
						}
						else if(response.rslt == "1"){
							//swal("Success!", "User Register Successfully", "success");							
							swal({
								title: "Profile Updated Successfully",
								text: " ",
								type: "success",
								showCancelButton: false,
								confirmButtonColor: "#66A342",
								confirmButtonText: "Ok",
								closeOnConfirm: true
							},
							function () {
								location.reload();	 
							});						
						}
						else{
							swal("Failure!", "Server Busy", "warning");	
						}
					},
						error:function(msg) {
							unloading();
						}
			  });
			}
			return false;
	
		}
		</script>
        
      <script type="text/javascript">
$(document).ready(function() {
 $('#gstdiv').hide();
 <?php if($getProfile['gstchk'] == 1){?>
	  $('#gstdiv').show();
	 <?php }else{?>
	  $('#gstdiv').hide();
	  <?php }?>
	 
	 
	  $("input[name='gstchk']").click(function() {
 			var datagst = $("input[name='gstchk']:checked").val();
			if(datagst == 1){
				$('#gstno').addClass('jsrequired');	
				$('#gstdiv').show();
			}else{
				$('#gstno').removeClass('jsrequired');	
				$('#gstdiv').hide();
			}
 		 });
});
	  </script>