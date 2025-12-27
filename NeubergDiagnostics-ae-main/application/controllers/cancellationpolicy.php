<?php
class cancellationpolicy extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();

	
	 	$template = $this->loadView('cancellationpolicy_view');
		
		$headcss='<meta name="description" content="Neuberg diagnostics introduces cancellation policy to help customers as much as possible. To know more about the policy and eligibility, visit the web page.">
				  <meta name="keywords" content=" ">
				  
				  <title>Cancellation Policy</title>';
		$template->set('menu_disp', 'cancellationpolicy');	 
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
