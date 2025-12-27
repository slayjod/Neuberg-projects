<?php
require_once 'PHPMailerAutoload.php';
header("Cache-Control: no-cache, must-revalidate");
include 'Crypto.php'; 

error_reporting(0);
if($_SERVER['HTTP_HOST']=="192.168.0.60"){
 define('CAADMIN_DIR',realpath('../../neuberg/website/'));
 }
else{
 define('CAADMIN_DIR',realpath(''));
 }

 function get_data($url)
{
  $ch = curl_init();
  $timeout = 5;
  curl_setopt($ch,CURLOPT_URL,$url);
  curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
  curl_setopt($ch,CURLOPT_CONNECTTIMEOUT,$timeout);
  $data = curl_exec($ch);
  curl_close($ch);
  return $data;
}
 
 

function sendSMS($to,$message)
{
	/*$rrest= "http://ntransapi.alertsindia.in/Desk2web/SendSMS.aspx?UserName=ehrlabsms&password=AJRj6kEDw&MobileNo=".$to."&SenderID=EHRLAB&CDMAHeader=EHRLAB&Message=".$message."&isFlash=False";
	echo $rrest;
	exit;*/
	
	//old Sms Group
/*	 $api_url = "http://ntransapi.alertsindia.in/Desk2web/SendSMS.aspx?".
        http_build_query(array(
			'UserName' => 'ehrlabsms',
            'password'  => 'AJRj6kEDw',
       		'MobileNo'  => $to,
			'SenderID'    => 'EHRLAB',
			'CDMAHeader'    => 'EHRLAB',
            'message'  =>$message,
			'isFlash'    => 'False'
			));
			*/
			$api_url = "http://transapi.alertsindia.com/Desk2web/sendsms.aspx?".
        http_build_query(array(
			'UserName' => 'ehrlabsms',
            'password'  => 'AJRj6kEDw',
       		'MobileNo'  => $to,
			'SenderID'    => 'NEULAB',
			'CDMAHeader'    => 'NEULAB',
            'message'  =>$message,
			'isFlash'    => 'False'
			));
			
	$response = get_data($api_url);
	
			//echo $api_url;
		//	exit;
			//'messageid' => time(),
			//echo  file_get_contents($api_url);
		//	echo $api_url;
			//$response = file_get_contents($api_url);	
    //$response = file_get_contents($api_url, false, stream_context_create($arrContextOptions));	
//	echo $response;
//	exit;
}



function paymentRedirectDynamicHomeVisitPayment($db,$orderid)
{
	
	/*echo "SELECT b.*,b.city_id as city,ct.cityname,ct.merchant_id,ct.working_key,ct.access_code,ct.currency,ct.language,ct.redirecturl FROM ".tbl_guest_booking." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$orderid."' "; 
	exit;*/
	
	$order_details=$db->get_a_line("SELECT b.*,b.city_id as city,ct.cityname,ct.merchant_id,ct.working_key,ct.access_code,ct.currency,ct.language,ct.redirecturl FROM ".tbl_home_visit_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$orderid."'");
	
	/*echo "SELECT b.*,b.city_id as city,ct.cityname,ct.merchant_id,ct.working_key,ct.access_code,ct.currency,ct.language,ct.redirecturl FROM ".tbl_guest_booking_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$orderid."'";
	exit;
	*/
	
	

	$merchant_id=$order_details['merchant_id'];  // Merchant id(also User_Id) 
$amount=round($order_details['total_amount']);

$currency =$order_details['currency'];
$language=$order_details['language'];


$url=BASE_URL."homevisit_booking_details";


 
$billing_cust_name=$order_details['fname'].' '.$order_details['lname'];
$billing_cust_address='';
$billing_cust_country='';
$billing_cust_state='';
$billing_city='';
$billing_zip='';
$billing_cust_tel=$order_details['phone'];
$billing_cust_email=$order_details['email'];
$delivery_cust_name=$order_details['fname'].' '.$order_details['lname'];
$delivery_cust_address='';
$delivery_cust_country='';
$delivery_cust_state='';
$delivery_city='';
$delivery_zip='';
$delivery_cust_tel=$order_details['phone'];
$delivery_cust_notes='';


$merchant_param1='';
$merchant_param2='';
$merchant_param3='';
$merchant_param4='';
$merchant_param5='';


$today = date("Y-m-d h:i:s");


	$working_key=$order_details['working_key'];//Shared by CCAVENUES
	$access_code=$order_details['access_code'];//Shared by CCAVENUES

	$merchant_data='';
	$merchant_data='tid='.$tid.'&merchant_id='.$merchant_id.'&order_id='.$orderid.'&amount='.$amount.'&currency='.$currency.'&redirect_url='.$url.'&cancel_url='.$url.'&language='.$language.'&billing_name='.$billing_cust_name.'&billing_address='.$billing_cust_address.'&billing_city='.$billing_city.'&billing_state='.$billing_cust_state.'&billing_zip='.$billing_zip.'&billing_country='.$billing_cust_country.'&billing_tel='.$billing_cust_tel.'&billing_email='.$billing_cust_email.'&delivery_name='.$delivery_cust_name.'&delivery_address='.$delivery_cust_address.'&delivery_city='.$delivery_city.'&delivery_state='.$delivery_cust_state.'&delivery_zip='.$delivery_zip.'&delivery_country='.$delivery_cust_country.'&delivery_tel='.$delivery_cust_tel.'&merchant_param1='.$merchant_param1.'&merchant_param2='.$merchant_param2.'&merchant_param3='.$merchant_param3.'&merchant_param4='.$merchant_param4.'.&merchant_param5='.$merchant_param5.'&promo_code=&customer_identifier=&';
	//print_r($merchant_data); exit;
	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.

$data_details = "<input type=hidden name=encRequest value=$encrypted_data><input type=hidden name=access_code value=$access_code>";

 echo json_encode(array("rslt"=>1,'data_details'=>$data_details));	
 
 //echo $data_details;	
 exit;


}

function paymentRedirectDynamicGuestBooking($db,$orderid)
{
	
	/*echo "SELECT b.*,b.city_id as city,ct.cityname,ct.merchant_id,ct.working_key,ct.access_code,ct.currency,ct.language,ct.redirecturl FROM ".tbl_guest_booking." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$orderid."' "; 
	exit;*/
	
	$order_details=$db->get_a_line("SELECT b.*,b.city_id as city,ct.cityname,ct.merchant_id,ct.working_key,ct.access_code,ct.currency,ct.language,ct.redirecturl FROM ".tbl_guest_booking_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$orderid."'");
	
	/*echo "SELECT b.*,b.city_id as city,ct.cityname,ct.merchant_id,ct.working_key,ct.access_code,ct.currency,ct.language,ct.redirecturl FROM ".tbl_guest_booking_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$orderid."'";
	exit;
	*/
	
	

	$merchant_id=$order_details['merchant_id'];  // Merchant id(also User_Id) 
$amount=round($order_details['total_amount']);

$currency =$order_details['currency'];
$language=$order_details['language'];


$url=BASE_URL."guest_booking_details";


 
$billing_cust_name=$order_details['fname'].' '.$order_details['lname'];
$billing_cust_address='';
$billing_cust_country='';
$billing_cust_state='';
$billing_city='';
$billing_zip='';
$billing_cust_tel=$order_details['phone'];
$billing_cust_email=$order_details['email'];
$delivery_cust_name=$order_details['fname'].' '.$order_details['lname'];
$delivery_cust_address='';
$delivery_cust_country='';
$delivery_cust_state='';
$delivery_city='';
$delivery_zip='';
$delivery_cust_tel=$order_details['phone'];
$delivery_cust_notes='';


$merchant_param1='';
$merchant_param2='';
$merchant_param3='';
$merchant_param4='';
$merchant_param5='';


$today = date("Y-m-d h:i:s");


	$working_key=$order_details['working_key'];//Shared by CCAVENUES
	$access_code=$order_details['access_code'];//Shared by CCAVENUES

	$merchant_data='';
	$merchant_data='tid='.$tid.'&merchant_id='.$merchant_id.'&order_id='.$orderid.'&amount='.$amount.'&currency='.$currency.'&redirect_url='.$url.'&cancel_url='.$url.'&language='.$language.'&billing_name='.$billing_cust_name.'&billing_address='.$billing_cust_address.'&billing_city='.$billing_city.'&billing_state='.$billing_cust_state.'&billing_zip='.$billing_zip.'&billing_country='.$billing_cust_country.'&billing_tel='.$billing_cust_tel.'&billing_email='.$billing_cust_email.'&delivery_name='.$delivery_cust_name.'&delivery_address='.$delivery_cust_address.'&delivery_city='.$delivery_city.'&delivery_state='.$delivery_cust_state.'&delivery_zip='.$delivery_zip.'&delivery_country='.$delivery_cust_country.'&delivery_tel='.$delivery_cust_tel.'&merchant_param1='.$merchant_param1.'&merchant_param2='.$merchant_param2.'&merchant_param3='.$merchant_param3.'&merchant_param4='.$merchant_param4.'.&merchant_param5='.$merchant_param5.'&promo_code=&customer_identifier=&';
	//print_r($merchant_data); exit;
	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.

$data_details = "<input type=hidden name=encRequest value=$encrypted_data><input type=hidden name=access_code value=$access_code>";

 echo json_encode(array("rslt"=>1,'data_details'=>$data_details));	
 
 //echo $data_details;	
 exit;


}


function paymentRedirectDynamicBooking($db,$orderid)
{
	
	/*echo "SELECT b.*,b.city_id as city,ct.cityname,ct.merchant_id,ct.working_key,ct.access_code,ct.currency,ct.language,ct.redirecturl FROM ".tbl_guest_booking." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$orderid."' "; 
	exit;*/
	
	$order_details=$db->get_a_line("SELECT b.*,b.city_id as city,ct.cityname,ct.merchant_id,ct.working_key,ct.access_code,ct.currency,ct.language,ct.redirecturl FROM ".tbl_booking_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$orderid."' ");
	

	$merchant_id=$order_details['merchant_id'];  // Merchant id(also User_Id) 
$amount=round($order_details['total_amount']);
/*$amount='1';*/
$currency =$order_details['currency'];
$language=$order_details['language'];


$url=BASE_URL."booking_details";


 
$billing_cust_name=$order_details['fname'].' '.$order_details['lname'];
$billing_cust_address=$order_details['address'];
$billing_cust_country='';
$billing_cust_state='';
$billing_city='';
$billing_zip='';
$billing_cust_tel=$order_details['phone'];
$billing_cust_email=$order_details['email'];
$delivery_cust_name=$order_details['fname'].' '.$order_details['lname'];
$delivery_cust_address=$order_details['address'];
$delivery_cust_country='';
$delivery_cust_state='';
$delivery_city='';
$delivery_zip='';
$delivery_cust_tel=$order_details['phone'];
$delivery_cust_notes='';


$merchant_param1='';
$merchant_param2='';
$merchant_param3='';
$merchant_param4='';
$merchant_param5='';


$today = date("Y-m-d h:i:s");


	$working_key=$order_details['working_key'];//Shared by CCAVENUES
	$access_code=$order_details['access_code'];//Shared by CCAVENUES

	$merchant_data='';
	$merchant_data='tid='.$tid.'&merchant_id='.$merchant_id.'&order_id='.$orderid.'&amount='.$amount.'&currency='.$currency.'&redirect_url='.$url.'&cancel_url='.$url.'&language='.$language.'&billing_name='.$billing_cust_name.'&billing_address='.$billing_cust_address.'&billing_city='.$billing_city.'&billing_state='.$billing_cust_state.'&billing_zip='.$billing_zip.'&billing_country='.$billing_cust_country.'&billing_tel='.$billing_cust_tel.'&billing_email='.$billing_cust_email.'&delivery_name='.$delivery_cust_name.'&delivery_address='.$delivery_cust_address.'&delivery_city='.$delivery_city.'&delivery_state='.$delivery_cust_state.'&delivery_zip='.$delivery_zip.'&delivery_country='.$delivery_cust_country.'&delivery_tel='.$delivery_cust_tel.'&merchant_param1='.$merchant_param1.'&merchant_param2='.$merchant_param2.'&merchant_param3='.$merchant_param3.'&merchant_param4='.$merchant_param4.'.&merchant_param5='.$merchant_param5.'&promo_code=&customer_identifier=&';
	//print_r($merchant_data); exit;
	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.

$data_details = "<input type=hidden name=encRequest value=$encrypted_data><input type=hidden name=access_code value=$access_code>";

 echo json_encode(array("rslt"=>1,'data_details'=>$data_details));	
 
 //echo $data_details;	
 exit;


}

function paymentRedirect($amt,$para,$orderid,$tid)
{
	
	$merchant_id='211790';  // Merchant id(also User_Id) 
$amount=$amt; 
$currency ="INR";
$language="EN";


$url=BASE_URL."bookingDetails";


 
$billing_cust_name=$para['name'];
$billing_cust_address='';
$billing_cust_country='';
$billing_cust_state='';
$billing_city='';
$billing_zip='';
$billing_cust_tel=$para['phone'];
$billing_cust_email=$para['emailid'];
$delivery_cust_name=$para['name'];
$delivery_cust_address='';
$delivery_cust_country='';
$delivery_cust_state='';
$delivery_city='';
$delivery_zip='';
$delivery_cust_tel=$para['phone'];
$delivery_cust_notes='';


$merchant_param1='';
$merchant_param2='';
$merchant_param3='';
$merchant_param4='';
$merchant_param5='';


$today = date("Y-m-d h:i:s");


	$working_key='7F9D12095B922294CDD0F76172943A0C';//Shared by CCAVENUES
	$access_code='AVFF84GC03BF71FFFB';//Shared by CCAVENUES

	$merchant_data='';
	$merchant_data='tid='.$tid.'&merchant_id='.$merchant_id.'&order_id='.$orderid.'&amount='.$amount.'&currency='.$currency.'&redirect_url='.$url.'&cancel_url='.$url.'&language='.$language.'&billing_name='.$billing_cust_name.'&billing_address='.$billing_cust_address.'&billing_city='.$billing_city.'&billing_state='.$billing_cust_state.'&billing_zip='.$billing_zip.'&billing_country='.$billing_cust_country.'&billing_tel='.$billing_cust_tel.'&billing_email='.$billing_cust_email.'&delivery_name='.$delivery_cust_name.'&delivery_address='.$delivery_cust_address.'&delivery_city='.$delivery_city.'&delivery_state='.$delivery_cust_state.'&delivery_zip='.$delivery_zip.'&delivery_country='.$delivery_cust_country.'&delivery_tel='.$delivery_cust_tel.'&merchant_param1='.$merchant_param1.'&merchant_param2='.$merchant_param2.'&merchant_param3='.$merchant_param3.'&merchant_param4='.$merchant_param4.'.&merchant_param5='.$merchant_param5.'&promo_code=&customer_identifier=&';
	//print_r($merchant_data); exit;
	$encrypted_data=encrypt($merchant_data,$working_key); // Method for encrypting the data.

$data_details = "<input type=hidden name=encRequest value=$encrypted_data><input type=hidden name=access_code value=$access_code>";

 echo json_encode(array("rslt"=>9,'data_details'=>$data_details));		
 exit;


}

function ccavResponseHandler($db,$para)
{
	
	
	$workingKey='7F9D12095B922294CDD0F76172943A0C';		//Working Key should be provided here.
	$encResponse=$_POST["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);
	
	//var_dump($decryptValues);
	
	$payment_status="";
	$payment_status .= "<table cellspacing=4 cellpadding=4 class='payment_status'>";
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	
		if($i==0)	$order_id=$information[1];
		if($i==1)	$transaction_id=$information[1];
		if($i==3)	$order_status=$information[1];
		if($i==10)	$order_amount=$information[1];
		
	    		$payment_status .= '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
				
	}
	
	

//echo $order_id;
//echo $order_status;
//echo $payment_status;

		$payment_status .= "</table><br>";
		$payment_status .= "</center>";
	
	
	$usercheck_details = "SELECT * FROM ".tbl_home_sample_collection_packages_payment." where cid='".$order_id."' and payment_status=1";

    $user_event=$db->get_a_line($usercheck_details);


 // if(isset($user_event['cid'])&& ($user_event['cid'] != '')&& ($user_event['cid'] == $_SESSION['access_id']) && ($user_event['amount'] == round($order_amount)) && ($user_event['tid'] == trim($transaction_id)) ){
	  if(isset($user_event['cid'])&& ($user_event['cid'] != '')&& ($user_event['cid'] == $_SESSION['access_id']) && ($user_event['amount'] == round($order_amount)) ) {
	if($order_status==="Success")
	{
		$order_db_leveel=1;
		$msg ="Your Payment Mode has been charged and your transaction is successful.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_home_sample_collection_packages_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=2 WHERE `cid` ='".$user_event['cid']."' ";
		
		
		
	}
	else if($order_status==="Aborted")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction has been  Aborted.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_home_sample_collection_packages_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=4 WHERE `cid` ='".$user_event['cid']."' ";
		
		
	
	}
	else if($order_status==="Failure")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction  has been declined.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
		$inst="UPDATE ".tbl_home_sample_collection_packages_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=5 WHERE `cid` ='".$user_event['cid']."' ";
		
		
	
	}
	else
	{
			
			$order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
				$inst="";
	//	echo "<br>Security Error. Illegal access detected";
	
	}
	
	//echo $ins;
	
	if($inst!=""){
	$db->insert($inst);
		if($user_event['mail_sent']=='0' && $order_status==="Success")
		send_mailTransactionDetails($db,$user_event['cid'],$msg,$transaction_id,$order_status);
		//echo json_encode(array("rslt"=>'29',"rslt_order_id"=>base64_encode($user_event['cid']),"transaction_id"=>base64_encode($transaction_id),"order_status"=>base64_encode($order_status)));
	}
	
  }else{
	  
	  $order_status==="Security Error. Illegal access detected";
	  $order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
	  
	  }
	  
	  unset($_SESSION['access_id']);
	
 //exit;
  //failed
  $results=array("order_id"=>$order_id,"transaction_id"=>$transaction_id,"order_status"=>$order_status,"order_db_leveel"=>$order_db_leveel,"msg"=>$msg);
  return $results;
 
}

function ccavResponseHandlerForHomeVisitPayment($db,$para)
{
	  
	$location_details=$db->get_a_line("select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'");
	
	$workingKey=$location_details['working_key'];		//Working Key should be provided here.
	$encResponse=$_POST["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);
	
	/*var_dump($decryptValues);
	exit;*/
	
	
	
	
	$payment_status="";
	$payment_status .= "<table cellspacing=4 cellpadding=4 class='payment_status'>";
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	
		if($i==0)	$order_id=$information[1];
		if($i==1)	$transaction_id=$information[1];
		if($i==3)	$order_status=$information[1];
		if($i==10)	$order_amount=$information[1];
		
	    		$payment_status .= '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
				
	}


if($order_id==''){
		header('Location:'.BASE_URL);
	}
/*
echo $order_id;
echo $order_status;
echo $payment_status;

exit;*/
		$payment_status .= "</table><br>";
		$payment_status .= "</center>";
	
	
	$usercheck_details = "SELECT * FROM ".tbl_home_visit_payment." where bookingid='".$order_id."' and payment_status=1";

    $user_event=$db->get_a_line($usercheck_details);


 // if(isset($user_event['cid'])&& ($user_event['cid'] != '')&& ($user_event['cid'] == $_SESSION['access_id']) && ($user_event['amount'] == round($order_amount)) && ($user_event['tid'] == trim($transaction_id)) ){
	  if(isset($user_event['bookingid'])&& ($user_event['bookingid'] != '')&& ($user_event['bookingid'] == $_SESSION['access_id']) && ($user_event['total_amount'] == round($order_amount)) ) {
	if($order_status==="Success")
	{
		$order_db_leveel=1;
		$msg ="Your Payment Mode has been charged and your transaction is successful.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_home_visit_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=2 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
		
	}
	else if($order_status==="Aborted")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction has been  Aborted.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_home_visit_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=4 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
	
	}
	else if($order_status==="Failure")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction  has been declined.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
		$inst="UPDATE ".tbl_home_visit_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=5 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
	
	}
	else
	{
			
			$order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
				$inst="";
	//	echo "<br>Security Error. Illegal access detected";
	
	}
	
	//echo $ins;
	
	if($inst!=""){
	$db->insert($inst);
		if($user_event['mail_sent']=='0' && $order_status==="Success"){
			sendSMS($user_event['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
		sendHomeVisitPaymentemail($db,$user_event['bookingid']);
		
$inst_email="UPDATE ".tbl_home_visit_payment." SET `mail_sent` = '1' WHERE `bookingid` ='".$user_event['bookingid']."' ";
		}else{
			$inst_email="UPDATE ".tbl_home_visit_payment." SET `mail_sent` = '2' WHERE `bookingid` ='".$user_event['bookingid']."' ";
		}
		$db->insert($inst_email);
		//send_mailGuestOrderTransactionDetails($db,$user_event['bookingid'],$msg,$transaction_id,$order_status);
		//echo json_encode(array("rslt"=>'29',"rslt_order_id"=>base64_encode($user_event['cid']),"transaction_id"=>base64_encode($transaction_id),"order_status"=>base64_encode($order_status)));
	}
	
  }else{
	  header('Location:'.BASE_URL);
	 /* 
	  $order_status==="Security Error. Illegal access detected";
	  $order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  */
	  
	  }
	  
	  //Check app entry 
	  
	  if($_SESSION['apptrack']=='1'){
			$mobile_app=1;
			}
		
		else{
			
				$mobile_app=0;
				}
				 //Check app end 
				
	  unset($_SESSION['access_id']);
	    unset($_POST["encResp"]);
		
		
		unset($_SESSION['apptrack']);
	
 //exit;
  //failed
  $results=array("order_id"=>$order_id,"transaction_id"=>$transaction_id,"order_status"=>$order_status,"order_db_leveel"=>$order_db_leveel,"msg"=>$msg,"mobile_app"=>$mobile_app);
  return $results;
 
}

function ccavResponseHandlerForGuestBooking($db,$para)
{
	  
	$location_details=$db->get_a_line("select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'");
	
	$workingKey=$location_details['working_key'];		//Working Key should be provided here.
	$encResponse=$_POST["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);
	
	/*var_dump($decryptValues);
	exit;*/
	
	
	
	
	$payment_status="";
	$payment_status .= "<table cellspacing=4 cellpadding=4 class='payment_status'>";
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	
		if($i==0)	$order_id=$information[1];
		if($i==1)	$transaction_id=$information[1];
		if($i==3)	$order_status=$information[1];
		if($i==10)	$order_amount=$information[1];
		
	    		$payment_status .= '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
				
	}


if($order_id==''){
		header('Location:'.BASE_URL);
	}
/*
echo $order_id;
echo $order_status;
echo $payment_status;

exit;*/
		$payment_status .= "</table><br>";
		$payment_status .= "</center>";
	
	
	$usercheck_details = "SELECT * FROM ".tbl_guest_booking_payment." where bookingid='".$order_id."' and payment_status=1";

    $user_event=$db->get_a_line($usercheck_details);


 // if(isset($user_event['cid'])&& ($user_event['cid'] != '')&& ($user_event['cid'] == $_SESSION['access_id']) && ($user_event['amount'] == round($order_amount)) && ($user_event['tid'] == trim($transaction_id)) ){
	  if(isset($user_event['bookingid'])&& ($user_event['bookingid'] != '')&& ($user_event['bookingid'] == $_SESSION['access_id']) && ($user_event['total_amount'] == round($order_amount)) ) {
	if($order_status==="Success")
	{
		$order_db_leveel=1;
		$msg ="Your Payment Mode has been charged and your transaction is successful.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_guest_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=2 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
		
	}
	else if($order_status==="Aborted")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction has been  Aborted.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_guest_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=4 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
	
	}
	else if($order_status==="Failure")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction  has been declined.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
		$inst="UPDATE ".tbl_guest_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=5 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
	
	}
	else
	{
			
			$order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
				$inst="";
	//	echo "<br>Security Error. Illegal access detected";
	
	}
	
	//echo $ins;
	
	if($inst!=""){
	$db->insert($inst);
		if($user_event['mail_sent']=='0' && $order_status==="Success"){
			sendSMS($user_event['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
		sendGuestBookingemail($db,$user_event['bookingid']);
		
$inst_email="UPDATE ".tbl_guest_booking_payment." SET `mail_sent` = '1' WHERE `bookingid` ='".$user_event['bookingid']."' ";
		}else{
			$inst_email="UPDATE ".tbl_guest_booking_payment." SET `mail_sent` = '2' WHERE `bookingid` ='".$user_event['bookingid']."' ";
		}
		$db->insert($inst_email);
		//send_mailGuestOrderTransactionDetails($db,$user_event['bookingid'],$msg,$transaction_id,$order_status);
		//echo json_encode(array("rslt"=>'29',"rslt_order_id"=>base64_encode($user_event['cid']),"transaction_id"=>base64_encode($transaction_id),"order_status"=>base64_encode($order_status)));
	}
	
  }else{
	  header('Location:'.BASE_URL);
	 /* 
	  $order_status==="Security Error. Illegal access detected";
	  $order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  */
	  
	  }
	  
	  unset($_SESSION['access_id']);
	    unset($_POST["encResp"]);
	
 //exit;
  //failed
  $results=array("order_id"=>$order_id,"transaction_id"=>$transaction_id,"order_status"=>$order_status,"order_db_leveel"=>$order_db_leveel,"msg"=>$msg);
  return $results;
 
}


function ccavResponseHandlerForBooking($db,$para)
{
	  
	$location_details=$db->get_a_line("select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'");
	
	$workingKey=$location_details['working_key'];		//Working Key should be provided here.
	$encResponse=$_POST["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);
	
	/*echo $encResponse;
	echo 'Thulasriam';
	var_dump($decryptValues);
	exit;*/
	
	/*var_dump($decryptValues);
	exit;*/
	
	$payment_status="";
	$payment_status .= "<table cellspacing=4 cellpadding=4 class='payment_status'>";
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	
		if($i==0)	$order_id=$information[1];
		if($i==1)	$transaction_id=$information[1];
		if($i==3)	$order_status=$information[1];
		if($i==10)	$order_amount=$information[1];
		
	    		$payment_status .= '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
				
	}
	
	
	if($order_id==''){
		header('Location:'.BASE_URL);
	}

/*
echo $order_id;
echo $order_status;
echo $payment_status;

exit;*/
		$payment_status .= "</table><br>";
		$payment_status .= "</center>";
	
	
	$usercheck_details = "SELECT * FROM ".tbl_booking_payment." where bookingid='".$order_id."' and payment_status=1";
	
	/*echo $usercheck_details ;
	echo $user_event['bookingid'];
	echo $_SESSION['access_id'];
	exit;*/

    $user_event=$db->get_a_line($usercheck_details);


 // if(isset($user_event['cid'])&& ($user_event['cid'] != '')&& ($user_event['cid'] == $_SESSION['access_id']) && ($user_event['amount'] == round($order_amount)) && ($user_event['tid'] == trim($transaction_id)) ){
	  if(isset($user_event['bookingid'])&& ($user_event['bookingid'] != '')&& ($user_event['bookingid'] == $_SESSION['access_id']) && ($user_event['total_amount'] == round($order_amount)) ) {
	if($order_status==="Success")
	{
		$order_db_leveel=1;
		$msg ="Your Payment Mode has been charged and your transaction is successful.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=2 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
		
	}
	else if($order_status==="Aborted")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction has been  Aborted.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=4 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
	
	}
	else if($order_status==="Failure")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction  has been declined.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
		$inst="UPDATE ".tbl_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=5 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
	
	}
	else
	{
			
			$order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
				$inst="";
	//	echo "<br>Security Error. Illegal access detected";
	
	}
	
	//echo $ins;
	
	if($inst!=""){
	$db->insert($inst);
		if($user_event['mail_sent']=='0' && $order_status==="Success"){
		sendSMS($user_event['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
		sendBookingemail($db,$user_event['bookingid']);
		$inst_email="UPDATE ".tbl_booking_payment." SET `mail_sent` = '1' WHERE `bookingid` ='".$user_event['bookingid']."' ";
		}else{
			$inst_email="UPDATE ".tbl_booking_payment." SET `mail_sent` = '2' WHERE `bookingid` ='".$user_event['bookingid']."' ";
		}
		$db->insert($inst_email);
		//send_mailGuestOrderTransactionDetails($db,$user_event['bookingid'],$msg,$transaction_id,$order_status);
		//echo json_encode(array("rslt"=>'29',"rslt_order_id"=>base64_encode($user_event['cid']),"transaction_id"=>base64_encode($transaction_id),"order_status"=>base64_encode($order_status)));
	}
	
  }else{
	  
	  header('Location:'.BASE_URL);
	/*  
	  $order_status==="Security Error. Illegal access detected";
	  $order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>"; */ 
		 
		
	  
	  }
	  
	  unset($_SESSION['access_id']);
	  unset($_POST["encResp"]);
	  
	
 //exit;
  //failed
  $results=array("order_id"=>$order_id,"transaction_id"=>$transaction_id,"order_status"=>$order_status,"order_db_leveel"=>$order_db_leveel,"msg"=>$msg);
  return $results;
 
}

