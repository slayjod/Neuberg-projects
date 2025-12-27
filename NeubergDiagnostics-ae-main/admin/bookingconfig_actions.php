<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;

if($chkstatus !=null)
$status =1;
else
$status =0;

switch($act)
{
case 'insert':

break;


case 'update':	 	
//$edit_id
$today=date("Y-m-d");	
if(!empty($booking)) {		

$strChk = "select count(bcid) from ".tbl_bookingconfig."  where booking = '$booking' and isactive != '2' and bcid != '".$edit_id."' ";
$reslt = $db->get_a_line($strChk);
if($reslt[0] == 0) {

$str = "update ".tbl_bookingconfig."  set booking = '".getRealescape($booking)."', flatcharges = '".getRealescape($flatcharges)."', noflatcharges = '".getRealescape($noflatcharges)."',soltopen='".getRealescape($soltopen)."', userid='".$_SESSION["UserId"]."',isactive='".$status."' where bcid = '".$edit_id."'";
$db->insert($str);
$lastInserId = $edit_id;


  //Artist		
for( $s = 0, $f = $inpcoua; $s <= $f; $s++ ){	
$artist = $_POST['artist'.$s];
		  if($artist != ''){
			   $astrChkk1 = "select count(pstid) from ".tbl_preferredsolt_time."  where pstid= '".$_POST['dataclienta'.$s]."'";
			   $areslts1 = $db->get_a_line($astrChkk1);
				  if($areslts1[0] == 0 && $artist != '') {
				   $inaward1 = $db->insert("insert into ".tbl_preferredsolt_time."  (bcid, preferredsolt,isactive) VALUES ('".$lastInserId."', '".getRealescape($artist)."',  1)");
				  }
				  else
				  {
					  $db->insert("update ".tbl_preferredsolt_time."  set preferredsolt = '".getRealescape($artist)."' where pstid = '".$_POST['dataclienta'.$s]."'");	
				  }
		  }
  }
  
$db->insert_log("update","".tbl_bookingconfig." ",$edit_id,"Booking updated","Booking",$str);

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
//echo "update ".tbl_preferredsolt_time." set isactive = 2  where pstid = '".$id."' and bcid = '".$residencyid."'";
//exit;
$db->insert("update ".tbl_preferredsolt_time." set isactive = 2  where pstid = '".$id."' and bcid = '".$residencyid."'");
$db->insert_log("artist","".tbl_preferredsolt_time." ",$residencyid,"Preferred Slot Timing delete","delete",$str);	
echo json_encode(array("rslt"=>"5")); //deletion 

break;	


}
?>