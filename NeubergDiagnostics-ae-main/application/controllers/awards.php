<?php
class awards extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();

	
	 	$template = $this->loadView('awards_view');
		
		$headcss='<meta name="description" content=" 
Neuberg diagnostics is honoured to have received various awards. Visit Neuberg for information about the stories, awards, team, brand and diagnostic chain.  ">
				  <meta name="keywords" content=" ">
				  
				  <title>Awards</title>';
		$template->set('menu_disp', 'awards');	 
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
