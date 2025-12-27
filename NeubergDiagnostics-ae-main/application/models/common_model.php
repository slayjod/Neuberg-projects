<?php
error_reporting(0);
class common_model extends Model {
	################## Home Page ###############
	
	public function getCurrencyFormat(){
		
		require_once('common_function.php');	
		$result = getCurrencyFormat($this);	
		return $result;
	}
	
	
	public function getpaymentURL(){
		
		require_once('common_function.php');	
		$result = getpaymentURL($this);	
		return $result;
	}
	
	public function getLocations(){
		
		require_once('common_function.php');	
		$result = getLocations($this);	
		return $result;
	}
	
	
	public function getLocationsMetaDetails($location){
		
		require_once('common_function.php');	
		$result = getLocationsMetaDetails($this,$location);	
		return $result;
	}
	
	public function getLocationsAreaMetaDetails($location,$labslug){
		
		require_once('common_function.php');	
		$result = getLocationsAreaMetaDetails($this,$location,$labslug);	
		return $result;
	}
	public function getTransactionDetails($orderid){
		
		require_once('common_function.php');	
		$result = getTransactionDetails($this,$orderid);	
		return $result;
	}
	
	public function getGuestBookingTransactionDetails($orderid){
		
		require_once('common_function.php');	
		$result = getGuestBookingTransactionDetails($this,$orderid);	
		return $result;
	}
	
	public function getGuestBookingTransactionDetails_info($orderid){
		
		require_once('common_function.php');	
		$result = getGuestBookingTransactionDetails_info($this,$orderid);	
		return $result;
	}
	
	public function getHomeVisitPaymentTransactionDetails($orderid){
		
		require_once('common_function.php');	
		$result = getHomeVisitPaymentTransactionDetails($this,$orderid);	
		return $result;
	}
	
	public function getHomeVisitPaymentTransactionDetails_info($orderid){
		
		require_once('common_function.php');	
		$result = getHomeVisitPaymentTransactionDetails_info($this,$orderid);	
		return $result;
	}
	
	public function getBookingTransactionDetails($orderid){
		
		require_once('common_function.php');	
		$result = getBookingTransactionDetails($this,$orderid);	
		return $result;
	}
	public function getBookingTransactionDetails_info($orderid){
		
		require_once('common_function.php');	
		$result = getBookingTransactionDetails_info($this,$orderid);	
		return $result;
	}
	
	
	
	public function getLocationCenters($locationId=null){
		
		require_once('common_function.php');	
		$result = getLocationCenters($this,$locationId);	
		return $result;
	}
	
	public function getLocationCentersName($location_name){
		
		require_once('common_function.php');	
		$result = getLocationCentersName($this,$location_name);	
		return $result;
	}
	
	
	
	public function getCondition(){
		
		require_once('common_function.php');	
		$result = getCondition($this);	
		return $result;
	}
	
	public function getSpecialty(){
		
		require_once('common_function.php');	
		$result = getSpecialty($this);	
		return $result;
	}
	
	
	public function getDepartment(){
		
		require_once('common_function.php');	
		$result = getDepartment($this);	
		return $result;
	}
	public function getDepartmentSelected($department){
		
		require_once('common_function.php');	
		$result = getDepartmentSelected($this,$department);	
		return $result;
	}
	
	public function areaSelected($area){
		
		require_once('common_function.php');	
		$result = areaSelected($this,$area);	
		return $result;
	}
	public function getCountry(){
		
		require_once('common_function.php');	
		$result = getCountry($this);	
		return $result;
	}
	
	public function getCity(){
		
		require_once('common_function.php');	
		$result = getCity($this);	
		return $result;
	}
	public function country_state($countryid){
		
		require_once('common_function.php');	
		$result = country_state($this,$countryid);	
		//return $result;
	}
	public function state_city($data){
		
		require_once('common_function.php');	
		$result = state_city($this,$data);	
		//return $result;
	}
	
	
	/*public function getCountry(){
		
		require_once('common_function.php');	
		$result = getCountry($this);	
		return $result;
	}
	
		public function country_state($countryid){
		
		require_once('common_function.php');	
		$result = country_state($this,$countryid);	
		return $result;
	}
	
	*/
	
	
	
	
	public function getBannerLocation(){
		
		require_once('common_function.php');	
		$result = getBannerLocation($this);	
		return $result;
	}
	
