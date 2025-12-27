<?php 

function selectmonth(){
	$currmonth=date('m')/1;
	$strmonth=" <select id='gmonth' name='gmonth' ><option value=''>--Select Month--</option>
					<option value='1' ";
	$strmonth .= ($currmonth==1) ? " selected " : " ";
	$strmonth .= " >January</option>
						<option value='2'  ";
	$strmonth .=  $currmonth==2? 'selected' : '';
	$strmonth .= " >February</option>
						<option value='3' ";
    $strmonth .= $currmonth==3? 'selected' : '';
	$strmonth .= " >March</option>
						<option value='4' ";
	$strmonth .= $currmonth==4? 'selected' : '';
	$strmonth .= 				" >April</option>
						<option value='5' ";
	$strmonth .= $currmonth==5? 'selected' : '';
	$strmonth .= " >May</option>
						<option value='6' ";
	$strmonth .= $currmonth==6? 'selected' : '';
	$strmonth .= " >June</option>
						<option value='7' ";
	$strmonth .= $currmonth==7? 'selected' : '';
	$strmonth .= " >July</option>
						<option value='8' ";
	$strmonth .= $currmonth==8? 'selected' : '';
	$strmonth .= " >August</option>
						<option value='9' ";
	$strmonth .= $currmonth==9? 'selected' : '';
	$strmonth .= " >September</option>
						<option value='10' ";
	$strmonth .= $currmonth==10? 'selected' : '';
	$strmonth .= " >October</option>
						<option value='11' ";
	$strmonth .= $currmonth==11? 'selected' : '';
	$strmonth .= " >November</option>
						<option value='12' ";
	$strmonth .= $currmonth==12? 'selected' : '';
	$strmonth .= " >December</option>						
						</select> ";
	echo $strmonth;					
	
}

