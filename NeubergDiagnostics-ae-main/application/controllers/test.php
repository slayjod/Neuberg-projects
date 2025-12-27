<?php
class test extends Controller {
	function index($locationname=null,$department=null)
	{
		$common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
		
		//$common->getAutoLocationDetails($locationname);
		if($locationname==''){
		$locationname=$_SESSION['location'];
		}
		$check404= $common->getAutoLocationDetails($locationname);
		/*if($check404==0){
		header('Location:'.BASE_URL.'page404');
		}*/
		
		$getProfile=$usermodel->getUserprofile($_SESSION['userID']);
		$getcartcount = $usermodel->getCartcount();
		
		// For Location 
     	$getCountry  = $common->getCountry();
		$getCity  = $common->getCity();
		
$getLocations  = $common->getLocations();
		$getSerachKey  = $common->getSerachKey();
		if($department!='')
		{
		$departmentSelected= $common->getDepartmentSelected($department);
		
		}
		
		
		
		$getCondition  = $common->getCondition();
		$getSpecialty  = $common->getSpecialty();
		$getDepartment  = $common->getDepartment();
		
		$getLocationImage=$common->getLocationImage($_SESSION['location']);
		
		
		$getCategoryProductsForListing  = $common->getTest('',listingcount,$department);
		
		$misc='';
		if(isset($_SESSION['location'])&&($_SESSION['location']!='')){
			$misc='';
			}
			else {
				
				$misc=11;
				}
		$getProjectstatuscount = $common->getTest('',$misc);
		
		$getLocationsMetaDetails  = $common->getLocationsMetaDetails($_SESSION['location']);
		
		//$getProjectstatuscount = $common->getTest('','');
		
	
	 	$template = $this->loadView('test_view');
		
			  
		$default_title='Neuberg Diagnostics has Wide Range Of Healthcare Packages And Different Test ';
		$default_description='Discover and select from a diverse range of healthcare packages and health test that suit your unique needs - Neuberg Diagnostics';
		$default_keywords='';
		
		
		$page_title = (isset($getLocationsMetaDetails['test_meta_title'])&& $getLocationsMetaDetails['test_meta_title']!='' )? $getLocationsMetaDetails['test_meta_title'] : $default_title;
			
		$page_description = (isset($getLocationsMetaDetails['test_meta_desc'])&& $getLocationsMetaDetails['test_meta_desc']!='' ) ? $getLocationsMetaDetails['test_meta_desc'] : $default_description;
		$page_keywords = (isset($getLocationsMetaDetails['test_meta_keywords'])&& $getLocationsMetaDetails['test_meta_keywords']!='' ) ? $getLocationsMetaDetails['test_meta_keywords'] : $default_keywords;
		
		$headcss='<meta name="description" content="'.$page_description.'">
				  <meta name="keywords" content="'.$page_keywords.'">
				  
				  <title>'.$page_title.'</title>';
		
		$template->set('menu_disp', 'test');	 
	    $template->set('headcss',$headcss);
	
	//  For Location 	
		$template->set('getCountry',$getCountry);
		$template->set('getCity',$getCity);	
$template->set('getLocations',$getLocations);
		
		
		$template->set('getCategoryProductsForListing',$getCategoryProductsForListing);
		$template->set('getproductscount',$getProjectstatuscount);
		$template->set('getpagecount', listingcount);
		
		$template->set('getProfile',$getProfile);
		$template->set('getcartcount',$getcartcount);
		
		$template->set('getSerachKey',$getSerachKey);
		$template->set('getCondition',$getCondition);
		$template->set('getSpecialty',$getSpecialty);
		$template->set('getDepartment',$getDepartment);
		
		$template->set('getLocationImage',$getLocationImage);
		
		$template->set('getDepartmentSelected',$departmentSelected);
		
		
		
		
	 
	//	$template->set('timer',$timer);
		$template->render();		
		
	}		

}

?>