	public function getHeaderLocation($location){
		
		require_once('common_function.php');	
		$result = getHeaderLocation($this,$location);	
		return $result;
	}
	
	public function getLabs($filter,$listingcount,$area=null){
		
		require_once('common_function.php');	
		$result = getLabs($this,$filter,$listingcount,$area);	
		return $result;
	}
	
	public function getPackages($filter,$listingcount){
		
		require_once('common_function.php');	
		$result = getPackages($this,$filter,$listingcount);	
		return $result;
	}
	
	public function getCareers($filter,$listingcount){
		
		require_once('common_function.php');	
		$result = getCareers($this,$filter,$listingcount);	
		return $result;
	}
	
	public function getTest($filter=null,$listingcount=null,$department=null){
		
		require_once('common_function.php');	
		$result = getTest($this,$filter,$listingcount);	
		return $result;
	}
	

	public function getLabDetails($labid,$labslug){
		
		require_once('common_function.php');	
		$result = getLabDetails($this,$labid,$labslug);	
		return $result;
	}
	
	public function getLabDetailsTiming($labid,$labslug){
		
		require_once('common_function.php');	
		$result = getLabDetailsTiming($this,$labid,$labslug);	
		return $result;
	}
	
	public function getLabDetailsDepartment($labid,$labslug){
		
		require_once('common_function.php');	
		$result = getLabDetailsDepartment($this,$labid,$labslug);	
		return $result;
	}
	
	public function getLabDetailsSpeciality($labid,$labslug){
		
		require_once('common_function.php');	
		$result = getLabDetailsSpeciality($this,$labid,$labslug);	
		return $result;
	}
	
	public function getLabDetailsPhone($labid,$labslug){
		
		require_once('common_function.php');	
		$result = getLabDetailsPhone($this,$labid,$labslug);	
		return $result;
	}
	
	public function getLabDetailsMobile($labid,$labslug){
		
		require_once('common_function.php');	
		$result = getLabDetailsMobile($this,$labid,$labslug);	
		return $result;
	}
	
	public function getPackageDetails($packageid,$packageslug){
		
		require_once('common_function.php');	
		$result = getPackageDetails($this,$packageid,$packageslug);	
		return $result;
	}
	
	
	
		public function getPackageTestDetails($packageid,$packageslug){
		
		require_once('common_function.php');	
		$result = getPackageTestDetails($this,$packageid,$packageslug);	
		return $result;
	}
	
	public function getTestDetails($testid,$testslug){
		
		require_once('common_function.php');	
		$result = getTestDetails($this,$testid,$testslug);	
		return $result;
	}
	
	public function usersignup($recdata){		
		/*require_once(ROOT_DIR .'common/sms.php');	
		require_once(ROOT_DIR .'common/qrycontainer.php');	
 		require_once(ROOT_DIR .'common/insertcontainer.php');	 */
			require_once('common_function.php');	
		$signupresult = UserRegister($this,json_encode($recdata));		
		return $signupresult;				
	}	
	
	public function usersignin($recdata){		
	/*	require_once(ROOT_DIR .'common/sms.php');		
		require_once(ROOT_DIR .'common/qrycontainer.php');		*/
			require_once('common_function.php');
		$signupresult = UserLogin($this,json_encode($recdata));		
		return $signupresult;				
 	}
	
	
	public function getcartArea($filter){
		require_once('common_function.php');	
		$result = getcartArea($this,$filter);	
		return $result;
	}
	
	public function getcartLabTiming($filter){
		require_once('common_function.php');	
		$result = getcartLabTiming($this,$filter);	
		return $result;
	}
	
	public function checkUserOrder(){
		require_once('common_function.php');	
		$result = checkUserOrder($this);	
		return $result;
	}
	
	public function getlabAddres($filter=null){
		
		require_once('common_function.php');	
		$result = getlabAddres($this,$filter);	
		return $result;
	}
	
	public function AddOrder(){
		
		require_once('common_function.php');	
		$result = AddOrder($this);	
		return $result;
	}
	public function AddOrderGuest($para){
		
		require_once('common_function.php');	
		$result = AddOrderGuest($this,$para);	
		return $result;
	}
	public function saveHomeVisit($filter){
		
		require_once('common_function.php');	
		$result = saveHomeVisit($this,$filter);	
		return $result;
	}
	
	
	
	
	public function getCarrerLocations(){
		
		require_once('common_function.php');	
		$result = getCarrerLocations($this);	
		return $result;
	}
	
