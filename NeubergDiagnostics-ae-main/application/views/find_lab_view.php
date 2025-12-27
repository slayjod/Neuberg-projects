<?php include('includes/top.php'); ?>

<body class="page innerPage page-find_lab">

    <?php include('includes/header.php'); ?>

    <section class="banner-section packages_banner">
        <div class="banner-wraper">
            <div class="slider-single">
                <!-- <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <div class="text-dark pagetitle">
                        <i class="fa fa-angle-left"></i>
                        <span>Find a Lab
                            <?php echo $_SESSION['menu_disp']; ?>
							<div class="pagedesc">We are available across select locations. Find a Neuberg Lab closest to you to access the best of diagnostic services.</div>
                        </span>
                    </div>
                    <div class="homesearch-inner">
                    <?php /*?> <?php include('includes/search_form.php'); ?><?php */?>
                    
                       <?php if($getLocationImage['location_logo']!=''){ ?>
                                         <span class="brandicon">             
                                    <img src="<?php echo BASE_URL; ?>uploads/locationlogo/large/<?php echo $getLocationImage['location_logo'];?>" alt="" />
                                    	   </span>
											  <?php	} ?>
                       
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- <section class="navigation-section b-b-1">
        <div class="container">
            <ul class="list-inline">
                <li class="active">
                    <a href="login.html">Login</a>
                </li>
                <li>
                    <a href="register.html">Register</a>
                </li>
            </ul>
        </div>
    </section> -->

    <div class="packages_content find_lab">
        <div class="packages_filters">
            <div class="container">
                <div class="filter_wrapper clearfix">
                    <div class="filter_title">
                        <span class="title">Filter By:</span>
                    </div>
                    <div class="filters_container">
                      <input type="hidden" name="filter_pagename" value="find_lab" id="filter_pagename" >
                         <input type="hidden" name="filter_location" value="<?php echo base64_encode($_SESSION['location']);?>" id="filter_location">
                       <?php /*?> <div class="filter filter_location">
                            <select class="select2 locations" name="filter_location" id="filter_location" onChange="chnage_products()">
                                <?php if($getLocations) { 
			foreach($getLocations as $locations){
			?>
            <option <?php if(isset($_SESSION['location'])&&$_SESSION['location']==$locations['ciid']) echo 'selected' ?> value="<?php echo base64_encode($locations['ciid']) ?>"><?php echo $locations['cityname']?> </option>
            
            <?php } 
			}?>
                            </select>
                        </div><?php */?>
                        
                               
                          
              <?php /*?>            <div class="filter filter_specialty">
                            <select class="select2 condition" name="filter_specialty" id="filter_specialty" onChange="chnage_products()">
                                <option value="" selected>By Specialty</option>
                                <?php 
						
								foreach($getSpecialty as $specialty){?>
                                <option value="<?php echo $specialty['spcid'];?>"><?php echo $specialty['specialty'];?></option>
                                <?php } ?>
                                
                          
                            </select>
                        </div><?php */?>
                        
                        
                   <?php /*?>      <div class="filter filter_department">
                            <select class="select2 condition" name="filter_department" id="filter_department" onChange="chnage_products()">
                                <option value="" selected>By Department</option>
                                <?php 
						
								foreach($getDepartment as $department){?>
                                <option value="<?php echo $department['depid'];?>"><?php echo $department['department'];?></option>
                                <?php } ?>
                                
                          
                            </select>
                        </div>
                        <?php */?>
                        
                         <div class="filter filter_department">
                            <select class="select2 condition" name="filter_area" id="filter_area" onChange="chnage_products()">
                                <option value="" selected>By Area</option>
                                
                                <?php 
						
								foreach($getArea as $area){?>
                                <option value="<?php echo base64_encode($area['apid']);?>" <?php if($getareaSelected['apid']!='' && $getareaSelected['apid']==$area['apid']){ echo 'Selected';}?> ><?php echo $area['areaname'];?></option>
                                <?php } ?>
                                
                          
                            </select>
                        </div>
						<span class="filter_clear">
								<span class="title" onClick="clear_filter()">Clear Filters</span>
						</span>
                        
                        <!--<div class="filter filter_department">
                         <input type="text" class="form-control  jsrequired" name="filter_search" id="filter_search" placeholder="Search by Lab Title / Nearby" onChange="chnage_products()">
                        </div>-->
                        
                        
                     <!--   <div class="filter filter_condition">
                            <select class="select2 condition" name="filter_condition" id="filter_condition">
                                <option value="" selected>By Location</option>
                                <option value="chennai">condition</option>
                                <option value="bangalore">condition</option>
                                <option value="delhi">condition</option>
                                <option value="mumbai">condition</option>
                            </select>
                        </div>-->
                    </div>
					<div class="filter filter_department pull-right page-search">
                         <input type="text" class="form-control  jsrequired" name="filter_search" id="filter_search" placeholder="Search by Lab Title / Nearby" onChange="chnage_products(1)">
                        </div>
                   <!-- <div class="filter_clear pull-right">
                        <span class="title">Clear Filters</span>
                    </div>-->
                </div>
            </div>
        </div>
        <div class="packages_cotent_container">
            <div class="row custom">
                <div class="container">
                    <p class="packages_results">Labs  (<span class="results_count">0</span> Result(s) found)</p>
                    <div class="content_pane">
                        <div class="packages_list">
                            <div class="list_wrapper clearfix">
                            
                            <div class="productslist-inner">
                <input type="hidden"  name="productpage" id="productpage" value="1" />
          <input type="hidden"  name="filter_location" id="filter_location" value="<?php echo $_SESSION['location'];?>" />
              
                <div class="productcontent"></div>
              </div>
              
              
               <?php 
			   
			/*   echo '$getCategoryProductsForListing'.$getCategoryProductsForListing;
			    echo '$getproductscount'.count($getproductscount);
				 echo '$getpagecount'.$getpagecount;
			  echo '$getCategoryProductsForListing'.count($getCategoryProductsForListing);*/
  				  if($getCategoryProductsForListing != '' && (count($getproductscount) >  $getpagecount) && count($getCategoryProductsForListing) > 0){
					  ?>
                  
        
               <div id="productshow_more">

                <div class="col-md-12 col-sm-12 col-xs-12 nopad action-btn text-center"> <a href="javascript:void(0)"  onClick="return loadmore_products()"  class="common-btn"> <i class="fa fa-angle-right"></i> <span>load more</span> </a> </div>
              </div>
              <?php }?>  
                            
                            
                                                                                                                                                                                                                              
                            </div>
                            
                        </div>
                    </div>
                    <div class="right_pane">
                     <?php include('includes/right_sidebar.php'); ?>
	
                     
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
		var filter_specialty=$("#filter_specialty").val();
		var filter_department=$("#filter_department").val();
			var filter_area=$("#filter_area").val();
			var filter_search=$("#filter_search").val();
		
	
			$.ajax({
					method     : 'POST',	
					dataType   : 'json',					
					url: "<?php echo BASE_URL; ?>ajax/getLabs",
			
					data       :  {action:'pagination',page:page,filter_location:filter_location,filter_specialty:filter_specialty,filter_department:filter_department,filter_area:filter_area,filter_search:filter_search},
				
					beforesend: loading(), 				
					cache: true,			
					success: function(data){
					unloading();
						if(data.product_cont.length>0){	
							$(".productcontent").append(data.product_cont);
							$(".results_count").html(data.maincount);
							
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
			 // 			if(page>=bb.toFixed()){  // here no fixed
						
					if(page>=bb){ 
						 
							$("#productshow_more").css('display','none');		
						}
						
						//Redirect To 
						if(data.maincount == 'No'){
							
							swal({
								title: "Alert",
								text: "There is no lab available for the selected location!",
								type: "info",
								showCancelButton: false,
								confirmButtonColor: "#66A342",
								confirmButtonText: "Ok",
								closeOnConfirm: true
							},
							function () {
								var base_url = "<?php echo BASE_URL; ?>";
					//var cur_url = base_url + "profile";
					var cur_url = base_url;
					window.location.href = cur_url;
							});
						}
							
							//Redirect To 
						
					},
					error:function(msg) {
						 unloading();
					}
				});
	};
	
	
		function chnage_products(n){
	//	var page=parseInt($("#productpage").val());	
	var page=1;	
		var filter_location=$("#filter_location").val();
		var filter_specialty=$("#filter_specialty").val();
		var filter_department=$("#filter_department").val();
		var filter_area=$("#filter_area").val();
		var filter_search=$("#filter_search").val();
		
		
		
		
	 	
	 	
		$.ajax({
				method     : 'POST',	
					dataType   : 'json',					
					url: "<?php echo BASE_URL; ?>ajax/getLabs",
			
					data       :  {action:'pagination',page:page,filter_location:filter_location,filter_specialty:filter_specialty,filter_department:filter_department,filter_area:filter_area,filter_search:filter_search},
				
					beforesend: loading(), 				
					cache: true,			
					success: function(data){
				//	unloading();
						if(data.product_cont.length>0){	
						
						if(data.area_slug!=''&& data.area_slug!='undefined' && n!='1'){
							
							var base_url = "<?php echo BASE_URL; ?>find_lab/<?php echo $_SESSION['city_slug'];?>/";
					//var cur_url = base_url + "profile";
					var cur_url = base_url+data.area_slug;
					window.location.href = cur_url;
							}
							
							else{
									$(".productcontent").html(data.product_cont);
							$(".results_count").html(data.maincount);
								unloading();
								}
								
						
							
							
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
			 	//		if(page>=bb.toFixed()){ 
					if(page>=bb){ 	 
							$("#productshow_more").css('display','none');		
						}
						
					},
					error:function(msg) {
						 unloading();
					}
				});
	};
    
    </script>