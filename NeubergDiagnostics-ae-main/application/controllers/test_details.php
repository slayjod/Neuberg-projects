<?php
class test_details extends Controller {

	function index($locationname,$testslug)
	{
		/*echo $testslug;
		exit;
		*/
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		//$common->getAutoLocationDetails($locationname);
		if($locationname==''){
		$locationname=$_SESSION['location'];
		}
		$check404= $common->getAutoLocationDetails($locationname);
		if($check404==0){
		header('Location:'.BASE_URL.'page404');
		}
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		$getSerachKey  = $common->getSerachKey();
		
		$getLocationImage=$common->getLocationImage($_SESSION['location']);
		
		// For Location 
     	$getCountry  = $common->getCountry();
$getLocations  = $common->getLocations();

		$getPackageDetails  = $common->getTestDetails($testid,$testslug);
		
		$getTestDepartment  = $common->getTestDepartment($testid,$testslug);
		
		$getCurrencyFormat= $common->getCurrencyFormat();
		
		if(empty($getPackageDetails)){
		  $this->redirect('test');
		  }
		//$getTestSpecialty  = $common->getTestSpecialty($testid,$testslug);
		//$getTestCondition  = $common->getTestCondition($testid,$testslug);
		
		$getTestList  = $common->getTestList($locationname,$testslug,listingcountforProductpage);
		
		
		
		
	
	 	$template = $this->loadView('test_details_view');
			
		
		$headcss='<meta name="description" content=" Neuberg Diagnostics ">
				  <meta name="keywords" content=" ">
				  
				  <title>Neuberg Diagnostics </title>';
		$template->set('menu_disp', 'test_details');	 
	    $template->set('headcss',$headcss);
	
	//  For Location 	
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
		$template->set('getPackageDetails',$getPackageDetails);
		$template->set('getPackageTestDetails',$getPackageTestDetails);
		
		$template->set('getTestDepartment',$getTestDepartment);
		$template->set('getTestSpecialty',$getTestSpecialty);
		$template->set('getTestCondition',$getTestCondition);
		
		$template->set('getTestList',$getTestList);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		
		$template->set('getSerachKey',$getSerachKey);
		$template->set('getLocationImage',$getLocationImage);
		$template->set('getCurrencyFormat',$getCurrencyFormat);
		
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
