<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;



if($chkstatus !=null)
	$status =1;
else
	$status =0;
$created=date('Y-m-d H:i:s');

switch($act)
{
	case 'insert':
	
	if(!empty($txtjobname)) {
		$strChk = "select count(JobId) from ".tbl_jobfunction." where JobName = '$txtjobname' and IsActive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str="insert into ".tbl_jobfunction."(JobName,IsActive,UserId,createddate)values('".getRealescape($txtjobname)."','".$status."','".$_SESSION["UserId"]."','".$created."')";
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_jobfunction."","","Jobfunction Added Newly","Jobfunction",$str);
			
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
	
	$today=date("Y-m-d");	
	if(!empty($txtjobname)) {
		$strChk = "select count(JobId) from ".tbl_jobfunction." where JobName = '$txtjobname' and IsActive != '2' and JobId != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			$str = "update tri_jobfunction set JobName = '".getRealescape($txtjobname)."', UserId='".$_SESSION["UserId"]."', IsActive =  '".$status."' where JobId = '".$edit_id."'";
		
			$db->insert_log("update","".tbl_jobfunction."",$edit_id,"Jobfunction updated","Jobfunction",$str);
			$db->insert($str);
			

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
	  $today = date("Y-m-d");
	  
 	   $productcount=$db->get_a_line("select count(*) as cnt from ".tbl_postjob." a  where a.jobfunction = '".$edit_id."' and a.IsActive <>2 ");
	  
	  if ($productcount['cnt'] != '0') {
		  
 		  echo json_encode(array("rslt"=>"7")); //Reference Exists cannot delete
	  }
	  
	 
	  else{	
 		$str="update  ".tbl_jobfunction." set IsActive = '2',  UserId='".$_SESSION["UserId"]."'  where JobId = '".$edit_id."'";
		
		$db->insert_log("delete","".tbl_jobfunction."",$edit_id,"Jobfunction deleted","Jobfunction",$str);
		
		$db->insert($str); 		
		  
	
		echo json_encode(array("rslt"=>"5")); //deletion
	  }
	  	 
		
	break;
	
	case 'changestatus':
	  $edit_id = base64_decode($Id);
	  
	  $today = date("Y-m-d");
	  $status = $actval;	  
	  	  
/*	   $chkReference_ed = $db->get_a_line("select countryid from  ".tbl_jobfunction." where JobId = '".$edit_id."' and IsActive<>2 ");
	  $chk_Ref_there = $chkReference_ed['countryid'];
	  
	  if (isset($chk_Ref_there)) {
		  echo json_encode(array("rslt"=>"7")); //Reference Exists cannot delete
	  }
	  else{  */
		
			
		$str="update ".tbl_jobfunction." set IsActive = '$status',  UserId='".$_SESSION["UserId"]."'  where JobId = '".$edit_id."'";
		$db->insert_log("update","".tbl_jobfunction."",$edit_id,"Jobfunction status Changed","Jobfunction",$str);
		$db->insert($str); 
		
	  
		
		echo json_encode(array("rslt"=>"6")); //deletion	  	 
	/*  }	  */
	break;
}



?>