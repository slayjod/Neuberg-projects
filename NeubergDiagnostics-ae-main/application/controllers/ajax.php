<?php
error_reporting(0);
class ajax extends Controller {	
	
	function index(){
		
		}
	
	public	function getHeaderLocation()
	{
		
			$common = $this->loadModel('common_model'); 
		//$listingcount=listingcount;		
 		$data=$common->getHeaderLocation($_REQUEST);
	}
	
	public	function getLabs()
	{
		$common = $this->loadModel('common_model'); 
		
		$listingcount=listingcount;		
		$data=$common->getLabs($_REQUEST,$listingcount);
	}
	
	public	function getPackages()
	{
		$common = $this->loadModel('common_model'); 
		
		$listingcount=listingcount;		
		$data=$common->getPackages($_REQUEST,$listingcount);
	}
	
	public	function getCareers()
	{
		$common = $this->loadModel('common_model'); 
		
		$listingcount=listingcount;		
		$data=$common->getCareers($_REQUEST,$listingcount);
	}
	
	public	function getTest()
	{
		$common = $this->loadModel('common_model'); 
		$listingcount=listingcount;		
		$data=$common->getTest($_REQUEST,$listingcount);
	}
	
	function addtocart()
	{
		$common = $this->loadModel('cart_model');		
	    $addtocart= $common->addtocart($_REQUEST);	
		echo $addtocart;
	}
	
	function removecart()
	{
		$common = $this->loadModel('cart_model');		
	    $addtocart= $common->removecart($_REQUEST);	
		echo $addtocart;
	}
	
	
	function editDependent()
	{
		$common = $this->loadModel('common_model');		
	    $editDependent= $common->editDependent($_REQUEST);	
		echo $editDependent;
	}
	
	
	function deleteDependent()
	{
		$common = $this->loadModel('common_model');		
	    $editDependent= $common->deleteDependent($_REQUEST);	
		echo $editDependent;
	}
	
	
	function signupuser()
	{		
 		$common = $this->loadModel('common_model');		
	    $vist= $common->usersignup($_REQUEST);		
		echo $vist;
	}	
	function signinuser()
	{		
		$common = $this->loadModel('common_model');		
	    $vist= $common->usersignin($_REQUEST);	
		echo $vist;
	}
	
	
	
	//FRONT END WORKS
	
	
	
	
	public	function getcartArea()
	
	{
		
		$common = $this->loadModel('common_model'); 
		//$listingcount=listingcount;		
		$data=$common->getcartArea($_REQUEST);
	}
	
	
	
	public	function getcartLabTiming()
	
	{
		
		$common = $this->loadModel('common_model'); 
		//$listingcount=listingcount;		
		$data=$common->getcartLabTiming($_REQUEST);
	}
	
	public	function checkUserOrder()
	
