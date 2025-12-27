<?php
class news_clipping extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
	// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
		
			$storylist=$common->getpressreleaseList('','',Presslistingcount_image);
			$storylistcount=$common->getpressreleaseList('','','');
			
			$getyearlist = $common->getfeatureyearNews();
		
	 	$template = $this->loadView('news_clipping_view');
		
		$headcss='<meta name="description" content="Catch Up the news clipping of neuberg diagnostics and know more about the diagnostic introduction in the present world">
				  <meta name="keywords" content=" ">
				  
				  <title>Catch Our Latest News Clipping At Various Newpaper All Over India</title>';
		$template->set('menu_disp', 'news_clipping');	 
	    $template->set('headcss',$headcss);
	
	
	 //  For Location 	
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		$template->set('getpagecount', Presslistingcount_image);
		$template->set('getyearlist',$getyearlist);
		
		$template->set('storylist', $storylist);
		$template->set('storylistcount', $storylistcount);
		
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
