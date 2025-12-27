<?php
class booking_thanks extends Controller {
	function index($serivcename=null)
	{
		$order_id=base64_decode($_REQUEST['order_id']);
		$order_status=base64_decode($_REQUEST['order_status']);
		$transaction_id=base64_decode($_REQUEST['transaction_id']);
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
$getTransactionDetails  = $common->getTransactionDetails($order_id);

	
	 	$template = $this->loadView('bookingthanks_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'thanks');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
	$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	
	$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
	
	$template->set('getservice',$serivcename);
	$template->set('getTransactionDetails',$getTransactionDetails);
	$template->set('order_status',$order_status);
	$template->set('transaction_id',$transaction_id);
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