	public function getCarrerFunctions(){
		
		require_once('common_function.php');	
		$result = getCarrerFunctions($this);	
		return $result;
	}
	
	public function getJobDetails($jobid){
		
		require_once('common_function.php');	
		$result = getJobDetails($this,$jobid);	
		return $result;
	}


public function getFeaturestoriesList($code=null,$filter=null,$count=null){
		
		require_once('common_function.php');
		$result = getFeaturestoriesList($this,$count,'',$code,$filter);	
		return $result;
	}	
	
		public function getfeatureyear()
	{
			require_once('common_function.php');	
		$MenucatList = getfeatureyear($this,'');		
		return $MenucatList;
	}
	
	
		public function getfeatureyearNews()
	{
			require_once('common_function.php');	
		$MenucatList = getfeatureyearNews($this,'');		
		return $MenucatList;
	}
	
	
	
	public function getpressreleaseList($code=null,$filter=null,$count=null){
		require_once('common_function.php');	
		$result = getpressreleaseList($this,$count,'',$code,$filter);	
		return $result;
	}	
	
	
	public function getNewsInitiativeList($for,$code=null,$filter=null,$count=null){
		require_once('common_function.php');	
		$result = getNewsInitiativeList($this,$count,'',$for,$code,$filter);	
		return $result;
	}
	
	public function getEventsInitiativeList($for,$code=null,$filter=null,$count=null){
		require_once('common_function.php');	
		$result = getEventsInitiativeList($this,$count,'',$for,$code,$filter);	
		return $result;
	}
	
	
	public function getnewyear($for)
	{
		require_once('common_function.php');	
		$MenucatList = getnewyear($this,$for,'');		
		return $MenucatList;
	}
	
	public function geteventyear($for)
	{
		require_once('common_function.php');	
		$MenucatList = geteventyear($this,$for,'');		
		return $MenucatList;
	}
	
	
	public function getNewsImage($newsid){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getNewsImage($this,$newsid);	
		return $result;
	}

	
	public function getEventsImage($newsid){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getEventsImage($this,$newsid);	
		return $result;
	}
	
	public function getTestDepartment($testid,$testslug){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getTestDepartment($this,$testid,$testslug);	
		return $result;
	}
	
	public function getTestSpecialty($testid,$testslug){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getTestSpecialty($this,$testid,$testslug);	
		return $result;
	}
	
	public function getTestCondition($testid,$testslug){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getTestCondition($this,$testid,$testslug);	
		return $result;
	}
	
		public function getTestList($testid,$testslug,$count){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getTestList($this,$testid,$testslug,$count);	
		return $result;
	}
	
	
	public function getPackageList($packageid,$packageslug,$count){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getPackageList($this,$packageid,$packageslug,$count);	
		return $result;
	}
	
	public function getNewsList($count){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getNewsList($this,$count);	
		return $result;
	}
	
	public function getSearch($search){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getSearch($this,$search);	
		return $result;
	}
	
	
	public function getSerachKey(){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getSerachKey($this);	
		return $result;
	}
	
	
	public function updateMembers($data){
		//global $config;
		 
		require_once('common_function.php');	
		$result = updateMembers($this,$data);	
		return $result;
	}
	
	public function getBookingDetails($data){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getBookingDetails($this,$data);	
		return $result;
	}
	
	public function sendRegisterOTP($para){
		
			require_once('common_function.php');	
		//	require_once('sms.php');
		/*require_once(ROOT_DIR .'common/sms.php');	
		require_once(ROOT_DIR ."common/insertcontainer.php");*/	
		$result = sendRegisterOTP($this,$para);
		
		
		
		return $result;
	}
	
	
	public function checkRegisterOTP($para){
		require_once('common_function.php');	
		$result = checkRegisterOTP($this,$para);
		return $result;
	}
	
		public function changePassword($para){
	//	require_once(ROOT_DIR .'common/insertcontainer.php');
		require_once('common_function.php');		 
		$emailalreadyCheck = changePassword($this,$para);		
		return $emailalreadyCheck;	
	}	
	
	public function sendforgotOTP($para){
		require_once('common_function.php');
		$result = sendforgotOTP($this,$para);
		return $result;
	}
	
