<?php
error_reporting(0);
class user_model extends Model {
	################## profile ##############
	public function getUserprofile($userid){
	    
		//require_once(ROOT_DIR .'common/qrycontainer.php');	 
		require_once('common_function.php');	
			
		$getprofile = getUserprofile($this,$userid);		
		return $getprofile;	
	}	
	############## ENd #######################.
	
	
	################## profile ##############
	public function getUserDependent($userid){
		//require_once(ROOT_DIR .'common/qrycontainer.php');	 
		require_once('common_function.php');	
		$getprofile = getUserDependent($this,$userid);		
		return $getprofile;	
	}	
	############## ENd #######################
		
	############  Cart Count #################
	
	public function getCartcount(){
		//require_once(ROOT_DIR .'common/qrycontainer.php');	
		require_once('common_function.php');	
		$getcount = getCartcount($this);	
		return $getcount;	
	}
 	############## End ############	
	
	
	############  Cart Count #################
	
	public function getCartcount_guest(){
		//require_once(ROOT_DIR .'common/qrycontainer.php');	
		require_once('common_function.php');	
		$getcount = getCartcount_guest($this);	
		return $getcount;	
	}
 	############## End ############	
	
		
	############  Cart Items #################
	
	public function getCartItemsPackages(){
		//require_once(ROOT_DIR .'common/qrycontainer.php');	
		require_once('common_function.php');	
		$getcartpackage = getCartItemsPackages($this);	
		return $getcartpackage;	
	}
	
	public function getCartTests(){
		//require_once(ROOT_DIR .'common/qrycontainer.php');	
		require_once('common_function.php');	
		$getCartTests = getCartTests($this);	
		return $getCartTests;	
	}
 	############## End ############	
	
	
public function getLocationLabDetails(){
		//require_once(ROOT_DIR .'common/qrycontainer.php');	
		require_once('common_function.php');	
		$getcartpackage = getLocationLabDetails($this);	
		return $getcartpackage;	
	}
	
	
	public function getUserid(){
		if($_SESSION['userID'] != ''){
			$userid = $_SESSION['userID']; 
			$islogin = 1;
 		 }else{
			$userid = session_id();	
			$islogin = 0;
 		 }
		return  json_encode(array("userid"=>$userid,"islogin" => $islogin));
	}
	
	/*public function getProfilecompletion($userid){
		require_once(ROOT_DIR .'common/qrycontainer.php');	 
		$getprofile = getProfilecompletion($this,$userid);		
		return $getprofile;	
	}*/
	
	/*public function checkproductinCart($productid){
		require_once(ROOT_DIR .'common/qrycontainer.php');	 
		$getprofile = checkproductinCart($this,$productid);		
		return $getprofile;	
	}*/
}
	
	?>