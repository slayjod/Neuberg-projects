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
	
	if(!empty($statename)) {
		$strChk = "select count(sid) from ".tbl_state." where statename = '$statename' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str="insert into ".tbl_state."(cid,statename,statecode,telecode,isactive,userid)values('".getRealescape($country)."','".getRealescape($statename)."','".getRealescape($statecode)."','".getRealescape($telecode)."','".$status."','".$_SESSION["UserId"]."')";
			//echo $str; exit;
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_state."","","State Added Newly","State",$str);
			
			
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
	if(!empty($statename)) {
		$strChk = "select count(sid) from ".tbl_state." where statename = '$statename' and isactive != '2' and sid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str = "update ".tbl_state." set cid = '".getRealescape($country)."',statename = '".getRealescape($statename)."', statecode = '".getRealescape($statecode)."', telecode = '".getRealescape($telecode)."', isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where sid = '".$edit_id."'";
			$db->insert($str);
			$db->insert_log("update","".tbl_state."",$edit_id,"State  updated","State",$str);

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
	  $str="update ".tbl_state." set isactive = '2' where sid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_state."",$edit_id,"State deleted","State",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_state." set isactive = '".$status."' where sid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>