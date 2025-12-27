<?php
class eventdetail extends Controller {
	
	function index($code)
	
	{
		
		
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
			// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		
		$newsDetail=$common->getEventsInitiativeList('1',$code,'',listingcount);
		
	
				$getnewsImages=$common->getEventsImage($newsDetail[0]['newseventid']);

	
	 	$template = $this->loadView('event_detailview');
		
		$headcss='<meta name="description" content="'.$newsDetail[0]['meta_desc'].'">
				  <meta name="keywords" content="'.$newsDetail[0]['meta_keyword'].'">
				  
				  <title>'.$newsDetail[0]['meta_title'].'</title>';
		$template->set('menu_disp', 'eventdetail');	 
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
