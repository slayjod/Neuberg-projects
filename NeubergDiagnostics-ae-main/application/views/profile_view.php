<?php include('includes/top.php'); ?>

<body class="page innerPage profile-page">
<?php include('includes/header.php'); ?>
<section class="banner-section packages_banner">
        <div class="banner-wraper">
            <div class="slider-single">
                <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white profilname-wraper">
                <div class="container clearfix">
                    <div class="text-dark pagetitle">
                        <i class="fa fa-angle-left"></i>
                        <span>
							<span class="profile-image">
								<img src="<?php echo BASE_URL; ?>static/assets/images/team/user.png" class="img-responsive" alt="Neuberg Diagnostics">
							</span>
							<span class="profile-name">
							<?php echo $getProfile['firstname'];?>
							<span class="date-container"><?php echo $getProfile['mobileno'];?></span>
							</span>
                            <?php echo $_SESSION['menu_disp']; ?>
                        </span>
                    </div>
                    <div class="homesearch-inner">
                     <?php /*?><a href="<?php echo BASE_URL; ?>logout" class="white-btn dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><?php */?>
                     <a href="<?php echo BASE_URL; ?>logout" class="white-btn dropdown-toggle"  role="button" aria-haspopup="true" aria-expanded="false">
					  <span>
						<img src="<?php echo BASE_URL; ?>/static/assets/images/icons/logout.png" class="img-responsive" alt="neuberg">
					  </span>
					  <span>Logout</span>
					</a>
                   </div>
                </div>
            </div>
        </div>
    </section>