	public function checkforgotOTP($para){
		
		require_once('common_function.php');
		$result = checkforgotOTP($this,$para);
		return $result;
	}
 	

	
	public function emailalreadyCheck($para){
		require_once('common_function.php');	 
		$emailalreadyCheck = emailalreadyCheck($this,$para);		
		return $emailalreadyCheck;	
	}	
	
	public function saveforgotPWD($para){
		require_once('common_function.php');	 
		/*require_once(ROOT_DIR .'common/qrycontainer.php');	
		require_once(ROOT_DIR .'common/insertcontainer.php');	*/ 
		$pwd = saveforgotPWD($this,$para);		
		return $pwd;	
	}	
	
	
	public function editDependent($para){
		require_once('common_function.php');	 
		$editDependent = editDependent($this,$para);		
		return $editDependent;	
	}
	
	public function deleteDependent($para){
		require_once('common_function.php');	 
		$deleteDependent = deleteDependent($this,$para);		
		return $deleteDependent;	
	}		
	
	public function saveDependent($para){
		require_once('common_function.php');	 
		$saveDependent = saveDependent($this,$para);		
		return $saveDependent;	
	}	
	
	public function autocomplete_name($para){
		require_once('common_function.php');	 
		$saveDependent = autocomplete_name($this,$para);		
		return $saveDependent;	
	}	
	public function autocomplete_testname($para){
		require_once('common_function.php');	 
		$saveDependent = autocomplete_testname($this,$para);		
		return $saveDependent;	
	}	
	
	public function dependentData($para){
		require_once('common_function.php');	 
		$dependentData = dependentData($this,$para);		
		return $dependentData;	
	}	
	
	public function getArea($para){
		require_once('common_function.php');	 
		$getArea = getArea($this,$para);		
		return $getArea;	
	}	
	
	public function getdatapicker(){
		require_once('common_function.php');	 
		$getDate = getdatapicker($this);		
		return $getDate;	
	}	
	
	public function contactus($para){
		require_once('common_function.php');	 
		$getDate = contactus($this,$para);		
		return $getDate;	
	}
	
	public function applyjob($para){
		require_once('common_function.php');	 
		$getDate = applyjob($this,$para);		
		return $getDate;	
	}
	public function booking_thanks($para){
		require_once('common_function.php');	 
		$getbooking_thanks = booking_thanks($this,$para);		
		return $getbooking_thanks;	
	}	
	
		public function service_form($para){
		require_once('common_function.php');	 
		$getDate = service_form($this,$para);		
		return $getDate;	
	}	
	
	
	
		public function feedback($para){
		require_once('common_function.php');	 
		$getDate = feedback($this,$para);		
		return $getDate;	
	}	
	
	
	public function pathfinder($para){
		require_once('common_function.php');	 
		$getDate = pathfinder($this,$para);		
		return $getDate;	
	}	
	
	
	
	
	
	
	
	
	################## getLocationImage ##############
	public function getLocationImage($locationId){
		//require_once(ROOT_DIR .'common/qrycontainer.php');	 
		require_once('common_function.php');	
		$LocationImage = getLocationImage($this,$locationId);		
		return $LocationImage;	
	}	
	############## ENd #######################.
	
	
	public function getAutoLocationDetails($locationname){ 	
 
   if($locationname!=''){
     $strQry ="select ciid,cityname,city_slug,call_us from ".tbl_city." where isactive=1 and city_slug='".$locationname."'";
	 $resulst=$this->get_a_line($strQry);	
	 	
	 if($resulst['ciid']!=''){
	unset($_SESSION['location']);
 unset($_SESSION['location_name']);
  unset($_SESSION['city_slug']);
  unset($_SESSION['call_us']);
  
 
  $_SESSION['location']= $resulst['ciid'];	
  $_SESSION['location_name']= $resulst['cityname'];
  $_SESSION['city_slug']= $resulst['city_slug'];
  $_SESSION['call_us']=$resulst['call_us'];
  
  //delete other City Id
  if($_SESSION['userID'] != ''){
		$userid = $_SESSION['userID']; 
		$cond = " and userid = '".$userid."'";
		//$shipstatus = getUserbillingformat($db,$userid);
	 }else{
		$useridsession = session_id();	
		$userid = 0;
		$cond = " and usersessionid = '".$useridsession."'";	
	//	$shipstatus = 1; 
	 }
	 

	 
	$this->get_a_line("DELETE from ".tbl_addtocart." where center_id !='".$_SESSION['location']."' ".$cond.""); 
	  //delete other City Id
	$rest=1;
	 } else{  //For wrong page
		 
		 $rest=0;
		 }
   }
   return $rest;
 } 
 
