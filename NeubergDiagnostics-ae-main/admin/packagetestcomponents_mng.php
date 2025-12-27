



<div class="page-head">
		<div class="container-fluid">
			<!-- BEGIN PAGE TITLE -->
			<div class="page-title col-md-12">
				<h1>Manage Test Components
				 <span class="btn-group pull-right">
			<?php 
			  if(trim($res_modm_prm['AddPrm'])=="1") {
			 ?>
				<a href="packagetestcomponents_form.php?package=<?php echo $id;?>" class="btn blue-hoki dropdown-toggle waves-effect waves-light">
				<i class="fa fa-plus"></i> <span class="m-l-5"></span> Add Test Components
				</a>
								
			<?php } ?>
			
		</span></h1>
				 
			</div>
			<!-- END PAGE TITLE -->
	
		</div>
	</div>
<!-- Page-Title - START -->

<!-- Page-Title - START -->
<?php 
   /*    $resultsec = $db->get_rsltset("select c.cityname as cityname,tm.testcomponents as componets from ".tbl_packagetestcomponents." pt  
	   inner join  ".tbl_packagemanagement." tm on pt.tmid=tm.tmid and tm.isactive <> 1
	   inner join  ".tbl_city." c on pt.ciid=c.ciid and c.isactive <> 1
	    where pmid = ".$res_ed['pmid']." and isactive <> 2 ");*/
		
	
	 $cond_cityid = '';
 //echo $_SESSION["ciid"]; exit;
 
 // for maping location admin
  if($_SESSION["RoleId"] == 5){

		$cond_cityid = " and pt.ciid = '".$_SESSION["ciid"]."' ";
	}  
	
		    $resultsec = $db->get_rsltset("select pt.*,c.cityname as cityname from ".tbl_packagetestcomponents." pt  
	
	   inner join  ".tbl_city." c on pt.ciid=c.ciid and c.isactive = 1
	    where pt.pmid = ".$res_ed['pmid']."  $cond_cityid and  pt.isactive <> 2 ");
  
            
		
        ?>


 <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">Package Test Components</h3>
				<input type="hidden" name="disptblname" id="disptblname" value="<?php echo "packagemanagement"; ?>" />
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-12 col-sm-12 col-xs-12">
						<table id="tblresult" class="table table-striped table-bordered">
							<thead>
								<tr>
                                  <th>Center</th>
								  <th>Components</th>
								 
                                  <th>Status</th>
                                  <th>Actions</th>
							   </tr>
                               
                               
							</thead>  
                            
                            <tbody>
                <?php  if(isset($resultsec)){
					foreach($resultsec as $result ){
					?>
                    <tr>
					<td><?php echo $result['cityname']; ?></td>
                    
                    
                    <td><?php 
					
					
		
		 
					$StrQryList="SELECT GROUP_CONCAT(concat('',testtitle,'</br/>') SEPARATOR '' ) as desg FROM ".tbl_testmanagement." where tmid in(".$result['tmid'].")  ORDER BY testtitle asc";
				
				
			//	echo $StrQryList;
				
	
	$testttt = $db->get_a_line($StrQryList);

	if(isset($testttt))
		{
			 echo utf8_encode($testttt['desg']);
		}else{
				
				echo '-';
				}
			?></td>
                   
                    <td> <?php 
					if($result['isactive']=='1'){?><div class="btn-group" data-toggle="btn-toggle">		   
							<button class="btn btn-success btn-xs active" type="button"><i class="fa fa-square text-green"></i> Active</button>
							<button class="btn btn-default btn-xs" type="button" onclick="funchangestatusManuval(this,'packagetestcomponents_actions.php','Id=<?php echo base64_encode($result['ptcid']);?>&action=changestatus&actval=0','packagemanagement_details.php?id=<?php echo base64_encode($result['pmid']); ?>');"><i class="fa fa-square text-red"></i> &nbsp;</button>
					   </div>
					 <?php }else{  ?>
                     <div class="btn-group" data-toggle="btn-toggle" >			 
							<button class="btn btn-default btn-xs" type="button" onclick="funchangestatusManuval(this,'packagetestcomponents_actions.php','Id=<?php echo base64_encode($result['ptcid']);?>&action=changestatus&actval=1','packagemanagement_details.php?id=<?php echo base64_encode($result['pmid']); ?>');"><i class="fa fa-square text-green"></i> &nbsp;</button>
							<button class="btn btn-danger btn-xs active" type="button"><i class="fa fa-square text-red"></i> InActive</button>				 
						</div>
                     <?php } ?></td>
                    <td><a href="packagetestcomponents_form.php?act=edit&id=<?php echo base64_encode($result['ptcid'])?>" title="edit" data-toggle="tooltip" class="btn btn-info btn-xs" ><i class="fa fa-edit"></i></a>&nbsp;
                     <a href="javascript:void(0);" title="delete" data-toggle="tooltip" class="btn btn-danger btn-xs" onClick="javascript:funStatsManuval(this,'packagetestcomponents_actions.php','Id=<?php  echo base64_encode($result['ptcid'])?>&action=del','packagemanagement_details.php?id=<?php echo base64_encode($result['pmid']); ?>');" ><i class="fa fa-times"></i>
			  </a></td>
                    </tr>
				<?php }
					} ?>
					</tbody>
                    
                    
						 </table>
					</div>
			   </div>
		   </div>
	   </div>
	</div>
</div>
</div>

<!-- Main Content - End -->      


 <script>
      $(function () {       
		datatblCal(dataGridHdn);
      });
  </script>