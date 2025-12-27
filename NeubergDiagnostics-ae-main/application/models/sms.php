<?php

function sendSMS($to,$message)
{
	  $api_url = "http://ntransapi.alertsindia.in/Desk2web/SendSMS.aspx?".
        http_build_query(array(
			'UserName' => 'ehrlabsms',
            'password'  => 'AJRj6kEDw',
       		'MobileNo'  => $to,
			'SenderID'    => 'EHRLAB',
			'CDMAHeader'    => 'EHRLAB',
            'message'  =>$message,
			'isFlash'    => 'False'
			));
			
			//'messageid' => time(),
    $response = file_get_contents($api_url);	
}

?>