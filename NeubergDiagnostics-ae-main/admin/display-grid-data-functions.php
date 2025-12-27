<?php 
error_reporting(0);	
function getMenuArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".TPLPrefix."menus where 1=1 and IsActive <>2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getMenuArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".TPLPrefix."menus where 1=1 and IsActive <> 2 "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Menu List Display Grid - END

//Module List Display Grid - START

function getModuleArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select * from ".TPLPrefix."modules where 1=1 and IsActive <>2 ";
	if($whrcon != "")
		$str_all .= $whrcon;	
	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getModuleArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".TPLPrefix."modules where 1=1 and IsActive <> 2 "; 
		
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
	
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 		
}
//Module List Display Grid - END


//ModuleMenu List Display Grid - START

function getModuleMenuArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	


    $str_all="select * from ".TPLPrefix."menus where IsActive = '1' ";
	
		if($whrcon != "")
		$str_all .= $whrcon;	

	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}


function getModuleMenuArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		/*$str_all="select t1.*,t2.MenuName,t3.ModuleName,t3.ModulePath from ".TPLPrefix."modulemenus t1
inner join ".TPLPrefix."menus t2 on t1.MenuId = t2.MenuId and t2.IsActive =1
inner join ".TPLPrefix."modules t3 on t1.ModuleId = t3.ModuleId and t3.IsActive =1 
where 1=1 and t1.IsActive = 1 group by t1.MenuId"; 	*/

        $str_all="select * from ".TPLPrefix."menus where IsActive = '1' ";
		
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
	
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 		
}
//ModuleMenu List Display Grid - END


//Permission Info List Display Grid - START

function getPermissionInfoArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{
	$constr="";		
	
	$str_all="select * from ".TPLPrefix."roles r  where  r.IsActive <>2 and r.RoleId <> 1".$constr; 	
	if($whrcon != "")
		$str_all .= $whrcon;	
	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}


function getPermissionInfoArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{		
        $$constr="";
		
		$str_all="select * from ".TPLPrefix."roles r  where  r.IsActive <> 2 and r.RoleId <> 1 ".$constr; 		
			
		if($whrcon != "")
		$str_all .= $whrcon;	

		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
	
		$res = $db->get_rsltset($str_all); 
	
	
		return $res; 		
}

//Permission Info List Display Grid - END



//Role List Display Grid - START
function getRoleArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$constr="";
		
	
	$str_all="select * from ".TPLPrefix."roles r  where  r.IsActive <>2 and r.RoleId <> 1".$constr; 	
	if($whrcon != "")
		$str_all .= $whrcon;	
	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getRoleArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	

	$constr="";
		

		 $str_all="select r.* from ".TPLPrefix."roles r  where  r.IsActive <> 2 and r.RoleId <> 1 ".$constr; 		
		
	
		if($whrcon != "")
		$str_all .= $whrcon;	

		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
		
		$res = $db->get_rsltset($str_all); 
	
	
		return $res; 			
}
//Role List Display Grid - END

//User List Display Grid - START
function getUserArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	

	$constr="";
		
	
	$str_all="select u.*,r.RoleName from ".TPLPrefix."users u inner JOIN  ".TPLPrefix."roles r on u.RoleId = r.RoleId   where  u.IsActive <> 2 and u.user_ID <> 1  and u.user_ID <> 7  and u.user_ID <> ". $_SESSION["UserId"]."  ".$constr;

	if($whrcon != "")
		$str_all .= $whrcon;		
 	
	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getUserArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$constr="";
		
	
		
		 $str_all="select u.*,r.RoleName from ".TPLPrefix."users u LEFT JOIN  ".TPLPrefix."roles r on u.RoleId = r.RoleId   
				where  u.IsActive <> 2  and u.user_ID <> 1  and u.user_ID <> 7 and u.user_ID <> ". $_SESSION["UserId"]."   ".$constr; 		
	 
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	
       
	
		$res = $db->get_rsltset($str_all); 
	
		return $res; 			
}
//User List Display Grid - END





///configuration grid from here
function getConfigureArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{
 $str_all="SELECT distinct cnfg.configureId,cnfg.storeId, cnfg.key, cnfg.value as storeName,cnfg.IsActive FROM ".TPLPrefix."configuration cnfg 
		INNER JOIN ".TPLPrefix."configuration cnf ON cnf.uniCode = 'store_name'
WHERE cnfg.IsActive <>2 AND cnf.uniCode = 'store_name' ";		
	
		if($whrcon != "")
		$str_all .= $whrcon;		
	
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
	  
				
		$res = $db->get_rsltset($str_all); 		

		return count($res); 			
}

function getConfigureArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		//$str_all="select * FROM ".TPLPrefix."configuration WHERE IsActive != '2' ";	
		 $str_all="SELECT distinct cnfg.configureId,cnfg.storeId, cnfg.key, cnfg.value as storeName,cnfg.IsActive FROM ".TPLPrefix."configuration cnfg 
		INNER JOIN ".TPLPrefix."configuration cnf ON cnf.uniCode = 'store_name'
WHERE cnfg.IsActive <>2 AND cnf.uniCode = 'store_name' ";		
	
		if($whrcon != "")
		$str_all .= $whrcon;		
	
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
				
		$res = $db->get_rsltset($str_all); 		

		return $res; 			
}
//category array grid till here

//image configuration settings Display Grid - START
function getImgConfgArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(imageconfigId) as cnt from ".TPLPrefix."imageconfig where IsActive <> 2 "; 	
	if($whrcon != "")
		$str_all .= $whrcon;		

	$res = $db->get_a_line($str_all);		
	return $totalData = count($res['cnt']);
}

function getImgConfgArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".TPLPrefix."imageconfig where IsActive <> 2 "; 			
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
				
		$res = $db->get_rsltset($str_all); 			
	
		return $res; 			
}
//image configuration settings Display Grid - END


//Country START
function getCounrtyArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_country." where isactive <>2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getCounrtyArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".tbl_country." where isactive <> 2 "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Country END

