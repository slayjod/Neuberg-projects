<?php include('includes/top.php'); ?>

<body class="page innerPage page-packages">

<?php include('includes/header.php'); ?>

   <section class="banner-section packages_banner">
        <div class="banner-wraper">
            <div class="slider-single">
              <!--   <img src="<?php echo BASE_URL; ?>static/assets/images/banner/login.jpg" class="img-responsive" alt="Neuberg Diagnostics">  -->
            </div>
            <div class="pagetitle-wraper text-white">
                <div class="container clearfix">
                    <div class="text-dark pagetitle">
                        <i class="fa fa-angle-left"></i>
                        <span>Health Packages <?php echo $_SESSION['menu_disp']; ?>
							<div class="pagedesc">
							Discover and select from a diverse range of healthcare packages that suit your unique needs based on your doctor’s prescription and request.
							</div>
						</span>
						
                    </div>
					
                    <div class="homesearch-inner">
                       <?php //include('includes/search_form.php'); ?>
              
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
    
 <?php /*?>   <?php if(empty($getCategoryProductsForListing)){
			?>
            <script>
            swal("There is no package for the location!");
            </script>
			<?php
		//	header( "refresh:10;url='".$this->redirect('main')."'" );
		//  $this->redirect('main');
		  }
		   ?><?php */?>

    <div class="packages_content">
        <div class="packages_filters">
            <div class="container">
             <div class="filter_wrapper clearfix">
                    <div class="filter_title">
                        <span class="title">Search By:</span>
                    </div>
                     <!--<div class="filters_container">
             <input type="hidden" name="filter_location" value="<?php echo base64_encode($_SESSION['location']);?>" id="filter_location">
               <div class="filter filter_department">
                         <input type="text" class="form-control  jsrequired" name="filter_search" id="filter_search" placeholder="Package Title / About" onChange="chnage_products()">
                        </div>
                        </div>-->
						<div class="filter filter_department  page-search">
                         <input type="text" class="form-control  jsrequired" name="filter_search" id="filter_search" placeholder="Package Title / About" onChange="chnage_products()">
                        </div>
            </div>
        </div>
        </div>
        <div class="packages_cotent_container">
            <div class="row custom">
                <div class="container"> 
                        <p class="packages_results">Packages (<span class="results_count">58</span> Result(s) found)</p>
                    <div class="content_pane">
                        <div class="packages_list">
                            <div class="list_wrapper">
                            
                                   
                            <div class="productslist-inner">
                            <input type="hidden" name="filter_pagename" value="packages" id="filter_pagename" >
                <input type="hidden"  name="productpage" id="productpage" value="1" />
          <input type="hidden"  name="filter_location" id="filter_location" value="<?php echo $_SESSION['location'];?>" />
              
                <div class="productcontent"></div>
              </div>
              
              
               <?php 
  				  if($getCategoryProductsForListing != '' && (count($getproductscount) >  $getpagecount) && count($getCategoryProductsForListing) > 0){?>
                  
              <div id="productshow_more">
           <!--   <p class="btns btns-load text-uppercase">Load More</p>-->
                <div class="col-md-12 col-sm-12 col-xs-12 nopad action-btn text-center"> 
				<a href="javascript:void(0)"  onClick="return loadmore_products()"  class="common-btn"> <i class="fa fa-angle-right"></i> <span>load more</span> </a> </div>
              </div>
              <?php }?>  
                            
                            
                            
                               
                            </div>
                            <!--<div class="paginations packages_paginations">
                                <div class="pagination_wrapper clearfix">
                                    <div class="custom_breadcrumb pull-left">
                                        <span class="link home">Home</span>
                                        <span class="link page">Health Packages</span>
                                    </div>
                                    <div class="pagination_container pull-right">
                                        <ul class="paginations_list">
                                            <li class="list_content prev">prev</li>
                                            <li class="list_content">1</li>
                                            <li class="list_content">2</li>
                                            <li class="list_content">3</li>
                                            <li class="list_content active">4</li>
                                            <li class="list_content">5</li>
                                            <li class="list_content">6</li>
                                            <li class="list_content">7</li>
                                            <li class="list_content hidden">8</li>
                                            <li class="list_content next">next</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>-->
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
			var filter_search=$("#filter_search").val();
	
			$.ajax({
					method     : 'POST',	
					dataType   : 'json',					
					url: "<?php echo BASE_URL; ?>ajax/getPackages",
			
					data       :  {action:'pagination',page:page,filter_location:filter_location,filter_search:filter_search},
				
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
			 		//	if(page>=bb.toFixed()){ 
					if(page>=bb){ 
						 
							$("#productshow_more").css('display','none');		
						}
						
						//Redirect To 
						if(data.maincount == 'No'){
							
							swal({
								title: "Alert",
								text: "There is no package available for the selected location!",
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
					complete : function(){
						    $('.packages_card').each(function () {
        var _this = $(this);
        _this.find('.card_title').css({
            "background-image": "url('" + _this.data('cardimg') + "')"
        });
    });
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
			var filter_search=$("#filter_search").val();
		
		
		
	 	
	 	
		$.ajax({
				method     : 'POST',	
					dataType   : 'json',					
					url: "<?php echo BASE_URL; ?>ajax/getPackages",
			
					data       :  {action:'pagination',page:page,filter_location:filter_location,filter_search:filter_search},
				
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
			 		//	if(page>=bb.toFixed()){ 
						if(page>=bb){  
							$("#productshow_more").css('display','none');		
						}
						
					},
					complete : function(){
						    $('.packages_card').each(function () {
        var _this = $(this);
        _this.find('.card_title').css({
            "background-image": "url('" + _this.data('cardimg') + "')"
        });
    });
						},
					error:function(msg) {
						 unloading();
					}
				});
	};
    
	
	
	
	
		
    </script>