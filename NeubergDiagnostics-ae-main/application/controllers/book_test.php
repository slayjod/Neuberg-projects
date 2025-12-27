<?php
class book_test extends Controller {
	function index()
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
	
	 	$template = $this->loadView('book_test_view');
		
		$headcss='<meta name="description" content="Have a look at our team and their designation and experiance level in current field in Neuberg Diagnostics">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics - Our Book Test</title>';
		$template->set('menu_disp', 'book_test');	 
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
