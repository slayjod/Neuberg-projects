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
	
	if(!empty($txtexperiencename)) {
		$strChk = "select count(experienceId) from ".tbl_experience." where Experiencename = '$txtexperiencename' and IsActive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str="insert into ".tbl_experience."(Experiencename,IsActive,UserId,createddate)values('".getRealescape($txtexperiencename)."','".$status."','".$_SESSION["UserId"]."','".$created."')";
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_experience."","","Experience Added Newly","Experience",$str);
			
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
	if(!empty($txtexperiencename)) {
		$strChk = "select count(experienceId) from ".tbl_experience." where Experiencename = '$txtexperiencename' and IsActive != '2' and experienceId != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			$str = "update ".tbl_experience." set Experiencename = '".getRealescape($txtexperiencename)."', UserId='".$_SESSION["UserId"]."', IsActive =  '".$status."' where experienceId = '".$edit_id."'";
		
			$db->insert_log("update","".tbl_experience."",$edit_id,"Experience updated","Experience",$str);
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
	  
	  $chkReference_ed = $db->get_a_line("select jobID from  ".tbl_postjob."  where experienceId = '".$edit_id."' and IsActive<>2 ");

	  $chk_Ref_there = $chkReference_ed['jobID'];
	  
	  if (isset($chk_Ref_there)) {
		  echo json_encode(array("rslt"=>"7"));
	  }
	  else{	
		  
		
		
		$str="update ".tbl_experience." set IsActive = '2',  UserId='".$_SESSION["UserId"]."'  where experienceId = '".$edit_id."'";
		
		$db->insert_log("delete","".tbl_experience."",$edit_id,"Experience deleted","Experience",$str);
		
		$db->insert($str); 		
		  
	
		echo json_encode(array("rslt"=>"5")); //deletion
	  }
	  	 
		
	break;
	
	case 'changestatus':
	  $edit_id = base64_decode($Id);
	  
	  $today = date("Y-m-d");
	  $status = $actval;	  
	  	  
	/*   $chkReference_ed = $db->get_a_line("select countryid from tri_country where experienceId = '".$edit_id."' and IsActive<>2 ");
	  $chk_Ref_there = $chkReference_ed['countryid'];
	  
	  if (isset($chk_Ref_there)) {
		  echo json_encode(array("rslt"=>"7")); //Reference Exists cannot delete
	  }
	  else{  */
		
			
		$str="update ".tbl_experience." set IsActive = '$status',  UserId='".$_SESSION["UserId"]."'  where experienceId = '".$edit_id."'";
		$db->insert_log("update","".tbl_experience."",$edit_id,"Experience status Changed","Experience",$str);
		$db->insert($str); 
		
	  	echo json_encode(array("rslt"=>"6")); //deletion	  
		/*
		 
	  }	  */
	break;
}



?>