//State START
function getStateArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_state." s left join ".tbl_country." c  on s.cid=c.cid where s.isactive <> 2 and s.cid = 3";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getStateArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select s.*,c.countryname from ".tbl_state." s left join ".tbl_country." c  on s.cid=c.cid where s.isactive <> 2 and s.cid = 3"; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//State END

//City START
function getCityArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{
	$cond_cityid;
	$cond_cityid='';
/*    if($_SESSION["ciid"]!=0)
	{
		$cond_cityid = " and ci.ciid = '".$_SESSION["ciid"]."' ";
	}*/
   	
	$str_all="select count(*) as cnt from ".tbl_city." ci left join ".tbl_state." s on ci.sid= s.sid left join ".tbl_country." c  on ci.cid=c.cid where ci.isactive <> 2 and ci.cid = 3 $cond_cityid ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	//echo $str_all; exit;
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getCityArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
      $cond_cityid;
	  	$cond_cityid='';
   /* if($_SESSION["ciid"]!=0)
	{
		$cond_cityid = " and ci.ciid = '".$_SESSION["ciid"]."' ";
	}*/
	
		$str_all="select ci.*,c.countryname,s.statename from ".tbl_city." ci left join ".tbl_state." s on ci.sid= s.sid left join ".tbl_country." c  on ci.cid=c.cid where ci.isactive <> 2 and ci.cid = 3 $cond_cityid "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    //echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//City END

//AreaPostCode START
function getAreaArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	

     $cond_cityid;
	 $cond_cityid='';
   /* if($_SESSION["ciid"]!=0)
	{
		$cond_cityid = " and a.ciid = '".$_SESSION["ciid"]."' ";
	} */
	
	$str_all="select count(*) as cnt from ".tbl_areapost." a left join  ".tbl_city." ci  on a.ciid = ci.ciid left join ".tbl_state." s on a.sid= s.sid left join ".tbl_country." c  on a.cid=c.cid where a.isactive <> 2  $cond_cityid ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getAreaArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{     
      $cond_cityid;
	   $cond_cityid='';
  /*  if($_SESSION["ciid"]!=0)
	{
		$cond_cityid = " and a.ciid = '".$_SESSION["ciid"]."' ";
	} 
	*/
		$str_all="select a.*,c.countryname,s.statename,ci.cityname from ".tbl_areapost." a left join  ".tbl_city." ci  on a.ciid = ci.ciid left join ".tbl_state." s on a.sid= s.sid left join ".tbl_country." c  on a.cid=c.cid where a.isactive <> 2  $cond_cityid "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//AreaPostCode END

//Conditions START
function getConditionsArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_conditions." where isactive <>2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getConditionsArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".tbl_conditions." where isactive <> 2 "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Conditions END

//Banner START
function getBannerArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_banner." b left join ".tbl_section." s  on b.secid=s.secid where b.isactive <> 2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getBannerArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select b.*,s.sectionname from ".tbl_banner." b left join ".tbl_section." s  on b.secid=s.secid where b.isactive <> 2 "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Banner END



//Mobile Banner START
function getMobileBannerArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_mobile_banner." b  where b.isactive <> 2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getMobileBannerArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select b.* from ".tbl_mobile_banner." b  where b.isactive <> 2 "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Mobile Banner END



//Gallery START
function getGalleryArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_gallery." b  where b.isactive <> 2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getGalleryArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select b.* from ".tbl_gallery." b  where b.isactive <> 2 "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Gallery END


//Specialty START
function getSpecialtyArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_specialty."  where isactive <> 2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getSpecialtyArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".tbl_specialty." where isactive <> 2 "; 
		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Specialty END


//Department START
function getDepartmentArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_department."  where isactive <> 2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getDepartmentArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".tbl_department." where isactive <> 2 "; 
				
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Department END

//BookingPayments START
function getBookingPaymentsArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_bookingpayments_info." as b  left join ".tbl_city." c  on b.location=c.ciid where b.isactive = 1 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getBookingPaymentsArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select b.cid,b.name,b.emailid,b.phone,b.city,b.package,b.amount,b.payment_status,b.payment_transaction,c.cityname,b.isactive,if(b.payment_transaction!='',1,0) as payment_transaction from ".tbl_bookingpayments_info." as b  left join ".tbl_city." c  on b.location=c.ciid where b.isactive = 1 "; 
				
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//BookingPayments END


//Brand START
function getBrandArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	//$str_all="select count(*) as cnt from ".tbl_brand." b left join ".tbl_city." c  on b.ciid=c.ciid where b.isactive <> 2 ";
	
	$str_all="select count(*) as cnt from ".tbl_brand." b inner join  ".tbl_city." c on c.isactive=1 and c.ciid=b.ciid where b.isactive <> 2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getBrandArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		//$str_all="select b.*,c.cityname from ".tbl_brand." b left join ".tbl_city." c  on b.ciid=c.ciid where b.isactive <> 2  "; 
		$str_all="select b.*,c.cityname from ".tbl_brand." b inner join  ".tbl_city." c on c.isactive=1 and c.ciid=b.ciid where b.isactive <> 2  "; 
		//echo $str_all; exit;
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//Brand END


//ManageLab START
function getManageLabArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select count(*) as cnt from ".tbl_managelab." where isactive <> 2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getManageLabArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".tbl_managelab."  where isactive <> 2 "; 	
		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//ManageLab END



//TestManagement START
function getTestManagementArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 

{	


// For Location Admin
$cond='';

if($_SESSION["RoleId"] == 5){

	$cond="and tm.ciid = '".$_SESSION['ciid']."'";
	}
	
	$str_all="select count(*) as cnt from ".tbl_testmanagement." tm inner join ".tbl_city." c  on tm.ciid=c.ciid where tm.isactive <> 2  $cond  ";
	

	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	
	$res = $db->get_a_line($str_all);


	return $res['cnt'];

}

/*function getTestManagementArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	

// For Location Admin
$cond='';

if($_SESSION["RoleId"] == 5){

	$cond="and tm.ciid = '".$_SESSION['ciid']."'";
	}
		$str_all="select tm.*,c.cityname from ".tbl_testmanagement." tm inner join ".tbl_city." c  on tm.ciid=c.ciid where tm.isactive <> 2  $cond "; 		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
				
		$res = $db->get_rsltset($str_all); 
		
	
		$totalData = count($rescntchk);
		
		
		
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	//	var_dump($res);
		return $res; 			
}*/

function getTestManagementArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	

// For Location Admin
$cond='';

if($_SESSION["RoleId"] == 5){

	$cond="and tm.ciid = '".$_SESSION['ciid']."'";
	}
		$str_all="select tm.testtitle,tm.price,c.cityname,tm.isactive,tm.tmid from ".tbl_testmanagement." tm inner join ".tbl_city." c  on tm.ciid=c.ciid where tm.isactive <> 2  $cond "; 
		$str_all_tot="select count(*) as cnt from  from ".tbl_testmanagement." tm inner join ".tbl_city." c  on tm.ciid=c.ciid where tm.isactive <> 2  $cond "; 		
		
			//$str_all1111="select count(*) as cnt from ".tbl_testmanagement." tm inner join ".tbl_city." c  on tm.ciid=c.ciid where tm.isactive <> 2  $cond  ";
				
	
	//	$str_all="select tm.testtitle,tm.price,c.cityname from ".tbl_testmanagement." tm inner join ".tbl_city." c  on tm.ciid=c.ciid where tm.isactive <> 2 limit 0,500"; 		
		$rescntchk =  $db->get_a_line($str_all_tot); 
		
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    
		
		$res = $db->get_rsltset($str_all); 
		
	 
	//	$totalData = count($rescntchk);
		$totalData = $rescntchk['cnt'];
		
		
		
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	//	var_dump($res);
		return $res; 			
}
//TestManagement END

