<?php
class about_us extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();

	
	 	$template = $this->loadView('about_us_view');
		
		$headcss='<meta name="description" content="Looking for the best pathology lab for blood test in India? Then head over to Neuberg Diagnostics. We provide the most comprehensive tests. Visit our website today!">
				  <meta name="keywords" content=" ">
				  
				  <title>Best Pathology Lab for Blood Test in India.</title>';
		$template->set('menu_disp', 'about_us');	 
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
