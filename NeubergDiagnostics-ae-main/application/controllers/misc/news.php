<?php
class news extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		
		$newsList=$common->getNewsInitiativeList('1','','',listingcount);
	
			$getyearlist = $common->getnewyear('1');
			
			$newsListcount=$common->getNewsInitiativeList('1','','','');
			

	
	 	$template = $this->loadView('news_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'about_us');	 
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
