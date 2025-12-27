<?php

error_reporting(E_ALL);
ini_set('display_errors', 'On');


session_start();

$servername = "localhost";
$username = "u131241789_neuberg";
$password = '~*3[ao$G/G3t';
$database = 'u131241789_neuberg';

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);



    $request_action = $_REQUEST['page_action'];

    if(!empty($request_action)){
      
        if($request_action == 'send_otp'){

            $mobile_number = $_POST['mobile'];

            $fullname = $_POST['name'];

            $otp = rand(100000, 999999);

            $_SESSION['otp'] = $otp;

            $_SESSION['otp_expiry'] = time() + 300; 

            $message_content = urlencode('NEUBERG: OTP is '.$otp.' for NeuApp Login');

            $end_point = 'https://sms.sendmsg.in/smpp?username=ehrlabtr&password=xRjKiPTDk&from=NEULAB&to='.$mobile_number.'&text='.$message_content.'&urlshortening=1';
        
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $end_point);

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 

            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

            $response = curl_exec($ch);

            if(curl_errno($ch)){

                $error_msg = curl_error($ch);

            }

            curl_close($ch);

            // echo $response;

            if(!empty($response)){

            $json_data = array("rslt"=>"1", 
                    "message" => 'OTP Sent Successfully.'

            ); 
            }else{
                $json_data = array("rslt"=>"2", 
                        "message" => 'Something Went Wrong.'
                ); 
            }

         }elseif ($request_action == 'verify_otp') {

            if(!empty($_SESSION['otp'])){
              
                if($_SESSION['otp'] == $_POST['otp']){

                        $_SESSION['otp_verified'] = 'yes'; 

                        $json_data = array("rslt"=>"1", 
                            "message" => 'Verified Successfully.'
                        ); 

                }else{

                    	$json_data = array("rslt"=>"2", 
                            "message" => 'Something Went Wrong.'
                        ); 

                }

            }



        }elseif ($request_action == 'submit_form') {


            if($_SESSION['otp_verified'] == 'yes'){

                        $name = $_POST['name'];

                        $mobile = $_POST['mobile'];

                        date_default_timezone_set('Asia/Kolkata');

                        $currentDateTime = date('Y-m-d H:i:s');

                    
                        $url = "https://api-in21.leadsquared.com/v2/ProspectActivity.svc/CreateCustom";

                        $headers = [
                            "x-LSQ-AccessKey: u\$r8ac1be138c21c3321c9bc9c08dfae9e1",
                            "x-LSQ-SecretKey: cc60394521a574386998a20654649546cf0dbdb3",
                            "Content-Type: application/json"
                        ];

                        $data = [
                            "LeadDetails" => [
                                [ "Attribute" => "FirstName", "Value" => $name ],
                                [ "Attribute" => "LastName", "Value" => "" ],
                                [ "Attribute" => "EmailAddress", "Value" => "website@neubergdiagnostics.com" ],
                                [ "Attribute" => "Phone", "Value" =>  $mobile],
                                [ "Attribute" => "SearchBy", "Value" => "Phone" ],
                                [ "Attribute" => "Source", "Value" => "Website" ],
                                [ "Attribute" => "mx_Secondary_Source", "Value" => "Website - neubergdiagnostics.com" ],
                                [ "Attribute" => "mx_City", "Value" => "" ],
                                [ "Attribute" => "mx_State", "Value" => "" ],
                                [ "Attribute" => "mx_Owner_Group", "Value" => "" ],
                                [ "Attribute" => "mx_LIMS_ID", "Value" => "2" ],
                                [ "Attribute" => "mx_Zip", "Value" => "" ],
                                [ "Attribute" => "Patient Stage", "Value" => "Open" ],
                                [ "Attribute" => "mx_Digital_Lead", "Value" => "True" ],
                                [ "Attribute" => "mx_Digital_Source_Name", "Value" => "Bangalore Digital" ],
                                [ "Attribute" => "mx_Digital_Update_Date", "Value" => $currentDateTime ]
                            ],
                            "Activity" => [
                                "ActivityEvent" => 207,
                                "ActivityNote" => "Note for the activity",
                                "ActivityDateTime" => $currentDateTime,
                                "Fields" => [
                                    [ "SchemaName" => "Status", "Value" => "Active" ],
                                    [ "SchemaName" => "mx_Custom_72", "Value" => "Website-Desktop" ],
                                    [ "SchemaName" => "mx_Custom_71", "Value" => "Landing Pages" ]
                                ]
                            ]
                        ];


                        $ch = curl_init($url);
                        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                        curl_setopt($ch, CURLOPT_POST, true);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                        $response = curl_exec($ch);
                        if(curl_errno($ch)) {
                            echo "cURL error: " . curl_error($ch);
                        }



                        $name = mysqli_real_escape_string($conn, $_POST['name']);

                        $phone = mysqli_real_escape_string($conn, $_POST['mobile']);



                        $sql = "INSERT INTO neuberg_form_submission (`name`, `phone_number`, `created_on`) VALUES ('$name', '$phone', '$currentDateTime')";
                        if (mysqli_query($conn, $sql)) {
                            //echo "New record created successfully";
                        } else {
                            //echo "Error: " . $sql . "<br>" . mysqli_error($conn);
                        }





                        session_destroy();
                        $json_data = array("rslt"=>"1", 
                            "message" => 'Submitted Successfully.',
                            "response" =>  $response
                        ); 
                }
        }

        echo json_encode($json_data); 
        
 }   
        

          






        
   