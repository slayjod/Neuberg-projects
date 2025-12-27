<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;


if($chkstatus !=null)
	$status =1;
else
	$status =0;

include 'includes/image_thumb.php';
$sizes = getdynamicimage($db,'banner');

$created=date('Y-m-d H:i:s');


switch($act)
{
	case 'insert':
	
	if(!empty($brandname)) {
		/*$strChk = "select count(brandid) from ".tbl_brand." where brandname = '$brandname' and isactive != '2' ";		
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/			
			if(isset($_FILES["image"])){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["image"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}
				//image upload path - starts			
			 $exten  =$_FILES["image"]["type"];
				 $obj=new Gthumb();	
				$path =	$obj->resize_image($sizes,'brand',$exten,$_FILES['image']);						
				//image upload path - ends	
			}
			
		//$loc = implode(",",$location);
		
		foreach($location as $loc){
			
			$str="insert into ".tbl_brand."(brandname,ciid,image,isactive,userid)
			values('".getRealescape($brandname)."','".$loc."','".$path."','".$status."','".$_SESSION["UserId"]."')";
						
		    //echo $str; exit;
			$rslt = $db->insert($str);	
			$log = $db->insert_log("insert","".tbl_brand."","","Brand Added Newly","Brand",$str);									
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
	
	if(!empty($brandname)) {
		$strChk = "select count(brandid) from ".tbl_brand." where brandname = '$brandname' and ciid = '$location' and isactive != '2' and  brandid != '".$edit_id."'" ;		
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			//$loc = implode(",",$location); 
			 $str = "update ".tbl_brand." set brandname = '".getRealescape($brandname)."',ciid='".$location."' ";
			
		
			if(isset($_FILES["image"])){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["image"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}
				 
				 $exten  =$_FILES["image"]["type"];
				 $obj=new Gthumb();	
				$path =	$obj->resize_image($sizes,'brand',$exten,$_FILES['image']);
				
				//image upload path - starts			
			//	$obj=new Gthumb();			
				//$path=$obj->genThumbAdminusersImage('user_photo',$db);	
				//image upload path - ends
				$str .= " ,image='".$path."'  ";				
			}
			$str .= " ,isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where brandid = '".$edit_id."' ";			
			$db->insert_log("update","".tbl_brand."",$edit_id,"Brand updated","Brand",$str);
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
	
	  $str="update ".tbl_brand." set isactive = '2' where brandid = '".$edit_id."'";
	  $db->insert_log("delete","".tbl_brand."",$edit_id,"Brand deleted","Brand",$str);
	  $db->insert($str); 	 
	  
	
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	  $edit_id = base64_decode($Id);
	  
	  $today=date('Y-m-d H:i:s');
	  $status = $actval;
	  $str="update ".tbl_brand." set isactive = '$status' where brandid = '".$edit_id."'";
	  $db->insert_log("update","".tbl_brand."",$edit_id,"Brand status changed","Brand",$str);
	  $db->insert($str); 	 
	  
	 
 	  echo json_encode(array("rslt"=>"6")); //deletion
	  	 
		
	break;
}



?>