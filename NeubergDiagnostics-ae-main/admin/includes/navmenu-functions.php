<?php 

function getTopMenuArray($db, $RoleId=null,$admin_id=null) 
{

	$str_Pra="";
	if($admin_id != '' && $_SESSION['RoleId'] != '0') 
	{ 
	//echo 'aaaaaaaaaaaaaa';
		$strmenu=" m_us.UserId = '".$admin_id."' and m_md.IsActive=1 ";
		if($_SESSION['RoleId']==1)
			$strmenu=" m_md.IsActive=1 and m_rp.RoleId=1 ";	
	
	 $select_mnu = "SELECT distinct m_me.MenuName,m_mdm.MenuId,m_me.Description FROM ".TPLPrefix."modules m_md inner join ".TPLPrefix."modulemenus m_mdm on m_mdm.ModuleId = m_md.ModuleId inner join ".TPLPrefix."menus m_me on m_me.MenuId = m_mdm.MenuId inner join ".TPLPrefix."user_acl m_rp on m_rp.ModuleMenuId = m_mdm.ModuleMenuId inner join ".TPLPrefix."users m_us on m_us.RoleId = m_rp.RoleId and m_us.IsActive = '1' WHERE m_rp.RoleId=".$_SESSION['RoleId']." and m_md.IsActive = '1' and m_mdm.IsActive = 1 and m_me.IsActive = 1 and m_rp.IsActive = 1  group by m_rp.ModuleMenuId order by m_me.SortingOrder, m_mdm.MenuId, m_mdm.SortingOrder ";	
		
	} 	

	
	return $db->get_rsltset($select_mnu); 

}

function getTopMenuModuleArray($db, $RoleId=null,$admin_id=null,$MnuId) 
{

	$str_Pra="";
	if($admin_id != '' && $_SESSION['RoleId'] != '0') 
	{ 
		$strmenu=" m_us.UserId = '".$admin_id."' and m_md.IsActive=1 ";
		if($_SESSION['RoleId']==1)
			$strmenu=" m_md.IsActive=1 and m_rp.RoleId=1 ";

	  	 $select_modm = "SELECT m_me.MenuName,m_md.ModuleName, m_md.ModulePath,m_md.Description, m_rp.ModuleMenuId FROM ".TPLPrefix."modules m_md inner join ".TPLPrefix."modulemenus m_mdm on m_mdm.ModuleId = m_md.ModuleId inner join ".TPLPrefix."menus m_me on m_me.MenuId = m_mdm.MenuId inner join ".TPLPrefix."user_acl m_rp on m_rp.ModuleMenuId = m_mdm.ModuleMenuId inner join ".TPLPrefix."users m_us on m_us.RoleId = m_rp.RoleId and m_us.IsActive = '1' WHERE m_rp.RoleId=".$_SESSION['RoleId']."  and m_me.IsActive = 1 and m_md.IsActive=1 and m_mdm.MenuId = ".$MnuId." and m_rp.IsActive = 1  and m_mdm.IsActive = 1 group by m_rp.ModuleMenuId order by m_me.SortingOrder, m_mdm.MenuId, m_mdm.SortingOrder ";
	}		

	return $db->get_rsltset($select_modm); 
}


function getModuleTitle($db,$modulePath){
	$str_Pra="";	 	
	$select_modm = "SELECT ModuleName FROM ".TPLPrefix."modules where ModulePath = '$modulePath' ";		
	return $db->get_rsltset($select_modm); 
}

function getStoreLogo($db,$Path=null){
	$str_Pra="";	 	
	
	$select_modm = "SELECT `key`, `value` FROM ".TPLPrefix."configuration where `key`  = 'ecomLogo' and IsActive = '1' and storeId= ".$_SESSION["StoreId"];		
	return $db->get_a_line($select_modm); 
}

function getStorefavi($db,$Path=null){
	$str_Pra="";	 	
	$select_modm = "SELECT `key`, `value` FROM ".TPLPrefix."configuration where `key`  = 'favIcon' and IsActive = '1' and storeId= ".$_SESSION["StoreId"];		
	return $db->get_a_line($select_modm); 
}

function getStoreTitle($db,$Path=null){
	$str_Pra="";	 	
	
	$select_modm = "SELECT `key`, `value` FROM ".TPLPrefix."configuration where `key`  = 'storeName' and IsActive = '1' and storeId= ".$_SESSION["StoreId"];		
	$rslt= $db->get_a_line($select_modm); 
	return $rslt['value'];
}

function getStoreDate($db,$Path=null){
	$str_Pra="";	 	
	$select_modm = "SELECT `key`, `value` FROM ".TPLPrefix."configuration where `key` = 'dateFormat' and IsActive = '1' and storeId= ".$_SESSION["StoreId"];	
	return $db->get_a_line($select_modm); 
}

function getAdminUsrDet($db, $RoleId=null,$admin_id=null) 
{
    
	$str_Pra="";
	if($admin_id != '' && $_SESSION['RoleId'] != '0') 
	{ 
		$select_mnu = "SELECT user_photo from ".TPLPrefix."users where IsActive = 1 and user_ID = $admin_id";	
        //echo $select_mnu; exit;		
	} 	
	return $db->get_a_line($select_mnu); 

}