<div class="profile-section">
	<div class="container">
	<div class="profiletab-container">
		<div>
			<!-- Nav tabs -->
		  <ul class="nav nav-tabs" role="tablist">
			<li role="presentation" class="active"><a href="#myprofile" aria-controls="home" role="tab" data-toggle="tab">My Profile</a></li>
			<li role="presentation"><a href="#bookinghistory" aria-controls="profile" role="tab" data-toggle="tab">Booking History</a></li>
			<li role="presentation"><a href="#dependency" aria-controls="dependency" role="tab" data-toggle="tab">Dependent Info</a></li>
			</ul>
			<!-- Tab panes -->
		  <div class="tab-content">
			<div role="tabpanel" class="tab-pane active" id="myprofile">
				<div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 profileinfo-wraper nopad">
					<form class="displayform profileform"  id="updateform" action="" method="post">
                    <?php /*?>  <form class="register_form" action="#" method="post" name="register_form"  id="jvalidate" ><?php */?>
					<div class="row">
					<div class="form-group">
					<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<label>First Name</label>
					<input type="text" class="form-control jsrequired" id="firstname" name="firstname" value="<?php echo $getProfile['firstname'];?>"  tabindex="1" disabled/>
					</div>
                    
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<label>Last Name</label>
					<input type="text" class="form-control jsrequired" id="lastname" name="lastname" value="<?php echo $getProfile['lastname'];?>"  tabindex="2" disabled/>
					</div>
                    
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<label>Email</label>
					<input type="email" class="form-control jsrequired" id="emailid" name="emailid" value="<?php echo $getProfile['emailid'];?>" tabindex="3" disabled readonly/>
					</div>
					
                    </div>
					</div>
					<div class="row">
					<div class="form-group">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<label>Phone</label>
					<input type="text" class="form-control jsrequired" id="mobileno" name="mobileno" value="<?php echo $getProfile['mobileno'];?>" onKeyPress="return isNumber(event)" maxlength="10" tabindex="4" disabled/>
					</div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                         <label class="input-labels">Gender </label>
                                                <div class="input-groups">
                                                    <div class="input-wrap">
                                              
                                                        <input class="input-fields jsrequired "  <?php echo ($getProfile['gender'] == '1') ? 'checked="checked"' : '';?>  type="radio"  name="gender" value="1" tabindex="5" disabled>
                                                        <span>Male</span>
                                                        </input>
                                                    </div>
                                                    <div class="input-wrap">
                                                        <input class="input-fields " <?php echo ($getProfile['gender'] == '2') ? 'checked="checked"' : '';?>  type="radio"   name="gender" value="2" disabled>
                                                        <span>Female</span>
                                                        </input>
                                                    </div>
                                                </div>
                              
                              
                              
                                </div>          
					
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        	<label>Dob</label>
                            
                        
                                                    <input class="form-control datepicker_dob jsrequired" type="text" id="dob" name="dob" placeholder="DD-MM-YYYY" value="<?php if($getProfile['dateofbirth']!='0000-00-00'){echo $dob = date('d-m-Y',strtotime($getProfile['dateofbirth'])); }?>" tabindex="6" disabled/>
                                                </div>
					   </div>
					</div>
                    
                    
                    
                    
					<div class="row">
					<div class="form-group">
                    
					<div class="col-lg-7 col-md-8 col-sm-12 col-xs-12">
					<label>Address</label>
					<textarea class="form-control jsrequired" id="address" name="address" disabled placeholder="Please fill the Address" tabindex="7"><?php echo trim($getProfile['address']); ?></textarea>
					</div>
					
					</div>
					</div>
					<div class="row">
					<div class="form-group">
					<div class="col-lg-7 col-md-8 col-sm-12 col-xs-12 btn-container">
						<a href="javascript:void(0);" class="purple-btn editbtn" id="editbtn"><span>Edit Profile</span></a>
						<a href="javascript:void(0);" class="purple-btn" id="updatebtn" onClick="btnUpdate()"  ><span>Update</span></a>
						<a href="javascript:void(0);"  class="grey-btn" data-toggle="modal" data-target="#changepwd"><span>Change Password</span></a>
					</div>
					
					</div>
					</div>
					
					</form>
				
				</div>
			</div>
			<div role="tabpanel" class="tab-pane" id="bookinghistory">
				<div class="panel-group history-accordian" id="accordion" role="tablist" aria-multiselectable="true">
                <?php 
				if(!empty($getBookingDetails)) {?>
			<?php	foreach($getBookingDetails as $booking) {?>
  <div class=" panel panel-default">
    <div class="panel-heading" role="tab" id="heading<?php echo $booking['bookingid']; ?>">
      <h4 class="panel-title">
        <a role="button" class="collapsed" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $booking['bookingid']; ?>" aria-expanded="true" aria-controls="collapse<?php echo $booking['bookingid']; ?>">
          <div class="col-lg-4 col-md-4 col-sm-4 booking-title">
           <?php if( isset($booking['home_vist']) && $booking['home_vist']=='1' ){?> 
		 <span>Home Visit</span>
          <?php } else { ?>
            <span><?php echo $booking['labname'];?></span>
            <?php } ?>
            
            <p class="booking-value"><?php echo '#'.$booking['bookingid'].' - ';?> <?php if($booking['check_booking']=='2'){ echo 'Enquire'; }else if($booking['check_booking']=='1'){ echo $booking['pstatus'];}?></p> 
		  </div>
          <div class="col-lg-3 col-md-3 col-sm-4">
			<p class="booking-label">Patient Name</p>
			<p class="booking-value"><?php echo $booking['name'];?></p>
		  </div>
		  <div class="col-lg-4 col-md-4 col-sm-4">
			<p class="booking-label">Prefered Date </p>
			<p class="booking-value"><?php echo $booking['pdate']; ?></p>
		  </div>
		  <span class="accord-action"  ></span>
        </a>
      </h4>
    </div>
    <div id="collapse<?php echo $booking['bookingid']; ?>" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading<?php echo $booking['bookingid']; ?>">
    <div class="panel-body">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  booking-single b-all-1">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 bookingsingle-inner nopad-xs">
            <?php if($booking['package']!=''){?>
				<p class="booking-label">Package</p>
				<p class="booking-title"><ul><li><?php echo $booking['package'];?></li></ul>
</p>
<?php } ?>

<?php if($booking['test']!=''){?>
				<p class="booking-label">Test</p>
				<p class="booking-title"><ul><li><?php echo $booking['test'];?></li></ul>
</p>
<?php if($booking['total_amount']>0) { ?>
<ul><li><span class="item_title_total">Total</span><span class="item_price_total"><?php echo  $booking['currency'].' '.$booking['total_amount'];?></span></li></ul>
<?php } ?>

<?php } ?>
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  booking-single  b-b-1 nopad">
			<div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 bookingsingle-inner nopad">
				<div class="medium-title text-pink">Patient Details</div>
				<div class="row">
					<div class="form-group">
					<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<p class="booking-label">Patient Name</p>
					<p class="booking-value"><?php echo $booking['name'];?></p>
					</div>
					<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<p class="booking-label">Phone</p>
					
				
                    <p class="booking-value"><?php echo $booking['phone'];?></p>
                    
                    
					</div>
					<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
					<p class="booking-label">Email</p>
					<p class="booking-value"><?php echo $booking['email'];?></p>
					</div>
					</div>
					</div>
					<div class="row">
					<div class="form-group">
					<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
					<p class="booking-label">Address </p>
					<p class="booking-value"><?php echo $booking['caddress'];?></p>
					</div>
                    
                    <?php if($booking['payment_mode_details']!=''){ ?>
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
					<p class="booking-label">Payment Option </p>
					<p class="booking-value"><?php echo $booking['payment_mode_details'];?></p>
					</div>
                    <?php } ?>
                 
					
					</div>
                    
					</div>
                    
                    <?php if($booking['check_booking']=='1'){ 
					$out =  explode('<tr>',$booking['payment_transaction']);
					$tracking_id= str_replace(array('<td>tracking_id</td><td>', '</td></tr>'),'',$out['2']);
 $bank_ref_no = str_replace(array('<td>bank_ref_no</td><td>', '</td></tr>'),'',$out['3']);
					?>
                    <div class="row">
					<div class="form-group">
					<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
					<p class="booking-label">Tracking Id </p>
					<p class="booking-value"><?php echo $tracking_id;?></p>
					</div>
                    
                    
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
					<p class="booking-label">Bank Ref.no. </p>
					<p class="booking-value"><?php echo $bank_ref_no;?></p>
					</div>
                    
                 
					
					</div>
                    </div>
					<?php } ?>
                    
					
                    
			</div>
		</div>
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  booking-single  b-b-1 nopad">
			<div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 bookingsingle-inner nopad">
				<div class="medium-title text-pink m-b-5">Prefered Time</div>
				<div class="row">
					<div class="form-group">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    
					
					<p class="booking-value"><?php echo $booking['pdate'];?> &nbsp;     <?php if( isset($booking['home_vist']) && $booking['home_vist']=='1' ){?> 
                    <?php echo $booking['prefered_time'];?></p>
					<?php } else {?>
					<?php echo $booking['timing'].' - '.$booking['weeks'];?></p>
                    <?php } ?>
					</div>
					</div>
					</div>
					
			</div>
		</div>
        <?php if( isset($booking['home_vist']) && $booking['home_vist']!='1' ){?>
        
        
		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  booking-single  b-b-1 nopad">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 bookingsingle-inner nopad">
				<div class="medium-title text-pink">Lab Details</div>
				<div class="row">
					<div class="form-group">
					<div class="col-lg-5 col-md-5 col-sm-7 col-xs-12">
					<div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 nopad">
					<p class="booking-label">Name</p>
					<p class="booking-value">
					<span class="booking-title m-b-0"><?php echo $booking['labname'];?> </span>
					<?php echo $booking['address'].','.$booking['nearby'].','.$booking['areaname'] ;?>
					</p>
					</div>
					</div>
					<div class="col-lg-3 col-md-3 col-sm-5 col-xs-12">
					<p class="booking-label">Phone</p>
					
					<p class="booking-title m-b-0"><?php echo $booking['mobile'];?></p>
                   <p class="booking-title m-b-0"> <?php echo $booking['landline'];?></p>
					
					</div>
					<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
					<div class="p-t-20">
                    
                     <?php if($booking['googlemap_url']!='') { ?>
                             <a href="<?php echo $booking['googlemap_url'];?>" target="_blank"  class="common-btn"><i class="fa fa-map-marker" aria-hidden="true"></i>
                                            <span class="btns-text">Get Direction</span></a>
                                            <?php } else{ ?>
                                               <a href="http://maps.google.com/maps?q=loc:<?php  echo $booking['latitude'].','.$booking['longitude'].'('.$booking['labname'].')'; ?>" target="_blank"  class="common-btn"><i class="fa fa-map-marker" aria-hidden="true"></i>
                                            <span class="btns-text">Get Direction</span></a>
                                            <?php }?>
				<!--		<a href="#" class="common-btn">Get Directions</a>-->
					 </div>
					</div>
					</div>
					</div>
					
			</div>
		</div>
        <?php } ?>
      </div>
      
    </div>
  </div> 
  
  <?php  }} else{ ?>
<div class="col-md-12 col-sm-12 col-xs-12 nopad common-msg"><div class="common-msginner">No Booking Found</div></div>

<?php } ?> 
  
