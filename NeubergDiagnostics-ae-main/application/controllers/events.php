<?php
class events extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		
		$newsList=$common->getEventsInitiativeList('1','','',listingcount);
		
		 
	
			$getyearlist = $common->geteventyear('1');

			
			$newsListcount=$common->getEventsInitiativeList('1','','','');
			
	 	$template = $this->loadView('events_view');
		
		$headcss='<meta name="description" content="Catch Up the events organized by neuberg diagnostics and know more about the diagnostic introduction in the coming periods">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics - Events</title>';
		$template->set('menu_disp', 'events');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
	$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	$template->set('getpagecount', listingcount);
		
		
		$template->set('getyearlist',$getyearlist);
			
			$template->set('newsList', $newsList);
			$template->set('newsListcount', $newsListcount);
			
		
	
	$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
