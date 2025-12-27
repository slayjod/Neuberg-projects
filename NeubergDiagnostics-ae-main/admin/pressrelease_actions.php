<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;

if($chkstatus !=null)
	$status =1;
else
	$status =0;

include 'includes/image_thumb.php';
$created=date('Y-m-d H:i:s');

//$sizes = array('80-80' => 'small', '250-250' => 'medium', '1000-1000' => 'large');
$sizes = getdynamicimage($db,'press');

function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

if($chkmain !=null)
	$chkmain =0;
else
	$chkmain =1;

$presscode = clean(trim($presstitle));
$presscode =urlencode(strtolower($presscode));

switch($act)
{
	case 'insert':
	
	if(!empty($presstitle)) {
		$strChk = "select count(pressid) from ".tbl_pressrelease." where presstitle = '$presstitle' and IsActive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
				if(isset($_FILES["pressimage"])){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["pressimage"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}	
 	 
				$exten  =$_FILES["pressimage"]["type"];
				$obj=new Gthumb();	
			
				$path =	$obj->resize_image($sizes,'press',$exten,$_FILES['pressimage']);
			}
			
			
			
			$pressdate = date("Y-m-d", strtotime($pressdate)); 
		 	$str="insert into ".tbl_pressrelease."(presstitle,pressdate,Description,IsActive,UserId,CreatedDate,presscode,imagename)values
			('".getRealescape($presstitle)."','".$pressdate."','".getRealescape($txtdescription)."','".$status."','".$_SESSION["UserId"]."','".$created."','".$presscode."','".$path."')";
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_pressrelease."","","Pressrelease Added Newly","Pressrelease",$str);
			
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
	if(!empty($presstitle)) {
		$strChk = "select count(pressid) from ".tbl_pressrelease." where presstitle = '$presstitle' and IsActive != '2' and pressid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			$pressdate = date("Y-m-d", strtotime($pressdate)); 
			
			if(isset($_FILES["pressimage"])){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["pressimage"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}
				
				$exten  =$_FILES["pressimage"]["type"];
				
				$obj=new Gthumb();	
				$path =	$obj->resize_image($sizes,'press',$exten,$_FILES['pressimage']);
				$strph = " ,imagename='".$path."'";				
			}
			
			  $str = "update ".tbl_pressrelease." set presscode='".$presscode."',presstitle = '".getRealescape($presstitle)."', pressdate = '".$pressdate."',description='".getRealescape($txtdescription)."' , IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  $strph  where pressid = '".$edit_id."'";			
			
			$db->insert_log("update","".tbl_pressrelease."",$edit_id,"Pressrelease updated","Pressrelease",$str);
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
	  $str="update ".tbl_pressrelease." set IsActive = '2', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where pressid = '".$edit_id."'";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_pressrelease."",$edit_id,"Pressrelease deleted","Pressrelease",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
   break;
	
   case 'changestatus':
	$edit_id = base64_decode($Id);
	$today = date("Y-m-d");
	$status = $actval;
	
	 $str="update ".tbl_pressrelease." set IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where pressid = '".$edit_id."'";
	 $db->insert_log("update","".tbl_pressrelease."",$edit_id,"Pressrelease updated","Pressrelease",$str);
	 $db->insert($str); 	
	
	echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
		case 'SingledeleteImg':
	 $str="update ".tbl_pressrelease." set imagename = '' where pressid = '".$edit_id."'";
	 $db->insert_log("image","".tbl_pressrelease."",$edit_id,"Press Image delete","delete",$str);
	  $db->insert($str); 	
	 echo "1";
	break;
	
	
	case 'pressimage':
			$a = 1;				
			for($i=0;$i<count($_FILES["pressimg"]["name"]);$i++){	
				if( $_FILES["pressimg"]["name"][$i] != '')
				{	
				 $_FILES["pressimg"]["name"][$i]."<br>";
				 $extension  =$_FILES["pressimg"]["type"][$i];
				
				 $obj=new Gthumb();	
				 $path =	$obj->resize_image_bulk($sizes,'press',$extension,$_FILES['pressimg'],$i);
						if($path != ''){
							 $str = "INSERT INTO tri_pressrelease_image(pressid,imgname,imgorder,IsActive,CreatedDate) values
							('".$edit_id."','".$path."','".$a."',1,'".$created."') ";
							 
							$rslt = $db->insert($str);			
							$log = $db->insert_log("insert","tri_pressrelease_image","","Press Image Added Newly","Press",$str);
						}
				}
			}
			echo json_encode(array("rslt"=>"1")); //success
				 
	break;
	
	
	case "pressimageupdate":
 	 $var=explode(',',$productimgid);
	 foreach($var as $i)
	 {
		if($_REQUEST["imagestatus".$i]!=""){
			$getimg = $db->get_a_line("select * from tri_pressrelease_image where pressimageid='".$_REQUEST['image'.$i.'id']."'");
			$getsiz = $db->get_rsltset("select  foldername from tri_imageconfig where IsActive = 1 and imageconfigModule = 'press'");
		
			foreach($getsiz as $sizval) {
				unlink("../uploads/press/".$sizval['foldername']."/".$getimg['imgname']); 
				unlink("../uploads/press/".$getimg['imgname']); 
			}
			
			$sql1= " imgname='',";
			$db->query("delete from tri_pressrelease_image where pressimageid='".$_REQUEST['image'.$i.'id']."'");
		}
		else
		{
		  $sql1 = " imgname='".$_REQUEST['productim'.$i]."',";
		  if($_REQUEST['status'.$i] == '')
		  $statuss = '0';
		  else
		  $statuss = $_REQUEST['status'.$i];
		  $str1=$db->insert("update tri_pressrelease_image set imgorder='".$_REQUEST['image1order'.$i]."',$sql1 IsActive='".$statuss."' where pressimageid='".$_REQUEST['image'.$i.'id']."'");
		}
	 }
					
		$log = $db->insert_log("insert","tri_pressrelease_image","","Updated","pressimage",$str);
 		echo json_encode(array("rslt"=>"2")); //success
	break;	
	
}
?>