//PackageManagement START
function getPackageManagementArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
//	$str_all="select count(*) as cnt from ".tbl_packagemanagement." pm left join ".tbl_city." c  on pm.ciid=c.ciid  where pm.isactive <> 2 ";
	$str_all="select count(*) as cnt from ".tbl_packagemanagement." where isactive <> 2 ";
	
	if($whrcon != "")
		
	$str_all .= $whrcon;	
//	get_a_line;	
	
	$res = $db->get_a_line($str_all);
	
	return $res['cnt'];

}

function getPackageManagementArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	

		//$str_all="select pm.*,c.cityname from ".tbl_packagemanagement." pm left join ".tbl_city." c  on pm.ciid=c.ciid  where pm.isactive <> 2 "; 
			$str_all="select * from ".tbl_packagemanagement." where isactive <> 2 "; 				
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;		
	    // echo  $str_all; exit;
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}

//PackageManagement END



//News  List Display Grid - START
function getNewsArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
$st = "";	 
	
		
	 /* $str_all="select a.*,DATE_FORMAT(a.newsdate,'%d-%b-%Y') AS startDate,(select group_concat(StoreName) from tri_store where IsActive =1 ".$st.") as storename from tri_news a 
		where  a.IsActive <> 2 ".$constr.""; */
		
		// $str_all="select * ,newsdate AS startDate,case when eventoption = 1 then 'News' else 'Initiatives' end as optionfor
		
		$str_all="select * ,newsdate AS startDate
		  from  ".tbl_news." 
		where  IsActive <> 2 ".$constr.""; 
		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
	 
				
		$res = $db->get_rsltset($str_all); 
		 
		return count($res); 			
		  		}

function getNewsArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$st = "";	 
	
		
	 /* $str_all="select a.*,DATE_FORMAT(a.newsdate,'%d-%b-%Y') AS startDate,(select group_concat(StoreName) from tri_store where IsActive =1 ".$st.") as storename from tri_news a 
		where  a.IsActive <> 2 ".$constr.""; */
		
		// $str_all="select *,newsdate AS startDate,case when eventoption = 1 then 'News' else 'Initiatives' end as optionfor
		
		$str_all="select *,newsdate AS startDate
		  from  ".tbl_news."  
		where  IsActive <> 2 ".$constr.""; 
		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
				
		$res = $db->get_rsltset($str_all); 
		
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//News  List Display Grid - END



//News and Event List Display Grid - START
function getNewseventArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	$constr="";		 
				
	   /* $str_all="select a.*,DATE_FORMAT(a.startson,'%d-%b-%Y') AS startDate,DATE_FORMAT(a.endson,'%d-%b-%Y') AS endDate  
	,(select group_concat(StoreName) from tri_store where FIND_IN_SET(StoreId,a.StoreId) and IsActive =1) as storename
		from tri_news_events a 	inner join  tri_store s on s.StoreId=a.StoreId and s.IsActive=1 where  a.IsActive <> 2 ".$constr.""; */
		
		
		 $str_all="select *,startson AS startDate,DATE_FORMAT(endson,'%d-%b-%Y') AS endDate from ".tbl_news_events." where  IsActive <> 2 ".$constr.""; 
		
	 
		
		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
				
		$res = $db->get_rsltset($str_all); 
		return count($res);		
}

function getNewseventArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$constr="";		 
	
		
	   /* $str_all="select a.*,DATE_FORMAT(a.startson,'%d-%b-%Y') AS startDate,DATE_FORMAT(a.endson,'%d-%b-%Y') AS endDate  
	,(select group_concat(StoreName) from tri_store where FIND_IN_SET(StoreId,a.StoreId) and IsActive =1) as storename
		from tri_news_events a 	inner join  tri_store s on s.StoreId=a.StoreId and s.IsActive=1 where  a.IsActive <> 2 ".$constr.""; */
		
		
		 $str_all="select *,startson AS startDate,endson AS endDate from ".tbl_news_events." where  IsActive <> 2 ".$constr.""; 
		
	 
		
		
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
				
		$res = $db->get_rsltset($str_all); 
		
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
//News and Event List Display Grid - END


