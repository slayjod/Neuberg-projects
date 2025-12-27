<?php 
error_reporting(-1);

date_default_timezone_set('Asia/Singapore');

include_once "session.php";
include "includes/Mdme-functions.php";

// storing  request (ie, get/post) global array to a variable  

$requestData= $_REQUEST;

include_once "display-grid-data-functions.php"; 

$getuser = $db->get_a_line("select a.CatIds as categoryid,a.RoleId,b.IsAccessALL from  ".TPLPrefix."users a inner join ".TPLPrefix."roles b ON b.RoleId = a.RoleId where a.user_ID = '".$_SESSION["UserId"]."'");
  
$wrcon = "";
$srchcollen = count($requestData['search']);


 $stt = $requestData['start'];
 $len = $requestData['length'];
  
 switch ($_REQUEST['finaltab']) { 
		
	case "menu":	    		 
		$dispFields = array("MenuName");
		$disporder_ID= "MenuId";
		$mdme = getMdmeMenu($db,''); 
		
		$wrcon .= " and (MenuName like '%".$requestData['search']['value']."%')";	
						
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getMenuArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getMenuArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;		
		
	case "module":	    		 
		$dispFields = array("ModuleName","Description","ModulePath");
		$disporder_ID= "ModuleId";
		$mdme = getMdmeModule($db,''); 		
		
        $wrcon = " and (ModuleName like '%".$requestData['search']['value']."%' or Description like '%".$requestData['search']['value']."%' or ModulePath like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getModuleArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getModuleArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "modulemenu":	    		 
		$dispFields = array("MenuName");
		$disporder_ID= "MenuId";
		$mdme = getMdmeModulemenu($db,''); 		
		
        $wrcon = " and (MenuName like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getModuleMenuArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getModuleMenuArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "permissioninfo":	    		 
		$dispFields = array("RoleName");
		$disporder_ID= "RoleId";
		$mdme = getMdmePermissioninfo($db,''); 		
		
        $wrcon = " and (r.RoleName like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getPermissionInfoArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getPermissionInfoArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "roleinfo":	    		 
		$dispFields = array("RoleName");
		$disporder_ID= "RoleId";
		$mdme = getMdmeRole($db,''); 		
		
		$wrcon = " and (r.RoleName like '%".$requestData['search']['value']."%'  )";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getRoleArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getRoleArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	

	
	
		case "userinfo":	    		 
		$dispFields = array("user_firstname","user_email","RoleName");
		$disporder_ID= "user_ID";
		$mdme = getMdmeUser($db,''); 		
		
		$wrcon = " and (user_firstname like '%".$requestData['search']['value']."%'  or u.user_email like '%".$requestData['search']['value']."%' or r.RoleName like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getUserArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getUserArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	
	case "country":	    		 
		$dispFields = array("countryname","isocodethree","dialcode");
		$disporder_ID= "cid";
		$mdme = getMdmeCountry($db,''); 		
		
		$wrcon = " and (countryname like '%".$requestData['search']['value']."%'  or isocodethree like '%".$requestData['search']['value']."%' or dialcode like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getCounrtyArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getCounrtyArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "state":	    		 
		$dispFields = array("countryname","statename","statecode");
		$disporder_ID= "sid";
		$mdme = getMdmeState($db,''); 		
		
		$wrcon = " and (countryname like '%".$requestData['search']['value']."%'  or statename like '%".$requestData['search']['value']."%' or statecode like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getStateArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getStateArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	
	case "city":	    		 
		$dispFields = array("countryname","statename","cityname","telecode","call_us");
		$disporder_ID= "ciid";
		$mdme = getMdmeCity($db,''); 		
		
		$wrcon = " and (countryname like '%".$requestData['search']['value']."%'  or statename like '%".$requestData['search']['value']."%' or cityname like '%".$requestData['search']['value']."%' or call_us like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getCityArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getCityArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	
	case "areapostcode":	    		 
		$dispFields = array("countryname","statename","cityname","areaname","postcode");
		$disporder_ID= "apid";
		$mdme = getMdmeAreaPost($db,''); 		
		
		$wrcon = " and (countryname like '%".$requestData['search']['value']."%'  or statename like '%".$requestData['search']['value']."%' or cityname like '%".$requestData['search']['value']."%' or areaname like '%".$requestData['search']['value']."%' or postcode like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getAreaArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getAreaArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "jobapply":		
		$dispFields = array("name","email","phone","applieddate");
		$disporder_ID= "eid";
		$mdme = getMdmeapplyjob($db,''); 		
 		$wrcon = " and (a.fname like '%".$requestData['search']['value']."%' or a.lname like '%".$requestData['search']['value']."%' or a.email like '%".$requestData['search']['value']."%' or a.phone like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getApplyjobArray_tot($db,$act,$wrcon,$ordr,$stt,$len,$_REQUEST['autoid']); 		
		$res = getApplyjobArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len,$_REQUEST['autoid']); 		
	
	break;
	

	case "conditions":	    		 
		$dispFields = array("conditionname");
		$disporder_ID= "codid";
		$mdme = getMdmeConditions($db,''); 		
		
		$wrcon = " and (conditionname like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getConditionsArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getConditionsArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "banner":	    		 
		$dispFields = array("sectionname","title");
		$disporder_ID= "bid";
		$mdme = getMdmeBanner($db,''); 		
		
		$wrcon = " and (sectionname like '%".$requestData['search']['value']."%' or title like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getBannerArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getBannerArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "mobilebanner":	    		 
		$dispFields = array("title","liners");
		$disporder_ID= "bid";
		$mdme = getMdmeMobileBanner($db,''); 		
		
		$wrcon = " and ( title like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getMobileBannerArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getMobileBannerArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "gallery":	    		 
		$dispFields = array("title");
		$disporder_ID= "bid";
		$mdme = getMdmeGallery($db,''); 		
		
		$wrcon = " and ( title like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getGalleryArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getGalleryArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "specialty":	    		 
		$dispFields = array("specialty");
		$disporder_ID= "spcid";
		$mdme = getMdmeSpecialty($db,''); 		
		
		$wrcon = " and (specialty like '%".$requestData['search']['value']."%' )";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getSpecialtyArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getSpecialtyArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "department":	    		 
		$dispFields = array("department");
		$disporder_ID= "depid";
		$mdme = getMdmeDepartment($db,''); 		
		
		$wrcon = " and (department like '%".$requestData['search']['value']."%' )";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getDepartmentArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getDepartmentArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "bookingpayments":	    		 
		$dispFields = array("cid","name","emailid","phone","city","package","amount","cityname");
		$disporder_ID= "cid";
		$mdme = getMdmeBookingPayments($db,''); 		
		
		$wrcon = " and (name like '%".$requestData['search']['value']."%' )";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		//$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
		$ordr = " order by cid desc ";
		
		
				
		$totalData = getBookingPaymentsArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getBookingPaymentsArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "brand":	    		 
		$dispFields = array("brandname","cityname");
		$disporder_ID= "brandid";
		$mdme = getMdmeBrand($db,''); 		
		
		$wrcon = " and (brandname like '%".$requestData['search']['value']."%' or c.cityname like '%".$requestData['search']['value']."%')";
						
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getBrandArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getBrandArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "managelab":	    		 
		$dispFields = array("labname","address","contactperson","email");
		$disporder_ID= "mlid";
		$mdme = getMdmeManagelab($db,''); 		
		
		$wrcon = " and (labname like '%".$requestData['search']['value']."%' or address like '%".$requestData['search']['value']."%' or contactperson like '%".$requestData['search']['value']."%' or email like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getManageLabArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getManageLabArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "testmanagement":	    		 
		$dispFields = array("testtitle","price","cityname");
		$disporder_ID= "tmid";
		$mdme = getMdmeTestManagement($db,''); 		
		
		$wrcon = " and (testtitle like '%".$requestData['search']['value']."%' or price like '%".$requestData['search']['value']."%' or cityname like '%".$requestData['search']['value']."%')";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getTestManagementArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getTestManagementArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
		case "news":		
		$dispFields = array("eventtitle","startDate");
		$disporder_ID= "newsid";
		$mdme = getMdmeNews($db,''); 		
		
		$wrcon = " and (eventtitle like '%".$requestData['search']['value']."%' or    newsdate like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getNewsArray_tot($db,$act,$wrcon,$ordr,$stt,$len); 		
		$res = getNewsArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "packagemanagement":	    		 
		$dispFields = array("packagetitle","price");
		$disporder_ID= "pmid";
		$mdme = getMdmeTestManagement($db,''); 		
		
		$wrcon = " and (packagetitle like '%".$requestData['search']['value']."%' or price like '%".$requestData['search']['value']."%' )";				
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = "order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getPackageManagementArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getPackageManagementArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
		
		case "newsevent":		
		$dispFields = array("eventtitle","startDate","description");
		$disporder_ID= "newseventid";
		$mdme = getMdmeNewsevent($db,''); 		
		
		$wrcon = " and (eventtitle like '%".$requestData['search']['value']."%' or    startson like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getNewseventArray_tot($db,$act,$wrcon,$ordr,$stt,$len); 		
		$res = getNewseventArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
		case "jobfunction":	    		 
		$dispFields = array("JobName");
		$disporder_ID= "JobId";
		$mdme = getMdmeCountry($db,''); 		
		
		$wrcon = " and (JobName like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getJobfuncArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getJobfuncArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "experience":	    		 
		$dispFields = array("Experiencename");
		$disporder_ID= "experienceId";
		$mdme = getMdmeExperience($db,''); 		
		
		$wrcon = " and (Experiencename like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getExperienceArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getExperienceArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "postjob":		
		$dispFields = array("jobtitle","jobcode","noofopening","JobName","jobschedule");
		$disporder_ID= "jobID";
		$mdme = getMdmepostjob($db,''); 		
 		$wrcon = " and (jobtitle like '%".$requestData['search']['value']."%' or jobcode like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getPostjobArray_tot($db,$act,$wrcon,$ordr,$stt,$len); 		
		$res = getPostjobArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "story":		
		$dispFields = array("storytitle","storydate","description");
		$disporder_ID= "storyid";
		$mdme = getMdmeStory($db,''); 		
		
		$wrcon = " and (storytitle like '%".$requestData['search']['value']."%' or  description like '%".$requestData['search']['value']."%')";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getStoryArray_tot($db,$act,$wrcon,$ordr,$stt,$len); 		
		$res = getStoryArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "pressrelease":		
		$dispFields = array("presstitle","pressdate","description");
		$disporder_ID= "pressid";
		$mdme = getMdmeStory($db,''); 		
		
		$wrcon = " and (presstitle like '%".$requestData['search']['value']."%' or  description like '%".$requestData['search']['value']."%' )";		
		
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getPressArray_tot($db,$act,$wrcon,$ordr,$stt,$len); 		
		$res = getPressArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;
	
	case "customer":	    		 
		$dispFields = array("firstname","lastname","mobileno","emailid","check_userfrom","CreateDate");
		$disporder_ID= "userID";
		$mdme = getMdmeCustomer($db,''); 
		
		$wrcon .= " and (firstname like '%".$requestData['search']['value']."%' or lastname like '%".$requestData['search']['value']."%' or mobileno like '%".$requestData['search']['value']."%' or emailid like '%".$requestData['search']['value']."%')";	
		
						
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
				
		$totalData = getCusomterArray_tot($db,$act,$wrcon,$ordr,$stt,$len);
		$res = getCusomterArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len); 		
	
	break;	
	
	
	case "contactus":	    		 
		$dispFields = array("name","emailid","phone","mesg","createddate");
		$disporder_ID= "cid";
		
	
		$mdme = getMdmeContactUs($db,''); 
		
		$wrcon .= " and (name like '%".$requestData['search']['value']."%' or emailid like '%".$requestData['search']['value']."%' or phone like '%".$requestData['search']['value']."%' or mesg like '%".$requestData['search']['value']."%' )";	
		
						
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
	
				
		$totalData = getContactUsArray_tot($db,$act,$wrcon,$ordr,$stt,$len,$autoid);
		$res = getContactUsArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len,$autoid); 		
	
	break;	
	
	case "services":	    		 
		$dispFields = array("name","emailid","phone","services","adrs","mesg","createddate");
		$disporder_ID= "cid";
		
	
		$mdme = getMdmeServices($db,''); 
		
		$wrcon .= " and (name like '%".$requestData['search']['value']."%' or emailid like '%".$requestData['search']['value']."%' or phone like '%".$requestData['search']['value']."%'  or services like '%".$requestData['search']['value']."%'  or adrs like '%".$requestData['search']['value']."%'  or mesg like '%".$requestData['search']['value']."%' )";	
		
						
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
	
				
		$totalData = getServiceArray_tot($db,$act,$wrcon,$ordr,$stt,$len,$autoid);
		$res = getServiceArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len,$autoid); 		
	
	break;	
	
	case "feedback":	    		 
		$dispFields = array("name","emailid","phone","service","mesg","createddate");
		$disporder_ID= "cid";
		
	
		$mdme = getMdmeFeedback($db,''); 
		
		$wrcon .= " and (name like '%".$requestData['search']['value']."%' or emailid like '%".$requestData['search']['value']."%' or phone like '%".$requestData['search']['value']."%' or mesg like '%".$requestData['search']['value']."%' or service like '%".$requestData['search']['value']."%' )";	
		
						
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
	
				
		$totalData = getFeedbackArray_tot($db,$act,$wrcon,$ordr,$stt,$len,$autoid);
		$res = getFeedbackArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len,$autoid); 		
	
	break;	
	
	
	


		case "booking":	    		 
