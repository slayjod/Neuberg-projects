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

// get image size

$sizes = getdynamicimage($db,'newsevents');
//$sizes = array('80-80' => 'small', '250-250' => 'medium', '1000-1000' => 'large');

function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

	if($chkmain !=null)
	$chkmain =0;
else
	$chkmain =1;
	

################ Image height and width validation ######################
$getsize = getimagesize_large($db,'newsevents','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];
 
list($width, $height, $type, $attr) = getimagesize($_FILES["newsimage"]['tmp_name']);

################ Image height and width validation ######################

switch($act)
{
	case 'insert':
	
	$eventcode = clean(trim($txteventtitle));
	$eventcode =urlencode(strtolower($eventcode));
	
	if(!empty($txteventtitle)) {
		//	if(($width >= $imgwidth && $height >= $imgheight) || $_POST['chooses'] == '2'){
		//	if((($width >= $imgwidth && $height >= $imgheight) && $height == round($width * $imgheight / $imgwidth)) || $_POST['chooses'] == '2'){
		$strChk = "select count(newseventid) from ".tbl_news_events." where eventtitle = '$txteventtitle' and eventcode = '".$eventcode."' and IsActive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			
				if(isset($_FILES["newsimage"])){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["newsimage"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}	
				//image upload path - starts			
				$obj=new Gthumb();			
				//$path=$obj->genThumbAdminbannerImage('newsimage','events');	
				$exten  =$_FILES["newsimage"]["type"];
			    $path =	$obj->resize_image($sizes,'events',$exten,$_FILES['newsimage']);	
				//$path=$obj->genThumbAdminnewsImage('newsimage');							
				//image upload path - ends	
			}
			
			
			$txtstartson = date("Y-m-d", strtotime($txtstartson));
			$txtendson = date("Y-m-d", strtotime($txtendson));
		 	 $str="insert into ".tbl_news_events."(eventtitle,startson,endson,Description,IsActive,UserId,newsimage,StoreId,eventurl,CreatedDate,eventvideourl,eventcode,chkmain,meta_title,meta_keyword,meta_desc)values('".getRealescape($txteventtitle)."','".$txtstartson."','".$txtendson."','".getRealescape($txtdescription)."','".$status."','".$_SESSION["UserId"]."','".getRealescape($path)."','".$StoreId."','".$txturl."','".$created."','".$txtvideourl."','".$eventcode."','".$chkmain."','".getRealescape($meta_title)."','".getRealescape($meta_keyword)."','".getRealescape($meta_desc)."')";
		 	 //echo $str; die();
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_news_events."","","News/Event Added Newly","Newsevent",$str);
			
			//echo json_encode(array("rslt"=>$rslt)); //success
			echo json_encode(array("rslt"=>"1")); //success
		}
		else {
			 echo json_encode(array("rslt"=>"3")); //same exists
		}
		/*}
	else
	{
		echo json_encode(array("rslt"=>"8",'msg'=>'Image Size should be '.$imgwidth.' & '.$imgheight.' or ratio size not matched'));  //no values
	}*/
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
	
	break;
	
	
	case 'update':	 	
	//$edit_id
	$today=date("Y-m-d");	
	$eventcode = clean(trim($txteventtitle));
	$eventcode =urlencode(strtolower($eventcode));
	
	if(!empty($txteventtitle)) {
			
		$strChk = "select count(newseventid) from ".tbl_news_events." where eventtitle = '$txteventtitle' and eventcode = '".$eventcode."' and IsActive != '2' and newseventid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {
			$txtstartson = date("Y-m-d", strtotime($txtstartson));
			$txtendson = date("Y-m-d", strtotime($txtendson));
			
			
			if(isset($_FILES["newsimage"])){
			if((($width >= $imgwidth && $height >= $imgheight) && $height == round($width * $imgheight / $imgwidth)) || $_POST['chooses'] == '2'){
				//validate image file allowed (jpg,png,gif)
				$file_info = getimagesize($_FILES["newsimage"]['tmp_name']);
				$file_mime = explode('/',$file_info['mime']);				
				if(!in_array($file_mime[1],array('jpg','jpeg','gif','png','bmp') ) ){
					echo json_encode(array("rslt"=>"7"));
					exit();
				}
				//image upload path - starts			
				$obj=new Gthumb();			 
				$exten  =$_FILES["newsimage"]["type"];
			    $path =	$obj->resize_image($sizes,'events',$exten,$_FILES['newsimage']);							
				//image upload path - ends
				$strph = " ,newsimage='".$path."'";			
				}
	else
	{
		echo json_encode(array("rslt"=>"8",'msg'=>'Image Size should be '.$imgwidth.' & '.$imgheight.' or ratio size not matched'));  //no values
		exit();
	}	
	
			}
		 
			if($chooses == 2)
			{
			$sd = " ,eventvideourl='".$txtvideourl."',newsimage=''";	
			}
			else
			{
			$sd = " ,eventvideourl='' $strph";	
			}
			
		  	$str = "update ".tbl_news_events." set  eventurl='".$txturl."',StoreId='".$StoreId."',eventtitle = '".getRealescape($txteventtitle)."', startson = '".$txtstartson."',eventcode = '".$eventcode."', endson = '".$txtendson."', description='".getRealescape($txtdescription)."' , IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."',meta_title='".getRealescape($meta_title)."' ,meta_keyword='".getRealescape($meta_keyword)."' ,meta_desc='".getRealescape($meta_desc)."',chkmain='".$chkmain."'  $sd  where newseventid = '".$edit_id."'";			
			
			$db->insert_log("update","".tbl_news_events."",$edit_id,"News/Event  updated","Newsevent",$str);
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
	  $str="update ".tbl_news_events." set IsActive = '2', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where newseventid = '".$edit_id."'";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_news_events."",$edit_id,"News/Event deleted","Newsevent",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today = date("Y-m-d");
	$status = $actval;
	
	 $str="update ".tbl_news_events." set IsActive = '".$status."', ModifiedDate = '$today' , UserId='".$_SESSION["UserId"]."'  where newseventid = '".$edit_id."'";
	 $db->insert_log("status","".tbl_news_events."",$edit_id,"News/Event status","Newsevent",$str);
	 $db->insert($str); 	
	
	echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
	case 'SingledeleteImg':
	
	 $str="update ".tbl_news_events." set newsimage = '' where newseventid = '".$edit_id."'";
	 $db->insert_log("image","".tbl_news_events."",$edit_id,"event Image delete","delete",$str);
	  $db->insert($str); 	
	 echo "1";
	break;
	
		case 'moreimage':
		
			$a = 1;				
			for($i=0;$i<count($_FILES["newsimage"]["name"]);$i++){	
				if( $_FILES["newsimage"]["name"][$i] != '')
				{	
				 $_FILES["newsimage"]["name"][$i]."<br>";
				 $extension  =$_FILES["newsimage"]["type"][$i];
				
				 $obj=new Gthumb();	
				 $path =	$obj->resize_image_bulk($sizes,'events',$extension,$_FILES['newsimage'],$i);
						if($path != ''){
							 $str = "INSERT INTO ".tbl_newseventimage."(newseventid,imgname,imgorder,IsActive,CreatedDate) values
							('".$edit_id."','".$path."','".$a."',1,'".$created."') ";
							 
							$rslt = $db->insert($str);			
							$log = $db->insert_log("insert","tri_newseventimage","","Newsevent Image Added Newly","Newsevent",$str);
						}
				}
			}
			echo json_encode(array("rslt"=>"1")); //success
				 
	break;
	
	
	case "moreimageupdate":
	
 	 $var=explode(',',$productimgid);
	 foreach($var as $i)
	 {
		if($_REQUEST["imagestatus".$i]!=""){
			$getimg = $db->get_a_line("select * from ".tbl_newseventimage." where newsimgid='".$_REQUEST['image'.$i.'id']."'");
			$getsiz = $db->get_rsltset("select  foldername from tri_imageconfig where IsActive = 1 and imageconfigModule = 'newsevents'");
		
			foreach($getsiz as $sizval) {
 				unlink("../uploads/events/".$sizval['foldername']."/".$getimg['imgname']); 
				unlink("../uploads/events/".$getimg['imgname']); 
			}
			
			$sql1= " imgname='',";
			$log = $db->insert_log("deleted","".tbl_newseventimage."","","News event Image deleted","newsevent",$str);
 			$db->query("delete from ".tbl_newseventimage." where newsimgid='".$_REQUEST['image'.$i.'id']."'");
		}
		else
		{
			$sql1 = " imgname='".$_REQUEST['productim'.$i]."',";
 			if($_REQUEST['status'.$i] == '')
			$statuss = '0';
			else
			$statuss = $_REQUEST['status'.$i];
  								 
 			$str1=$db->insert("update  ".tbl_newseventimage." set imgorder='".$_REQUEST['image1order'.$i]."',$sql1 IsActive='".$statuss."' where newsimgid='".$_REQUEST['image'.$i.'id']."'");
		}
	 }
					
		$log = $db->insert_log("insert","".tbl_newseventimage."","","Updated","newsimage",$str);
 		echo json_encode(array("rslt"=>"2")); //success
	break;	
	
	
}



?>