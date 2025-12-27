<?php 
include_once "../session.php";
include_once "dpselect-functions.php"; 
extract($_REQUEST);
 
switch($act){
	
	case "getRoleList":
	
							echo getSelectBox_rolelist($db,'txtRoleId','jsrequired',$res_ed['RoleId'],$selId," onchange='callCateroy(this.value)'");	
							break; 
							
	case "getCatList":							
							$resQry = $db->get_a_line("SELECT IsAccessALL FROM ".TPLPrefix."roles where RoleId=".$roid);

 							if($frmact == 'category'){								
								echo getSelectBox_categorylist($db,'parentcategory','','',$cparentId,$categoryID,$stid,'',$acts);   							
 							}
							
							else if($frmact == 'speciality'){
								echo getSelectBox_specialitylist($db,'parentspeciality','','',$cparentId,$categoryID,$stid); 
							}
							else if($frmact == 'productcategory'){
								
								echo getSelectBox_categorylist($db,'categoryIDs','','',$catids,'',$brnd,'product');   
  							}
							
							else
							{
								 if($resQry['IsAccessALL']==1 && $user == 1)	
								 {
									 echo 0;
								 }
								 else{
									echo getCatList_Multi($db,'SelCatId[]','jsrequired needsSelection',$categoryID,$stid," id='SelCatId' ",$frmact);}
								}
							break;						
	
 	case "getRegionlist":echo getSelectBox_Regionlistgroup($db,'country_list[]','jsrequired',$selId,$brnd,$proid);	
							break; 
							
   case "getcategorylist":
						
							$categoryID = explode(",",$catids);								
							echo  getSelectBox_categorysublist_ajax($db,0,1,$proid,$categoryID,$brnd);						
							break; 		
							
  case "getspecialitylist":
						
							$specialityID = explode(",",$spcids);		
							echo  getSelectBox_specialitysublist($db,0,1,$proid,$specialityID,$brnd);											
											
							break; 	
							
  case "getattributeTypes":
		
							echo getSelectBox_attrgrouplistRadio($db,"attribute_groupID","jsrequired","","",$brnd,$catid); 
							break;				
	
}



 


?>