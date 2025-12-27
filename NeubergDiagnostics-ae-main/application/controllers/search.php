<?php
class search extends Controller {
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
		
		$getCurrencyFormat= $common->getCurrencyFormat();
		
		if(empty($_REQUEST['s'])){
		  $this->redirect('packages');
		  }
		
		$getSearch  = $common->getSearch($_REQUEST);
		
			//var_dump($getSearch);
			//exit;

	
	 	$template = $this->loadView('search_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'search');	 
	    $template->set('headcss',$headcss);
		
		//  For Location 	
	$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);

$template->set('getCurrencyFormat',$getCurrencyFormat);
	
	
	$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		$template->set('getSearch',$getSearch);
		$template->set('getSerachKey',$getSerachKey);
		
	

	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
