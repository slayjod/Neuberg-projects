<?php
class mycart extends Controller {
	function index()
	{
		
		
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		/*if($getcartcount==0){
		header('Location:'.BASE_URL);
		}*/
		
		$getcartpackage = $usermodel->getCartItemsPackages();
		$getCartTests = $usermodel->getCartTests();
		
		$getdatePicker= $common->getdatapicker();
		
		
		//$getdate[]='';
		
		
		//$myJSON = json_encode($getdatePicker);

		//echo $getdatePicker;
		//exit;
		
	//var_dump($getdatePicker);
//	
	//	print_r (explode(",",$getdatePicker));
		
      
		
	//print_r( explode(' ' ,$getdatePicker ));
	//$b = array_map(',',$getdatePicker);
/*print_r($trimmed_array);
 
	$b = array_map("cube", $getdatePicker);*/
	//$b = implode(",",$getdatePicker);
	//	print_r($b);
		//$c = array_map("-", $getdatePicker);
	//	$c= str_replace($b, "-", ",");
	//		print_r($c);
	//implode(",",$getdatePicker);

//echo $datenew;
	//exit;
			
		
	
		
		
		$getLocationLabDetails = $usermodel->getLocationLabDetails();

		
		
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();

$getpaymentURL  = $common->getpaymentURL();
	
	
	$getCurrencyFormat= $common->getCurrencyFormat();
	 	$template = $this->loadView('mycart_view');
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Mycart</title>';
		$template->set('menu_disp', 'mycart');	 
	    $template->set('headcss',$headcss);
	
	//  For Location 	
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
	 
	 
	 $template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		$template->set('getcartpackage',$getcartpackage);
		$template->set('getCartTests',$getCartTests);
		$template->set('getCurrencyFormat',$getCurrencyFormat);
		
		$template->set('getpaymentURL',$getpaymentURL);
		
		

		
		$template->set('getLocationLabDetails',$getLocationLabDetails);
		$template->set('getdatePicker',$getdatePicker);
	
		
		
	
	
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
