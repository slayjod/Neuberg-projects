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
	
	if(!empty($countryname)) {
		$strChk = "select count(cid) from ".tbl_country." where countryname = '$countryname' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str="insert into ".tbl_country."(countryname,isocodetwo,isocodethree,dialcode,isactive,userid)values('".getRealescape($countryname)."','".getRealescape($isocodetwo)."','".getRealescape($isocodethree)."','".getRealescape($dialcode)."','".$status."','".$_SESSION["UserId"]."')";
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_country."","","Country Added Newly","Country",$str);
			
			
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
	if(!empty($countryname)) {
		$strChk = "select count(cid) from ".tbl_country." where countryname = '$countryname' and isactive != '2' and cid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str = "update ".tbl_country." set countryname = '".getRealescape($countryname)."',isocodetwo = '".getRealescape($isocodetwo)."', isocodethree = '".getRealescape($isocodethree)."', dialcode = '".getRealescape($dialcode)."', isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where cid = '".$edit_id."'";
			$db->insert($str);
			$db->insert_log("update","".tbl_country."",$edit_id,"Country  updated","Country",$str);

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
	  $str="update ".tbl_country." set isactive = '2' where cid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_country."",$edit_id,"Country deleted","Country",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_country." set isactive = '".$status."' where cid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>