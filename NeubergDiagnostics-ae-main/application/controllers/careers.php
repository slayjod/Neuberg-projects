<?php
class careers extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		
		$getCategoryProductsForListing  = $common->getCareers('',listingcount);
		$getProjectstatuscount = $common->getCareers('','');
		
		$getCarrerLocations  = $common->getCarrerLocations();
	
		$getCarrerFunctions  = $common->getCarrerFunctions();
		
	
	 	$template = $this->loadView('careers_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'careers');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
		$template->set('getCategoryProductsForListing',$getCategoryProductsForListing);
		$template->set('getproductscount',$getProjectstatuscount);
		$template->set('getpagecount', listingcount);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
	//	var_dump($getCarrerLocations);
		
		$template->set('getCarrerLocations',$getCarrerLocations);
		
		$template->set('getCarrerFunctions',$getCarrerFunctions);
	
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
