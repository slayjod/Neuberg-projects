<?php include('includes/top.php'); ?>
<body class="innerPage page_about">
<?php include('includes/header.php'); ?>
<section class="banner-section">
    <div class="banner-wraper">
      <div class="slider-single">
        <img src="<?php echo BASE_URL; ?>static/assets/images/banner/report.jpg" class="img-responsive" alt="Neuberg Diagnostics">

      </div>
      <div class="pagetitle-wraper text-white text-center">
        <div class="container">
          <div class="pagetitle">
           Download Report
          </div>
          <div class="custom-breadcrumb">
            <ul class="list-inline">
              <li>
                <a href="<?php echo BASE_URL; ?>">home</a>
              </li>
              <li>/</li>
              <li>Download Report</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
<section class="downloadreport-section">
    <div class="container">
    
       <?php 
	   
	
		
			if(!is_null($getLocationCenters)&&!empty($getLocationCenters)) { ?>
      <div class="col-lg-8 col-lg-offset-2 col-md-10 col-md-offset-1 col-sm-12 col-xs-12 maptop-wraper">
        <div class="black-title text-pink text-center">
        Reports
        </div>
         
        <div class="light-dark text-center">
          <p>At Neuberg Diagnostics, complete care and convenience go hand-in-hand. Now receive detailed medical reports at the touch of a screen.</p>
        </div>
      </div>
	<table class="table  table-striped">
		<col width="75%"></col>
		<col width="25%"></col>
		<thead>
			<tr>
				<th>Center</th>
				<th>Report</th>
			</tr>
		</thead>
		<tbody>
      <?php
		
		
		
			$labs_list = explode(',', $getLocationCenters);
			
			
		
			foreach($labs_list as $lab){
			$labs = explode('|', $lab);	
			 ?>
			 <tr>
				<td><?php echo trim($labs[0]) ?></td>
				<td>
					<a href="<?php echo trim($labs[1]) ?>" target="_blank" class="common-btn">Download</a>
				</td>
			</tr>
            	</tbody>
	</table>
            <?php 
			}
			}else{ ?>
				
				<div class="light-dark text-center">
          <p>Report download is not available for the selected location.</p>
        </div>
				
			
	
    <?php } ?>
    </div>
</section>
<?php include('includes/footer.php'); ?>