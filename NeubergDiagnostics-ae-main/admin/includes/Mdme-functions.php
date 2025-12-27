<?php 
error_reporting(0);
function getMdmeMenu($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','menu_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeModule($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','module_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeModulemenu($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','modulemenu_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeRole($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','roleinfo_mng.php');
return base64_encode($mdme_rslt[0]);
}


function getMdmePermissioninfo($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','permissioninfo_mng.php');

return base64_encode($mdme_rslt[0]);
}

function getMdmeUser($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','userinfo_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeDashboard($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','dashboard.php');
return base64_encode($mdme_rslt[0]);
}


//Neuberg Function

function getMdmeCountry($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','country_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeState($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','state_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeCity($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','city_mng.php');
return base64_encode($mdme_rslt[0]);
}


function getMdmeAreaPost($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','areapostcode_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeConditions($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','conditions_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeBanner($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','banner_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeSpecialty($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','specialty_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeDepartment($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','department_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeBrand($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','brand_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeBookingconfig($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','bookingconfig_form.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeManagelab($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','managelab_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeTestManagement($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','testmanagement_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmePackageManagement($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','packagemanagement_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeNews($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','news_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeNewsevent($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','newsevent_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeJobFunc($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','jobfunction_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeExperience($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','experience_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmepostjob($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','postjob_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeStory($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','story_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmePressrelease($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','pressrelease_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeCustomer($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','customer_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeBooking($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','booking_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeHomeVisit($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','homevisit_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeContactUs($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','contactus_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeFeedback($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','feedback_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeServices($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','services_mng.php');
return base64_encode($mdme_rslt[0]);
}



function getMdmeOrders($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','vieworder.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeGuestOrders($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','viewguestorder.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeGuestBooking($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','guestbooking_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeBookingPayments($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','bookingpayment_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeMobileBanner($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','mobilebanner_mng.php');
return base64_encode($mdme_rslt[0]);
}

function getMdmeGallery($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','gallery_mng.php');
return base64_encode($mdme_rslt[0]);
}



function getMdmeapplyjob($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','jobapply_mng.php');
return base64_encode($mdme_rslt[0]);
}


function getMdmeEnquiry($db,$temp=null)
{
$mdme_rslt = getMdme($db,'','enquiry_mng.php');
return base64_encode($mdme_rslt[0]);
}













?>