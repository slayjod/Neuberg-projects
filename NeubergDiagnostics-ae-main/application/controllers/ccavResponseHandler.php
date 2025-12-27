<?php
class ccavResponseHandler extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
		$getLocations  = $common->getLocations();
		$payment_response=$common->ccavResponseHandler($_REQUEST);
		//print_r($payment_response); exit;
		
	 	$template = $this->loadView('ccavResponseHandler_view');
		
	
		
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
	$getTransactionDetails  = $common->getTransactionDetails($payment_response['order_id']);	
	
	/*if($payment_response['transaction_id']==''){
		$this->redirect('main');
		}*/
	
	
	$template->set('getTransactionDetails',$getTransactionDetails);
	$template->set('order_status',$payment_response['order_status']);
	$template->set('transaction_id',$payment_response['transaction_id']);
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