function selectyear(){
	$currYear=date('Y');
	$stryear ='	<select id="year" name="year"> ';
	for($i=$currYear;$i>=($currYear-10);$i--)
	{
		
		$stryear .="<option value='".$i."'>".$i."</option>";
	}
	$stryear.=" </select> ";
	echo $stryear;					
	
}
function getSelectBox_menulist($db, $SelName, $jrequired,$Attr,$selId=null) {
	if($StrQry ==''){		
		$StrQry="select MenuId AS Id,MenuName AS Name from ".TPLPrefix."menus where IsActive = '1' order by MenuName asc";
	}	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control select2 ".$jrequired."' id='".$SelName."' name='".$SelName."'  ".$Attr." ><option value='' data-hidden='true' selected='selected' disabled=''>Select</option>";
	
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if($selId==$val['Id'])
				$sel=' selected="selected" ';
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}
function getrptmgr_list($db,$selname,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

	 $StrQry="select e.empid as Id,concat(e.firstname) as Name
			from ".TPLPrefix."employee 	e
			inner join ".TPLPrefix."department d on d.DepartId=e.department and d.IsActive=1 	
			where e.IsActive=1 and e.manager=1 ";	
	
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 ".$jrequired."' id='".$selname."' name='".$selname."' ".$attr."  ><option value=''>Select...</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}
function getSelectBox_beaconidlist($db, $SelName, $jrequired,$Attr,$selId=null) {
	
	$conqry="";
	if($selId!="")
		$conqry=" and  cardId<>'".$selId."' ";	
	if($StrQry ==''){		
		 $StrQry="select fourdigit AS Id,fourdigit AS Name from  ".TPLPrefix."beaconid_map where IsActive = '1' and fourdigit not in (select cardId from ".TPLPrefix."employee where IsActive = '1' ".$conqry." )  order by MapId asc";
	}	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control select2 jsrequired' '".$Attr."' id='".$SelName."' name='".$SelName."' ><option value='' >Select</option>";
	
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if($selId==$val['Id'])
				$sel=' selected="selected" ';
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

function getSelectBox_departmentlist($db, $SelName, $Attr,$selId=null) {
	if($StrQry ==''){		
		$StrQry="select DepartId AS Id,DepartName AS Name from  ".TPLPrefix."department where IsActive = '1' order by DepartName asc";
	}	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control ".$Attr."' id='".$SelName."' name='".$SelName."' >
	<option value=''>Select</option>";
	
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if($selId==$val['Id'])
				$sel=' selected="selected" ';
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}


function getSelectBox_rolelist($db, $SelName, $Attr,$selId=null,$storeId=null,$otherAttr=null) {
	$strCon="";
	if(!empty($storeId))
	   $strCon=" and StoreId=".$storeId;
	if($StrQry ==''){		
		 $StrQry="select RoleId AS Id,RoleName AS Name from ".TPLPrefix."roles where IsActive = '1' and RoleId <> 1 ".$strCon." order by RoleName asc";
	}	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select ".$otherAttr." class='form-control select2 ".$Attr."' id='".$SelName."' name='".$SelName."' ><option value=''  data-hidden='true' selected='selected' disabled=''  >Select</option>";
	
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if($selId==$val['Id'])
				$sel=' selected="selected" ';
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}



/*

function getbeacon_list($db, $jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select id AS Id, beaconname AS Name from ".TPLPrefix."beacon where IsActive = '1' order by id asc ";	
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='beaconid' name='beaconid' ".$attr."  >";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}


function getbeacon_nonmaplist($db, $jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select id AS Id, beaconname AS Name from ".TPLPrefix."beacon where IsActive = '1' and id not in ( select beaconid from ".TPLPrefix."floorbeacon where IsActive = '1' )  order by id asc ";	
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='beaconid' name='beaconid' ".$attr."  >";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}
function getSelectBox_gatewaymultiple($db, $jrequired,$selId=null,$attr=null) {
	$chk_listarray = explode(",",$selId); 
	$strCon="";

	if($StrQry ==''){		
		  $StrQry="select id AS Id, beaconname AS Name from ".TPLPrefix."beacon where IsActive = '1' order by id asc ";
	}	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select  class='form-control ".$jrequired."' id='beaconid' name='beaconid[]' ".$attr." multiple='multiple'  >";
	
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if(in_array($val['Id'],$chk_listarray))
				$sel=' selected="selected" ';
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	 $strSelHtml=$strSelHtml."</select>";

	return $strSelHtml;	
}

function getbeacon_listwithselect($db, $jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select id AS Id, beaconname AS Name from ".TPLPrefix."beacon where IsActive = '1' order by id asc ";	
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='beaconid' name='beaconid' ".$attr."  ><option value=''>All Location</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}


function getfloor_list($db, $jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select floorid AS Id, floortitle AS Name from ".TPLPrefix."floorplan where IsActive = '1' order by floorid asc ";	
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2' id='floorid' name='floorid' ".$attr."  >";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}
function getemployee_list($db,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select empid AS Id, 	firstname AS Name from ".TPLPrefix."employee where IsActive = '1' order by id asc ";	
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='empid' name='empid' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

*/
//Neuberg


//Country Function
function getcountry_list($db,$SelName,$jrequired,$selId=null,$attr=null) {	
	//$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select cid AS Id, countryname AS Name from ".tbl_country." where isactive = '1' order by cid asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr." ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

//State Function
function getstate_list($db,$SelName,$jrequired,$selId=null,$attr=null,$ref=null ) {	
	//$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select sid AS Id, statename AS Name from ".tbl_state." where isactive = '1' and cid='".$ref."' order by sid asc ";
	 
	 	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

//City Function

function getcity_list($db,$SelName,$jrequired,$selId=null,$attr=null,$ref=null) {	
	$chk_listarray = explode(",",$selId); 

    if(($ref != '') && (!empty($ref))) {
		$ref = ' and sid = '.$ref.' ';
	}	
	
	 $StrQry="select ciid AS Id, cityname AS Name from ".tbl_city." where isactive = '1' '".$ref."' order by ciid asc ";		
	//echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value='0'>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}


function getLocation_list($db,$SelName,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 $cond_cityid = '';
 //echo $_SESSION["ciid"]; exit;
 
 // for maping location admin
  if($_SESSION["RoleId"] == 5){

		$cond_cityid = " and ciid = '".$_SESSION["ciid"]."' ";
	}  
	
	
	 $StrQry="select ciid AS Id, cityname AS Name from ".tbl_city." where isactive = '1' $cond_cityid  order by ciid asc ";		
	//echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value='0'>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

//City_Multiple Function
function getcitymultiple_list($db,$SelName,$jrequired,$selId=null,$attr=null) {
		//$chk_listarray = explode(",",$selId); 

	$cond_cityid;
    if($_SESSION["ciid"]!=0)
	{
		$cond_cityid = " and ciid = '".$_SESSION["ciid"]."' ";
	}   
	
 
	 $StrQry="select ciid AS Id, cityname AS Name from ".tbl_city." where isactive = '1' $cond_cityid order by ciid asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' multiple='multiple' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
		 //var_dump($selId); exit;
		    $cid = explode(",",$selId);
			//print_r($cid); exit;
			foreach($cid as $c){
			if ($val['Id'] == $c) {
				
				$sel=' selected="selected" ';	
			}
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
			
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
	}
	
	
	//City_Multiple Function
function getcitymultiple_list_for_brand($db,$SelName,$jrequired,$selId=null,$attr=null) {
		$chk_listarray = explode(",",$selId); 

	$cond_cityid;
    if($_SESSION["ciid"]!=0)
	{
		$cond_cityid = " and ciid = '".$_SESSION["ciid"]."' ";
	}   
	
 // and ciid<> '".implode(',',$chk_listarray)."'
 	// $StrQry="select ciid AS Id, cityname AS Name from ".tbl_city." where isactive = '1' $cond_cityid order by ciid asc ";
	$StrQry="select ciid AS Id, cityname AS Name from ".tbl_city." where isactive = '1' $cond_cityid  and ciid not in (select ciid from  ".tbl_brand." where isactive <> '2' ) order by ciid asc ";	
	/* echo  $StrQry;
	 exit;*/
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' multiple='multiple' name='".$SelName."' ".$attr."  ><option value='' disabled>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
		 //var_dump($selId); exit;
		    $cid = explode(",",$selId);
			//print_r($cid); exit;
			foreach($cid as $c){
			if ($val['Id'] == $c) {
				
				$sel=' selected="selected" ';	
			}
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
			
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
	}
	
	
	
	//City_Multiple Function
function getcitymultiple_list_for_brand_edit($db,$SelName,$jrequired,$selId=null,$attr=null) {
	//	$chk_listarray = explode(",",$selId); 

	 
	
 
 	// $StrQry="select ciid AS Id, cityname AS Name from ".tbl_city." where isactive = '1' $cond_cityid order by ciid asc ";
	$StrQry="select ciid AS Id, cityname AS Name from ".tbl_city." where isactive = '1' $cond_cityid and ciid not in (select ciid from  ".tbl_brand." where isactive <> '2' and ciid!=$selId) order by ciid asc ";
	
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
		 //var_dump($selId); exit;
		    $cid = explode(",",$selId);
			//print_r($cid); exit;
			foreach($cid as $c){
			if ($val['Id'] == $c) {
				
				$sel=' selected="selected" ';	
			}
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
			
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
	}

//Section Function
function getsection_list($db,$SelName,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select secid AS Id, sectionname AS Name from ".tbl_section." where isactive = '1' order by id asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}


//Condition Function
function getcondition_list($db,$SelName,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select codid AS Id, conditionname AS Name from ".tbl_conditions." where isactive = '1' order by id asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

//Specialty Function
function getspecialty_list($db,$SelName,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select spcid AS Id, specialty AS Name from ".tbl_specialty." where isactive = '1' order by id asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

//Department Function
function getdepartment_list($db,$SelName,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select depid AS Id, department AS Name from ".tbl_department." where isactive = '1' order by id asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

function getSelectBox_Center($db, $SelName, $Attr,$selId=null,$prop=null,$for=null) {
	//$chk_listarray = explode(",",$selId); 
	
	$chk_listarray = explode(",",$for); 
	
			$StrQry="select ciid AS Id,cityname AS Name from ".tbl_city."  where isactive = '1' and cid = '3' order by cityname asc";
	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control select2 ".$Attr."' id='center' name='".$SelName."' ".$prop." ".$onchange.">
						<option value=''  disabled=''>Select</option>";
	
		if(!empty($resQry)) {
			foreach($resQry as $val) {
			$sel='';
				if (in_array($val['Id'], $chk_listarray) || $selId==$val['Id']) {
					$sel=' selected="selected" ';
				}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
			}
		}
		
		$strSelHtml=$strSelHtml."</select>";	
		return $strSelHtml;	
}


function getspecialty_list_multiselect($db, $SelName, $Attr,$selId=null,$prop=null,$for=null) {
	//$chk_listarray = explode(",",$selId); 
	
	$chk_listarray = explode(",",$for); 
	
			 $StrQry="select spcid AS Id, specialty AS Name from ".tbl_specialty." where isactive = '1' order by id asc ";	
	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control select2 ".$Attr."' id='specialty' name='".$SelName."' ".$prop." ".$onchange.">
						<option value=''  disabled=''>Select</option>";
	
		if(!empty($resQry)) {
			foreach($resQry as $val) {
			$sel='';
				if (in_array($val['Id'], $chk_listarray) || $selId==$val['Id']) {
					$sel=' selected="selected" ';
				}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
			}
		}
		
		$strSelHtml=$strSelHtml."</select>";	
		return $strSelHtml;	
}


function getdepartment_list_multiselect($db, $SelName, $Attr,$selId=null,$prop=null,$for=null) {
	//$chk_listarray = explode(",",$selId); 
	
	$chk_listarray = explode(",",$for); 
	
		 $StrQry="select depid AS Id, department AS Name from ".tbl_department." where isactive = '1' order by id asc ";	
	
		
	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control select2 ".$Attr."' id='department' name='".$SelName."' ".$prop." ".$onchange.">
						<option value=''  disabled=''>Select</option>";
	
		if(!empty($resQry)) {
			foreach($resQry as $val) {
			$sel='';
				if (in_array($val['Id'], $chk_listarray) || $selId==$val['Id']) {
					$sel=' selected="selected" ';
				}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
			}
		}
		
		$strSelHtml=$strSelHtml."</select>";	
		return $strSelHtml;	
}

function getconditions_list_multiselect($db, $SelName, $Attr,$selId=null,$prop=null,$for=null) {
	//$chk_listarray = explode(",",$selId); 
	
	$chk_listarray = explode(",",$for); 
	
		 $StrQry="select codid AS Id, conditionname AS Name from ".tbl_conditions." where isactive = '1' order by codid asc ";	
	
		
	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control select2 ".$Attr."' id='department' name='".$SelName."' ".$prop." ".$onchange.">
						<option value=''  disabled=''>Select</option>";
	
		if(!empty($resQry)) {
			foreach($resQry as $val) {
			$sel='';
				if (in_array($val['Id'], $chk_listarray) || $selId==$val['Id']) {
					$sel=' selected="selected" ';
				}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
			}
		}
		
		$strSelHtml=$strSelHtml."</select>";	
		return $strSelHtml;	
}


function gettestmanagement_list_multiselect($db, $SelName, $Attr,$selId=null,$prop=null,$for=null ,$filter=null) {
	//$chk_listarray = explode(",",$selId); 
	
	
	
	$chk_listarray = explode(",",$for); 
	
		 $StrQry="select tmid AS Id, testtitle AS Name from ".tbl_testmanagement." where isactive = '1' and ciid = $filter order by tmid asc ";	
	
		
	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control select2 ".$Attr."' id='testcomponents' name='".$SelName."' ".$prop." ".$onchange.">
						<option value=''  disabled=''>Select</option>";
	
		if(!empty($resQry)) {
			foreach($resQry as $val) {
			$sel='';
				if (in_array($val['Id'], $chk_listarray) || $selId==$val['Id']) {
					$sel=' selected="selected" ';
				}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".utf8_encode($val['Name'])."</option>";
			}
		}
		
		$strSelHtml=$strSelHtml."</select>";	
		return $strSelHtml;	
}




//TestManagement Function
function getestcomponents_list($db,$SelName,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select tmid AS Id, testtitle AS Name from ".tbl_testmanagement." where isactive = '1' order by id asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected="selected" ';
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}



//Area Postcode Function
function getareapostcode_list($db,$SelName,$jrequired,$selId=null,$attr=null,$ref=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select apid AS Id, areaname AS Name from ".tbl_areapost." where isactive = '1' and ciid='".$ref."' order by apid asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  "<select  class='form-control select2 jsrequired' id='".$SelName."' name='".$SelName."' ".$attr."  ><option value=''>Select..</option>";
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=" selected= 'selected' ";
			}
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

//Weeks Function
function getweeks_list($db,$SelName,$jrequired,$selId=null,$attr=null) {	
	$chk_listarray = explode(",",$selId); 

 
	 $StrQry="select wid AS Id, weeks AS Name from ".tbl_weeks_fortiming." where isactive = '1' order by wid asc ";	
	 //echo $StrQry; exit;
	 $resQry = $db->get_rsltset($StrQry);	
	
	$strSelHtml =  '<select  class="form-control select2 jsrequired" id="week_id" name="'.$SelName.'" '.$attr.'  ><option value="">Select..</option>';
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if ($val['Id'] == $selId) {
				$sel=' selected= "selected" ';
			}
			$strSelHtml=$strSelHtml.'<option value='.$val['Id'].' '.$sel.'>'.$val['Name'].'</option>';
		}
	}
	
	$strSelHtml=$strSelHtml.'</select>';
	
	return $strSelHtml;	
}

function getSelectBox_jobfunction($db, $SelName, $Attr,$selId=null) {	
    $chk_listarray = explode(",",$selId); 
	
	$StrQry="select JobId AS Id, JobName AS Name from ".tbl_jobfunction." where IsActive = '1'  ";	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select class='form-control select2 ".$Attr."' name='".$SelName."' ><option value='' data-hidden='true' selected='selected' disabled=''>Select</option>";
	
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if (in_array($val['Id'], $chk_listarray)) {
				$sel=' selected="selected" ';
			}	
			
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}



function getSelectBox_experiencelevel($db, $SelName, $Attr,$selId=null) {	
    $chk_listarray = explode(",",$selId); 
	
	$StrQry="select experienceId AS Id, Experiencename AS Name from ".tbl_experience." where IsActive = '1'  ";	
	$resQry = $db->get_rsltset($StrQry);		
	$strSelHtml =  "<select multiple='multiple' class='form-control select2 ".$Attr."' name='".$SelName."' ><option value='' data-hidden='true' selected='selected' disabled=''>Select</option>";
	
	if(!empty($resQry)) {
		foreach($resQry as $val) {
		$sel='';
			if (in_array($val['Id'], $chk_listarray)) {
				$sel=' selected="selected" ';
			}	
			
			$strSelHtml=$strSelHtml."<option value=".$val['Id']." ".$sel.">".$val['Name']."</option>";
		}
	}
	
	$strSelHtml=$strSelHtml."</select>";
	
	return $strSelHtml;	
}

?>