</div>
			</div>
			<div role="tabpanel" class="tab-pane" id="dependency">
				<div class="panel-group history-accordian dependaddr-list" id="depend-accordion" >
				<div class="form-group text-right">
					<a href="javascript:void(0);" class="common-btn " data-toggle="modal" data-target="#addedit-addres"><i class="fa fa-plus"></i>&nbsp; Add New</a>
				</div>
                  <div class=" panel panel-default">
					<div class="panel-heading" role="tab" id="dependheading1">
					  <h4 class="panel-title">
                      
                      <?php
					  
					//  var_dump($getUserDependent);
					  if($getUserDependent){
						   foreach($getUserDependent as $userDependent){ ?>
						<a role="button" class="collapsed"  href="javascript:void(0);">
						 <div class="col-lg-3 col-md-3 col-sm-3">
							<p class="booking-label">Patient Name</p>
							<p class="booking-value"><?php echo $userDependent['firstname'].' '.$userDependent['lastname'];?></p>
						  </div>
						  <div class="col-lg-3 col-md-3 col-sm-3">
							<p class="booking-label">Phone</p>
							<p class="booking-value"><?php echo $userDependent['mobile'];?></p>
						  </div>
						  <div class="col-lg-4 col-md-4 col-sm-4">
							<p class="booking-label">Email</p>
							<p class="booking-value"><?php echo $userDependent['email'];?></p>
						  </div> 
						  <div class="col-lg-2 col-md-2 col-sm-2 text-right">
							<span class="circle-btn green-btn" onClick="editDependent('<?php echo base64_encode(trim($userDependent['usershipaddID']));?>')" data-toggle="modal" data-target="#addedit-addres"><i class="fa fa-edit"></i></span>
							<span class="circle-btn red-btn" onClick="deleteDependent('<?php echo base64_encode(trim($userDependent['usershipaddID']));?>')"><i class="fa fa-trash"></i></span>
						  </div>
						 
						</a>
                        <?php }?>
						 <?php  } else{ ?>
<div class="col-md-12 col-sm-12 col-xs-12 nopad common-msg"><div class="common-msginner">No Dependent Address Found</div></div>

<?php } ?> 
					  </h4>
					</div>
					</div> 
				
  
      
