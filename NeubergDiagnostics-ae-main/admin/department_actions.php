<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;

function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}



if($chkstatus !=null)
	$status =1;
else
	$status =0;

switch($act)
{
	case 'insert':
	
	if(!empty($department)) {
		$strChk = "select count(depid) from ".tbl_department." where department = '$department' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		
		$department_slug = clean(trim($department));
		$department_slug = urlencode(strtolower($department_slug));
		
		if($reslt[0] == 0) {
			
			$str="insert into ".tbl_department."(department,department_slug,departmentcode,shortdesc,isactive,userid)values('".getRealescape($department)."','".getRealescape($department_slug)."','".getRealescape($departmentcode)."','".getRealescape($shortdesc)."','".$status."','".$_SESSION["UserId"]."')";
		
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_department."","","Department Added Newly","Department",$str);
			
			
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
	if(!empty($department)) {
		$strChk = "select count(spcid) from ".tbl_department." where department = '$department' and isactive != '2' and depid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		
		$department_slug = clean(trim($department));
		$department_slug = urlencode(strtolower($department_slug));
		
		if($reslt[0] == 0) {
			
			$str = "update ".tbl_department." set department = '".getRealescape($department)."', department_slug = '".getRealescape($department_slug)."', departmentcode = '".getRealescape($departmentcode)."',shortdesc = '".getRealescape($shortdesc)."', isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where depid = '".$edit_id."'";
			//echo $str; exit;
			$db->insert($str);
			$db->insert_log("update","".tbl_department."",$edit_id,"Department  updated","Department",$str);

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
	  $str="update ".tbl_department." set isactive = '2' where depid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_department."",$edit_id,"Department deleted","Department",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_department." set isactive = '".$status."' where depid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>