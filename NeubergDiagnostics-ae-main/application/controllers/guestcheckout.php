<?php
require_once(APP_DIR .'models/common_function.php');
class guestcheckout extends Controller {
	function index()
	{
		
		//
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		//$getcartcount = $common->isCartIn();
		
		$getcartcount = $usermodel->getCartcount();
	//	$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getCartcount_guest = $usermodel->getCartcount_guest();
		
		/*if($getCartcount_guest=='0'){
			isCartIn($this);
			
			}*/
		
		if($getCartcount_guest==0){
		header('Location:'.BASE_URL);
		}
		
		$getCurrencyFormat= $common->getCurrencyFormat();
		$getcartpackage = $usermodel->getCartItemsPackages();
		$getCartTests = $usermodel->getCartTests();
		
				
		
	
		
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();
$getpaymentURL  = $common->getpaymentURL();
	
	 	$template = $this->loadView('guestcheckout_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'guestcheckout');	 
	    $template->set('headcss',$headcss);
	
	//  For Location 	
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	 
	 
	// $template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		$template->set('getcartpackage',$getcartpackage);
		$template->set('getCartTests',$getCartTests);
		
		$template->set('getCurrencyFormat',$getCurrencyFormat);
		$template->set('getpaymentURL',$getpaymentURL);
		

		

		
		
		
	
	
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