//Job function - Start
function getJobfuncArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	


	$str_all="select * from ".tbl_jobfunction." where  IsActive <> 2 "; 	
	
	if($whrcon != "")
		$str_all .= $whrcon;
	
	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getJobfuncArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".tbl_jobfunction." where  IsActive <> 2 "; 	
	if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
	
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}

//Job function - ENd

//experience - Start
function getExperienceArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	$str_all="select * from ".tbl_experience." where  IsActive <> 2 "; 	
	
	if($whrcon != "")
		$str_all .= $whrcon;
	
	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getExperienceArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$str_all="select * from ".tbl_experience." where  IsActive <> 2 "; 	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
	
		$res = $db->get_rsltset($str_all); 
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 					
}

//experience - ENd

//Post job List Display Grid - START
function getPostjobArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$constr="";		 
		
		
		$str_all = "select a.jobID,a.jobtitle,a.jobcode,a.noofopening,j.JobName,a.jobschedule ,a.IsActive
		from  ".tbl_postjob." a inner join ".tbl_jobfunction." j on j.JobId = a.jobfunction  and j.IsActive  = 1
		 where a.IsActive <> 2  ".$constr."";

		/*$str_all = "select a.jobID,a.jobtitle,a.jobcode,a.noofopening,j.JobName,c.countryname,a.jobschedule ,
		(SELECT count(*) FROM `tri_jobapply` WHERE jobid = a.jobID) appliedcount,a.IsActive
		from  ".tbl_postjob." a 
	 
		inner join  ".tbl_jobfunction." j on j.JobId = a.jobfunction  and j.IsActive  = 1
		inner join  ".tbl_country." c on c.countryid = a.countryid and c.IsActive=1 where a.IsActive <> 2  ".$constr."";*/
		
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;     
				
		
				
		$res = $db->get_rsltset($str_all); 			
	
		return count($res); 
			
			
}

function getPostjobArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$constr="";		 
		
		
		$str_all = "select a.jobID,a.jobtitle,a.jobcode,a.noofopening,j.JobName,a.jobschedule,a.IsActive
		from  ".tbl_postjob." a inner join ".tbl_jobfunction." j on j.JobId = a.jobfunction  and j.IsActive  = 1
		 where a.IsActive <> 2  ".$constr."";
		

		/*$str_all = "select a.jobID,a.jobtitle,a.jobcode,a.noofopening,j.JobName,c.countryname,a.jobschedule ,
		(SELECT count(*) FROM `tri_jobapply` WHERE jobid = a.jobID) appliedcount,a.IsActive
		from  tri_postjob a 
	 
		inner join tri_jobfunction j on j.JobId = a.jobfunction  and j.IsActive  = 1
		inner join  tri_country c on c.countryid = a.countryid and c.IsActive=1 where a.IsActive <> 2  ".$constr."";*/
		
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
				
		$res = $db->get_rsltset($str_all); 			
	
		return $res; 			
}
//Post job Display Grid - END



//Story   List Display Grid - START
function getStoryArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	

		$constr="";	
	
		
	 $str_all="select a.*,DATE_FORMAT(a.storydate,'%d-%b-%Y') AS storydate from  ".tbl_story." a  where  a.IsActive <> 2 ".$constr.""; 
	 
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	//echo $str_all;
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		   
		 
 		$res = $db->get_rsltset($str_all); 
 		return $totalData = count($res);
		 			
		
}

function getStoryArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$constr="";	
		
	      $str_all="select a.*,a.storydate AS storydate from  ".tbl_story." a  where  a.IsActive <> 2 ".$constr.""; 
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	  
		 
 		$res = $db->get_rsltset($str_all); 
 		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
// press release end


//media album  List Display Grid - START
function getPressArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$constr="";	
		
	    $str_all="select a.*,DATE_FORMAT(a.pressdate,'%d-%b-%Y') AS pressdate from ".tbl_pressrelease." a where  a.IsActive <> 2 ".$constr.""; 
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
	 
		$res = $db->get_rsltset($str_all); 
		
		return $totalData = count($res);
}

function getPressArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
		$constr="";	
		

	    $str_all="select a.*,a.pressdate AS pressdate from ".tbl_pressrelease." a where  a.IsActive <> 2 ".$constr.""; 
		$rescntchk =  $db->get_rsltset($str_all); 
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	       
		//	echo $str_all;	
		$res = $db->get_rsltset($str_all); 
		
		$totalData = count($rescntchk);
		$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	
		return $res; 			
}
// press release end


//cusomter List Display Grid - START
function getCusomterArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	 $str_all="select * from ".tbl_registeruser." where 1=1 and IsActive <>2 ";
	 if($whrcon != "")
	$str_all .= $whrcon;	
	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getCusomterArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null) 
{	
	 $str_all="select *,(case when mobile_appuser='1' then 'Mobile' else 'Web' end) as check_userfrom from ".tbl_registeruser."  where 1=1 and IsActive <> 2 "; 		
	$rescntchk =  $db->get_rsltset($str_all); 

	if($whrcon != "")
	$str_all .= $whrcon;	

	$totalFiltered =  $totalData; 
	
	//if(trim($ordr) != "")
	//$str_all .= $ordr;
	
	$str_all .= ' order by CreateDate desc ';
	
	
	if($stt != "")
	$str_all .= "limit ".$stt.",".$len;	
	
		

	$res = $db->get_rsltset($str_all); 
	$totalData = count($rescntchk);
	$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	return $res; 			
}
//cusomter List Display Grid - END


