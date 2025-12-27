<?php
class stories_details extends Controller {
	function index($code)
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		$storyDetail=$common->getFeaturestoriesList($code,'',$getpagecount);
		
	// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();

 if(empty($storyDetail)){
		  $this->redirect('featured_stories');
		  }
		
	 	$template = $this->loadView('stories_details_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'stories_details');	 
	    $template->set('headcss',$headcss);
	
	
	 //  For Location 	
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
		$template->set('storyDetail', $storyDetail);
		
		//var_dump($storyDetail);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
