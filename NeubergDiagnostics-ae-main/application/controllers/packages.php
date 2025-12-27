<?php
require_once(APP_DIR .'models/common_function.php');
class packages extends Controller {
	function index($locationname=null)
	{
		
		if($locationname==''){
			$locationname=$_SESSION['location'];
			}
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
	//	$getAutoLocationDetails($this,$locationname);	
		$check404= $common->getAutoLocationDetails($locationname);
		/*if($check404==0){
		header('Location:'.BASE_URL.'page404');
		}*/
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
	//	$getCountry  = $common->getCountry();
		$getLocations  = $common->getLocations();
		$getCountry  = $common->getCountry();
		
		//$getLocation_name=getLocationName($location_name);
		$getLocationImage=$common->getLocationImage($_SESSION['location']);
	
   
		$getSerachKey  = $common->getSerachKey();
		
		
		$getCategoryProductsForListing  = $common->getPackages('',listingcount);
		
		$getProjectstatuscount = $common->getPackages('','');

		
		$getLocationsMetaDetails  = $common->getLocationsMetaDetails($_SESSION['location']);
		
	
	 	$template = $this->loadView('packages_view');
		
		$default_title='Packages';
		$default_description='Select your desired healthcare packages and get the test done at your own convenience. To know more about the various packages, head out to the Unipath page.';
		$default_keywords='';
		
	
		$page_title = (isset($getLocationsMetaDetails['package_meta_title'])&& $getLocationsMetaDetails['package_meta_title']!='' )? $getLocationsMetaDetails['package_meta_title'] : $default_title;
			
		$page_description = (isset($getLocationsMetaDetails['package_meta_desc'])&& $getLocationsMetaDetails['package_meta_desc']!='' ) ? $getLocationsMetaDetails['package_meta_desc'] : $default_description;
		$page_keywords = (isset($getLocationsMetaDetails['package_meta_keywords'])&& $getLocationsMetaDetails['package_meta_keywords']!='' ) ? $getLocationsMetaDetails['package_meta_keywords'] : $default_keywords;
	
		$headcss='<meta name="description" content="'.$page_description.'">
				  <meta name="keywords" content="'.$page_keywords.'">
				  
				  <title>'.$page_title.'</title>';
				  
		$template->set('menu_disp', 'packages');	 
	    $template->set('headcss',$headcss);
	
	//  For Location 
		
		$template->set('getCountry',$getCountry);	
$template->set('getLocations',$getLocations);
		
		$template->set('getCategoryProductsForListing',$getCategoryProductsForListing);
		$template->set('getproductscount',$getProjectstatuscount);
		$template->set('getpagecount', listingcount);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		$template->set('getSerachKey',$getSerachKey);
		
		$template->set('getLocationImage',$getLocationImage);
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
