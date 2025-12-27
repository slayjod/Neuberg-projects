<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;


 $testcomponents = implode(",",$testcomponents); 
 
if($chkstatus !=null)
	$status =1;
else
	$status =0;

switch($act)
{
	case 'insert':
	
	if(!empty($packagetitle)) {
		/*$strChk = "select count(tmid) from ".tbl_packagemanagement." where packagetitle = '$packagetitle' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/
			
			foreach($location as $get_location)
		{
			$str="insert into ".tbl_packagemanagement."(ciid,packagetitle,tmid,aboutpackages,price,isactive,userid)values('".$get_location."','".getRealescape($packagetitle)."','".$testcomponents."','".getRealescape($aboutpackages)."','".getRealescape($price)."','".$status."','".$_SESSION["UserId"]."')";
			//echo $str; exit;
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_packagemanagement."","","Packagemanagement Added Newly","Packagemanagement",$str);
			
		}
			
			
			
			//echo json_encode(array("rslt"=>$rslt)); //success
			echo json_encode(array("rslt"=>"1")); //success
		/*}
		else {
			 echo json_encode(array("rslt"=>"3")); //same exists
		}*/
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
	
	break;
	
	
	case 'update':	 	
	//$edit_id
	$today=date('Y-m-d H:i:s')	;	
	if(!empty($packagetitle)) {
		/*$strChk = "select count(pmid) from ".tbl_packagemanagement." where packagetitle = '$packagetitle' and isactive != '2' and pmid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/
			
			$str = "update ".tbl_packagemanagement." set ciid = '".getRealescape($location)."',packagetitle = '".getRealescape($packagetitle)."',tmid = '".$testcomponents."', price = '".getRealescape($price)."', isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where pmid = '".$edit_id."'";
			//echo $str; exit;
			$db->insert($str);
			$db->insert_log("update","".tbl_packagemanagement."",$edit_id,"Packagemanagement  updated","Packagemanagement",$str);

			echo json_encode(array("rslt"=>"2"));
		/*}
		else {
			echo json_encode(array("rslt"=>"3")); //same exists
		}*/
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
		
	break;
	
	case 'del':
	  $edit_id = base64_decode($Id);
	  
	  $today=date('Y-m-d H:i:s')	;	
	  $str="update ".tbl_packagemanagement." set isactive = '2' where pmid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_packagemanagement."",$edit_id,"Packagemanagement deleted","Packagemanagement",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_packagemanagement." set isactive = '".$status."' where pmid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>