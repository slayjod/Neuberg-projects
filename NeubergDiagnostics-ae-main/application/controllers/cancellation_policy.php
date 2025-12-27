<?php
class cancellation_policy extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
		$getLocations  = $common->getLocations();
	
	 	$template = $this->loadView('cancellation_policy_view');
		
		$headcss='<meta name="description" content="Looking for best diagnostic labs in India? For various tests, home health checkup and wellness management programs, head out to Neuberg for excellent services.">
				  <meta name="keywords" content=" ">
				  
				  <title>Cancellation & Rescheduling Policy | Best health services from top diagnostics labs in india - Neuberg</title>';
		$template->set('menu_disp', 'cancellation-policy');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
	$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	
	$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
