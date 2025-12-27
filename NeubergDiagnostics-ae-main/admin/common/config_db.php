<?php
ob_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
ini_set('post_max_size', '64M');
ini_set('upload_max_filesize', '300M'); 

$_SESSION['roleaccessall']=array(1,16);

if($_SERVER['HTTP_HOST'] == '192.168.0.60'){
	
define('site_url','http://'.$_SERVER['SERVER_NAME'].'/neubergminerva/website/');
define('public1_url','http://'.$_SERVER['SERVER_NAME'].'/neubergminerva/website/admin/');
define('image_public1_url','http://'.$_SERVER['SERVER_NAME'].'/neubergminerva/website/admin/');
define('image_baseurl','http://'.$_SERVER['SERVER_NAME'].'/neubergminerva/website/uploads/');
define('admin_public1_url', public1_url.'');
define('BASE_URL','http://'.$_SERVER['SERVER_NAME'].'/neubergminerva/website/admin/');
define('BASE_URL_ADMIN','http://'.$_SERVER['SERVER_NAME'].'/neubergminerva/website/admin/');


define('SQLDATABASE','neubergminerva_db');
define('SQLUSERNAME','root');
define('SQLHOST','localhost');
define('SQLPASSWORD','');
define('TPLPrefix','neu_');


}
else{
define('site_url','https://neubergdiagnostics.ae/');	
define('public1_url','https://neubergdiagnostics.ae/admin/');
define('image_public1_url','https://neubergdiagnostics.ae/admin/');
define('image_baseurl','https://neubergdiagnostics.ae/uploads/');
define('admin_public1_url', public1_url.'');
define('BASE_URL','https://neubergdiagnostics.ae/admin/');
define('BASE_URL_ADMIN','https://neubergdiagnostics.ae/admin/');

define('SQLDATABASE','neubergdiagae_minarva');
define('SQLUSERNAME','neubergdiagae_dbaccess');
define('SQLHOST','localhost');
define('SQLPASSWORD','Pixel@Test87368');
define('TPLPrefix','neu_');


}


//define('BCCEMAIL','info.neubergdiagnostics@gmail.com, thulasiram.pixel@gmail.com, info@neubergdiagnostics.com,sunder@neubergdiagnostics.com, ravi.thandan@neuberganand.com,vinoth@ehrlichlab.com,maria@neubergdiagnostics.com, senthil@neubergdiagnostics.com, pravin@pixel-studios.com, ashwinraj.pixel@gmail.com');
define('BCCEMAIL','info.neubergdiagnostics@gmail.com, thulasiram.pixel@gmail.com,  ashwinraj.pixel@gmail.com');
define('BCCEMAILMEDIA','thulasiram.pixel@gmail.com, ashwinraj.pixel@gmail.com, pravin@pixel-studios.com');
//define('TOEMAIL','support@ehrlichlab.com');
define('FROMMAIL','donotreply@neubergdiagnostics.com');
//define('TOEMAIL','info.neubergdiagnostics@gmail.com');

/**************************************** Database Tables *******************************/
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

define('tbl_news',TPLPrefix."news");
define('tbl_newsimage',TPLPrefix."newsimage");

define('tbl_news_events',TPLPrefix."news_events");
define('tbl_newseventimage',TPLPrefix."newseventimage");

define('tbl_job_apply',TPLPrefix."job_apply");


define('tbl_jobfunction',TPLPrefix."jobfunction");
define('tbl_experience',TPLPrefix."experience");
define('tbl_postjob',TPLPrefix."postjob");
define('tbl_story',TPLPrefix."story");
define('tbl_pressrelease',TPLPrefix."pressrelease");



define('tbl_addtocart',TPLPrefix."addtocart");

define('tbl_registeruser',TPLPrefix."registeruser");
define('tbl_usertemp',TPLPrefix."registerusertemp");
define('tbl_registeruser_log',TPLPrefix."registeruser_log");

define('tbl_booking',TPLPrefix."booking");
define('tbl_booking_info',TPLPrefix."booking_info");


define('tbl_search_history',TPLPrefix."search_history");

define('tbl_forgotpwd',TPLPrefix."forgotpwd");
define('tbl_dependentaddress',TPLPrefix."dependentaddress");
define('tbl_app',TPLPrefix."app");
define('tbl_accesstoken',TPLPrefix."accesstoken");


define('tbl_contact_us',TPLPrefix."contact_us");
define('tbl_feedback_us',TPLPrefix."feedback_us");

define('tbl_homevisit',TPLPrefix."homevisit");

define('tbl_service_request',TPLPrefix."service_request");


define('tbl_guest_booking',TPLPrefix."guest_booking");
define('tbl_guestbooking_info',TPLPrefix."guestbooking_info");
define('tbl_bookingpayments_info',TPLPrefix."home_sample_collection_packages_payment");

define('tbl_mobile_banner',TPLPrefix."mobile_banner");
define('tbl_gallery',TPLPrefix."gallery");
define('tbl_refered_users',TPLPrefix."refered_users");



define('tbl_booking_payment',TPLPrefix."booking_payment");
define('tbl_booking_payment_info',TPLPrefix."booking_payment_info");

define('tbl_guest_booking_payment',TPLPrefix."guest_booking_payment");
define('tbl_guestbooking_payment_info',TPLPrefix."guestbooking_payment_info");

define('tbl_home_visit_payment',TPLPrefix."home_visit_payment");
define('tbl_home_visit_payment_info',TPLPrefix."home_visit_payment_info");
define('tbl_enquiry_now',TPLPrefix."enquiry_now");

include_once ('ez_sql_core.php');

	// Include ezSQL database specific component
	include_once ('ez_sql_mysqli.php');

	// Initialise database object and establish a connection
	// at the same time - db_user / db_password / db_name / db_host
	// db_host can "host:port" notation if you need to specify a custom port
	$db = new ezSQL_mysqli(SQLUSERNAME,SQLPASSWORD,SQLDATABASE,SQLHOST);
	


	
	
ob_flush();
?>