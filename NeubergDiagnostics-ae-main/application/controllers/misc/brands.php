<?php
class brands extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
	
	 	$template = $this->loadView('brands_view');
		
		$headcss='<meta name="description" content="Neuberg Diagnostics Is A World One Diagnostic Brand And Have wide range of branches in various location">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics Is A World One Diagnostic Brand</title>';
		$template->set('menu_disp', 'brands');	 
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
