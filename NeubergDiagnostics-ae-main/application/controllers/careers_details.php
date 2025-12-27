<?php
class careers_details extends Controller {
	function index($jobid)
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		$getJobDetails  = $common->getJobDetails($jobid);
	
	 	$template = $this->loadView('careers_details_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'careers_details');	 
	    $template->set('headcss',$headcss);
	
	
	//  For Location 	
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		$template->set('getJobDetails',$getJobDetails);
		
		
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
