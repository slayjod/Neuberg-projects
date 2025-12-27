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
	
	
	
	break;
	
	
	case 'update':	 	
	
		
	break;
	
	case 'del':
	  $edit_id = base64_decode($Id);
	  
	  $today=date('Y-m-d H:i:s');	
	
	  $str="update ".tbl_guest_booking_payment." set IsActive = '2' where bookingid = '".$edit_id."'";
	  $db->insert_log("delete","".tbl_guest_booking_payment."",$edit_id,"Gueest Booking deleted","Gueest Booking",$str);
	  $db->insert($str); 	 
	  
	
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	
	  	 
		
	break;
}



?>