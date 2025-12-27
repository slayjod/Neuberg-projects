<?php 
$menudisp = "dashboard";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
include "include/config_db.php";
error_reporting(0);
?>

 <!-- BEGIN CONTAINER -->

 <!--<div class="page-container pagemain-container">
	<div class="page-content-wrapper">-->
		
        
  
 <div class="col-sm-12">
					
					<h4 class="page-title">Dashboard</h4>
				</div>

	<div class="page-content">
<?php /*?><div id="heatmap_container" class="heatmap_container">
<div class="tooltip"></div>
<div  id="photos">
<div class="col-sm-7">
<div class="row">	
	
	<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
		<div class="dashboard-stat2 total-user">
				<div class="display">
							<div class="number">
								<h3 class="text-white">500</h3>
								<small>Total Users</small>
							</div>
							<div class="icon">
											<i class="fa fa-users" aria-hidden="true"></i>
										</div>
						</div>
						
						
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
				<div class="dashboard-stat2 totalfile-process">
						<div class="display">
							<div class="number">
								<h3 class="text-white">850</h3>
								
								<small>Total File Processed</small>
							</div>
							<div class="icon">
							<i class="fa fa-file-text" class="img-responsive"></i>
							</div>
							
						</div>
						
					</div>
					
				</div>
	
	</div>
	<div class="col-sm-12 portlet light" >	
	<div class="portlet-title tabbable-line">
							<div class="caption caption-md">
								<i class="icon-globe theme-font hide"></i>
								<span class="caption-subject theme-font bold uppercase">RECENT PROCESSED FILE & STATUS</span>
							</div>
							
						</div>
	<div class="portlet-body">	
		
		<div class="col-sm-12 nopad">	
		
	
	
		
		
			<div class="tablecontainer-inner col-md-12 nopad">
					<div class="scroller" style="height: 405px;" data-always-visible="1" data-rail-visible1="0" data-handle-color="#D7DCE2">
					<table class="table table-bordered m-b-0">	
						<colgroup>
						<col width="35%">
						<col width="35%">
						<col width="30%">
						</colgroup>
						<thead>
							<tr>
							<th>File Title</th>
							<th>Uploaded on </th>
							<th>Status</th>
							
						</tr>
						</thead>
						<tbody>
							<tr>
								<td>File 1</td>
								<td>17/03/2018</td>
								<td><span class="label completed label-indication">Completed</span></td>
							</tr>
							<tr>
								<td>File 2</td>
								<td>10/03/2018</td>
								<td><span class="label ongoing label-indication">In Progress</span></td>
							</tr>
							<tr>
								<td>File 3</td>
								<td>10/03/2018</td>
								<td><span class="label notstarted label-indication">Not started</span></td>
							</tr>
							<tr>
								<td>File 4</td>
								<td>08/03/2018</td>
								<td><span class="label closed label-indication">closed</span></td>
							</tr>
							<tr>
								<td>File 5</td>
								<td>04/03/2018</td>
								<td><span class="label completed label-indication">Completed</span></td>
							</tr>
							<tr>
								<td>File 6</td>
								<td>02/03/2018</td>
								<td><span class="label ongoing label-indication">In Progress</span></td>
							</tr>
							<tr>
								<td>File 7</td>
								<td>01/03/2018</td>
								<td><span class="label completed label-indication">Completed</span></td>
							</tr>
						</tbody>
						
						
						</table>
			</div>
			</div>
			
			
	
	</div>
		</div>
		</div>
		</div>
		
	<div class="col-md-5 dashboard-sidebar">
	
		<div class="col-md-12 col-sm-12 col-xs-12 nopad ">	
				
		<div class="col-md-12 col-sm-12 col-xs-12 portlet light">
						<div class="portlet-title tabbable-line">
							<div class="caption caption-md">
								<i class="icon-globe theme-font hide"></i>
								<span class="caption-subject theme-font bold uppercase">RECENT ACTIVITY</span>
							</div>
							
						</div>
						<div class="portlet-body">
							<!--BEGIN TABS-->
							
									<div class="scroller" style="height: 220px;" data-always-visible="1" data-rail-visible1="0" data-handle-color="#D7DCE2">
										<ul class="feeds">
											<li>
												<div class="col1">
													<div class="cont">
														<div class="cont-col1">
															<div class="label label-sm label-success">
																<i class="fa fa-bell-o"></i>
															</div>
														</div>
														<div class="cont-col2">
															<div class="desc">
																 You have 4 pending tasks. 
															</div>
														</div>
													</div>
												</div>
												<div class="col2">
													<div class="date">
														 Just now
													</div>
												</div>
											</li>
											<li>
												
												<div class="col1">
													<div class="cont">
														<div class="cont-col1">
															<div class="label label-sm label-success">
																<i class="fa fa-bell-o"></i>
															</div>
														</div>
														<div class="cont-col2">
															<div class="desc">
																 New version v1.4 just lunched!
															</div>
														</div>
													</div>
												</div>
												<div class="col2">
													<div class="date">
														 20 mins
													</div>
												</div>
												
											</li>
											<li>
												<div class="col1">
													<div class="cont">
														<div class="cont-col1">
															<div class="label label-sm label-danger">
																<i class="fa fa-bolt"></i>
															</div>
														</div>
														<div class="cont-col2">
															<div class="desc">
																 Database server #12 overloaded. Please fix the issue.
															</div>
														</div>
													</div>
												</div>
												<div class="col2">
													<div class="date">
														 24 mins
													</div>
												</div>
											</li>
											<li>
												<div class="col1">
													<div class="cont">
														<div class="cont-col1">
															<div class="label label-sm label-info">
																<i class="fa fa-bullhorn"></i>
															</div>
														</div>
														<div class="cont-col2">
															<div class="desc">
																 New order received and pending for process.
															</div>
														</div>
													</div>
												</div>
												<div class="col2">
													<div class="date">
														 30 mins
													</div>
												</div>
											</li>
											<li>
												<div class="col1">
													<div class="cont">
														<div class="cont-col1">
															<div class="label label-sm label-danger">
																<i class="fa fa-bolt"></i>
															</div>
														</div>
														<div class="cont-col2">
															<div class="desc">
																 Database server #12 overloaded. Please fix the issue.
															</div>
														</div>
													</div>
												</div>
												<div class="col2">
													<div class="date">
														 24 mins
													</div>
												</div>
											</li>
											
										</ul>
									</div>
								
							
							<!--END TABS-->
						</div>
					</div>
					
	

	</div>
	<div class="col-md-12 col-sm-12 col-xs-12 nopad ">	
			<div class="col-md-12 col-sm-12 col-xs-12 portlet light">
						<div class="portlet-title tabbable-line">
							<div class="caption caption-md">
								<i class="icon-globe theme-font hide"></i>
								<span class="caption-subject theme-font bold uppercase">DAILY STATUS</span>
							</div>
							
						</div>
							<div class="portlet-body">
							<!--BEGIN TABS-->
							
									<div class="scroller" style="height: 220px;" data-always-visible="1" data-rail-visible1="0" data-handle-color="#D7DCE2">
										<ul class="feeds">
											<li>
												<div class="col1">
													<div class="cont">
														<div class="cont-col1">
															<div class="label label-sm label-danger">
																<i class="fa fa-file-text"></i>
															</div>
														</div>
														<div class="cont-col2">
															<div class="desc">
																 Processed Files<span class="label label-sm label-primary file-count">15</span> 
																 
															</div>
														</div>
													</div>
													<span class="label label-sm label-success custom-date">17/03/2018</span>
												</div>
												<div class="col2">
													<div>
														 
													</div>
												</div>
											</li>
											<li>
												<div class="col1">
													<div class="cont">
														<div class="cont-col1">
															<div class="label label-sm label-danger">
																<i class="fa fa-file-text"></i>
															</div>
														</div>
														<div class="cont-col2">
															<div class="desc">
																 Processed Files<span class="label label-sm label-primary file-count">12</span> 
																 
															</div>
														</div>
													</div>
													<span class="label label-sm label-success custom-date">16/03/2018</span>
												</div>
												<div class="col2">
													<div>
														 
													</div>
												</div>
											</li>
										</ul>
									</div>
								
							
							<!--END TABS-->
						</div>
					
					</div>

	</div>
	</div>
		</div>
		
   							


</div><?php */?> 

</div>



<!--</div>
</div>-->
             
  
</body>
</html>


<?php include "includes/footer.php"; ?> 