//cusomter List Display Grid - START
function getBookingInfoArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	
// $user ='';
//	if($id != ''){ $user = " and b.userid= '".$id."' "; }
	
	if($_SESSION["RoleId"] == 5){

	$cond="and b.city_id = '".$_SESSION['ciid']."'";
	}
	$str_all="SELECT DISTINCT b.*,ct.cityname,ml.labname,ap.areaname FROM ".tbl_booking_payment." b inner join ".tbl_city." ct  on ct.ciid=b.city_id left join ".tbl_managelab." ml on ml.mlid = b.lab_id left join ".tbl_areapost." ap on ap.apid = b.area_id   inner join ".tbl_country." cnt on cnt.cid=ct.cid and cnt.isactive=1  where 1=1 and b.IsActive =1 ".$cond."";
//	 $str_all="select * from ".tbl_booking." where 1=1 and IsActive =1 ".$user."  ";
	 if($whrcon != "")
	$str_all .= $whrcon;	
/*	
echo 	$str_all;
exit;*/
	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getBookingInfoArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

 //$user ='';
 //if($id != ''){ $user = " and b.userid= '".$id."' "; }
 if($_SESSION["RoleId"] == 5){

	$cond="and b.city_id = '".$_SESSION['ciid']."'";
	}
 
 $str_all="SELECT DISTINCT b.*,b.check_booking,(CASE
    WHEN b.payment_status = 1 THEN 'Payment Failed'
    WHEN b.payment_status = 2 THEN 'Payment Received'
    ELSE 'Payment Failed'
END) as pstatus,(case when b.home_vist=1 then 'Yes' else 'No' end) as home_vist_rest,ct.cityname,ml.labname,ap.areaname ,concat('<b>',b.fname,' ',b.lname,'</b>,<br>',b.email,',<br> ',b.phone) as orderinfo,b.createddate as cdate,(case when b.mobile_appuser='1' then 'Mobile' else 'Web' end) as check_userfrom  FROM ".tbl_booking_payment." b left join ".tbl_city." ct  on ct.ciid=b.city_id left join ".tbl_managelab." ml on ml.mlid = b.lab_id left join ".tbl_areapost." ap on ap.apid = b.area_id   inner join ".tbl_country." cnt on cnt.cid=ct.cid and cnt.isactive=1 where 1=1 and b.IsActive =1 ".$cond."";
 
 
	// $str_all="select *,concat('<b>',fname,' ',lname,'</b>,<br>',email,',<br> ',phone) as orderinfo from ".tbl_booking."  where 1=1 and IsActive =1 ".$user." "; 		
	$rescntchk =  $db->get_rsltset($str_all); 

	if($whrcon != "")
	$str_all .= $whrcon;		

	$totalFiltered =  $totalData; 
	
	//if(trim($ordr) != "")
	//$str_all .= $ordr;
	
	$str_all .= ' order by b.createddate desc ';
	
	
	if($stt != "")
	$str_all .= "limit ".$stt.",".$len;		


	$res = $db->get_rsltset($str_all); 
	$totalData = count($rescntchk);
	$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	return $res; 			
}
//cusomter List Display Grid - END

//cusomter List Display Grid - START
function getGuestBookingInfoArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	
// $user ='';
//	if($id != ''){ $user = " and b.userid= '".$id."' "; }
	
	if($_SESSION["RoleId"] == 5){

	$cond="and b.city_id = '".$_SESSION['ciid']."'";
	}
	
/*	 $str_all ="SELECT  b.bookingid,  concat('<b>',b.fname,' ',b.lname,'</b>,<br>',b.email,',<br> ',b.phone) as orderinfo,b.createddate as cdate,(case when b.mobile_appuser='1' then 'Mobile' else 'Web' end) as check_userfrom , GROUP_CONCAT(concat('<li>',pm.packagetitle,'</li>') SEPARATOR '' ) as package , GROUP_CONCAT(concat('<li>',t.testtitle,'</li>') SEPARATOR '' ) as test, ct.cityname  FROM ".tbl_guest_booking." b INNER join ".tbl_guestbooking_info." bi on b.bookingid=bi.bookingid INNER join ".tbl_city." ct on ct.ciid=b.city_id left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST'  where 1=1 and b.IsActive =1 ".$cond." ";*/
$str_all ="SELECT DISTINCT b.bookingid  FROM ".tbl_guest_booking_payment." b INNER join ".tbl_guestbooking_payment_info." bi on b.bookingid=bi.bookingid INNER join ".tbl_city." ct on ct.ciid=b.city_id left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST' inner join ".tbl_country." cnt on cnt.cid=ct.cid and cnt.isactive=1 where 1=1 and b.IsActive =1 ".$cond." ";

	
	
//	 $str_all="select * from ".tbl_booking." where 1=1 and IsActive =1 ".$user."  ";
	 if($whrcon != "")
	$str_all .= $whrcon.$ordr;	
	
	
	$res = $db->get_rsltset($str_all);
	

	return $totalData = count($res);
}

function getGuestBookingInfoArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

 //$user ='';
 //if($id != ''){ $user = " and b.userid= '".$id."' "; }
 if($_SESSION["RoleId"] == 5){

	$cond="and b.city_id = '".$_SESSION['ciid']."'";
	}
 
/*$str_all ="SELECT DISTINCT  b.payment_transaction,b.check_booking,(CASE
    WHEN b.payment_status = 1 THEN 'Payment Failed'
    WHEN b.payment_status = 2 THEN 'Payment Received'
    ELSE 'Payment Failed'
END) as pstatus,b.bookingid,  concat('<b>',cnt.currency_format,' ',b.total_amount,'</b>') as total_price,concat('<b>',b.fname,' ',b.lname,'</b>,<br>',b.email,',<br> ',b.phone) as orderinfo,b.createddate as cdate,(case when b.mobile_appuser='1' then 'Mobile' else 'Web' end) as check_userfrom ,GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',pm.packagetitle,'</span><span class=\"item_price\">', ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) as package , GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',t.testtitle,'</span><span class=\"item_price\">',ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) as test , ct.cityname,b.total_amount  FROM ".tbl_guest_booking_payment." b INNER join ".tbl_guestbooking_payment_info." bi on b.bookingid=bi.bookingid INNER join ".tbl_city." ct on ct.ciid=b.city_id left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST' inner join ".tbl_city." c on c.cid =b.city_id and c.isactive=1 inner join ".tbl_country." cnt on cnt.cid=c.cid and cnt.isactive=1 where 1=1 and b.IsActive =1 ".$cond." ";*/


