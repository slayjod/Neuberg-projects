<?php
class networks extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();

	
	 	$template = $this->loadView('network_view');
		
		$headcss='<meta name="description" content="We are focused on uniting borders across geographies to make better diagnosis a reality - Neuberg Diagnostics">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics - Networks</title>';
		$template->set('menu_disp', 'networks');	 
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
