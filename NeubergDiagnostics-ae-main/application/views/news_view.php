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
                        News Events
                    </div>
                    <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li>News Events</li>
                        </ul>
                    </div>
                </div>
            </div>
			<!--About Menu-->
			  <?php include('includes/mediatab.php'); ?>
			<!--Anbout Menu -->
        </div>
    </section>
  
  <div class="packages_filters filter_media">
            <div class="container">
                <div class="filter_wrapper clearfix">
                    <div class="filter_title">
                        <span class="title">Filter By: </span>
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
                        </div>
                    </div>
                    <div class="filter_clear" >
                        <span class="title"  onclick="clear_filter()">Clear Filters</span>
                    </div>
                </div>
            </div>
        </div>

	<div class="new-news-event">
		<div class="container">
			<div class="col-sm-12 news-list">
				<div class="row">
					<div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
						<div class="news-date text-center">
							<span class="news-number">29</span>
							<div class="news-month">Mar-19</div>
						</div>
					</div>
					<div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
						<div class="news-content">
							<h3>Anand Diagnostic Laboratory</h3>
							<p>Anand Diagnostic Laboratory - A Neuberg Associate, one of India's oldest and leading, stand-alone diagnostic services company organised a medical camp as part of its CSR. The camp was inaugurated by Sreenath Upadhya (Executive Trustee) in the presence of Dr. V. S. Aithal...(Nephrologist) (Morriston Hospital, Swansea, UK).</p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 news-list">
				<div class="row">
					<div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
						<div class="news-date text-center">
							<span class="news-number">27</span>
							<div class="news-month">Feb-19</div>
						</div>
					</div>
					<div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
						<div class="news-content">
							<h3>Centre Visit</h3>
							<p>Hon. Speaker Sh. Pocharam Srinivas Reddy and Secy.Gen of TRS, Sh. Keshava Rao Visited our Neuberg Lab to see the facilities while they were in Maxivision Eye Hospital, our sister concern. Speaker was very impressed with our facilities.</p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 news-list">
				<div class="row">
					<div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
						<div class="news-date text-center">
							<span class="news-number">22</span>
							<div class="news-month">Feb-19</div>
						</div>
					</div>
					<div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
						<div class="news-content">
							<h3>Evidence driven practice of Newborn Screening</h3>
							<p>Neuberg Anand is hosting a CME on February 22, 2019 on "Evidence driven practice of Newborn Screening". Speakers 1. Dr. Karthik Nagesh, Sr. Consultant, Pediatrics & Child care, Manipal Hospital, Bengaluru, India 2. Dr. Ralph Fingerhut, Director, Swiss Newborn Screening Labortaory,
							University Children's hospital, Zurich, Switzerland. Location: The Chancery Pavilion, Bangalore.</p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 news-list">
				<div class="row">
					<div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
						<div class="news-date text-center">
							<span class="news-number">15</span>
							<div class="news-month">Sep-18</div>
						</div>
					</div>
					<div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
						<div class="news-content">
							<h3>Pathfinders 2017</h3>
							<p>They came. They spoke. They inspired. Yes, Pathfinders 2017 brought together the finest medical professionals, researchers and healthcare providers on a common platform that turned out to be o fantastic springboard of ideas that impacted the future of medicine.
                            Around 600 delegates of the medical fraternity from across 10 countries participated in the event. The event was on amalgamation of ideas, inspirations and innovations. Besides the medical fraternity, several Pharma companies and healthcare majors showcased their technologies, breakthroughs and new inventions.Riding on the stupendous success of Pathfinders 2017, comes this year's edition with a focus on bringing together the finest talents, technologies and trends.</p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 news-list">
				<div class="row">
					<div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
						<div class="news-date text-center">
							<span class="news-number">15</span>
							<div class="news-month">Sep-18</div>
						</div>
					</div>
					<div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
						<div class="news-content">
							<h3>Pathfinders 2018</h3>
							<p>We are proud to bring you Pathfinders 2018 - A confluence of the best minds, state-of-the-art diagnostics, and technologies. The future of medicine is here. 
							  Pathfinders 2018 is scheduled on the 15th and 16th of September in Chennai. We have planned a series of workshops...
							 and conferences across 6 specialties like Oncology, Reproductive Medicine, Nephrology, Neurology, Infectious Diseases and Endocrinology & Diabetic core. The theme of the event is Genomics and how it paves the way for precision medicine.
							The conference was attended by more 500 delegates from the medical fraternity</p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 news-list">
				<div class="row">
					<div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
						<div class="news-date text-center">
							<span class="news-number">30</span>
							<div class="news-month">Jun-18</div>
						</div>
					</div>
					<div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
						<div class="news-content">
							<h3>IONA 2018</h3>
							<p>The leading and trusted non-invasive prenatal screening test using the latest advances in DNA technology. Enhancing existing prenatal screening pathways for pregnant women with fast, reliable results and reducing the need for invasive tests and the associated stress and anxiety.</p>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12 news-list">
				<div class="row">
					<div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
						<div class="news-date text-center">
							<span class="news-number">07</span>
							<div class="news-month">Apr-18</div>
						</div>
					</div>
					<div class="col-lg-11 col-md-11 col-sm-11 col-xs-12">
						<div class="news-content">
							<h3>Cahocon 2018</h3>
							<p>Over 600 healthcare experts to attend international conference CAHOCON 2018 in Chennai on April 7-8.</p>
						</div>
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
			url: "<?php echo BASE_URL; ?>ajax/getNewsInitiativeList_ajax",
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
					url: "<?php echo BASE_URL; ?>ajax/getNewsInitiativeList_ajax",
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
