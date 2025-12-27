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
$created=date('Y-m-d H:i:s');

switch($act)
{
	case 'insert':
	
	if(!empty($jobtitle) ) {
	
		$strChk = "select count(jobID) from ".tbl_postjob." where jobtitle = '$jobtitle' and  jobcode = '".trim($jobcode)."' and IsActive != '2'";		

 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
				$jobcodeurl = clean(trim($jobcode));
			$jobcodeurl = urlencode(strtolower($jobcodeurl));
		
			
			$jobdate = date("Y-m-d", strtotime($jobdate));
			//'".getRealescape($experiencelevel)."', 
			
			$str="insert into ".tbl_postjob."(jobtitle,jobcode,jobcodeurl,ciid,noofopening,jobfunction,jobschedule,joblocation,CreatedDate,IsActive,jobdate,jobDescription,UserId,experiencelevel) values('".getRealescape($jobtitle)."',
			'".getRealescape($jobcode)."',
			'".getRealescape($jobcodeurl)."',
			'".getRealescape($location)."',
			'".getRealescape($noofopening)."',
 			'".getRealescape($jobfunction)."',
			
			'".getRealescape($jobschedule)."',
		
			'".getRealescape($joblocation)."',
			'".$created."',
			'".$status."',
			'".$jobdate."',
			'".getRealescape($jobDescription)."',
			'".$_SESSION["UserId"]."','')";
			 
			$rslt = $db->insert($str);	
		
			$log = $db->insert_log("insert","".tbl_postjob."","","New Job Added","Postjob",$str);
			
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
	if(!empty($jobtitle) ) {
		$strChk = "select count(jobID) from ".tbl_postjob." where jobtitle = '$jobtitle' and  jobcode = '".trim($jobcode)."' and IsActive != '2' and jobID != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
				$jobcodeurl = clean(trim($jobcode));
			$jobcodeurl = urlencode(strtolower($jobcodeurl));
			
			$jobdate = date("Y-m-d", strtotime($jobdate));
			//,experiencelevel = '".getRealescape($experiencelevel)."'
 			$str = "update ".tbl_postjob." set jobtitle = '".getRealescape($jobtitle)."', 
			 jobcode = '".getRealescape($jobcode)."', jobcodeurl = '".getRealescape($jobcodeurl)."', ciid = '".getRealescape($location)."', noofopening = '".getRealescape($noofopening)."',jobfunction = '".getRealescape($jobfunction)."',jobschedule = '".getRealescape($jobschedule)."',joblocation = '".getRealescape($joblocation)."',IsActive = '".$status."', UserId='".$_SESSION["UserId"]."',jobdate='".$jobdate."',jobDescription='".getRealescape($jobDescription)."'  where jobID = '".$edit_id."'";
			 
		
			$db->insert_log("update","tri_postjob",$edit_id,"Post Job updated","Postjob",$str);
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
	  
	  $chk_Ref_there = 1;
	  
	 
	  $str="update ".tbl_postjob." set IsActive = '2', UserId='".$_SESSION["UserId"]."'  where jobID = '".$edit_id."'  ";
	  
	  
	  $db->insert_log("delete","".tbl_postjob."",$edit_id,"Post Job deleted","Postjob",$str);
	   $db->insert($str); 	
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  
	  
	break;
	
	case 'changestatus':
		$edit_id = base64_decode($Id);
		$today = date("Y-m-d");
		$status = $actval;
	 	
		$str="update ".tbl_postjob." set IsActive = '".$status."',  UserId='".$_SESSION["UserId"]."'  where jobID = '".$edit_id."' ";
		$db->insert_log("status","".tbl_postjob."",$edit_id,"Post Job status","Postjob",$str);
		$db->insert($str); 		
		echo json_encode(array("rslt"=>"6")); //status update success		
	 
		
			
	
	break;
}



?>