	{
		
		$common = $this->loadModel('common_model'); 
		//$listingcount=listingcount;		
		$data=$common->checkUserOrder();
	}
	
	
	
	
	public	function saveOrder()
	{
		
		
		unset($_SESSION['booking_for']);
		unset($_SESSION['fname']);
		unset($_SESSION['lname']);
		unset($_SESSION['email']);
		unset($_SESSION['phone']);
		unset($_SESSION['dob']);
		unset($_SESSION['address']);
		unset($_SERVER['gender']);
		unset($_SESSION['area']);
		unset($_SESSION['lab']);
		unset($_SESSION['lab_details']);
		unset($_SESSION['country']);
		unset($_SESSION['state']);
		unset($_SESSION['city']);
		unset($_SESSION['home_vist']);
		unset($_SESSION['payment_mode']);
		
		
		
		
		
		
		unset($_SESSION['prefered_date']);
		unset($_SESSION['prefered_time']);
		
		
		
		
		
		
		
		if(isset($_REQUEST['home_vist'])){
			
		
			$_SESSION['home_vist']=1;
			}
			
			
		if($_REQUEST['booking_for']!=''){
			$_SESSION['booking_for']=$_REQUEST['booking_for'];
			}
			
			if($_REQUEST['gender']!=''){
			$_SESSION['gender']=$_REQUEST['gender'];
			}
			
			
			
			if($_REQUEST['fname']!=''){
			$_SESSION['fname']=$_REQUEST['fname'];
			}
			
			if($_REQUEST['lname']!=''){
			$_SESSION['lname']=$_REQUEST['lname'];
			}
			
			if($_REQUEST['email']!=''){
			$_SESSION['email']=$_REQUEST['email'];
			}
			
			if($_REQUEST['phone']!=''){
			$_SESSION['phone']=$_REQUEST['phone'];
			}
			
			if($_REQUEST['payment_mode']!=''){
			$_SESSION['payment_mode']=$_REQUEST['payment_mode'];
			}
			
		//	if($_REQUEST['dob']!=''){
				
if($_REQUEST['dob'] == '' ||  $_REQUEST['dob'] == 'undefined' ||  $_REQUEST['dob'] == 'Select Date') { $_REQUEST['dob'] = '0000-00-00';
$_SESSION['dob']=$_REQUEST['dob'];
}else{

$tempdate=explode("-",$_REQUEST['dob']);
$dob=$tempdate[2].'-'.$tempdate[1].'-'.$tempdate[0];
	$_SESSION['dob'] = date('Y-m-d',strtotime($dob));
	

}
			
			//}
			if($_REQUEST['address']!=''){
			$_SESSION['address']=$_REQUEST['address'];
			}
			
		/*	if($_REQUEST['prefered_date']!=''){
			$_SESSION['prefered_date']=$_REQUEST['prefered_date'];
			}
			*/
			
			if($_SESSION['home_vist']=='1'){
				if($_REQUEST['prefered_date1'] == '' ||  $_REQUEST['prefered_date1'] == 'undefined' ||  $_REQUEST['prefered_date1'] == 'Select Date') { 
				$_REQUEST['prefered_date1'] = '0000-00-00';
		
$_SESSION['prefered_date']=$_REQUEST['prefered_date1'];
}else{
	

		$tempdatep1=explode("-",$_REQUEST['prefered_date1']);
		
		
$prefered_date1=$tempdatep1[2].'-'.$tempdatep1[1].'-'.$tempdatep1[0];


	$_SESSION['prefered_date'] = date('Y-m-d',strtotime($prefered_date1));
	
	
}
			
			}else {
				
				
				 if($_REQUEST['area']==''){
				 echo json_encode(array("rslt"=>7));
				 exit;
				 	//Area
				 }
				 
				  if($_REQUEST['lab']==''){
				 echo json_encode(array("rslt"=>8));
				 exit;
				 	//Lab
				 }
				
				
				
				
					if($_REQUEST['prefered_date'] == ''  ||  $_REQUEST['prefered_date'] == 'undefined' ||  $_REQUEST['prefered_date'] == 'Select Date') { $_REQUEST['prefered_date'] = '0000-00-00';
$_SESSION['prefered_date']=$_REQUEST['prefered_date'];
}else{
	
	$tempdatep=explode("-",$_REQUEST['prefered_date']);
$prefered_date=$tempdatep[2].'-'.$tempdatep[1].'-'.$tempdatep[0];

unset($_SESSION['prefered_date']);
	$_SESSION['prefered_date'] = date('Y-m-d',strtotime($prefered_date));
	

}
				
				
				}
			if($_REQUEST['prefered_time']!='' || $_REQUEST['prefered_time']!='Select' ){
			$_SESSION['prefered_time']=$_REQUEST['prefered_time'];
			}
			
			if($_REQUEST['area']!=''){
				
				
			$_SESSION['area']=$_REQUEST['area'];
			
			
			
			
			if($_REQUEST['lab']!=''){
			$_SESSION['lab']=$_REQUEST['lab'];
		
				
		//	echo $labdetails['labname'];
			}
			else{
				
				}
			
			}
			else{
				
				//$data=$common->getlabAddres();
				}
			
			
			  if($_SESSION['dob']=='0000-00-00'){
				 echo json_encode(array("rslt"=>6));
				 exit;
				 	//dob missing
				 }
			else if($_SESSION['prefered_date']=='0000-00-00'){
			 
			 	echo json_encode(array("rslt"=>4));
				exit;
				
				//Date missing
			
			 }else if($_SESSION['prefered_time']=='' || $_SESSION['prefered_time']=='Select' || !isset($_SESSION['prefered_time'])){
				 	echo json_encode(array("rslt"=>5));
					exit;
					//prefered_time missing Select
			 }
		
				$common = $this->loadModel('common_model'); 
		//$listingcount=listingcount;		
		$data=$common->getlabAddres($_REQUEST['lab']);


//	 echo json_encode(array("rslt1"=>$data));	

		
	}
	
	
		public	function finishOrder(){
			
			$common = $this->loadModel('common_model'); 
	
		$data=$common->AddOrder();
		echo $data;
		}
		
