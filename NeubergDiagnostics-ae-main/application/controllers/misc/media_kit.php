<?php
class media_kit extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		
		
	 	$template = $this->loadView('media_kit_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'media_kit');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
