<?php 
$menudisp = "managecustomer";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeOrders($db,'');

$order=$db->get_a_line("SELECT b.*,(case when b.home_vist=1 then 'Yes' else 'No' end) as home_vist_rest,ct.cityname,ml.labname,ap.areaname FROM ".tbl_booking_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id left join ".tbl_managelab." ml on ml.mlid = b.lab_id left join ".tbl_areapost." ap on ap.apid = b.area_id where b.bookingid = '".base64_decode($_REQUEST['id'])."' ");

	$labdetails = $db->get_a_line("select * from ".tbl_managelab." where mlid = '".$order['lab_id']."'");
	$userinfo = $db->get_a_line("select * from ".tbl_registeruser." where userID = '".$order['userid']."'");
	
$strQry_currency ="select cnt.currency_format from ".tbl_city." c inner join ".tbl_country." cnt on cnt.cid=c.cid and cnt.isactive=1  where c.isactive=1 and c.ciid='".$order['city_id']."'";
	 /*echo  $strQry_currency ;
	 exit;*/
	 $currency_format_rst=$db->get_a_line($strQry_currency);	

/*$order=$db->get_a_line("select *,case when order_status = 1 then 'Confirmed' when order_status = 2 then 'Cancelled' when order_status = 3 then 'Shipped' when order_status = 4 then 'Delivered' when order_status = 6 then 'Returned' end as orderstatus,order_status,gstprice as ordergst  from ".tbl_order."  where orderID = '".base64_decode($_REQUEST['id'])."' ");


	
	$userinfo = $db->get_a_line("select * from ".tbl_registeruser." where userID = '".$order['userid']."'");*/

?>  




<div class="page-head">
		<div class="container-fluid">
			<!-- BEGIN PAGE TITLE -->
			<div class="page-title col-md-12">
				<h1>Manage Booking				 </h1>
				 
			</div>
			<!-- END PAGE TITLE -->
	
		</div>
	</div>
<!-- Page-Title - START -->

<!-- Page-Title - START -->



 <!-- Main Content - START -->
<div class="row">
				<div class="col-md-12">
					<!-- Begin: life time stats -->
					<div class="portlet light">
						<div class="portlet-title">
							<div class="caption">
								<i class="icon-basket font-green-sharp"></i>
								<span class="caption-subject font-green-sharp bold uppercase">
								Booking #<?php echo $order['bookingid'];?> </span>
								<span class="caption-helper"><?php echo date('F d, Y h:i A',strtotime($order['createddate']));?></span>
							</div>
							<div class="actions">
								<a href="booking_mng.php" class="btn btn-default btn-circle">
								<i class="fa fa-angle-left"></i>
								<span class="hidden-480">
								Back </span>
								</a>
								 
							</div>
						</div>
						<div class="portlet-body">
							<div class="tabbable">
								<ul class="nav nav-tabs nav-tabs-lg">
									<li class="active">
										<a href="#tab_1" data-toggle="tab">
										Details </a>
									</li>
									 
									<!--<li>
										<a href="#tab_5" data-toggle="tab">
										History </a>
									</li>-->
								</ul>
								<div class="tab-content">
									<div class="tab-pane active" id="tab_1">
										<div class="row">
											<div class="col-md-12 col-sm-12">
												<div class="portlet grey-cascade box">
													<div class="portlet-title">
														<div class="caption">
															<i class="fa fa-cogs"></i>Booking Details
														</div>
														<!--<div class="actions">
															<a href="javascript:;" class="btn btn-default btn-sm">
															<i class="fa fa-pencil"></i> Edit </a>
														</div>-->
													</div>
													<div class="portlet-body">
														<div class="row static-info">
															<div class="col-md-8 name">
																<b> Booking #<?php echo $order['bookingid'];?></b>
															</div>
															
														</div>
                                                        
                                                      
                                                        
														<div class="row static-info">
															<div class="col-md-5 name">
																 Booking Date & Time:
															</div>
															<div class="col-md-7 value">
																 <?php echo date('F d, Y h:i A',strtotime($order['createddate']));?>
															</div>
														</div>
														<div class="row static-info">
															<div class="col-md-5 name">
																 Booking Status:
															</div>
															<div class="col-md-7 value">
                                                            <?php if($order['check_booking'] =='1'){
																echo 'Online Payment';
																?>
                                                                <br/>
                                                                 <?php // echo $order['bookingstatus'];
															 if($order['bookingstatus'] =='1' ){
																
																echo 'Yet To Confirm';
															}else if($order['bookingstatus'] =='2'){
																echo 'Confirm';
															}
															else if($order['bookingstatus'] =='3'){
																echo 'Cancel';
															}
															else if($order['bookingstatus'] =='2'){
																echo 'Completed';
															}
															else{
																echo '-';
																}
															?>
																<?php 
																
															}else {
																echo 'Online Enquiry';
																
																 }?>
                                                            
                                                           
															</div>
														</div>
														<div class="row static-info">
															<div class="col-md-5 name">
																 Location :
															</div>
															<div class="col-md-7 value">
																<?php echo $order['cityname'];?>
															</div>
														</div>
														<div class="row static-info">
															<div class="col-md-5 name">
																 Area :
															</div>
															<div class="col-md-7 value">
																	<?php echo $order['areaname'];?>
															</div>
														</div>
                                                        
                                                        <div class="row static-info">
															<div class="col-md-5 name">
																 Lab Name :
															</div>
															<div class="col-md-7 value">
																	<?php echo $order['labname'];?>
															</div>
														</div>
                                                        
                                                        
                                                         <div class="row static-info">
															<div class="col-md-5 name">
																 Home Visit :
															</div>
															<div class="col-md-7 value">
																	<?php echo $order['home_vist_rest'];?>
															</div>
														</div>
                                                        
                                                        
                                                        
                                                        
                                                        <div class="row static-info">
															<div class="col-md-5 name">
																Prefered Date:
															</div>
															<div class="col-md-7 value">
                                                            		 <?php echo date('F d, Y ',strtotime($order['prefered_date']));?>
															
															</div>
														</div>
													</div>
												</div>
											</div>
										 
										</div>
										<div class="row">
											<div class="col-md-6 col-sm-12">
												<div class="portlet grey-cascade box">
													<div class="portlet-title">
														<div class="caption">
															<i class="fa fa-cogs"></i>Lab Address
														</div>
														 
													</div>
													<div class="portlet-body">
														<div class="row static-info">
                                                        <?php if($order['home_vist']!='1') { ?>
															<div class="col-md-12 value">
																  <?php echo $labdetails['labname'];?><br>
                                                                   <?php echo $labdetails['address'];?><br>
                                                                     <?php echo $labdetails['nearby'];?><br>
                                                                     	<?php echo $order['areaname'];?><br>
                                                                     	<?php echo $order['cityname'].'.';?>
                                                                   
                                                                  
																 
                                                               <br>
                                                                Contact Person : <?php echo $labdetails['contactperson'];?><br>
                                                               
																 Email : <?php echo $labdetails['email'];?><br>
														
															</div>
                                                            <?php } ?>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-6 col-sm-12">
												<div class="portlet grey-cascade box">
													<div class="portlet-title">
														<div class="caption">
															<i class="fa fa-cogs"></i>Patient Details
														</div>
													</div>
													<div class="portlet-body">
														<div class="row static-info">
															<div class="col-md-12 value">
                                                            <div class="section-item">Name</div>
                                                        <div class="section-details"><?php echo $order['fname'].'&nbsp;'.$order['lname'];?></div>
                                                        
                                                        <div class="section-item">Dob</div>
                                                        <div class="section-details"> <?php echo date('F d, Y ',strtotime($order['dob']));?></div>
                                                        
                                                        <div class="section-item">Gender</div>
                                                        <div class="section-details"><?php if($order['gender']==1){ echo 'Male'; }else{echo 'Female';} ;?></div>
                                                        
                                                        <div class="section-item">Address</div>
                                                        <div class="section-details"><?php echo $order['address'];?></div>
                                                        
                                                        <div class="section-item">Email</div>
                                                        <div class="section-details"><?php echo $order['email'];?></div>
                                                        
                                                        <div class="section-item">Mobile</div>
                                                        <div class="section-details"><?php echo $order['phone'];?></div>
                                                        
                                                        
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
                                        
										<div class="row">
											<div class="col-md-12 col-sm-12">
												<div class="portlet grey-cascade box">
													<div class="portlet-title">
														<div class="caption">
															<i class="fa fa-cogs"></i>Booked Package / Test
														</div>
														 
													</div>
													<div class="portlet-body">
														<div class="table-responsive">
															<table class="table table-hover table-bordered table-striped">
															<thead>
                                                              <tr>
                                                                  <th>Name</th>
                                                                  <th>Type</th>
                                                                   <th>Price</th>
                                                               
                                                              </tr>
															</thead>
															<tbody>
                                                            <?php
														
															$cond ='';
															
															if($order['bookingid'] != ''){
		
		$cond = "and ac.bookingid = '". $order['bookingid']."'";
 	 }
														
	//$getcartpackage = $db->get_rsltset("select pm.packagetitle,ac.product_type,ac.productid,ac.price from ".tbl_booking_payment_info." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	$getcartpackage = $db->get_rsltset("select  ac.product_name as packagetitle,ac.product_type,ac.productid,ac.price from ".tbl_booking_payment_info." ac  where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
														
															foreach($getcartpackage as $package){
															?>
															<tr>
															<td><?php echo $package['packagetitle'];?></td>
                                                            <td><?php echo $package['product_type'];?></td>
                                                             <td><?php echo $currency_format_rst['currency_format'].' '.$package['price'];?></td>
                                                             </tr>
                                                            <?php }?>
                                                            
                                                            <?php  
															

	//$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.productid,ac.price from ".tbl_booking_payment_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
	
	$getCartTests = $db->get_rsltset("select ac.product_name as  testtitle,ac.product_type,ac.productid,ac.price from ".tbl_booking_payment_info." ac where 1=1 and ac.product_type='TEST'   ".$cond." ");
	

														
															foreach($getCartTests as $test){
															?>
															<tr>
															<td><?php echo $test['testtitle'];?></td>
                                                            <td><?php echo $test['product_type'];?></td>
                                                            <td><?php echo $currency_format_rst['currency_format'].' '.$test['price'];?></td>
                                                             </tr>
                                                            <?php }?>
                                                      
                                                      <?php if($order['total_amount']!=''){ ?>
                                                            <tr>
															<td></td>
                                                            <td>Total Amount</td>
                                                            <td><?php echo $currency_format_rst['currency_format'].' '.$order['total_amount'];?></td>
                                                             </tr>
                                                            
                                                            <?php } ?>
															</tbody>
															</table>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-6">
                                            <?php if($order['check_booking']!='2' && $order['payment_status']!='1' ){?>
                                            
                                            <div class="col-md-12">
															 Payment Details:
														</div> 
                                                        <div class="col-md-12">
                                            <?php  echo $order['payment_transaction']; ?> 
                                            </div>
                                            
                                            <?php  } ?>
											</div>
											<div class="col-md-6">
												<div class="well">
													<div class="row static-info align-reverse">
														<div class="col-md-12">
															 Booked User Details:
														</div>
														<div class="col-md-12 section-master-data">
                                                        <div class="section-item">Name</div>
                                                        <div class="section-details"><?php echo $userinfo['firstname'].'&nbsp;'.$userinfo['lastname'];?></div>
                                                        <div class="section-item">Email</div>
                                                        <div class="section-details"><?php echo $userinfo['emailid'];?></div>
                                                        <div class="section-item">Mobile</div>
                                                        <div class="section-details"> <?php echo $userinfo['mobileno'];?></div>
                                                        
													</div>
                                                    
                                                    
                                                  
												</div>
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

<!-- Main Content - End -->      
          
<?php include "includes/footer.php"; ?>  	


  
 