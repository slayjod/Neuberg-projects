<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;


if($chkstatus !=null)
	$status =1;
else
	$status =0;

include 'includes/image_thumb.php';
$sizes = getdynamicimage($db,'gallery');

$created=date('Y-m-d H:i:s');

 $getsize = getimagesize_large($db,'gallery','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];

list($width, $height, $type, $attr) = getimagesize($_FILES["image"]['tmp_name']);

switch($act)
{
	case 'insert':
	
	if(!empty($title)) {
		$strChk = "select count(bid) from ".tbl_gallery." where title = '$title' and isactive != '2' ";		
 		$reslt = $db->get_a_line($strChk);
		
		if(($width >= $imgwidth && $height >= $imgheight) && $height == round($width * $imgheight / $imgwidth)){
		if($reslt[0] == 0) {			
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
				$path =	$obj->resize_image($sizes,'gallery',$exten,$_FILES['image']);						
				//image upload path - ends	
			}
			$str="insert into ".tbl_gallery."(title,sortingorder,image,isactive,userid)
			values('".getRealescape($title)."','".getRealescape($sortingorder)."','".$path."','".$status."','".$_SESSION["UserId"]."')";	
			//echo $str; exit;
			$rslt = $db->insert($str);	
			$log = $db->insert_log("insert","".tbl_gallery."","","Gallery Added Newly","Gallery",$str);									
						
			//echo json_encode(array("rslt"=>$rslt)); //success
			echo json_encode(array("rslt"=>"1")); //success
		}
		else {
			 echo json_encode(array("rslt"=>"3")); //same exists
		}
			}
		else
		{
			echo json_encode(array("rslt"=>"8",'msg'=>'Image Size should be '.$imgwidth.' & '.$imgheight.' or Ratio ('.round($imgheight/$imgwidth).': '.round($imgheight%$imgwidth).') size not matched'));  //no values
			exit();
		}
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
	
	break;
	
	
	case 'update':	 	
	//$edit_id
	$today=date('Y-m-d H:i:s')	;	
	
	if(!empty($title)) {
		$strChk = "select count(bid) from ".tbl_gallery." where title = '$title' and isactive != '2' and  bid != '".$edit_id."'" ;		
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			 $str = "update ".tbl_gallery." set title='".getRealescape($title)."', sortingorder='".getRealescape($sortingorder)."' ";
			
		
			if(isset($_FILES["image"])){
				
				if(($width >= $imgwidth && $height >= $imgheight) && $height == round($width * $imgheight / $imgwidth)){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["image"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}
				 
				 $exten  =$_FILES["image"]["type"];
				 $obj=new Gthumb();	
				$path =	$obj->resize_image($sizes,'gallery',$exten,$_FILES['image']);
				
				//image upload path - starts			
			//	$obj=new Gthumb();			
				//$path=$obj->genThumbAdminusersImage('user_photo',$db);	
				//image upload path - ends
				$str .= " ,image='".$path."'  ";	
				}
					else
				{
					echo json_encode(array("rslt"=>"8",'msg'=>'Image Size should be '.$imgwidth.' & '.$imgheight.' or ratio size not matched'));  //no values
						exit();
				}			
			}
			$str .= " ,isactive = '".$status."', userid='".$_SESSION["UserId"]."'  where bid = '".$edit_id."' ";			
			$db->insert_log("update","".tbl_gallery."",$edit_id,"Gallery updated","Gallery",$str);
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
	
	  $str="update ".tbl_gallery." set isactive = '2' where bid = '".$edit_id."'";
	  $db->insert_log("delete","".tbl_gallery."",$edit_id,"Gallery deleted","Gallery",$str);
	  $db->insert($str); 	 
	  
	
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	  $edit_id = base64_decode($Id);
	  
	  $today=date('Y-m-d H:i:s');
	  $status = $actval;
	  $str="update ".tbl_gallery." set isactive = '$status' where bid = '".$edit_id."'";
	  $db->insert_log("update","".tbl_gallery."",$edit_id,"Gallery status changed","Gallery",$str);
	  $db->insert($str); 	 
	  
	 
 	  echo json_encode(array("rslt"=>"6")); //deletion
	  	 
		
	break;
}



?>