		public	function finishGuestOrder(){
			
			$common = $this->loadModel('common_model'); 
	
		$data=$common->AddOrderGuest($_REQUEST);
		echo $data;
		}
		
		
		public	function saveHomeVisit(){
			
			$common = $this->loadModel('common_model'); 
	
		$data=$common->saveHomeVisit($_REQUEST);
		echo $data;
		}
	
	
	function getFeaturestoriesList_ajax()
	{
		
		
		$common = $this->loadModel('common_model'); 
		
		$getpagecount=listingcount;		
		$data=$common->getFeaturestoriesList($code=null,$_REQUEST,$getpagecount);
	}
	
	function getpressreleaseList_ajax()
	{
		$common = $this->loadModel('common_model'); 
		$getpagecount=Presslistingcount_image;		
		$data=$common->getpressreleaseList($code=null,$_REQUEST,$getpagecount);
	}
	
	function getNewsInitiativeList_ajax()
	{
		$common = $this->loadModel('common_model'); 
		$getpagecount=listingcount;			
		$data=$common->getNewsInitiativeList($_REQUEST['for'],$code=null,$_REQUEST,$getpagecount);
	}
	
	function getEventsInitiativeList_ajax()
	{
		$common = $this->loadModel('common_model'); 
		$getpagecount=listingcount;			
		$data=$common->getEventsInitiativeList($_REQUEST['for'],$code=null,$_REQUEST,$getpagecount);
	}
	
	function updateMembers()
	{		
	
 		$common = $this->loadModel('common_model');		
	    $updateUser= $common->updateMembers($_REQUEST);		
		echo $updateUser;
	}	
	
	function sendRegisterOTP()
	{
		$common = $this->loadModel('common_model');
		
		$data=$common->sendRegisterOTP($_REQUEST);
	}
	
	function checkRegisterOTP()
	{
		$common = $this->loadModel('common_model'); 
		$data=$common->checkRegisterOTP($_REQUEST);
	}
	
	function changePassword(){
		$common = $this->loadModel('common_model');
		$res = $common->changePassword($_REQUEST); 
	}
	
	/*	function showbookingDetails()
	{		
 		$common = $this->loadModel('common_model');		
	    $updateUser= $common->showbookingDetails($_REQUEST);		
		echo $updateUser;
	}	
	*/
	
	function sendforgotOTP()
	{
		$common = $this->loadModel('common_model'); 
		$data=$common->sendforgotOTP($_REQUEST);
	}
	
	function checkforgotOTP()
	{
		$common = $this->loadModel('common_model'); 
		$data=$common->checkforgotOTP($_REQUEST);
	}
	
		function emailalreadyCheck(){
		$common = $this->loadModel('common_model');
		$res = $common->emailalreadyCheck($_REQUEST); 
	}
	
	
	
	function saveforgotPWD(){
		$common = $this->loadModel('common_model'); 
		$data=$common->saveforgotPWD($_REQUEST);
	}
	
	
	function country_state(){
		$common = $this->loadModel('common_model'); 
		$data=$common->country_state($_REQUEST);
		//echo $data;
	}
	
	
	function state_city(){
		$common = $this->loadModel('common_model'); 
		$data=$common->state_city($_REQUEST);
		//echo $data;
	}
	
	
	
	
	
