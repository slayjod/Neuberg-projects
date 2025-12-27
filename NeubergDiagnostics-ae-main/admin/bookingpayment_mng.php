<?php 
$menudisp = "bookingpayments";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeBookingPayments($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public1_url."error.php");
}
else if(trim($res_modm_prm['ViewPrm'])=="0") {
	header("Location:".admin_public1_url."error.php");
}
//check permission - END

?>  



<div class="page-head">
		<div class="container-fluid">
			<!-- BEGIN PAGE TITLE -->
			<div class="page-title col-md-12">
				<h1>Manage Booking Payments
				 <span class="btn-group pull-right">
			<?php /*?><?php 
			  if(trim($res_modm_prm['AddPrm'])=="1") {
			 ?>
				<a href="bookingpayments_form.php" class="btn blue-hoki dropdown-toggle waves-effect waves-light">
				<i class="fa fa-plus"></i> <span class="m-l-5"></span> Add Department 
				</a>
								
			<?php } ?><?php */?>
			
		</span></h1>
				 
			</div>
			<!-- END PAGE TITLE -->
	
		</div>
	</div>
<!-- Page-Title - START -->

<!-- Page-Title - START -->



 <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">Booking Payments List</h3>
				<input type="hidden" name="disptblname" id="disptblname" value="<?php echo "bookingpayments"; ?>" />
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<table id="tblresult" class="table table-striped table-bordered">
							<thead>
								<tr>
                                 <th>Order Number</th>
                                  <th>Name</th>
                                  <th>EmailId</th>
                                  <th>Phone</th>
                                  <th>City</th>
                                  <th>Package</th>
                                  <th>Amount</th>
                                  <th>Cityname</th>
                                  <th>Payment Status</th>
                                  <th>Transaction Details</th>
							   </tr>
							</thead>  
						 </table>
					</div>
			   </div>
		   </div>
	   </div>
	</div>
</div>
</div>
<div class="modal fade CandidateTrackerMail-modal" id="myModalPaymentTransactionDetails" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg payment-popup">
    <div class="modal-content">
      <div class="modal-header" >
        <h4 class="modal-title">Transaction Detail</h4>
        <button type="button" class="close modal-closebtn" data-dismiss="modal" aria-hidden="true">&times;</button>
      </div>
      <div class="modal-body">
        <div class="modal_PaymentTransactionDetails" id="modal_PaymentTransactionDetails" style="height: 500px; overflow-x: hidden;"> </div>
      </div>
    </div>
  </div>
</div>

<!-- Main Content - End -->      
          
<?php include "includes/footer.php"; ?>  	

 <script>
      $(function () {       
		datatblCal(dataGridHdn);
      });


		
  </script>