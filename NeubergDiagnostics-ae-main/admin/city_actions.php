<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;

function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

include 'includes/image_thumb.php';
$sizes = getdynamicimage($db,'bannerimage');
$sizes1 = getdynamicimage($db,'location_logo');

################ Image height and width validation ######################
$getsize = getimagesize_large($db,'bannerimage','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];
 
list($width, $height, $type, $attr) = getimagesize($_FILES["banner_photo"]['tmp_name']);

################ Image height and width validation ######################
$getsize1 = getimagesize_large($db,'location_logo','large');
$imageval1 = explode('-',$getsize1);
$imgheight1 = $imageval1[1];
$imgwidth1 = $imageval1[0];
 
list($width1, $height1, $type1, $attr1) = getimagesize($_FILES["location_logo"]['tmp_name']);

if($chkstatus !=null)
	$status =1;
else
	$status =0;

switch($act)
{
	case 'insert':
	
	if(!empty($cityname)) {
		$strChk = "select count(ciid) from ".tbl_city." where cityname = '$cityname' and isactive != '2'";
		
			
 		$reslt = $db->get_a_line($strChk);
		
		
		$cityslug = clean(trim($cityname));
		$cityslug = urlencode(strtolower($cityslug));
		
		
		if($reslt[0] == 0) {
			
				if(isset($_FILES["banner_photo"])){
				//validate image file allowed (jpg,png,gif)
			if((($width >= $imgwidth && $height >= $imgheight) && $height == round($width * $imgheight / $imgwidth)) ){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["banner_photo"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}	
 	 
				$exten  =$_FILES["banner_photo"]["type"];
				$obj=new Gthumb();	
			
				$path =	$obj->resize_image($sizes,'bannerimage',$exten,$_FILES['banner_photo']);
				
				}
				else
				{
					echo json_encode(array("rslt"=>"8",'msg'=>'Image Size should be '.$imgwidth.' & '.$imgheight.' or ratio size not matched'));  //no values
					exit();
				}			
			}
			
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
			
			
			
			//$cityslug 
			$str="insert into ".tbl_city."(cid,sid,cityname,city_slug,telecode,call_us,aemailid,banner_photo,location_logo,merchant_id,working_key,access_code,currency,language,redirecturl,meta_title,meta_keyword,meta_desc,package_meta_title,package_meta_keyword,package_meta_desc,test_meta_title,test_meta_keyword,test_meta_desc,isactive,userid)values('".getRealescape($country)."','".getRealescape($state)."','".getRealescape($cityname)."','".getRealescape($cityslug)."','".getRealescape($telecode)."','".getRealescape($call_us)."','".getRealescape($aemailid)."','".getRealescape($path)."','".getRealescape($path1)."','".getRealescape($merchant_id)."','".getRealescape($working_key)."','".getRealescape($access_code)."','".getRealescape($currency)."','".getRealescape($language)."','".getRealescape($redirecturl)."','".getRealescape($meta_title)."','".getRealescape($meta_keyword)."','".getRealescape($meta_desc)."','".getRealescape($package_meta_title)."','".getRealescape($package_meta_keyword)."','".getRealescape($package_meta_desc)."','".getRealescape($test_meta_title)."','".getRealescape($test_meta_keyword)."','".getRealescape($test_meta_desc)."','".$status."','".$_SESSION["UserId"]."')";

		

	//	echo $str; exit;
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_city."","","City Added Newly","City",$str);
			
			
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
	if(!empty($cityname)) {
		$strChk = "select count(ciid) from ".tbl_city." where cityname = '$cityname' and isactive != '2' and ciid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		
		$cityslug = clean(trim($cityname));
		$cityslug = urlencode(strtolower($cityslug));
		
		
		if($reslt[0] == 0) {
			
			$strph='';
			$strph1='';
			
			if(isset($_FILES["banner_photo"])){
			//	if(($width >= $imgwidth && $height >= $imgheight) || $_POST['chooses'] == '2'){
				if((($width >= $imgwidth && $height >= $imgheight) && $height == round($width * $imgheight / $imgwidth)) || $_POST['chooses'] == '2'){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["banner_photo"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}
				
				$exten  =$_FILES["banner_photo"]["type"];
				
				$obj=new Gthumb();	
				$path =	$obj->resize_image($sizes,'bannerimage',$exten,$_FILES['banner_photo']);
				$strph = " ,banner_photo='".$path."'";	
				}
				else
				{
					echo json_encode(array("rslt"=>"8",'msg'=>'Image Size should be '.$imgwidth.' & '.$imgheight.' or ratio size not matched'));  //no values
					exit();
				}			
			}
			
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
				$strph1 = " ,location_logo='".$path1."'";
				
				}
				else
				{
					echo json_encode(array("rslt"=>"8",'msg'=>'Logo Image Size should be '.$imgwidth1.' & '.$imgheight1.' or ratio size not matched'));  //no values
					exit();
				}			
			}
			
			
			$str = "update ".tbl_city." set cid = '".getRealescape($country)."',sid = '".getRealescape($state)."', cityname = '".getRealescape($cityname)."', city_slug = '".getRealescape($cityslug)."', isactive = '".$status."', aemailid='".$aemailid."' ,userid='".$_SESSION["UserId"]."' , telecode='".getRealescape($telecode)."',merchant_id='".getRealescape($merchant_id)."',working_key='".getRealescape($working_key)."',access_code='".getRealescape($access_code)."',currency='".getRealescape($currency)."',language='".getRealescape($language)."',redirecturl='".getRealescape($redirecturl)."' ,meta_title='".getRealescape($meta_title)."' ,meta_keyword='".getRealescape($meta_keyword)."' ,meta_desc='".getRealescape($meta_desc)."' , package_meta_title='".getRealescape($package_meta_title)."' ,package_meta_keyword='".getRealescape($package_meta_keyword)."' ,package_meta_desc='".getRealescape($package_meta_desc)."' , test_meta_title='".getRealescape($test_meta_title)."' ,test_meta_keyword='".getRealescape($test_meta_keyword)."' ,test_meta_desc='".getRealescape($test_meta_desc)."' , call_us='".getRealescape($call_us)."' $strph $strph1 where ciid = '".$edit_id."'";
	
			
	
	/*	echo $str; exit;*/
			$db->insert($str);
			$db->insert_log("update","".tbl_city."",$edit_id,"City  updated","City",$str);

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
	  $str="update ".tbl_city." set isactive = '2' where ciid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_city."",$edit_id,"City deleted","City",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	if(($edit_id=='21') && ($status=='0')) {
		echo json_encode(array("rslt"=>"7")); //reference with other data - Dubai
	} else {
		$str="update ".tbl_city." set isactive = '".$status."' where ciid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	} 
	
	break;
	
	
}



?>