<?php
class newsdetail extends Controller {
	
	function index($code)
	
	{
		
		
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		
		$newsDetail=$common->getNewsInitiativeList('1',$code,'',listingcount);
		
	
				$getnewsImages=$common->getNewsImage($newsDetail[0]['newsid']);

	
	 	$template = $this->loadView('news_detailview');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'about_us');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
	$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	
	
	$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		$template->set('newsDetail', $newsDetail);
				$template->set('newsImg', $getnewsImages);
		
		
	
	
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
