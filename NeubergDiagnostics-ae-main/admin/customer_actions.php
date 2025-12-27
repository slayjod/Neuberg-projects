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
	case 'changestatus':
	  $edit_id = base64_decode($Id);	  
	  $today = date("Y-m-d");
	  $status = $actval;
	  $str="update ".tbl_registeruser." set IsActive = '$status'  where userID = '".$edit_id."'";
	  $db->insert_log("update","".tbl_registeruser."",$edit_id,"Cusomter status changed","Customer",$str);
	  $db->insert($str); 	 
	  	  	 
 	  echo json_encode(array("rslt"=>"6")); //deletion	  	 		
	break;
	
	case 'profileupdate':
	  
	$userid = $edit_id;	
	$firstname = $userfirstname;
	$lastname = $userlastname;
	$emailid = $useremail;
	$mobileno = $usermobileno;
	$dob = $userdob; 
	$gender = $usergender;
	$stateid = $stateid;
	$cityid = $cityid;
	$countryid = $countryid;
	$address = $useraddress;
	$pincode = $pincode; 
	if($gstchk == '') $gstchk = 0;
	
	if($dob != ''){
	$dateofbirth = date('Y-m-d',strtotime($dob));
	}
	else{
	$dateofbirth = '0000-00-00';	
	}
	
 	if(!empty($emailid) && !empty($firstname) && $userid != '' && $mobileno != '') 
	{
		//check email already exists
		$strChkemail ="select userID from ".tbl_registeruser." where emailid = '$emailid' and userID <> '".$userid."' and IsActive != '2' "; 
		$reslt_email = $db->get_a_line($strChkemail);	
				
		if($reslt_email[0] == 0) 
		{
			//check mobile number already exists
			$strChkmobile ="select userID from ".tbl_registeruser." where mobileno = '$mobileno' and userID <> '".$userid."' and IsActive != '2' "; 
			$reslt_mobile = $db->get_a_line($strChkmobile);
			
			if($reslt_mobile[0] == 0) 
			{
			 	$str = "update ".tbl_registeruser." set firstname='".getRealescape($firstname)."',lastname='".getRealescape($lastname)."', mobileno='".getRealescape($mobileno)."',emailid='".$emailid."',dateofbirth='".$dateofbirth."',gender='".$gender."',countryid='".$countryid."',stateid='".$stateid."', cityid='".$cityid."', address='".getRealescape($address)."', pincode = '".$pincode."',gstno = '".$gstno."',gstchk = '".$gstchk."' where userID = '".$userid."' ";
				
				$rslt = $db->insert($str);	
				
				$getinterest = $db->get_a_line("select group_concat(interestID) as interestid from ".tbl_interest." where userid = '".$userid."' and isactive <> 2");
			 	$selinterest = $getinterest['interestid'];
			 
				
				if(!isset($interest))
			   $tempSel=array();
			else
				$tempSel=$interest;
				
			if(!empty($selinterest))	
				$tempArr=explode(',',rtrim($selinterest,','));
			else
				$tempArr=array();
													
			 $InsertSpecial =array_diff($tempSel,$tempArr);
			 $deleteSpecial =array_diff($tempArr,$tempSel);
			 
			 
			if(empty($selinterest) || trim($selinterest)==''){
				 $InsertSpecial =$interest;
			}	
  
			foreach($InsertSpecial as $InsSpecial)
			{
				  $insspec="insert into ".tbl_interest." (userid,categoryid,isactive) values ('".trim($userid)."', '".trim($InsSpecial)."', '1')";
				 $db->insert($insspec);
 			}
			
			foreach($deleteSpecial as $delSpecial)
			{
				$delspe="update ".tbl_interest." set isactive='2' where interestID=".$delSpecial."";
				 $db->insert($delspe);
			}
			
			
				echo json_encode(array("rslt"=>"1"));  //no values
										
			 }
			else{
				echo json_encode(array("rslt"=>"5"));  //mobile already exists
			}
			
		}
		else{
			echo json_encode(array("rslt"=>"6"));  //email already exists
		}
	}
	else{
		echo json_encode(array("rslt"=>"4"));  //no values
	}
	break;
}



?>