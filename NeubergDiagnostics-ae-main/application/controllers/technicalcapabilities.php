<?php
class technicalcapabilities extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		$getSerachKey  = $common->getSerachKey();
	
	 	$template = $this->loadView('technicalcapabilities_view');
		
		$headcss='<meta name="description" content="Neuberg is the only lab chain with 3 reference laboratories in Bangalore, Ahmedabad, and Durban. We pride ourselves on using the latest technologies to our customers.">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics is highly experienced and qualified team of pathologists, biochemists, consultants, geneticists and paramedical staff</title>';
		$template->set('menu_disp', 'technicalcapabilities');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
	$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	
	$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		$template->set('getSerachKey',$getSerachKey);
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
