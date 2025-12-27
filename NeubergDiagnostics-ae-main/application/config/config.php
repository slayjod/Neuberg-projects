<?php 
// local 
date_default_timezone_set('Asia/Kolkata');


error_reporting(0);
if($_SERVER['HTTP_HOST'] == '192.168.0.60'){
$config['base_url'] = 'http://192.168.0.60/neubergminerva/website/'; // Base URL including trailing slash (e.g. http://localhost/)
$config['default_controller'] = 'main'; // Default controller to load
$config['error_controller'] = 'page404'; // Controller used for errors (e.g. 404, 500 etc)
define('img_base_url','http://192.168.0.60/neubergminerva/website/uploads/'); // Base URL including trailing slash (e.g. http://localhost/)

define('PAGEADMIN_URL','http://192.168.0.60/neubergminerva/website/');

define('MAILLOGO','http://pixelstudios.co.in/clients/neuberg/website/uploads/logo/');
define('AGMAILLOGO','https://neubergdiagnostics.com/static/assets/images/pathfinder/2019/');
define('resumeurl','http://pixelstudios.co.in/clients/neuberg/website/uploads/resume/');



}
else{


$config['base_url'] = 'https://www.neubergdiagnostics.ae/'; // Base URL including trailing slash (e.g. http://localhost/)
$config['default_controller'] = 'main'; // Default controller to load
$config['error_controller'] = 'page404'; // Controller used for errors (e.g. 404, 500 etc)
define('img_base_url','https://www.neubergdiagnostics.ae/uploads/'); // Base URL including trailing slash (e.g. http://localhost/)

define('PAGEADMIN_URL','https://neubergdiagnostics.ae/');
define('MAILLOGO','https://neubergdiagnostics.ae/uploads/logo/');
define('AGMAILLOGO','https://neubergdiagnostics.ae/uploads/logo/');
define('resumeurl','https://neubergdiagnostics.ae/uploads/resume/');
}

####for testing##########

define('LOGO','logo.png');
define('AGLOGO','orgby.png');
//define('STORENAME','Minerva Diagnostics');
define('STORENAME','Neuberg Diagnostics Middle East');
define('BASE_URL','https://neubergdiagnostics.ae/');
//Country ID 
define('COUNTRYCODE','3');

//$_SESSION['location']='21';
/*
define('BCCEMAIL','thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com'); // Live
define('CarrierTO','thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com');
define('CarrierBCCEMAIL','thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com');
define('BCCEMAILMEDIA','thulasiram.pixel@gmail.com, ashwinraj.pixel@gmail.com');
define('FROMMAIL','donotreply@neubergdiagnostics.com');
define('TOEMAIL','thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com');
*/
/*//define('BCCEMAIL','info.neubergdiagnostics@gmail.com, thulasiram.pixel@gmail.com, info@neubergdiagnostics.com,sunder@neubergdiagnostics.com, ravi.thandan@neuberganand.com,maria@neubergdiagnostics.com, senthil@neubergdiagnostics.com, pravin@pixel-studios.com, ashwinraj.pixel@gmail.com');
define('BCCEMAIL','info@neubergdiagnostics.com, info.neubergdiagnostics@gmail.com, thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com'); // Live
define('CarrierTO','info@neubergdiagnostics.com, info.neubergdiagnostics@gmail.com, career@neubergdiagnostics.com');
define('CarrierBCCEMAIL','thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com');
//define('BCCEMAIL','thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com'); //TEst
define('BCCEMAILMEDIA','thulasiram.pixel@gmail.com, ashwinraj.pixel@gmail.com');
//define('TOEMAIL','support@ehrlichlab.com');
define('FROMMAIL','donotreply@neubergdiagnostics.com');
define('TOEMAIL','info.neubergdiagnostics@gmail.com');*/


define('BCCEMAIL','info@neubergdiagnostics.com, info.neubergdiagnostics@gmail.com, arunraja.pixel@gmail.com'); // Live
define('CarrierTO','info@neubergdiagnostics.com, info.neubergdiagnostics@gmail.com, career@neubergdiagnostics.com');
define('CarrierBCCEMAIL','arunraja.pixel@gmail.com');
//define('BCCEMAIL','thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com'); //TEst
define('BCCEMAILMEDIA','arunraja.pixel@gmail.com');
//define('TOEMAIL','support@ehrlichlab.com');
define('FROMMAIL','donotreply@neubergdiagnostics.com');
define('TOEMAIL','info.neubergdiagnostics@gmail.com');
//define('TOEMAIL','arunraja.pixel@gmail.com');


//define('BCCEMAIL','thulasiram.pixel@gmail.com, ashwinraj.pixel@gmail.com,');
//define('TOEMAIL','thulasiram.pixel@gmail.com');
define('productcount','12');
define('TIMER','10');
  /**************************************** Admin Tables *******************************/

 
//if($_SERVER['HTTP_HOST'] == 'neuberg-1439772742.ap-south-1.elb.amazonaws.com'){
  $config['db_host'] = 'neuberg.c5e4iio4gu3g.ap-south-1.rds.amazonaws.com'; // Database host (e.g. localhost)
  $config['db_name'] = 'neubergdiagae_minarva'; // Database name
  $config['db_username'] = 'admin'; // Database username
  $config['db_password'] = 'Neuberg2025'; // Database password
