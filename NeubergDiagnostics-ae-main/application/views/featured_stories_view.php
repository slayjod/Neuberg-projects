<?php include('includes/top.php'); ?>

<body class="innerPage page_featuredStories">
    <?php include('includes/header.php'); ?>
    <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <img src="<?php echo BASE_URL; ?>static/assets/images/banner/featured-stories.jpg" class="img-responsive" alt="Neuberg Diagnostics">

            </div>
            <div class="pagetitle-wraper text-white text-center">
                <div class="container">
                    <div class="pagetitle">
                    Feature Stories
                    </div>
                    <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li>Feature Stories</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
   <!--media Menu-->
  <?php include('includes/mediatab.php'); ?>
  <!--media Menu -->
    <div class="content-container">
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
                            
                            <input type="hidden"  name="storypage" id="storypage" value="2" />
     	<input type="hidden"  name="newsoptionids" id="newsoptionids" value="" />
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
                        </div>
                    </div>
                    <div class="filter_clear">
                        <span class="title" onClick="clear_filter()">Clear Filters</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="stories_lists">
            <div class="content_container">
                <div class="container">
                    <div class="stories_list_wrapper clearfix">
                    
                      <?php if(count($storylist) > 0){?>
    <span id="storynews">
   
    <?php 
	$i = 0;
	foreach($storylist as $storyval){?>
    
    <div class="stories_card">
                            <a href="<?php echo BASE_URL; ?>stories_details/<?php echo $storyval['storycode'];?>">
                                <div class="card_wrapper">
                                    <div class="stories_date"><span class="post_date">  <?php echo date('d',strtotime($storyval['storydate']));?><span> <?php echo date('M',strtotime($storyval['storydate']));?></span></div>
                                    <div class="card_title">
                                        <span class="title stories_title"><?php echo $storyval['storytitle'];?></span>
                                    </div>
                                    <div class="stories_disp">
                                        <p><?php echo substr(strip_tags($storyval['description']),0,150); if(strlen($storyval['description']) > 150){ echo '...';} ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
    	
		<div class="light-grey-hr"></div>	
       <?php //}
	   $i++;}?> 
       
       </span>
         <div class="storycontent"></div>
        
		
        
		<?php  }
		
		else
		{
		echo "<div class='nodatafound-dark'><h4>No Record Found !!!</h4></div>";
		}
	
		if($storylist != '' && (count($storylistcount) >  $getpagecount)){?>
		
		<div class="col-md-12 col-sm-12 col-xs-12 nopad action-btn text-center" id="storyshow_more"> 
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
			$select2.data('select2').$container.addClass("year-archive")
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
			var page=parseInt($("#storypage").val());
		 
			$.ajax({
			method     : 'POST',
			dataType   : 'json',
			url: "<?php echo BASE_URL; ?>ajax/getFeaturestoriesList_ajax",
			data       : "year="+year+'&month='+month+'&action=filter&page='+page,
			//	beforesend:loading(), 		
			beforeSend: function() { loading()},	
			cache: false,			
			success: function(data){ 
				
				unloading();		
				$(".storycontent").html('');		
				if(data.story_cont.length>0){	
				   $("#storynews").html(data.story_cont);
				   $("#newsoptionids").val('');	
				//   $("#storypage").val(page+1);		
				   $("#storypage").val(2);	
				   $("#storyshow_more").css('display','inline-block');
				}
				var bb = data.maincount / <?php echo $getpagecount;?>;
				//	alert(<?php echo $getpagecount;?>);
				// alert(page);
				 //alert(bb.toFixed());
				
				 
			 	if(page>=bb.toFixed() || data.oppcnt == 0){	 	 			
				//if(page>=<?php echo round(count($storylistcount) /  $getpagecount) ;?>){	 	  
				//if(data.oppcnt<=<?php echo $getpagecount;?>){					
					$("#storyshow_more").css('display','none');		
				}
				   
			},
			error:function(msg) {
				unloading();
			}
		});
	}
		
		function loadmore_news()
	{
			var page=parseInt($("#storypage").val());	
			var year  = $('#year-dropdown').val();	
			var month = $('#month-dropdown').val();
			
			if(year == '') var year = '';
			if(month == '') var month = '';
			
			$.ajax({
					method     : 'POST',	
					dataType   : 'json',					
					url: "<?php echo BASE_URL; ?>ajax/getFeaturestoriesList_ajax",
					data       :  {action:'pagination',page:page,year:year,month:month},
					beforesend: loading(), 				
					cache: true,			
					success: function(data){
					unloading();
						if(data.story_cont.length>0){	
							$(".storycontent").append(data.story_cont);
							$("#newsoptionids").val(data.storyid);		
							$("#storypage").val(page+1);	
							$("#storyshow_more").css('display','inline-block');
						}	
						var bb = data.maincount / <?php echo $getpagecount;?>;
			 			if(page>=bb.toFixed()){	 	  
						//if(page>=<?php echo round(count($storylistcount) /  $getpagecount) ;?>){	 	  
					//	if(data.oppcnt<<?php echo $getpagecount;?>){					
							$("#storyshow_more").css('display','none');		
						}
					},
					error:function(msg) {
						 unloading();
					}
				});
	}
	
   	$(document).ready(function(){
		 $('#storypage').val(2);
	});
    
	
	
	</script>