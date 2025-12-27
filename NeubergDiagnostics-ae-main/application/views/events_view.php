<?php include('includes/top.php'); ?>

<body class="innerPage page_featuredStories">
    <?php include('includes/header.php'); ?>
    <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <img src="<?php echo BASE_URL; ?>static/assets/images/banner/events.jpg" class="img-responsive" alt="Neuberg Diagnostics">

            </div>
            <div class="pagetitle-wraper text-white text-center">
                <div class="container">
                    <div class="pagetitle">
                         Events
                    </div>
                    <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li> Events</li>
                        </ul>
                    </div>
                </div>
            </div>
			  <!--media Menu-->
			  <?php include('includes/mediatab.php'); ?>
			  <!--media Menu -->
        </div>
    </section>

  
  <div class="packages_filters filter_media">
            <div class="container">
                <div class="filter_wrapper clearfix">
                    <div class="filter_title">
                        <span class="title">ARCHIVES : </span>
                    </div>
                    <div class="filters_container">
                        <div class="filter filter_location">
                             <?php
                          // set start and end year range
                          $yearArray = range(2000, 2050);
                          ?>
                          <!-- displaying the dropdown list -->
                          <select class="select2" id="year-dropdown" onChange="return ChangeyearNews('','')">   
                              <option value="">Year</option>
                              <?php
                              foreach ($getyearlist as $year) {
                                  // if you want to select a particular year
                                 // $selected = ($year == date('Y')) ? 'selected' : '';
                                 // echo '<option '.$selected.' value="'.$year.'">'.$year.'</option>';
								   echo '<option '.$selected.' value="'.$year['year'].'">'.$year['year'].'</option>';
                              }
                              ?>
                              </select>
                        </div>
                        <div class="filter filter_condition">
                            <?php
                        $monthArray = range(1, 12);
                    ?>
                    <select class="select2" id="month-dropdown" onChange="return ChangeyearNews('','')">
                        <option value="">Month</option>
                        <?php
                        foreach ($monthArray as $month) {
                            // padding the month with extra zero
                            $monthPadding = str_pad($month, 2, "0", STR_PAD_LEFT);
                            // you can use whatever year you want
                            // you can use 'M' or 'F' as per your month formatting preference
                            $fdate = date("F", strtotime("2016-$monthPadding-01"));
							//$selected1 = ($monthPadding == date('m')) ? 'selected' : '';
                            echo '<option '.$selected1.' value="'.$monthPadding.'">'.$fdate.'</option>';
                        }
                        ?>
                    </select> 
                    
                    	<input type="hidden"  name="newspage" id="newspage" value="2" />
     	<input type="hidden"  name="newsoptionids" id="newsoptionids" value="" />
                        </div>
                    </div>
                    <div class="filter_clear">
                        <span class="title" onClick="clear_filter()">Clear Filters</span>
                    </div>
                </div>
            </div>
        </div>
    <div class="newsevents-container">
		<div class="container">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 newsevents-innercont">
				<div class="row">
                
				
				
                <input type="hidden"  name="newspage" id="newspage" value="2" />
     	<input type="hidden"  name="newsoptionids" id="newsoptionids" value="" />
        
	<div class="container1">
    <span id="txtnews">
   
    <?php 
	if(count($newsList) > 0){
	$i = 0;
	foreach($newsList as $newsvals){?>
    
    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
						<div class="newsevents-single">
                  <div class="newsevents-inner">
                    <!--<a href="<?php //echo BASE_URL; ?>eventdetail/<?php //echo $newsvals['eventcode'];?>">-->
					<a data-fancybox="gallery" data-fancybox-group="button-34" rel="news-gallery" 
							href="<?php echo img_base_url; ?>events/large/<?php echo $newsvals['newsimage'];?>">
                 
                      <div class="eventimg">
                      
                      <?php 
					//  echo img_base_url.'events/medium/'.$newsvals['newsimage'];
					//   if (file_exists(img_base_url.'events/medium/'.$newsvals['newsimage'] )) {
				  //if (getimagesize(img_base_url.'events/medium/'.$newsvals['newsimage'])!== false) {
					//	if ($newsvals['newsimage']!= '') {
					  
					  
                       	$img ='<img src="'.img_base_url.'events/medium/'.$newsvals['newsimage'].'" class="img-responsive" alt="news">';
						
					  //}else{
						     	//$img =' <img src="'.img_base_url.'events/noimage.jpg" class="img-responsive" alt="news">';
					  //}
					  ?>
                       <?php echo $img?>
                      </div>

                      <div class="detail-container">
                        <div class="date-container">  <?php echo date('d',strtotime($newsvals['startson']));?><span> <?php echo date('M',strtotime($newsvals['startson']));?> 
							<?php echo date('Y',strtotime($newsvals['startson']));?></div>
                        <div class="inner-title"><?php echo $newsvals['eventtitle'];?></div>
                        <div class="detail-content"><?php
						  if(strlen(strip_tags($newsvals['description'])) > 200){ $desp= substr(strip_tags($newsvals['description']),0,100).'...';}else{$desp= strip_tags($newsvals['description']);}
			   
			   echo $desp;
			     ?>
                        </div>
						<div class="btn-xs-container">
							<a href="<?php echo BASE_URL; ?>eventdetail/<?php echo $newsvals['eventcode']; ?>" class="readmore-btn">
								<span>Read More</span>
							</a>
						</div>
                      </div>
                    </a>
                  </div>
                </div>
					</div>
                    
    
       <?php //}
	   $i++;}?> 
       
       </span>
         <div class="newscontent"></div>
        
		
        
		<?php }
		
		   else
		  {
			echo "<div class='nodatafound-dark'><h4>No Record Found !!!</h4></div>";  
		  }
		 ?>
            	 <?php 
	
			
				  if($newsList != '' && (count($newsListcount) >  $getpagecount)){?>
    
		<div class="col-md-12 col-sm-12 col-xs-12 nopad action-btn text-center" id="newsshow_more"> 
				<a href="javascript:void(0)"  onClick="return loadmore_news()"  class="common-btn"> 
				<i class="fa fa-angle-right"></i> <span>load more</span> </a> 
				</div>
        <?php }?>
        
	</div>
					
				</div>
			</div>
		</div>
    </div>
    <?php include('includes/footer.php'); ?>
	<script type="text/javascript">
		$(document).ready(function(){
			//$("#year-dropdown").select2();
			var $select2 = $('#year-dropdown').select2()
			$select2.data('select2').$container.addClass("year-archive")
			
			//$("#month-dropdown").select2();
			var $select2 = $('#month-dropdown').select2()
			$select2.data('select2').$container.addClass("month-archive")
			//ChangeyearNews('<?php echo date('Y');?>','<?php echo date('m');?>');
		});	
		
		function ChangeyearNews(year,month){
			$("#storypage").val(1);
			if(year == ''){
				var year  = $('#year-dropdown').val();
			}
			else{
				var year = year;
			}
			var month = $('#month-dropdown').val();
			var page=parseInt($("#newspage").val());
		 
			$.ajax({
			method     : 'POST',
			dataType   : 'json',
			url: "<?php echo BASE_URL; ?>ajax/getEventsInitiativeList_ajax",
			data       : "year="+year+'&for=1&month='+month+'&action=filter&page='+page,
			beforesend:loading(), 		
			cache: false,			
			success: function(data){ 
				
				unloading();		
			 
				$(".newscontent").html('');		
				if(data.news_cont.length>0){	
				   $("#txtnews").html(data.news_cont);
				   $("#newsoptionids").val('');		
				//   $("#newspage").val(2);	
				   $("#newsshow_more").css('display','inline-block');
				}	
			//	if(page>=<?php echo round(count($newsListcount) /  $getpagecount) ;?>){	 	
			 	//if(data.oppcnt<<?php echo $getpagecount;?>){					
				var bb = data.maincount / <?php echo $getpagecount;?>;
			 	if(page>=bb.toFixed() || data.oppcnt == 0){	 	
				
					$("#newsshow_more").css('display','none');		
				}
				   
			},
			error:function(msg) {
				unloading();
			}
		});
	}
		
		function loadmore_news()
	{
 			var page=parseInt($("#newspage").val());	
			var year  = $('#year-dropdown').val();	
			var month = $('#month-dropdown').val();
			
			if(year == '') var year = '';
			if(month == '') var month = '';
			
			$.ajax({
					method     : 'POST',	
					dataType   : 'json',					
					url: "<?php echo BASE_URL; ?>ajax/getEventsInitiativeList_ajax",
					data       :  {action:'pagination',page:page,year:year,month:month,'for':'1'},
					beforesend: loading(), 				
					cache: true,			
					success: function(data){
					unloading();
						if(data.news_cont.length>0){	
							$(".newscontent").append(data.news_cont);
							$("#newsoptionids").val(data.newsid);		
							$("#newspage").val(page+1);	
							$("#newsshow_more").css('display','inline-block');
						}	
						  
						   var bb = data.maincount / <?php echo $getpagecount;?>;
			 
			 		 var bb = data.maincount / <?php echo $getpagecount;?>;
			 			if(page>=bb.toFixed()){
						//if(data.oppcnt<<?php echo $getpagecount;?>){					
						//if(page>=<?php echo round(count($newsListcount) /  $getpagecount) ;?>){	 		
							$("#newsshow_more").css('display','none');		
						}
					},
					error:function(msg) {
						 unloading();
					}
				});
	}
	   	$(document).ready(function(){
		 $('#newspage').val(2);
	});
    
	</script>