</div>
			</div>
		</div>
		</div>
	</div>
	</div>
</div>

<div class="modal fade changepwd-wraper" id="changepwd" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="medium-title text-pink">Change password</h4>
      </div>
      <div class="modal-body">
        <form id="frmuserProfilepass" name="frmuserProfilepass" class="signup-form" action="#" method="post">
			 <div class="row">
			 <div class="col-lg-10 col-lg-offset-1 col-md-10 col-md-offset-1 col-sm-12 col-xs-12">
			 <div class="col-lg-12 form-fields">
                    <input type="password" class="form-control jsrequired" id="curpwd" name="curpwd" placeholder="Current Password" tabindex="1"> 
              </div>
			  <div class="col-lg-12 form-fields">
                    <input type="password" class="form-control jsrequired pwcheck " id="newpwd" name="newpwd" placeholder="New Password" tabindex="2"> 
                    <div class="input-group-btn password_note">
                      <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" ><i class="fa fa-info-circle"></i></button>
                      <ul class="dropdown-menu dropdown-menu-right">
                        <li>1. Must contain at least one digit :0-9</li>
                        <li>2. Must contain at least one Upper case character : A-Z</li>
                        <li>3. Must contain lower case character : a-z</li>
                        <li>4. Password Length minimum should be : 8</li>
                      </ul>
                    </div>
              </div>
              <div class="col-lg-12 form-fields">
                    <input type="password" class="form-control jsrequired" id="conpwd" name="conpwd" placeholder="Confirm Password" data-rule-equalTo="#newpwd" tabindex="3" > 
              </div>
              </div>
              </div>
              
              
             <div class="text-center">
                    <input class="purple-btn" type="submit" id="submit" name="submit" value="Change Password" onClick="return changePassword()"/>
               </div>
		</form>
      </div>
     
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade changepwd-wraper" id="addedit-addres" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="medium-title text-pink">Dependency Info</h4>
      </div>
      <div class="modal-body">
       <div class="profileinfo-wraper nopad">
					<form class="profileform dependent_form"  id="dependent_form" action="" name="dependent_form" method="post">
                    
					<div class="row">
					<div class="form-group">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<label>First Name</label>
					<input type="text" class="form-control jsrequired" id="firstname" name="firstname" value="" tabindex="1"  />
					</div>
                    
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<label>Last Name</label>
					<input type="text" class="form-control jsrequired" id="lastname" name="lastname" value=""  tabindex="2" />
					</div>
                    
                    
					
                    </div>
					</div>
					<div class="row">
					<div class="form-group">
					<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<label>Email</label>
					<input type="email" class="form-control jsrequired" id="emailid" name="emailid" value=""  tabindex="3" />
					</div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
					<label>Phone</label>
					<input type="text" class="form-control jsrequired" id="mobileno" name="mobileno" value="" onKeyPress="return isNumber(event)" maxlength="10" tabindex="4" />
					</div>
                   
					   </div>
					</div>
					<div class="row">
					<div class="form-group">
					 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                         <label class="input-labels">Gender</label>
                                                <div class="input-groups">
                                                    <div class="input-wrap">
                                              
                                                        <input class="input-fields jsrequired " id="male" type="radio"  name="gender" value="1" tabindex="5" >
                                                        <span>Male</span>
                                                        </input>
                                                    </div>
                                                    <div class="input-wrap">
                                                        <input class="input-fields"  id="female"   type="radio"   name="gender" value="2" 	>
                                                        <span>Female</span>
                                                        </input>
                                                    </div>
                                                </div>
                              
                              
                              
                                </div>          
					
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        	<label>Dob</label>
                                                    <input class="form-control datepicker_dob jsrequired" type="text" id="dob" name="dob" placeholder="Birth Date" value="" tabindex="6" />
                                                    
                                                </div>
                   
					   </div>
					</div>
					<div class="row">
					<div class="form-group">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<label>Address</label>
					<textarea class="form-control jsrequired" id="address" name="address"  placeholder="Please fill the details" tabindex="7"></textarea>
                    
                        <input class="form-control jsrequired" type="hidden" id="profile_id" name="profile_id"  value="" />
					</div>
					
					</div>
					</div>
					<div class="row">
					<div class="">
					<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 btn-container modal-btncont text-center">
						
						<a href="javascript:void(0);" class="purple-btn" id="submitbtndependent"><span>Submit</span></a>
						
					</div>
					
					</div>
					</div>
					
					</form>
				
				</div>
      </div>
     
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
 <?php include('includes/footer.php'); ?>
 
 <script>
	$("#editbtn").click(function(){
		//alert();
		$(".profileform").removeClass("displayform");
		$(".profileform .form-control , .profileform .input-fields ").removeAttr("disabled");
		//$(".profileform .form-control").removeAttr("disabled");
	});
	
	
	
 </script>
 
 
 <script type="text/javascript">

