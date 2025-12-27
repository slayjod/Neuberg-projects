<?php

require_once(APP_DIR .'models/common_function.php');
class profile extends Controller {
	function index()
	{
			isLoggedIn($this);	
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getUserDependent=$usermodel->getUserDependent($_SESSION['userID']);
		
		
		$getcartcount = $usermodel->getCartcount();
	
			// For Location 
		
		$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		$getBookingDetails=$common->getBookingDetails($_SESSION['userID']);

	
	 	$template = $this->loadView('profile_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'profile');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
	$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	
	
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		$template->set('getBookingDetails',$getBookingDetails);
		$template->set('getUserDependent',$getUserDependent);
	
		
		//var_dump($getCountry);
		
		
		
		
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