$str_all ="SELECT DISTINCT  b.payment_transaction,b.check_booking,(CASE
    WHEN b.payment_status = 1 THEN 'Payment Failed'
    WHEN b.payment_status = 2 THEN 'Payment Received'
    ELSE 'Payment Failed'
END) as pstatus,b.bookingid,  concat('<b>',cnt.currency_format,' ',b.total_amount,'</b>') as total_price,concat('<b>',b.fname,' ',b.lname,'</b>,<br>',b.email,',<br> ',b.phone) as orderinfo,b.createddate as cdate,(case when b.mobile_appuser='1' then 'Mobile' else 'Web' end) as check_userfrom , ct.cityname,b.total_amount  FROM ".tbl_guest_booking_payment." b INNER join ".tbl_guestbooking_payment_info." bi on b.bookingid=bi.bookingid INNER join ".tbl_city." ct on ct.ciid=b.city_id left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST'  inner join ".tbl_country." cnt on cnt.cid=ct.cid and cnt.isactive=1 where 1=1 and b.IsActive =1 ".$cond." ";


	
	// $str_all="select *,concat('<b>',fname,' ',lname,'</b>,<br>',email,',<br> ',phone) as orderinfo from ".tbl_booking."  where 1=1 and IsActive =1 ".$user." "; 		
	$rescntchk =  $db->get_rsltset($str_all); 

	if($whrcon != "")
	//$str_all .= $whrcon;		
	$str_all .= $whrcon.$ordr;	

	$totalFiltered =  $totalData; 
	
	//if(trim($ordr) != "")
	//$str_all .= $ordr;
	
	//$str_all .= ' order by b.createddate desc ';
	
	
	if($stt != "")
	$str_all .= "limit ".$stt.",".$len;		
//echo $str_all;

	$res = $db->get_rsltset($str_all); 
	$totalData = count($rescntchk);
	$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	return $res; 			
}
//cusomter List Display Grid - END

//cusomter List Display Grid - START
function getHomeVisitInfoArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	
// $user ='';
//	if($id != ''){ $user = " and b.userid= '".$id."' "; }
	
	if($_SESSION["RoleId"] == 5){

	$cond="and b.city_id = '".$_SESSION['ciid']."'";
	}
 
 //$str_all="SELECT hv.*,(case when hv.gender=1 then 'Male' else 'Female' end) as gender_sec,concat('<b>',hv.fname,' ',hv.lname,'</b>,<br>',hv.email,',<br> ',hv.phone) as orderinfo,DATE_FORMAT(hv.dob, '%d-%m-%Y') as doblist,DATE_FORMAT(hv.prefered_date, '%d-%m-%Y') as prefered_date_list,concat('<b>',c.cityname,'</b>,<br>',s.statename,',<br> ',cn.countryname) as location FROM ".tbl_homevisit." hv inner JOIN ".tbl_city." c on c.ciid=hv.location inner JOIN ".tbl_state." s on c.sid=s.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid WHERE 1=1 AND hv.IsActive<>2 ".$cond."";

	//$str_all ="SELECT DISTINCT b.bookingid  FROM ".tbl_home_visit_payment." b INNER join ".tbl_home_visit_payment_info." bi on b.bookingid=bi.bookingid INNER join ".tbl_city." ct on ct.ciid=b.city_id left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST' inner join ".tbl_country." cnt on cnt.cid=ct.cid and cnt.isactive=1 where 1=1 and b.IsActive =1 ".$cond." ";
 
	$str_all ="SELECT  DISTINCT b.bookingid  FROM ".tbl_home_visit_payment." b INNER join ".tbl_home_visit_payment_info." bi on b.bookingid=bi.bookingid INNER join ".tbl_city." ct on ct.ciid=b.city_id left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST'  inner join ".tbl_country." cnt on cnt.cid=ct.cid and cnt.isactive=1 where 1=1 and b.IsActive =1 ".$cond." ";
 

	//$str_all = "SELECT CONCAT('<b>',hv.fname,' ',hv.lname,'</b>,<br>',hv.email,',<br> ',hv.phone) AS customer_details, CASE WHEN hv.gender = 1 THEN 'Male' WHEN hv.gender = 2 THEN 'Female' ELSE 'NA' END AS gndr, DATE_FORMAT(hv.dob,'%d-%m-%Y') as d_o_b, hv.address, c.cityname as city, 'Packge Details' as package, DATE_FORMAT(hv.prefered_date,'%d-%m-%Y') as prefered_date, hv.prefered_time, 'Source' as sources, DATE_FORMAT(hv.createddate,'%d-%m-%Y') as register_on FROM ".tbl_home_visit_payment." hv inner join ".tbl_city." c on hv.city_id = c.ciid";
 
	 if($whrcon != "")
	$str_all .= $whrcon;	
	
		$res = $db->get_rsltset($str_all); 
	/*	echo $str_all;
		exit;
		*/
		return $totalData = count($res);
	
	/*$res = $db->get_a_line($str_all);
	return $totalData = $res['cnt'];*/
}

function getHomeVisitArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

 //$user ='';
 //if($id != ''){ $user = " and b.userid= '".$id."' "; }
 if($_SESSION["RoleId"] == 5){

	$cond="and b.city_id = '".$_SESSION['ciid']."'";
	}
 
  //$str_all="SELECT hv.*,(case when hv.gender=1 then 'Male' else 'Female' end) as gender_sec,concat('<b>',hv.fname,' ',hv.lname,'</b>,<br>',hv.email,',<br> ',hv.phone) as orderinfo,DATE_FORMAT(hv.dob, '%d-%m-%Y') as doblist,DATE_FORMAT(hv.prefered_date, '%d-%m-%Y') as prefered_date_list,concat('<b>',c.cityname,'</b>,<br>',s.statename,',<br> ',cn.countryname) as location,(case when hv.mobile_appuser='1' then 'Mobile' else 'Web' end) as check_userfrom FROM ".tbl_homevisit." hv inner JOIN ".tbl_city." c on c.ciid=hv.location inner JOIN ".tbl_state." s on c.sid=s.sid inner JOIN ".tbl_country." cn on cn.cid=s.cid WHERE 1=1 AND hv.IsActive<>2 ".$cond."";
  
