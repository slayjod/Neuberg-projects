<?php
class disclaimer extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();

	
	 	$template = $this->loadView('disclaimer_view');
		
		$headcss='<meta name="description" content="Do you have any queries related to the website disclaimer? Neuberg diagnostics covers all the information to know about the disclaimer for using their website.">
				  <meta name="keywords" content=" ">
				  
				  <title>Disclaimer </title>';
		$template->set('menu_disp', 'termsandconditions');	 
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