$(function(){	

	$("#country_sel").change(function(){
		
	
			
		if($(this).val() !=''){
			
			$.ajax({
					method     : 'POST',
					dataType   : 'json',
					url: "<?php echo BASE_URL; ?>ajax/country_state",
					data: 'country='+$(this).val(),
					beforesend:loading(),
					cache: false,
					success: function(response){
						unloading();										
					$("#stateid").html(response.rslt);
					$("#stateid").select2("val", "");	
					
					$("#cityid").html('<option value="">Select</option>');
					$("#cityid").select2("val", "");
					
					$("#areaid").html('<option value="">Select</option>');
					$("#areaid").select2("val", "");
						
					},
					error:function(msg) {
						unloading();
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
				}				
			});    
		}      
	});

});
$('#addedit-addres').on('hidden.bs.modal', function (e) {
  // do something...

//alert('asd');
 // var validator = $("#dependent_form" ).validate();
 document.getElementById("dependent_form").reset(); 

  $("#dependent_form #male").prop('checked', '');
	$("#dependent_form #female").prop('checked', '');
	$('#dependent_form #address').val('');
	

  
})



$(function(){
  var hash = window.location.hash;
  hash && $('ul.nav a[href="' + hash + '"]').tab('show');

  $('.nav-tabs a').click(function (e) {
    $(this).tab('show');
    var scrollmem = $('body').scrollTop() || $('html').scrollTop();
    window.location.hash = this.hash;
    $('html,body').scrollTop(scrollmem);
  });
});
	
</script>