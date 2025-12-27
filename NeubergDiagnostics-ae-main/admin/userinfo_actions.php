<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;


if($chkstatus !=null)
	$status =1;
else
	$status =0;

include 'includes/image_thumb.php';
$sizes = getdynamicimage($db,'adminusers');

$created=date('Y-m-d H:i:s');


switch($act)
{
	case 'insert':
	
	if(!empty($txtuser_firstname)) {
		$strChk = "select count(user_ID) from ".TPLPrefix."users where user_email = '$txtuser_email' and IsActive != '2' ";		
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {			
			if(isset($_FILES["user_photo"])){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["user_photo"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}
				//image upload path - starts			
			 $exten  =$_FILES["user_photo"]["type"];
				 $obj=new Gthumb();	
				$path =	$obj->resize_image($sizes,'adminusers',$exten,$_FILES['user_photo']);						
				//image upload path - ends	
			}
			$str="insert into ".TPLPrefix."users(user_firstname,user_lastname,user_name,user_email,user_pwd,RoleId,ciid,user_photo,IsActive,UserId,createddate)
			values('".getRealescape($txtuser_firstname)."','".getRealescape($txtuser_lastname)."','".getRealescape($txtuser_email)."','".getRealescape($txtuser_email)."','".getRealescape(md5($txtuser_password))."','".getRealescape($txtRoleId)."','".$cityid."','".$path."','".$status."','".$_SESSION["UserId"]."','".$created."')";	
			//echo $str; exit;
			$rslt = $db->insert($str);	
			$log = $db->insert_log("insert","".TPLPrefix."users","","User Added Newly","user",$str);									
						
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
	
	if(!empty($txtuser_firstname)) {
		$strChk = "select count(user_ID) from ".TPLPrefix."users where user_email = '$txtuser_email' and IsActive != '2' and user_ID != '".$edit_id."'" ;		
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			 $str = "update ".TPLPrefix."users set user_firstname = '".getRealescape($txtuser_firstname)."',user_lastname='".getRealescape($txtuser_lastname)."', user_email='".getRealescape($txtuser_email)."' , user_name='".getRealescape($txtuser_email)."' , RoleId='".getRealescape($txtRoleId)."', ciid = '".$cityid."' ";
			
		
			if(isset($_FILES["user_photo"])){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["user_photo"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}
				 
				 $exten  =$_FILES["user_photo"]["type"];
				 $obj=new Gthumb();	
				$path =	$obj->resize_image($sizes,'adminusers',$exten,$_FILES['user_photo']);
				
				//image upload path - starts			
			//	$obj=new Gthumb();			
				//$path=$obj->genThumbAdminusersImage('user_photo',$db);	
				//image upload path - ends
				$str .= " ,user_photo='".$path."'  ";				
			}
			$str .= " ,IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where user_ID = '".$edit_id."' ";			
			$db->insert_log("update","".TPLPrefix."users",$edit_id,"User updated","User",$str);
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
	  
	  $today=date('Y-m-d H:i:s');	
	
	  $str="update ".TPLPrefix."users set IsActive = '2', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where user_ID = '".$edit_id."'";
	  $db->insert_log("delete","".TPLPrefix."users",$edit_id,"User deleted","User",$str);
	  $db->insert($str); 	 
	  
	
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	  $edit_id = base64_decode($Id);
	  
	  $today=date('Y-m-d H:i:s');
	  $status = $actval;
	  $str="update ".TPLPrefix."users set IsActive = '$status', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where user_ID = '".$edit_id."'";
	  $db->insert_log("update","".TPLPrefix."users",$edit_id,"Userinfo status changed","User",$str);
	  $db->insert($str); 	 
	  
	 
 	  echo json_encode(array("rslt"=>"6")); //deletion
	  	 
		
	break;
}



?>