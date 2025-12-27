<?php

require_once 'PHPMailerAutoload.php';

define('BCCEMAIL','info@neubergdiagnostics.com,info.neubergdiagnostics@gmail.com,maria@neubergdiagnostics.com,gokulm.pixel@gmail.com,technicalsupport@isolve.co.in,saravanan.rajendran@isolve.co.in,vaatsalya.shetty@neuberganand.com,donotreply@neubergdiagnostics.com,websupport@pixel-studios.com'); // Live

define('STORENAME','Neuberg Diagnostics');
define('FROMMAIL','donotreply@neubergdiagnostics.com');
define('USERNAME','donotreply@neubergdiagnostics.com');
define('PASSWORD','Neuberg@2222');
define('TOEMAIL','info.neubergdiagnostics@gmail.com');

define('secret_key',"HJhjh89yh22349df7bcac0d4f7f03kd");
define('APIKEY',"D9F52A6F-58F5-42F4-8B0D-914F1606C9C9");

function send_mail($db,$tomail,$mlsubject,$bdymsg,$for,$storename,$customermail=null,$locationadmin=null)
{
         $bccmail=BCCEMAIL;
        $bccmail.=',satish.manjunath@neubergdiagnostics.com, vinod.kumaran@neubergdiagnostics.com, vinay@neubergdiagnostics.com';
    
	$subject=$mlsubject;
    $to = 'nml.customercare@neubergdiagnostics.com'; 
    $mail = new PHPMailer;
    $mail->isSMTP();
    $mail->SMTPDebug = 0;
    $mail->isHTML(true);
	$mail->Host = "smtp.gmail.com";
    $mail->Port = 587;
    $mail->SMTPSecure = 'TLS';
    $mail->SMTPAuth = true;
	$mail->Username = USERNAME;
    $mail->Password = PASSWORD;
    $mail->From = FROMMAIL;
    $mail->AddReplyTo(FROMMAIL, 'Neuberg Diagnostics');
 	$mail->setFrom(FROMMAIL, 'Neuberg Diagnostics');
    $mail->addAddress($to);
    
    $mail->Subject = $subject;
    $mail->msgHTML($bdymsg);
    if($bccmail != ''){
        foreach(explode(',',$bccmail) as $mails){
          //  echo $mails."kk";
         $mail->addBCC($mails);
        }
    }
    
    if (!$mail->send()) {
      echo  $error = "Mailer Error: " . $mail->ErrorInfo;
        
    } 
    else {
       
	 	header("Location:thanks.php");
	    echo "success";
		return 1;
    }
}


function getRealescape($data)
{	
	$escape = 	str_replace("'","\'",$data);
	$escape = 	str_replace('"','\"',$escape);
	return $escape;
}


    $today=date('Y-m-d H:i:s');
	 


	     
    $fname = $_POST['fname'];
    $email = $_POST['email'];
    $mobile = $_POST['phone'];
	$location = $_POST['location'];
	
	 

   if(getRealescape($fname)!='' && getRealescape($mobile)!=''){
 

 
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
                       <table cellspacing="0" cellpadding="0" border="0" bgcolor="#5d2582" width="600">
                        <tbody>
                          <tr>
                            <td valign="top" style="padding:10px;">
                              <table cellspacing="0" cellpadding="5" border="0" bgcolor="#ffffff" width="600">
                                <tbody>
                                 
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
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$_POST["fname"].'</td>
                                                          </tr>   
														  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Email</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$_POST["email"].'</td>
                                                          </tr>  
														
														  
														   <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Mobile No</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$_POST["phone"].'</td>
                                                          </tr> ';
                                                        if($_POST["location"]!=''){               
                                                        $msg .= '  <tr>
                                                            <td width="34%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">Location</td>
                                                            <td width="2%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">:</td>
                                                            <td width="64%" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;vertical-align: top;">'.$_POST["location"].'</td>
                                                          </tr> ';  
                                                        }
                                            
                                                       $msg .= ' </tbody>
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
                                                    <td height="20" style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; font-weight:normal; line-height:18px; color:#000;">&copy; Copyrights Reserved   '.date('Y').'  Neuberg Diagnostics.</td>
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
   //echo $msg;
 	send_mail($db,TOEMAIL,' HeathCare Checkup Enquiry with Neuberg Diagnostics',$msg,'enquiry',STORENAME,TOEMAIL);
	 	 
      
        $dataAPI = array("LeadDateTime"=>date("Y-m-d H:i"),"Name"=>$_POST['fname'],"EmailID"=>$_POST['email'],"Phone"=>$_POST['phone'],"Location"=>$_POST['location'],"EnquiryType"=>" Dr. Ajay Shah","apikey"=>APIKEY);
        callSaveLeadAPI($db,$dataAPI,$records_det);
         
		$dataAPI = array("CALL_TYPE"=>'outbound',"CONTACT_NO"=>$_POST['phone'],"EmailID"=>$_POST['email'],"PATIENT_NAME"=>$_POST['fname'],"SAMPLE_TYPE"=>" Dr. Ajay Shah","ADDRESS"=>$_POST['location']);
                callPushLeadAPI($db,$dataAPI,$records_det);
 
   }
   
   
   
   
function callSaveLeadAPI($db,$data,$records){
    array_walk_recursive($data,function(&$item){$item=strval($item);});
 	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "http://reports.anandlab.com/v3/digimarket.asmx/SaveLead");
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($data));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_TIMEOUT,1000);
	curl_setopt($ch, CURLOPT_HTTPHEADER , array(
    "cache-control: no-cache",
    "content-type: application/json"
  ));
	$res_data = curl_exec($ch);
	
	$err = curl_error($curl);
	curl_close ($ch); 
 	
}

function callPushLeadAPI($db,$data,$records){
    array_walk_recursive($data,function(&$item){$item=strval($item);});
	
	$username='NeuBergLeadQuery';
	$password='iSolve123$';
 
	$headervar = array_merge($headers,$headers1);
 	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, "https://imedneuberg.in/Neuberg_CRM_LeadQueryApi/API/LeadQuery/GetLeadQuery");
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_POSTFIELDS,json_encode($data));
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_TIMEOUT,1000); 
	curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headervar);
	curl_setopt($ch, CURLOPT_HTTPHEADER , array(
	 "cache-control: no-cache",
    "content-type: application/json",
	"UserName: NeuBergLeadQuery",
	"Password:iSolve123$"
  ));
	$res_data = curl_exec($ch);
	
	$err = curl_error($curl);
	curl_close ($ch); 
 	
}