/*  $str_all ="SELECT DISTINCT  b.payment_transaction,b.check_booking,(CASE WHEN b.payment_status = 1 THEN 'Payment Failed' WHEN b.payment_status = 2 THEN 'Payment Received' ELSE 'Payment Failed' END) as pstatus,b.bookingid,  concat('<b>',cnt.currency_format,' ',b.total_amount,'</b>') as total_price,concat('<b>',b.fname,' ',b.lname,'</b>,<br>',b.email,',<br> ',b.phone) as orderinfo,b.createddate as cdate,(case when b.mobile_appuser='1' then 'Mobile' else 'Web' end) as check_userfrom ,GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',pm.packagetitle,'</span><span class=\"item_price\">', ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) as package , GROUP_CONCAT(DISTINCT concat('<li> <span class=\"item_title\">',t.testtitle,'</span><span class=\"item_price\">',ct.currency,' ', bi.price,'</span></li>') SEPARATOR '' ) as test , ct.cityname,b.total_amount  FROM ".tbl_home_visit_payment." b INNER join ".tbl_home_visit_payment_info." bi on b.bookingid=bi.bookingid INNER join ".tbl_city." ct on ct.ciid=b.city_id left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST' inner join ".tbl_country." cnt on cnt.cid=ct.cid and cnt.isactive=1 where 1=1 and b.IsActive =1 ".$cond." ";*/


  $str_all ="SELECT DISTINCT  b.payment_transaction,b.check_booking,(CASE WHEN b.payment_status = 1 THEN 'Payment Failed' WHEN b.payment_status = 2 THEN 'Payment Received' ELSE 'Payment Failed' END) as pstatus,b.bookingid,  concat('<b>',cnt.currency_format,' ',b.total_amount,'</b>') as total_price,concat('<b>',b.fname,' ',b.lname,'</b>,<br>',b.email,',<br> ',b.phone) as orderinfo,b.createddate as cdate,(case when b.mobile_appuser='1' then 'Mobile' else 'Web' end) as check_userfrom , ct.cityname,b.total_amount  FROM ".tbl_home_visit_payment." b INNER join ".tbl_home_visit_payment_info." bi on b.bookingid=bi.bookingid INNER join ".tbl_city." ct on ct.ciid=b.city_id left join ".tbl_packagemanagement." pm on pm.pmid=bi.productid AND bi.product_type='PACKAGE'  left join ".tbl_testmanagement." t on t.tmid=bi.productid AND bi.product_type='TEST' inner join ".tbl_country." cnt on cnt.cid=ct.cid and cnt.isactive=1 where 1=1 and b.IsActive =1 ".$cond." ";
  
 /* $str_all="SELECT *,(case when gender=1 then 'Male' else 'Female' end) as gender_sec,concat('<b>',fname,' ',lname,'</b>,<br>',email,',<br> ',phone) as orderinfo,DATE_FORMAT(dob, '%d-%m-%Y') as doblist,DATE_FORMAT(prefered_date, '%d-%m-%Y') as prefered_date_list FROM ".tbl_homevisit." WHERE 1=1 AND IsActive<>2 ".$cond."";*/
 

	//$str_all = "SELECT CONCAT('<b>',hv.fname,' ',hv.lname,'</b>,<br>',hv.email,',<br> ',hv.phone) AS customer_details, CASE WHEN hv.gender = 1 THEN 'Male' WHEN hv.gender = 2 THEN 'Female' ELSE 'NA' END AS gndr, DATE_FORMAT(hv.dob,'%d-%m-%Y') as d_o_b, hv.address, c.cityname as city, 'Packge Details' as package, DATE_FORMAT(hv.prefered_date,'%d-%m-%Y') as prefered_date, hv.prefered_time, 'Source' as sources, DATE_FORMAT(hv.createddate,'%d-%m-%Y') as register_on FROM ".tbl_home_visit_payment." hv inner join ".tbl_city." c on hv.city_id = c.ciid";

	$rescntchk =  $db->get_rsltset($str_all); 

	if($whrcon != "")
	$str_all .= $whrcon;		

	$totalFiltered =  $totalData; 
	
	//if(trim($ordr) != "")
	//$str_all .= $ordr;
	
	$str_all .= ' order by b.createddate desc ';
	
	
	if($stt != "")
	$str_all .= "limit ".$stt.",".$len;		
	//echo $str_all;exit;
	

	$res = $db->get_rsltset($str_all); 
	$totalData = count($rescntchk);
	$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.
	//print_r($res);exit;
	return $res; 			
}
//cusomter List Display Grid - END

//cusomter List Display Grid - START
function getContactUsArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

	$str_all="SELECT * FROM ".tbl_contact_us."  where 1=1 and IsActive =1";
//	 $str_all="select * from ".tbl_booking." where 1=1 and IsActive =1 ".$user."  ";
	 if($whrcon != "")
	$str_all .= $whrcon;	
	

	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getContactUsArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

 
 	$str_all="SELECT * FROM ".tbl_contact_us."  where 1=1 and IsActive =1";
 
	// $str_all="select *,concat('<b>',fname,' ',lname,'</b>,<br>',email,',<br> ',phone) as orderinfo from ".tbl_booking."  where 1=1 and IsActive =1 ".$user." "; 		
	$rescntchk =  $db->get_rsltset($str_all); 

	if($whrcon != "")
	$str_all .= $whrcon;		

	$totalFiltered =  $totalData; 
	
	//if(trim($ordr) != "")
	//$str_all .= $ordr;
	
	$str_all .= ' order by createddate desc ';
	
	
	if($stt != "")
	$str_all .= "limit ".$stt.",".$len;		

	$res = $db->get_rsltset($str_all); 
	$totalData = count($rescntchk);
	$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	return $res; 			
}
//cusomter List Display Grid - END