	function saveDependent()
	{		
 		$common = $this->loadModel('common_model');		
	    $vist= $common->saveDependent($_REQUEST);		
		echo $vist;
	}
	
	function autocomplete_name()
	{		
 		$common = $this->loadModel('common_model');		
	    $vist= $common->autocomplete_name($_REQUEST);		
		echo $vist;
	}	
	
	function autocomplete_testname()
	{		
 		$common = $this->loadModel('common_model');		
	    $vist= $common->autocomplete_testname($_REQUEST);		
		echo $vist;
	}	
	
	
	function dependentData()
	{		
 		$common = $this->loadModel('common_model');		
	    $dependentData= $common->dependentData($_REQUEST);		
		echo $dependentData;
	}	
	
	
	function contactus()
	{		
 		$common = $this->loadModel('common_model');		
	    $contactus= $common->contactus($_REQUEST);		
		echo $contactus;
	}	
	
	function feedback()
	{		
 		$common = $this->loadModel('common_model');		
	    $feedback= $common->feedback($_REQUEST);		
		echo $feedback;
	}	
	
	function service_form()
	{		
 		$common = $this->loadModel('common_model');		
	    $contactus= $common->service_form($_REQUEST);		
		echo $contactus;
	}	
	
	function pathfinder()
	{		
 		$common = $this->loadModel('common_model');		
	    $feedback= $common->pathfinder($_REQUEST);		
		echo $feedback;
	}	
	
	function franchise()
	{	
		//echo "Frachise";	exit;
		
 		$common = $this->loadModel('common_model');		
	    $feedback= $common->franchise($_REQUEST);		
		echo $feedback;
	}	
		
		
		function healthpage()
	{		
 		$common = $this->loadModel('common_model');		
	    $contactus= $common->healthpage($_REQUEST);		
		echo $contactus;
	}	
	
		function motherpage()
	{		
 		$common = $this->loadModel('common_model');		
	    $contactus= $common->motherpage($_REQUEST);		
		echo $contactus;
	}	
	
		function healthpagepayment()
	{		
 		$common = $this->loadModel('common_model');		
	    $contactus= $common->healthpagepayment($_REQUEST);		
		echo $contactus;
	}	
	
	 
	 	function getTestlistHomeVisit()
	{	
	 	
 		$common = $this->loadModel('common_model');		
	    $contactus= $common->getTestlistHomeVisit($_REQUEST);		
		echo $contactus;
	}	
	
		function getPackagelistHomeVisit()
	{	
	 	
 		$common = $this->loadModel('common_model');		
	    $contactus= $common->getPackagelistHomeVisit($_REQUEST);		
		echo $contactus;
	}	
	
	
	function autocomplete_testname_for_home_visit()
	{		
 		$common = $this->loadModel('common_model');		
	    $vist= $common->autocomplete_testname_for_home_visit($_REQUEST);		
		echo $vist;
	}	
	
	function autocomplete_packagename_for_home_visit()
	{		
 		$common = $this->loadModel('common_model');		
	    $vist= $common->autocomplete_packagename_for_home_visit($_REQUEST);		
		echo $vist;
	}	
	
	
	function getcart_item_dynamic()
	{		
 		$common = $this->loadModel('common_model');		
	    $vist= $common->getcart_item_dynamic($_REQUEST);		
		echo $vist;
	}	
	
	function autocomplete_headersearch()
	{		
 		$common = $this->loadModel('common_model');		
	    $vist= $common->autocomplete_headersearch($_REQUEST);		
		echo $vist;
	}
	
	
	function applyjob()
	{		
 		$common = $this->loadModel('common_model');		
	    $contactus= $common->applyjob($_REQUEST);		
		echo $contactus;
	}	
	
	function saveEnquiry()
	{		
 		$common = $this->loadModel('common_model');		
	    $saveEnquiry= $common->saveEnquiry($_REQUEST);		
		echo $saveEnquiry;
	}	
	
}


	?>