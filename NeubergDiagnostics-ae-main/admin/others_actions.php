<?php 
include 'session.php';
extract($_REQUEST);

$pagename=$_REQUEST['pagename']; 

if($pagename == "modulemenusorting")
{
	$modulemenuId=$_REQUEST['modulemenuId']; 
	$sort_value=$_REQUEST['sort_value']; 
	
	$str = "update ".TPLPrefix."modulemenus set SortingOrder='".$sort_value."' where ModuleMenuId ='".$modulemenuId."'  ";
	 $db->insert_log("changestatus","".TPLPrefix."modulemenus",$modulemenuId,"Module menu Changed","Module menu",$str);
	$db->insert("update ".TPLPrefix."modulemenus set SortingOrder='".$sort_value."' where ModuleMenuId ='".$modulemenuId."'  ");
	
	echo "success";
}

//attributemap
else if($pagename == "attributemap")
{
	$attrMapId=$_REQUEST['attrMapId']; 
	$sort_value=$_REQUEST['sort_value']; 
	
	$str = "update ".TPLPrefix."attributes set sortingOrder='".$sort_value."' where attrMapId ='".$attrMapId."'  ";
	 $db->insert_log("sortorder","".TPLPrefix."attributes",$attrMapId,"Attribute Map Changed","Attribute Map",$str);
	$db->insert("update ".TPLPrefix."attributes set sortingOrder='".$sort_value."' where attrMapId ='".$attrMapId."'  ");
	
	echo "success";
}


/*//product approval quantity changes - START
else if($pagename == "pdtapprovalqtychange")
{
	$pdtsku=$_REQUEST['pdtsku']; 
	$pdtid=$_REQUEST['pdtid']; 
	$tblchange=$_REQUEST['tblchange']; 
	$change_value=$_REQUEST['change_value']; 
	
	if(isset($tblchange)){
		if($tblchange == "m"){
			//update to main table		
			
			$str = "update ".TPLPrefix."product set quantity='".$change_value."' where product_id ='".$pdtid."' and sku ='".$pdtsku."' and IsActive ='3'  ";
			$db->insert_log("changestatus","".TPLPrefix."product",$pdtid,"Module menu Changed","Module menu",$str);
			
			$db->insert("update ".TPLPrefix."product set quantity='".$change_value."' where product_id ='".$pdtid."' and sku ='".$pdtsku."' and IsActive ='3'  ");	
			echo json_encode(array("rslt"=>"1")); //success
		}
		else{
			//update to temp table	
			$db->insert("update ".TPLPrefix."pdt_bulk_approval set quantity='".$change_value."' where sno ='".$pdtid."' and sku ='".$pdtsku."' ");		
			echo json_encode(array("rslt"=>"1")); //success
		}
	}
	
}
*/
//product approval quantity changes - END


//product approval price changes - START
else if($pagename == "pdtapprovalpricechange")
{
	$pdtsku=$_REQUEST['pdtsku']; 
	$pdtid=$_REQUEST['pdtid']; 
	$tblchange=$_REQUEST['tblchange']; 
	$change_value=$_REQUEST['change_value']; 
	
	if(isset($tblchange)){
		if($tblchange == "m"){
			//update to main table
			$db->insert("update ".TPLPrefix."product set price='".$change_value."' where product_id ='".$pdtid."' and sku ='".$pdtsku."' and IsActive ='3'  ");				
			echo json_encode(array("rslt"=>"1")); //success
		}
		else{
			//update to temp table
			$db->insert("update ".TPLPrefix."pdt_bulk_approval set price='".$change_value."' where sno ='".$pdtid."' and sku ='".$pdtsku."' ");
			echo json_encode(array("rslt"=>"1")); //success
		}
	}
	
}

//product approval price changes - END


//product bulk approval - START
else if($pagename == "pdtbulkapprove")
{
	$approveidlist=$_REQUEST['approveidlist'];	
	$arr_approveidlist = explode(",",$approveidlist);
	
	
	foreach($arr_approveidlist as $arr_approveidlist_S ){
				if(isset($arr_approveidlist_S)){
					if($_SESSION["StoreId"] == 1){ $st = " ,approve=1";}
					$db->insert_log("insert","".TPLPrefix."product","","Product Approved","Product","update ".TPLPrefix."product set IsActive='1' $st where product_id ='".$arr_approveidlist_S."' ");		 						 


					$db->insert("update ".TPLPrefix."product set IsActive='1' $st where product_id ='".$arr_approveidlist_S."' ");		
									}
	}     
	echo json_encode(array("rslt"=>"1")); //success			
}
//product bulk approval - END


//product bulk Delete - START
else if($pagename == "pdtbulkdelete")
{
	$approveidlist=$_REQUEST['approveidlist'];	
	$arr_approveidlist = explode(",",$approveidlist);
	
	foreach($arr_approveidlist as $arr_approveidlist_S ){ 		
		if(isset($arr_approveidlist_S)){
						$db->insert_log("insert","".TPLPrefix."product","","Product Deleted","Product","update ".TPLPrefix."product set IsActive='2',approve=2  where product_id ='".$arr_approveidlist_S."' ");		 						 	 			

			$db->insert("update ".TPLPrefix."product set IsActive='2',approve=2 where product_id ='".$arr_approveidlist_S."' ");			
		}
	}     
	echo json_encode(array("rslt"=>"1")); //success			
}
//product bulk Delete - END



?>