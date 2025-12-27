<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;

if($chkstatus !=null)
	$status =1;
else
	$status =0;

//include 'includes/image_thumb.php';
$created=date('Y-m-d H:i:s');

//$sizes = array('80-80' => 'small', '250-250' => 'medium', '1000-1000' => 'large');
//$sizes = getdynamicimage($db,'mediaalbum');

function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

$storycode = clean(trim($storytitle));
$storycode =urlencode(strtolower($storycode));
	
switch($act)
{
	case 'insert':
	
	if(!empty($storytitle)) {
		$strChk = "select count(storyid) from ".tbl_story." where storytitle = '$storytitle' and IsActive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$storydate = date("Y-m-d", strtotime($storydate)); 
		 	$str="insert into ".tbl_story."(storytitle,storydate,Description,IsActive,UserId,CreatedDate,storyurl,storycode)values
			('".getRealescape($storytitle)."','".$storydate."','".getRealescape($txtdescription)."','".$status."','".$_SESSION["UserId"]."','".$created."','".getRealescape($storyurl)."','".$storycode."')";
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_story."","","Feature Story Added Newly","Feature Story",$str);
			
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
	if(!empty($storytitle)) {
		$strChk = "select count(storyid) from ".tbl_story." where storytitle = '$storytitle' and IsActive != '2' and storyid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			$storydate = date("Y-m-d", strtotime($storydate)); 
			
			$str = "update ".tbl_story." set storycode='".$storycode."',storyurl='".getRealescape($storyurl)."',storytitle = '".getRealescape($storytitle)."', storydate = '".$storydate."',description='".getRealescape($txtdescription)."' , IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."' $sd  where storyid = '".$edit_id."'";			
			$db->insert($str);
			$db->insert_log("update","".tbl_story."",$edit_id,"Feature Story updated","Feature Story",$str);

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
	  $str="update ".tbl_story." set IsActive = '2', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where storyid = '".$edit_id."'";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_story."",$edit_id,"Feature Story deleted","Feature Story",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today = date("Y-m-d");
	$status = $actval;
	
	 $str="update ".tbl_story." set IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where storyid = '".$edit_id."'";
	 $db->insert($str); 	
	 $db->insert_log("status","".tbl_story."",$edit_id,"Feature Story Status Update","Feature Story",$str);
	echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
 
	 
	
}



?>