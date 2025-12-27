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
	
	if(!empty($txtModulename) ) {
		$strChk = "select count(ModuleId) from ".TPLPrefix."modules where ModuleName = '$txtModulename' and IsActive != '2'";		
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$str="insert into ".TPLPrefix."modules(ModuleName,Description,ModulePath,IsActive,UserId,CreatedDate,SortingOrder) values('".getRealescape($txtModulename)."','".getRealescape($txtModuledescription)."','".getRealescape($txtModulepath)."','".$status."','".$_SESSION["UserId"]."','".$created."',0)";
			$rslt = $db->insert($str);	
			
			$log = $db->insert_log("insert","".TPLPrefix."modules","","Module Added Newly","module",$str);
			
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
	if(!empty($txtModulename) ) {
		$strChk = "select count(ModuleId) from ".TPLPrefix."modules where ModuleName = '$txtModulename' and IsActive != '2' and ModuleId != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			 $str = "update ".TPLPrefix."modules set ModuleName = '".getRealescape($txtModulename)."', Description = '".getRealescape($txtModuledescription)."', ModulePath = '".getRealescape($txtModulepath)."', IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where ModuleId = '".$edit_id."'";
			$db->insert($str);
			$db->insert_log("update","".TPLPrefix."modules",$edit_id,"Module  updated","module",$str);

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
	  $str="update ".TPLPrefix."modules set IsActive = '2', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where ModuleId = '".$edit_id."'  and ModuleId NOT IN(1,2,3) ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".TPLPrefix."modules",$edit_id,"Module deleted","Module",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  
	break;
	
	case 'changestatus':
		$edit_id = base64_decode($Id);
		$today=date('Y-m-d H:i:s')	;	
		$status = $actval;
		
		if($edit_id !="1" && $edit_id !="2" && $edit_id !="3"){			
			$str="update ".TPLPrefix."modules set IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where ModuleId = '".$edit_id."' and ModuleId NOT IN(1,2,3) ";
			$db->insert($str); 		
			echo json_encode(array("rslt"=>"6")); //status update success		
		}
		else{		 
			echo json_encode(array("rslt"=>"7")); // cannot change status	  
		}
			
	
	break;
}



?>