//		$dispFields = array("booking","orderinfo","cityname","areaname","labname","home_vist_rest","check_userfrom","cdate");
		$dispFields = array("bookingid","orderinfo","cityname","areaname","labname","home_vist_rest","check_userfrom","cdate");
		$disporder_ID= "bookingid";
		
	
		$mdme = getMdmeBooking($db,''); 
		
		$wrcon .= " and (b.bookingid like '%".$requestData['search']['value']."%' or b.fname like '%".$requestData['search']['value']."%' or b.lname like '%".$requestData['search']['value']."%' or b.phone like '%".$requestData['search']['value']."%' or b.email like '%".$requestData['search']['value']."%' or ap.areaname like '%".$requestData['search']['value']."%'  or ml.labname like '%".$requestData['search']['value']."%' or ct.cityname like '%".$requestData['search']['value']."%'  or b.createddate like '%".$requestData['search']['value']."%' )";	
		
						
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
	
				
		$totalData = getBookingInfoArray_tot($db,$act,$wrcon,$ordr,$stt,$len,$autoid);
		$res = getBookingInfoArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len,$autoid); 		
	
	break;	
	
	case "guestbooking":	    		 
	//	$dispFields = array("orderinfo","cityname","package","test","total_price","check_userfrom","cdate");
		$dispFields = array("bookingid","orderinfo","cityname","total_price","check_userfrom","cdate");
		$disporder_ID= "bookingid";
		
	
		$mdme = getMdmeBooking($db,''); 
		
		$wrcon .= " and (b.bookingid like '%".$requestData['search']['value']."%' or b.fname like '%".$requestData['search']['value']."%' or b.lname like '%".$requestData['search']['value']."%' or b.phone like '%".$requestData['search']['value']."%' or b.email like '%".$requestData['search']['value']."%' or ct.cityname like '%".$requestData['search']['value']."%'  or b.createddate like '%".$requestData['search']['value']."%' )";	
		
						
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
	//	$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
	
	$ordr = " group by b.bookingid  ORDER by b.bookingid desc ";
	
				
		$totalData = getGuestBookingInfoArray_tot($db,$act,$wrcon,$ordr,$stt,$len,$autoid);
		$res = getGuestBookingInfoArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len,$autoid); 		
	
	break;	
	
	case "homevisit":	    		 
		//$dispFields = array("orderinfo","gender_sec","doblist","address","location","packagedetails","prefered_date_list","prefered_time","check_userfrom","createddate");
		$dispFields = array("bookingid","orderinfo","cityname","total_price","check_userfrom","cdate");
		//$dispFields = array("customer_details","gndr","d_o_b","address","city","package","prefered_date","prefered_time","sources","register_on");
		$disporder_ID= "bookingid";
		
	
		$mdme = getMdmeHomeVisit($db,''); 
		
		//$wrcon .= " and (hv.fname like '%".$requestData['search']['value']."%' or hv.lname like '%".$requestData['search']['value']."%' or hv.phone like '%".$requestData['search']['value']."%' or hv.email like '%".$requestData['search']['value']."%' or hv.gender like '%".$requestData['search']['value']."%'  or hv.dob like '%".$requestData['search']['value']."%' or hv.address like '%".$requestData['search']['value']."%' or hv.packagedetails like '%".$requestData['search']['value']."%' or hv.prefered_date like '%".$requestData['search']['value']."%' or hv.prefered_time like '%".$requestData['search']['value']."%'  or hv.createddate like '%".$requestData['search']['value']."%' or cn.countryname like '%".$requestData['search']['value']."%'  or s.statename like '%".$requestData['search']['value']."%'  or c.cityname like '%".$requestData['search']['value']."%'  )";	
		
		
		$wrcon .= " and (b.bookingid like '%".$requestData['search']['value']."%' or b.fname like '%".$requestData['search']['value']."%' or b.lname like '%".$requestData['search']['value']."%' or b.phone like '%".$requestData['search']['value']."%' or b.email like '%".$requestData['search']['value']."%' or ct.cityname like '%".$requestData['search']['value']."%'  or b.createddate like '%".$requestData['search']['value']."%' )";	
				
		//$wrcon .= " and (hv.fname like '%".$requestData['search']['value']."%' or hv.lname like '%".$requestData['search']['value']."%' or hv.phone like '%".$requestData['search']['value']."%' or hv.email like '%".$requestData['search']['value']."%' or hv.gender like '%".$requestData['search']['value']."%'  or hv.dob like '%".$requestData['search']['value']."%' or hv.address like '%".$requestData['search']['value']."%' or hv.prefered_date like '%".$requestData['search']['value']."%' or hv.prefered_time like '%".$requestData['search']['value']."%'  or hv.createddate like '%".$requestData['search']['value']."%' or c.cityname like '%".$requestData['search']['value']."%'  )";	
				
				
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
	
				
		$totalData = getHomeVisitInfoArray_tot($db,$act,$wrcon,$ordr,$stt,$len,$autoid);
		$res = getHomeVisitArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len,$autoid); 		
	
	break;
	
	case "enquiry":	    		 
		$dispFields = array("source","name","emailid","phone","package","createddate");
		$disporder_ID= "cid";
		
	
		$mdme = getMdmeEnquiry($db,''); 
		
		$wrcon .= " and (name like '%".$requestData['search']['value']."%' or emailid like '%".$requestData['search']['value']."%' or phone like '%".$requestData['search']['value']."%' or package like '%".$requestData['search']['value']."%' or source like '%contactus".$requestData['search']['value']."%' )";	
		
						
		$order_clmn = $requestData['order'][0]['column'];
		$order_oper = $requestData['order'][0]['dir'];			
		$ordr = " order by $dispFields[$order_clmn] $order_oper ";	
	
				
		$totalData = getEnquiryArray_tot($db,$act,$wrcon,$ordr,$stt,$len,$autoid);
		$res = getEnquiryArray_Ajx($db,$act,$wrcon,$ordr,$stt,$len,$autoid); 		
	
	break;	
	
	default:
       echo "No-Data";
 }
 
