<?php
class guest_booking_details extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		
		
		// For Location 
     	$getCountry  = $common->getCountry();
		$getLocations  = $common->getLocations();
		//var_dump($_POST["encResp"]);
	//	exit;
		$payment_response=$common->ccavResponseHandlerForGuestBooking($_REQUEST);
//print_r($payment_response); exit;
	 
	 
		
	 	$template = $this->loadView('ccavResponseHandlerForGuestBooking_view');
		
	
		
		$headcss='<meta name="description" content="Our consultants and trained support personnel are available on-site to guide you through the process - Neuberg Diagnostics">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg believes in empowering customers to become more aware</title>';
		$template->set('menu_disp', 'services');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
	$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	
	$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		$template->set('payment_response',$payment_response);
	$getTransactionDetails  = $common->getGuestBookingTransactionDetails($payment_response['order_id']);	
	$getTransactionDetails_info  = $common->getGuestBookingTransactionDetails_info($payment_response['order_id']);	
	$template->set('getTransactionDetails',$getTransactionDetails);
	$template->set('order_status',$payment_response['order_status']);
	$template->set('transaction_id',$payment_response['transaction_id']);
	$template->set('transactionDetails_info',$getTransactionDetails_info);

	if($payment_response['transaction_id']==''){
		header('Location:'.BASE_URL);
	}
	
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
