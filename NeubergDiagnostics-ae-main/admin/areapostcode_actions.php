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
	
	if(!empty($areaname)) {
		$strChk = "select count(apid) from ".tbl_areapost." where areaname = '$areaname' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		
		
		$area_slug = clean(trim($areaname));
		$area_slug = urlencode(strtolower($area_slug));
		
		
		if($reslt[0] == 0) {
			
			$str="insert into ".tbl_areapost."(cid,sid,ciid,areaname,area_slug,postcode,meta_title,meta_keyword,meta_desc,isactive,userid)values('".getRealescape($countryid)."','".getRealescape($stateid)."','".getRealescape($cityid)."','".getRealescape($areaname)."','".getRealescape($area_slug)."','".$postcode."','".getRealescape($meta_title)."','".getRealescape($meta_keyword)."','".getRealescape($meta_desc)."','".$status."','".$_SESSION["UserId"]."')";
			//echo $str; exit;
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_areapost."","","Area Added Newly","Area",$str);
			
			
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
	if(!empty($areaname)) {
		$strChk = "select count(ciid) from ".tbl_areapost." where areaname = '$areaname' and isactive != '2' and apid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		
		$area_slug = clean(trim($areaname));
		$area_slug = urlencode(strtolower($area_slug));
		
		if($reslt[0] == 0) {
			
			$str = "update ".tbl_areapost." set cid = '".getRealescape($countryid)."',sid = '".getRealescape($stateid)."', ciid = '".getRealescape($cityid)."',areaname = '".getRealescape($areaname)."',area_slug = '".getRealescape($area_slug)."', postcode = '".$postcode."',meta_title='".getRealescape($meta_title)."' ,meta_keyword='".getRealescape($meta_keyword)."' ,meta_desc='".getRealescape($meta_desc)."' , isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where apid = '".$edit_id."'";
			//echo $str; exit;
			$db->insert($str);
			$db->insert_log("update","".tbl_areapost."",$edit_id,"Area  updated","Area",$str);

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
	  $str="update ".tbl_areapost." set isactive = '2' where apid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_areapost."",$edit_id,"Area deleted","Area",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_areapost." set isactive = '".$status."' where apid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>