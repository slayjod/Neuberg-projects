<?php 
include 'session.php';
extract($_REQUEST);
$act=$action;

function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}


if($chkstatus !=null)
	$status =1;
else
	$status =0;

/*
if($normal == 1)
	$priority =1;
else if($regular == 2)
	$priority =2;
else if($priority == 3)
	$special =3;
*/
if($priority == 0)
	$priority =0;
else if($priority == 1)
	$priority =1;
else if($priority == 2)
	$priority =2;
else if($priority == 3)
	$priority =3;
else if($priority == 4)
	$priority =4;

	
	
		 $specialty = implode(",",$specialty); 
 $department = implode(",",$department); 
 $condition = implode(",",$condition); 
switch($act)
{
	case 'insert':
	
	if(!empty($testtitle)) {
		/*$strChk = "select count(tmid) from ".tbl_testmanagement." where testtitle = '$testtitle' and isactive != '2'";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/
		  $testslug = str_replace('#', '', $testtitle);
			$testslug = clean(trim($testslug));
			$testslug = urlencode(strtolower($testslug));
			
		
			foreach($location as $get_location)
		{
			
		/*	$str="insert into ".tbl_testmanagement."(ciid,testtitle,testslug,testoverview,price,codid,spcid,depid,testtype,pretestinfo,reportdelivery,reportingtime,code,specimen,stabilityroom,stabilityrefrigerated,stabilityfrozen,testcomponents,groups,section,shippingtemp,cat,cutoff,comments,method,nal_code,dos_code,lis_code,test_category,specimen_type,collection_istruction,shedule,tat,requistions_prerequistites,quality_statement,isactive,userid)values('".$get_location."','".getRealescape($testtitle)."','".getRealescape($testslug)."','".getRealescape($testoverview)."','".$price."','".$condition."','".$specialty."','".$department."','".getRealescape($testtype)."','".getRealescape($pretestinfo)."','".getRealescape($reportdelivery)."','".getRealescape($reportingtime)."','".getRealescape($code)."','".getRealescape($specimen)."','".getRealescape($stabilityroom)."','".getRealescape($stabilityrefrigerated)."','".getRealescape($stabilityfrozen)."','".getRealescape($testcomponents)."','".getRealescape($groups)."','".getRealescape($section)."','".getRealescape($shippingtemp)."','".getRealescape($cat)."','".getRealescape($cutoff)."','".getRealescape($comments)."','".getRealescape($method)."','".getRealescape($nal_code)."','".getRealescape($dos_code)."','".getRealescape($lis_code)."','".getRealescape($test_category)."','".getRealescape($specimen_type)."','".getRealescape($collection_istruction)."','".getRealescape($shedule)."','".getRealescape($tat)."','".getRealescape($requistions_prerequistites)."','".getRealescape($quality_statement)."','".$status."','".$_SESSION["UserId"]."')";*/
			//echo $str; exit;
			
		/*
			$str="insert into ".tbl_testmanagement."(ciid,testtitle,testslug,price,depid,specimen,testcomponents,cutoff,method,nal_code,dos_code,lis_code,test_category,specimen_type,collection_istruction,shedule,tat,requistions_prerequistites,quality_statement,isactive,userid)values('".$get_location."','".getRealescape($testtitle)."','".getRealescape($testslug)."','".getRealescape($testoverview)."','".$price."','".$condition."','".$specialty."','".$department."','".getRealescape($testtype)."','".getRealescape($pretestinfo)."','".getRealescape($reportdelivery)."','".getRealescape($reportingtime)."','".getRealescape($code)."','".getRealescape($specimen)."','".getRealescape($stabilityroom)."','".getRealescape($stabilityrefrigerated)."','".getRealescape($stabilityfrozen)."','".getRealescape($testcomponents)."','".getRealescape($groups)."','".getRealescape($section)."','".getRealescape($shippingtemp)."','".getRealescape($cat)."','".getRealescape($cutoff)."','".getRealescape($comments)."','".getRealescape($method)."','".getRealescape($nal_code)."','".getRealescape($dos_code)."','".getRealescape($lis_code)."','".getRealescape($test_category)."','".getRealescape($specimen_type)."','".getRealescape($collection_istruction)."','".getRealescape($shedule)."','".getRealescape($tat)."','".getRealescape($requistions_prerequistites)."','".getRealescape($quality_statement)."','".$status."','".$_SESSION["UserId"]."')"; */
			
			/*	
			$str="insert into ".tbl_testmanagement."(ciid,testtitle,testslug,price,depid,specimen,testcomponents,cutoff,method,nal_code,dos_code,lis_code,test_category,specimen_type,collection_istruction,shedule,tat,requistions_prerequistites,quality_statement,isactive,userid,priority)values('".$get_location."','".getRealescape($testtitle)."','".getRealescape($testslug)."','".getRealescape($testoverview)."','".$price."','".$condition."','".$specialty."','".$department."','".getRealescape($testtype)."','".getRealescape($pretestinfo)."','".getRealescape($reportdelivery)."','".getRealescape($reportingtime)."','".getRealescape($code)."','".getRealescape($specimen)."','".getRealescape($stabilityroom)."','".getRealescape($stabilityrefrigerated)."','".getRealescape($stabilityfrozen)."','".getRealescape($testcomponents)."','".getRealescape($groups)."','".getRealescape($section)."','".getRealescape($shippingtemp)."','".getRealescape($cat)."','".getRealescape($cutoff)."','".getRealescape($comments)."','".getRealescape($method)."','".getRealescape($nal_code)."','".getRealescape($dos_code)."','".getRealescape($lis_code)."','".getRealescape($test_category)."','".getRealescape($specimen_type)."','".getRealescape($collection_istruction)."','".getRealescape($shedule)."','".getRealescape($tat)."','".getRealescape($requistions_prerequistites)."','".getRealescape($quality_statement)."','".$status."','".$_SESSION["UserId"]."','".$priority."')";
			*/
		
			$str="insert into ".tbl_testmanagement."(ciid,testtitle,testslug,price,depid,specimen,testcomponents,cutoff,method,nal_code,dos_code,lis_code,test_category,specimen_type,collection_istruction,shedule,tat,requistions_prerequistites,quality_statement,isactive,userid,priority)values('".$get_location."','".getRealescape($testtitle)."','".getRealescape($testslug)."','".$price."','".$department."','".getRealescape($specimen)."','".getRealescape($testcomponents)."','".getRealescape($cutoff)."','".getRealescape($method)."','".getRealescape($nal_code)."','".getRealescape($dos_code)."','".getRealescape($lis_code)."','".getRealescape($test_category)."','".getRealescape($specimen_type)."','".getRealescape($collection_istruction)."','".getRealescape($shedule)."','".getRealescape($tat)."','".getRealescape($requistions_prerequistites)."','".getRealescape($quality_statement)."','".$status."','".$_SESSION["UserId"]."','".$priority."')";
			
			
			
			
			/*
			INSERT INTO `neu_testmanagement` (`tmid`, `nal_code`, `dos_code`, `lis_code`, `testtitle`, `ciid`, `testslug`, `depid`, `test_category`, `method`, `testcomponents`, `specimen_type`, `collection_istruction`, `specimen`, `shedule`, `cutoff`, `tat`, `price`, `requistions_prerequistites`, `quality_statement`, `isactive`, `userid`, `createdate`, `modifydate`) VALUES ('9000000', NULL, NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
			*/
			$rslt = $db->insert($str);	
//echo $str; die();			
			$log = $db->insert_log("insert","".tbl_testmanagement."","","Test Management Added Newly","Test Management",$str);
			
		}
			//echo json_encode(array("rslt"=>$rslt)); //success
			echo json_encode(array("rslt"=>"1")); //success
		/*}
		else {
			 echo json_encode(array("rslt"=>"3")); //same exists
		}*/
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
	
	break;
	
	
	case 'update':	 	
	//$edit_id
	$today=date('Y-m-d H:i:s')	;	
	if(!empty($testtitle)) {
		/*$strChk = "select count(tmid) from ".tbl_testmanagement." where testtitle = '$testtitle' and isactive != '2' and tmid != '".$edit_id."' ";
 		$reslt = $db->get_a_line($strChk);
		if($reslt[0] == 0) {*/
		    $testslug = str_replace('#', '', $testtitle);
			$testslug = clean(trim($testslug));
			$testslug = urlencode(strtolower($testslug));
				
			/*
			$str = "update ".tbl_testmanagement." set ciid = '".$location."', testtitle = '".getRealescape($testtitle)."', testslug = '".getRealescape($testslug)."', testoverview = '".getRealescape($testoverview)."',price = '".$price."',codid = '".$condition."',spcid = '".$specialty."',depid = '".$department."',testtype = '".getRealescape($testtype)."',pretestinfo = '".getRealescape($pretestinfo)."',reportdelivery = '".getRealescape($reportdelivery)."',reportingtime = '".getRealescape($reportingtime)."',code = '".getRealescape($code)."',specimen = '".getRealescape($specimen)."',stabilityroom = '".getRealescape($stabilityroom)."',stabilityrefrigerated = '".getRealescape($stabilityrefrigerated)."',stabilityfrozen = '".getRealescape($stabilityfrozen)."',testcomponents = '".getRealescape($testcomponents)."',groups = '".getRealescape($groups)."',section = '".getRealescape($section)."',shippingtemp = '".getRealescape($shippingtemp)."',cat = '".getRealescape($cat)."',cutoff = '".getRealescape($cutoff)."',comments = '".getRealescape($comments)."',method = '".getRealescape($method)."', nal_code = '".getRealescape($nal_code)."',dos_code = '".getRealescape($dos_code)."',lis_code = '".getRealescape($lis_code)."',test_category = '".getRealescape($test_category)."',specimen_type = '".getRealescape($specimen_type)."',collection_istruction = '".getRealescape($collection_istruction)."',shedule = '".getRealescape($shedule)."',tat = '".getRealescape($tat)."',requistions_prerequistites = '".getRealescape($requistions_prerequistites)."',quality_statement = '".getRealescape($quality_statement)."',isactive = '".$status."',priority = '".$priority."', userid='".$_SESSION["UserId"]."'  where tmid = '".$edit_id."'";
			*/
			
			/*$str = "update ".tbl_testmanagement." set ciid = '".$location."', testtitle = '".getRealescape($testtitle)."', testslug = '".getRealescape($testslug)."',price = '".$price."',depid = '".$department."',testcomponents = '".getRealescape($testcomponents)."',cutoff = '".getRealescape($cutoff)."',method = '".getRealescape($method)."', nal_code = '".getRealescape($nal_code)."',dos_code = '".getRealescape($dos_code)."',lis_code = '".getRealescape($lis_code)."',test_category = '".getRealescape($test_category)."',specimen_type = '".getRealescape($specimen_type)."',collection_istruction = '".getRealescape($collection_istruction)."',shedule = '".getRealescape($shedule)."',tat = '".getRealescape($tat)."',requistions_prerequistites = '".getRealescape($requistions_prerequistites)."',quality_statement = '".getRealescape($quality_statement)."',isactive = '".$status."',priority = '".$priority."', userid='".$_SESSION["UserId"]."'  where tmid = '".$edit_id."'";
			*/
			
			$str = "update ".tbl_testmanagement." set ciid = '".$location."', specimen = '".getRealescape($specimen)."', testtitle = '".getRealescape($testtitle)."', testslug = '".getRealescape($testslug)."',price = '".$price."',depid = '".$department."',testcomponents = '".getRealescape($testcomponents)."',cutoff = '".getRealescape($cutoff)."',method = '".getRealescape($method)."', nal_code = '".getRealescape($nal_code)."',dos_code = '".getRealescape($dos_code)."',lis_code = '".getRealescape($lis_code)."',test_category = '".getRealescape($test_category)."',specimen_type = '".getRealescape($specimen_type)."',collection_istruction = '".getRealescape($collection_istruction)."',shedule = '".getRealescape($shedule)."',tat = '".getRealescape($tat)."',requistions_prerequistites = '".getRealescape($requistions_prerequistites)."',quality_statement = '".getRealescape($quality_statement)."',isactive = '".$status."',priority = '".$priority."', userid='".$_SESSION["UserId"]."'  where tmid = '".$edit_id."'";
			//echo $str; exit;
			$db->insert($str);
			
			$db->insert_log("update","".tbl_testmanagement."",$edit_id,"Test Management  updated","Test Management",$str);

			echo json_encode(array("rslt"=>"2"));
		/*}
		else {
			echo json_encode(array("rslt"=>"3")); //same exists
		}*/
	}
	else {
		echo json_encode(array("rslt"=>"4"));  //no values
	}
		
	break;
	
	
	case "bulk_upload" : 
	
	  
			try{
	
 if(isset($_SESSION['UserId'])){
		
	if(isset($_FILES["test_bulkupload"])){
				
				$FileType = pathinfo($_FILES["test_bulkupload"]["name"]);	
		
				$target_dir = "../uploads/test_bulkupload/";
				$target_file = $target_dir .$FileType['filename'].'_'.time().'.'.$FileType['extension'];
						
				if(!in_array($FileType['extension'],array('csv') ) ){
					echo json_encode(array("rslt"=>"2","n_msg"=>"please Choose csv file only"));
				//	truncateuploadempolyee($db);
					exit();
				}
			
				
		if (move_uploaded_file($_FILES["test_bulkupload"]["tmp_name"], $target_file)) {
		
			
		$created=date("Y-m-d H:i:s");
			 
					
			foreach($location as $get_location)
		{
			
 $str="  LOAD DATA LOCAL INFILE '".str_replace("\\","/",$target_file)."' INTO TABLE temp_testmanagement FIELDS TERMINATED BY ',' ENCLOSED BY '\"'   IGNORE 1 LINES   (nal_code, dos_code,testtitle,depid,test_category,method,testcomponents,specimen_type,collection_istruction,specimen,shedule,cutoff,tat,price,requistions_prerequistites,quality_statement,priority ) set  userid='".$_SESSION['UserId']."',isactive = '1',createdate='".$created."',ciid='".$get_location."';  ";

			$db->query($str);
			
			}
			
			
			$db->query("delete from temp_testmanagement where testtitle='' or ciid='' ");
			//Update Duplicate Entry isactive =2 //Duplicate
$db->query("UPDATE `temp_testmanagement` SET `isactive` = '2' WHERE `tmid` in (select x.tmid from (select a.tmid from temp_testmanagement a, temp_testmanagement b where a.tmid<>b.tmid and a.testtitle=b.testtitle and a.ciid=b.ciid and a.dos_code=b.dos_code and a.testcomponents=b.testcomponents and a.price=b.price and a.tmid>b.tmid group by a.tmid) x)");

// Department not matched //3 
$db->query(" UPDATE `temp_testmanagement` SET `isactive` = '3' WHERE `DEPID` not IN (SELECT DEPARTMENT FROM neu_department) and `isactive` = '1' )");


// Update departmet id
$db->query("UPDATE `temp_testmanagement` a inner join neu_department b on a.`depid`= b.department SET a.`depid` = b.depid WHERE a.isactive = '1' ");


// UNIC DOS_CODE
		//Update Duplicate Entry in live DB isactive =4 //Duplicate
$db->query("UPDATE `temp_testmanagement` SET `isactive` = '4' WHERE `dos_code` in (select x.tmid from (select a.dos_code from neu_testmanagement a, temp_testmanagement b where  a.testtitle=b.testtitle and a.ciid=b.ciid and a.dos_code=b.dos_code and a.testcomponents=b.testcomponents and a.price=b.price ) x)");

// UNIC DOS_CODE
		//Update Duplicate Entry in live DB isactive =5 //Duplicate
$db->query("UPDATE `temp_testmanagement` SET `isactive` = '5' WHERE `tmid` in (select x.tmid from (select DISTINCT b.tmid from neu_testmanagement a, temp_testmanagement b where  a.testtitle=b.testtitle and a.ciid=b.ciid and a.nal_code=b.nal_code and a.testtitle=b.testtitle ) x)");


//Update Slug to replcae special char to remove
$db->query("UPDATE `temp_testmanagement` SET `testslug` = REGEXP_REPLACE(testtitle,'[^a-z0-9 ]+','') WHERE 1=1 ");

//trim
$db->query("UPDATE `temp_testmanagement` SET `testslug` = trim(testtitle) WHERE 1=1 ");

$db->query("UPDATE `temp_testmanagement` SET `testslug` =  replace(LOWER(testslug), ' ', '_') WHERE 1=1 ");
$db->query("UPDATE `temp_testmanagement` SET `testslug` =  replace(LOWER(testslug), ',', '') WHERE 1=1 ");
$db->query("UPDATE `temp_testmanagement` SET `testslug` =  replace(LOWER(testslug), '(', '') WHERE 1=1 ");
$db->query("UPDATE `temp_testmanagement` SET `testslug` =  replace(LOWER(testslug), ')', '') WHERE 1=1 ");
$db->query("UPDATE `temp_testmanagement` SET `testslug` =  replace(LOWER(testslug), '/', '') WHERE 1=1 ");
$db->query("UPDATE `temp_testmanagement` SET `testslug` =  replace(LOWER(testslug), ';', '') WHERE 1=1 ");
$db->query("UPDATE `temp_testmanagement` SET `testslug` =  replace(LOWER(testslug), ':', '') WHERE 1=1 ");





$db->query("INSERT INTO neu_testmanagement (ciid,nal_code, dos_code,testtitle,testslug,depid,test_category,method,testcomponents,specimen_type,collection_istruction,specimen,shedule,cutoff,tat,price,requistions_prerequistites,quality_statement,priority,userid,isactive,createdate)
SELECT ciid,nal_code, dos_code,testtitle,testslug,depid,test_category,method,testcomponents,specimen_type,collection_istruction,specimen,shedule,cutoff,tat,price,requistions_prerequistites,quality_statement,priority,userid,isactive,createdate FROM temp_testmanagement where isactive='1'");

//		$db->insert_log("update","".tbl_testmanagement."",$_SESSION['UserId'],"Test Management Bulk updated","Test Management",$target_file);

$db->query("delete from temp_testmanagement where  isactive='1'");

					
						echo json_encode(array("rslt"=>"1"));
							exit();
			
		    }
				
	   }

		/*truncateuploadempolyee($db);*/
		echo json_encode(array("rslt"=>"4")); //failed
			exit();
		
 }else{
	 
	 echo json_encode(array("rslt"=>"4","n_msg"=>" Try again Later")); ; //same exists
			exit();
	 }

  
}
catch (Exception $e) {
	//	truncateuploadempolyee($db);
	echo json_encode(array("rslt"=>"4","n_msg"=>" Try again Later")); ; //same exists
}
		
		
	break;
	
	case 'del':
	  $edit_id = base64_decode($Id);
	  
	  $today=date('Y-m-d H:i:s')	;	
	  $str="update ".tbl_testmanagement." set isactive = '2' where tmid = '".$edit_id."' ";
	  $db->insert($str); 	 
	  
	  $db->insert_log("delete","".tbl_testmanagement."",$edit_id,"Test Management deleted","Test Management",$str);
 	  echo json_encode(array("rslt"=>"5")); //deletion
	  	 
		
	break;
	
	case 'changestatus':
	$edit_id = base64_decode($Id);
	$today=date('Y-m-d H:i:s')	;	
	$status = $actval;
	
	    $str="update ".tbl_testmanagement." set isactive = '".$status."' where tmid = '".$edit_id."' ";
		$db->insert($str); 	
		echo json_encode(array("rslt"=>"6")); //status update success
	
	break;
	
	
}



?>