 public function franchise($para){
		require_once('common_function.php');	 
		$getDate = franchise($this,$para);		
		return $getDate;	
	}
	
	
	 public function getBasicPackagePrice(){
		require_once('common_function.php');	 
		$getDate = getBasicPackagePrice($this);		
		return $getDate;	
	}
	 public function getMotherPackagePrice(){
		require_once('common_function.php');	 
		$getDate = getMotherPackagePrice($this);		
		return $getDate;	
	}
	 public function getBasicPackagePricePayment(){
		require_once('common_function.php');	 
		$getDate = getBasicPackagePricePayment($this);		
		return $getDate;	
	}
	
	
		public function healthpage($para){
		require_once('common_function.php');	 
		$getDate = healthpage($this,$para);		
		return $getDate;	
	}	
	
		public function motherpage($para){
		require_once('common_function.php');	 
		$getDate = motherpage($this,$para);		
		return $getDate;	
	}	
	
	public function healthpagepayment($para){
		require_once('common_function.php');	 
		$getDate = healthpagepayment($this,$para);		
		return $getDate;	
	}	
	
	public function ccavResponseHandler($para){
		require_once('common_function.php');	 
		$getDate = ccavResponseHandler($this,$para);		
		return $getDate;	
	}	
	
	public function ccavResponseHandlerForGuestBooking($para){
		require_once('common_function.php');	 
		$getDate = ccavResponseHandlerForGuestBooking($this,$para);		
		return $getDate;	
	}	
	public function ccavResponseHandlerForHomeVisitPayment($para){
		require_once('common_function.php');	 
		$getDate = ccavResponseHandlerForHomeVisitPayment($this,$para);		
		return $getDate;	
	}	
	
	// Mobile Booking works 
		public function ccavResponseHandlerForBookingMobilePayment($para){
		require_once('common_function.php');	 
		$getDate = ccavResponseHandlerForBookingMobilePayment($this,$para);		
		return $getDate;	
	}	
	
	// Mobile Booking works  End
	
	public function ccavResponseHandlerForBooking($para){
		require_once('common_function.php');	 
		$getDate = ccavResponseHandlerForBooking($this,$para);		
		return $getDate;	
	}	
	
	//fever panel start
	public function getFeverPanel($packageid,$packageslug,$count){
		//global $config;
		 
		require_once('common_function.php');	
		$result = getFeverPanel($this,$packageid,$packageslug,$count);	
		return $result;
	}
	
	
	public function getTestlistHomeVisit($para){
	
		require_once('common_function.php');	 
		$getDate = getTestlistHomeVisit($this,$para);		
		return $getDate;	
	}
	
	public function getPackagelistHomeVisit($para){
	
		require_once('common_function.php');	 
		$getDate = getPackagelistHomeVisit($this,$para);		
		return $getDate;	
	}
	
	public function autocomplete_testname_for_home_visit($para){
		require_once('common_function.php');	 
		$saveDependent = autocomplete_testname_for_home_visit($this,$para);		
		return $saveDependent;	
	}	
	
	public function autocomplete_packagename_for_home_visit($para){
		require_once('common_function.php');	 
		$saveDependent = autocomplete_packagename_for_home_visit($this,$para);		
		return $saveDependent;	
	}	
	
	public function getcart_item_dynamic($para){
		require_once('common_function.php');	 
		$saveDependent = getcart_item_dynamic($this,$para);		
		return $saveDependent;	
	}
	
	public function getPackageListDropDown(){
		require_once('common_function.php');
		$result = getPackageListDropDown($this);
		return $result;
	}
	
	public function autocomplete_headersearch($para){
		require_once('common_function.php');	 
		$saveDependent = autocomplete_headersearch($this,$para);		
		return $saveDependent;	
	}
	
	public function saveEnquiry($para){
		require_once('common_function.php');	 
		$getDate = saveEnquiry($this,$para);		
		return $getDate;	
	}
} 


?>