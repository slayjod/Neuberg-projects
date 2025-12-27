<?php
/*
extract($_REQUEST);
include ('session.php');
include "common/dpselect-functions.php";
include 'includes/common-function2.php';
*/

extract($_REQUEST);
$act=$action;
include ('session.php');
include "common/dpselect-functions.php";
//include 'includes/common-function2.php';

switch($act)
{	
	case 'country_state':
	
	    $list = "select * from ".tbl_state." where cid=$country and isactive = '1' order by sid";
		
	
        $res =$db->get_rsltset($list);
		
		 $get_contrycode = "select dialcode from ".tbl_country." where  isactive = '1' and cid=$country";
		
		
		
		     $contry_code =$db->get_a_line($get_contrycode);
		 
		 
	    $rslt_html="<option value=''> Select </option>";
        foreach($res as $each){
        $rslt_html .="<option value=".$each['sid']." >" .addslashes($each['statename'])." </option>";
        }
	    echo json_encode(array("rslt"=>$rslt_html,"contry_code"=>$contry_code['dialcode'])); //status update success
	 break;	
	
	
	case 'state_city':
	    /*$cond_cityid;
       if($_SESSION["ciid"]!=0){
		$cond_cityid = " and ciid = '".$_SESSION["ciid"]."' ";
	   } */
	   
	    
	   
	   $list = "select * from ".tbl_city." where sid=$val and isactive = '1' order by ciid";
       $res =$db->get_rsltset($list);
	   
	  
	   
	   $rslt_html="<option value=''> Select </option>";
       foreach($res as $each){
       $rslt_html .="<option value=".$each['ciid']." >" .addslashes($each['cityname'])." </option>";
	   }
	   echo json_encode(array("rslt"=>$rslt_html)); //status update success
	break;	
	
	case 'city_area':
	    
	   $list = "select * from ".tbl_areapost." where ciid=$val and isactive = '1' order by apid";
       $res =$db->get_rsltset($list);
	   
	    // $get_Telecode = "select telecode from ".tbl_city." where sid=$val";
		  $get_Telecode = "select telecode from ".tbl_city." where ciid=$val  and isactive = '1'";
		 
		 /*
		 echo $get_Telecode;
		 exit;*/
		
		     $tele_code =$db->get_a_line($get_Telecode);
			 
	   $rslt_html="<option value=''> Select </option>";
       foreach($res as $each){
       $rslt_html .="<option value=".$each['apid']." >" .addslashes($each['areaname'])." </option>";
	   }
	//   echo json_encode(array("rslt"=>$rslt_html)); //status update success
	   
	     echo json_encode(array("rslt"=>$rslt_html,"tele_code"=>$tele_code['telecode'])); //status update success
	break;	
	
	
 	case 'get_holiday_list':
		$rslt_data=array();
		
		if(isset($start_date) && isset($end_date) && !empty($start_date) && !empty($end_date)){
			$rslt = $db->get_rsltset("SELECT *, DATE_FORMAT(start_date,'%Y-%m-%d') AS disp_start_date, DATE_FORMAT(end_date,'%Y-%m-%d') AS disp_end_date , (case when leaveinfo='1' then 'Yes' else 'No' end) as leaveinfo , (case when bookinginfo='1' then 'Yes' else 'No' end) as booking FROM ".tbl_holidaysetup." WHERE  1=1 and  DATE(start_date) >= '".$start_date."'  and  DATE(end_date) <= '".$end_date."'");
			
			
			
		
			
			
			
			if(!empty($rslt)){
				foreach($rslt as $rslt_S){
					 $StrQryList="SELECT GROUP_CONCAT(cityname) as city FROM ".tbl_city."  where ciid in(".$rslt_S['center'].")  ORDER BY cityname asc";
					 $test1 = $db->get_a_line($StrQryList);
					 $description ='<div class="">Center : '.$test1['city'].' <br/>
					 Booking : '.$rslt_S['booking'].' <br/>
					 Leave : '.$rslt_S['leaveinfo'].' 
					 </div>';
					 
					$rslt_data[] = array( "e_title" => $rslt_S['holiday_title'], "e_center" => $description,  "e_startdate" => $rslt_S['disp_start_date'], "e_enddate" => $rslt_S['disp_end_date'], "e_id" => $rslt_S['holiday_setup_id']);
					
				}
			}
		}			
	
		//print_r($rslt_data);
		//die();
		
		echo json_encode(array("rslt"=>$rslt_data)); //success
	break;
	
	
	case 'save_holiday_setup':	
	  
		

		
	/*		
		if($e_chkBooking !=null)
	$booking =1;
else
	$booking =0;
	
	if($e_chkLeave!=null)
	$leave =1;
else
	$leave =0;
		*/
		
		  $str="insert into ".tbl_holidaysetup."(holiday_title, center, start_date, end_date, leaveinfo, bookinginfo, IsActive, UserId, createddate)values('".$e_title."', '".$e_center."', '".$e_start_date."', '".$e_end_date."','".$e_chkLeave."', '".$e_chkBooking."', '1','".$_SESSION["UserId"]."',Now())";		
		
		 
		$rslt = $db->insert($str);	
		
		
	
		echo json_encode(array("rslt"=>"1")); //success	
	break;
	
	case 'delete_holiday_setup':	
		$str="delete from ".tbl_holidaysetup." where holiday_setup_id='".$e_id."' ";
		$db->insert($str); 	 
	
		echo json_encode(array("rslt"=>"1")); //success	
	break;
	
	case 'update_holiday_setup_fordrop':	
	    $str="update ".tbl_holidaysetup." set start_date='".$e_start_date."', end_date='".$e_end_date."', UserId='".$_SESSION["UserId"]."' where holiday_setup_id='".$e_id."' ";			
		$rslt = $db->insert($str);	
	
		echo json_encode(array("rslt"=>"1")); //success	
	break;
	
	
	
		case 'get_testComponents':
	
	    $list = "select tmid AS Id, testtitle AS Name from ".tbl_testmanagement." where isactive = '1'  and ciid =$location order by tmid asc";
        $res =$db->get_rsltset($list);
		$rslt_html="";
		 
	    //$rslt_html="<option value=''> Select </option>";
        foreach($res as $each){
        $rslt_html .="<option value=".$each['Id']." >" .utf8_encode($each['Name'])." </option>";
        }
	    echo json_encode(array("rslt"=>$rslt_html)); //status update success
	 break;	
	 
	 
	 case 'orderstatus':
	 
		$update=$db->query("update ".tbl_booking." set bookingstatus=".$_REQUEST['orderstatus']." where bookingid=".$_REQUEST['orderid']);
		
		
 	 //   $getinfo=$db->get_a_line("select billing_mobile,billing_email,billing_fname,order_ref_id from  ".tbl_order."  where orderID=".$_REQUEST['orderid']);
	 
			
		
	break;
	
	case 'booking_payment_status':
	 		//print_r($_POST); exit;
			$str = "update ".tbl_bookingpayments_info." set payment_status='".$payment_status."' ,UserId='".$_SESSION["UserId"]."' where cid='".$cid."'"; 
			$db->insert($str);
			$db->insert_log("update","".tbl_bookingpayments_info."",$cid,"Booking Payment Status  updated","Booking Payment",$str);
			echo json_encode(array("rslt"=>"2"));

	break;
	
	case 'getPaymentTransactionDetails':
	 		//print_r($_POST); exit;
			$list = "select payment_transaction from ".tbl_bookingpayments_info." where isactive = '1'  and cid ='".$cid."'";
        	$res =$db->get_row($list);
			$rslt_html="";
			$rslt_html .=$res->payment_transaction;
			echo json_encode(array("rslt"=>"1","rslt_html"=>$rslt_html)); //status update success
			/*$str = "update ".tbl_bookingpayments_info." set payment_status='".$payment_status."' ,UserId='".$_SESSION["UserId"]."' where cid='".$cid."'"; 
			$db->insert($str);
			$db->insert_log("update","".tbl_bookingpayments_info."",$cid,"Booking Payment Status  updated","Booking Payment",$str);
			echo json_encode(array("rslt"=>"2"));*/

	break;
	
	case 'getPaymentTransactionDetailsBooking':
	 		//print_r($_POST); exit;
			$list = "select payment_transaction from ".tbl_booking_payment." where bookingid ='".$cid."'";
        	$res =$db->get_row($list);
			$rslt_html="";
			$rslt_html .=$res->payment_transaction;
			echo json_encode(array("rslt"=>"1","rslt_html"=>$rslt_html)); //status update success
			/*$str = "update ".tbl_bookingpayments_info." set payment_status='".$payment_status."' ,UserId='".$_SESSION["UserId"]."' where cid='".$cid."'"; 
			$db->insert($str);
			$db->insert_log("update","".tbl_bookingpayments_info."",$cid,"Booking Payment Status  updated","Booking Payment",$str);
			echo json_encode(array("rslt"=>"2"));*/

	break;
	
	
	case 'getPaymentTransactionDetailsGuestBooking':
	 		//print_r($_POST); exit;
			$list = "select payment_transaction from ".tbl_guest_booking_payment." where  bookingid ='".$cid."'";
        	$res =$db->get_row($list);
			$rslt_html="";
			$rslt_html .=$res->payment_transaction;
			echo json_encode(array("rslt"=>"1","rslt_html"=>$rslt_html)); //status update success
			/*$str = "update ".tbl_bookingpayments_info." set payment_status='".$payment_status."' ,UserId='".$_SESSION["UserId"]."' where cid='".$cid."'"; 
			$db->insert($str);
			$db->insert_log("update","".tbl_bookingpayments_info."",$cid,"Booking Payment Status  updated","Booking Payment",$str);
			echo json_encode(array("rslt"=>"2"));*/

	break;
	
	case 'getPaymentTransactionModalShowHomeVisit':
	 		//print_r($_POST); exit;
			$list = "select payment_transaction from ".tbl_home_visit_payment." where  bookingid ='".$cid."'";
        	$res =$db->get_row($list);
			$rslt_html="";
			$rslt_html .=$res->payment_transaction;
			echo json_encode(array("rslt"=>"1","rslt_html"=>$rslt_html)); //status update success
			/*$str = "update ".tbl_bookingpayments_info." set payment_status='".$payment_status."' ,UserId='".$_SESSION["UserId"]."' where cid='".$cid."'"; 
			$db->insert($str);
			$db->insert_log("update","".tbl_bookingpayments_info."",$cid,"Booking Payment Status  updated","Booking Payment",$str);
			echo json_encode(array("rslt"=>"2"));*/

	break;
	
	
	
}



?>