<?php
error_reporting(0);
class cart_model extends Model {
	
	################## Add to cart ###############
	public function addtocart($data){
		// require_once(ROOT_DIR ."common/qrycontainer.php");	
		require_once('common_function.php');	
		//require_once(ROOT_DIR ."common/cartactions.php");	
		$result = addtocart($this,json_encode($data));	
		return $result;
	}
	
	public function removecart($data){
	//	require_once(ROOT_DIR ."common/cartactions.php");	
	
			require_once('common_function.php');	
		$result = removecart($this,json_encode($data));	
		return $result;
	}
		
		
		
	
	 
}
?>