// Mobile Booking Payment
function ccavResponseHandlerForBookingMobilePayment($db,$para)
{
	  
	//$location_details=$db->get_a_line("select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'");
	
	//$workingKey=$location_details['working_key'];		//Working Key should be provided here.
	
	$workingKey='7F9D12095B922294CDD0F76172943A0C';		//Working Key should be provided here.
	
	$encResponse=$_POST["encResp"];			//This is the response sent by the CCAvenue Server
	$rcvdString=decrypt($encResponse,$workingKey);		//Crypto Decryption used as per the specified working key.
	$order_status="";
	$decryptValues=explode('&', $rcvdString);
	$dataSize=sizeof($decryptValues);
	
	/*echo $encResponse;
	echo 'Thulasriam';
	var_dump($decryptValues);
	exit;*/
	
	/*var_dump($decryptValues);
	exit;*/
	
	$payment_status="";
	$payment_status .= "<table cellspacing=4 cellpadding=4 class='payment_status'>";
	for($i = 0; $i < $dataSize; $i++) 
	{
		$information=explode('=',$decryptValues[$i]);
	
		if($i==0)	$order_id=$information[1];
		if($i==1)	$transaction_id=$information[1];
		if($i==3)	$order_status=$information[1];
		if($i==10)	$order_amount=$information[1];
		
	    		$payment_status .= '<tr><td>'.$information[0].'</td><td>'.$information[1].'</td></tr>';
				
	}
	
	
	if($order_id==''){
		header('Location:'.BASE_URL);
	}

/*
echo $order_id;
echo $order_status;
echo $payment_status;

exit;*/
		$payment_status .= "</table><br>";
		$payment_status .= "</center>";
	
	
	$usercheck_details = "SELECT * FROM ".tbl_booking_payment." where bookingid='".$order_id."' and payment_status=1";
	
	/*echo $usercheck_details ;
	echo $user_event['bookingid'];
	echo $_SESSION['access_id'];
	exit;*/

    $user_event=$db->get_a_line($usercheck_details);


 // if(isset($user_event['cid'])&& ($user_event['cid'] != '')&& ($user_event['cid'] == $_SESSION['access_id']) && ($user_event['amount'] == round($order_amount)) && ($user_event['tid'] == trim($transaction_id)) ){
	 // if(isset($user_event['bookingid'])&& ($user_event['bookingid'] != '')&& ($user_event['bookingid'] == $_SESSION['access_id']) && ($user_event['total_amount'] == round($order_amount)) ) {
		   if(isset($user_event['bookingid'])&& ($user_event['bookingid'] != '')&&  ($user_event['total_amount'] == round($order_amount)) ) {
	
	if($order_status==="Success")
	{
		$order_db_leveel=1;
		$msg ="Your Payment Mode has been charged and your transaction is successful.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=2 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
		
	}
	else if($order_status==="Aborted")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction has been  Aborted.
		<br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";
		$inst="UPDATE ".tbl_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=4 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
	
	}
	else if($order_status==="Failure")
	{
		$order_db_leveel=0;
		$msg ="However,the transaction  has been declined.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
		$inst="UPDATE ".tbl_booking_payment." SET `payment_transaction` = '".addslashes($payment_status)."', `payment_status`=5 WHERE `bookingid` ='".$user_event['bookingid']."' ";
		
		
	
	}
	else
	{
			
			$order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>";  
				$inst="";
	//	echo "<br>Security Error. Illegal access detected";
	
	}
	
	//echo $ins;
	
	if($inst!=""){
	$db->insert($inst);
		if($user_event['mail_sent']=='0' && $order_status==="Success"){
		sendSMS($user_event['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
		sendBookingemail($db,$user_event['bookingid']);
		$inst_email="UPDATE ".tbl_booking_payment." SET `mail_sent` = '1' WHERE `bookingid` ='".$user_event['bookingid']."' ";
		}else{
			$inst_email="UPDATE ".tbl_booking_payment." SET `mail_sent` = '2' WHERE `bookingid` ='".$user_event['bookingid']."' ";
		}
		$db->insert($inst_email);
		//send_mailGuestOrderTransactionDetails($db,$user_event['bookingid'],$msg,$transaction_id,$order_status);
		//echo json_encode(array("rslt"=>'29',"rslt_order_id"=>base64_encode($user_event['cid']),"transaction_id"=>base64_encode($transaction_id),"order_status"=>base64_encode($order_status)));
	}
	
  }else{
	  
	  header('Location:'.BASE_URL);
	/*  
	  $order_status==="Security Error. Illegal access detected";
	  $order_db_leveel=0;
			$msg ="Security Error. Illegal access detected.
		 <br/><strong> <Span>Your Reference ID : ".$order_id."</Span></strong>"; */ 
		 
		
	  
	  }
	  
	//  unset($_SESSION['access_id']);
	  unset($_POST["encResp"]);
	  
	
 //exit;
  //failed
  $results=array("order_id"=>$order_id,"transaction_id"=>$transaction_id,"order_status"=>$order_status,"order_db_leveel"=>$order_db_leveel,"msg"=>$msg,"location_id"=>$user_event['city_id']);
  return $results;
 
}
// Mobile Booking Payment End

function send_mailTransactionDetails($db,$cid,$mlsubject,$transaction_id,$order_status)

{
	if($mlsubject!=''){
		$usercheck_details = "SELECT * FROM ".tbl_home_sample_collection_packages_payment." where cid='".$cid."'";
		$user_event=$db->get_a_line($usercheck_details);
		
		
		$get_location_deta = "SELECT * FROM ".tbl_city." where isactive=1 and  cid='".$cid."'";
		$city_details=$db->get_a_line($get_location_deta);
		
		
		//print_r($user_event); exit;
		$bdymsg='<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:bold; line-height:normal; color:#000;"> Dear	 <span style=" color:#ce5c28;">'.$user_event['name'].'</span></td>
                                                  </tr>
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">
                                                    
													<p><span style="font-family:verdana,geneva,sans-serif;"><span style="font-size:12px;"><span style="line-height: 1.6em;">Greetings from minervadiagnostics.com!</span></span></span></p><p><span style="font-family:verdana,geneva,sans-serif;"><span style="font-size:12px;">Thank you for choosing Neuberg Diagnostics (Middle East) as your preferred healthcare partner.  <br/>Your booking details are as below:</span></span></p></td>
                                                  </tr>
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$user_event['name'].'</td>
                                                          </tr>   
														  
														  <tr>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Phone</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$user_event['phone'].'</td>
													      </tr>
														  <tr>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Email</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$user_event['emailid'].'</td>
													      </tr>
														  <tr>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Location</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$user_event['city'].'</td>
													      </tr>
														  <tr>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$user_event['package'].'</td>
													      </tr>
														  <tr>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Booked on</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$user_event['createddate'].'</td>
													      </tr>
														  <tr>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Amount</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$user_event['amount'].'</td>
													      </tr>
														  <tr>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Transaction Id</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
														    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$transaction_id.'</td>
													      </tr>
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Booking NO                                                            </td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$user_event['cid'].'</td>
                                                          </tr>  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Transaction Status                                                            </td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order_status.'</td>
                                                          </tr>   
														  
													    </tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>';
  
  
  	//FOr BCC with City mapped Emails 
	$bcc_list=BCCEMAIL;
	
	if($city_details['aemailid']!=''){
		$bcc_list.=','.$city_details['aemailid'];
		}
		
  		//$bccmail='thulasiram.pixel@gmail.com,pravin@pixel-studios.com';
		$subject='Home Health Check - Online Booking';
		$headers  = 'MIME-Version: 1.0' . "\r\n"; 
		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		
		$headers .= "Return-Path: ".FROMMAIL."\r\n";
	    $headers .= "Reply-To: ".FROMMAIL."\r\n";
	    $headers .= 'From:'.STORENAME.' <'.FROMMAIL.'>' . "\r\n";
		//$headers .= "Bcc:".BCCEMAIL . "\r\n";
		$headers .= "Bcc:".$bcc_list . "\r\n";
		
	//	$headers .= "Cc:".TOEMAIL. "\r\n";

		
		//echo $bdymsg; exit;
		if(mail($user_event['emailid'],$subject,$bdymsg,$headers)){
			//echo "mail Sent";
			$inst="UPDATE ".tbl_home_sample_collection_packages_payment." SET `mail_sent` = '1' WHERE `cid` ='".$user_event['cid']."' ";
		}else{
			//echo "mail Sent Faild";
			$inst="UPDATE ".tbl_home_sample_collection_packages_payment." SET `mail_sent` = '2' WHERE `cid` ='".$user_event['cid']."' ";
		}
		$db->insert($inst);
	}	
}

function phattach($file, $name, $boundary) {
 	$fp=fopen($file, "r");
	$str=fread($fp, filesize($file));
	$str=chunk_split(base64_encode($str));
	$message="--".$boundary."\n";
	$message.="Content-Type: application/octet-stream; name=\"".$name."\"\n";
	$message.="Content-disposition: attachment; filename=\"".$name."\"\n"; 
	$message.="Content-Transfer-Encoding: base64\n";
	$message.="\n";
	$message.="$str\n";
	$message.="\n";

	return $message;
}

function attachment_mail_send($db,$tomail,$mlsubject,$bdymsg,$for,$storename,$customermail=null,$locationadmin=null){
	
/*
	echo $mlsubject;
	exit;*/
	$bccmail=BCCEMAIL;
	if($locationadmin!=''){
		$bccmail.=','.$locationadmin;
		}
		
	if($customermail!=''){
		$bccmail.=','.$customermail;
		}
		
		//Only Bangalore city --Home Visit Booking
		/*if($for=='Neuberg Diagnostics (Middle East) - Home Visit Booking' && $_SESSION['location']=='8'){
				$bccmail.=',hc@anandlab.com';
			}
		*/
		
			//FOr BCC with City mapped Emails 
	
	
		$get_location_deta = "select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'";
	    $city_details=$db->get_a_line($get_location_deta);
		
	
	if($city_details['aemailid']!=''){
		$bccmail.=','.$city_details['aemailid'];
		}
		
		
		
 
	/* if($tomail == ''){
	$to = TOEMAIL;	
	 }
	 else
	 {
		$to =$tomail; 
	 }	 */
	 
	
	
	$priority="3";
	$boundary=md5(uniqid(time()));
	
	//Headers
	$headers .= "Return-Path: ".FROMMAIL."\r\n";
	    $headers .= "Reply-To: ".FROMMAIL."\r\n";
	    $headers .= 'From:'.STORENAME.' <'.FROMMAIL.'>' . "\r\n";
	
//	$headers .= "Bcc:".BCCEMAIL . "\r\n";
	$headers .= "Bcc:".$bccmail. "\r\n";

	//$headers.="Bcc:kalaivani.pixel@gmail.com\r\n";
 	$headers.="X-Mailer: PHP/".phpversion()."\n";
	$headers.="X-Sender: ".$_SERVER['REMOTE_ADDR']."\n";
	$headers.="X-Priority: ".$priority."\n"; 
	$headers.="MIME-Version: 1.0\n";
	$headers.="Content-Type: multipart/mixed; boundary=\"".$boundary."\"\n";
 	
	//Message
	$message = "--".$boundary."\n";
	$message.="Content-Type: text/html; charset=\"iso-8859-1\"\n";
	$message .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
	$message.="\n";
	
	$message.=$bdymsg;
	
	$message.="<br /><br />\n";
	
/*<!--	public_html/beta/static/pdf
	/home/neubergdiagno/public_html/beta/static/pdf/Patients_Manual_Neuberg.pdf
	static-->*/
	
 	$chk_pdf_path = CAADMIN_DIR."/pdf/Patients_Manual_Neuberg.pdf";
	$filename = 'Patients_Manual_Neuberg.pdf';
	

	
	$message.=phattach($chk_pdf_path, $filename, $boundary);
	
	/*echo $customermail;
	echo $mlsubject;
	echo $message;
	exit;*/
	
 	
	$message.="--".$boundary."--\n";
	 if(@mail($customermail,$mlsubject,$message,$headers)){
		 //return true
	 }
	  
}

function send_mail($db,$tomail,$mlsubject,$bdymsg,$for,$storename,$customermail=null,$locationadmin=null)
{
/*	
	$mail = new PHPMailer(true);
	
$mail->CharSet = 'utf-8';
ini_set('default_charset', 'UTF-8');



$mail->isSMTP();
$mail->SMTPDebug  = 2;
$mail->Host       = "smtp.gmail.com";
//$mail->Port       = "465";
$mail->Port       = "587";
$mail->SMTPSecure = "tls";
$mail->SMTPAuth   = true;
$mail->Username   = "info@neubergdiagnostics.com";
$mail->Password   = "neuberg#2222";
$mail->setFrom("info@neubergdiagnostics.com", "Neuberg Diagnostics (Middle East)");
$to='thulasiram.pixel@gmail.com';

$mail->addAddress($to,'Neuberg Diagnostics (Middle East)');

$mail->Subject  = 'test';
$body='Thulasiram';
$mail->msgHTML($body,'', true); //Create message bodies and embed images



if (!$mail->send()) {
				$return = 0;
    echo "Mailer Error: " . $mail->ErrorInfo;
	echo 'asd';
exit;
} else {

    echo "Mailer Sent";
	exit;
}*/

		$bccmail=BCCEMAIL.',durairaj.pixel@gmail.com,satish.manjunath@neubergdiagnostics.com, vinod.kumaran@neubergdiagnostics.com, vinay@neubergdiagnostics.com,';
	if($locationadmin!=''){
		$bccmail.=','.$locationadmin;
		}
		
		
		$get_location_deta = "SELECT * FROM ".tbl_city." where isactive=1 and ciid='".$_SESSION['location']."'";
		$city_details=$db->get_a_line($get_location_deta);

if($city_details['aemailid']!=''){
		$bccmail.=','.$city_details['aemailid'];
		}

		
		
	/*if($customermail!=''){
		$bccmail.=','.$customermail;
		}
		
	*/
 
	/* if($tomail == ''){
	$to = TOEMAIL;	
	 }
	 else
	 {
		$to =$tomail; 
	 }	 */
	$subject=$mlsubject;
	$headers  = 'MIME-Version: 1.0' . "\r\n"; 
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$headers .= "Return-Path: ".FROMMAIL."\r\n";
	    $headers .= "Reply-To: ".FROMMAIL."\r\n";
	    $headers .= 'From:'.STORENAME.' <'.FROMMAIL.'>' . "\r\n";
	//	$headers .= "Bcc:".BCCEMAIL . "\r\n";
//	$headers .= "Bcc:".BCCEMAIL . "\r\n";
$headers .= "Bcc:".$bccmail. "\r\n";

	
//	if(mail($to,$subject,$bdymsg,$headers)){
	if(mail($customermail,$subject,$bdymsg,$headers)){
	
	}
	else{
	}	
}


function send_mail_verification($tomail,$mlsubject,$bdymsg,$for,$storename)
{
		$bccmail=BCCEMAIL;
	
	/* if($tomail == ''){
	$to = TOEMAIL;	
	 }
	 else
	 {*/
		$to =$tomail; 
	/* }	*/ 
	$subject=$mlsubject;
	$headers  = 'MIME-Version: 1.0' . "\r\n"; 
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$headers .= "Return-Path: ".FROMMAIL."\r\n";
	    $headers .= "Reply-To: ".FROMMAIL."\r\n";
	    $headers .= 'From:'.STORENAME.' <'.FROMMAIL.'>' . "\r\n";
	//	$headers .= "Bcc:".BCCEMAIL . "\r\n";
//	$headers .= "Bcc:".BCCEMAIL . "\r\n";
$headers .= "Bcc:".$bccmail. "\r\n";

	
	if(mail($to,$subject,$bdymsg,$headers)){
	}
	else{
	}	
}



function send_pathfindermail($tomail,$mlsubject,$bdymsg,$for,$storename,$customermail=null,$locationadmin=null)
{
		$bccmail=BCCEMAIL;
		
		//$bccmail='thulasiram.pixel@gmail.com,pravin@pixel-studios.com';
	if($locationadmin!=''){
		$bccmail.=','.$locationadmin;
		}
		
		/*$get_location_deta = "SELECT * FROM ".tbl_city." where isactive=1 and ciid='".$_SESSION['location']."'";
		$city_details=$db->get_a_line($get_location_deta);
		
		
		if($city_details['aemailid']!=''){
		$bccmail.=','.$city_details['aemailid'];
		}*/
		
	//if($customermail!=''){
//		$bccmail.=','.$customermail;
//		}
		
	
 
	/* if($tomail == ''){
	$to = TOEMAIL;	
	 }
	 else
	 {
		$to =$tomail; 
	 }	 */
	 
//$to ='crm@ehrlichlab.com';
	
	
	$subject=$mlsubject;
	$headers  = 'MIME-Version: 1.0' . "\r\n"; 
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$headers .= "Return-Path: ".FROMMAIL."\r\n";
	    $headers .= "Reply-To: ".FROMMAIL."\r\n";
	    $headers .= 'From:'.STORENAME.' <'.FROMMAIL.'>' . "\r\n";
		//$headers .= "Bcc:".BCCEMAIL . "\r\n";
$headers .= "Bcc:".$bccmail. "\r\n";
//$headers .= "Cc:brinda@neubergdiagnostics.com\r\n";



	
	if(mail($customermail,$subject,$bdymsg,$headers)){
	//if(mail($tomail,$subject,$bdymsg,$headers)){
	    //mail($customermail,$subject,$bdymsg,$headers);
	}
	else{
	    
	}	
	
}
 
function isLoggedIn($obj){
   if (!isset($_SESSION['userID'])) {	   
	      $_SESSION['redirect_url'] = $_SERVER['QUERY_STRING'];		
		$obj->redirect('main');
	}		
}

function isCartIn($obj){
 
	  $_SESSION['redirect_url'] = $_SERVER['QUERY_STRING'];		
		$obj->redirect('main');
	
	
}

 function isCheckisLoggedIn($obj){
   if (isset($_SESSION['userID'])) {	   
	      $_SESSION['redirect_url'] = $_SERVER['QUERY_STRING'];		
		$obj->redirect('main');
	}		
}
 
function isCheckSignup($obj){	
	if (isset($_SESSION['userID'])) {
		$obj->redirect('');	
	}	
}


function getCurrencyFormat($db){ 	
   
     $strQry ="select cnt.currency_format from ".tbl_city." c inner join ".tbl_country." cnt on cnt.cid=c.cid and cnt.isactive=1  where c.isactive=1 and c.ciid='".$_SESSION['location']."'";
	/* echo  $strQry ;
	 exit;*/
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 }
 
 function getpaymentURL($db){ 	
   
     $strQry ="select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'";
	/* echo  $strQry ;
	 exit;*/
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 }
 
 function getLocations($db){ 	
   
     $strQry ="select ciid,cityname from ".tbl_city." where isactive=1 order by cityname";
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 }
 
  function getLocationsMetaDetails($db,$location){ 	
   
     $strQry ="select * from ".tbl_city." where isactive=1  and ciid = $location";
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 }
 
 function getLocationsAreaMetaDetails($db,$location,$labslug){ 	
   
     $strQry ="select * from ".tbl_areapost." where isactive=1  and ciid = $location and area_slug = $labslug";
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 }
 
 function getTransactionDetails($db,$orderid){ 	
   
     $usercheck_details = "SELECT * FROM ".tbl_home_sample_collection_packages_payment." where cid='".$orderid."'";
		$resulst=$db->get_a_line($usercheck_details);		 
 	 return $resulst;
 } 
 
 function getHomeVisitPaymentTransactionDetails($db,$orderid){ 	
   
  //   $usercheck_details = "SELECT * FROM ".tbl_guest_booking_payment." where bookingid='".$orderid."'";
    $usercheck_details = "SELECT b.*,c.cityname as city FROM ".tbl_home_visit_payment." b inner join  ".tbl_city." c on c.ciid=b.city_id where b.bookingid='".$orderid."' and c.ciid='".$_SESSION['location']."'";
		$resulst=$db->get_a_line($usercheck_details);		 
 	 return $resulst;
 }
 
 function getHomeVisitPaymentTransactionDetails_info($db,$orderid){ 

 $usercheck_details = "SELECT b.*,c.cityname as city FROM ".tbl_home_visit_payment." b inner join  ".tbl_city." c on c.ciid=b.city_id where b.bookingid='".$orderid."' and c.ciid='".$_SESSION['location']."'";
		$order=$db->get_a_line($usercheck_details);		
		
		
		if($order['bookingid'] != ''){
		
		$cond = "and ac.bookingid = '". $order['bookingid']."'";
 	 }
			
			
$getCurrencyFormat= getCurrencyFormat($db);
											
	/*$getcartpackage = $db->get_rsltset("select pm.packagetitle,ac.product_type,ac.productid,pm.price from ".tbl_home_visit_payment_info." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	*/
	
	$getcartpackage = $db->get_rsltset("select ac.product_name as packagetitle,ac.product_type,ac.productid,ac.price from ".tbl_home_visit_payment_info." ac  where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	
	/*	$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.productid,tm.price from ".tbl_home_visit_payment_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
		*/
			$getCartTests = $db->get_rsltset("select ac.product_name as testtitle,ac.product_type,ac.productid,ac.price from ".tbl_home_visit_payment_info." ac  where 1=1 and ac.product_type='TEST'   ".$cond." ");
															
			$message_text='';
	
	 if($orderid != ''){
		  $message_text.='<table class="tdalign_msk table table-bordered table-hover" cellspacing="0" cellpadding="0" border="0">
												   <th width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Particulars</th><th width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Type</th><th width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Price</th>';
		 }
	foreach($getcartpackage as $package){
		
		$message_text.=' <tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
															
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$package['price'].'</td>
                                                          </tr>';
	}
	
	foreach($getCartTests as $test){
		$message_text.='<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$test['price'].'</td>
                                                          </tr> ';
	}
   
     if($orderid != ''){
		  $message_text.='<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"></td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">Total Amount</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$order['total_amount'].'</td>
                                                          </tr>
                                                          
                                                          
                                                          </table>';
		 }
 	 return $message_text;
		
		
 
 }
 

 
 function getGuestBookingTransactionDetails($db,$orderid){ 	
   
  //   $usercheck_details = "SELECT * FROM ".tbl_guest_booking_payment." where bookingid='".$orderid."'";
    $usercheck_details = "SELECT b.*,c.cityname as city FROM ".tbl_guest_booking_payment." b inner join  ".tbl_city." c on c.ciid=b.city_id where b.bookingid='".$orderid."' and c.ciid='".$_SESSION['location']."'";
		$resulst=$db->get_a_line($usercheck_details);		 
 	 return $resulst;
 }
 
 function getGuestBookingTransactionDetails_info($db,$orderid){ 

 $usercheck_details = "SELECT b.*,c.cityname as city FROM ".tbl_guest_booking_payment." b inner join  ".tbl_city." c on c.ciid=b.city_id where b.bookingid='".$orderid."' and c.ciid='".$_SESSION['location']."'";
		$order=$db->get_a_line($usercheck_details);		
		
		
		if($order['bookingid'] != ''){
		
		$cond = "and ac.bookingid = '". $order['bookingid']."'";
 	 }
			
			
$getCurrencyFormat= getCurrencyFormat($db);
											
	//$getcartpackage = $db->get_rsltset("select pm.packagetitle,ac.product_type,ac.productid,pm.price from ".tbl_guestbooking_payment_info." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	$getcartpackage = $db->get_rsltset("select ac.product_name as packagetitle,ac.product_type,ac.productid,ac.price from ".tbl_guestbooking_payment_info." ac where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	//	$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.productid,tm.price from ".tbl_guestbooking_payment_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
	
	$getCartTests = $db->get_rsltset("select ac.product_name as	testtitle,ac.product_type,ac.productid,ac.price from ".tbl_guestbooking_payment_info." ac  where 1=1 and ac.product_type='TEST'   ".$cond." ");
														
			$message_text='';
	
	 if($orderid != ''){
		  $message_text.='<table class="tdalign_msk table table-bordered table-hover" cellspacing="0" cellpadding="0" border="0">
												   <th width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Particulars</th><th width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Type</th><th width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Price</th>';
		 }
	foreach($getcartpackage as $package){
		
		$message_text.=' <tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
															
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$package['price'].'</td>
                                                          </tr>';
	}
	
	foreach($getCartTests as $test){
		$message_text.='<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$test['price'].'</td>
                                                          </tr> ';
	}
   
     if($orderid != ''){
		  $message_text.='<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"></td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">Total Amount</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$order['total_amount'].'</td>
                                                          </tr>
                                                          
                                                          
                                                          </table>';
		 }
 	 return $message_text;
		
		
 
 }
 
 function getBookingTransactionDetails($db,$orderid){ 	
   
     $usercheck_details = "SELECT b.*,c.cityname as city FROM ".tbl_booking_payment." b inner join  ".tbl_city." c on c.ciid=b.city_id where b.bookingid='".$orderid."' and c.ciid='".$_SESSION['location']."'";
	
		$resulst=$db->get_a_line($usercheck_details);		 
 	 return $resulst;
 }
 
 function getBookingTransactionDetails_info($db,$orderid){ 	
 
  $usercheck_details = "SELECT b.*,c.cityname as city FROM ".tbl_booking_payment." b inner join  ".tbl_city." c on c.ciid=b.city_id where b.bookingid='".$orderid."' and c.ciid='".$_SESSION['location']."'";
  
  $order=$db->get_a_line($usercheck_details);
 
 if($orderid != ''){
		
		$cond = "and ac.bookingid = '".$orderid."'";
 	 }
    
    $getcartpackage = $db->get_rsltset("select ac.product_name as packagetitle,ac.product_type,ac.productid,pm.price from ".tbl_booking_payment_info." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	$getCurrencyFormat= getCurrencyFormat($db);
	
	$getCartTests = $db->get_rsltset("select ac.product_name as testtitle,ac.product_type,ac.productid,tm.price from ".tbl_booking_payment_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
	
	$message_text='';
	
	 if($orderid != ''){
		  $message_text.='<table class="tdalign_msk table table-bordered table-hover" cellspacing="0" cellpadding="0" border="0">
												   <th width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Particulars</th><th width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Type</th><th width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Price</th>';
		 }
	foreach($getcartpackage as $package){
		
		$message_text.=' <tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
															
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$package['price'].'</td>
                                                          </tr>';
	}
	
	foreach($getCartTests as $test){
		$message_text.='<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$test['price'].'</td>
                                                          </tr> ';
	}
   
     if($orderid != ''){
		  $message_text.='<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"></td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">Total Amount</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$order['total_amount'].'</td>
                                                          </tr>
                                                          
                                                          
                                                          </table>';
		 }
 	 return $message_text;
 }
 
  function getLocationImage($db,$locationId){ 	
  
   
     $strQry ="select ciid,cityname,location_logo from ".tbl_city." where isactive=1 and ciid='".$locationId."'";
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 function getLocationCenters($db,$locationId){ 	
  
   
     $strQry ="select center_url from ".tbl_city." where isactive=1 and ciid='".$locationId."'";
	//echo $strQry; die();
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 
 
  function getLocationCentersName($db,$location_name){ 	
  
  
     $strQry ="select center_url from ".tbl_city." where isactive=1 and cityname='".trim($location_name)."'";
	
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
  function getCondition($db){ 
  
     $strQry ="select codid,conditionname from ".tbl_conditions." where isactive=1 order by conditionname";
	 
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
  function getSpecialty($db){ 
  
   
     $strQry ="select spcid,specialty from ".tbl_specialty." where isactive=1 order by specialty";
	 
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
   function getDepartment($db){ 
   
    $strQry ="select depid,department from ".tbl_department." where isactive=1 order by department";
	 
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
   function getDepartmentSelected($db,$department){ 
   
    $strQry ="select depid,department from ".tbl_department." where isactive=1 and department_slug='".$department."'";
	 
	 $resulst=$db->get_a_line($strQry);		
	 
 	 return $resulst;
 } 
 
 function areaSelected($db,$area){ 
   
    $strQry ="select apid,areaname from ".tbl_areapost." where isactive=1 and area_slug='".$area."'";
	 
	 $resulst=$db->get_a_line($strQry);		
	 
 	 return $resulst;
 } 
 
 
 
 
  function getBannerLocation($db){ 	
   
     $strQry ="select ciid,cityname,banner_photo from ".tbl_city." where isactive=1 and ciid='".$_SESSION['location']."'";
	
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 

 
 
 function getHeaderLocation($db,$location){ 	

 $cond='';
 if($_SESSION['userID'] != ''){
		$userid = $_SESSION['userID']; 
		$cond = " and userid = '".$userid."'";
		//$shipstatus = getUserbillingformat($db,$userid);
	 }else{
		$useridsession = session_id();	
		$userid = 0;
		$cond = " and usersessionid = '".$useridsession."'";	
	//	$shipstatus = 1; 
	 }
	 
 
 
 unset($_SESSION['location']);
 
 unset($_SESSION['location_name']);
 
 unset($_SESSION['city_slug']);
 
 //unset($_SESSION['merchant_id']);
 
 //
 


 $strQryResult ="select ciid,cityname,banner_photo,city_slug,call_us,merchant_id from ".tbl_city." where isactive=1 and ciid='".$location['selectloaction']."'";
	
	 $resulstLocation=$db->get_a_line($strQryResult);	
	
$_SESSION['location_name']= $resulstLocation['cityname'];
$_SESSION['city_slug']= $resulstLocation['city_slug'];
$_SESSION['location']=$resulstLocation['ciid'] ;
$_SESSION['call_us']=$resulstLocation['call_us'];
/*if($resulstLocation['merchant_id']!=''){
$_SESSION['title_cart']='Add to Cart';
}else{
	$_SESSION['title_cart']='Add to enquiry';
	}*/
	


 
  $checkcart = $db->get_rsltset("select * from ".tbl_addtocart." where center_id !='".$_SESSION['location']."'  $cond  ");
  
  if($checkcart){
	 $deteleotherlocations =$db->get_a_line("DELETE from ".tbl_addtocart." where center_id !='".$_SESSION['location']."' $cond "); 
	 $result=1;
	  
	  }
	 else{  $result=0;}
 /*$strQry ="select ciid,cityname from ".tbl_city." where isactive=1 order by cityname";
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;*/
	 	 //return $result;
		 	 echo json_encode(array("rslt"=>$result,"ciid"=>$_SESSION['location'],"city_slug"=>$_SESSION['city_slug']));	
 } 
 
 
 function getLabs($db,$filter,$LIMIT,$area){ 

 
 if($LIMIT != ''){ $LIMITS = " LIMIT 0,".$LIMIT."";}	 
   
	  $limtstr="";
	  if($filter['action'] == 'pagination'){
		  if(isset($filter['page']))
		  $LIMITS=" limit ".(((int)$filter['page']-1)*$LIMIT).", $LIMIT ";
	  }
	  
	  
		$cond='';
	//type of use
	
	
	if($_SESSION['location']!='' ){
	
	$cond.=' and ml.ciid="'.$_SESSION['location'].'"';
	
	//$explodedeptid=explode(",",$depid);
	//$cond.=' and FIND_IN_SET('.trim($filter['filter_location']).',  p.usetype_id)';
		}
		
		
		
		
		if($filter['filter_area']!='' ){
				$cond.=' and ml.apid="'.base64_decode($filter['filter_area']).'"';
		
	
		}else if($area!='' ){
			
				$cond.='and a.area_slug="'.$area.'"';
			}
		
		
		if($filter['filter_search']!='' ){
				$cond.='and (ml.labname LIKE "%'.$filter['filter_search'].'%" or ml.nearby LIKE "%'.$filter['filter_search'].'%") ';
		
	
		}
		
		
			if($filter['filter_specialty']!='' ){
		
		$cond.=' and FIND_IN_SET('.trim($filter['filter_specialty']).',  ml.spcid)';
		}
		
		if($filter['filter_department']!='' ){
		
		$cond.=' and FIND_IN_SET('.trim($filter['filter_department']).',   ml.depid)';
		}
	
	
	
	


  $today=date('Y-m-d H:i:s');


	/*	$strQry1 ="SELECT ml.mlid,ml.labname,ml.nearby,ml.labslug,c.cityname,a.areaname FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1
inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 WHERE  ml.isactive=1 $cond order by ml.labname asc ";*/
//$strQry1 ="SELECT ml.mlid,ml.labname,ml.location_logo as logo,ml.nearby,ml.labslug,c.cityname,c.location_logo,a.areaname,hd.bookinginfo,ml.latitude,ml.longitude,ml.googlemap_url FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1 inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_holidaysetup." hd  on FIND_IN_SET(ml.ciid,  hd.center)  and hd.isactive=1 and '".$today."' between start_date and end_date WHERE  ml.isactive=1 $cond order by ml.labname asc ";

//echo $strQry1;		
		 
	//	$rsltMenu1=$db->get_rsltset($strQry1); 
	
	$strQry1 ="SELECT count(*) as cnt FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1 inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_holidaysetup." hd  on FIND_IN_SET(ml.ciid,  hd.center)  and hd.isactive=1 and '".$today."' between start_date and end_date WHERE  ml.isactive=1 $cond order by ml.labname asc ";
	   
	$rsltMenu1=$db->get_a_line($strQry1);

	
	
	  ########## Get Overall count ###########
	  
	  
	/*  $strQry ="SELECT ml.mlid,ml.labname,ml.nearby,ml.labslug,c.cityname,a.areaname FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1
inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 WHERE  ml.isactive=1 $cond order by ml.labname asc ".$LIMITS."";*/


	  $strQry ="SELECT a.area_slug,c.city_slug,ml.mlid,ml.labname,ml.nearby,ml.labslug,ml.location_logo as logo, c.cityname,c.location_logo,a.areaname,hd.bookinginfo,ml.latitude,ml.longitude,ml.googlemap_url FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1
inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_holidaysetup." hd  on FIND_IN_SET(ml.ciid,  hd.center)  and hd.isactive=1 and '".$today."' between hd.start_date and hd.end_date WHERE  ml.isactive=1 $cond order by ml.labname asc ".$LIMITS."";
		
//	echo $strQry;
	//	exit;

	



	$rsltMenu=$db->get_rsltset($strQry);	
	

				
		  
		if($filter['action'] == 'pagination' || $filter['action'] == 'filter'){
		  if(count($rsltMenu)>0){
			  
			  $strHtml ='';	
			  $dots = '';
			  foreach($rsltMenu as $projectlist){ 
			  //$testimoniallist['categoryslug']
				
			 	 $new = '';
				 
				 /* $strHtml .='<div class="product-list_content has-animate col-md-6 col-sm-6 col-xs-12">
					<a href="'.BASE_URL.'product_details/'.$projectlist['categoryslug'].'/'.$projectlist['productslug'].'">
						<span class="product-img">
							<img src="'.BASE_URL.'uploads/products/home/'.$projectlist['productimg'].'" alt="" />
						</span>
						<div class="product_details">
							<p class="product_title">'.$projectlist['productname'].'</p>
							<p class="btns-more btns">
								<span class="btns-text">Know More</span>
							</p>
						</div>
					</a>
				</div>';*/
				$avb='';
				
				
				//echo  $projectlist['bookinginfo'];
				
				/*if($projectlist['bookinginfo']=='0'){
                                          $avb ='Not Available Today';
                                         } else {
											  $avb ='Available Today';
                                            } */
				
				
				 $strHtml .='<div class="packages_card">
                                    <div class="packages_card_wrapper">
                                        <a href="'. BASE_URL.'lab_details/'.$projectlist['city_slug'].'/'.$projectlist['labslug'].'">
                                            <div class="card_title">
                                                <span class="title lab_logo">';
												
												if($projectlist['logo']!=''){
                                                 $strHtml .='<img src="'. BASE_URL.'uploads/locationlogo/large/'.$projectlist['logo'].'" />';
												}
												else if($projectlist['location_logo']!=''){
                                                 $strHtml .='<img src="'. BASE_URL.'uploads/locationlogo/large/'.$projectlist['location_logo'].'" />';
												}
												else{
													  $strHtml .='<img src="'. BASE_URL.'static/assets/images/labs/logo.jpg" />';
													}
                                                 $strHtml .='</span>
                                            </div>
                                            <div class="card_details">
                                                <p class="lab_title">
                                                    <span class="lab_name">'.$projectlist['labname'].'</span>
                                                    <span class="lab_venue">'.$projectlist['areaname'].','.$projectlist['cityname'].'.</span>
                                                </p>
                                                <ul class="details">';
												
												
                                                    	/*<li class="fasting availablity" data-avalablity="true">
                                                        <div class="wrap"><span>'.$avb.'</span></div>
                                                    </li>*/
                                                     $strHtml .='<li class="sample_time lanmark">
                                                        <div class="wrap"><span>'.$projectlist['nearby'].'</span></div>
                                                    </li>
												
                                                
                                                </ul>
                                            </div>
                                        </a>
                                        <div class="price_tag clearfix">
                                            <p class="btns btns-directions">';
											if($projectlist['googlemap_url']!='') {
												
											 $strHtml .='<a href="'.$projectlist['googlemap_url'].'" target="_blank">
                                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                                <span class="btns-text">Get Direction</span>
												</a>';
											} else {
											$strHtml .='<a href="http://maps.google.com/maps?q=loc:'.$projectlist['latitude'].','.$projectlist['longitude'].'('.$projectlist['labname'].')" target="_blank">
                                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                                <span class="btns-text">Get Direction</span>
												</a>';	
												}
                                            $strHtml .='</p>
                                        </div>
                                    </div>
                                </div>';
								
			
			
						
				  }	
				  		
						 echo json_encode(array("oppcnt"=>count($rsltMenu),"maincount" => $rsltMenu1['cnt'],"product_cont"=>$strHtml,"area_slug"=>$projectlist['area_slug']));				
					
			  }
			  else
			  {
				  echo json_encode(array("oppcnt"=>count($rsltMenu),"product_cont"=>'<div class="col-md-12 col-sm-12 col-xs-12 nopad common-msg"><div class="common-msginner"> No Labs Found</div></div>' , "maincount"=>'No'));	
				  
			  }
		}
		else
		{
			return $rsltMenu;	
		}	
 
 
 } 
 
 
 
 function getPackages($db,$filter,$LIMIT){ 

// echo $_SESSION['location']; die();
 if($LIMIT != ''){ $LIMITS = " LIMIT 0,".$LIMIT."";}	 
   
	  $limtstr="";
	  if($filter['action'] == 'pagination'){
		  if(isset($filter['page']))
		  $LIMITS=" limit ".(((int)$filter['page']-1)*$LIMIT).", $LIMIT ";
	  }
	  
	  
		$cond='';
	//type of use
	
	
	if($_SESSION['location']!='' ){
	
	$cond.=' and pc.ciid="'.$_SESSION['location'].'"';
	
	//$explodedeptid=explode(",",$depid);
	//$cond.=' and FIND_IN_SET('.trim($filter['filter_location']).',  p.usetype_id)';
		}
	
	
	if($filter['filter_search']!='' ){
	
	$cond.='and (pm.packagetitle LIKE "%'.$filter['filter_search'].'%" or pm.aboutpackages LIKE "%'.$filter['filter_search'].'%") ';
	
		}
	


	


		$strQry1 ="SELECT (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.cityname,pm.banner_photo,pm.pmid,pm.packagetitle, pm.packageslug, pm.`aboutpackages`,pm.pdftitle,pm.price FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1  WHERE pm.isactive=1 $cond ORDER BY pm.packagetitle ASC ";
		

	$rsltMenu1=$db->get_rsltset($strQry1);
	
	  ########## Get Overall count ###########
	  
	  
	  $strQry ="SELECT (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.city_slug, pm.banner_photo,pm.pmid,pm.packagetitle, pm.packageslug, pm.`aboutpackages`,pm.pdftitle ,pm.price FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1 WHERE pm.isactive=1 $cond ORDER BY pm.packagetitle ASC ".$LIMITS."";
		
	
	



	$rsltMenu=$db->get_rsltset($strQry);	
	

				
		  
		if($filter['action'] == 'pagination' || $filter['action'] == 'filter'){
		  if(count($rsltMenu)>0){
			  
			  $strHtml ='';	
			  $dots = '';
			  
			  $i=1;
			  foreach($rsltMenu as $projectlist){ 
			  //$testimoniallist['categoryslug']
				
			 	 $new = '';
				 $pid=base64_encode(trim($projectlist['pmid']));
				 
				 $desp= strip_tags($projectlist['aboutpackages']);
				 $title= $projectlist['packagetitle'];
				/* if(strlen(strip_tags($projectlist['aboutpackages'])) > 90){ $desp= substr(strip_tags($projectlist['aboutpackages']),0,90).'...';}else{$desp= strip_tags($projectlist['aboutpackages']);}
				 
				 
				  if(strlen(strip_tags($projectlist['packagetitle'])) > 30){ $title= substr(strip_tags($projectlist['packagetitle']),0,30).'...';}else{$title= $projectlist['packagetitle'];}*/
				   $img='';
				  if($projectlist['banner_photo']!=''){
					   $img= BASE_URL.'uploads/packagebannerimage/large/'.$projectlist['banner_photo'];
					  }else{
						 $img= BASE_URL.'static/assets/images/packages/packages.jpg';
						  }
				$strHtml .=' <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"><div class="packages_card" data-cardimg="'.$img.'">
                                    <div class="packages_card_wrapper">
                                        <div >
                                            <div class="card_title package_bg bg_color'.$i.'" style="background-image: url('.$img.');">
                                                <h2 class="title">'.$title.'</h2>
                                            </div>
                                            <div class="card_details">
                                           <p>'.$desp.'</p>';
										   if($projectlist['price']!=''){
											   $getCurrencyFormat= getCurrencyFormat($db);
										//   $strHtml .='   <p class="price_details"><span><img src="'.BASE_URL.'static/assets/images/rich.png" alt=""></span> Price: '.$getCurrencyFormat['currency_format'].' '.$projectlist['price'].'</p>';
										   }
                                          $strHtml .='</div>
                                        </div>
										
                                        <div class="price_tag clearfix">
                                           
                                        
                                            <p class="btns btns_add" onClick="return addtoenquiryajax(&#39'.$pid.'&#39,&#39'.package.'&#39,\''.$projectlist['packagetitle'].'\')"> 
											<span>Enquiry now</span>
                                            </p>
                                        </div>
                                    </div>
                                </div></div>';
								
								   
				
				$i++;
				if($i>=9){
					$i=1;
					}
			
			
						
				  }	
				  		
						 echo json_encode(array("oppcnt"=>count($rsltMenu),"maincount" => count($rsltMenu1),"product_cont"=>$strHtml));				
					
			  }
			  else
			  {
				  echo json_encode(array("oppcnt"=>count($rsltMenu),"product_cont"=>'<div class="col-md-12 col-sm-12 col-xs-12 nopad common-msg"><div class="common-msginner"> No Package Found</div></div>' , "maincount"=>'No'));	
				  
			  }
		}
		else
		{
			return $rsltMenu;	
		}	
 
 
 } 
  
  
   function getCareers($db,$filter,$LIMIT){ 

 
 if($LIMIT != ''){ $LIMITS = " LIMIT 0,".$LIMIT."";}	 
   
	  $limtstr="";
	  if($filter['action'] == 'pagination'){
		  if(isset($filter['page']))
		  $LIMITS=" limit ".(((int)$filter['page']-1)*$LIMIT).", $LIMIT ";
	  }
	  
	  
		$cond='';
	//type of use
	
	
	/*if($_SESSION['location']!='' ){
	
	$cond.=' and ciid="'.$_SESSION['location'].'"';
	
	
		}*/
		
		if($filter['filter_location']!='' ){
	
	$cond.=' and ciid="'.base64_decode($filter['filter_location']).'"';
	
	
		}
		
		
		
		if(base64_decode($filter['filter_functions'])!='' ){
	
	$cond.=' and JobId="'.base64_decode($filter['filter_functions']).'"';
	
	
		}
	


	

$strQry1 ="SELECT * FROM ".tbl_postjob." where  IsActive=1 $cond order by jobID desc";

	

	$rsltMenu1=$db->get_rsltset($strQry1);
	
	  ########## Get Overall count ###########
	  
	  $strQry ="SELECT * FROM ".tbl_postjob." where IsActive=1 $cond order by jobtitle desc  ".$LIMITS." ";
	
		
		/*echo $strQry;
		exit;
*/
	



	$rsltMenu=$db->get_rsltset($strQry);	
	

				
		  
		if($filter['action'] == 'pagination' || $filter['action'] == 'filter'){
		  if(count($rsltMenu)>0){
			  
			  $strHtml ='';	
			  $dots = '';
			  
			  $i=1;
			  foreach($rsltMenu as $projectlist){ 
			  //$testimoniallist['categoryslug']
				
			 	 
			
				 
				 
				$strHtml .='  <div class="job_card">
                            <a href="'. BASE_URL.'careers_details/'.$projectlist['jobcodeurl'].'"><div class="job_card_wrapper">
                                <div class="card_title">
                                    <span class="title job_title">'.$projectlist['jobtitle'].'</span>
                                </div>
                            </div></a>
                        </div>';
				 
			
			
			
						
				  }	
				  		
						 echo json_encode(array("oppcnt"=>count($rsltMenu),"maincount" => count($rsltMenu1),"product_cont"=>$strHtml));				
					
			  }
			  else
			  {
				  echo json_encode(array("oppcnt"=>count($rsltMenu),"product_cont"=>'<div class="col-md-12 col-sm-12 col-xs-12 nopad common-msg"><div class="common-msginner">No Jobs Found</div></div>' , "maincount"=>'No'));	
				  
			  }
		}
		else
		{
			return $rsltMenu;	
		}	
 
 
 } 
  
  
  
  function getTest($db,$filter=null,$LIMIT,$department=null){ 


 if($LIMIT != ''){ $LIMITS = " LIMIT 0,".$LIMIT."";}	 
   
	  $limtstr="";
	  if($filter['action'] == 'pagination'){
		  if(isset($filter['page']))
		  $LIMITS=" limit ".(((int)$filter['page']-1)*$LIMIT).", $LIMIT ";
	  }
	  
	  
		$cond='';
	//type of use
	
		
	if($_SESSION['location']!='' ){
		
		
	
	$cond.=' and  t.ciid="'.$_SESSION['location'].'"';
	
	//$explodedeptid=explode(",",$depid);
	//$cond.=' and FIND_IN_SET('.trim($filter['filter_location']).',  p.usetype_id)';
		}
		
		
		
		if($filter['filter_condition']!='' ){
		
		$cond.=' and FIND_IN_SET('.trim($filter['filter_condition']).',  t.codid)';
		}
		
		if($filter['filter_specialty']!='' ){
		
		$cond.=' and FIND_IN_SET('.trim($filter['filter_specialty']).',   t.spcid)';
		}
		
		
		
		if($filter['filter_department']!='' ){
		
		$cond.=' and FIND_IN_SET('.trim($filter['filter_department']).',   t.depid)';
		}
		else if($department!='' ){
			
				$cond.=' and d.department_slug="'.$department.'"';
			}
		
		if($filter['filter_search']!='' ){
		
		//$cond.='and (t.testtitle LIKE "%'.$filter['filter_search'].'%" or t.testcomponents LIKE "%'.$filter['filter_search'].'%" ) ';
		$cond.='and (t.testtitle LIKE "%'.$filter['filter_search'].'%"  ) ';
		}
	
	
		if($filter['filter_sorting']!=''){
		
	   $cond.=' and  t.priority="'.$filter['filter_sorting'].'"';
	
	
		}
		 
	


	//	$strQry1 ="SELECT tmid,testtitle,testslug,shedule,lis_code,method,specimen FROM ".tbl_testmanagement." WHERE isactive=1 $cond ORDER BY testtitle ASC ";
		
			$strQry1 ="SELECT count(*) as cnt FROM ".tbl_testmanagement." t left join ".tbl_department." d on d.depid=t.depid and d.isactive=1 left join ".tbl_city." c on c.ciid=t.ciid and c.isactive=1 WHERE t.isactive=1 $cond ORDER BY  t.testtitle ASC ";
			
	   
	$rsltMenu1=$db->get_a_line($strQry1);
	// echo 	$strQry1 ;
	 //   exit;
	
	  ########## Get Overall count ###########
	  
/*	  $strQry ="SELECT (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.city_slug,d.department,d.department_slug,t.tmid,upper(t.testtitle) testtitle,t.shedule,t.lis_code,t.method,t.specimen,t.tat,t.cutoff,t.testcomponents,t.price,t.nal_code,t.test_code FROM ".tbl_testmanagement." t left join ".tbl_department." d on d.depid=t.depid and d.isactive=1  left join ".tbl_city." c on c.ciid=t.ciid and c.isactive=1 WHERE t.isactive=1 $cond ORDER BY t.priority asc, t.testtitle ASC ".$LIMITS."";*/

  $strQry ="SELECT (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.city_slug,d.department,d.department_slug,t.tmid,upper(t.testtitle) testtitle,t.shedule,t.lis_code,t.method,t.specimen,t.tat,t.cutoff,t.testcomponents,t.price,t.nal_code,t.test_code FROM ".tbl_testmanagement." t left join ".tbl_department." d on d.depid=t.depid and d.isactive=1  left join ".tbl_city." c on c.ciid=t.ciid and c.isactive=1 WHERE t.isactive=1 $cond ORDER BY t.priority asc, t.testtitle ASC ".$LIMITS."";
	   
	 
	//echo $strQry; die();
	 	
	  /*$strQry ="SELECT tmid,testtitle,testslug,testtype,pretestinfo,reportingtime FROM ".tbl_testmanagement." WHERE isactive=1 $cond ORDER BY testtitle ASC".$LIMITS."";
		*/
	//echo $strQry;
	//exit;
	
	
	/*Test Description
	<li class="sample_time">
        <div class="wrap"><span>Test Name: '.$title.'</span></div>
	</li>
	<li class="parameters">
		<div class="wrap"><span>Shedule: '.$projectlist['shedule'].'</span></div>
	</li>
	Test Description */
	
	/* Test Detail
	<a href="'. BASE_URL.'test_details/'.$projectlist['city_slug'].'/'.utf8_decode($projectlist['testslug']).'">
	Test Detail */


	$rsltMenu=$db->get_rsltset($strQry);	
	

				
		  
		if($filter['action'] == 'pagination' || $filter['action'] == 'filter'){
		  if(count($rsltMenu)>0){
			  
			  $strHtml ='';	
			  $dots = '';
			  
			  $i=1;
			  
		//	  var_dump($rsltMenu);
			  //print_r($rsltMenu); die();
			  foreach($rsltMenu as $projectlist){ 
			  //$testimoniallist['categoryslug']
				
			 	 $new = '';
				  
				  $title= $projectlist['testtitle'];
				  $method= $projectlist['method'];
				/*  
				  if(strlen(strip_tags($projectlist['testtitle'])) > 30){ $title= substr(strip_tags($projectlist['testtitle']),0,30).'...';}else{$title= $projectlist['testtitle'];}
				   if(strlen(strip_tags($projectlist['method'])) > 30){ $method= substr(strip_tags($projectlist['method']),0,30).'...';}else{$method= $projectlist['method'];}
				*/
				
				//'.utf8_encode($title).'
				 
				$strHtml .=' <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12"><div class="packages_card" data-cardimg="'. BASE_URL.'static/assets/images/packages/packages.jpg">
                                    <div class="packages_card_wrapper">
                                        
                                            <div class="card_title package_bg bg_color'.$i.'" style="background-image: url("'.BASE_URL.'static/assets/images/packages/packages.jpg");">
                                                <h2 class="title"><span>'.utf8_encode($title).'</span></h2>
                                            </div>
                                            <div class="card_details">
										
											  <ul class="details">
                                                    <li class="parameters">
                                                        <div class="wrap"><span>NAL Code: '.$projectlist['nal_code'].'</span></div>
                                                    </li>
                                                  
													<li class="parameters">
                                                        <div class="wrap"><span>Menthodolgy: '.utf8_encode($projectlist['method']).'</span></div>
                                                    </li>
                                                    <li class="sample_time">
                                                        <div class="wrap"><span>TAT: '.$projectlist['tat'].'</span></div>
                                                    </li>
													
                                                </ul>';
											/*	$getCurrencyFormat= getCurrencyFormat($db);
												if($projectlist['price']!=''){
													
													
										$strHtml .=' <p class="price_details "><span><img src="'.BASE_URL.'static/assets/images/rich.png" alt=""></span>  Price:'.$getCurrencyFormat['currency_format'].' '.$projectlist['price'].'</p> ';                                         }
										
											else {
												$strHtml .='';		
										//$strHtml .=' <span><img src="'.BASE_URL.'static/assets/images/rich.png" alt=""></span>  Price:'.$getCurrencyFormat['currency_format'].' 0.00';
											} */
										
											$strHtml .='</div>';
                                           $strHtml .=' 
											
                                        
                                        <div class="book_test_btn">
                                            
                                            <p class=" btns_add" onClick="return addtoenquiryajax(&#39'.base64_encode(trim($projectlist['tmid'])).'&#39,&#39'.test.'&#39,\''.$projectlist['testtitle'].'\')">
                                                <span>Enquiry now</span>
                                            </p>
                                        </div>
                                    </div>
                                </div></div>';
				
				$i++;
				/*if($i>=9){
					$i=1;
					}*/
			
			
						
				  }	
				  $department_srd='';
				  if($filter['filter_department']!='' ){
					 $department_srd= $projectlist['department_slug'];
					  }
					 
						 echo json_encode(array("oppcnt"=>count($rsltMenu),"maincount" => $rsltMenu1['cnt'],"product_cont"=>$strHtml,"department_slug"=>$department_srd));				
					
			  }
			  else
			  {
				  echo json_encode(array("oppcnt"=>count($rsltMenu),"product_cont"=>'<div class="col-md-12 col-sm-12 col-xs-12 nopad common-msg"><div class="common-msginner">No Test Found</div></div>' , "maincount"=>'No'));	
				  
			  }
		}
		else
		{
			return $rsltMenu;	
		}	
 
 
 } 
 
 
 
  function getLabDetails($db,$labid,$labslug){ 	
  
  $today=date('Y-m-d H:i:s');
  /*
  	$strQry ="SELECT ml.*,c.city_slug,c.cityname,c.location_logo,ml.location_logo as logo,a.areaname ,hd.bookinginfo FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1
inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_holidaysetup." hd  on FIND_IN_SET(ml.ciid,  hd.center)  and hd.isactive=1 and '".$today."' between start_date and end_date WHERE  ml.isactive=1 and ml.labslug='".$labslug."' and  ml.ciid='".$_SESSION['location']."' ";
*/

$strQry ="SELECT ml.*,c.city_slug,c.cityname,c.location_logo,ml.location_logo as logo,ml.embedmap_url,ml.tollfreeno,a.areaname ,hd.bookinginfo FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1
inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_holidaysetup." hd  on FIND_IN_SET(ml.ciid,  hd.center)  and hd.isactive=1 and '".$today."' between start_date and end_date WHERE  ml.isactive=1 and ml.labslug='".$labslug."' and  ml.ciid='".$_SESSION['location']."' ";


//(case when hd.bookinginfo='1' then 'Yes' else 'No' end) as booking 
	/*$rslt = $db->get_rsltset("SELECT *, DATE_FORMAT(start_date,'%Y-%m-%d') AS disp_start_date, DATE_FORMAT(end_date,'%Y-%m-%d') AS disp_end_date , (case when leaveinfo='1' then 'Yes' else 'No' end) as leaveinfo , (case when bookinginfo='1' then 'Yes' else 'No' end) as booking FROM ".tbl_holidaysetup." WHERE  1=1 and  DATE(start_date) >= '".$start_date."'  and  DATE(end_date) <= '".$end_date."'");*/
 //    echo $strQry; die();
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 
 function getLabDetailsTiming($db,$labid,$labslug){ 	
  
  
 // $strQry ="SELECT DISTINCT mt.*,wf.weeks FROM ".tbl_managelab." ml INNER join ".tbl_managelab_timing." mt on mt.mlid = ml.mlid AND ml.isactive=1 INNER join ".tbl_weeks_fortiming." wf on wf.wid=mt.wid AND wf.isactive=1 WHERE 1=1  and ml.labslug='".$labslug."' and mt.isactive=1 order by ml.mlid asc ";
  
  $strQry ="SELECT DISTINCT mt.*,wf.weeks FROM ".tbl_managelab." ml INNER join ".tbl_managelab_timing." mt on mt.mlid = ml.mlid AND ml.isactive=1 INNER join ".tbl_weeks_fortiming." wf on wf.wid=mt.wid AND wf.isactive=1 WHERE 1=1  and ml.labslug='".$labslug."' and mt.isactive=1 and mt.timing != '-' order by ml.mlid asc ";
  
  /*
 echo   $strQry;
  exit;
  
*/
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
  function getLabDetailsDepartment($db,$labid,$labslug){ 	
 
$strQry ="SELECT GROUP_CONCAT(concat('<li>',department,'</li>') SEPARATOR '' ) as desg FROM ".tbl_department." where FIND_IN_SET (depid,(SELECT depid FROM ".tbl_managelab." WHERE  labslug='".$labslug."' and isactive=1) ) and isactive=1 ORDER BY department asc  ";
  
//SELECT GROUP_CONCAT(department) as desg FROM neu_department where depid in(SELECT depid FROM `neu_managelab` WHERE mlid = 8) and isactive=1 ORDER BY department asc 
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 
   function getLabDetailsSpeciality($db,$labid,$labslug){ 	


$strQry ="SELECT GROUP_CONCAT(concat('<li>',specialty,'</li>') SEPARATOR '' ) as disp_specialty FROM ".tbl_specialty." where FIND_IN_SET (spcid,(SELECT spcid FROM ".tbl_managelab." WHERE labslug='".$labslug."' and isactive=1) ) and isactive=1 ORDER BY specialty asc ";

//SELECT GROUP_CONCAT(department) as desg FROM neu_department where depid in(SELECT depid FROM `neu_managelab` WHERE mlid = 8) and isactive=1 ORDER BY department asc 
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 function getLabDetailsPhone($db,$labid,$labslug){ 	
$strQry ="SELECT GROUP_CONCAT(mll.contry_code, '-',mll.city_code, '-',mll.landline) as landline FROM ".tbl_managelab_landline." mll INNER join ".tbl_managelab." ml on ml.mlid=mll.mlid AND ml.isactive=1 WHERE mll.isactive=1 and  ml.labslug='".$labslug."' and mll.landline!='-' and mll.landline!='0' order by mll.lnid";

 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
function getLabDetailsMobile($db,$labid,$labslug){ 	
$strQry ="SELECT GROUP_CONCAT(mm.contry_code, '-',mm.mobile) as mobile FROM ".tbl_managelab_mobile." mm INNER join ".tbl_managelab." ml on ml.mlid=mm.mlid AND ml.isactive=1 WHERE mm.isactive=1 and  ml.labslug='".$labslug."' and mm.mobile!='-' and mm.mobile!='0' order by mm.mbid";

	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 
 function getPackageDetails($db,$packageid,$packageslug){ 	
 
 		$strQry ="SELECT (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,pm.banner_photo,pm.pmid,pm.packagetitle, pm.packageslug, pm.`aboutpackages`,pm.pdftitle,pc.pdftitle as cpdf,pm.price,pc.meta_title,pc.meta_desc,pc.meta_keyword FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1 WHERE pm.isactive=1 and pm.packageslug='".$packageslug."'  and pc.ciid='".$_SESSION['location']."' ";
	

		
	//	and pc.ciid='".$_SESSION['location']."'
		

	 $resulst=$db->get_a_line($strQry);		
	 
	 
 	 return $resulst;
 } 
 
 function getTestDetails($db,$packageid,$packageslug){ 	
 
 		$strQry ="SELECT t.*, (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.city_slug, d.department FROM ".tbl_testmanagement."  t left join ".tbl_department." d on d.depid=t.depid and d.isactive=1 left join ".tbl_city." c on c.ciid=t.ciid and c.isactive=1	 WHERE t.isactive=1 and t.testslug='".$packageslug."' and  t.ciid='".$_SESSION['location']."' ";
		
		
	
		
		

	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
  function getPackageTestDetails($db,$packageid,$packageslug){ 	
 
 		$strQry ="select tmid,testtitle,testslug from ".tbl_testmanagement." where isactive=1 and FIND_IN_SET (tmid,(SELECT pc.tmid FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 WHERE pm.isactive=1 and pm.pmid='".base64_decode($packageid)."' and pm.packageslug='".$packageslug."') ) ";
		
				
	/*	echo $strQry;
		exit;*/

	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
 #################### Common Cart Flow ####################   
function addtocart($db,$serialData) {	
 	$exact_data = json_decode($serialData); 	
	$cartpid = $exact_data->cartpid;
	//$cartpid = $exact_data->location;
	$cartpid = trim(base64_decode($cartpid));
	
	
	 
	 if($_SESSION['userID'] != ''){
		$userid = $_SESSION['userID']; 
		$cond = " and userid = '".$userid."'";
		//$shipstatus = getUserbillingformat($db,$userid);
	 }else{
		$useridsession = session_id();	
		$userid = 0;
		$cond = " and usersessionid = '".$useridsession."'";	
	//	$shipstatus = 1; 
	 }
	 

	 
	 $ishold = trim($exact_data->ishold);
	 
	$deteleotherlocations =$db->get_a_line("DELETE from ".tbl_addtocart." where center_id !='".$_SESSION['location']."' ".$cond.""); 
	 
	 
	
 	if(!empty($cartpid)){
			
		// get cart count by user based
		$strChkcountuser =$db->get_a_line("select count(*) as tot from ".tbl_addtocart." where productid = '$cartpid' and  product_type = '".$ishold."' ".$cond.""); 
		
		// check cart count by product wise
		$strChkcount ="select shopID from ".tbl_addtocart." where productid = '$cartpid' and product_type = '".$ishold."' ".$cond."  "; 
		$reslt_count = $db->get_a_line($strChkcount);	
		
	
		
		$getcount = $db->get_a_line("select count(*) as tot from ".tbl_addtocart." where 1=1 ".$cond." "); 
				
	if($reslt_count[0] == 0){ 		
	 
			 
			 $str = "INSERT INTO  ".tbl_addtocart." (`productid`, `product_type`,`center_id`,`userid`, `usersessionid`, `createddate`) VALUES ('".$cartpid."', '".$ishold."', '".$_SESSION['location']."','".$userid."', '".$useridsession."', '".date('Y-m-d H:i:s')."')";
 			/*$str = "INSERT INTO ".tbl_addtocart." (productid, categoryid,userid, usersessionid, createddate,ishold,holdamount) 		 
			 select productid, categoryid, subcategoryid, quantity, height, width, length, materialid, conditionid, shipping_india, 1, pakagecharge, insurancecharge, taxvalue, tax_type, '".$userid."', '".$useridsession."','".date('Y-m-d H:i:s')."',price,'".$shipstatus."','".$getholdpro['holdID']."',weight,'".$holdamount."' from ".tbl_product." where productID = '".$cartpid."' ";*/
	
	
			 $rslt = $db->insert($str);	
 			 $lastInserId =$db->lastInsertId();	
			 
			// echo cartTimecheck($db,$userid,1);
			 echo json_encode(array("rslt"=>"1","cart"=>$getcount['tot']+1));  //success		
		}
		else{
			 echo json_encode(array("rslt"=>"2","cart"=>$getcount['tot'],"usercart"=>$strChkcountuser['tot']));  //Already Exist
		}
		
 	}
	else{
		echo json_encode(array("rslt"=>"4"));  //no values
	}
			
}



function UserRegister($db,$serialData) {	
 	$exact_data = json_decode($serialData); 	
	$firstname = $exact_data->user_name;
	$lastname = $exact_data->user_lname;
	$emailid = $exact_data->user_email;
	$mobileno = $exact_data->user_phone;
	$password = $exact_data->user_password; 
	

	
	

 	if(!empty($emailid) && !empty($firstname)) 
	{
		
	
		//check email already exists
		$strChkemail ="select userID from ".tbl_registeruser." where emailid = '".trim($emailid)."' and IsActive != '2' "; 
		$reslt_email = $db->get_a_line($strChkemail);	
	
		if($reslt_email[0] == 0) 
		{
			
		
			//check mobile number already exists
			$strChkmobile ="select userID from ".tbl_registeruser." where mobileno = '".trim($mobileno)."' and IsActive != '2' "; 
			$reslt_mobile = $db->get_a_line($strChkmobile);
			
	
			
			if($reslt_mobile[0] == 0) 
			{

								
			 	/*$str = "insert into ".tbl_registeruser."(firstname,lastname,mobileno, mobileverified, emailid,dateofbirth,gender, password, stateid, cityid, address,membercode, profileimage,pincode, IsActive, CreateDate, countryid, gstno, gstchk) values('".trim(getRealescape($firstname))."','".trim(getRealescape($lastname))."','".trim(getRealescape($mobileno))."','1','".trim($emailid)."','0000-00-00','0','".md5(trim($password))."','".$stateid."','".$cityid."','".getRealescape($address)."','','','','1','".date('Y-m-d H:i:s')."','','','') ";
				*/
					$str = "insert into ".tbl_registeruser."(firstname,lastname,mobileno, mobileverified, emailid,dateofbirth,gender, password, stateid, cityid, address,membercode, profileimage,pincode, IsActive, CreateDate, countryid) values('".trim(getRealescape($firstname))."','".trim(getRealescape($lastname))."','".trim(getRealescape($mobileno))."','1','".trim($emailid)."','0000-00-00','0','".md5(trim($password))."','".$stateid."','".$cityid."','".getRealescape($address)."','','','','1','".date('Y-m-d H:i:s')."','') ";
				
				
				
				$rslt = $db->insert($str);	
 			 	$lastInserId =$db->lastInsertId();		
			 
	
				user_logs($db,$lastInserId,"insert","Registration",$firstname);
	
				
				$saveid='';
				for($x=0;$x<5-(strlen($lastInserId));$x++){
					$saveid .="0";
				}
				
  				
				$db->insert("update ".tbl_registeruser." set membercode='NEUBERG".$saveid.$lastInserId."' where userID='$lastInserId' ");
				 
				
				$db->insert("delete from ".tbl_usertemp." where mobileno = '".trim($mobileno)."'");
				
					
				RegistrationMail($db,$lastInserId);
				
				$sms=sendSMS($mobileno,'Dear '.$firstname.', Thank you for registering with us. To view your reports online, log on to www.neubergdiagnostics.com.');

			
			
			
				$serialuserdata = json_encode(array("user_id"=>$emailid,"user_password"=>trim($password)));
				UserLogin($db,$serialuserdata);
				
			//	echo json_encode(array("rslt"=>"1"));  //no values
										
			 }
			else{
				echo json_encode(array("rslt"=>"5"));  //mobile already exists
			}
			
		}
		else{
			echo json_encode(array("rslt"=>"6"));  //email already exists
		}
	}
	else{
		echo json_encode(array("rslt"=>"4"));  //no values
	}
			
}


###################### user login check ##################
  function UserLogin($db,$serialData) {

 
 	$exact_data = json_decode($serialData); 		
      $StrQry = "select * from ".tbl_registeruser."  where emailid = '".trim($exact_data->user_id)."' and password = '".md5(trim($exact_data->user_password))."' and IsActive = 1  " ; 
	  //   echo  $StrQry	;
	  
	
    $prslt=$db->get_a_line($StrQry); 
// and ishold = 0
	 $db->insert("delete from ".tbl_addtocart." where  DATE(createddate) < DATE(NOW())");
	 
	 
	 


	if(count($prslt) == 0)
	{
       echo json_encode(array("rslt"=>"0")); //Invalid
	}
	else{		 
		$c = 1;
		foreach($prslt as $key => $val){
				$_SESSION[$key] = $val;
		} 	 
		
		 $db->insert("delete from ".tbl_addtocart."  where userid='".$_SESSION['userID']."' and center_id !='".$_SESSION['location']."'");
		
		############### update cart user based ###############
		 $checkcart = $db->get_rsltset("select * from ".tbl_addtocart." where userid='' and usersessionid='".session_id()."' ");
		// $deteleotherlocations =$db->get_a_line("DELETE from ".tbl_addtocart." where center_id !='".$_SESSION['location']."' userid='' and usersessionid='".session_id()."'"); 	
	
		 if(count($checkcart) > 0){ 
			 foreach($checkcart as $getprod){
				  $getpro = $db->get_a_line("SELECT count(*) as tot from ".tbl_addtocart." where productid='".$getprod['productid']."' and userid='".$_SESSION['userID']."'");
				  if($getpro['tot'] == 0){	
 					   $db->insert("update ".tbl_addtocart." set userid='".$_SESSION['userID']."',usersessionid='' where productid='".$getprod['productid']."' and usersessionid='".session_id()."' ");	
					   
					//   echo json_encode(array("rslt"=>"1")); 		
 					   
					//   $db->insert("update ".tbl_carttime." set userid = '".$_SESSION['userID']."' where userid='".session_id()."'");					
				  }else{
					  
					
				 $db->insert("delete from ".tbl_addtocart."  where usersessionid='".session_id()."' and productid='".$getprod['productid']."'");
					//   $db->insert("delete from ".tbl_addtocart."  where userid='".$_SESSION['userID']."' and center_id !='".$_SESSION['location']."'");
					   
					 
				  }
			 } 
		 }
		############### update cart user based end ###############		
 		echo json_encode(array("rslt"=>"1")); 
	}	
}


function RegistrationMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
  $queryuser = "select * from ".tbl_registeruser." where 1=1 and userID =".$userid." ";  
  $userinfo = $db->get_a_line($queryuser); 

  $msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:bold; line-height:normal; color:#000;"> Dear	 <span style=" color:#ce5c28;">'.$userinfo["firstname"].'</span></td>
                                                  </tr>
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">
                                                    
													<p><span style="font-family:verdana,geneva,sans-serif;"><span style="font-size:12px;"><span style="line-height: 1.6em;">Greetings fro minervadiagnostics.com!</span></span></span></p><p><span style="font-family:verdana,geneva,sans-serif;"><span style="font-size:12px;">Thank you for choosing Neuberg Diagnostics (Middle East) as your preferred healthcare partner.  <br/>Your registration details are as below:</span></span></p></td>
                                                  </tr>
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">First Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$userinfo["firstname"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Last Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$userinfo["lastname"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$userinfo["mobileno"].'</td>
                                                          </tr>   
														  
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$userinfo["emailid"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Member Code</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$userinfo["membercode"].'</td>
                                                          </tr>   
                                                          
                                                        </tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>
'; 		

//For Client		
	send_mail($db,TOEMAIL,'Registration with Neuberg Diagnostics (Middle East)',$msg,'registration',STORENAME,$userinfo["emailid"]);

}


function getRealescape($data)
{	
	$escape = 	str_replace("'","\'",$data);
	$escape = 	str_replace('"','\"',$escape);
	return $escape;
}

function user_logs($db,$userid,$operations,$module,$comment){
$created = date('Y-m-d H:i:s');
  $str="insert into ".tbl_registeruser_log." (userid,operations,module,comment,CreatedDate)values('$userid','$operations','$module','$comment','$created')";
 $res=$db->insert($str);
}




############################ Profile page ##################
function getUserprofile($db,$userid){ 


	 $strQry ="select a.* from ".tbl_registeruser." a   where a.IsActive=1 and a.UserID = '".$userid."'";
	 $resulst=$db->get_a_line($strQry);		 
	 return $resulst;
	 
}


############################ getUserDependent page ##################
function getUserDependent($db,$userid){ 


	 $strQry ="select a.* from ".tbl_dependentaddress." a   where a.IsActive=1 and a.UserID = '".$userid."'";

	 $resulst=$db->get_rsltset($strQry);		 
	 return $resulst;
}

function getCountry($db){ 


	 $strQry ="select a.cid,a.countryname from ".tbl_country." a  where a.isactive=1 ";
	 $resulst=$db->get_rsltset($strQry);		 
	 return $resulst;
}

function getCity($db){ 



 //$strQry = "select ciid,cityname from ".tbl_city." where  cid='".COUNTRYCODE."' and isactive = '1' order by ciid";
	$strQry = "select ciid,cityname from ".tbl_city." where isactive = '1' order by cityname asc"; 

	// $strQry ="select a.sid,a.statename from ".tbl_state." a  where a.isactive=1  AND cid='".$countryid['country']."'";
	 
	
	 $resulst=$db->get_rsltset($strQry);	
	
	 	/*$strSelHtml='<option >Select City </option>';
	 foreach($resulst as $val){
		
		 $strSelHtml.="<option value=".$val['ciid']." >".$val['cityname']."</option>";
		 
		 } */
		 	
		  
	 return $resulst;
}

function country_state($db,$countryid){ 


$strQry ="SELECT c.ciid,c.cityname FROM `neu_state`s INNER join `neu_city` c on c.sid=s.sid WHERE c.isactive=1 AND s.isactive=1 and c.cid='".$countryid['country']."' ORDER BY c.cityname ASC";
	// $strQry ="select a.sid,a.statename from ".tbl_state." a  where a.isactive=1  AND cid='".$countryid['country']."' ";
	 
	
	 $resulst=$db->get_rsltset($strQry);	
	
	 	$strSelHtml='<option >Select Location </option>';
	 foreach($resulst as $val){
		
		 $strSelHtml.="<option value=".$val['ciid']." >".$val['cityname']."</option>";
		 
		 } 
		 	
		  	 echo json_encode(array("rslt"=>$strSelHtml));	
	// return $strSelHtml;
}

/*function state_city($db,$data){ 



$strQry = "select ciid,cityname from ".tbl_city." where sid='".$data['state']."'  and cid='".$data['country']."' and isactive = '1' order by ciid";

	// $strQry ="select a.sid,a.statename from ".tbl_state." a  where a.isactive=1  AND cid='".$countryid['country']."'";
	 
	
	 $resulst=$db->get_rsltset($strQry);	
	
	 	$strSelHtml='<option >Select City </option>';
	 foreach($resulst as $val){
		
		 $strSelHtml.="<option value=".$val['ciid']." >".$val['cityname']."</option>";
		 
		 } 
		 	
		  	 echo json_encode(array("rslt"=>$strSelHtml));	
	// return $strSelHtml;
}*/


############################ Country page ##################
/*function getCountry($db){ 


	 $strQry ="select a.cid,a.countryname from ".tbl_country." a  where a.isactive=1 ";
	 $resulst=$db->get_rsltset($strQry);		 
	 return $resulst;
}

function country_state($db,$countryid){ 


	 $strQry ="select a.sid,a.statename from ".tbl_state." a  where a.isactive=1  AND cid='".$countryid."'";
	 
	  echo $strQry;
	 $resulst=$db->get_rsltset($strQry);	
	 	$strSelHtml='';
	 foreach($resulst as $val){
		 $strSelHtml."<option value=".$val['sid']." >".$val['statename']."</option>";
		 
		 } 
	 return $strSelHtml;
}
*/

################ Cart Page ##############
function getCartcount($db){
			 
	 if($_SESSION['userID'] != ''){
		 
		$userid = $_SESSION['userID'];		
		$cond = "  userid = '".$userid."'";
 	 }else{
		$userid = session_id();	
		$cond = "   usersessionid = '".$userid."'";	 
 	 }
	 
	  //(a.ishold IN(0,2,5,7) )
 	/* $getcount = $db->get_a_line("select count(*) as tot from ".tbl_addtocart." a inner join ".tbl_product." b on b.productID = a.productid and (b.IsActive = 1 or b.IsActive = 4) where    ".$cond." "); */
	
	
	// echo "select count(*) as tot from ".tbl_addtocart." where    ".$cond." ";
	
	$getcount = $db->get_a_line("select count(*) as tot from ".tbl_addtocart." where    ".$cond." ");
	
	return $getcount['tot'];
}

function getCartcount_guest($db){
			 
	
		$userid = session_id();	
		$cond = "   usersessionid = '".$userid."'";	 
 	
	  //(a.ishold IN(0,2,5,7) )
 	/* $getcount = $db->get_a_line("select count(*) as tot from ".tbl_addtocart." a inner join ".tbl_product." b on b.productID = a.productid and (b.IsActive = 1 or b.IsActive = 4) where    ".$cond." "); */
	
	
	// echo "select count(*) as tot from ".tbl_addtocart." where    ".$cond." ";
	
	$getcount = $db->get_a_line("select count(*) as tot from ".tbl_addtocart." where    ".$cond." ");
	
	return $getcount['tot'];
}



function removecart($db,$serialData) {	
	 if($_SESSION['userID'] != ''){
		$userid = $_SESSION['userID']; 
		$cond = " and userid = '".$userid."'";
	 }else{
		$useridsession = session_id();	
		$userid = session_id();	
		$cond = " and usersessionid = '".$useridsession."'";	 
	 }
	 
 	$exact_data = json_decode($serialData); 	
	$shopid = $exact_data->shopid;
	/*$productid = $exact_data->productid;
	$type = $exact_data->type;*/
	
	
	$db->insert("delete from ".tbl_addtocart." where shopID = '".base64_decode($shopid)."' ".$cond."");
	
	$getcount = $db->get_a_line("select count(*) as tot from ".tbl_addtocart." where 1=1 ".$cond." ");
	/*if($getcount['tot'] == 0){
			$db->insert("delete from ".tbl_carttime." where userid = '".$userid."' ");
	}*/
	
	echo json_encode(array("rslt"=>"1","cart"=>$getcount['tot'])); 
}



################ Cart Page ##############
function getCartItemsPackages($db){
			 
	 if($_SESSION['userID'] != ''){
		$userid = $_SESSION['userID']; 
		$cond = "and ac.userid = '".$userid."'";
 	 }else{
		$userid = session_id();	
		$cond = " and ac.usersessionid = '".$userid."'";	 
 	 }
	 
	  //(a.ishold IN(0,2,5,7) )
 	/* $getcount = $db->get_a_line("select count(*) as tot from ".tbl_addtocart." a inner join ".tbl_product." b on b.productID = a.productid and (b.IsActive = 1 or b.IsActive = 4) where    ".$cond." "); */
	
	




	$getcartpackage = $db->get_rsltset("select pm.packagetitle,ac.product_type,ac.shopID,ac.userid,ac.productid,pm.price from ".tbl_addtocart." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	
	return $getcartpackage;
}


function getCartTests($db){
			 
	 if($_SESSION['userID'] != ''){
		$userid = $_SESSION['userID']; 
		$cond = "and ac.userid = '".$userid."'";
 	 }else{
		$userid = session_id();	
		$cond = " and ac.usersessionid = '".$userid."'";	 
 	 }
	 
	  //(a.ishold IN(0,2,5,7) )
 	/* $getcount = $db->get_a_line("select count(*) as tot from ".tbl_addtocart." a inner join ".tbl_product." b on b.productID = a.productid and (b.IsActive = 1 or b.IsActive = 4) where    ".$cond." "); */
	




	$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.shopID,ac.userid,ac.productid,tm.price from ".tbl_addtocart." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
	
	
	
	
	return $getCartTests;
}
function getLocationLabDetails($db){


	$getLocationLabDetails = $db->get_rsltset("select DISTINCT ap.areaname, ap.apid from ".tbl_managelab." ml inner join ".tbl_areapost." ap on ap.ciid=ml.ciid and ap.isactive=1 and ap.apid=ml.apid where 1=1 and ml.isactive=1 and ml.ciid='".$_SESSION['location']."' order by ap.areaname asc");



//echo "select mlid,labname,address,nearby from ".tbl_managelab." where 1=1 and  isactive=1 and ciid= '".$_SESSION['location']."'";

	
	return $getLocationLabDetails;
}


  function getArea($db,$para){ 	

   
     $strQry ="select apid,areaname from ".tbl_areapost." where 1=1 and  isactive=1 and ciid= '".$para."'";
	
		  
		  
	 $resulst=$db->get_rsltset($strQry);	
	 
 	return $resulst;
 } 
 



 
  function getcartArea($db,$filter){ 	
  $strHtml ='';
   
     $strQry ="select mlid,labname,address,nearby from ".tbl_managelab." where 1=1 and  isactive=1 and apid= '".$filter['area']."'";

		  
		  
	 $cartarea=$db->get_rsltset($strQry);	
	   if(count($cartarea)>0){
		   $chk_bx='';
		   if(count($cartarea)=='1'){
			   $chk_bx='checked';
			   }
		   
		   			  foreach($cartarea as $area){ 
	 	  $strHtml .=' <div class="input-wrap">
                                                        <input class="input-choice jsrequired" type="radio" id="lab" name="lab" value="'.$area['mlid'].'"  '.$chk_bx.' >                                           
														              <span>'.$area['labname'].'<br/>'.$area['address'].'<br/>'.$area['nearby'].'</span>
                                                        </input>
                                                    </div>';	
		  
					  }
	   }
	   	 echo json_encode(array("arealist"=>$strHtml));	
 	// return $resulst;
 } 
 
 
 function getcartLabTiming($db,$filter){ 	
 
 


   
     $strQry ="SELECT mt.tid,mt.timing,wf.weeks FROM ".tbl_managelab_timing." mt INNER join ".tbl_managelab." ml on ml.mlid=mt.mlid and mt.isactive=1 INNER join ".tbl_weeks_fortiming."  wf on wf.wid=mt.wid and wf.isactive=1 WHERE 1=1 and mt.isactive=1 and mt.mlid='".$filter['lab']."' order by wf.weeks asc";
	 
	
	
		  
	 $labTiming=$db->get_rsltset($strQry);	
	   if(count($labTiming)>0){
		    $strHtml ='<option value="">Select Timings</option>';
		   			  foreach($labTiming as $timing){ 
	 	  $strHtml .=' <option value="'.$timing['tid'].'">'.$timing['timing'].' - '.$timing['weeks'].'</option>';	
		  
					  }
	   }
	   	 echo json_encode(array("prefered_time"=>$strHtml));	
 	// return $resulst;
 } 
 
 
 function getlabAddres($db,$filter){
	 	
$labdetails=$db->get_a_line("SELECT  ml.mlid, ml.labname,ml.address,ml.nearby,c.countryname,s.statename,ct.cityname,a.areaname,c.cid,s.sid,ct.ciid,a.apid FROM ".tbl_managelab." ml INNER join ".tbl_country." c on c.cid=ml.cid and c.isactive=1 INNER join ".tbl_state." s on s.sid=ml.sid and s.isactive=1 INNER join ".tbl_city." ct on ct.ciid=ml.ciid and ct.isactive=1 INNER join ".tbl_areapost." a on a.apid=ml.apid and a.isactive=1 WHERE 1=1 and ml.isactive=1 and ml.mlid ='".$_REQUEST['lab']."'");	


		

$_SESSION['country']=$labdetails['cid'];
		$_SESSION['state']=$labdetails['sid'];
		$_SESSION['city']=$labdetails['ciid'];
		$_SESSION['lab_details']=$labdetails['labname'].'<br/>'.$labdetails['address'].'<br/>'.$labdetails['nearby'].'<br/>'.$labdetails['areaname'];

	
		
		
		
		$getTiming =$db->get_a_line("SELECT mt.tid,mt.timing,wf.weeks FROM ".tbl_managelab_timing." mt INNER join ".tbl_managelab." ml on ml.mlid=mt.mlid and mt.isactive=1 INNER join ".tbl_weeks_fortiming."  wf on wf.wid=mt.wid and wf.isactive=1 WHERE 1=1 and mt.isactive=1 and mt.tid='".$_SESSION['prefered_time']."'");
		
		$strHtml =' <div class="cart_summary clearfix">
                                                <p class="title">Patient Details</p>
                                                <div class="patient_details_wrapper patient_name">
                                                    <p class="title">Patient Name</p>
                                                    <div class="field_details">
                                                        <p class="detailed_content">
                                                            <span class="">'.$_SESSION['fname'].' '.$_SESSION['lname'].'</span>
                                                            <input class="hidden_input" type="hidden" />
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="patient_details_wrapper patient_phone">
                                                    <p class="title">Phone</p>
                                                    <div class="field_details">
                                                        <p class="detailed_content">
                                                            <span class="">'. $_SESSION['phone'].'</span>
                                                            <input class="hidden_input" type="hidden" />
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="patient_details_wrapper patient_mail">
                                                    <p class="title">Email</p>
                                                    <div class="field_details">
                                                        <p class="detailed_content">
                                                            <span class="">'.$_SESSION['email'].'</span>
                                                            <input class="hidden_input" type="hidden" />
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="patient_details_wrapper address">
                                                    <p class="title">Address</p>
                                                    <div class="field_details">
                                                        <div class="detailed_content">
                                                            <address>
                                                                '.$_SESSION['address'].'
                                                                <address>
                                                                    <input class="hidden_input" type="hidden" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>';
											
											if($_SESSION['home_vist']==1){
												   $strHtml .='<div class="cart_summary clearfix ">
                                                <p class="title">Home Visit : Selected</p>
											                                             
                                            </div> ';
											
											
											
											$strHtml .='<div class="cart_summary clearfix lab_details">
                                                <p class="title">Details</p>
                                                
                                                <div class="patient_details_wrapper lab_phone">
                                                    <p class="title">Date</p>
                                                    <div class="field_details">
                                                        <p class="detailed_content">
                                                            <span class="">'.$_SESSION['prefered_date'].'</span>
                                                            <input class="hidden_input" type="hidden" />
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="patient_details_wrapper lab_direction">
                                                   <p class="title">Timing</p>
                                                    <div class="field_details">
                                                        <p class="detailed_content">
                                                            <span class="">'.$_SESSION['prefered_time'].'</span>
                                                            <input class="hidden_input" type="hidden" />
                                                        </p>
                                                    </div>
                                                </div>                                                
                                            </div>';
												
												}
												else{
											
											$_SESSION['prefered_time']=$getTiming['timing'].' - '.$getTiming['weeks'];
                                            
                                    $strHtml .='<div class="cart_summary clearfix lab_details">
                                                <p class="title">Lab Details</p>
                                                <div class="patient_details_wrapper lab_address">
                                                    <p class="title">Name</p>
                                                    <div class="field_details">
                                                        <div class="detailed_content">
                                                            <address>'. $_SESSION['lab_details'].'
                                                                <address>
                                                                    <input class="hidden_input" type="hidden" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="patient_details_wrapper lab_phone">
                                                    <p class="title">Date</p>
                                                    <div class="field_details">
                                                        <p class="detailed_content">
                                                            <span class="">'.$_SESSION['prefered_date'].'</span>
                                                            <input class="hidden_input" type="hidden" />
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="patient_details_wrapper lab_direction">
                                                   <p class="title">Timing</p>
                                                    <div class="field_details">
                                                        <p class="detailed_content">
                                                            <span class="">'.$_SESSION['prefered_time'].'</span>
                                                            <input class="hidden_input" type="hidden" />
                                                        </p>
                                                    </div>
                                                </div>                                                
                                            </div>';
											
												}
                                            
											
												if($_SESSION['payment_mode']==1){
												   $strHtml .='<div class="cart_summary clearfix ">
                                                <p class="title">Payment Option : Online Payment</p>
											                                             
                                            </div> '; }
											else if($_SESSION['payment_mode']==2){
												   $strHtml .='<div class="cart_summary clearfix ">
                                                <p class="title">Payment Option : Cash on Service</p>
											                                             
                                            </div> '; }
											else{
												
												}
		
	

/*	$getLocationLabDetails = $db->get_rsltset("select DISTINCT ap.areaname, ap.apid from ".tbl_managelab." ml inner join ".tbl_areapost." ap on ap.ciid=ml.ciid and ap.isactive=1 where 1=1 and ml.isactive=1 and ml.ciid='".$_SESSION['location']."' order by ap.areaname asc");


//echo "select mlid,labname,address,nearby from ".tbl_managelab." where 1=1 and  isactive=1 and ciid= '".$_SESSION['location']."'";

*/

	echo json_encode(array("rslt"=>"1", "rst_bind"=>$strHtml)); 
	/*if($labdetails['mlid']!='' &&  $_SESSION['lab_details']!=''){
		
		//echo '1';
		echo json_encode(array("rslt"=>"1", "rst_bind"=>$strHtml)); 
		}
		else{
		//	echo '2';
			echo json_encode(array("rslt"=>"2")); 
			}*/

}

 function AddOrder($db){

$getPayment_details =$db->get_a_line("select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'");
  
  //if($getPayment_details['merchant_id']!=''){
	// echo $_SESSION['payment_mode']; 
	   if($_SESSION['payment_mode']==1){
$check_pay='1';  //Go For Payment 
	  }
	  else{
		  $check_pay='2';  //Go For Payment
		  }
		  
		/*  echo $check_pay;
		  exit;*/
	 
	 if($_SESSION['userID']!=''){
		 
		if($_SESSION['home_vist']=='1'){
			 
			 $lab_area=$db->get_a_line("SELECT  * from  ".tbl_city." where isactive=1 and ciid ='".$_SESSION['location']."'");	
			 
		
		 $_SESSION['country']=$lab_area['cid'];
		$_SESSION['state']=$lab_area['sid'];
		$_SESSION['city']=$lab_area['ciid'];
		$_SESSION['lab_details']='';
			 }
		 
		 	 if($_SESSION['prefered_date']=='0000-00-00'){
			 
			 	echo json_encode(array("rslt"=>4));
				
				//Date missing
			
			 }else if($_SESSION['prefered_time']==''){
				 	echo json_encode(array("rslt"=>5));
					//prefered_time missing
			 } else if($_SESSION['dob']=='0000-00-00'){
				 echo json_encode(array("rslt"=>6));
				 	//dob missing
				 }
				 
				 else if($_SESSION['fname']=='' || $_SESSION['lname']=='' || $_SESSION['email']=='' || $_SESSION['phone']=='' ){
				 echo json_encode(array("rslt"=>10));
				 	//dob missing
				 }
			 else{
				 
				 
				 
	
				
	$str = " INSERT INTO ".tbl_booking_payment." (`country_id`, `state_id`, `city_id`, `area_id`, `lab_id`, `booking_for`, `fname`, `lname`, `email`, `phone`, `dob`, `address`, `gender`,home_vist, `prefered_date`, `prefered_time`, `payment_status`, `userid`,`payment_mode`,`check_booking`,`createddate`) VALUES ('".getRealescape($_SESSION['country'])."', '".getRealescape($_SESSION['state'])."','".getRealescape($_SESSION['city'])."', '".getRealescape($_SESSION['area'])."', '".getRealescape($_SESSION['lab'])."','".getRealescape($_SESSION['booking_for'])."', '".getRealescape($_SESSION['fname'])."', '".getRealescape($_SESSION['lname'])."', '".getRealescape($_SESSION['email'])."',  '".getRealescape($_SESSION['phone'])."', '".getRealescape($_SESSION['dob'])."', '".getRealescape($_SESSION['address'])."','".getRealescape($_SESSION['gender'])."','".getRealescape($_SESSION['home_vist'])."','".getRealescape($_SESSION['prefered_date'])."','".getRealescape($_SESSION['prefered_time'])."' , '1', '".$_SESSION['userID']."','".$_SESSION['payment_mode']."', '".getRealescape($check_pay)."', '".date('Y-m-d H:i:s')."')";
	
	
			
				$rslt = $db->insert($str);	
 			 	$lastInserId =$db->lastInsertId();
				
				
				
				if($lastInserId){
					//booking mail
				//	$sms=sendSMS($_SESSION['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
				
				 
		
		
					$get_cart= "SELECT * FROM ".tbl_addtocart." WHERE 1=1 and `userid`='".$_SESSION['userID']."'";
					
					$cart_details = $db->get_rsltset($get_cart);	
					
					if($cart_details){
						 $total_booking_amount=0;
						foreach($cart_details as $cart){
							
							
							if($cart['product_type']=='PACKAGE'){
								
								 $get_package_details=$db->get_a_line("SELECT  * from  ".tbl_packagemanagement." where isactive=1 and pmid ='".$cart['productid']."'  ");	
								 if($get_package_details){
								$rslt = $db->insert("INSERT INTO ".tbl_booking_payment_info." (`bookingid`, `productid`, `product_name`, `product_type`,`price`, `userid`, `createddate`) VALUES ( '".$lastInserId."', '". $get_package_details['pmid']."', '". $get_package_details['packagetitle']."', '". $cart['product_type']."', '". $get_package_details['price']."', '".$_SESSION['userID']."','".date('Y-m-d H:i:s')."')");	
								
								 $total_booking_amount +=$get_package_details['price'];
							}
								
								}
								
								
								if($cart['product_type']=='TEST'){
									
									 $get_test_details=$db->get_a_line("SELECT  * from  ".tbl_testmanagement." where isactive=1 and tmid ='".$cart['productid']."'  ");	
								 if($get_test_details){
								$rslt = $db->insert("INSERT INTO ".tbl_booking_payment_info." (`bookingid`, `productid`, `product_name`,`product_type`,`price`, `userid`, `createddate`) VALUES ( '".$lastInserId."', '". $get_test_details['tmid']."', '". $get_test_details['testtitle']."', '". $cart['product_type']."', '". $get_test_details['price']."', '".$_SESSION['userID']."','".date('Y-m-d H:i:s')."')");	
								$total_booking_amount +=$get_test_details['price'];
							}
										
								}
								
						}
						$total_amt= number_format((float)$total_booking_amount, 2, '.', '');
						
						$db->insert("UPDATE ".tbl_booking_payment." SET `total_amount` = '".$total_amt."' WHERE `bookingid` = '".$lastInserId."'");
								
				$phone= $_SESSION['phone'];
							
							//Mail
						//	  sendBookingemail($db,$lastInserId);
						
		unset($_SESSION['booking_for']);
		unset($_SESSION['fname']);
		unset($_SESSION['lname']);
		unset($_SESSION['email']);
		unset($_SESSION['phone']);
		unset($_SESSION['dob']);
		unset($_SESSION['address']);
		unset($_SERVER['gender']);
		unset($_SESSION['area']);
		unset($_SESSION['lab']);
		unset($_SESSION['lab_details']);
		unset($_SESSION['country']);
		unset($_SESSION['state']);
		unset($_SESSION['city']);
		unset($_SESSION['prefered_date']);
		unset($_SESSION['prefered_time']);
		unset($_SESSION['home_vist']);
		unset($_SESSION['payment_mode']);
		
		
		
		//sucess
		
		
		$db->insert("delete from ".tbl_addtocart." where  userid= '".$_SESSION['userID']."'");
	
		
			// $db->insert("delete from ".tbl_addtocart." where  userid= '".$_SESSION['userID']."'");
			 
			 if($check_pay=='1'){
				
				  $_SESSION['access_id'] = $lastInserId;
				paymentRedirectDynamicBooking($db,$lastInserId);
			echo json_encode(array("rslt"=>"1")); 
				 
				 }else{
				 //Mail
						  sendBookingemail($db,$lastInserId);
								sendSMS($phone,'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
						  echo json_encode(array("rslt"=>"10")); 
					//	  exit;
				 }
				 
		
		
			}else{
			//Empty cart 
			echo json_encode(array("rslt"=>"2"));  
			}
		
					}
	 }
	 
	  }
	 
	 else{
		 
		 	echo json_encode(array("rslt"=>"3"));  
		 // no session loged in
		 }
 }
 
 
 
  function AddOrderGuest($db,$para){
  $getPayment_details =$db->get_a_line("select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'");
  
 /* var_dump($para);
  exit;*/
  
  
 
  
  /*if($getPayment_details['merchant_id']!=''){*/
  
  // Check whether payment got 
  if($para['payment_mode']=='1'){
  
$check_pay='1';  //Go For Payment 
	  }
	  else{
		  $check_pay='2';  //Go For Payment
		  }
				 
$useridsession = session_id();		
				
	$str = " INSERT INTO ".tbl_guest_booking_payment." ( `city_id`, `fname`, `lname`, `email`, `phone`, `user_session_id`,`payment_mode` ,`check_booking`,`payment_status`, `createddate`) VALUES ('".getRealescape($_SESSION['location'])."', '".getRealescape($para['fname'])."', '".getRealescape($para['lname'])."', '".getRealescape($para['email'])."',  '".getRealescape($para['phone'])."', '".getRealescape($useridsession)."','".getRealescape($para['payment_mode'])."','".getRealescape($check_pay)."','1', '".date('Y-m-d H:i:s')."')";
	
	
				
				$rslt = $db->insert($str);	
 			 	$lastInserId =$db->lastInsertId();
				
				
				
				if($lastInserId){
					//booking mail
					//$sms=sendSMS($para['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
				
				 
		
		
					$get_city= "SELECT * FROM ".tbl_addtocart." WHERE 1=1 and `usersessionid`='".$useridsession."'";
					
					$cart_details = $db->get_rsltset($get_city);	
				
					if($cart_details){
						$total_booking_amount=0;
						foreach($cart_details as $cart){
							
							if($cart['product_type']=='PACKAGE'){
								
								 $get_package_details=$db->get_a_line("SELECT  * from  ".tbl_packagemanagement." where isactive=1 and pmid ='".$cart['productid']."'  ");	
								 if($get_package_details){
								$rslt = $db->insert("INSERT INTO ".tbl_guestbooking_payment_info." (`bookingid`, `productid`,`product_name`,`product_type`,`price`, `user_session_id`, `createddate`) VALUES ( '".$lastInserId."', '". $get_package_details['pmid']."',  '". $get_package_details['packagetitle']."', '". $cart['product_type']."', '". $get_package_details['price']."', '".$useridsession."','".date('Y-m-d H:i:s')."')");	
								
								 $total_booking_amount +=$get_package_details['price'];
							}
								
								}
								
								
								if($cart['product_type']=='TEST'){
									
									 $get_test_details=$db->get_a_line("SELECT  * from  ".tbl_testmanagement." where isactive=1 and tmid ='".$cart['productid']."'  ");	
								 if($get_test_details){
									
								$rslt = $db->insert("INSERT INTO ".tbl_guestbooking_payment_info." (`bookingid`, `productid`, `product_name`, `product_type`,`price`, `user_session_id`, `createddate`) VALUES ( '".$lastInserId."', '". $get_test_details['tmid']."', '". $get_test_details['testtitle']."', '". $cart['product_type']."', '". $get_test_details['price']."', '".$useridsession."','".date('Y-m-d H:i:s')."')");	
								$total_booking_amount +=$get_test_details['price'];
							}
										
								}
								
							/*	$rslt = $db->insert("INSERT INTO ".tbl_guestbooking_info." (`bookingid`, `productid`, `product_type`, `user_session_id`, `createddate`) VALUES ( '".$lastInserId."', '". $cart['productid']."', '". $cart['product_type']."', '".$useridsession."','".date('Y-m-d H:i:s')."')");	*/
						
							}
						$total_amt= number_format((float)$total_booking_amount, 2, '.', '');
							$db->insert("UPDATE ".tbl_guest_booking_payment." SET `total_amount` = '".$total_amt."' WHERE `bookingid` = '".$lastInserId."'");
							
						
	
		//sucess
			 $db->insert("delete from ".tbl_addtocart." where  usersessionid= '".$useridsession."'");
		
			 
			 if($check_pay=='1'){
				
				  $_SESSION['access_id'] = $lastInserId;
			paymentRedirectDynamicGuestBooking($db,$lastInserId);
			echo json_encode(array("rslt"=>"1")); 
				 
				 }else{
				 //Mail
				   	sendSMS($para['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
						  sendGuestBookingemail($db,$lastInserId);
						  echo json_encode(array("rslt"=>"10")); 
					//	  exit;
				 }
			 
			
				 	
							  
		
			
			}else{
			//Empty cart 
			echo json_encode(array("rslt"=>"2"));  
			}
		
					}
	
	 
 }
 
 
 function saveHomeVisit($db,$filter){
	 
	 
 if($_SESSION['userID'] != ''){
		$userid = $_SESSION['userID']; 
		$useridsession='';
		$cond_for_cust = " and userid = '".$userid."'";
		//$shipstatus = getUserbillingformat($db,$userid);
	 }else{
		$useridsession = session_id();	
		$userid = 0;
		$cond_for_cust = " and usersessionid = '".$useridsession."'";	
	//	$shipstatus = 1; 
	 }
	 
	
	 $check_items= "SELECT count(shopID) as cnt FROM ".tbl_addtocart." WHERE 1=1 $cond_for_cust";
					
					$get_items_incart = $db->get_a_line($check_items);	
					if($get_items_incart['cnt']<1){
						echo json_encode(array("rslt"=>20));
						exit;
			//Prefered Date
						
						}
	
	
	
	if($filter['prefered_date'] == ''|| $filter['prefered_date'] == 'undefined') { 
	$filter['prefered_date'] = '0000-00-00';


}else{
	$tempdatep=explode("/",$filter['prefered_date']);
$prefered_date=$tempdatep[2].'-'.$tempdatep[1].'-'.$tempdatep[0];
	$filter['prefered_date'] = date('Y-m-d',strtotime($prefered_date));
	
}


if($filter['dob'] == '' || $filter['dob'] == 'undefined') { 
$filter['dob'] = '0000-00-00';

}else{
$tempdate=explode("-",$filter['dob']);
$dob=$tempdate[2].'-'.$tempdate[1].'-'.$tempdate[0];
	$filter['dob'] = date('Y-m-d',strtotime($dob));
}

		if($filter['dob']=='0000-00-00'){
			echo json_encode(array("rslt"=>4));
			//Prefered Date
			
			}
		
		if($filter['prefered_date']=='0000-00-00'){
			echo json_encode(array("rslt"=>3));
			//Prefered Date
			
			}
			
		else if($filter['prefered_time']==''){
			echo json_encode(array("rslt"=>2));
			//Prefered Time
			}
			
			else if(getRealescape($filter['fname'])==''|| getRealescape($filter['lname'])=='' || getRealescape($filter['email'])=='' || getRealescape($filter['phone'])==''){
			echo json_encode(array("rslt"=>10));
			//Prefered Time
			}



else{
	
	
	$getPayment_details =$db->get_a_line("select * from ".tbl_city."  where isactive=1 and ciid='".$_SESSION['location']."'");
  
 /* var_dump($filter);
  exit;*/
  
  
 
  
  /*if($getPayment_details['merchant_id']!=''){*/
  
  // Check whether payment got 
  if($filter['payment_mode']=='1'){
  
$check_pay='1';  //Go For Payment 
	  }
	  else{
		  $check_pay='2';  //Go For Payment
		  }
		  
		  
		  	/*	  App Track*/
				    if($filter['apptrack']=='mobileapp'){
  
  					$_SESSION['apptrack'] = 1;
	  					}else{
							$_SESSION['apptrack'] = 0;
							}
	  
		  /*	  App Track*/
		  
		  
		/*   $userid='';
		   $useridsession='';
		   
		if($_SESSION['userID']!=''){
			  $userid = $_SESSION['userID'];
			  } else{
				$useridsession = session_id();	  
				  }
				 */
	
	$dob = date('Y-m-d',strtotime($filter['dob']));	
	$prefered_date = date('Y-m-d',strtotime($filter['prefered_date']));	
	//print_r($_REQUEST);
	$str = " INSERT INTO ".tbl_home_visit_payment." ( `city_id`, `fname`, `lname`, `email`, `phone`, `gender`, `dob`, `address`, `prefered_date`, `prefered_time`, `user_session_id`,`userid`,`payment_mode` ,`check_booking`,`payment_status`, `mobile_appuser`,`createddate`) VALUES ('".getRealescape($_SESSION['location'])."', '".getRealescape($filter['fname'])."', '".getRealescape($filter['lname'])."', '".getRealescape($filter['email'])."',  '".getRealescape($filter['phone'])."', '".getRealescape($filter['gender'])."', '".$dob."', '".getRealescape($filter['address'])."', '".$prefered_date."', '".getRealescape($filter['prefered_time'])."', '".getRealescape($useridsession)."','".getRealescape($userid)."','".getRealescape($filter['payment_mode'])."','".getRealescape($check_pay)."','1', '".$_SESSION['apptrack']."', '".date('Y-m-d H:i:s')."')";
	//
	//echo "<br>".$str;exit;
	
				
				$rslt = $db->insert($str);	
 			 	$lastInserId =$db->lastInsertId();
				
				
				
				if($lastInserId){
					//booking mail
					//$sms=sendSMS($filter['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
				
				 
		
		
					$get_city= "SELECT * FROM ".tbl_addtocart." WHERE 1=1 $cond_for_cust";
					
					$cart_details = $db->get_rsltset($get_city);	
				
					if($cart_details){
						$total_booking_amount=0;
						foreach($cart_details as $cart){
							
							if($cart['product_type']=='PACKAGE'){
								
								 $get_package_details=$db->get_a_line("SELECT  * from  ".tbl_packagemanagement." where isactive=1 and pmid ='".$cart['productid']."'  ");	
								 if($get_package_details){
								$rslt = $db->insert("INSERT INTO ".tbl_home_visit_payment_info." (`bookingid`, `productid`,`product_name`, `product_type`,`price`, `user_session_id`, `userid`,`createddate`) VALUES ( '".$lastInserId."', '". $get_package_details['pmid']."', '". $get_package_details['packagetitle']."', '". $cart['product_type']."', '". $get_package_details['price']."', '".$useridsession."','".getRealescape($userid)."','".date('Y-m-d H:i:s')."')");	
								
								 $total_booking_amount +=$get_package_details['price'];
							}
								
								}
								
								
								if($cart['product_type']=='TEST'){
									
									 $get_test_details=$db->get_a_line("SELECT  * from  ".tbl_testmanagement." where isactive=1 and tmid ='".$cart['productid']."'  ");	
								 if($get_test_details){
									
								$rslt = $db->insert("INSERT INTO ".tbl_home_visit_payment_info." (`bookingid`, `productid`,`product_name`, `product_type`,`price`, `user_session_id`,`userid`, `createddate`) VALUES ( '".$lastInserId."', '". $get_test_details['tmid']."', '". $get_test_details['testtitle']."', '". $cart['product_type']."', '". $get_test_details['price']."', '".$useridsession."','".getRealescape($userid)."','".date('Y-m-d H:i:s')."')");	
								$total_booking_amount +=$get_test_details['price'];
							}
										
								}
								
							/*	$rslt = $db->insert("INSERT INTO ".tbl_guestbooking_info." (`bookingid`, `productid`, `product_type`, `user_session_id`, `createddate`) VALUES ( '".$lastInserId."', '". $cart['productid']."', '". $cart['product_type']."', '".$useridsession."','".date('Y-m-d H:i:s')."')");	*/
						
							}
						$total_amt= number_format((float)$total_booking_amount, 2, '.', '');
							$db->insert("UPDATE ".tbl_home_visit_payment." SET `total_amount` = '".$total_amt."' WHERE `bookingid` = '".$lastInserId."'");
							
						
	
		//sucess
			 $db->insert("delete from ".tbl_addtocart." where  1=1 $cond_for_cust");
		
			 
			 if($check_pay=='1'){
				
				  $_SESSION['access_id'] = $lastInserId;
				  
				  
		
		  
			paymentRedirectDynamicHomeVisitPayment($db,$lastInserId);
			echo json_encode(array("rslt"=>"1")); 
				 
				 }else{
				 //Mail
				 sendHomeVisitPaymentemail($db,$lastInserId);
					sendSMS($filter['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
						  echo json_encode(array("rslt"=>"10")); 
					//	  exit;
				 }
			 
			
				 	
							  
		
			
			}else{
			//Empty cart 
			echo json_encode(array("rslt"=>"2"));  
			}
		
					}
					
						
						 
}
	
	}
 
 
 function checkUserOrder($db) {	
 	$reslt_user = $db->get_a_line("select userID from ".tbl_registeruser."    where 1=1 and userid = '".trim($_SESSION['userID'])."'");


	 
	 if($reslt_user['userID'] != ''){
		 
	
	
		$reslt_user_cart = $db->get_a_line("select  count(*) as tot from ".tbl_addtocart."    where 1=1 and userid = '".$reslt_user['userID']."'");
		
		
		if($reslt_user_cart['tot']>0){
			echo json_encode(array("rslt"=>"1"));  //no values
			
			}
			else{
					echo json_encode(array("rslt"=>"3"));  //no values
				}
		//$shipstatus = getUserbillingformat($db,$userid);
	
	 	}
	else{
		echo json_encode(array("rslt"=>"2"));  //no values
	}

 	
}


function getCarrerLocations($db){ 	
   
     $strQry ="select DISTINCT c.ciid,c.cityname from ".tbl_city." c inner join ".tbl_postjob." pj on pj.ciid = c.ciid and c.IsActive=1 where c.isactive=1 order by c.cityname";
	 
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
 function getCarrerFunctions($db){ 	
   
    $strQry ="select DISTINCT jf.JobId,jf.JobName from ".tbl_jobfunction." jf inner join ".tbl_postjob." pj on pj.jobfunction = jf.JobId and jf.IsActive=1 where jf.isactive=1 order by jf.JobName";

	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
  function getJobDetails($db,$jobid){ 	
  
  $today=date('Y-m-d H:i:s');
  
   
     $strQry ="select pj.*,jf.JobName,c.cityname from ".tbl_postjob." pj  inner join  ".tbl_city." c on pj.ciid = c.ciid and c.isactive=1 inner join ".tbl_jobfunction." jf on pj.jobfunction = jf.JobId and jf.IsActive=1 where pj.IsActive=1 and pj.jobcodeurl='".trim($jobid)."' ";
  


//(case when hd.bookinginfo='1' then 'Yes' else 'No' end) as booking 
	/*$rslt = $db->get_rsltset("SELECT *, DATE_FORMAT(start_date,'%Y-%m-%d') AS disp_start_date, DATE_FORMAT(end_date,'%Y-%m-%d') AS disp_end_date , (case when leaveinfo='1' then 'Yes' else 'No' end) as leaveinfo , (case when bookinginfo='1' then 'Yes' else 'No' end) as booking FROM ".tbl_holidaysetup." WHERE  1=1 and  DATE(start_date) >= '".$start_date."'  and  DATE(end_date) <= '".$end_date."'");*/
     
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 
 /*						/******************* Feature Story Start ************************/

function getFeaturestoriesList($db,$LIMIT,$storeID,$code,$filter=null) {
	
	 
	 
	 if($LIMIT != ''){ $LIMITS = " LIMIT 0,".$LIMIT."";}
	 if($code != ''){ $checkid = " and storycode = '".$code."'";}
	 
	if($filter['year'] != '') { $year = " and YEAR(storydate) ='".$filter['year']."'";}	
	if($filter['month'] != ''){ $month = " and MONTH(storydate) ='".$filter['month']."'";}	
	
	$limtstr="";
	$ordpag = '';
	if($filter['action'] == 'pagination'){
		if(isset($filter['page']))
	    $LIMITS=" limit ".(((int)$filter['page']-1)*$LIMIT).", $LIMIT ";
	}
	//if($filter['action'] == 'pagination' || $filter['action'] == 'filter')	 {

	/*}
	else{
	  $ordpag = 'storyid desc';
	}*/
	
		$ordpag = 'storydate desc,storyid desc';
 $strQry1 = "select storyid,storytitle,storydate,description,storyurl,storycode from ".tbl_story." where   IsActive = 1  ".$year." ".$month."  ".$checkid."   order by $ordpag";
	 
	  $rsltMenu1=$db->get_rsltset($strQry1);	
     $strQry = "select storyid,storytitle,storydate,description,storyurl,storycode from ".tbl_story." where   IsActive = 1  ".$year." ".$month."  ".$checkid."   order by $ordpag ".$LIMITS."";
	
	
	//echo $strQry;
	//exit;
	 $rsltMenu=$db->get_rsltset($strQry);	
	  
	  
    $storyid='';
	if(isset($filter['page']) && $filter['page']==1 && count($rsltMenu)>0  ){
			$storyid=$rsltMenu[0]['storyid']; 		
	}
		
	if($filter['action'] == 'pagination' || $filter['action'] == 'filter')	 {
		if(count($rsltMenu)>0){
			$strHtml ='';	
			$dots = '';$description = '';
			
			foreach($rsltMenu as $storyval)	{ 
			
		//	if(strlen(strip_tags($storyval['description'])) > 150){ $dots = '...';}

		//	$description = utf8_encode($storyval['description']);
			
			 if(strlen(strip_tags(($storyval['description']))) > 150){ $desp= substr(strip_tags(($storyval['description'])),0,100).'...';}else{$desp= strip_tags(($storyval['description']));}
			   
			//  echo $desp;
			
		$strHtml .=' <div class="stories_card">
                            <a href="'.BASE_URL.'stories_details/'.utf8_encode($storyval['storycode']).'">
                                <div class="card_wrapper">
                                    <div class="stories_date"><span class="post_date">  '. date('d',strtotime($storyval['storydate'])).'<span> '.date('M',strtotime($storyval['storydate'])).'
							'. date('Y',strtotime($storyval['storydate'])).'</span></div>
                                    <div class="card_title">
                                        <span class="title stories_title">'.utf8_encode($storyval['storytitle']).'</span>
                                    </div>
                                    <div class="stories_disp">
                                        <p>'.$desp.'</p>
                                    </div>
                                </div>
                            </a>
                        </div>';	

	/*$strHtml .=' <div class="stories_card">
                            <a href="'.BASE_URL.'stories_details/'.$storyval['storycode'].'">
                                <div class="card_wrapper">
                                    <div class="stories_date"><span class="post_date">  '. date('d',strtotime($storyval['storydate'])).'<span> '.date('M',strtotime($storyval['storydate'])).'
							'. date('Y',strtotime($storyval['storydate'])).'</span></div>
                                    <div class="card_title">
                                        <span class="title stories_title">'.utf8_encode($storyval['storytitle']).'</span>
                                    </div>
                                    <div class="stories_disp">
                                        <p>'.substr(str_replace(array("'", "'", "&quot;"), "",utf8_encode($storyval['description'])),0,150).$dots.'</p>
                                    </div>
                                </div>
                            </a>
                        </div>';*/
  
        
			}
				echo json_encode(array("oppcnt"=>count($rsltMenu),"maincount" => count($rsltMenu1),"story_cont"=>$strHtml));	
			}
			else
			{
				echo json_encode(array("oppcnt"=>count($rsltMenu),"story_cont"=>' <div class="no-data-found"><p>No record Found</p></div>'));	
			}
	  }
	  else
	  {
		  return $rsltMenu;	
	  }
}


function getfeatureyear($db,$storeId){


	  $strQry = "select DISTINCT YEAR(`storydate`) as year from ".tbl_story." where  IsActive = 1  order by storydate ";
	  
  	 $resulst1=$db->get_rsltset($strQry);	
	 
	 return $resulst1;
}



function getfeatureyearNews($db,$storeId){


	  $strQry = "select DISTINCT YEAR(`pressdate`) as year from ".tbl_pressrelease." where  IsActive = 1  order by pressdate ";
	  
  	 $resulst1=$db->get_rsltset($strQry);	
	 
	 return $resulst1;
}





									/******************* Press Release Start ************************/
 

function getpressreleaseList($db,$LIMIT,$storeID,$code,$filter=null) {
	
	
	 
	 if($LIMIT != ''){ $LIMITS = " LIMIT 0,".$LIMIT."";}
	 
	 if($code != ''){ $checkid = " and presscode = '".$code."'";}
	 
 	
	if($filter['year'] != '') { $year = " and YEAR(pressdate) ='".$filter['year']."'";}	
	if($filter['month'] != ''){ $month = " and MONTH(pressdate) ='".$filter['month']."'";}	
	
	
	$limtstr="";
	if($filter['action'] == 'pagination'){
		if(isset($filter['page']))
	    $LIMITS=" limit ".(((int)$filter['page']-1)*$LIMIT).", $LIMIT ";
	}
	  
     /*$strQry = "select pressid,presstitle,pressdate,description,presscode,imagename from ".tbl_pressrelease." where   IsActive = 1 and  1=1   ".$year." ".$month."  ".$checkid."   order by pressdate,pressid desc ".$LIMITS."";*/
	 
	 $strQry = "select pressid,presstitle,pressdate,description,presscode,imagename from ".tbl_pressrelease." where   IsActive = 1 and  1=1   ".$year." ".$month."  ".$checkid."   order by pressdate desc ".$LIMITS."";
	 
	 
	 $rsltMenu=$db->get_rsltset($strQry);	
	
	  
	  
    $pressid='';
	if(isset($filter['page']) && $filter['page']==1 && count($rsltMenu)>0  ){
			$pressid=$rsltMenu[0]['pressid']; 		
	}
		
	if($filter['action'] == 'pagination' || $filter['action'] == 'filter')	 {
		if(count($rsltMenu)>0){
			$strHtml ='';	
			foreach($rsltMenu as $storyval)	{ 
			
			$strHtml .='<div class="stories_card">
                           <a data-fancybox="gallery" rel="fancybox-button"  href="'.img_base_url.'press/'.$storyval['imagename'].'">
                                <div class="card_wrapper">
                                    <div class="stories_thumb">
                                        <img src="'.img_base_url.'press/'.$storyval['imagename'].'" alt=""
                                        />
                                    </div>
                                </div>
                                <div class="stories_date">
                                    <span class="post_date">'. date('d',strtotime($storyval['pressdate'])).'<span> '.date('M',strtotime($storyval['pressdate'])).'
							'. date('Y',strtotime($storyval['pressdate'])).'</span>
                                </div>
                                <div class="card_title">
                                    <span class="title stories_title">'.$storyval['presstitle'].'</span>
                                </div>
                            </a>
                        </div>';

	
			
  /*  <div class="col-xs-12 news-detail-wrapper no-padding">
			<div class="col-lg-2 col-md-2 col-sm-12 col-xs-12 no-padding-left no-padding-mobile">
				<div class="date-month">
					<h1>
                  '. date('d',strtotime($storyval['pressdate'])).'<span> '.date('M',strtotime($storyval['pressdate'])).'
							'. date('Y',strtotime($storyval['pressdate'])).'</span> 
					</h1>
				</div>
			</div>
			<div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 no-padding-right news-detail-content no-padding-mobile">
				<a href=""> 
					<h2>'.$storyval['presstitle'].'</h1>
					<p>'.$storyval['description'].'</p>
					<a href="'.BASE_URL.'pressrelease/'.$storyval['presscode'].'" class="readmore-btn">
							<span class="readmore-inner">
								<span>Read more</span>
							</span>
							<span class="read-arrow"></span>
					</a>
				</a>	
			</div>
		</div>	
			<div class="light-grey-hr"></div>	*/
		 
        
			}
				echo json_encode(array("oppcnt"=>count($rsltMenu),"storyid"=>$pressid,"story_cont"=>$strHtml));	
			}
			else
			{
			echo json_encode(array("oppcnt"=>count($rsltMenu),"storyid"=>$pressid,"story_cont"=>' <div class="no-data-found"><p>No record Found</p></div>'));	
			}
	  }
	  else
	  {
		  return $rsltMenu;	
	  }
}




//News / initiative
function getNewsInitiativeList($db,$LIMIT,$storeID,$for,$code,$filter=null) {
	

	 
	 if($LIMIT != ''){ $LIMITS = " LIMIT 0,".$LIMIT."";}
	 
	 if($code != ''){ $checkid = " and eventcode = '".$code."'";}
	 
 	
	if($filter['year'] != '') { $year = " and YEAR(newsdate) ='".$filter['year']."'";}	
	if($filter['month'] != ''){ $month = " and MONTH(newsdate) ='".$filter['month']."'";}	
	
	
	$limtstr="";
	if($filter['action'] == 'pagination'){
		if(isset($filter['page']))
	    $LIMITS=" limit ".(((int)$filter['page']-1)*$LIMIT).", $LIMIT ";
	}
	  
	//  if($filter['action'] == 'pagination' || $filter['action'] == 'filter')	 {
	$ordpag = 'newsdate desc,newsid desc';
	/*}
	else{
	  $ordpag = 'newsid desc';
	}*/
	
	 $strQry1 = "select  newsid,eventtitle,newsdate,description,eventurl,eventvideourl,eventcode,newsimage from ".tbl_news." where 1=1 ".$year." ".$month."  and IsActive = 1  and  1=1  ".$checkid."   order by $ordpag  ";
	
	
	 
	 $rsltMenu1=$db->get_rsltset($strQry1);	
	  
	  
    	   $strQry = "select   newsid,eventtitle,newsdate,description,eventurl,eventvideourl,eventcode,newsimage from ".tbl_news." where 1=1 ".$year." ".$month."  and IsActive = 1  and  1=1  ".$checkid."   order by $ordpag  ".$LIMITS."";
		   
		  
	 $rsltMenu=$db->get_rsltset($strQry);	
	  
	  
    $newsid='';
	if(isset($filter['page']) && $filter['page']==1 && count($rsltMenu)>0  ){
			$newsid=$rsltMenu[0]['newsid']; 		
	}
		
	if($filter['action'] == 'pagination' || $filter['action'] == 'filter')	 {
		if(count($rsltMenu)>0){
			$strHtml ='';	
			$dots = '';
			
			foreach($rsltMenu as $newsval)	{ 
			$description ='';
			
			if(strlen(strip_tags($newsval['description'])) > 300){ $dots = '...';}
			$description = strip_tags($newsval['description']);
			
			
			

	$strHtml .='<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
						<div class="newsevents-single">
                  <div class="newsevents-inner">
                    <a href="'.BASE_URL.'newsdetail/'.$newsval['eventcode'].'">
                 
                      <div class="eventimg">';
					  
					//  if (file_exists(img_base_url.'news/medium/'.$newsval['newsimage'] )) {
						
							  if (getimagesize(img_base_url.'news/medium/'.$newsval['newsimage'])!== false) {
					  
					  
                       	$strHtml .=' <img src="'.img_base_url.'news/medium/'.$newsval['newsimage'].'" class="img-responsive" alt="news">';
						
					  }else{
						     	$strHtml .=' <img src="'.img_base_url.'news/noimage.jpg" class="img-responsive" alt="news">';
					  }
                       	$strHtml .='</div>

                      <div class="detail-container">
                        <div class="date-container">   '. date('d',strtotime($newsval['newsdate'])).'<span> '.date('M',strtotime($newsval['newsdate'])).''.date('Y',strtotime($newsval['newsdate'])).'</div>
                        <div class="inner-title">'.str_replace("'","",$newsval['eventtitle']).'</div>
                        <div class="detail-content">'.substr(str_replace(array("'", "'", "&quot;"), "",strip_tags($newsval['description'])),0,300).$dots.'
                        </div>
                      </div>
                    </a>
                  </div>
                </div>
					</div>';
					
						
        
			}
			
			
				echo json_encode(array("oppcnt"=>count($rsltMenu),"newsid"=>$newsid,"maincount" => count($rsltMenu1),"news_cont"=>$strHtml));	
			}
			else
			{
				echo json_encode(array("oppcnt"=>count($rsltMenu),"newsid"=>$newsid,"news_cont"=>'<div class="no-data-found"><p>No record Found</p></div>'));	
			}
	  }
	  else
	  {
		  return $rsltMenu;	
	  }
}
 
 
 
//Events / initiative
function getEventsInitiativeList($db,$LIMIT,$storeID,$for,$code,$filter=null) {
	

	 
	 if($LIMIT != ''){ $LIMITS = " LIMIT 0,".$LIMIT."";}
	 
/*	 if($code != ''){ $checkid = " and n.eventcode = '".$code."'";}
	 
 	
	if($filter['year'] != '') { $year = " and YEAR(n.startson) ='".$filter['year']."'";}	
	if($filter['month'] != ''){ $month = " and MONTH(n.startson) ='".$filter['month']."'";}	
	
*/	

	 if($code != ''){ $checkid = " and eventcode = '".$code."'";}
	 
 	
	if($filter['year'] != '') { $year = " and YEAR(startson) ='".$filter['year']."'";}	
	if($filter['month'] != ''){ $month = " and MONTH(startson) ='".$filter['month']."'";}	
	

	$limtstr="";
	if($filter['action'] == 'pagination'){
		if(isset($filter['page']))
	    $LIMITS=" limit ".(((int)$filter['page']-1)*$LIMIT).", $LIMIT ";
	}
	  
	//  if($filter['action'] == 'pagination' || $filter['action'] == 'filter')	 {
//	$ordpag = 'n.startson desc,n.newseventid desc';
	
		$ordpag = 'startson desc,newseventid desc';
	/*}
	else{
	  $ordpag = 'newsid desc';
	}*/
	
	/* $strQry1 = "select DISTINCT  n.newseventid,n.eventtitle,n.startson,n.description,n.eventurl,n.eventvideourl,n.eventcode,nm.imgname from ".tbl_news_events." n  inner join ".tbl_newseventimage." nm  on nm.newseventid=n.newseventid and nm.IsActive=1 where 1=1 ".$year." ".$month."  and n.IsActive = 1  and  1=1  ".$checkid."   order by $ordpag ";*/
	
	 $strQry1 = "newseventid,eventtitle,startson,description,eventurl,eventvideourl,eventcode,newsimage,meta_title,meta_keyword,meta_desc from ".tbl_news_events." where 1=1 ".$year." ".$month."  and IsActive = 1  and  1=1  ".$checkid."   order by $ordpag ";

	 $rsltMenu1=$db->get_rsltset($strQry1);	
	  
	  
	  
    	   $strQry = "select newseventid,eventtitle,startson,description,eventurl,eventvideourl,eventcode,newsimage,meta_title,meta_keyword,meta_desc from ".tbl_news_events." where 1=1 ".$year." ".$month."  and IsActive = 1  and  1=1  ".$checkid."   order by $ordpag  ".$LIMITS."";
	  /*
    	   $strQry = "select DISTINCT  n.newseventid,n.eventtitle,n.startson,n.description,n.eventurl,n.eventvideourl,n.eventcode,nm.imgname from ".tbl_news_events." n  inner join ".tbl_newseventimage." nm  on nm.newseventid=n.newseventid and nm.IsActive=1 where 1=1 ".$year." ".$month."  and n.IsActive = 1  and  1=1  ".$checkid."   order by $ordpag  ".$LIMITS."";*/
		   
		  
		  
	 $rsltMenu=$db->get_rsltset($strQry);	
	  
	  
    $newsid='';
	if(isset($filter['page']) && $filter['page']==1 && count($rsltMenu)>0  ){
			$newsid=$rsltMenu[0]['newseventid']; 		
	}
		
	if($filter['action'] == 'pagination' || $filter['action'] == 'filter')	 {
		if(count($rsltMenu)>0){
			$strHtml ='';	
			$dots = '';
			
			foreach($rsltMenu as $newsval)	{ 
			$description ='';
			
			if(strlen(strip_tags($newsval['description'])) > 300){ $dots = '...';}
			$description = strip_tags($newsval['description']);
			
			
	/*Detail View		
	<a href="'.BASE_URL.'eventdetail/'.$newsval['eventcode'].'">
	Detail View*/
	
	$strHtml .='<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
						<div class="newsevents-single">
                  <div class="newsevents-inner">
                    
					<a data-fancybox="gallery" data-fancybox-group="button-34" rel="news-gallery" 
							href="'.img_base_url.'events/large/'.$newsvals['newsimage'].'">
                      <div class="eventimg">';
					  
					//  if (file_exists(img_base_url.'events/medium/'.$newsval['newsimage'] )) {
						  //if (getimagesize(img_base_url.'events/medium/'.$newsval['newsimage'])!== false) {
					  
					  
                       	$strHtml .=' <img src="'.img_base_url.'events/medium/'.$newsval['newsimage'].'" class="img-responsive" alt="news">';
						
					 // }else{
						     	//$strHtml .=' <img src="'.img_base_url.'events/noimage.jpg" class="img-responsive" alt="news">';
					  //}
                       	$strHtml .='</div>

                      <div class="detail-container">
                        <div class="date-container">   '. date('d',strtotime($newsval['startson'])).'<span> '.date('M',strtotime($newsval['startson'])).''.date('Y',strtotime($newsval['startson'])).'</div>
                        <div class="inner-title">'.str_replace("'","",$newsval['eventtitle']).'</div>
                        <div class="detail-content">'.substr(str_replace(array("'", "'", "&quot;"), "",strip_tags($newsval['description'])),0,300).$dots.'
                        </div>
                      </div>
                    </a>
                  </div>
                </div>
					</div>';
					
						
        
			}
			
			
				echo json_encode(array("oppcnt"=>count($rsltMenu),"newsid"=>$newsid,"maincount" => count($rsltMenu1),"news_cont"=>$strHtml));	
			}
			else
			{
				echo json_encode(array("oppcnt"=>count($rsltMenu),"newsid"=>$newsid,"news_cont"=>'<div class="no-data-found"><p>No record Found</p></div>'));	
			}
	  }
	  else
	  {
		  return $rsltMenu;	
	  }
}
 
 
 function getnewyear($db,$for,$storeId){
	

	  $strQry = "select DISTINCT YEAR(`newsdate`) as year from ".tbl_news." where  IsActive = 1  order by newsdate ";
	  
  	 $resulst1=$db->get_rsltset($strQry);	
	 
	 return $resulst1;
}

function getNewsImage($db,$newsid) {
	$strQry = "(select imgname from ".tbl_newsimage." where newsid = '".$newsid."' and IsActive = '1' order by imgorder asc) UNION ALL  (select newsimage from ".tbl_news." where newsid = '".$newsid."' and IsActive = '1')";
	$rsltMenu=$db->get_rsltset($strQry);	
	return $rsltMenu;	
}


function geteventyear($db,$for,$storeId){
	

	  $strQry = "select DISTINCT YEAR(`startson`) as year from ".tbl_news_events." where  IsActive = 1 order by startson ";

	
	  
  	 $resulst1=$db->get_rsltset($strQry);	
	 
	 return $resulst1;
}

function getEventsImage($db,$newsid) {
	$strQry = "(select imgname from ".tbl_newseventimage." where newseventid = '".$newsid."' and IsActive = '1' order by imgorder asc) UNION ALL  (select newsimage from ".tbl_news_events." where newseventid = '".$newsid."' and IsActive = '1')";
	$rsltMenu=$db->get_rsltset($strQry);	
	return $rsltMenu;	
}


  function getTestDepartment($db,$testid,$testslug){ 	


$strQry ="SELECT GROUP_CONCAT(concat('<li>',department,'</li>') SEPARATOR '' ) as disp_department FROM ".tbl_department." where FIND_IN_SET (depid,(SELECT depid FROM ".tbl_testmanagement." WHERE tmid='".base64_decode($testid)."' and testslug='".$testslug."' and isactive=1) ) and isactive=1 ORDER BY department asc ";

//SELECT GROUP_CONCAT(department) as desg FROM neu_department where depid in(SELECT depid FROM `neu_managelab` WHERE mlid = 8) and isactive=1 ORDER BY department asc 
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 function getTestSpecialty($db,$testid,$testslug){ 	


$strQry ="SELECT GROUP_CONCAT(concat('<li>',specialty,'</li>') SEPARATOR '' ) as disp_specialty FROM ".tbl_specialty." where FIND_IN_SET (spcid,(SELECT spcid FROM ".tbl_testmanagement." WHERE tmid='".base64_decode($testid)."' and testslug='".$testslug."' and isactive=1) ) and isactive=1 ORDER BY specialty asc ";

//SELECT GROUP_CONCAT(department) as desg FROM neu_department where depid in(SELECT depid FROM `neu_managelab` WHERE mlid = 8) and isactive=1 ORDER BY department asc 
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 function getTestCondition($db,$testid,$testslug){ 	


$strQry ="SELECT GROUP_CONCAT(concat('<li>',conditionname,'</li>') SEPARATOR '' ) as disp_conditionname FROM ".tbl_conditions." where FIND_IN_SET (codid,(SELECT codid FROM ".tbl_testmanagement." WHERE tmid='".base64_decode($testid)."' and testslug='".$testslug."' and isactive=1) ) and isactive=1 ORDER BY conditionname asc ";


//SELECT GROUP_CONCAT(department) as desg FROM neu_department where depid in(SELECT depid FROM `neu_managelab` WHERE mlid = 8) and isactive=1 ORDER BY department asc 
	 $resulst=$db->get_a_line($strQry);		 
 	 return $resulst;
 } 
 
 
  function getTestList($db,$testid,$testslug,$count){ 
 $Limit='';
 if($count!=''){
	 $Limit="limit 0,$count ";
	 }	
	 
	 $cond='';
	 
	 $checkprod='';
	  if($testid!=''){
	 $checkprod=" and t.testslug!='".$testslug."' ";
	 }	
	 
	 if($_SESSION['location']!='' ){
	
	$cond='and t.ciid="'.$_SESSION['location'].'"';
	
	//$explodedeptid=explode(",",$depid);
	//$cond.=' and FIND_IN_SET('.trim($filter['filter_location']).',  p.usetype_id)';
		}
	

	 		$strQry ="SELECT t.*, (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.city_slug, d.department FROM ".tbl_testmanagement." t left join ".tbl_department." d on d.depid=t.depid and d.isactive=1 left join ".tbl_city." c on c.ciid=t.ciid and c.isactive=1 WHERE t.isactive=1  $checkprod $cond order by t.tmid Desc $Limit";
			
			
	
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
 function getPackageList($db,$locationname,$packageslug,$count){ 


 $Limit='';
 if($count!=''){
	 $Limit="limit 0,$count ";
	 }	
	 
	
	 
	 $checkprod='';
	  if($packageslug!=''){
	 $checkprod="  and pm.packageslug!='".$packageslug."' ";
	 }	
	 

	
	$cond='';
	//type of use
	
	
	if($_SESSION['location']!='' ){
	
	$cond.=' and pc.ciid="'.$_SESSION['location'].'"';
	
	//$explodedeptid=explode(",",$depid);
	//$cond.=' and FIND_IN_SET('.trim($filter['filter_location']).',  p.usetype_id)';
		}
		else{
			$cond.=' and pc.ciid="1"';}
	

	 		$strQry ="SELECT DISTINCT (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.city_slug, pm.banner_photo,pm.pmid,pm.packagetitle, pm.packageslug,pm.pdftitle, pm.`aboutpackages`,pm.pdftitle,pc.pdftitle as cpdf,pm.price FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1 WHERE pm.isactive=1  $checkprod $cond ORDER BY pm.packagetitle ASC $Limit";
	
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
 
 /*function getNewsList($db,$count){ 
 $Limit='';
 if($count!=''){
	 $Limit="limit 0,$count ";
	 }	
	 
	 $ordpag = 'newsdate desc,newsid desc';
	
			$strQry = "select newsid,eventtitle,newsdate,description,eventurl,eventvideourl,eventcode,newsimage from ".tbl_news." where IsActive = 1  and  1=1  order by $ordpag  ".$Limit."";
			
			
			
	
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 */
 
 function getNewsList($db,$count){ 
 $Limit='';
 if($count!=''){
	 $Limit="limit 0,$count ";
	 }	
	 
	 $ordpag = 'startson desc,newseventid desc';
	
			$strQry = "select * from ".tbl_news_events." where IsActive = 1  and  1=1  order by $ordpag  ".$Limit."";
			
			
			
	
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
  function getSearch($db,$search){ 
  
	 $packagelocation='';
	 $testlocation='';
	 $managelocation='';
	 
	 $packagecount=0;
	 $testcount=0;
	 $labcount=0;
	 $totcount=0;
	 
	 
	if($_SESSION['location']!='' ){
	$packagelocation=' and pc.ciid="'.$_SESSION['location'].'"';
	$testlocation=' and t.ciid="'.$_SESSION['location'].'"';
	$lablocation=' and ml.ciid="'.$_SESSION['location'].'"';
 	}
	
	
	
	//Package list
	
		$packagestr ="SELECT  (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.city_slug,pm.banner_photo,pm.pmid,pm.packagetitle, pm.packageslug, pm.`aboutpackages`,pm.pdftitle,pm.price FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1 WHERE pm.isactive=1 $packagelocation and (pm.packagetitle LIKE '%".$search['s']."%' or pm.aboutpackages LIKE '%".$search['s']."%') ORDER BY pm.packagetitle ASC ";
		
		

	
	
	 $packageslist=$db->get_rsltset($packagestr);	
	 if($packageslist){
	 $packagecount=count($packageslist);
	 }
	 
	//Test list

	
	$teststr ="SELECT (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,d.department,c.city_slug,t.tmid,t.testtitle,t.testslug,t.nal_code,t.test_code,t.shedule,t.tat,t.lis_code,t.method,t.specimen,t.price FROM ".tbl_testmanagement." t left join ".tbl_department." d on d.depid=t.depid and d.isactive=1 left join ".tbl_city." c on c.ciid=t.ciid and c.isactive=1 WHERE t.isactive=1 $testlocation and (t.testtitle LIKE '%".$search['s']."%' or t.testcomponents LIKE '%".$search['s']."%'  or d.department LIKE '%".$search['s']."%') ORDER BY t.testtitle ASC ";
	
	  
	//echo $teststr;
/*	
	$teststr ="SELECT tmid,testtitle,testslug,testtype,pretestinfo,reportingtime FROM ".tbl_testmanagement." WHERE isactive=1 $testlocation and (testtitle LIKE '%".$search['s']."%' or testoverview LIKE '%".$search['s']."%' or testcomponents LIKE '%".$search['s']."%') ORDER BY testtitle ASC ";*/


			
	 $testlist=$db->get_rsltset($teststr);	
	 if($testlist){
	 $testcount=count($testlist);
	 }
	 
	 
	//Lab list
	
	/*$labstr ="SELECT ml.mlid,ml.labname,ml.nearby,ml.labslug,c.cityname,a.areaname FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1 inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1  WHERE  ml.isactive=1 $lablocation and (ml.labname LIKE '%".$search['s']."%' or ml.nearby LIKE '%".$search['s']."%' or a.areaname LIKE '%".$search['s']."%' or c.cityname LIKE '%".$search['s']."%' ) order by ml.labname asc ";*/
	
	$labstr ="SELECT c.city_slug,ml.mlid,ml.labname,ml.nearby,ml.labslug,c.cityname,a.areaname,ml.location_logo as logo,c.location_logo,ml.latitude,ml.longitude,ml.googlemap_url FROM ".tbl_managelab." ml inner join ".tbl_city." c on  ml.ciid=c.ciid AND c.isactive=1 inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1  WHERE  ml.isactive=1 $lablocation and (ml.labname LIKE '%".$search['s']."%' or ml.nearby LIKE '%".$search['s']."%' or a.areaname LIKE '%".$search['s']."%' or c.cityname LIKE '%".$search['s']."%' ) order by ml.labname asc ";
	
	 $lablist=$db->get_rsltset($labstr);	
	 
	  if($lablist){
	 $labcount=count($lablist);
	 }
	 

	 
	 if( $packagecount !=0 || $testcount  !=0 || $labcount  !=0 ){

		 	  $today=date('Y-m-d H:i:s')	;	
		 $search_query ="INSERT INTO ".tbl_search_history." (`search_key`, `location`,  `userid`, `createddate`) VALUES ('".getRealescape($search['s'])."', '".$_SESSION["location"]."','".$_SESSION["userID"]."', '".$today."')";
		 
		   $db->insert($search_query); 
	 }
	 
	 	


	 $totcount=$packagecount+$testcount+$labcount;

 $resulst=array("labs"=>$lablist,"labcount"=>$labcount,"package"=>$packageslist,"packagecount"=>$packagecount,"test"=>$testlist,"testcount"=>$testcount,"totcount" => $totcount,"seach_key"=>getRealescape($search['s']) );
	 
	 	 
 	 return $resulst;
 } 
 
 
 function getSerachKey($db){ 	
   
     $strQry ="SELECT search_key,COUNT(*) as cnt FROM ".tbl_search_history." where location='".$_SESSION['location']."' GROUP BY search_key order by cnt desc limit 0,6";
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
 
 
  function updateMembers($db,$data){ 	
   

 //    $exact_data = json_decode($data);

	
	$firstname = trim($data['firstname']);
	$lastname = trim($data['lastname']);
	$emailid = trim($data['emailid']);
	$mobileno = trim($data['mobileno']);
	$address = trim($data['address']);
	$gender = trim($data['gender']);
	/*$dob = date('Y-m-d',strtotime($data['dob']));
	
	echo $dob;
	exit;*/
	
	$tempdate=explode("-",$data['dob']);
$dob=$tempdate[2].'-'.$tempdate[1].'-'.$tempdate[0];
	$dob = date('Y-m-d',strtotime($dob));

	//$password = $exact_data->user_password; 
	
	

 	if(!empty($emailid) && !empty($firstname)) 
	{
		//check email already exists
		$strChkemail ="select userID from ".tbl_registeruser." where emailid = '".$emailid."' and IsActive != '2'  and userID !='".$_SESSION['userID']."'"; 
		$reslt_email = $db->get_a_line($strChkemail);	
	
		if($reslt_email[0] == 0) 
		{
			//check mobile number already exists
			$strChkmobile ="select userID from ".tbl_registeruser." where mobileno = '".$mobileno."' and IsActive != '2' and userID !='".$_SESSION['userID']."'"; 
			$reslt_mobile = $db->get_a_line($strChkmobile);
			
	
			
			if($reslt_mobile[0] == 0) 
			{

					$strQry ="UPDATE ".tbl_registeruser." SET firstname = '".getRealescape($firstname)."',lastname = '".getRealescape($lastname)."', mobileno = '".getRealescape($mobileno)."',`emailid` = '".getRealescape($emailid)."',`address` = '".getRealescape($address)."' ,`dateofbirth` = '".$dob."',`gender` = '".getRealescape($gender)."' WHERE `userID` = '".$_SESSION['userID']."'";			
		
				
				
	
				$rslt = $db->insert($strQry);	
 			 
			 
	
		user_logs($db,$_SESSION['userID'],"Update","Registration User",$firstname);
	
			
			
			
				
				echo json_encode(array("rslt"=>"1"));  //no values
										
			 }
			else{
				echo json_encode(array("rslt"=>"5"));  //mobile already exists
			}
			
		}
		else{
			echo json_encode(array("rslt"=>"6"));  //email already exists
		}
	}
	else{
		echo json_encode(array("rslt"=>"4"));  //no values
	}
 } 
 
 

  function getBookingDetails($db,$data){ 	
   
    /* $strBasicDetail ="SELECT b.bookingid,concat(b.fname,'',b.lname) as name, ml.labname,DATE_FORMAT(b.prefered_date, '%d/%m/%Y') as pdate,WEEKDAY(b.prefered_date) as pday FROM ".tbl_booking." b inner join ".tbl_managelab." ml on ml.mlid =b.lab_id and ml.isactive=1 WHERE b.userid =".$data." ORDER by b.bookingid desc";*/
	 
/*	 $strBasicDetail ="SELECT DISTINCT  b.bookingid,concat(b.fname,'',b.lname) as name,b.email,b.phone, ml.labname,ml.mlid, ml.labname,ml.address,ml.nearby, DATE_FORMAT(b.prefered_date, '%d/%m/%Y') as pdate, WEEKDAY(b.prefered_date) as pday, GROUP_CONCAT(concat('<li>',pm.packagetitle,'</li>') SEPARATOR '' ) as package , GROUP_CONCAT(concat('<li>',t.testtitle,'</li>') SEPARATOR '' ) as test , GROUP_CONCAT(DISTINCT concat(mla.contry_code,'-',mla.city_code,'-',mla.landline) SEPARATOR ',' ) as landline , GROUP_CONCAT(DISTINCT concat(mm.contry_code,'-',mm.mobile) SEPARATOR ',' ) as mobile,mt.timing,wf.weeks,a.areaname,b.address as caddress  FROM ".tbl_booking." b INNER join ".tbl_booking_info." bi on b.bookingid=bi.bookingid inner join ".tbl_managelab." ml on ml.mlid =b.lab_id and ml.isactive=1 inner join ".tbl_managelab_timing." mt on mt.mlid= ml.mlid  and mt.isactive=1 INNER join ".tbl_weeks_fortiming."  wf on wf.wid=mt.wid and wf.isactive=1  inner join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_managelab_landline." mla on mla.mlid=ml.mlid and mla.isactive=1 left join ".tbl_managelab_mobile." mm on mm.mlid=ml.mlid and mm.isactive=1 left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST'  WHERE b.userid =".$data." group by b.bookingid ,mla.lnid, mm.mbid ORDER by b.bookingid desc";*/


/*$strBasicDetail ="SELECT DISTINCT b.check_booking,(CASE
    WHEN b.payment_status = 1 THEN 'Payment Failed'
    WHEN b.payment_status = 2 THEN 'Payment Received'
    ELSE 'Payment Failed'
END) as pstatus,b.bookingid,b.payment_status,ct.currency, b.total_amount,b.prefered_time,b.home_vist,b.bookingid,concat(b.fname,'',b.lname) as name,b.email,b.phone, ml.labname,ml.mlid, ml.labname,ml.address,ml.nearby, DATE_FORMAT(b.prefered_date, '%d/%m/%Y') as pdate, WEEKDAY(b.prefered_date) as pday, GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',pm.packagetitle,'</span><span class=\"item_price\">', ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) as package , GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',t.testtitle,'</span><span class=\"item_price\">',ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) as test , GROUP_CONCAT(DISTINCT concat(mla.contry_code,'-',mla.city_code,'-',mla.landline) SEPARATOR ',' ) as landline , GROUP_CONCAT(DISTINCT concat(mm.contry_code,'-',mm.mobile) SEPARATOR ',' ) as mobile,mt.timing,wf.weeks,a.areaname,b.address as caddress,ml.latitude,ml.longitude,ml.googlemap_url,ml.googlemap  FROM ".tbl_booking_payment." b INNER join ".tbl_booking_payment_info." bi on b.bookingid=bi.bookingid left join ".tbl_managelab." ml on ml.mlid =b.lab_id and ml.isactive=1 left join ".tbl_managelab_timing." mt on mt.mlid= ml.mlid  and mt.isactive=1 left join ".tbl_weeks_fortiming."  wf on wf.wid=mt.wid and wf.isactive=1  left join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_managelab_landline." mla on mla.mlid=ml.mlid and mla.isactive=1 left join ".tbl_managelab_mobile." mm on mm.mlid=ml.mlid and mm.isactive=1 left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST' left join ".tbl_city." ct  on ct.ciid=b.city_id  WHERE b.userid =".$data." group by b.bookingid ,mla.lnid, mm.mbid ORDER by b.bookingid desc";*/

///20-sep-2019
/*$strBasicDetail ="SELECT DISTINCT b.payment_transaction,b.check_booking,(CASE
    WHEN b.payment_status = 1 THEN 'Payment Failed'
    WHEN b.payment_status = 2 THEN 'Payment Received'
    ELSE 'Payment Failed'
END) as pstatus,(CASE
    WHEN b.payment_mode = 1 THEN 'Online Payment'
    WHEN b.payment_mode = 2 THEN 'Cash on Service'
    ELSE ''
END) as payment_mode_details,b.bookingid,b.payment_status,ct.currency, b.total_amount,b.prefered_time,b.home_vist,b.bookingid,concat(b.fname,'',b.lname) as name,b.email,b.phone, ml.labname,ml.mlid, ml.labname,ml.address,ml.nearby, DATE_FORMAT(b.prefered_date, '%d/%m/%Y') as pdate, WEEKDAY(b.prefered_date) as pday, GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',pm.packagetitle,'</span><span class=\"item_price\">', ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) as package , GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',t.testtitle,'</span><span class=\"item_price\">',ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) as test , GROUP_CONCAT(DISTINCT concat(mla.contry_code,'-',mla.city_code,'-',mla.landline) SEPARATOR ',' ) as landline , GROUP_CONCAT(DISTINCT concat(mm.contry_code,'-',mm.mobile) SEPARATOR ',' ) as mobile,mt.timing,wf.weeks,a.areaname,b.address as caddress,ml.latitude,ml.longitude,ml.googlemap_url,ml.googlemap  FROM ".tbl_booking_payment." b INNER join ".tbl_booking_payment_info." bi on b.bookingid=bi.bookingid left join ".tbl_managelab." ml on ml.mlid =b.lab_id and ml.isactive=1 left join ".tbl_managelab_timing." mt on mt.mlid= ml.mlid  and mt.isactive=1 left join ".tbl_weeks_fortiming."  wf on wf.wid=mt.wid and wf.isactive=1  left join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_managelab_landline." mla on mla.mlid=ml.mlid and mla.isactive=1  and mla.contry_code !='' and mla.contry_code!='-' and  mla.city_code !='' and mla.city_code!='-'  and  mla.landline !='' and mla.landline!='-' left join ".tbl_managelab_mobile." mm on mm.mlid=ml.mlid and mm.isactive=1 and mm.contry_code!='' and mm.contry_code!='-' and mm.mobile!='' and mm.mobile!='-'  left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST' left join ".tbl_city." ct  on ct.ciid=b.city_id  WHERE b.userid =".$data." group by b.bookingid ,mla.lnid, mm.mbid ORDER by b.bookingid desc";

*/

$strBasicDetail ="SELECT DISTINCT b.payment_transaction,b.check_booking,(CASE
    WHEN b.payment_status = 1 THEN 'Payment Failed'
    WHEN b.payment_status = 2 THEN 'Payment Received'
    ELSE 'Payment Failed'
END) as pstatus,(CASE
    WHEN b.payment_mode = 1 THEN 'Online Payment'
    WHEN b.payment_mode = 2 THEN 'Cash on Service'
    ELSE ''
END) as payment_mode_details,b.bookingid,b.payment_status,ct.currency, b.total_amount,b.prefered_time,b.home_vist,b.bookingid,concat(b.fname,'',b.lname) as name,b.email,b.phone, ml.labname,ml.mlid, ml.labname,ml.address,ml.nearby, DATE_FORMAT(b.prefered_date, '%d/%m/%Y') as pdate, WEEKDAY(b.prefered_date) as pday, GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',pm.product_name,'</span><span class=\"item_price\">', ct.currency,' ', pm.price,'</span></li>') SEPARATOR '' ) as package , GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',t.product_name,'</span><span class=\"item_price\">',ct.currency,' ', t.price,'</span></li>') SEPARATOR '' ) as test , GROUP_CONCAT(DISTINCT concat(mla.contry_code,'-',mla.city_code,'-',mla.landline) SEPARATOR ',' ) as landline , GROUP_CONCAT(DISTINCT concat(mm.contry_code,'-',mm.mobile) SEPARATOR ',' ) as mobile,mt.timing,wf.weeks,a.areaname,b.address as caddress,ml.latitude,ml.longitude,ml.googlemap_url,ml.googlemap  FROM ".tbl_booking_payment." b INNER join ".tbl_booking_payment_info." bi on b.bookingid=bi.bookingid left join ".tbl_managelab." ml on ml.mlid =b.lab_id and ml.isactive=1 left join ".tbl_managelab_timing." mt on mt.mlid= ml.mlid  and mt.isactive=1 left join ".tbl_weeks_fortiming."  wf on wf.wid=mt.wid and wf.isactive=1  left join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_managelab_landline." mla on mla.mlid=ml.mlid and mla.isactive=1  and mla.contry_code !='' and mla.contry_code!='-' and  mla.city_code !='' and mla.city_code!='-'  and  mla.landline !='' and mla.landline!='-' left join ".tbl_managelab_mobile." mm on mm.mlid=ml.mlid and mm.isactive=1 and mm.contry_code!='' and mm.contry_code!='-' and mm.mobile!='' and mm.mobile!='-'  left join ".tbl_booking_payment_info." pm on pm.bookingid = b.bookingid AND pm.product_type = 'PACKAGE'  left join ".tbl_booking_payment_info." t on t.bookingid = b.bookingid AND t.product_type = 'TEST' left join ".tbl_city." ct  on ct.ciid=b.city_id  WHERE b.userid =".$data." group by b.bookingid ,mla.lnid, mm.mbid ORDER by b.bookingid desc";




/*$strBasicDetail ="SELECT DISTINCT b.payment_transaction,b.check_booking,(CASE
    WHEN b.payment_status = 1 THEN 'Payment Failed'
    WHEN b.payment_status = 2 THEN 'Payment Received'
    ELSE 'Payment Failed'
END) as pstatus,(CASE
    WHEN b.payment_mode = 1 THEN 'Online Payment'
    WHEN b.payment_mode = 2 THEN 'Cash on Service'
    ELSE ''
END) as payment_mode_details,b.bookingid,b.payment_status,ct.currency, b.total_amount,b.prefered_time,b.home_vist,b.bookingid,concat(b.fname,'',b.lname) as name,b.email,b.phone, ml.labname,ml.mlid, ml.labname,ml.address,ml.nearby, DATE_FORMAT(b.prefered_date, '%d/%m/%Y') as pdate, WEEKDAY(b.prefered_date) as pday,(CASE
    WHEN bi.product_type='PACKAGE' THEN GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',bi.product_name,'</span><span class=\"item_price\">', ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' )
    ELSE ''
END) as package,(CASE
    WHEN bi.product_type='PACKAGE' THEN GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',bi.product_name,'</span><span class=\"item_price\">',ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) 
    ELSE ''
END) as test, GROUP_CONCAT(DISTINCT concat(mla.contry_code,'-',mla.city_code,'-',mla.landline) SEPARATOR ',' ) as landline , GROUP_CONCAT(DISTINCT concat(mm.contry_code,'-',mm.mobile) SEPARATOR ',' ) as mobile,mt.timing,wf.weeks,a.areaname,b.address as caddress,ml.latitude,ml.longitude,ml.googlemap_url,ml.googlemap  FROM ".tbl_booking_payment." b INNER join ".tbl_booking_payment_info." bi on b.bookingid=bi.bookingid left join ".tbl_managelab." ml on ml.mlid =b.lab_id and ml.isactive=1 left join ".tbl_managelab_timing." mt on mt.mlid= ml.mlid  and mt.isactive=1 left join ".tbl_weeks_fortiming."  wf on wf.wid=mt.wid and wf.isactive=1  left join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_managelab_landline." mla on mla.mlid=ml.mlid and mla.isactive=1  and mla.contry_code !='' and mla.contry_code!='-' and  mla.city_code !='' and mla.city_code!='-'  and  mla.landline !='' and mla.landline!='-' left join ".tbl_managelab_mobile." mm on mm.mlid=ml.mlid and mm.isactive=1 and mm.contry_code!='' and mm.contry_code!='-' and mm.mobile!='' and mm.mobile!='-'   left join ".tbl_city." ct  on ct.ciid=b.city_id  WHERE b.userid =".$data." group by b.bookingid ,mla.lnid, mm.mbid ORDER by b.bookingid desc";*/

//echo $strBasicDetail ;
//exit;



/*echo $strBasicDetail;
exit;*/



//$strBasicDetail ="SELECT DISTINCT  b.prefered_time,b.home_vist,b.bookingid,concat(b.fname,'',b.lname) as name,b.email,b.phone, ml.labname,ml.mlid, ml.labname,ml.address,ml.nearby, DATE_FORMAT(b.prefered_date, '%d/%m/%Y') as pdate, WEEKDAY(b.prefered_date) as pday, concat('<li>',pm.packagetitle,'</li>') as package , concat('<li>',t.testtitle,'</li>')  as test , GROUP_CONCAT(DISTINCT concat(mla.contry_code,'-',mla.city_code,'-',mla.landline) SEPARATOR ',' ) as landline , GROUP_CONCAT(DISTINCT concat(mm.contry_code,'-',mm.mobile) SEPARATOR ',' ) as mobile,mt.timing,wf.weeks,a.areaname,b.address as caddress,ml.latitude,ml.longitude,ml.googlemap_url,ml.googlemap  FROM ".tbl_booking." b INNER join ".tbl_booking_info." bi on b.bookingid=bi.bookingid left join ".tbl_managelab." ml on ml.mlid =b.lab_id and ml.isactive=1 left join ".tbl_managelab_timing." mt on mt.mlid= ml.mlid  and mt.isactive=1 left join ".tbl_weeks_fortiming."  wf on wf.wid=mt.wid and wf.isactive=1  left join ".tbl_areapost." a on  ml.apid=a.apid AND a.isactive=1 left join ".tbl_managelab_landline." mla on mla.mlid=ml.mlid and mla.isactive=1 left join ".tbl_managelab_mobile." mm on mm.mlid=ml.mlid and mm.isactive=1 left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST'  WHERE b.userid =".$data." group by b.bookingid ,mla.lnid, mm.mbid ORDER by b.bookingid desc";


	 
	
	 /*echo $strBasicDetail;
	 exit;
*/


    
	 $strBasic=$db->get_rsltset($strBasicDetail);	
	/* var_dump( $strBasic);
	 exit;*/

	 	 
 	 return $strBasic;
 } 
 
 ################## OTP Password Generate - For new user registration ##################
function sendRegisterOTP($db,$serialData){
 
	 $created=date('Y-m-d H:i:s');
	 $otp = substr(rand(),0,5);

	$strunicode = "select count(*) as keycnt from ".tbl_registeruser." where mobileno = '".trim($serialData['mobileno'])."' and  IsActive != '2'";
	$reslt = $db->get_a_line($strunicode);
	
	$checkuser = "select count(*) as keycnt from ".tbl_usertemp." where mobileno = '".trim($serialData['mobileno'])."'";
	$temprslt = $db->get_a_line($checkuser);
 
  	 if(strlen(trim($serialData['mobileno'])) < 10){		
		 echo json_encode(array("rslt"=>"5")); //failure 
	 }
	 else
	 {	 
		if( $reslt['keycnt'] == 0) {		
			if( $temprslt['keycnt'] == 0) {
			  $str = "insert into  ".tbl_usertemp." (mobileno,otp) VALUES ('".trim($serialData['mobileno'])."','".$otp."')"; 
			}
		else
		{
		  $str = "update  ".tbl_usertemp." set otp = '".$otp."' where mobileno = '".trim($serialData['mobileno'])."'"; 
		}		 
	$rslt = $db->insert($str);	
	// Not Working
	//$mess="Thank you for registering with Neuberg Diagnostics (Middle East). Your OTP for registration confirmation is ".$otp." ";
	
		$mess="Thank you for registering with Neuberg Ehrlich.
Your OTP for registration confirmation is ".$otp." ";

	$sms=sendSMS($serialData['mobileno'],$mess);
	
	
	//&MobileNo=91xxxxxxxxxx&Message=xxxxx
	
	
			
	echo json_encode(array("rslt"=>"0")); //Success
	}
	else
	{
	echo json_encode(array("rslt"=>"1")); //failure
	}
	 }
	 
}
 
 	
 ################## OTP Password Generate - For new user registration END##################

function checkRegisterOTP($db,$serialData){ 
$checkuser = "select count(*) as keycnt from ".tbl_usertemp." where mobileno = '".trim($serialData['mobileno'])."' and otp = '".trim($serialData['otpchk'])."'";
$temprslt = $db->get_a_line($checkuser);
 
	if( $temprslt['keycnt'] == 0) {
		echo json_encode(array("rslt"=>"1")); //failure
	 }
	 else{
		echo json_encode(array("rslt"=>"0")); //success 
	 }
}


function changePassword($db,$data){
	
	//curpwd
	
	$exist_user= $db->get_a_line("select userID from  ".tbl_registeruser." where userID = '".$_SESSION['userID']."' and password = '".md5($data['curpwd'])."'");	
	//echo $data['curpwd';
	
	if($exist_user['userID']==$_SESSION['userID']){
	
 	if( ($data['newpwd'] == $data['conpwd']) && ($data['curpwd'] != $data['newpwd'])){	 
		$db->insert("update ".tbl_registeruser." set password = '".md5($data['newpwd'])."' where userID = '".$_SESSION['userID']."'");	
		echo "1";
	}
	else if($data['curpwd'] == $data['newpwd']){	
		echo "3";
	}
	else
	{
		echo "2";
	}
	}
	else{
		echo "4"; //Password wrong 
	
		}
}


################## OTP Password Generate - For forgot password ##################
function sendforgotOTP($db,$serialData){
 
	 $created=date('Y-m-d H:i:s');
	 $otp = substr(rand(),0,5);

	$strunicode = "select count(*) as keycnt from ".tbl_registeruser." where emailid = '".trim($serialData['femail'])."' and  IsActive != '2'";
	$reslt = $db->get_a_line($strunicode);
	
	$checkuser = "select count(*) as keycnt from ".tbl_forgotpwd." where emailid = '".trim($serialData['femail'])."'";
	$temprslt = $db->get_a_line($checkuser);
 
  	 	 
	if( $reslt['keycnt'] > 0) {		
			if( $temprslt['keycnt'] == 0) {
			  $str = "insert into  ".tbl_forgotpwd." (emailid,otp) VALUES ('".trim($serialData['femail'])."','".$otp."')"; 
			}
		else
		{
		  $str = "update  ".tbl_forgotpwd." set otp = '".$otp."' where emailid = '".trim($serialData['femail'])."'"; 
		}	
		//echo  $str;	 
	$rslt = $db->insert($str);	
	 	 	
	sendForgotemail($db,$otp,$serialData['femail']);
	echo json_encode(array("rslt"=>"0")); //Success
	}
	else
	{
	echo json_encode(array("rslt"=>"1")); //failure
	}	 
}

function checkforgotOTP($db,$serialData){ 
	 $checkuser = "select count(*) as keycnt from ".tbl_forgotpwd." where emailid = '".$serialData['femail']."' and otp = '".trim($serialData['otpchk'])."'";
	$temprslt = $db->get_a_line($checkuser);

 
	if( $temprslt['keycnt'] == 0) {
		echo json_encode(array("rslt"=>"1")); //failure
	 }
	 else{
		echo json_encode(array("rslt"=>"0")); //success 
	 }
}

function saveforgotPWD($db,$data){
		$db->insert("update ".tbl_registeruser." set password = '".md5($data['fpassword'])."' where emailid = '".$data['femail']."'");
		$serialData = json_encode(array("user_id"=>$data['femail'],"user_password" => $data['fpassword']));
		UserLogin($db,$serialData);	
		//echo "1";
}

function sendForgotemail($db,$code,$email){
	

			$msg = '
	<table>
  <tbody>
    <tr>
      <td class="tl"></td>
      <td class="b"></td>
      <td class="tr"></td>
    </tr>
    <tr>
      <td class="b"></td>
      <td class="body"><div class="content" style="display: block;">
          <table>
            <tbody>
              <tr>
                <td align="center" valign="top" height="300" colspan="2"><table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                    <tbody>
                      <tr>
                        <td valign="top" style="padding:10px;"><table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                            <tbody>
                              <tr>
                                <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;"><img src="'.MAILLOGO.LOGO.'"></td>
                              </tr>
                              <tr>
                                <td valign="top"><table cellspacing="0" cellpadding="0" border="0" width="100%">
                                    <tbody>
                                      <tr>
                                        <td width="74%" valign="top"><table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                            <tbody>
                                              <tr>
                                                <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:bold; line-height:normal; color:#000;"> Dear <span style=" color:#ce5c28;">User</span></td>
                                              </tr>
                                              <tr>
                                                <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"><p><span style="font-family:verdana,geneva,sans-serif;"><span style="font-size:12px;"><span style="line-height: 1.6em;">Greetings from Neuberg Diagnostics (Middle East)!</span></span></span></p>
                                                  <p><span style="font-family:verdana,geneva,sans-serif;"><span style="font-size:12px;">Once you have verified the code, you will be prompted to set a new password immediately. </span></span></p></td>
                                              </tr>
                                              <tr>
                                                <td>&nbsp;</td>
                                              </tr>
                                              <tr>
                                                <td>Your OTP: '.$code.'</td>
                                              </tr>
                                              <tr>
                                                <td>&nbsp;</td>
                                              </tr>
                                              <tr>
                                                <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"></td>
                                              </tr>
                                              <tr>
                                                <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                              </tr>
                                            </tbody>
                                          </table></td>
                                      </tr>
                                    </tbody>
                                  </table></td>
                              </tr>
                            </tbody>
                          </table></td>
                      </tr>
                    </tbody>
                  </table></td>
              </tr>
            </tbody>
          </table>
        </div></td>
      <td class="b"></td>
    </tr>
    <tr>
      <td class="bl"></td>
      <td class="b"></td>
      <td class="br"></td>
    </tr>
  </tbody>
</table>
'; 

	send_mail_verification($email,'Verification code',$msg,'Neuberg Diagnostics (Middle East) - Verification code',STORENAME);
}


function emailalreadyCheck($db,$serialdata){
	 
 	$StrQry = "select count(*) as tot from ".tbl_registeruser." where emailid = '".trim($serialdata['emailid'])."' and IsActive != '2' " ; 		
	$prslt=$db->get_a_line($StrQry);
 	echo json_encode(array("rslt"=>$prslt['tot'])); //failure 
}

function saveDependent($db,$para){
	
	
	$firstname = $para['firstname'];
	$lastname = $para['lastname'];
	$emailid = $para['emailid'];
	$mobileno = $para['mobileno'];
	$gender = $para['gender']; 
	$dob = $para['dob'];
	
	
	
	
	
	if($dob== '') { $dob = '0000-00-00';
$dob=$dob;
}else{
	
	
	$tempdate=explode("-",$dob);
$dob=$tempdate[2].'-'.$tempdate[1].'-'.$tempdate[0];
	$dob = date('Y-m-d',strtotime($dob));
	
	/*$dob = date('Y-m-d',strtotime($dob));
$dob=$dob;*/
}
	$address = $para['address'];
	$profile_id = $para['profile_id']; 


	

 	if(!empty($emailid) && !empty($firstname)&& !empty($lastname)&& !empty($mobileno)&& !empty($dob)) 
	{
		
		
		$edit_sec='';
		if($profile_id!=''){
			
				$edit_sec="and usershipaddID !='".trim($profile_id)."'";
			}
		
	
		//check email already exists
		$strChkemail ="select usershipaddID from ".tbl_dependentaddress." where email = '".trim($emailid)."' and userid = '".trim($_SESSION['userID'])."' and IsActive != '2' $edit_sec"; 
		$reslt_email = $db->get_a_line($strChkemail);	
	
		if($reslt_email[0] == 0) 
		{
			
		
			//check mobile number already exists
			$strChkmobile ="select usershipaddID from ".tbl_dependentaddress." where mobile = '".trim($mobileno)."' and userid = '".trim($_SESSION['userID'])."' and IsActive != '2' $edit_sec "; 
			$reslt_mobile = $db->get_a_line($strChkmobile);
			
	
			
			if($reslt_mobile[0] == 0) 
			{

			if($profile_id!=''){	
			
				$str = "UPDATE ".tbl_dependentaddress." set `firstname` = '".trim(getRealescape($firstname))."' , `lastname` = '".trim(getRealescape($lastname))."' ,`mobile` = '".trim(getRealescape($mobileno))."' ,`gender` = '".trim(getRealescape($gender))."' ,`dateofbirth` = '".trim(getRealescape($dob))."' ,`address1` = '".trim(getRealescape($address))."' , `updated`= '".date('Y-m-d H:i:s')."' where  usershipaddID = '".trim(getRealescape($profile_id))."'  and userid = '".trim($_SESSION['userID'])."'";	
			
			 
				$rslt = $db->insert($str);		
					 
			echo json_encode(array("rslt"=>"2"));  //updated
			
			}else{
				
			
					$str = "insert into ".tbl_dependentaddress."(userid,firstname,lastname, email, mobile,gender,dateofbirth, address1, IsActive, created) values('".trim(getRealescape($_SESSION['userID']))."','".trim(getRealescape($firstname))."','".trim(getRealescape($lastname))."','".trim(getRealescape($emailid))."','".trim(getRealescape($mobileno))."','".trim(getRealescape($gender))."','".trim(getRealescape($dob))."','".trim(getRealescape($address))."','1','".date('Y-m-d H:i:s')."') ";
					
			
						$rslt = $db->insert($str);	
						echo json_encode(array("rslt"=>"1"));  //added values

				
				}
			
 		
			 
	
			
										
			 }
			else{
				echo json_encode(array("rslt"=>"5"));  //mobile already exists
			}
			
		}
		else{
			echo json_encode(array("rslt"=>"6"));  //email already exists
		}
	}
	else{
		echo json_encode(array("rslt"=>"4"));  //no values
	}
	 
 /*	$StrQry = "select usershipaddID,firstname,lastname,email,mobile,gender,dateofbirth from ".tbl_dependentaddress." where UserID = '".$_SESSION['userID']."' and IsActive = '1' and usershipaddID= '".trim(base64_decode($para['dependent']))."' " ; 	
	

	
	$prslt=$db->get_a_line($StrQry);
 	echo json_encode(array("firstname"=>$prslt['firstname'],"lastname"=>$prslt['lastname'],"email"=>$prslt['email'],"mobile"=>$prslt['mobile'],"gender"=>$prslt['gender'],"dateofbirth"=>$prslt['dateofbirth'],"usershipaddID"=>$prslt['usershipaddID'],"address1"=>$prslt['address1'])); */
	
	
}



function editDependent($db,$para){
	 
 	$StrQry = "select usershipaddID,firstname,lastname,email,mobile,gender,dateofbirth,address1 from ".tbl_dependentaddress." where UserID = '".$_SESSION['userID']."' and IsActive = '1' and usershipaddID= '".trim(base64_decode($para['dependent']))."' " ; 	
	
//if($prslt['dateofbirth']!='0000-00-00'){ $dob = date('d-m-Y',strtotime($prslt['dateofbirth'])); }
	
	
	$prslt=$db->get_a_line($StrQry);
	if($prslt['dateofbirth']!='0000-00-00'){ 

	$dob = date('d-m-Y',strtotime($prslt['dateofbirth'])); 
	}
 	echo json_encode(array("firstname"=>$prslt['firstname'],"lastname"=>$prslt['lastname'],"email"=>$prslt['email'],"mobile"=>$prslt['mobile'],"gender"=>$prslt['gender'],"dateofbirth"=> $dob,"usershipaddID"=>$prslt['usershipaddID'],"address1"=>$prslt['address1'])); 
}

function deleteDependent($db,$para){
	
	 	$StrQry = "UPDATE ".tbl_dependentaddress." SET `IsActive` = '0' WHERE UserID = '".$_SESSION['userID']."'  and usershipaddID= '".trim(base64_decode($para['dependent']))."' ";
			$prslt=$db->get_a_line($StrQry);
			
	echo json_encode(array("rslt"=>1));

}


function autocomplete_name($db,$serialdata){
	
	$display_data = array();
	
		
		
		/*	$str_query = " SELECT CONCAT(`visitor_mobile`, ' - ' , visitor_name  ) as disp_rslt, visitor_id FROM ".TPLPrefix."visitor WHERE 1=1  and  `visitor_mobile` like '%".$serialdata['srch_keyword']."%' and IsActive<>2";
				*/
					$str_query = "SELECT CONCAT(`firstname`, ' ' , lastname  ) as disp_rslt, usershipaddID  FROM ".tbl_dependentaddress." WHERE 1=1  and  `firstname` like '%".$serialdata['srch_keyword']."%' and IsActive=1 and userid='".trim($_SESSION['userID'])."'";
				
				
				$rslt_data = $db->get_rsltset($str_query);
				
				
				if(isset($rslt_data)){		
		foreach($rslt_data as $rslt_data_S)	{
			$display_data[] = array("value"=> $rslt_data_S['disp_rslt'],"data"=> $rslt_data_S['usershipaddID']);	
		}	
	}	
	
	$suggestions = array("suggestions"=>$display_data);
	echo json_encode($suggestions);
	 
}

function dependentData($db,$para){
	 
 	$StrQry = "select usershipaddID,firstname,lastname,email,mobile,gender,dateofbirth,address1 from ".tbl_dependentaddress." where UserID = '".$_SESSION['userID']."' and IsActive = '1' and usershipaddID= '".trim($para['selected_key'])."' " ; 	
	
//if($prslt['dateofbirth']!='0000-00-00'){ $dob = date('d-m-Y',strtotime($prslt['dateofbirth'])); }
	
	
	$prslt=$db->get_a_line($StrQry);
	if($prslt['dateofbirth']!='0000-00-00'){ $dob = date('d-m-Y',strtotime($prslt['dateofbirth'])); }
 	echo json_encode(array("firstname"=>$prslt['firstname'],"lastname"=>$prslt['lastname'],"email"=>$prslt['email'],"mobile"=>$prslt['mobile'],"gender"=>$prslt['gender'],"dateofbirth"=> $dob,"usershipaddID"=>$prslt['usershipaddID'],"address1"=>$prslt['address1'])); 
}



function sendHomeVisitEmail($db,$lastInserId){
		
	
		//check mobile number already exists Primary
		///	$chkbooking_src ="select * from ".tbl_homevisit." where hv_id = '".trim($lastInserId)."' "; 
			
	/*		 $chkbooking_src="SELECT *,(case when gender=1 then 'Male' else 'Female' end) as gender_sec, DATE_FORMAT(dob, '%d-%m-%Y') as doblist,DATE_FORMAT(prefered_date, '%d-%m-%Y') as prefered_date_list FROM ".tbl_homevisit." WHERE 1=1  and hv_id = '".trim($lastInserId)."'";*/
			
			
			 $chkbooking_src="SELECT hv.*,(case when hv.gender=1 then 'Male' else 'Female' end) as gender_sec, DATE_FORMAT(hv.dob, '%d-%m-%Y') as doblist,DATE_FORMAT(hv.prefered_date, '%d-%m-%Y') as prefered_date_list,cn.countryname,s.statename,c.cityname FROM neu_homevisit hv inner JOIN ".tbl_city." c on c.ciid=hv.location inner JOIN ".tbl_state." s on c.sid=s.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid WHERE 1=1 and hv.hv_id ='".trim($lastInserId)."'";
			 
			
			
			$reslt_booking = $db->get_a_line($chkbooking_src);
			
			
			$get_adminmails ="select GROUP_CONCAT(`user_email`) as locationadmin from ".tbl_users." where 1=1 and `IsActive`=1 and RoleId = '5' and ciid= '".$order['location']."'"; 
			$reslt_location = $db->get_a_line($get_adminmails);
		
			
	/*$msg = '
	<table cellpadding="0" cellspacing="0" style="border:6px solid '.$logocolor.';width: 600px;">
	<tr style="background:#612c9a;">
		<td  style="padding: 8px;"><img src="'.MAILLOGO.LOGO.'" ></td>
		<td width="407" style="text-transform: capitalize;">&nbsp;</td>
   </tr>
	<td colspan="2" style="padding:10px;" >
	<table style="margin-top: 10px;" align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
               <tbody>
               
			 <tr>
			   <td width="34%"><p>Hello '.$reslt_booking['fname'].' ' .$reslt_booking['lname'].', </p>
			  <p >Greetings from Neuberg Diagnostics (Middle East)! </p>
			  <p >Thank you for placing an Booking with Neuberg Diagnostics (Middle East). </p>
			  <p>This e-mail confirms that we have received your Booking #'.$reslt_booking['bookingid'].'</p>
			 
			  </td>
			 </tr>
			<tr>
				<td width="2%" colspan="2" >
					<table align="center" border="0" cellpadding="5" cellspacing="0" width="100%">
		               <tbody>   
						  <tr>
                            <td valign="top" style="background: '.$logocolor.';">
							<span style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal
; line-height:18px; color:#fff;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</span>
                            </td>
           			     </tr>
		               </tbody>
		           </table>
			   </td>
		  </tr>
	</table>'; */
	
	$msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								  <tr>
								  <td>&nbsp; </td></tr>
								  
                                   <tr><td>Dear Customer, <br/>Thank you for choosing Neuberg Diagnostics (Middle East) as your preferred healthcare partner.  <br/>
Our Customer Care Executive would get in touch with you shortly to fix an appointment as per your convenience </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" valign="top" style="">
                                                        <tbody>
														
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Booking No.</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">#'.$reslt_booking['hv_id'].'</td>
                                                          </tr>   
														  
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["fname"].' '.$reslt_booking["lname"].' </td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["email"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["phone"].'</td>
                                                          </tr>   
														  
														  	   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Gender</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["gender_sec"].'</td>
                                                          </tr>   
														  
														  	   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">DOB</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["doblist"].'</td>
                                                          </tr>  
														  
														    	   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Address</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["address"].'</td>
                                                          </tr>   
														   
														   
														   	   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package Details</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["packagedetails"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Prefered Date</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["prefered_date_list"].'</td>
                                                          </tr>  
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Prefered Time</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["prefered_time"].'</td>
                                                          </tr>  
														  
														  
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$reslt_booking["cityname"].', '.$reslt_booking["statename"].', '.$reslt_booking["countryname"].'.</td>
                                                          </tr>  
														  
														  
														  
														
														  
														
                                                          
                                                        </tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												   <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
												  
                                                  <tr style="color: #31708f; background-color: #d9edf7; border-color: #bce8f1; "><td style="font-size:14px; font-weight:normal; line-height:22px; ">Note: Cash on service applicable for all bookings.</td> </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>'; 
	
		
		
	send_mail($db,TOEMAIL,'Neuberg Diagnostics (Middle East) - Home Visit Booking',$msg,'Neuberg Diagnostics (Middle East) - Home Visit Booking',STORENAME,$reslt_booking['email'],$reslt_location['locationadmin']);

}

function sendBookingemail($db,$lastInserId){
		
	
		//check mobile number already exists
		//	$chkbooking_src ="select * from ".tbl_booking." where bookingid = '".trim($lastInserId)."' "; 
			
			$order=$db->get_a_line("SELECT b.*,b.city_id as city, (case when b.gender=1 then 'Male' else 'Female' end) as gender_sec, DATE_FORMAT(b.dob, '%d-%m-%Y') as doblist,DATE_FORMAT(b.prefered_date, '%d-%m-%Y') as prefered_date_list ,(case when b.home_vist=1 then 'Yes' else 'No' end) as home_vist_rest,ct.cityname,ml.labname,ap.areaname,b.total_amount FROM ".tbl_booking_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id left join ".tbl_managelab." ml on ml.mlid = b.lab_id left join ".tbl_areapost." ap on ap.apid = b.area_id where b.bookingid = '".$lastInserId."' ");
			
			/*echo "SELECT b.*,b.city_id as city, (case when b.gender=1 then 'Male' else 'Female' end) as gender_sec, DATE_FORMAT(b.dob, '%d-%m-%Y') as doblist,DATE_FORMAT(b.prefered_date, '%d-%m-%Y') as prefered_date_list ,(case when b.home_vist=1 then 'Yes' else 'No' end) as home_vist_rest,ct.cityname,ml.labname,ap.areaname,b.price FROM ".tbl_booking." b left join ".tbl_city." ct  on ct.ciid=b.city_id left join ".tbl_managelab." ml on ml.mlid = b.lab_id left join ".tbl_areapost." ap on ap.apid = b.area_id where b.bookingid = '".$lastInserId."' ";
			exit;
			*/
				 $chkbooking_location="SELECT cn.countryname,s.statename,c.cityname FROM ".tbl_booking_payment." hv inner JOIN ".tbl_city." c on c.ciid=hv.city_id inner JOIN ".tbl_state." s on s.sid=hv.state_id inner JOIN ".tbl_country." cn on cn.cid=hv.country_id WHERE 1=1 and hv.bookingid ='".trim($lastInserId)."'";
				
				 $location=$db->get_a_line($chkbooking_location);
				 

	$labdetails = $db->get_a_line("select * from ".tbl_managelab." where mlid = '".$order['lab_id']."'");
	$userinfo = $db->get_a_line("select * from ".tbl_registeruser." where userID = '".$order['userid']."'");
		
			
				$get_adminmails ="select GROUP_CONCAT(`user_email`) as locationadmin from ".tbl_users." where 1=1 and `IsActive`=1 and RoleId = '5' and ciid= '".$order['city']."'"; 
			$reslt_location = $db->get_a_line($get_adminmails);
		
		
		$subject_custom='';
		$subject_mode='';
		
	if($order['check_booking']=='1') {
		  $subject_custom='Online Payment';
		  $subject_mode='Mode of Payment : Online Payment';
		
		 }else{
			  $subject_custom='Online Enquiry';
			   //$subject_mode='Note: Cash on service applicable for all bookings.';
		 }
			
	/*$msg = '<table cellpadding="0" cellspacing="0" style="border:6px solid '.$logocolor.';width: 600px;">
	<tr style="background:#612c9a;">
		<td  style="padding: 8px;"><img src="'.MAILLOGO.LOGO.'" ></td>
		<td width="407" style="text-transform: capitalize;">&nbsp;</td>
   </tr>
	<td colspan="2" style="padding:10px;" >
	<table style="margin-top: 10px;" align="center" border="0" cellpadding="0" cellspacing="0" width="100%">
               <tbody>
               
			 <tr>
			   <td width="34%"><p>Hello '.$reslt_booking['fname'].' ' .$reslt_booking['lname'].', </p>
			  <p >Greetings from Neuberg Diagnostics (Middle East)! </p>
			  <p >Thank you for placing an Booking with Neuberg Diagnostics (Middle East). </p>
			  <p>This e-mail confirms that we have received your Booking #'.$reslt_booking['bookingid'].'</p>
			 
			  </td>
			 </tr>
			<tr>
				<td width="2%" colspan="2" >
					<table align="center" border="0" cellpadding="5" cellspacing="0" width="100%">
		               <tbody>   
						  <tr>
                            <td valign="top" style="background: '.$logocolor.';">
							<span style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal
; line-height:18px; color:#fff;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</span>
                            </td>
           			     </tr>
		               </tbody>
		           </table>
			   </td>
		  </tr>
	</table>'; */
	
	
	$msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								  <tr>
								  <td>&nbsp; </td></tr>
								  
                                   <tr><td>Dear Customer, <br/>Thank you for choosing Neuberg Diagnostics (Middle East) as your preferred healthcare partner.  <br/>
Our Customer Care Executive would get in touch with you shortly to fix an appointment as per your convenience </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
                               
                                  <tr>
								  
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" valign="top" style="">
                                                        <tbody>
														
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Booking No.</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">#'.$order['bookingid'].'</td>
                                                          </tr>   
														  
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["fname"].' '.$order["lname"].' </td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["email"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["phone"].'</td>
                                                          </tr>   
														  
														  	   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Gender</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["gender_sec"].'</td>
                                                          </tr>   
														  
														  	   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">DOB</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["doblist"].'</td>
                                                          </tr>  
														  
														    	   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Address</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["address"].'</td>
                                                          </tr>   
														   
														   
												
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Prefered Date</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["prefered_date_list"].'</td>
                                                          </tr>  
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Prefered Time</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["prefered_time"].'</td>
                                                          </tr> 
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Home Visit</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["home_vist_rest"].'</td>
                                                          </tr> ';
														  
														   
														  
														
														/*	$cond ='';
															
															if($order['bookingid'] != ''){
		
		$cond = "and ac.bookingid = '". $order['bookingid']."'";
 	 }
														
	$getcartpackage = $db->get_rsltset("select pm.packagetitle,ac.product_type,ac.productid from ".tbl_booking_info." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	
														
															foreach($getcartpackage as $package){
													
													  $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
                                                          </tr> ';
														  
															}
														
															$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.productid from ".tbl_booking_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
															
															
															
	
	
		foreach($getCartTests as $test){
													
													  $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                          </tr> ';
														  
															}*/
															 if($order['home_vist']!='1') {
															  $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Lab Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$labdetails['labname'].'</td>
                                                          </tr> 
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Lab Address</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$labdetails['address'].'<br>'.$labdetails['nearby'].'</td>
                                                          </tr> 
														  
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Area</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order['areaname'].'</td>
                                                          </tr> 
														  
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">City</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order['cityname'].'</td>
                                                          </tr> 
														  
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Contact Person</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$labdetails['contactperson'].'</td>
                                                          </tr> 
														  
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Contact Email</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$labdetails['email'].'</td>
                                                          </tr>';
														  
														  
														  
															 }
															 

																  
																  
															  $msg .= '   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$location["cityname"].', '.$location["statename"].', '.$location["countryname"].'.</td>
                                                          </tr>  ';
															
											
                                                          
                                                       $msg .= ' 
                                                      </table>
                                                    </td>
                                                  </tr>';
												  
												  
												  /*  $msg .= '<tr>
												   <br/> <br/>
                                                   <table border="1" cellpadding="5" cellspacing="0">
												   <th width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Particulars</th><th width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Type</th><th width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Price</th>';*/
												   
												    $msg .= '<tr>
												   <br/> <br/>
                                                   <table border="1" cellpadding="5" cellspacing="0">
												   <th width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Particulars</th><th width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Type</th>';
												   
												   	$cond ='';
													
												  $cond ='';
															
															if($order['bookingid'] != ''){
		
		$cond = "and ac.bookingid = '". $order['bookingid']."'";
 	 }
														
	$getcartpackage = $db->get_rsltset("select ac.product_name as packagetitle,ac.product_type,ac.productid,pm.price from ".tbl_booking_payment_info." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	$getCurrencyFormat= getCurrencyFormat($db);
	
														
															foreach($getcartpackage as $package){
													
													/*  $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$package['price'].'</td>
                                                          </tr> ';*/
														  
														    $msg .= '<tr>
                                                            <td width="70%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                           
                                                          </tr> ';
														  
															}
														
															$getCartTests = $db->get_rsltset("select ac.product_name as testtitle,ac.product_type,ac.productid,tm.price from ".tbl_booking_payment_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
															
															
															
	
	
		foreach($getCartTests as $test){
													
													/*  $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$test['price'].'</td>
                                                          </tr> ';*/
														  
														    $msg .= '<tr>
                                                            <td width="70%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            
                                                          </tr> ';
														  
															}
															
															
																if($order['total_amount']!=''){
													
													 /* $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"></td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">Total Amount</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$order['total_amount'].'</td>
                                                          </tr> ';*/
														  
															}
												   
												  $msg .= ' </table>
                                                  </tr>';
												  
												  
												  
                                               $msg .= '  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                  
                                                   <tr>
                                                    <td  style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">
                                                    <strong>Additional Information:</strong><br/>
•	The date and time of the visit may change subject if the Technician is not available at the requested time. <br/>
•	Payment should be made at the time of the visit to the technician. <br/>
•	10-12 hours fasting may be required for certain tests. <br/>
                                                     </td>
                                                  </tr>
												  
												   <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
												  
												  <tr style="color:#31708f;background-color:#d9edf7;border-color:#bce8f1;"><td style="font-size: 16px;font-weight:normal;line-height: 30px;text-align: CENTER;font-weight: 800;">'.$subject_mode.'</td> </tr>
												  
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>'; 
  
/*  echo  $msg;
  exit;*/

	//send_mail($reslt_booking['email'],'Neuberg - Booking',$msg,'Neuberg - Booking',STORENAME,$reslt_location['locationadmin']);
	
	

	 
	
	if($order['bookingid']!=''){
	 if($order['home_vist']!='1') {
	 attachment_mail_send($db,TOEMAIL,'Neuberg Diagnostics (Middle East) - '.$subject_custom,$msg,'Neuberg Diagnostics (Middle East) - Booking',STORENAME,$order['email'],$reslt_location['locationadmin']);
	 }
	 else{
		 attachment_mail_send($db,TOEMAIL,'Neuberg Diagnostics (Middle East) - Home Checkup -'.$subject_custom,$msg,'Neuberg Diagnostics (Middle East) - Booking',STORENAME,$order['email'],$reslt_location['locationadmin']);
		
		 }
		 
	}


}




//Guest Booking


function sendGuestBookingemail($db,$lastInserId){

		
	
		//check mobile number already exists
		//	$chkbooking_src ="select * from ".tbl_booking." where bookingid = '".trim($lastInserId)."' "; 
			
			$order=$db->get_a_line("SELECT b.*,b.city_id as city,ct.cityname,b.total_amount FROM ".tbl_guest_booking_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$lastInserId."' ");
		
			
			
			
			
			
			
			
			 $chkbooking_location="SELECT cn.countryname,s.statename,c.cityname FROM ".tbl_guest_booking_payment." hv inner JOIN ".tbl_city." c on c.ciid=hv.city_id inner JOIN ".tbl_state." s on s.sid=c.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid WHERE 1=1 and hv.bookingid ='".trim($lastInserId)."'";
			 
				/* $chkbooking_location="SELECT cn.countryname,s.statename,c.cityname FROM ".tbl_guest_booking." hv inner JOIN ".tbl_city." c on c.ciid=hv.city_id inner JOIN ".tbl_state." s on s.sid=hv.state_id inner JOIN ".tbl_country." cn on cn.cid=hv.country_id WHERE 1=1 and hv.bookingid ='".trim($lastInserId)."'";*/
				
				 $location=$db->get_a_line($chkbooking_location);
				 

		
			
				$get_adminmails ="select GROUP_CONCAT(`user_email`) as locationadmin from ".tbl_users." where 1=1 and `IsActive`=1 and RoleId = '5' and ciid= '".$order['city']."'"; 
			$reslt_location = $db->get_a_line($get_adminmails);
			
			$subject_custom='';
		$subject_mode='';
		
if($order['check_booking']=='1') {
		  $subject_custom='Online Payment';
		  $subject_mode='Mode of Payment : Online Payment';
		
		 }else{
			  $subject_custom='Online Enquiry';
			   //$subject_mode='Note: Cash on service applicable for all bookings.';
		 }
	
	
	$msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								  <tr>
								  <td>&nbsp; </td></tr>
								  
                                   <tr><td>Dear Customer, <br/>Thank you for choosing Neuberg Diagnostics (Middle East) as your preferred healthcare partner.  <br/>
Our Customer Care Executive would get in touch with you shortly to fix an appointment as per your convenience </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
                               
                                  <tr>
								  
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" valign="top" style="">
                                                        <tbody>
														
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Booking No.</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">#'.$order['bookingid'].'</td>
                                                          </tr>   
														  
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["fname"].' '.$order["lname"].' </td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["email"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["phone"].'</td>
                                                          </tr>    ';
														  
														   
														/*	  
														
														
	
														
														/*	foreach($getcartpackage as $package){
													
													  $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
                                                          </tr> ';
														  
															}
														
															$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.productid from ".tbl_guestbooking_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
															
															
															
	
	
		foreach($getCartTests as $test){
													
													  $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                          </tr> ';
														  
															}
															*/

																  
																  
															  $msg .= '   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$location["cityname"].', '.$location["statename"].', '.$location["countryname"].'.</td>
                                                          </tr>  ';
															
											
                                                          
                                                       $msg .= ' 
                                                      </table>
                                                    </td>
                                                  </tr>';
												  
												   /*$msg .= '<tr>
												   <br/> <br/>
                                                   <table border="1" cellpadding="5" cellspacing="0">
												   <th width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Particulars</th><th width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Type</th><th width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Price</th>';
												   */
												   
												   $msg .= '<tr>
												   <br/> <br/>
                                                   <table border="1" cellpadding="5" cellspacing="0">
												   <th width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Particulars</th><th width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Type</th>';
												   
												   	$cond ='';
															
															if($order['bookingid'] != ''){
		
		$cond = "and ac.bookingid = '". $order['bookingid']."'";
 	 }
			
			
$getCurrencyFormat= getCurrencyFormat($db);
											
	//$getcartpackage = $db->get_rsltset("select pm.packagetitle,ac.product_type,ac.productid,pm.price from ".tbl_guestbooking_payment_info." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
	$getcartpackage = $db->get_rsltset("select ac.product_name as packagetitle,ac.product_type,ac.productid,ac.price from ".tbl_guestbooking_payment_info." ac  where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
		//$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.productid,tm.price from ".tbl_guestbooking_payment_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
		
		$getCartTests = $db->get_rsltset("select ac.product_name as testtitle,ac.product_type,ac.productid,ac.price from ".tbl_guestbooking_payment_info." ac  where 1=1 and ac.product_type='TEST'   ".$cond." ");
															
												   
												   foreach($getcartpackage as $package){
													
													 /* $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$package['price'].'</td>
                                                          </tr> ';
														  */
														  
														   $msg .= '<tr>
                                                            <td width="70%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                           
                                                          </tr> ';
														  
															}
															
															 foreach($getCartTests as $test){
													
												/*	  $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$test['price'].'</td>
                                                          </tr> ';*/
														  
														  $msg .= '<tr>
                                                            <td width="70%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                           
                                                          </tr> ';
														  
															}
															
															
															if($order['total_amount']!=''){
													
													/*  $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"></td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">Total Amount</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$order['total_amount'].'</td>
                                                          </tr> ';*/
														  
															}
												   
												  $msg .= ' </table>
                                                  </tr>';
												  
                                                   $msg .= '<tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                  
                                                   <tr>
                                                    <td  style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">
                                                    <strong>Additional Information:</strong><br/>
•	The date and time of the visit may change subject if the Technician is not available at the requested time. <br/>
•	Payment should be made at the time of the visit to the technician. <br/>
•	10-12 hours fasting may be required for certain tests. <br/>
                                                     </td>
                                                  </tr>
												  
												  
												   <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
												  <tr style="color:#31708f;background-color:#d9edf7;border-color:#bce8f1;"><td style="font-size: 16px;font-weight:normal;line-height: 30px;text-align: CENTER;font-weight: 800;">'.$subject_mode.'</td> </tr>
												  
												
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>'; 
  
 


$misc_subject='Neuberg Diagnostics (Middle East) Guest - '.$subject_custom;

	if($order['bookingid']!=''){
		 attachment_mail_send($db,TOEMAIL,$misc_subject,$msg,'Neuberg Diagnostics (Middle East) - Guest Booking',STORENAME,$order['email'],$reslt_location['locationadmin']);
		
	}


}


//Guest Booking


function sendHomeVisitPaymentemail($db,$lastInserId){

		
	
		//check mobile number already exists
		//	$chkbooking_src ="select * from ".tbl_booking." where bookingid = '".trim($lastInserId)."' "; 
			
			$order=$db->get_a_line("SELECT b.*,b.city_id as city,ct.cityname,b.total_amount FROM ".tbl_home_visit_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id  where b.bookingid = '".$lastInserId."' ");
		
			
			
			
			
			
			
			
			 $chkbooking_location="SELECT cn.countryname,s.statename,c.cityname FROM ".tbl_home_visit_payment." hv inner JOIN ".tbl_city." c on c.ciid=hv.city_id inner JOIN ".tbl_state." s on s.sid=c.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid WHERE 1=1 and hv.bookingid ='".trim($lastInserId)."'";
			 
				/* $chkbooking_location="SELECT cn.countryname,s.statename,c.cityname FROM ".tbl_guest_booking." hv inner JOIN ".tbl_city." c on c.ciid=hv.city_id inner JOIN ".tbl_state." s on s.sid=hv.state_id inner JOIN ".tbl_country." cn on cn.cid=hv.country_id WHERE 1=1 and hv.bookingid ='".trim($lastInserId)."'";*/
				
				 $location=$db->get_a_line($chkbooking_location);
				 

		
			
				$get_adminmails ="select GROUP_CONCAT(`user_email`) as locationadmin from ".tbl_users." where 1=1 and `IsActive`=1 and RoleId = '5' and ciid= '".$order['city']."'"; 
			$reslt_location = $db->get_a_line($get_adminmails);
			
			$subject_custom='';
		$subject_mode='';
		
if($order['check_booking']=='1') {
		  $subject_custom='Online Payment';
		  $subject_mode='Mode of Payment : Online Payment';
		
		 }else{
			  $subject_custom='Online Enquiry';
			   //$subject_mode='Note: Cash on service applicable for all bookings.';
		 }
	
	
	$msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								  <tr>
								  <td>&nbsp; </td></tr>
								  
                                   <tr><td>Dear Customer, <br/>Thank you for choosing Neuberg Diagnostics (Middle East) as your preferred healthcare partner.  <br/>
Our Customer Care Executive would get in touch with you shortly to fix an appointment as per your convenience </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
                               
                                  <tr>
								  
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" valign="top" style="">
                                                        <tbody>
														
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Booking No.</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">#'.$order['bookingid'].'</td>
                                                          </tr>   
														  
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["fname"].' '.$order["lname"].' </td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["email"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$order["phone"].'</td>
                                                          </tr>    ';
														  
														   
														/*	  
														
														
	
														
														/*	foreach($getcartpackage as $package){
													
													  $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
                                                          </tr> ';
														  
															}
														
															$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.productid from ".tbl_guestbooking_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");
															
															
															
	
	
		foreach($getCartTests as $test){
													
													  $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                          </tr> ';
														  
															}
															*/

																  
																  
															  $msg .= '   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$location["cityname"].', '.$location["statename"].', '.$location["countryname"].'.</td>
                                                          </tr>  ';
															
											
                                                          
                                                       $msg .= ' 
                                                      </table>
                                                    </td>
                                                  </tr>';
												  
												   $msg .= '<tr>
												   <br/> <br/>
                                                   <table border="1" cellpadding="5" cellspacing="0">
												   <th width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Particulars</th><th width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Type</th><th width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px; font-weight:normal; line-height:18px; color:#000;">Price</th>';
												   
												   	$cond ='';
															
															if($order['bookingid'] != ''){
		
		$cond = "and ac.bookingid = '". $order['bookingid']."'";
 	 }
			
			
$getCurrencyFormat= getCurrencyFormat($db);
											
/*	$getcartpackage = $db->get_rsltset("select pm.packagetitle,ac.product_type,ac.productid,pm.price from ".tbl_home_visit_payment_info." ac inner join ".tbl_packagemanagement." pm on pm.pmid =ac.productid and pm.isactive=1 where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");*/
	
		$getcartpackage = $db->get_rsltset("select ac.product_name as packagetitle,ac.product_type,ac.productid,ac.price from ".tbl_home_visit_payment_info." ac where 1=1 and ac.product_type='PACKAGE'   ".$cond." ");
	
		/*$getCartTests = $db->get_rsltset("select tm.testtitle,ac.product_type,ac.productid,tm.price from ".tbl_home_visit_payment_info." ac inner join ".tbl_testmanagement." tm on tm.tmid =ac.productid and tm.isactive=1 where 1=1 and ac.product_type='TEST'   ".$cond." ");*/
															
		$getCartTests = $db->get_rsltset("select ac.product_name as testtitle,ac.product_type,ac.productid,ac.price from ".tbl_home_visit_payment_info." ac where 1=1 and ac.product_type='TEST'   ".$cond." ");
															
												   
												   foreach($getcartpackage as $package){
													
													  $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$package['packagetitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Package</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$package['price'].'</td>
                                                          </tr> ';
														  
															}
															
															 foreach($getCartTests as $test){
													
													  $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$test['testtitle'].'</td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">Test</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$test['price'].'</td>
                                                          </tr> ';
														  
															}
															
															
															if($order['total_amount']!=''){
													
													  $msg .= '<tr>
                                                            <td width="50%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"></td>
                                                            <td width="30%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">Total Amount</td>
                                                            <td width="20%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:14px; font-weight:normal; line-height:18px; color:#000;">'.$getCurrencyFormat['currency_format'].' '.$order['total_amount'].'</td>
                                                          </tr> ';
														  
															}
												   
												  $msg .= ' </table>
                                                  </tr>';
												  
                                                   $msg .= '<tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                                  
                                                   <tr>
                                                    <td  style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">
                                                    <strong>Additional Information:</strong><br/>
•	The date and time of the visit may change subject if the Technician is not available at the requested time. <br/>
•	Payment should be made at the time of the visit to the technician. <br/>
•	10-12 hours fasting may be required for certain tests. <br/>
                                                     </td>
                                                  </tr>
												  
												  
												   <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
												  <tr style="color:#31708f;background-color:#d9edf7;border-color:#bce8f1;"><td style="font-size: 16px;font-weight:normal;line-height: 30px;text-align: CENTER;font-weight: 800;">'.$subject_mode.'</td> </tr>
												  
												
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>'; 
  
 


$misc_subject='Neuberg Diagnostics (Middle East) Home Visit - '.$subject_custom;

	if($order['bookingid']!=''){
		 attachment_mail_send($db,TOEMAIL,$misc_subject,$msg,'Neuberg Diagnostics (Middle East) - Home Visit Booking',STORENAME,$order['email'],$reslt_location['locationadmin']);
		
	}


}

function getdatapicker($db){
	
	$date_list = array();
	
	$StrQry = "SELECT DATE_FORMAT(start_date, '%Y-%m-%d') as start_date,DATE_FORMAT(end_date, '%Y-%m-%d') as end_date FROM ".tbl_holidaysetup." WHERE 1=1 and `IsActive`=1 and FIND_IN_SET('".$_SESSION['location']."', center) and bookinginfo=0 and start_date> NOW() + INTERVAL 1 DAY" ; 
	/*echo $StrQry;
	exit;*/
	

	 $list_of_dates=$db->get_rsltset($StrQry);
	 
	 
	 
	 
	 $totalcount=count($list_of_dates);
	 
	 
	 
	 	
	 if($list_of_dates){
		 for($i=0;$i<=$totalcount;$i++){
			 $list_d="select date_sub(selected_date, INTERVAL 1 MONTH) as selected_date from (select adddate('2018-01-01',t4*10000 + t3*1000 + t2*100 + t1*10 + t0) selected_date from (select 0 t0 union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t0, (select 0 t1 union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t1, (select 0 t2 union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t2, (select 0 t3 union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t3, (select 0 t4 union select 1 union select 2 union select 3 union select 4 union select 5 union select 6 union select 7 union select 8 union select 9) t4) v where selected_date between '".$list_of_dates[$i]['start_date']."' and  '".$list_of_dates[$i]['end_date']."'";
		//	 var_dump($db->get_rsltset($list_d));
		
		
		$sub_list= $db->get_rsltset($list_d);
		 $sub_total=count($sub_list);
		for($j=0; $j<$sub_total-1; $j++){
			//echo  $reslt['selected_date'];
			 $test .="[".str_replace("-",",",$sub_list[$j]['selected_date'])."],"; 
			 
		 }
		/*for($j=0; $j<$sub_total-1; $j++){
			array_push($date_list,$sub_list[$j]['selected_date']);
			echo $TEST .="[".str_replace("-",$sub_list[$j]['selected_date'])."]";
		//	echo $sub_list['selected_date'];
			}*/

			 
			 }
		 }
		 
		return substr($test,0,-1);

}



 
  
  
  function contactus($db,$para){ 	
   
   
   
     $today=date('Y-m-d H:i:s');
	 
	 

   if(getRealescape($para['name'])!='' && getRealescape($para['email'])!=''&& getRealescape($para['phone'])!=''){
 
     $strQry ='INSERT INTO '.tbl_contact_us.' (`name`, `emailid`, `phone`, `mesg`, `location`,`createddate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['mesg'])).'","'.getRealescape($_SESSION['location']).'","'.$today.'")';
	 
	 $resulst=$db->insert($strQry);	
	 	$lastInserId =$db->lastInsertId();		
	 if($lastInserId!=""){
	 	 	ContactMail($db,$lastInserId);
	 }
 	
	 echo json_encode(array("rslt"=>1));		
   }else{
    echo json_encode(array("rslt"=>2)); //failed
   }
 } 
 
 
 function applyjob($db,$para){ 	
   
   //end 
   
   
     $today=date('Y-m-d H:i:s');
	 
	 

   if(getRealescape($para['fname'])!='' && getRealescape($para['lname'])!=''&& getRealescape($para['phone'])!=''&& getRealescape($para['email'])!=''){
	   
	   //pdf 
	  
	
   $allowedExts = array("pdf", "doc", "docx");
    $extension = end(explode(".", $_FILES["upload_resume"]["name"]));
  if(!in_array($extension, $allowedExts)){
	      echo json_encode(array("rslt"=>3)); //failed
		  exit;
	  
	  }
	  
		   
if(isset($_FILES["upload_resume"])){
	
	$newf=str_replace(' ','_',$_FILES["upload_resume"]["name"]);

	$newf=$gallname=time().rand(0,9).$newf;
								  
			
	move_uploaded_file($_FILES["upload_resume"]["tmp_name"],"uploads/resume/".$newf);
}

$url=$_SERVER['SERVER_NAME'].'/uploads/resume/'.$newf;	
				
      $strQry ='INSERT INTO '.tbl_job_apply.' (`fname`, `lname`, `email`,`phone`, `message`, `jobid`, `jobtitle`,`filename`,`createddate`) VALUES ("'.trim(getRealescape($para['fname'])).'","'.trim(getRealescape($para['lname'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['message'])).'","'.trim(getRealescape(base64_decode($para['jobid']))).'","'.getRealescape($para['jobtitle']).'","'.$newf.'","'.$today.'")';
	
	 
	 $resulst=$db->insert($strQry);	
	 $lastInserId =$db->lastInsertId();		
	 if($lastInserId){
	 		carrierMail($db,$lastInserId);
	 }
 	
	 echo json_encode(array("rslt"=>1));		
   }else{
    echo json_encode(array("rslt"=>2)); //failed
   }
 } 
 
 
 function carrierMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
 // $queryuser = "select * from ".tbl_contact_us." where 1=1 and cid =".$userid." ";  
 

  
  
 $queryuser = "select * from ".tbl_job_apply."  where 1=1 and eid =".$userid." ";  
  $userinfo = $db->get_a_line($queryuser); 

  $msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                 
                                   <tr><td>&nbsp; </td></tr>
								   
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">First Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["fname"].'</td>
                                                          </tr>  
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Last Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["lname"].'</td>
                                                          </tr>  
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["email"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr>   
													<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Message</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["message"].'</td>
                                                          </tr>   
														  
														  	<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Job Title</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["jobtitle"].'</td>
                                                          </tr>   
							 						  
														
                                                          
                                                        </tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>
'; 				
$subject='New Career Enquiry "'.$userinfo["jobtitle"].'"';


$priority="3";
	$boundary=md5(uniqid(time()));
	
	//Headers
	$headers .= "Return-Path: ".FROMMAIL."\r\n";
	    $headers .= "Reply-To: ".FROMMAIL."\r\n";
	    $headers .= 'From:'.STORENAME.' <'.FROMMAIL.'>' . "\r\n";
	
//	$headers .= "Bcc:".BCCEMAIL . "\r\n";
	$headers .= "Bcc:".CarrierBCCEMAIL. "\r\n";

	//$headers.="Bcc:kalaivani.pixel@gmail.com\r\n";
 	$headers.="X-Mailer: PHP/".phpversion()."\n";
	$headers.="X-Sender: ".$_SERVER['REMOTE_ADDR']."\n";
	$headers.="X-Priority: ".$priority."\n"; 
	$headers.="MIME-Version: 1.0\n";
	$headers.="Content-Type: multipart/mixed; boundary=\"".$boundary."\"\n";
 	
	//Message
	$message = "--".$boundary."\n";
	$message.="Content-Type: text/html; charset=\"iso-8859-1\"\n";
	$message .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
	$message.="\n";
	
	$message.=$msg;
	
	$message.="<br /><br />\n";
	
	$chk_pdf_path = CAADMIN_DIR."/uploads/resume/".$userinfo["filename"];
	$filename = $userinfo["filename"];
	

	
	$message.=phattach($chk_pdf_path, $filename, $boundary);
	
	$message.="--".$boundary."--\n";
	//$ram='thulasiram.pixel@gmail.com';
	
	 if(@mail(CarrierTO,$subject,$message,$headers)){
		 //return true
	 }
	 
	 $newMessage='<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								   <tr><td>&nbsp; </td></tr>
								   <tr><td>Hi '.$userinfo["fname"].'&nbsp;'.$userinfo["lname"].'<br/> </td></tr>
                                   <tr><td>Thanks for applying '.$userinfo["jobtitle"].'.<br/> We will get in touch with you shortly.  </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
								   
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                              
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>';
  
  send_mail($db,TOEMAIL,'Career Enquiry with Neuberg Diagnostics (Middle East)',$newMessage,'enquiry',STORENAME,$userinfo["email"]);

	
}
 
 
 function feedback($db,$para){ 	
   
   
   
     $today=date('Y-m-d H:i:s');
	 
	    if(getRealescape($para['name'])!='' && getRealescape($para['email'])!=''&& getRealescape($para['phone'])!='' && getRealescape($para['service'])!=''){

   
 
     $strQry ='INSERT INTO '.tbl_feedback_us.' (`name`, `emailid`, `phone`, `service`, `mesg`, `location`,`createddate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['service'])).'","'.trim(getRealescape($para['mesg'])).'","'.getRealescape($_SESSION['location']).'","'.$today.'")';
	 
	 $resulst=$db->insert($strQry);	
	 $lastInserId =$db->lastInsertId();		
	 if($lastInserId!=""){
	 	 	FeedbackMail($db,$lastInserId);
		
	 }
	 
	 
	 echo json_encode(array("rslt"=>1));	
	  }
	  else{
    echo json_encode(array("rslt"=>2)); //failed	
	  }
 
 } 
 
 function pathfinder($db,$para){ 	
  
    
     $sel_session='';
   if($para['sel_session']!=''){
	   
	   $sel_session = implode("<br/>",$para["sel_session"]);  
   
   }
   
 
   
     $today=date('Y-m-d H:i:s');
	
	    if(getRealescape($para['dname'])!='' && getRealescape($para['designation'])!=''&& getRealescape($para['qualification'])!='' && getRealescape($para['institute'])!=''){

   
 
     $strQry ='INSERT INTO '.tbl_pathfinder.' (`dname`, `designation`, `qualification`, `institute`, `phone`, `emailid`, `address`, `sel_selection`, `city`, `pincode`,`createddate`) VALUES ("'.trim(getRealescape($para['dname'])).'","'.trim(getRealescape($para['designation'])).'","'.trim(getRealescape($para['qualification'])).'","'.trim(getRealescape($para['institute'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['emailid'])).'","'.trim(getRealescape($para['address'])).'","'.getRealescape($sel_session).'","'.getRealescape($para['city']).'","'.getRealescape($para['pincode']).'","'.$today.'")';
	
	 
	 
	 $resulst=$db->insert($strQry);	
	 $lastInserId =$db->lastInsertId();		
	 if($lastInserId!=""){
	 	 	pathFinderMail($db,$lastInserId);
		
	 }
	 
	 
	 echo json_encode(array("rslt"=>1));	
	  }
	  else{
    echo json_encode(array("rslt"=>2)); //failed	
	  }
 
 }

 
 
  function service_form($db,$para){ 	
    $today=date('Y-m-d H:i:s');
	 
	   if(getRealescape($para['name'])!='' && getRealescape($para['email'])!=''&& getRealescape($para['phone'])!='' && getRealescape($para['services'])!=''){ 
     $strQry ='INSERT INTO '.tbl_service_request.' (`name`, `emailid`, `phone`, `services`,`adrs`,`mesg`,`location`,`createddate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['services'])).'","'.trim(getRealescape($para['adrs'])).'","'.trim(getRealescape($para['mesg'])).'","'.getRealescape($_SESSION['location']).'","'.$today.'")';
	 
	 $resulst=$db->insert($strQry);	
	 	$lastInserId =$db->lastInsertId();		
	 if($lastInserId!=""){
	 	 	ServiceMail($db,$lastInserId);
	 }
 	
	 echo json_encode(array("rslt"=>1));		
	   }else{
		  	 echo json_encode(array("rslt"=>2));	 
		   }
 } 
 

 
 
 function ContactMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
 // $queryuser = "select * from ".tbl_contact_us." where 1=1 and cid =".$userid." ";  
 

  
  
 $queryuser = "select cu.*,cn.countryname,s.statename,c.cityname from ".tbl_contact_us." cu LEFT JOIN ".tbl_city." c on c.ciid=cu.location LEFT JOIN ".tbl_state." s on c.sid=s.sid LEFT JOIN ".tbl_country." cn on cn.cid=s.cid where 1=1 and cu.cid =".$userid." ";  
  $userinfo = $db->get_a_line($queryuser); 
if(($userinfo["name"]!='') && ($userinfo["emailid"]!='') && ($userinfo["phone"]!='') ){
  $msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								   <tr><td>&nbsp; </td></tr>
                                   <tr><td>Thank you for your query. <br/> Our team would get in touch with you shortly.  </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
								   
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["name"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["emailid"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr>   
													<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Message</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["mesg"].'</td>
                                                          </tr>';   
													if($userinfo["cityname"]!=""){	  
														  	$msg .='<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["cityname"].', '.$userinfo["statename"].', '.$userinfo["countryname"].'.</td>
                                                          </tr>';   
							 						  
													}
                                                          
                                                        $msg .='</tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>
'; 				
    // echo $msg;
    // die;
	send_mail($db,TOEMAIL,'New Enquiry with Neuberg Diagnostics (Middle East)',$msg,'enquiry',STORENAME,$userinfo["emailid"]);
}
 }
 
 function ServiceMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
 // $queryuser = "select * from ".tbl_service_request." where 1=1 and cid =".$userid." ";  
 
 $queryuser = "select sr.*,cn.countryname,s.statename,c.cityname from ".tbl_service_request." sr LEFT JOIN ".tbl_city." c on c.ciid=sr.location LEFT JOIN ".tbl_state." s on c.sid=s.sid LEFT JOIN ".tbl_country." cn on cn.cid=s.cid where 1=1 and sr.cid =".$userid." ";  
 

 
  $userinfo = $db->get_a_line($queryuser); 
  

if(($userinfo["name"]!='') && ($userinfo["emailid"]!='') && ($userinfo["phone"]!='') ){
	
  $msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								  <tr><td>&nbsp; </td></tr>
                                   <tr><td>Thank you for your query. <br/> Our team would get in touch with you shortly.  </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
                                  
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["name"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["emailid"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr>   
														  
														 
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Services</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["services"].'</td>
                                                          </tr>   
														  
														  
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Address</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["adrs"].'</td>
                                                          </tr>   
														  
														     <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Message</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["mesg"].'</td>
                                                          </tr>';   
													if($userinfo["cityname"]!=""){	  
														  $msg .='<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["cityname"].', '.$userinfo["statename"].', '.$userinfo["countryname"].'.</td>
                                                          </tr>';   
													} 
														
                                                          
                                                        $msg .='</tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"><strong>Services Offered : </strong> Health Checks &nbsp;|&nbsp; Home Health Check-up  &nbsp;|&nbsp; Drive-in  &nbsp;|&nbsp; Wellness@work &nbsp;|&nbsp; Hospital Laboratory management </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>
'; 	

	
	send_mail($db,TOEMAIL,'New Service Enquiry with Neuberg Diagnostics (Middle East)',$msg,'service enquiry',STORENAME,$userinfo["emailid"]);
}
 
 } 
 
 function FeedbackMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
 // $queryuser = "select * from ".tbl_feedback_us." where 1=1 and cid =".$userid." ";  
 
 $queryuser = "select fu.*,cn.countryname,s.statename,c.cityname from ".tbl_feedback_us." fu inner JOIN ".tbl_city." c on c.ciid=fu.location inner JOIN ".tbl_state." s on c.sid=s.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid where 1=1 and fu.cid =".$userid." ";  

   
  $userinfo = $db->get_a_line($queryuser); 

  $msg = ' <table>
    <tbody>
    
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
                                     <tr><td>&nbsp; </td></tr>
                                   <tr><td>We appreciate you taking the time to send us your valuable feedback.</br>  Our customer care team would get back to you shortly. </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["name"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["emailid"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr>   
														  
														     <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Service</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["service"].'</td>
                                                          </tr>   
														  
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Message</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["mesg"].'</td>
                                                          </tr>  
														  
														    <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["cityname"].', '.$userinfo["statename"].', '.$userinfo["countryname"].'.</td>
                                                          </tr>   
														  
														   
														</tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
      
     
    </tbody>
  </table>
'; 			


	send_mail($db,TOEMAIL,'New Feedback with Neuberg Diagnostics (Middle East)',$msg,'feebback',STORENAME,$userinfo["emailid"]);
}

 function pathFinderMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
 // $queryuser = "select * from ".tbl_feedback_us." where 1=1 and cid =".$userid." ";  
 
 /*$queryuser = "select fu.*,cn.countryname,s.statename,c.cityname from ".tbl_pathfinder." fu inner JOIN ".tbl_city." c on c.ciid=fu.location inner JOIN ".tbl_state." s on c.sid=s.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid where 1=1 and fu.pfid =".$userid." ";  	*/
 
 $queryuser = "select * from ".tbl_pathfinder." where 1=1 and pfid =".$userid." ";  

   
  $userinfo = $db->get_a_line($queryuser); 

  $msg = '<table>
    <tbody>
    
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
									<td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.AGMAILLOGO.AGLOGO.'"></td>
                                  </tr>
                                     <tr><td>&nbsp;</td></tr>
                                  <tr><td>Thank you for registering. You will get a confirmation on registration in 2 working days. </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Name of the delegate</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["dname"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Designation</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["designation"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Qualification</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["qualification"].'</td>
                                                          </tr>   
														  
														     <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Institute/ College</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["institute"].'</td>
                                                          </tr>   
                                                           <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Phone</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr>  
                                                           <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email id</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["emailid"].'</td>
                                                          </tr> '; 
														 if(!is_null($userinfo["sel_selection"])&& $userinfo["sel_selection"]!=''){
															
															  
														    $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Selected Session</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["sel_selection"].'</td>
                                                          </tr>';  	 
															 
															 } 
														
														  
														   $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Address</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["address"].'</td>
                                                          </tr>
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">City</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["city"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Pincode</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["pincode"].'</td>
                                                          </tr>   
														  
														   
														</tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                    <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">In association with Indian Medical Association Pune branch</td>
                                                  </tr>
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
      
     
    </tbody>
  </table>
'; 			


//echo $msg;
//exit;

	send_pathfindermail(TOEMAIL,'PathFinders 2019 Registration with Neuberg Diagnostics (Middle East)',$msg,'pathfinders',STORENAME,$userinfo["emailid"]);
}
 

 function franchise($db,$para){ 	
	//print_r($para);		exit;
    
	/*
     $sel_session='';
   if($para['sel_session']!=''){
	   
	   $sel_session = implode("<br/>",$para["sel_session"]);  
   
   }
   */
 
   
     $today=date('Y-m-d H:i:s');
	
	    if(getRealescape($para['name'])!='' && getRealescape($para['occupation'])!=''&& getRealescape($para['phone'])!='' && getRealescape($para['emailid'])!='' && getRealescape($para['address'])!='' && getRealescape($para['pincode'])!=''){

   
 
				 $strQry ='INSERT INTO '.tbl_frachise_enquiry.' (`name`, `occupation`, `phone`, `emailid`, `address`, `pincode`, `isactive`, `createDate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['occupation'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['emailid'])).'","'.trim(getRealescape($para['address'])).'","'.getRealescape($para['pincode']).'",1,"'.$today.'")';
				
				 //echo $strQry;	exit;
				 
				 $resulst=$db->insert($strQry);	
				 $lastInserId =$db->lastInsertId();		
				 
				 if($lastInserId){
						franchiseEnquiryMail($db,$lastInserId);
					
				 }
				 
				 
				 echo json_encode(array("rslt"=>1));	
			 
	  }
	  else{
				echo json_encode(array("rslt"=>2)); //failed	
	  }
	
 }

 
 
function franchiseEnquiryMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
 // $queryuser = "select * from ".tbl_feedback_us." where 1=1 and cid =".$userid." ";  
 
 /*$queryuser = "select fu.*,cn.countryname,s.statename,c.cityname from ".tbl_pathfinder." fu inner JOIN ".tbl_city." c on c.ciid=fu.location inner JOIN ".tbl_state." s on c.sid=s.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid where 1=1 and fu.pfid =".$userid." ";  	*/
 
 $queryuser = "select * from ".tbl_frachise_enquiry." where 1=1 and frenq_id =".$userid." ";  
 
   
  $userinfo = $db->get_a_line($queryuser); 

  $msg = '<table>
    <tbody>
    
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
                                     <tr><td>&nbsp; </td></tr>
                                  <tr><td>Thanks for the enquiry, we will get back to you shortly </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["name"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Current Occupation</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["occupation"].'</td>
                                                          </tr>   
														     
                                                           <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile Number</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr>  
                                                           <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["emailid"].'</td>
                                                          </tr> '; 
																								
														  
														   $msg .= '<tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Address</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["address"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Location interested for Franchisee Setup</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["pincode"].'</td>
                                                          </tr>   
														  
														   
														</tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
      
     
    </tbody>
  </table>
'; 			




	send_franchiseEnquirymail(TOEMAIL,'Franchise Enquiry with Neuberg Diagnostics (Middle East)',$msg,'franchise',STORENAME,$userinfo["emailid"]);
}

function send_franchiseEnquirymail($tomail,$mlsubject,$bdymsg,$for,$storename,$customermail=null,$locationadmin=null)
{
		//$bccmail=BCCEMAIL;
		
		$bccmail=BCCEMAIL;
	if($locationadmin!=''){
		$bccmail.=','.$locationadmin;
		}
		
		
	/*	
	if($customermail!=''){
		$bccmail.=','.$customermail;
		}*/
		
	
 
	/* if($tomail == ''){
	$to = TOEMAIL;	
	 }
	 else
	 {
		$to =$tomail; 
	 }	 */
	 
//$to ='crm@ehrlichlab.com';
//$to ='arunraja.pixel@gmail.com';
	
	
	
	
	$subject=$mlsubject;
	$headers  = 'MIME-Version: 1.0' . "\r\n"; 
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$headers .= "Return-Path: \r\n";
	$headers .= "Reply-To: crm@ehrlichlab.com\r\n";
//	$headers .= "Reply-To: arunraja.pixel@gmail.com\r\n";
	$headers .= 'From:'.STORENAME.' <pravin@pixel-studios.com>' . "\r\n";
		$headers .= "Bcc:".BCCEMAIL . "\r\n";
//$headers .= "Bcc:".$bccmail. "\r\n";
//$headers .= "Cc:pravin@pixel-studios.com\r\n";
//$headers .= "Cc:info@neubergdiagnostics.com\r\n";


	//echo "Mail Functionality";	exit;
	
	if(mail($customermail,$subject,$bdymsg,$headers)){
		
	}
	else{
	}	
}
 
 
  function getBasicPackagePrice($db){
   if (isset($_SESSION['location'])) {	  
    $strQry ="select sid from ".tbl_city." where isactive=1 and ciid='".trim($_SESSION['location'])."'";
	
	 $rst=$db->get_a_line($strQry);	
   if($rst['sid']=='1'){ // TamilNadu
	$resulst  ='2,000/-'; 
	}	
	else if($rst['sid']=='2'){ // Karnataka
	$resulst  ='1,200/-'; 
	}	
	else if($rst['sid']=='7'){ // Telangana
	$resulst  ='1,200/-'; 
	}
	else if($rst['sid']=='10'){ // kerala
	$resulst  ='1,000/-'; 
	}	
	else{
		$resulst='';
		}
  }
	else{
		$resulst='';
		}
		 return $resulst;
			
}

 function getMotherPackagePrice($db){
   if (isset($_SESSION['location'])) {	  
    $strQry ="select sid from ".tbl_city." where isactive=1 and ciid='".trim($_SESSION['location'])."'";
	
	 $rst=$db->get_a_line($strQry);	
   if($rst['sid']=='1'){ // TamilNadu
	$resulst  ='1,200/-'; 
	}	
	else if($rst['sid']=='2'){ // Karnataka
	$resulst  ='1,250/-'; 
	}	
	else if($rst['sid']=='7'){ // Telangana
	$resulst  ='1,200/-'; 
	}
	else if($rst['sid']=='10'){ // kerala
	$resulst  ='950/-'; 
	}	
	else{
		$resulst='';
		}
  }
	else{
		$resulst='';
		}
		 return $resulst;
			
}

function getBasicPackagePricePayment($db){
   if (isset($_SESSION['location'])) {	  
   
   $cond.=' and pc.ciid="'.$_SESSION['location'].'"';
   
  /* $strQry ="SELECT c.cityname,pm.banner_photo,pm.pmid,pm.packagetitle, pm.packageslug, pm.`aboutpackages`,pm.pdftitle FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1  WHERE pm.isactive=1 $cond ORDER BY pm.packagetitle ASC ";*/
   
    $strQry ="SELECT pc.optional_price FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1  WHERE pm.isactive=1 $cond and pm.pmid='28' ";
	/*echo $strQry;
	exit;*/
   // $strQry ="select sid from ".tbl_city." where isactive=1 and ciid='".trim($_SESSION['location'])."'";
	
	 $rst=$db->get_a_line($strQry);	
   
   if($rst['optional_price']!='' && $rst['optional_price']>0){ // Other Payment
	$resulst  =$rst['optional_price']; 
	}	
	else{ 
		$resulst='';
		}
		
		
  }
	else{
		$resulst='';
		}
		 return $resulst;
			
}


function motherpage($db,$para){ 	
   
   
   
     $today=date('Y-m-d H:i:s');
	 
	 

   if(getRealescape($para['name'])!='' && getRealescape($para['email'])!=''&& getRealescape($para['phone'])!=''){
 
     $strQry ='INSERT INTO '.tbl_motherday_packages.' (`name`, `emailid`, `phone`, `city`,`package`,`location` ,`createddate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['city'])).'","'.trim(getRealescape($para['package'])).'","'.getRealescape($_SESSION['location']).'","'.$today.'")';
	 
	 $resulst=$db->insert($strQry);	
	 	$lastInserId =$db->lastInsertId();		
	 if($lastInserId!=""){
	 	 	MotherdayMail($db,$lastInserId);
			
		//	sendSMS($para['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
	 }
 	
	 echo json_encode(array("rslt"=>1));		
   }else{
    echo json_encode(array("rslt"=>2)); //failed
   }
 } 

 
function healthpage($db,$para){ 	
   
   
   
     $today=date('Y-m-d H:i:s');
	 
	 

   if(getRealescape($para['name'])!='' && getRealescape($para['email'])!=''&& getRealescape($para['phone'])!=''){
 
     $strQry ='INSERT INTO '.tbl_home_sample_collection_packages.' (`name`, `emailid`, `phone`, `city`,`package`,`location` ,`createddate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['city'])).'","'.trim(getRealescape($para['package'])).'","'.getRealescape($_SESSION['location']).'","'.$today.'")';
	 
	 $resulst=$db->insert($strQry);	
	 	$lastInserId =$db->lastInsertId();		
	 if($lastInserId!=""){
	 	 	sampleCollectionMail($db,$lastInserId);
			
		//	sendSMS($para['phone'],'Thank you for contacting Neuberg Diagnostics (Middle East). Our Customer care team will get back to you shortly.');
	 }
 	
	 echo json_encode(array("rslt"=>1));		
   }else{
    echo json_encode(array("rslt"=>2)); //failed
   }
 } 

function healthpagepayment($db,$para){ 	
   
   
   
     $today=date('Y-m-d H:i:s');
	 
	 

   if(getRealescape($para['name'])!='' && getRealescape($para['email'])!=''&& getRealescape($para['phone'])!=''){
	   
	   
	   //For Payment Update
	   if (isset($_SESSION['location'])) {	  
   
   $cond.=' and pc.ciid="'.$_SESSION['location'].'"';
   	
	   }
	   else{
		      echo json_encode(array("rslt"=>2)); //failed
			  exit;
		   }
	   
    $strQry ="SELECT pc.optional_price FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1  WHERE pm.isactive=1 $cond and pm.pmid='28' ";
	
	 $rst=$db->get_a_line($strQry);	
   
   if($rst['optional_price']!='' && $rst['optional_price']>0){ // Other Payment
	$amount  =$rst['optional_price']; 
	//echo 	$amount;
	$tid=time().rand(10*45, 100*98);
	
	 $strQry12 ='INSERT INTO '.tbl_home_sample_collection_packages_payment.' (`name`, `emailid`, `phone`, `city`,`package`,`amount`,`tid`,`location` ,`createddate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['city'])).'","'.trim(getRealescape($para['package'])).'","'.trim(getRealescape($rst['optional_price'])).'","'.$tid.'","'.getRealescape($_SESSION['location']).'","'.$today.'")';
	
	
	 $resulst12=$db->insert($strQry12);	
	 	$orderid =$db->lastInsertId();	
		$_SESSION['access_id'] = $orderid;	
		
	 if($orderid){
	paymentRedirect($amount,$para,$orderid,$tid);
	 }
	else{
    echo json_encode(array("rslt"=>2)); //failed
   }
	
	
	}	
	    //For Payment Update End
 
     $strQry ='INSERT INTO '.tbl_home_sample_collection_packages.' (`name`, `emailid`, `phone`, `city`,`package`,`location` ,`createddate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['city'])).'","'.trim(getRealescape($para['package'])).'","'.getRealescape($_SESSION['location']).'","'.$today.'")';
	 
	 $resulst=$db->insert($strQry);	
	 	$lastInserId =$db->lastInsertId();		
	 if($lastInserId){
	 	 	sampleCollectionMail($db,$lastInserId);
	 }
 	
	 echo json_encode(array("rslt"=>1));		
   }else{
    echo json_encode(array("rslt"=>2)); //failed
   }
 } 
 
 
 function MotherdayMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
 // $queryuser = "select * from ".tbl_contact_us." where 1=1 and cid =".$userid." ";  
 

  
  
 $queryuser = "select cu.*,cn.countryname,s.statename,c.cityname from ".tbl_motherday_packages." cu inner JOIN ".tbl_city." c on c.ciid=cu.location inner JOIN ".tbl_state." s on c.sid=s.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid where 1=1 and cu.cid =".$userid." ";  
  
  $userinfo = $db->get_a_line($queryuser); 

if(($userinfo["name"]!='') && ($userinfo["emailid"]!='') && ($userinfo["phone"]!='') ){
  $msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								   <tr><td>&nbsp; </td></tr>
                                   <tr><td>Thanks for your enquiry! <br/>We will get in touch with you shortly.  </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
								   
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["name"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["emailid"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr>   
													<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Package</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["package"].'</td>
                                                          </tr>   
														  
														  	<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["cityname"].', '.$userinfo["statename"].', '.$userinfo["countryname"].'.</td>
                                                          </tr>   
							 						  
														
                                                          
                                                        </tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>
'; 				

	send_mail($db,TOEMAIL,'Mother\'s day Enquiry with Neuberg Diagnostics (Middle East)',$msg,'enquiry',STORENAME,$userinfo["emailid"]);
}
 }
 function sampleCollectionMail($db,$userid){
	$storeId = '1';
    /*$storelogo = getStoreLogo($db,$storeId,'ecomeLogo');		 
	$logocolor = getStoreLogo($db,$storeId,'emailtemplatecolor');
	$storename = getStoreLogo($db,$storeId,'store_name');
	*/
	//$storename ='Ner';
	 //get user information 
 // $queryuser = "select * from ".tbl_contact_us." where 1=1 and cid =".$userid." ";  
 

  
  
 $queryuser = "select cu.*,cn.countryname,s.statename,c.cityname from ".tbl_home_sample_collection_packages." cu inner JOIN ".tbl_city." c on c.ciid=cu.location inner JOIN ".tbl_state." s on c.sid=s.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid where 1=1 and cu.cid =".$userid." ";  
  $userinfo = $db->get_a_line($queryuser); 

  $msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								   <tr><td>&nbsp; </td></tr>
                                   <tr><td>Thanks for booking the health check-up! <br/>We will get in touch with you shortly.  </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
								   
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["name"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["emailid"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr>   
													<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Package</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["package"].'</td>
                                                          </tr>   
														  
														  	<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["cityname"].', '.$userinfo["statename"].', '.$userinfo["countryname"].'.</td>
                                                          </tr>   
							 						  
														
                                                          
                                                        </tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>
'; 				

	send_mail($db,TOEMAIL,'New Health check-up  Enquiry with Neuberg Diagnostics (Middle East)',$msg,'enquiry',STORENAME,$userinfo["emailid"]);
}

function autocomplete_testname($db,$serialdata){
	
	$display_data = array();
	
		
		
		/*	$str_query = " SELECT CONCAT(`visitor_mobile`, ' - ' , visitor_name  ) as disp_rslt, visitor_id FROM ".TPLPrefix."visitor WHERE 1=1  and  `visitor_mobile` like '%".$serialdata['srch_keyword']."%' and IsActive<>2";
				*/
					$str_query = "SELECT testtitle as disp_rslt, tmid  FROM ".tbl_testmanagement." WHERE 1=1  and  `testtitle` like '%".$serialdata['srch_keyword']."%' and IsActive=1 and ciid='".trim($_SESSION['location'])."' limit 0,10";
				
				
				$rslt_data = $db->get_rsltset($str_query);
				
				
				if(isset($rslt_data)){		
		foreach($rslt_data as $rslt_data_S)	{
			$display_data[] = array("value"=> $rslt_data_S['disp_rslt'],"data"=> $rslt_data_S['tmid']);	
		}	
	}	
	
	$suggestions = array("suggestions"=>$display_data);
	echo json_encode($suggestions);
	 
}


//fever panel start 

function getFeverPanel($db,$locationname,$packageslug,$count){ 

 
 
	
	 
	 $checkprod='';
	  if($packageslug!=''){
	 $checkprod="  and pm.packageslug!='".$packageslug."' ";
	 }	
	 

	
	$cond='';
	//type of use
	
	
	if($_SESSION['location']!='' ){
	
	$cond.=' and pc.ciid="'.$_SESSION['location'].'"';
	
		}
		else{
			$cond.=' and pc.ciid="1"';}
	

	 	
	 		$strQry ="SELECT DISTINCT (CASE
    WHEN c.merchant_id !='' THEN 'Add to Cart'
    ELSE 'Add to Enquiry'
END)as cart_title,c.city_slug, pm.banner_photo,pm.pmid,pm.packagetitle, pm.packageslug,pm.pdftitle, pm.`aboutpackages`,pm.pdftitle,pc.pdftitle as cpdf,pm.price FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1 WHERE pm.isactive=1 and pm.pmid IN (39,40,41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57,58)  $checkprod $cond ORDER BY pm.packagetitle ASC ";
//echo $strQry; die();
	 $resulst=$db->get_rsltset($strQry);		 
 	 return $resulst;
 } 
//fever panel end

function getTestlistHomeVisit($db,$para){ 
 
 	if($_SESSION['location']!='' ){
		
		
	
	$cond.=' and  t.ciid="'.$_SESSION['location'].'"';
	
		}
		
   $strQry ="SELECT t.tmid,upper(t.testtitle) testtitle FROM ".tbl_testmanagement." t left join ".tbl_department." d on d.depid=t.depid and d.isactive=1  left join ".tbl_city." c on c.ciid=t.ciid and c.isactive=1 WHERE t.isactive=1  $cond  ORDER BY t.priority asc, t.testtitle ASC ";
	 
	  
	$rsltMenu=$db->get_rsltset($strQry);	
	$data_details='';
	foreach($rsltMenu as $test){
		$data_details.='<option value="'.$test['tmid'].'">'.$test['testtitle'].'</option>';
		}
		
		echo json_encode(array("rslt"=>1,'data_details'=>$data_details));	
 
 //echo $data_details;	
 exit;
 
 }
 
 function getPackagelistHomeVisit($db,$para){ 
 
 	if($_SESSION['location']!='' ){
		
		
	
	$cond.=' and pc.ciid="'.$_SESSION['location'].'"';
	
		}
		
		
		 $strQry ="SELECT pm.pmid,pm.packagetitle FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 left join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1 WHERE pm.isactive=1 $cond ORDER BY pm.packagetitle ASC ";
  
	 
	  
	$rsltMenu=$db->get_rsltset($strQry);	
	$data_details='';
	foreach($rsltMenu as $test){
		$data_details.='<option value="'.$test['pmid'].'">'.$test['packagetitle'].'</option>';
		}
		
		echo json_encode(array("rslt"=>1,'data_details'=>$data_details));	
 
 //echo $data_details;	
 exit;
 
 }


function autocomplete_testname_for_home_visit($db,$serialdata){
	
	$display_data = array();
	
		
		
		/*	$str_query = " SELECT CONCAT(`visitor_mobile`, ' - ' , visitor_name  ) as disp_rslt, visitor_id FROM ".TPLPrefix."visitor WHERE 1=1  and  `visitor_mobile` like '%".$serialdata['srch_keyword']."%' and IsActive<>2";
				*/
					$str_query = "SELECT testtitle as disp_rslt, tmid  FROM ".tbl_testmanagement." WHERE 1=1  and  `testtitle` like '%".$serialdata['srch_keyword']."%' and IsActive=1 and ciid='".trim($_SESSION['location'])."' limit 0,10";
				
				
				$rslt_data = $db->get_rsltset($str_query);
				
				
				if(isset($rslt_data)){		
		foreach($rslt_data as $rslt_data_S)	{
			$display_data[] = array("value"=> $rslt_data_S['disp_rslt'],"data"=> base64_encode($rslt_data_S['tmid']));	
		}	
	}	
	
	$suggestions = array("suggestions"=>$display_data);
	echo json_encode($suggestions);
	 
}

function autocomplete_packagename_for_home_visit($db,$serialdata){
	
	$display_data = array();
	
		
		
		/*	$str_query = " SELECT CONCAT(`visitor_mobile`, ' - ' , visitor_name  ) as disp_rslt, visitor_id FROM ".TPLPrefix."visitor WHERE 1=1  and  `visitor_mobile` like '%".$serialdata['srch_keyword']."%' and IsActive<>2";
				*/
				
				

	
	$str_query = "SELECT pm.packagetitle disp_rslt, pm.pmid  FROM ".tbl_packagemanagement." pm INNER join ".tbl_packagetestcomponents." pc on pc.pmid=pm.pmid AND pc.isactive=1 inner join ".tbl_city." c on c.ciid=pc.ciid and c.isactive=1 WHERE 1=1  and  pm.packagetitle like '%".$serialdata['srch_keyword']."%' and pm.IsActive=1 and pc.ciid='".trim($_SESSION['location'])."' limit 0,10";

					/*$str_query = "SELECT testtitle as disp_rslt, tmid  FROM ".tbl_packagemanagement." WHERE 1=1  and  `testtitle` like '%".$serialdata['srch_keyword']."%' and IsActive=1 and ciid='".trim($_SESSION['location'])."' limit 0,10";*/
				
				
				$rslt_data = $db->get_rsltset($str_query);
				
				
				if(isset($rslt_data)){		
		foreach($rslt_data as $rslt_data_S)	{
			$display_data[] = array("value"=> $rslt_data_S['disp_rslt'],"data"=> base64_encode($rslt_data_S['pmid']));	
		}	
	}	
	
	$suggestions = array("suggestions"=>$display_data);
	echo json_encode($suggestions);
	 
}


function getcart_item_dynamic($db,$serialdata){
	
	$getCurrencyFormat= getCurrencyFormat($db);
	$getcartpackage=getCartItemsPackages($db);
	
	$getCartTests=getCartTests($db);
	$cart_details.='';
	$total_amount ='';
$cart_details.='<div class=cart_list_wrapper>
                                <ul class="cart_list_container">';

                                if($getcartpackage) { 
								
								
								foreach($getcartpackage as $package){
									$total_amount +=$package['price'];
									


$cart_details.='<li class="carts">
                                        <div class="carts_wrapper">
                                            <div class="card_title">
                                                <h2 class="packages_title">'.$package['packagetitle'].'<span class="label-sm package-label">'. $package['product_type'].'</span>
                                                </h2>
                                            </div>
                                            <div class="card_price price_tag">
                                                <p class="btns btns_price">';
                                                   
                                                   
                                                  if($package['price']!=''){
                                                  $cart_details.='  <span>'.$getCurrencyFormat['currency_format'].' '.$package['price'].'</span>';
                                            } 
                                                    
                                                
                                                    
                                               $cart_details.=' </p>
                                                <p class="btns btns_discard">
                                                    <span class="btns-text">
                                                        <a onClick="return removeCartHomeVisit('.'&#39;'.base64_encode(trim($package['shopID'])).'&#39;'.')"
                                                            href="javascript:void(0)" class="cart-btn">
                                                            <span>x</span>
                                                        </a>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </li>';

                                 } } 

                                  if($getCartTests) { 
								
								
								foreach($getCartTests as $tests){
									$total_amount +=$tests['price'];



                                        $cart_details.=' <li class="carts">
                                        <div class="carts_wrapper">
                                            <div class="card_title">
                                                <h2 class="packages_title">'.$tests['testtitle'].'<span class="label-sm test-label">'. $tests['product_type'].'</span>
                                                </h2>
                                            </div>
                                            <div class="card_price price_tag">
                                                <p class="btns btns_price">';
                                                  
                                                  if($tests['price']>0){ 
                                                  $cart_details.='  <span>'.$getCurrencyFormat['currency_format'].' '.$tests['price'];
                                                         } 
                                                    $cart_details.='</span>
                                                    
                                                   
                                                    
                                                </p>
                                                <p class="btns btns_discard">
                                                    <span class="btns-text">
                                                        <a onClick="return removeCartHomeVisit('.'&#39;'.base64_encode(trim($tests['shopID'])).'&#39;'.')"
                                                            href="javascript:void(0)" class="cart-btn">
                                                            <span>x</span>
                                                        </a>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </li>';

                                   } }


                                 $cart_details.='</ul>';
                              
                                    
                                   if($total_amount>0){
                                     $cart_details.='<div class="total_charges text-right">
                                        <span class="title">Total Amount </span>
                                        <p class="charges">
                                        
                                            <span>'.$getCurrencyFormat['currency_format'].' '.number_format((float)$total_amount, 2, '.', '').'</span>
                                        </p>
                                    </div>';
                                    } 
                               
                                $cart_details.='</div>

                            </div>';
							
						
							
							echo json_encode(array("rslt"=>1,'data_details'=>$cart_details));
							exit;	
							
							
}

function getPackageListDropDown($db) {
	
	//$StrQry="select pmid AS Id,packagetitle AS Name from ".tbl_packagemanagement." where IsActive = '1' order by packagetitle asc";
	$StrQry = "SELECT pm.pmid as Id, pm.packagetitle as Name FROM ".tbl_packagemanagement." pm INNER JOIN ".tbl_packagetestcomponents." pc ON pc.pmid = pm.pmid AND pc.isactive = 1 INNER JOIN ".tbl_city." c ON c.ciid = pc.ciid AND c.isactive = 1 WHERE 1 = 1 AND pm.IsActive = 1 AND pc.ciid = '".trim($_SESSION['location'])."' order by pm.packagetitle ";
	$resQry = $db->get_rsltset($StrQry);
	$strSelHtml = '';
	foreach($resQry as $val) {
		$strSelHtml=$strSelHtml."<option value=".base64_encode($val['Id'])." >".$val['Name']."</option>";
	}
	
	return $strSelHtml;
}


function autocomplete_headersearch($db,$serialdata){
	
	$display_data = array();
	
	//$str_query = "SELECT testtitle as disp_rslt, tmid  FROM ".tbl_testmanagement." WHERE 1=1  and  `testtitle` like '%".$serialdata['srch_keyword']."%' and IsActive=1 and ciid='".trim($_SESSION['location'])."' UNION SELECT packagetitle AS disp_rslt, pmid as tmid FROM ".tbl_packagemanagement." WHERE 1 = 1 AND `packagetitle` LIKE '%".$serialdata['srch_keyword']."%' AND IsActive = 1 AND ciid = '".trim($_SESSION['location'])."' UNION SELECT labname AS disp_rslt, mlid as tmid FROM ".tbl_managelab." WHERE 1 = 1 AND `labname` LIKE '%".$serialdata['srch_keyword']."%' AND IsActive = 1 AND ciid = '".trim($_SESSION['location'])."' limit 0,10";
	
	/*
	
	SELECT testtitle AS disp_rslt, tmid AS disp_id, "TMID" as tbl_fld FROM neu_testmanagement WHERE 1 = 1 AND `testtitle` LIKE '%blood%' AND IsActive = 1 AND ciid = '1' UNION SELECT packagetitle AS disp_rslt, p.pmid AS disp_id, "PMID" as tbl_fld FROM neu_packagemanagement p LEFT JOIN neu_packagetestcomponents pc ON p.pmid = pc.pmid WHERE
    1 = 1 AND `aboutpackages` LIKE '%blood%' AND p.IsActive = 1 AND pc.ciid = '1' UNION SELECT labname AS disp_rslt, mlid AS disp_id, "MLID" as tbl_fld FROM neu_managelab WHERE 1 = 1 AND `labname` LIKE '%blood%' AND IsActive = 1 AND ciid = '1'
	
	*/
	
	
	$str_query = "SELECT testtitle as disp_rslt, tmid as disp_id FROM ".tbl_testmanagement." WHERE 1=1  and  `testtitle` like '%".$serialdata['srch_keyword']."%' and IsActive=1 and ciid='".trim($_SESSION['location'])."' UNION SELECT
    packagetitle AS disp_rslt, p.pmid as disp_id FROM ".tbl_packagemanagement." p LEFT JOIN ".tbl_packagetestcomponents." pc ON p.pmid = pc.pmid WHERE 1 = 1 AND `aboutpackages` LIKE '%".$serialdata['srch_keyword']."%' AND p.IsActive = 1 AND pc.ciid = '".trim($_SESSION['location'])."' UNION SELECT labname AS disp_rslt, mlid as disp_id FROM ".tbl_managelab." WHERE 1 = 1 AND `labname` LIKE '%".$serialdata['srch_keyword']."%' AND IsActive = 1 AND ciid = '".trim($_SESSION['location'])."' limit 0,10";
	
	//echo $str_query;exit;			
	$rslt_data = $db->get_rsltset($str_query);
				
				
	if(isset($rslt_data)){		
		foreach($rslt_data as $rslt_data_S)	{
			$display_data[] = array("value"=> $rslt_data_S['disp_rslt'],"data"=> $rslt_data_S['tmid']);	
		}	
	}	
	
	$suggestions = array("suggestions"=>$display_data);
	echo json_encode($suggestions);
	 
}

function saveEnquiry($db,$para){ 	
  // print_r($para); die();
   
   
     $today=date('Y-m-d H:i:s');
	 
	 

   if(getRealescape($para['name'])!='' && getRealescape($para['email'])!=''&& getRealescape($para['phone'])!=''){
 
     $strQry ='INSERT INTO '.tbl_enquiry_now.' (`name`, `source`,`emailid`, `phone`, `package`, `location`,`createddate`) VALUES ("'.trim(getRealescape($para['name'])).'","'.trim(getRealescape($para['source'])).'","'.trim(getRealescape($para['email'])).'","'.trim(getRealescape($para['phone'])).'","'.trim(getRealescape($para['package'])).'","'.getRealescape($_SESSION['location']).'","'.$today.'")';
	// echo $strQry; die();
	 $resulst=$db->insert($strQry);	
	 	$lastInserId =$db->lastInsertId();		
	 if($lastInserId!=""){
	 	 	//ContactMail($db,$lastInserId);
			EnquiryMail($db,$lastInserId);
	 }
 	
	 echo json_encode(array("rslt"=>1));		
   }else{
    echo json_encode(array("rslt"=>2)); //failed
   }
 } 
 
 
 function EnquiryMail($db,$userid){
	$storeId = '1';
    
  
  
 $queryuser = "select cu.*,cn.countryname,s.statename,c.cityname from ".tbl_enquiry_now." cu LEFT JOIN ".tbl_city." c on c.ciid=cu.location LEFT JOIN ".tbl_state." s on c.sid=s.sid LEFT JOIN ".tbl_country." cn on cn.cid=s.cid where 1=1 and cu.cid =".$userid." ";  
  $userinfo = $db->get_a_line($queryuser); 
if(($userinfo["name"]!='') && ($userinfo["emailid"]!='') && ($userinfo["phone"]!='') ){
  $msg = '<table>
    <tbody>
      <tr>
        <td class="tl"></td>
        <td class="b"></td>
        <td class="tr"></td>
      </tr>
      <tr>
        <td class="b"></td>
        <td class="body"> 
          <div class="content" style="display: block;">
            <table>
              <tbody>
                <tr>
                  <td align="center" valign="top" height="300" colspan="2">
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="'.$logocolor.'" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                  <tr>
								  <td height="10" style="border-bottom:2px solid #612c9a;background-color:#612c9a;">
                                    <img src="'.MAILLOGO.LOGO.'"></td>
                                  </tr>
								   <tr><td>&nbsp; </td></tr>
                                   <tr><td>Thank you for your query. <br/> Our team would get in touch with you shortly.  </td></tr>
                                  <tr>
                                   <tr><td>&nbsp; </td></tr>
								   
                                  <tr>
                                    <td valign="top">
                                      <table cellspacing="0" cellpadding="0" border="0" width="100%">
                                        <tbody>
                                          <tr>
                                            <td width="74%" valign="top">
                                              <table cellspacing="0" cellpadding="0" border="0" align="center" width="98%">
                                                <tbody>                                                  
                                                 
                                                  
												  <tr>
                                                    <td height="30">
                                                      <table cellspacing="0" cellpadding="0" border="0" width="100%" style="">
                                                        <tbody>
                                                          <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Name</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["name"].'</td>
                                                          </tr>   
														  
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email ID</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["emailid"].'</td>
                                                          </tr>   
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["phone"].'</td>
                                                          </tr> 

                                                     <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Package</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["package"].'</td>
                                                          </tr> 														  
													';   
													if($userinfo["cityname"]!=""){	  
														  	$msg .='<tr>
                                                     <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$userinfo["cityname"].', '.$userinfo["statename"].', '.$userinfo["countryname"].'.</td>
                                                          </tr>';   
							 						  
													}
                                                          
                                                        $msg .='</tbody>
                                                      </table>
                                                    </td>
                                                  </tr>
												  
                                                  <tr>
                                                    <td>&nbsp;</td>
                                                  </tr>
                                        
                                                  <tr>
                                                    <td height="30" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;"> </td>
                                                  </tr>
                                                  
                                                  <tr>
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').' '.STORENAME.'.</td>
                                                  </tr>
                                                </tbody>
                                              </table>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
                            </td>
                          </tr>
                          
                        </tbody>
                      </table>
                      
                  </td>
                </tr>
              </tbody>
            </table>
          </div>      
        </td>
        <td class="b"></td>
      </tr>
      <tr>
        <td class="bl"></td>
        <td class="b"></td>
        <td class="br"></td>
      </tr>
    </tbody>
  </table>
'; 				

	send_mail($db,TOEMAIL,'New Enquiry with Neuberg Diagnostics (Middle East)',$msg,'enquiry',STORENAME,$userinfo["emailid"]);
}
 }
 
 
?>