//cusomter List Display Grid - START
function getFeedbackArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

	$str_all="SELECT * FROM ".tbl_feedback_us."  where 1=1 and IsActive =1";
//	 $str_all="select * from ".tbl_booking." where 1=1 and IsActive =1 ".$user."  ";
	 if($whrcon != "")
	$str_all .= $whrcon;	
	

	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getFeedbackArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

 
 	$str_all="SELECT * FROM ".tbl_feedback_us."  where 1=1 and IsActive =1";
 
	// $str_all="select *,concat('<b>',fname,' ',lname,'</b>,<br>',email,',<br> ',phone) as orderinfo from ".tbl_booking."  where 1=1 and IsActive =1 ".$user." "; 		
	$rescntchk =  $db->get_rsltset($str_all); 

	if($whrcon != "")
	$str_all .= $whrcon;		

	$totalFiltered =  $totalData; 
	
	//if(trim($ordr) != "")
	//$str_all .= $ordr;
	
	$str_all .= ' order by createddate desc ';
	
	
	if($stt != "")
	$str_all .= "limit ".$stt.",".$len;		

	$res = $db->get_rsltset($str_all); 
	$totalData = count($rescntchk);
	$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	return $res; 			
}
//cusomter List Display Grid - END


//cusomter List Display Grid - START
function getServiceArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

	$str_all="SELECT * FROM ".tbl_service_request."  where 1=1 and IsActive =1";
//	 $str_all="select * from ".tbl_booking." where 1=1 and IsActive =1 ".$user."  ";
	 if($whrcon != "")
	$str_all .= $whrcon;	
	

	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getServiceArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

 
 	$str_all="SELECT * FROM ".tbl_service_request."  where 1=1 and IsActive =1";
 
	// $str_all="select *,concat('<b>',fname,' ',lname,'</b>,<br>',email,',<br> ',phone) as orderinfo from ".tbl_booking."  where 1=1 and IsActive =1 ".$user." "; 		
	$rescntchk =  $db->get_rsltset($str_all); 

	if($whrcon != "")
	$str_all .= $whrcon;		

	$totalFiltered =  $totalData; 
	
	//if(trim($ordr) != "")
	//$str_all .= $ordr;
	
	$str_all .= ' order by createddate desc ';
	
	
	if($stt != "")
	$str_all .= "limit ".$stt.",".$len;		

	$res = $db->get_rsltset($str_all); 
	$totalData = count($rescntchk);
	$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	return $res; 			
}

//cusomter List Display Grid - END



//apply job List Display Grid - START
function getApplyjobArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id) 
{	
		$constr="";		 
		/*if(!in_array($_SESSION["StoreId"],$_SESSION['storeall']))
		$constr=" and  find_in_set('".$_SESSION["StoreId"]."',s.StoreId) ";	*/
		
		$str_all = "select a.eid,CONCAT(a.fname, ' ', a.lname) AS name,a.email,a.phone,DATE_FORMAT(a.CreatedDate,'%d/%m/%Y') as applieddate,a.filename from  ".tbl_job_apply."  a 
	
		where a.IsActive <> 2 and a.jobid = '$id'  ".$constr."";
		
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		
				
		$res = $db->get_rsltset($str_all); 			
			
			return $totalData = count($res);
}

function getApplyjobArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id) 
{	
		$constr="";		 
		/*if(!in_array($_SESSION["StoreId"],$_SESSION['storeall']))
		$constr=" and  find_in_set('".$_SESSION["StoreId"]."',s.StoreId) ";	
		*/
		$str_all = "select a.eid,CONCAT(a.fname, ' ', a.lname) AS name,a.email,a.phone,DATE_FORMAT(a.CreatedDate,'%d/%m/%Y') as applieddate,a.filename from  ".tbl_job_apply."  a 
		
		where a.IsActive <> 2 and a.jobid = '$id'  ".$constr."";
		
	
		if($whrcon != "")
		$str_all .= $whrcon;	
	
		$totalFiltered =  $totalData; 
		
		if(trim($ordr) != "")
		$str_all .= $ordr;
		
		if($stt != "")
		$str_all .= "limit ".$stt.",".$len;	      
		
				
		$res = $db->get_rsltset($str_all); 			
	
		return $res; 			
}
//Post job Display Grid - END

//Enquiry List Display Grid - START
function getEnquiryArray_tot($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

	$str_all="SELECT * FROM ".tbl_enquiry_now."  where 1=1 and IsActive =1";
//	 $str_all="select * from ".tbl_booking." where 1=1 and IsActive =1 ".$user."  ";
	 if($whrcon != "")
	$str_all .= $whrcon;	
	

	$res = $db->get_rsltset($str_all);
	return $totalData = count($res);
}

function getEnquiryArray_Ajx($db, $act=null,$whrcon=null,$ordr=null,$stt=null,$len=null,$id=null) 
{	

 
 	$str_all="SELECT * FROM ".tbl_enquiry_now."  where 1=1 and IsActive =1";
 
	// $str_all="select *,concat('<b>',fname,' ',lname,'</b>,<br>',email,',<br> ',phone) as orderinfo from ".tbl_booking."  where 1=1 and IsActive =1 ".$user." "; 		
	$rescntchk =  $db->get_rsltset($str_all); 

	if($whrcon != "")
	$str_all .= $whrcon;		

	$totalFiltered =  $totalData; 
	
	//if(trim($ordr) != "")
	//$str_all .= $ordr;
	
	$str_all .= ' order by createddate desc ';
	
	
	if($stt != "")
	$str_all .= "limit ".$stt.",".$len;		
//echo $str_all; die();
	$res = $db->get_rsltset($str_all); 
	$totalData = count($rescntchk);
	$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.

	return $res; 			
}
//Enquiry List Display Grid - END


?>