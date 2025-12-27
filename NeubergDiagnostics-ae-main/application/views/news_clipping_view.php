<?php include('includes/top.php'); ?>

<body class="innerPage page_featuredStories">
    <?php include('includes/header.php'); ?>
    <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <img src="<?php echo BASE_URL; ?>static/assets/images/banner/newsclip.jpg" class="img-responsive" alt="Neuberg Diagnostics">

            </div>
            <div class="pagetitle-wraper text-white text-center">
                <div class="container">
                    <div class="pagetitle">
                        News Clipping
                    </div>
                    <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li>News Clipping</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
   <!--About Menu-->
  <?php include('includes/mediatab.php'); ?>
  <!--Anbout Menu -->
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
                    <input type="hidden"  name="storypage" id="storypage" value="2" />
     	<input type="hidden"  name="newsoptionids" id="newsoptionids" value="" />
                        </div>
                    </div>
                    <div class="filter_clear">
                        <span class="title" onClick="clear_filter()">Clear Filters</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="stories_lists clippings">
            <div class="content_container">
                <div class="container">
                    <div class="stories_list_wrapper clearfix">
                    
                    <span id="storynews">
		<div class="col-xs-12 no-padding">
         <?php if(count($storylistcount) > 0){
			 foreach($storylist as $storyval){?>
             
             <div class="stories_card">
             <?php if($storyval['imagename'] != ''){?>
                            <a data-fancybox="gallery" data-fancybox-group="button-34" rel="news-gallery" 
							href="<?php echo img_base_url; ?>press/<?php echo $storyval['imagename'];?>"> <?php }?>
                                <div class="card_wrapper">
                                    <div class="stories_thumb">
                                        <img src="<?php echo img_base_url; ?>press/<?php echo $storyval['imagename'];?>" alt=""
                                        />
                                    </div>
                                </div>
                                <div class="stories_date">
                                    <span class="post_date"> <?php // echo date('d/m/Y',strtotime($storyval['pressdate']));
                                    $changed_date= date('d',strtotime($storyval['pressdate'])).'<span> '.date('M',strtotime($storyval['pressdate'])).'
							'. date('Y',strtotime($storyval['pressdate']));
							echo $changed_date;
                                    ?></span>
                                </div>
                                <div class="card_title">
                                    <span class="title stories_title"><?php echo $storyval['presstitle'];?> </span>
                                </div>
                           	<?php if($storyval['imagename'] != ''){?></a>	<?php }?>
                        </div>
                        
			
            <?php
			 }?>
             
                <div class="storycontent"></div>
                <?php
				
			 }else{ echo "<div class='nodatafound-dark'><h4>No Record Found !!!</h4></div>"; }?>
             
           <?php  // echo count($storylistcount) ;
			  // echo $getpagecount ;
			 //  exit; ?>
			   
               <?php 
			   if($storylist != '' && (count($storylistcount) >  $getpagecount)){?>
		
		<div class="col-md-12 col-sm-12 col-xs-12 nopad action-btn text-center" id="storyshow_more"> 
				<a href="javascript:void(0)"  onClick="return loadmore_news()"  class="common-btn"> 
				<i class="fa fa-angle-right"></i> <span>load more</span> </a> 
		</div>
        <?php }?>
		 </div>
         </span>
                                            
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
    <?php include('includes/footer.php'); ?>
    
    
	
   
 


<script type="text/javascript">
		$(document).ready(function(){
			$("#year-dropdown").dropdown();
			$("#month-dropdown").dropdown();
		//	ChangeyearNews('<?php echo date('Y');?>','<?php echo date('m');?>');
		});	
		
		function ChangeyearNews(year,month){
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
			url: "<?php echo BASE_URL; ?>ajax/getpressreleaseList_ajax",
			data       : "year="+year+'&month='+month+'&action=filter&page='+page,
			beforeSend: function() { loading()},			
			cache: false,			
			success: function(data){ 
				
				unloading();		
				$(".storycontent").html('');		
				if(data.story_cont.length>0){
				
				   $("#storynews").html(data.story_cont);
				   $("#newsoptionids").val('');		
				   $("#storypage").val(2);	
				   $("#storyshow_more").css('display','inline-block');
				}	
				
			
				
					  if(page>=<?php echo ceil(count($storylistcount) /  $getpagecount) ;?>){
			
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
					url: "<?php echo BASE_URL; ?>ajax/getpressreleaseList_ajax",
					data       :  {action:'pagination',page:page,year:year,month:month},
					beforeSend: function() { loading()},	 				
					cache: true,			
					success: function(data){
					unloading();
						if(data.story_cont.length>0){	
							$(".storycontent").append(data.story_cont);
							$("#newsoptionids").val(data.storyid);		
							$("#storypage").val(page+1);	
							$("#storyshow_more").css('display','inline-block');
						}	
						  if(page>=<?php echo ceil(count($storylistcount) /  $getpagecount) ;?>){
						//if(data.oppcnt<<?php echo $getpagecount;?>){					
							$("#storyshow_more").css('display','none');		
						}
					},
					error:function(msg) {
						 unloading();
					}
				});
	}
	</script>