$totalFiltered = $totalData;
$data = array();						
						

	foreach($res as $r)
	{
		$nestedData=array(); 				
		
		$editid = base64_encode($r[$disporder_ID]);                    
  $stats = $r['IsActive'];					
		$actmodul = $_REQUEST['finaltab'];	
		
			
			
		
		
		
///////////from here, newly added for act status		
  		if($r['IsActive'] == '1' || $r['isactive'] == '1') 
		 {
			//change status active to inactive
			$statusurl = "'".$_REQUEST['finaltab']."_actions.php','Id=$editid&action=changestatus&actval=0'";

		   $incstat =  '<div class="btn-group" data-toggle="btn-toggle" >
		   
		   <button class="btn btn-success btn-sm active" type="button"><i class="fa fa-square text-green"></i> Active</button>
				<button class="btn btn-default btn-sm" type="button" onclick="funchangestatus(this,'.$statusurl.');"><i class="fa fa-square text-red"></i> &nbsp;</button>
				 
				</div>'	;				
		 } else  {
			//change status inactive to active
			$statusurl = "'".$_REQUEST['finaltab']."_actions.php','Id=$editid&action=changestatus&actval=1'";
			
			 $incstat =  '<div class="btn-group" data-toggle="btn-toggle" >
			 
			 	<button class="btn btn-default btn-sm" type="button" onclick="funchangestatus(this,'.$statusurl.');"><i class="fa fa-square text-green"></i> &nbsp;</button>
				<button class="btn btn-danger btn-sm active" type="button"><i class="fa fa-square text-red"></i> InActive</button>
				 
			</div>'	;	
		}
		


//Edit
$edtstat='<a href="'.$actmodul.'_form.php?act=edit&id='.$editid.'" title="edit" data-toggle="tooltip" class="btn btn-info btn-sm" ><i class="fa fa-edit"></i></a>';	

//$viewstat='<a href="accessraw_mng.php?id='.$r['fileID'].'" title="View" data-toggle="tooltip" class="btn btn-info btn-sm" ><i class="fa fa-view">View</i></a>';

//del
$delurl = "'".$_REQUEST['finaltab']."_actions.php','Id=$editid&action=del'";
$delstat='<a href="javascript:void(0);" title="delete" data-toggle="tooltip" class="btn btn-danger btn-sm" onClick="javascript:funStats(this,'.$delurl.')" ><i class="fa fa-times"></i></a>';	
		
		

include_once "includes/pagepermission.php";
		  		  
		  if(trim($res_modm_prm['EditPrm'])=="1") {
			$edtstat = $edtstat;
		  }else{
			$edtstat = "";			
		  }
		  
		 if(trim($res_modm_prm['DeletePrm'])=="1") {
		  $delstat = $delstat;
		  }else{
		  $delstat = "";
		  }
		  
		  
		  if( trim($res_modm_prm['EditPrm'])!="1" &&  trim($res_modm_prm['DeletePrm'])!="1" ){
			 $delstat = "-"; 
		  }

		  
		  
		///////////till here newly added for act inact status
		
			
		
				 
		foreach ($dispFields as $dispFields_S) {
			$nestedData[] = utf8_encode($r[$dispFields_S]);			
		}
		
		
		
		 
		 
		 if($_REQUEST['finaltab'] == 'news'){
			
			$nestedData[] = '<a href="news_moreimage.php?id='.$r['newsid'].'"><i class="fa fa-file-image-o"></i> Add/View Images</a>';
		/*	if($r['eventvideourl'] != ''){
				$nestedData[] = 'Yes';
			}
			else{
				$nestedData[] = 'No';	
			}*/
		
		}
		
		if($_REQUEST['finaltab'] == 'newsevent'){
			$nestedData[] = '<a href="newsevent_moreimage.php?id='.$r['newseventid'].'"><i class="fa fa-file-image-o"></i> Add/View Images</a>';
		}
		
		 
		 
		         if($_REQUEST['finaltab'] == 'packagemanagement'){
		 $nestedData[]='<a class="btn btn-primary btn-xs" href="packagemanagement_details.php?id='.base64_encode($r['pmid']).'">Manage </a>';
		 if($r['pdftitle']!=''){
			
		  $nestedData[]='<a class="btn btn-primary btn-xs" target="_blank" href="../uploads/packages/pdf/'.$r['pdftitle'].'">Download </a>';
		  }
		  else{
			  
			
			   $nestedData[]='-';
			  }
				 }

        if($_REQUEST['finaltab'] == 'banner'){
			
			if($r['image'] !=''){		
			$nestedData[]='<img src="../uploads/banner/'.$r['image'].'" width="50px" height="50px">';
			} else{
					$nestedData[]='No Image';
				}
		}	
		
		if($_REQUEST['finaltab'] == 'mobilebanner'){
			
			if($r['image'] !=''){		
			$nestedData[]='<img src="../uploads/mobilebanner/thumb/'.$r['image'].'" width="50px" height="50px">';
			} else{
					$nestedData[]='No Image';
				}
		}
		if($_REQUEST['finaltab'] == 'gallery'){
			
			if($r['image'] !=''){		
			$nestedData[]='<img src="../uploads/gallery/large/'.$r['image'].'" width="50px" height="50px">';
			} else{
					$nestedData[]='No Image';
				}
		}
		if($_REQUEST['finaltab'] == 'brand'){
			
			if($r['image'] !=''){		
			$nestedData[]='<img src="../uploads/brand/'.$r['image'].'" width="50px" height="50px">';
			} else{
					$nestedData[]='No Image';
				}
		}
		
		/*	if($_REQUEST['finaltab'] == 'testmanagement'){
			
			if($r['testtitle'] !=''){	
			$r['testtitle']	=utf8_encode($r['testtitle']);
			
			} 
		}		*/
		
	
		
		
		if($_REQUEST['finaltab'] == 'postjob'){
			$nestedData[] = '<a href="jobapply_mng.php?id='.$r['jobID'].'">'.$r['appliedcount'].' View</a>';
		}
		if($_REQUEST['finaltab'] == 'jobapply'){
			$nestedData[] = '<a href="downloadresume.php?id='.$r['filename'].'"><i class="fa fa-download"></i> Download</a>';
		}	
		
		if($_REQUEST['finaltab'] == 'guestbooking'){
			/*
			
			if($r['check_booking']=='2'){
			$nestedData[] = 'Online Enquiry';
			}else if($r['check_booking']=='1'){
				$nestedData[] = 'Online Payment<br/>'.$r['pstatus'];
				}
				else{
				$nestedData[] = ' ';	
					}
		*/
		$edittag='<a href="viewguestorder.php?id='.$editid.'" title="edit" data-toggle="tooltip" class="btn btn-info btn-sm" >View</a>';
		
		if($r['check_booking']=='2'){
			$nestedData[] = 'Online Enquiry';
			}else if($r['check_booking']=='1'){
				$nestedData[] = 'Online Payment<br/>'.$r['pstatus'];
				}
				else{
				$nestedData[] = ' ';	
					}
					
					
				if($r['payment_transaction']!=''){
					$payment_transaction = '<button type="button" class="btn green-haze" onClick="javascript:PaymentTransactionModalShowGuestBooking('.$r['bookingid'].');">View</button>';
				}else{
					$payment_transaction ='';
				}
				$nestedData[] =$payment_transaction;
				
				 $edtstat = $edittag;	
				
		}
		
		if($_REQUEST['finaltab'] == 'homevisit'){
		
			$edittag='<a href="viewhomevisitorder.php?id='.$editid.'" title="edit" data-toggle="tooltip" class="btn btn-info btn-sm" >View</a>';
		
			if($r['check_booking']=='2'){
				$nestedData[] = 'Online Enquiry';
			} else if($r['check_booking']=='1') {
				$nestedData[] = 'Online Payment<br/>'.$r['pstatus'];
			} else {
				$nestedData[] = ' ';	
			}
					
			if($r['payment_transaction']!=''){
				$payment_transaction = '<button type="button" class="btn green-haze" onClick="javascript:PaymentTransactionModalShowHomeVisit('.$r['bookingid'].');">View</button>';
			} else {
				$payment_transaction ='';
			}
				
			$nestedData[] =$payment_transaction;
			$edtstat = $edittag;	
				
		}
		
		

		if($_REQUEST['finaltab'] == 'bookingpayments'){
			if($r['payment_status']==1){
					$payment_status= '<select name="payment_status" id="payment_status" onchange="booking_payment_status(this.value,'.$r['cid'].')" class="form-control">
															<option >Change Status</option>
															<option selected="selected" value="1">Not Paid</option>
															<option value="2">Payment Updated</option>
															<option value="3">Payment Verified</option>
															<option value="4">Payment Not Updated</option>
															</select>'; 
				$bookingpayment = $payment_status;
			}elseif($r['payment_status']==2){
									$payment_status= '<select name="payment_status" id="payment_status" onchange="booking_payment_status(this.value,'.$r['cid'].')" class="form-control">
															<option >Change Status</option>
															<option value="1">Not Paid</option>
															<option selected="selected" value="2">Payment Updated</option>
															<option value="3">Payment Verified</option>
															<option value="4">Payment Not Updated</option>
															</select>'; 
				$bookingpayment = $payment_status;

			}elseif($r['payment_status']==3){
									$payment_status= '<select name="payment_status" id="payment_status" onchange="booking_payment_status(this.value,'.$r['cid'].')" class="form-control">
															<option >Change Status</option>
															<option value="1">Not Paid</option>
															<option value="2">Payment Updated</option>
															<option selected="selected" value="3">Payment Verified</option>
															<option value="4">Payment Not Updated</option>
															</select>'; 
				$bookingpayment = $payment_status;

			}elseif($r['payment_status']==4){
									$payment_status= '<select name="payment_status" id="payment_status" onchange="booking_payment_status(this.value,'.$r['cid'].')" class="form-control">
															<option >Change Status</option>
															<option value="1">Not Paid</option>
															<option value="2">Payment Updated</option>
															<option value="3">Payment Verified</option>
															<option selected="selected" value="4">Payment Not Updated</option>
															</select>'; 
				$bookingpayment = $payment_status;

			}
				
					 $nestedData[] = $bookingpayment;
		}
if($_REQUEST['finaltab'] == 'booking'){
		$edittag='<a href="vieworder.php?id='.$editid.'" title="edit" data-toggle="tooltip" class="btn btn-info btn-sm" >View</a>';
				 if($r['bookingstatus']==1){
					$pending= '<select name="orderstatus" id="orderstatus" onchange="orderstatus(this.value,'.$r['bookingid'].','.$r['userid'].')" class="form-control">
															<option >Change Status</option>
															<option value="2">Conform</option>
															<option value="4">Completed</option>
															<option value="3">Cancal</option>
														
															</select>'; 
					$orderstatus = $pending;
												
				 }
				 else if($r['bookingstatus']==2){
					  $pending= '<select name="orderstatus" id="orderstatus" onchange="orderstatus(this.value,'.$r['bookingid'].','.$r['userid'].')" class="form-control">
					  										<option value="2" selected="selected">Conform</option>
															<option value="4">Completed</option>
															<option value="3">Cancal</option>
															
															
								</select>'; 
					  $orderstatus = $pending;
				 }
							 
				 elseif($r['bookingstatus']==3){
					 
					   $pending= '<select name="orderstatus" id="orderstatus" class="form-control">
															
															<option value="3" selected="selected">Cancelled</option>
											
															
								</select>'; 
					  $orderstatus = $pending;
					  
						 /* $confirmed= "<h45>Booking Cancelled</h5>"; 
						  $orderstatus = '';	*/																															
				 }							 
				 elseif($r['bookingstatus']==4){
					 $pending= '<select name="orderstatus" id="orderstatus" class="form-control">
															
															<option value="4" selected="selected">Completed</option>
													
															
								</select>'; 
					  $orderstatus = $pending;
					  
				
				 }
			
				 $edtstat = $edittag;	 
	}




if($_REQUEST['finaltab'] == "booking"){
	if($r['check_booking']=='2'){
			$nestedData[] = 'Online Enquiry';
			}else if($r['check_booking']=='1'){
				$nestedData[] = 'Online Payment<br/>'.$r['pstatus'];
				}
				else{
				$nestedData[] = ' ';	
					}
					
					
				if($r['payment_transaction']!=''){
					$payment_transaction = '<button type="button" class="btn green-haze" onClick="javascript:PaymentTransactionModalShowBooking('.$r['bookingid'].');">View</button>';
				}else{
					$payment_transaction ='';
				}
				$nestedData[] =$payment_transaction;
				
			 
			  /*if($r['bookingstatus'] == 0){ $colr = 'green';}else if($r['bookingstatus'] == 2 || $r['bookingstatus'] == 10){ $colr = 'red';} else if($r['bookingstatus'] == 3){ $colr = 'purple';} else if($r['bookingstatus'] == 4){ $colr = 'blue';} else{$colr = 'bookingstatus';}
			  
			  if($r['order_status']!=2 && $r['invoiced'] == '0' && $r['order_status']!=10){  
		            $invoicests = '<br><div class="toppad"><button  class="btn btn-xs btn-primary" type="button" onclick="return invoicecheck('.$r['orderID'].')">Invoice</button></div>';
        	  }
				 else {
					$invoicests =''; 
				 }*/
			//	 $nestedData[] ="<span class='btn btn-xs ".$colr."'>".$r['orderstatus']."</span>".$invoicests.$orderstatus;
			//$nestedData[] ="<span class='btn btn-xs'>".$r['orderstatus']."</span>".$invoicests.$orderstatus;
		  }
		  if($_REQUEST['finaltab'] == 'bookingpayments'){
				if($r['payment_transaction']=='1'){
					$payment_transaction = '<button type="button" class="btn green-haze" onClick="javascript:PaymentTransactionModalShow('.$r['cid'].');">View</button>';
				}else{
					$payment_transaction ='';
				}
				$nestedData[] =$payment_transaction;
				
			 }
		  
if($_REQUEST['finaltab'] != 'booking' && $_REQUEST['finaltab'] != 'homevisit'  && $_REQUEST['finaltab'] != 'contactus' && $_REQUEST['finaltab'] != 'enquiry' && $_REQUEST['finaltab'] != 'feedback'  && $_REQUEST['finaltab'] != 'services' && $_REQUEST['finaltab'] != 'guestbooking'  ){
		$nestedData[] = $incstat;	
		  }
	
	if( $_REQUEST['finaltab'] != 'contactus' && $_REQUEST['finaltab'] != 'enquiry' && $_REQUEST['finaltab'] != 'feedback'  && $_REQUEST['finaltab'] != 'services' ){
			    	$nestedData[] =  $edtstat .'&nbsp;'.$delstat;
	}
	else{
		$nestedData[] =  $delstat;
	}
	

								
		$data[] = $nestedData;			
			
	}
				
$json_data = array(
			"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw. 
			"recordsTotal"    => intval( $totalData ),  // total number of records
			"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
			"data"            => $data   // total data array			
);	
	

echo json_encode($json_data);  // send data as json format
?>