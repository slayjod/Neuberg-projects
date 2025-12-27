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
	
	if(!empty($txtMenuname)) {
		$strChk = "select count(MenuId) from ".TPLPrefix."menus where MenuName = '$txtMenuname' and IsActive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str="insert into ".TPLPrefix."menus(MenuName,Description,IsActive,SortingOrder,UserId,Parent)values('".getRealescape($txtMenuname)."','".getRealescape($txtMenuDesc)."','".$status."','".$txtSortingorder."','".$_SESSION["UserId"]."','0')";
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".TPLPrefix."menus","","Menu Added Newly","menu",$str);
			
			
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
	if(!empty($txtMenuname)) {
		$strChk = "select count(MenuId) from ".TPLPrefix."menus where MenuName = '$txtMenuname' and IsActive != '2' and MenuId != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			$str = "update ".TPLPrefix."menus set MenuName = '".getRealescape($txtMenuname)."',Description='".getRealescape($txtMenuDesc)."', SortingOrder = '".$txtSortingorder."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where MenuId = '".$edit_id."'";
			$db->insert($str);
			$db->insert_log("update","".TPLPrefix."menus",$edit_id,"Menu  updated","Menu",$str);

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
	  $str="update ".TPLPrefix."menus set IsActive = '2', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where MenuId = '".$edit_id."'  ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".TPLPrefix."menus",$edit_id,"Menu deleted","Menu",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	 if($edit_id !="1"){
		$str="update ".TPLPrefix."menus set IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where MenuId = '".$edit_id."'  ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	 }
	 else{		 
		echo json_encode(array("rslt"=>"7")); // cannot change status	  
	 }	
	
	break;
	
	
}



?>