<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;
function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}


 include 'includes/image_thumb.php';	
 $sizes = getdynamicimage($db,'packagebannerimage');
 

 $testcomponents = implode(",",$testcomponents); 
 
if($chkstatus !=null)
	$status =1;
else
	$status =0;

switch($act)
{
	case 'insert':
	
	if(!empty($package)) {
		/*$strChk = "select count(tmid) from ".tbl_packagemanagement." where packagetitle = '$packagetitle' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/
			
		/*	foreach($location as $get_location)
		{*/
		$obj=new Gthumb();
				$pdf=$_FILES["pdf"]["name"];	
			
	$pdfpath=$obj->genAnouncementmastercdepdf($pdf);
	
			$str="insert into ".tbl_packagetestcomponents."(pmid,ciid,tmid,optional_price,pdf,pdftitle,meta_title,meta_desc,meta_keyword,isactive,userid)values('".$package."','".$location."','".$testcomponents."','".getRealescape($optional_price)."','".getRealescape($pdf)."','".getRealescape($pdfpath)."','".getRealescape($meta_title)."','".getRealescape($meta_desc)."','".getRealescape($meta_keyword)."','".$status."','".$_SESSION["UserId"]."')";
	
			//echo $str; exit;
			$rslt = $db->insert($str);			
			$log = $db->insert_log("insert","".tbl_packagetestcomponents."","","Package Test Components Added Newly","packagetestcomponents",$str);
		/*	
		}*/
			
			
			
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
	if(!empty($package)) {
		/*$strChk = "select count(pmid) from ".tbl_packagemanagement." where packagetitle = '$packagetitle' and isactive != '2' and pmid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/
		
			if(isset($_FILES["pdf"])){
				$obj=new Gthumb();	
				$pdf=$_FILES["pdf"]["name"];	
	$pdfpath=$obj->genAnouncementmastercdepdf($pdf);
	
	$strph1 = " ,pdf='".$pdf."' ,pdftitle='".$pdfpath."'";
	
		
				}
			
			$str = "update ".tbl_packagetestcomponents." set ciid = '".getRealescape($location)."',pmid = '".$package."', tmid = '".$testcomponents."',  optional_price = '".getRealescape($optional_price)."', meta_title = '".getRealescape($meta_title)."', meta_desc = '".getRealescape($meta_desc)."', meta_keyword = '".getRealescape($meta_keyword)."', isactive = '".$status."', userid='".$_SESSION["UserId"]."' $strph1 where ptcid = '".$edit_id."'";
			
			
			//echo $str; exit;
			$db->insert($str);
			$db->insert_log("update","".tbl_packagetestcomponents."",$edit_id,"Package Test Components updated","packagetestcomponents",$str);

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
	  $str="update ".tbl_packagetestcomponents." set isactive = '2' where ptcid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_packagetestcomponents."",$edit_id,"Package Test Components deleted","packagetestcomponents",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_packagetestcomponents." set isactive = '".$status."' where ptcid = '".$edit_id."' ";
		//echo $str;
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>