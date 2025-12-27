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
	
	if(!empty($specialty)) {
		$strChk = "select count(spcid) from ".tbl_specialty." where specialty = '$specialty' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str="insert into ".tbl_specialty."(specialty,specialtycode,shortdesc,isactive,userid)values('".getRealescape($specialty)."','".getRealescape($specialtycode)."','".getRealescape($shortdesc)."','".$status."','".$_SESSION["UserId"]."')";
			//echo $str; exit;
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_specialty."","","Specialty Added Newly","Specialty",$str);
			
			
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
	if(!empty($specialty)) {
		$strChk = "select count(spcid) from ".tbl_specialty." where specialty = '$specialty' and isactive != '2' and spcid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str = "update ".tbl_specialty." set specialty = '".getRealescape($specialty)."',specialtycode = '".getRealescape($specialtycode)."',shortdesc = '".getRealescape($shortdesc)."', isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where spcid = '".$edit_id."'";
			//echo $str; exit;
			$db->insert($str);
			$db->insert_log("update","".tbl_specialty."",$edit_id,"Specialty  updated","Specialty",$str);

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
	  $str="update ".tbl_specialty." set isactive = '2' where spcid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_specialty."",$edit_id,"Specialty deleted","Specialty",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_specialty." set isactive = '".$status."' where spcid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>