<?php include('includes/top.php'); ?>

<body class="innerPage page_about">
    <?php include('includes/header.php'); ?>
    <section class="banner-section">
        <div class="banner-wraper">
            <div class="slider-single">
                <img src="<?php echo BASE_URL; ?>static/assets/images/banner/careers.jpg" class="img-responsive" alt="Neuberg Diagnostics">

            </div>
            <div class="pagetitle-wraper text-white text-center">
                <div class="container">
                    <div class="pagetitle">
                        Careers
                    </div>
                    <div class="custom-breadcrumb">
                        <ul class="list-inline">
                            <li>
                                <a href="<?php echo BASE_URL; ?>">home</a>
                            </li>
                            <li>/</li>
                            <li>Careers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
  <!--About Menu-->
  <?php //include('includes/abouttab.php'); ?>
  <!--Anbout Menu -->
    <div class="content-container">
        <div class="intro-content">
            <div class="container">
                <div class="col-lg-8 col-lg-offset-2 col-md-10 col-md-offset-1 col-sm-12 col-xs-12 text-center pagedesc-wraper">
		<div class="col-lg-6 col-lg-offset-3 col-md-6 col-md-offset-3 col-sm-12 col-xs-12 black-title text-pink">
				Be part of our Team! 
		</div>
		<div class="col-lg-12 col-md-12  col-sm-12 col-xs-12 common-content">
           <p>Does the thought of being a part of a revolution in diagnostics excite you? Would you like to work alongside a  highly energized, talented team of go-getters and healthcare professionals? If YES, we would love to hear from you.</p>
		  
         </div>
	  </div>
            </div>
        </div>
        <div class="packages_filters filter_jobs">
            <div class="container">
                <div class="filter_wrapper clearfix">
                    <div class="filter_title">
                        <span class="title">Filter By:</span>
                    </div>
                    <div class="filters_container">
                        <div class="filter filter_location">
                        
                            <select class="select2 locations" name="filter_location" id="filter_location" onChange="chnage_products()">
                            <option value="">All</option>
                                <?php 
							//	var_dump($getCarrerLocations);
								if($getCarrerLocations) { 
								  
						//		var_dump($getCarrerLocations);
			foreach($getCarrerLocations as $locations){
			?>
            <option value="<?php echo base64_encode($locations['ciid']) ?>"><?php echo $locations['cityname']?> </option>
            
            <?php } 
			}?>
                            </select>
                            
                            
                        
                        </div>
                        <div class="filter filter_condition">
                        
                        
                              <select class="select2 functions" name="filter_functions" id="filter_functions" onChange="chnage_products()">
                              <option value="">All</option>
                                <?php if($getCarrerFunctions) { 
			foreach($getCarrerFunctions as $functions){
			?>
            <option value="<?php echo base64_encode($functions['JobId']) ?>"><?php echo $functions['JobName']?> </option>
            
            <?php } 
			}?>
                            </select>
                       
                        </div>
                     
                    </div>
                    <div class="filter_clear pull-right">
                        <span class="title" onClick="clear_filter()">Clear Filters</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="job_lists">
            <div class="content_container">
                <div class="container">
                
                
                    <div class="job_list_wrapper clearfix">
                    
                    <div class="productslist-inner">
                <input type="hidden"  name="productpage" id="productpage" value="1" />
          <input type="hidden"  name="filter_location" id="filter_location" value="<?php echo $_SESSION['location'];?>" />
              
                <div class="productcontent"></div>
              </div>
              
              
                   <?php 
  				  if($getCategoryProductsForListing != '' && (count($getproductscount) >  $getpagecount) && count($getCategoryProductsForListing) > 0){?>
                  
              <div id="productshow_more">
           <!--   <p class="btns btns-load text-uppercase">Load More</p>-->
                <div class="col-md-12 col-sm-12 col-xs-12 nopad action-btn text-center"> 
				<a href="javascript:void(0)"  onClick="return loadmore_products()"  class="common-btn"> 
				<i class="fa fa-angle-right"></i> <span>load more</span> </a> 
				</div>
              </div>
              <?php }?>  
                            
              
              
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('includes/footer.php'); ?>
	
    <script type="text/javascript">
    loadmore_products();
	
function loadmore_products(){
		var page=parseInt($("#productpage").val());	
		var filter_location=$("#filter_location").val();
			var filter_functions=$("#filter_functions").val();
			
	
			$.ajax({
					method     : 'POST',	
					dataType   : 'json',					
					url: "<?php echo BASE_URL; ?>ajax/getCareers",
			
					data       :  {action:'pagination',page:page,filter_location:filter_location},
				
					beforesend: loading(), 				
					cache: true,			
					success: function(data){
					unloading();
						if(data.product_cont.length>0){	
							$(".productcontent").append(data.product_cont);
							$(".results_count").html(data.maincount);
							
							
						//	$(".productslist-inner").append(data.product_cont);
							
							
							//$("#productoptionids").val(data.productid);	
							
							$("#productpage").val(page+1);	
						//	alert(data.oppcnt);
							if(data.oppcnt == 0){
								$("#productshow_more").css('display','none');	
								}else{
							$("#productshow_more").css('display','block');
								}
						}	
						  
					 var bb = data.maincount / <?php echo $getpagecount;?>;
			 
			 		 var bb = data.maincount / <?php echo $getpagecount;?>;
			 			if(page>=bb.toFixed()){ 
						 
							$("#productshow_more").css('display','none');		
						}
						
					},
					error:function(msg) {
						 unloading();
					}
				});
	};
	
	
		function chnage_products(){
	//	var page=parseInt($("#productpage").val());	
	var page=1;	
		var filter_location=$("#filter_location").val();
		var filter_functions=$("#filter_functions").val();
		
		
		
	 	
	 	
		$.ajax({
				method     : 'POST',	
					dataType   : 'json',					
					url: "<?php echo BASE_URL; ?>ajax/getCareers",
			
					data       :  {action:'pagination',page:page,filter_location:filter_location,filter_functions:filter_functions},
				
					beforesend: loading(), 				
					cache: true,			
					success: function(data){
					unloading();
						if(data.product_cont.length>0){	
							$(".productcontent").html(data.product_cont);
							$(".results_count").html(data.maincount);
							
						//	$(".productslist-inner").append(data.product_cont);
							
							
							//$("#productoptionids").val(data.productid);	
							
							$("#productpage").val(page+1);	
						//	alert(data.oppcnt);
							if(data.oppcnt == 0){
								$("#productshow_more").css('display','none');	
								}else{
							$("#productshow_more").css('display','block');
								}
						}	
						  
					 var bb = data.maincount / <?php echo $getpagecount;?>;
			 
			 		 var bb = data.maincount / <?php echo $getpagecount;?>;
			 			if(page>=bb.toFixed()){ 
						 
							$("#productshow_more").css('display','none');		
						}
						
					},
					error:function(msg) {
						 unloading();
					}
				});
	};
    
    </script>