function getDashbrdCounts($db,$mdl=null,$typ=null)
{
	if($mdl == 'order')
	{
		$strcount = "  select sum(a.total) as total, sum(a.pending)as pending, sum(a.confirmed) as confirmed, sum(a.canceled) as canceled, sum(a.returned) as returned from (select count(order_id) as total, 
	case when order_status_id = 1 then count(order_id) else 0 end as pending, 
	case when order_status_id = 2 then count(order_id) else 0 end as confirmed, 
	case when order_status_id = 5 then count(order_id) else 0 end as canceled,
	case when order_status_id = 6 then count(order_id) else 0 end as returned from ".TPLPrefix."orders group by order_status_id) a ";
		return $db->get_a_line($strcount); 
	}
	
	if($mdl == 'sales')
	{
		//$strcount = "select b.currencyTitle, b.currencySymbol, a.currencysymbol, a.defcnt, sum(a.othrcnt) as othrcnt,sum( a.othrcnt ) + sum( a.defcnt ) AS total from (SELECT cur.currencysymbol,cur.currencyid,cnfg.key , case when cnfg.key = 'defaultcurrency' then count(t1.order_currency_id)  end as defcnt, case when cnfg.key = 'defaultcurrency' then 0 else count(t1.order_currency_id)  end as othrcnt   FROM  `".TPLPrefix."orders` t1	left join ".TPLPrefix."order_status t2 on t2.order_statusId = t1.order_status_id and t1.order_status_id = 2 inner join ".TPLPrefix."currency cur on cur.currencyid = t1.order_currency_id  and t1.order_status_id = 2 left join ".TPLPrefix."configuration cnfg on cnfg.key = 'defaultcurrency' and cnfg.value = cur.currencyid and cur.IsActive =1  group by t1.order_currency_id) a inner join ".TPLPrefix."currency b on b.currencyid = a.currencyid";
		$strcount = "SELECT * FROM ( SELECT cur.currencysymbol,cur.currencyid,cnfg.key , case when cnfg.key = 'defaultcurrency' then count(t1.order_currency_id)  end as defcnt, case when cnfg.key = 'defaultcurrency' then 0 else count(t1.order_currency_id)  end as othrcnt , case when cnfg.key = 'defaultcurrency' then format(sum(t1.total),2) else 0 end as deftotal,  case when cnfg.key = 'defaultcurrency' then 0 else format(sum(t1.total)* currency_conversion,2) end as othrtotal FROM  `".TPLPrefix."orders` t1	left join ".TPLPrefix."order_status t2 on t2.order_statusId = t1.order_status_id and t1.order_status_id = 2 inner join ".TPLPrefix."currency cur on cur.currencyid = t1.order_currency_id  and t1.order_status_id = 2 left join ".TPLPrefix."configuration cnfg on cnfg.key = 'defaultcurrency' and cnfg.value = cur.currencyid and cur.IsActive =1  group by t1.order_currency_id )a INNER JOIN ".TPLPrefix."currency b ON b.currencyid = a.currencyid order by case when `key` = 'defaultCurrency' then 0 else 1 end  ";
		return $db->get_rsltset($strcount); 
	}
	
	if($mdl == 'products')
	{
		//$strcount = "select case when IsActive = 0 then count(product_id) else 0 end as inactcnt,(select count(t1.product_id) as lowstock from (SELECT product_id,quantity as subqty  FROM `".TPLPrefix."product` prd union select base_productId, quantity as subqty from ".TPLPrefix."product_attr_combi  attr ) t1 where t1.subqty < (select value from ".TPLPrefix."configuration where unicode = 'minimumStock' and  IsActive = 1)   ) as lowstockcnt from ".TPLPrefix."product where IsActive = 0";
 
 		$strcount = "select sum(a.actcnt) as total, sum(a.inactcnt) as inactcnt , a.lowstockcnt as lowstockcnt from( select  count(product_id) as actcnt,case when IsActive = 0 then count(IsActive) else 0 end as inactcnt,(select count(t1.product_id) as lowstock from (SELECT product_id,quantity as subqty  FROM `".TPLPrefix."product` prd 
union select base_productId, quantity as subqty from ".TPLPrefix."product_attr_combi
 attr ) t1 where t1.subqty < (select value from ".TPLPrefix."configuration where unicode = 'minimumStock' and
 IsActive = 1)   ) as lowstockcnt from ".TPLPrefix."product where IsActive in(1,0) group by IsActive) a";
 		
		return $db->get_a_line($strcount); 
	}
	
	if($mdl == 'customers')
	{ 
 		$strcount = "SELECT  count(*) as totcust, (SELECT count(*) FROM `".TPLPrefix."customers` WHERE IsActive = 0) as custinact FROM `".TPLPrefix."customers` where IsActive <> 2"; 		
		return $db->get_a_line($strcount); 
	}
	
	if($mdl == 'activity')
	{ 
 		$strcount = "SELECT  * FROM `".TPLPrefix."customerlog` order by loggedDate desc limit 0, 5"; 		
		return $db->get_rsltset($strcount); 
	}
	
	if($mdl == 'custorders')
	{ 
 		$strcount = "SELECT t1.order_id, t1.email, t1.date_added,format(t1.total,2), t2.order_statusName as order_status, 
				t3.customer_email as  orderDetails,
				(SELECT AttributeValue FROM ".TPLPrefix."cus_attribute_tbl1 a1
				INNER JOIN 	".TPLPrefix."customfields_attributes a2 on a1.AttributeId = a2.AttributeId
				WHERE a1.customer_id = t1.customer_id and a2.AttributeCode = 'Customer Name') as Customer_Name
				FROM  `".TPLPrefix."orders` t1 
				inner join ".TPLPrefix."order_status t2 on t2.order_statusId = t1.order_status_id
				inner join ".TPLPrefix."customers t3 on t3.customer_id = t1.customer_id  order by t1.date_added desc limit 0,5"; 		
		return $db->get_rsltset($strcount); 
	}
}
	
?>