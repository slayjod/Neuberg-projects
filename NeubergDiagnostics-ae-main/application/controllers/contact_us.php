<?php
class contact_us extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		
	
	 	$template = $this->loadView('contact_us_view');
		
		$headcss='<meta name="description" content="Have questions about our products, support services or anything else? Let us know and we ll get back to you.">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics - Contact Us</title>';
		$template->set('menu_disp', 'contact_us');	 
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