//}else{
 
//  $config['db_host'] = 'diagnostics_ae.neuberg.com'; // Database host (e.g. localhost)
//  $config['db_name'] = 'neubergdiagae_minarva'; // Database name
//  $config['db_username'] = 'admin'; // Database username
//  $config['db_password'] = 'Neuberg2025'; // Database password
//}


define('TPLPrefix',"neu_");

/**************************************** Admin Tables *******************************/
define('tbl_country',TPLPrefix."country");
define('tbl_state',TPLPrefix."state");
define('tbl_city',TPLPrefix."city");
define('tbl_areapost',TPLPrefix."areapost");
define('tbl_conditions',TPLPrefix."conditions");
define('tbl_section',TPLPrefix."section");
define('tbl_banner',TPLPrefix."banner");
define('tbl_specialty',TPLPrefix."specialty");
define('tbl_department',TPLPrefix."department");
define('tbl_brand',TPLPrefix."brand");
define('tbl_bookingconfig',TPLPrefix."bookingconfig");
define('tbl_preferredsolt_time',TPLPrefix."preferredsolt_time");
define('tbl_managelab',TPLPrefix."managelab");
define('tbl_weeks_fortiming',TPLPrefix."weeks_fortiming");
define('tbl_managelab_timing',TPLPrefix."managelab_timing");
define('tbl_managelab_landline',TPLPrefix."managelab_landline");
define('tbl_managelab_mobile',TPLPrefix."managelab_mobile");
define('tbl_testmanagement',TPLPrefix."testmanagement");
define('tbl_packagemanagement',TPLPrefix."packagemanagement");
define('tbl_packagetestcomponents',TPLPrefix."packagetestcomponents");
define('tbl_holidaysetup',TPLPrefix."holidaysetup");
define('tbl_service_request',TPLPrefix."service_request");


define('tbl_job_apply',TPLPrefix."job_apply");

define('tbl_addtocart',TPLPrefix."addtocart");

define('tbl_registeruser',TPLPrefix."registeruser");
define('tbl_usertemp',TPLPrefix."registerusertemp");
define('tbl_registeruser_log',TPLPrefix."registeruser_log");

define('tbl_booking',TPLPrefix."booking");
define('tbl_booking_info',TPLPrefix."booking_info");

define('tbl_jobfunction',TPLPrefix."jobfunction");
define('tbl_experience',TPLPrefix."experience");
define('tbl_postjob',TPLPrefix."postjob");
define('tbl_story',TPLPrefix."story");
define('tbl_pressrelease',TPLPrefix."pressrelease");


define('tbl_news',TPLPrefix."news");
define('tbl_newsimage',TPLPrefix."newsimage");

define('tbl_news_events',TPLPrefix."news_events");
define('tbl_newseventimage',TPLPrefix."newseventimage");

define('tbl_search_history',TPLPrefix."search_history");

define('tbl_forgotpwd',TPLPrefix."forgotpwd");

define('tbl_dependentaddress',TPLPrefix."dependentaddress");

define('tbl_contact_us',TPLPrefix."contact_us");
define('tbl_feedback_us',TPLPrefix."feedback_us");

define('tbl_homevisit',TPLPrefix."homevisit");


define('tbl_users',TPLPrefix."users");

define('tbl_pathfinder',TPLPrefix."pathfinder");

define('tbl_guest_booking_payment',TPLPrefix."guest_booking_payment");
define('tbl_guestbooking_payment_info',TPLPrefix."guestbooking_payment_info");

define('tbl_guest_booking',TPLPrefix."guest_booking");
define('tbl_guestbooking_info',TPLPrefix."guestbooking_info");

define('tbl_frachise_enquiry',TPLPrefix."frachise_enquiry");

define('tbl_motherday_packages',TPLPrefix."motherday_packages");

define('tbl_home_sample_collection_packages',TPLPrefix."home_sample_collection_packages");

define('tbl_home_sample_collection_packages_payment',TPLPrefix."home_sample_collection_packages_payment");

define('tbl_booking_payment',TPLPrefix."booking_payment");
define('tbl_booking_payment_info',TPLPrefix."booking_payment_info");


define('tbl_home_visit_payment',TPLPrefix."home_visit_payment");
define('tbl_home_visit_payment_info',TPLPrefix."home_visit_payment_info");
define('tbl_enquiry_now',TPLPrefix."enquiry_now");

define('package','PACKAGE');
define('test','TEST');
define('Presslistingcount_image','12');
define('listingcount','60');
define('listingcountforProductpage','3');
define('listingcountforHomepage','9');
		
define('PRODUCTERROR','Content will be updated soon...');


$config['storeid'] = '1';
//$config['openurl']=array('lab_details','packages_details','test_details','careers_details','stories_details','newsdetail','eventdetail','search','download_report'); 
$config['openurl']=array('packages','test','find_lab','lab_details','packages_details','test_details','careers_details','stories_details','newsdetail','eventdetail','search','download_report','thanks','mobilehomevisit'); 

$location_not_required = array("home","brands","team","networks","awards","services","about_us","pathfinders2019","technicalcapabilities","events","featured_stories","news_clipping","cancellationpolicy","privacypolicy","termsandconditions","disclaimer","disclaimer","careers","careers_details","page404");

define('location_not_required',$location_not_required);



?>
