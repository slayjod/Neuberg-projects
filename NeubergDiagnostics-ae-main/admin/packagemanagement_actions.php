<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;



function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

 //$testcomponents = implode(",",$testcomponents); 
 include 'includes/image_thumb.php';	
 $sizes = getdynamicimage($db,'packagebannerimage');
 
 ################ Image height and width validation ######################
$getsize = getimagesize_large($db,'packagebannerimage','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];
 
list($width, $height, $type, $attr) = getimagesize($_FILES["banner_photo"]['tmp_name']);


if($chkstatus !=null)
	$status =1;
else
	$status =0;

switch($act)
{
	case 'insert':
	
	if(!empty($packagetitle)) {
		/*$strChk = "select count(tmid) from ".tbl_packagemanagement." where packagetitle = '$packagetitle' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/
		
		$packageslug = clean(trim($packagetitle));
			$packageslug = urlencode(strtolower($packageslug));
			
			$obj=new Gthumb();
				$pdf=$_FILES["pdf"]["name"];	
			
	$pdfpath=$obj->genAnouncementmastercdepdf($pdf);
	
	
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
			
				$path =	$obj->resize_image($sizes,'packagebannerimage',$exten,$_FILES['banner_photo']);
				
				}
				else
				{
					echo json_encode(array("rslt"=>"8",'msg'=>'Image Size should be '.$imgwidth.' & '.$imgheight.' or ratio size not matched'));  //no values
					exit();
				}			
			}
		
		
			
		$str="insert into ".tbl_packagemanagement."(packagetitle,packageslug,aboutpackages,price,pdf,pdftitle,banner_photo,isactive,userid)values('".getRealescape($packagetitle)."','".getRealescape($packageslug)."','".getRealescape($aboutpackages)."','".getRealescape($price)."','".getRealescape($pdf)."','".getRealescape($pdfpath)."','".$status."','".getRealescape($path)."','".$_SESSION["UserId"]."')";
			//echo $str; exit;
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_packagemanagement."","","Packagemanagement Added Newly","Packagemanagement",$str);
			
			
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
	if(!empty($packagetitle)) {
		/*$strChk = "select count(pmid) from ".tbl_packagemanagement." where packagetitle = '$packagetitle' and isactive != '2' and pmid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/
			
			$packageslug = clean(trim($packagetitle));
			$packageslug = urlencode(strtolower($packageslug));
			
				if(isset($_FILES["pdf"])){
				$obj=new Gthumb();	
				$pdf=$_FILES["pdf"]["name"];	
	$pdfpath=$obj->genAnouncementmastercdepdf($pdf);
	
	$strph1 = " ,pdf='".$pdf."' ,pdftitle='".$pdfpath."'";
	
		
				}
				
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
				$path =	$obj->resize_image($sizes,'packagebannerimage',$exten,$_FILES['banner_photo']);
				$strph = " ,banner_photo='".$path."'";	
				}
				else
				{
					echo json_encode(array("rslt"=>"8",'msg'=>'Image Size should be '.$imgwidth.' & '.$imgheight.' or ratio size not matched'));  //no values
					exit();
				}			
			}
			
			$str = "update ".tbl_packagemanagement." set packagetitle = '".getRealescape($packagetitle)."',packageslug = '".getRealescape($packageslug)."', aboutpackages = '".getRealescape($aboutpackages)."', price = '".getRealescape($price)."', isactive = '".$status."', userid='".$_SESSION["UserId"]."' $strph  $strph1 where pmid = '".$edit_id."'";
		
				
		
			//echo $str; exit;
			$db->insert($str);
			$db->insert_log("update","".tbl_packagemanagement."",$edit_id,"Packagemanagement  updated","Packagemanagement",$str);

			echo json_encode(array("rslt"=>"2"));
		/*}
		else {
			echo json_encode(array("rslt"=>"3")); //same exists
		}*/
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
		
	break;
	
	case 'del':
	  $edit_id = base64_decode($Id);
	  
	  $today=date('Y-m-d H:i:s')	;	
	  $str="update ".tbl_packagemanagement." set isactive = '2' where pmid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_packagemanagement."",$edit_id,"Packagemanagement deleted","Packagemanagement",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_packagemanagement." set isactive = '".$status."' where pmid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>