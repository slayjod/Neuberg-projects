<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;
include 'includes/image_thumb.php';

function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

if($chkstatus !=null)
	$status =1;
else
	$status =0;
	
	$created=date('Y-m-d H:i:s');
	
	 $specialty = implode(",",$specialty); 
 $department = implode(",",$department); 
 
 $sizes1 = getdynamicimage($db,'location_logo');

################ Image height and width validation ######################
$getsize1 = getimagesize_large($db,'location_logo','large');
$imageval1 = explode('-',$getsize1);
$imgheight1 = $imageval1[1];
$imgwidth1 = $imageval1[0];
 
list($width1, $height1, $type1, $attr1) = getimagesize($_FILES["location_logo"]['tmp_name']);


switch($act)
{
	case 'insert':
	
	if(!empty($labname)) {
		$strChk = "select count(mlid) from ".tbl_managelab." where labname = '$labname' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
			$labslug = clean(trim($labname));
			$labslug = urlencode(strtolower($labslug));
			
			
			if(isset($_FILES["location_logo"])){
				//validate image file allowed (jpg,png,gif)
			if((($width1 >= $imgwidth1 && $height1 >= $imgheight1) && $height1 == round($width1 * $imgheight1 / $imgwidth1)) ){
				//validate image file allowed (jpg,png,gif)
				$file_info1 = getimagesize($_FILES["location_logo"]['tmp_name']);
				$file_mime1 = explode('/',$file_info1['mime']);				
				if(!in_array($file_mime1[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}	
 	 
				$exten1  =$_FILES["location_logo"]["type"];
				$obj=new Gthumb();	
				
				
			
				$path1 =	$obj->resize_image($sizes1,'locationlogo',$exten1,$_FILES['location_logo']);
				
				}
				else
				{
					echo json_encode(array("rslt"=>"8",'msg'=>'Logo Image Size should be '.$imgwidth1.' & '.$imgheight1.' or ratio size not matched'));  //no values
					exit();
				}			
			}
			
		/*	if(isset($embedmap_url)){
				$emb = $embedmap_url;
				
			$embmap = explode(" ",$emb);
			$resvalue =	substr($embmap[1], 5, strlen($embmap[1]) - 2);
			

			}*/
			
			
			
			$str="INSERT INTO ".tbl_managelab." (`labname`,`labslug`,`address`, `cid`, `sid`, `ciid`, `apid`, `googlemap_url`,`googlemap`, `latitude`,`longitude`,`nearby`, `contactperson`, `email`, `facilities`, `spcid`, `depid`,`location_logo`, meta_title,meta_keyword,meta_desc,`isactive`, `userid`, `createdate`,tollfreeno,embedmap_url) VALUES ( '".getRealescape($labname)."','".getRealescape($labslug)."', '".getRealescape($address)."','".getRealescape($countryid)."','".getRealescape($stateid)."', '".getRealescape($cityid)."', '".getRealescape($areacodeid)."', '".getRealescape($googlemap_url)."','".getRealescape($city_country)."','".getRealescape($latitude)."','".getRealescape($longitude)."', '".getRealescape($nearby)."','".getRealescape($contactperson)."', '".getRealescape($email)."', '".getRealescape($facilities)."', '".getRealescape($specialty)."', '".getRealescape($department)."','".getRealescape($path1)."','".getRealescape($meta_title)."','".getRealescape($meta_keyword)."','".getRealescape($meta_desc)."','".$status."', '".$_SESSION["UserId"]."',  '".getRealescape($created)."','".getRealescape($tollfreeno)."', '".$embedmap_url."')";
			

			$rslt = $db->insert($str);		
			//echo $str; die();
			$labid = $db->insert_id;
				if(isset($labid)&&($labid!='')){
					
					// For Timing in Labs
				//		foreach($time_slat as $timetrack)
	//	{
			
		for($i=0;$i<count($time_slat);$i++)
		{
			
			$str1="insert into ".tbl_managelab_timing." (mlid,timing,wid,isactive,userid,createdate)values('".getRealescape($labid)."','".getRealescape($time_slat[$i])."','".getRealescape($week_id[$i])."','1','".$_SESSION["UserId"]."','".getRealescape($created)."')";
		
			$rslt1 = $db->insert($str1);
		}
		
	//	}
		
		// For Land Line Number
		
			foreach($phone_num as $phone_no)
		{
			
			$str2="insert into ".tbl_managelab_landline." (mlid,contry_code,city_code,landline,isactive,userid,createdate)values('".getRealescape($labid)."','".getRealescape($contryTeleCode)."','".getRealescape($cityTeleCode)."','".getRealescape($phone_no)."','1','".$_SESSION["UserId"]."','".getRealescape($created)."')";
		
			$rslt2 = $db->insert($str2);
		}
		
		
		//for Mobile
		
		
			foreach($mobile_num as $mobile_no)
		{
			
			$str2="insert into ".tbl_managelab_mobile." (mlid,contry_code,mobile,isactive,userid,createdate)values('".getRealescape($labid)."','".getRealescape($contryTeleCode)."','".getRealescape($mobile_no)."','1','".$_SESSION["UserId"]."','".getRealescape($created)."')";
		
			$rslt2 = $db->insert($str2);
		}
		
		
				}
			
				
			$log = $db->insert_log("insert","".tbl_managelab."","","Lab Added Newly","Lab Management",$str);
			
			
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

	$today=date('Y-m-d H:i:s')	;	
	if(!empty($labname)) {
		
	
	$strChk = "select count(mlid) from ".tbl_managelab." where labname = '$labname' and isactive != '2' and mlid != '".$edit_id."' ";
		

 		$reslt = $db->get_a_line($strChk);
	
		if($reslt[0] == 0) {
			
			
		$labslug = clean(trim($labname));
			
		
		
			$labslug = urlencode(strtolower($labslug));
			
			
			if(isset($_FILES["location_logo"])){
				//validate image file allowed (jpg,png,gif)
			if((($width1 >= $imgwidth1 && $height1 >= $imgheight1) && $height1 == round($width1 * $imgheight1 / $imgwidth1)) ){
				//validate image file allowed (jpg,png,gif)
				$file_info1 = getimagesize($_FILES["location_logo"]['tmp_name']);
				$file_mime1 = explode('/',$file_info1['mime']);				
				if(!in_array($file_mime1[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}	
 	 
				$exten1  =$_FILES["location_logo"]["type"];
				$obj=new Gthumb();	
			
		/*	var_dump($sizes1);
			var_dump($exten1);
			exit;*/
				$path1 =	$obj->resize_image($sizes1,'locationlogo',$exten1,$_FILES['location_logo']);
				$strph1 = " ,location_logo='".$path1."'";
				
				}
				else
				{
					echo json_encode(array("rslt"=>"8",'msg'=>'Logo Image Size should be '.$imgwidth1.' & '.$imgheight1.' or ratio size not matched'));  //no values
					exit();
				}			
			}
			
		/*	if(isset($embedmap_url)){
				$emb = $embedmap_url;
				
			$embmap = explode(" ",$emb);

			$resvalue =	substr($embmap[1], 5, strlen($embmap[1]) - 2);
			

			}*/
			

			
			$str = "update ".tbl_managelab." set labname = '".$labname."', labslug = '".getRealescape($labslug)."', address = '".getRealescape($address)."', cid = '".getRealescape($countryid)."',sid = '".$stateid."',ciid = '".$cityid."',apid = '".$areacodeid."',googlemap_url = '".$googlemap_url."',googlemap = '".$city_country."', latitude = '".$latitude."',longitude = '".$longitude."', nearby = '".getRealescape($nearby)."',contactperson = '".getRealescape($contactperson)."',email = '".getRealescape($email)."',spcid = '".getRealescape($specialty)."',depid = '".getRealescape($department)."', isactive = '".$status."',embedmap_url = '".$embedmap_url."', tollfreeno = '".$tollfreeno."',meta_title='".getRealescape($meta_title)."' ,meta_keyword='".getRealescape($meta_keyword)."' ,meta_desc='".getRealescape($meta_desc)."' ,userid='".$_SESSION["UserId"]."', facilities='".$facilities."' $strph1 where mlid = '".$edit_id."'";
			
		//	echo $str; die();
		
			$db->insert($str);
			
			
			$labid = $edit_id;
				if(isset($labid)&&($labid!='')){
					
			
					$db->insert("update ".tbl_managelab_timing." set isactive = '2', userid='".$_SESSION["UserId"]."'  where mlid = '".$edit_id."'");
					
					$db->insert("update ".tbl_managelab_landline." set isactive = '2', userid='".$_SESSION["UserId"]."'  where mlid = '".$edit_id."'");
				
				
					$db->insert("update ".tbl_managelab_mobile." set isactive = '2', userid='".$_SESSION["UserId"]."'  where mlid = '".$edit_id."'");
					
					
					
					// For Timing in Labs
					$i=0;
						foreach($time_slat as $timetrack)
		{
			
		/*	foreach($week_id as $weektrack)
		{*/
			
			$str1="insert into ".tbl_managelab_timing." (mlid,timing,wid,isactive,userid,createdate)values('".getRealescape($labid)."','".getRealescape($timetrack)."','".getRealescape($week_id[$i])."','1','".$_SESSION["UserId"]."','".getRealescape($created)."')";
		
			$rslt1 = $db->insert($str1);
			$i++;
		/*}*/
		
		}
		
		// For Land Line Number
		
			foreach($phone_num as $phone_no)
		{
			
			$str2="insert into ".tbl_managelab_landline." (mlid,contry_code,city_code,landline,isactive,userid,createdate)values('".getRealescape($labid)."','".getRealescape($contry_code)."','".getRealescape($city_code)."','".getRealescape($phone_no)."','1','".$_SESSION["UserId"]."','".getRealescape($created)."')";
		
			$rslt2 = $db->insert($str2);
		}
		
		
		//for Mobile
		
		
			foreach($mobile_num as $mobile_no)
		{
			
			$str2="insert into ".tbl_managelab_mobile." (mlid,contry_code,mobile,isactive,userid,createdate)values('".getRealescape($labid)."','".getRealescape($contry_code)."','".getRealescape($mobile_no)."','1','".$_SESSION["UserId"]."','".getRealescape($created)."')";
		
			$rslt2 = $db->insert($str2);
		}
		
		
				}
				
			$db->insert_log("update","".tbl_managelab."",$edit_id,"Lab Management  updated","Lab Management",$str);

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
	  $str="update ".tbl_managelab." set isactive = '2' where mlid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_managelab."",$edit_id,"Lab Management deleted","Lab Management",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_managelab." set isactive = '".$status."' where mlid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>