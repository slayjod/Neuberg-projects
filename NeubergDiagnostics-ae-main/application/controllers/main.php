<?php
class Main extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');						
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);						
		$getcartcount = $usermodel->getCartcount();	 
		
		$getPackageList  = $common->getPackageList($packageid,$packageslug,listingcountforHomepage);
		$getNewsList  = $common->getNewsList(listingcountforHomepage);
		$getCurrencyFormat= $common->getCurrencyFormat();
		
		// For Location 
     	$getCountry  = $common->getCountry();
		$getCity  = $common->getCity();
		
		$getLocations  = $common->getLocations();
		$getBannerLocation = $common->getBannerLocation();

	 	$template = $this->loadView('home_view');
		/*
		$headcss='<meta name="description" content="Neuberg Diagnostics (Middle East) functions on state of the art equipments & technology, backed by experienced medical professionals and time tested processes that ensure high accuracy and quality of reporting.">
	  <meta name="keywords" content=" ">
		<title>Neuberg Diagnostics Laboratory | Lab system and digital vehicle tracking</title>';
		*/
		$headcss='<meta name="description" content="Neuberg Diagnostics (Middle East) functions on state of the art equipments & technology, backed by experienced medical professionals and time tested processes that ensure high accuracy and quality of reporting."><title>Neubergdiagnostics Middle East | Enhance Lives with Holistic Healthcare</title>';
		$template->set('menu_disp', 'home');	 
	    $template->set('headcss',$headcss);
		
			//  For Location 	
		$template->set('getCountry',$getCountry);	
		$template->set('getCity',$getCity);
		
$template->set('getLocations',$getLocations);
	
	
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		$template->set('getPackageList',$getPackageList);
	
		$template->set('getNewsList',$getNewsList);
		$template->set('getBannerLocation',$getBannerLocation);
		$template->set('getCurrencyFormat',$getCurrencyFormat);
		
		
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
