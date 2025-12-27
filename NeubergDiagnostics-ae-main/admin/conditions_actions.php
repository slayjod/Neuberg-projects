<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;

if($chkstatus !=null)
	$status =1;
else
	$status =0;

switch($act)
{
	case 'insert':
	
	if(!empty($conditionname)) {
		$strChk = "select count(codid) from ".tbl_conditions." where conditionname = '$conditionname' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str="insert into ".tbl_conditions."(conditionname,testoverview,isactive,userid)values('".getRealescape($conditionname)."','".getRealescape($testoverview)."','".$status."','".$_SESSION["UserId"]."')";
			//echo $str; exit;
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_conditions."","","Condition Added Newly","Condition",$str);
			
			
			//echo json_encode(array("rslt"=>$rslt)); //success
			echo json_encode(array("rslt"=>"1")); //success
		}
		else {
			 echo json_encode(array("rslt"=>"3")); //same exists
		}
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
	
	break;
	
	
	case 'update':	 	
	//$edit_id
	$today=date('Y-m-d H:i:s')	;	
	if(!empty($conditionname)) {
		$strChk = "select count(codid) from ".tbl_conditions." where conditionname = '$conditionname' and isactive != '2' and codid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str = "update ".tbl_conditions." set conditionname = '".getRealescape($conditionname)."',testoverview = '".getRealescape($testoverview)."', isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where codid = '".$edit_id."'";
			//echo $str; exit;
			$db->insert($str);
			$db->insert_log("update","".tbl_conditions."",$edit_id,"Condition  updated","Condition",$str);

			echo json_encode(array("rslt"=>"2"));
		}
		else {
			echo json_encode(array("rslt"=>"3")); //same exists
		}
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
		
	break;
	
	case 'del':
	  $edit_id = base64_decode($Id);
	  
	  $today=date('Y-m-d H:i:s')	;	
	  $str="update ".tbl_conditions." set isactive = '2' where codid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_conditions."",$edit_id,"Condition deleted","Condition",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_conditions." set isactive = '".$status."' where codid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>