



 
  
  

<div class="session_out location-modal" id="session_out">
  <div class="container">
		<!--<button class="btn btn-info btn-lg" style="visibility:hidden" data-target="#myModal" data-toggle="modal" type="button"></button> --> 
		<div class="modal fade" id="myModal" data-backdrop="static" data-keyboard="false">
			<div class="modal-dialog">
				 
				<div class="modal-content">
				
				<div class="close_btn">
				<button type="button" class="close" data-backdrop="static" data-keyboard="false" data-dismiss="myModal" aria-hidden="false" > &times; </button>
				</div>
				
					<div class="modal-header">
						<h5 class="modal-title text-pink">Choose Location</h5>
					</div>
					<div class="modal-body">
                    
            
              <div class="form-group">
                <input type="hidden" name="selectcountry" id="selectcountry" value="<?php echo COUNTRYCODE; ?>" />
						<select class="session_out_location select2" id="session_out_location" name="selectloaction"> 
                        <option value="">Select City</option>
                        
                        <?php if($getCity) { 
			foreach($getCity as $city){
			?>
            <option value="<?php echo $city['ciid']; ?>"><?php echo $city['cityname']?> </option>
            
            <?php } }?>
               
            </select>
             </div>
					</div>
					
				</div>
			</div>
		</div>
	</div>
</div>








    <script src="<?php echo BASE_URL; ?>static/assets/js/jquery.min.js"></script>
	<script src="<?php echo BASE_URL; ?>static/assets/js/bootstrap.min.js"></script>
    <script src="<?php echo BASE_URL; ?>static/assets/js/owl.carousel.min.js"></script>
    <script src="<?php echo BASE_URL; ?>static/assets/js/select2.min.js"></script>
    <script src="<?php echo BASE_URL; ?>static/assets/js/jquery.mCustomScrollbar.min.js"></script>
    <!--<script src="<?php echo BASE_URL; ?>static/assets/js/jquery.mousewheel.min.js"></script>-->
    <script src="<?php echo BASE_URL; ?>static/assets/js/anime.min.js"></script>
    <!--map section -->
    <script type='text/javascript' src="<?php echo BASE_URL; ?>static/assets/js/moment.js"></script>
	<script type="text/javascript" src="<?php echo BASE_URL; ?>static/assets/js/sweetalert.min.js"></script>
	<!--custom js for material datetime picker -->

    <!--custom js for material datetime picker -->
<?php // if($menu_disp == "mycart"){ echo $menu_disp; ?>
	
	 <script type='text/javascript' src="<?php echo BASE_URL; ?>static/assets/date-picker/material-datetime-picker.js"></script>
<!--<script type='text/javascript' src="<?php echo BASE_URL; ?>static/assets/bootstarp-datepicker/bootstrap-material-datetimepicker.min.js"></script> -->
   <script type='text/javascript' src="<?php echo BASE_URL; ?>static/assets/date-picker/materialize.js"></script>
	<?php //} ?>
    

<script type="text/javascript" src="<?php echo BASE_URL; ?>static/assets/js/autocomplete/jquery.autocomplete.min.js"></script>
<script type='text/javascript' src="<?php echo BASE_URL; ?>static/assets/js/require.js"></script>
 <script type='text/javascript' src="<?php echo BASE_URL; ?>static/assets/multiple-select/multiple-select.js"></script>
 	
  <script src="<?php echo BASE_URL; ?>static/assets/js/main.js"></script>
  <?php include('scripts.php'); ?>


  <!-- validation -->
<script type="text/javascript" src="<?php echo BASE_URL; ?>static/assets/js/jquery.validate.js"></script>
<script type="text/javascript" src="<?php echo BASE_URL; ?>static/assets/js/additional-methods.js"></script>
 <script src="<?php echo BASE_URL; ?>static/assets/js/jquery.fancybox.min.js"></script>
 <script src="<?php echo BASE_URL; ?>static/assets/js/jquery-migrate-1.0.0.js"></script>

 
 



  <script type="text/javascript">
  	
$('#myModal').modal({
    backdrop: 'static',
    keyboard: false
})
  
		$(".search-trig").click(function(){
			if($(".navbar-collapse ").hasClass("in")){
				//alert("ys");
				$(".navbar-collapse .in").slideUp();
				$(".navbar-collapse").removeClass("in");
				$(".navbar-toggle").addClass("collapsed");
			}
	 		$("header").toggleClass("show-search");
			$(".searchbox").focus();

		});
	

  function loading() {
	
	
	document.getElementById("load").style.display = 'block';
}
function unloading() {
	document.getElementById("load").style.display = 'none';
	
}


$(function(){

	$("#selectloaction").change(function(){
		
var filter_pagename=$("#filter_pagename").val();

		var selectloaction=$("#selectloaction").val();

		$.ajax({
					method     : 'POST',
					dataType   : 'json',
					url: "<?php echo BASE_URL; ?>ajax/getHeaderLocation",

					data:  {action:'header_loaction',selectloaction:selectloaction},

					beforesend: loading(),
					cache: true,
					success: function(data){
						
						if(data.rslt=='1'){
						swal("Warning!", 'Changed Location will remove cart items', 'warning');
						}
				
						$("#selectloaction").val(selectloaction);
						
						if(filter_pagename!='undefined' && filter_pagename!='' ){
							
							if(filter_pagename=='find_lab'){
								var base_url = "<?php echo BASE_URL; ?>find_lab/<?php echo $_SESSION['city_slug'];?>/";
				
					var cur_url = base_url;
					window.location.href = cur_url;
							}
							
							else if(filter_pagename=='test'){
								var base_url = "<?php echo BASE_URL; ?>test/<?php echo $_SESSION['city_slug'];?>/";
				
					var cur_url = base_url;
					window.location.href = cur_url;
							}
							
							else if(filter_pagename=='packages'){
								var base_url = "<?php echo BASE_URL; ?>packages/<?php echo $_SESSION['city_slug'];?>/";
					
					var cur_url = base_url;
					window.location.href = cur_url;
							}
					
					
							}
							else{
							//	location.reload();
									unloading();
								}
					
					

					},
					error: function(xhr,err){
						alert("readyState: "+xhr.readyState+"\nstatus: "+xhr.status);
						alert("responseText: "+xhr.responseText);
					}
				});

		});


	$("#session_out_location").change(function(){
	
		var filter_pagename=$("#filter_pagename").val();
		var selectloaction=$("#session_out_location").val();


	$.ajax({
					method     : 'POST',
					dataType   : 'json',
					url: "<?php echo BASE_URL; ?>ajax/getHeaderLocation",

					data:  {action:'header_loaction',selectloaction:selectloaction},

					beforesend: loading(),
					cache: true,
					success: function(data){
						if(data.rslt=='1'){
						
							swal({
							title: "Warning!",
							text: "Changed location will remove cart items",
							type: "warning",
							showCancelButton: false,
							confirmButtonColor: "#66A342",
							confirmButtonText: "Ok",
							closeOnConfirm: true
						},
						function () {
					
						if(filter_pagename!='undefined' && filter_pagename!='' ){
							if(filter_pagename=='find_lab'){
								var base_url = "<?php echo BASE_URL; ?>find_lab/";
					var cur_url = base_url + data.city_slug;
				
					window.location.href = cur_url;
							}
							
							else if(filter_pagename=='test'){
								var base_url = "<?php echo BASE_URL; ?>test/";
					var cur_url = base_url + data.city_slug;
					window.location.href = cur_url;
							}
							
							else if(filter_pagename=='packages'){
								var base_url = "<?php echo BASE_URL; ?>packages/";
					var cur_url = base_url + data.city_slug;
					window.location.href = cur_url;
							}
							else{
								location.reload();
									unloading();
								}
					
					
							}
							else{
								location.reload();
									unloading();
								}
						});
						}
						else{
				
						$("#selectloaction").val(selectloaction);
						if(filter_pagename!='undefined' && filter_pagename!='' ){
							if(filter_pagename=='find_lab'){
								var base_url = "<?php echo BASE_URL; ?>find_lab/";
					var cur_url = base_url + data.city_slug;
				
					window.location.href = cur_url;
							}
							
							else if(filter_pagename=='test'){
								var base_url = "<?php echo BASE_URL; ?>test/";
					var cur_url = base_url + data.city_slug;
					window.location.href = cur_url;
							}
							
							else if(filter_pagename=='packages'){
								var base_url = "<?php echo BASE_URL; ?>packages/";
					var cur_url = base_url + data.city_slug;
					window.location.href = cur_url;
							}
							else{
								location.reload();
									unloading();
								}
					
					
							}
							else{
								location.reload();
									unloading();
								}
					unloading();
						}

					},
					error: function(xhr,err){
						alert("readyState: "+xhr.readyState+"\nstatus: "+xhr.status);
						alert("responseText: "+xhr.responseText);
					}
				});
		

		});



			$(".chose_location").change(function(){


			var area=$('input:radio[name=area]:checked').val();

		$.ajax({
					method     : 'POST',
					dataType   : 'json',
					url: "<?php echo BASE_URL; ?>ajax/getcartArea",

					data       :  {action:'cart_loaction',area:area},

					beforesend: loading(),
					cache: true,
					success: function(data){
					
						  $('#choose_area').html(data.arealist);
						   choose_areatiming();
            $("#prefered_time").html('').select2({placeholder : 'Select Timings'}).val('');

						
					unloading();

					},
          complete: function(){
            						 
					$('input[name=lab]').on('change',function(){
					
              choose_areatiming();	
						});
          },
					error:function(msg) {
						 unloading();
					}
				});



		});
		
	
		function choose_areatiming()
		{
	
			var lab=$('input:radio[name=lab]:checked').val(); 

		$.ajax({
					method     : 'POST',
					dataType   : 'json',
					url: "<?php echo BASE_URL; ?>ajax/getcartLabTiming",

					data       :  {action:'cart_loaction',lab:lab},

					beforesend: loading(),
					cache: true,
					success: function(data){
						  $('#prefered_time').html(data.prefered_time).val('');
						
              $("#prefered_time").select2({placeholder : 'Select Timings'}).val('');

					
					unloading();

					},
					error:function(msg) {
						 unloading();
					}
				});
        $("#prefered_time").change(function(){
            if($(this).val()!='' || $(this).val()!='undefined'){
              $(this).removeClass('error').addClass('valid');
            }
        }); 
}

	
			});

 $('.modal').modal({
      dismissible: true
  });

  $('#session_out_location').on('change',function(){$('.session_out .modal').modal('close')});
  $('#location-click').on('change',function(){$('#location-modal .modal').modal('close')});
  
	$('.panel-collapse').on('shown.bs.collapse', function (e) {
	var $panel = $(this).closest('.panel');
	$('html,body').animate({
		scrollTop: $panel.offset().top - 105 }, 
		700);
});

$(".mobser-trigger").click(function(){
	$('#location-modal .modal').modal('open');
	
});
$("#location-modal .close").click(function(){
	$('#location-modal .modal').modal('close');
});
$("#session_out .close").click(function(){
	$('#session_out .modal').removeClass('triggered');
	$('#session_out .modal').modal('close');
});




function clear_filter(){
				location.reload();
};

$(".content-close").click(function(){
	$(".aboutcontent-wraper").removeClass("show");
});

$(".content-open").click(function(){
	//console.log("content-open");
	$(".aboutcontent-wraper").removeClass("show");
	$(this).parent(".aboutcontent-wraper").toggleClass("show");
});


		
		
<?php


if(!isset($_SESSION['location'])) { 
  

	  ?>			
$('.session_out .modal').modal('open');

<?php } ?>


</script>

<script type="text/javascript">
    	
            
            
            
      $(document).ready(function() {
		  <?php
			if(isset($_SESSION['location'])&& $_SESSION['location']!=''){?>
			   $('body').removeClass('nolocation').addClass('location');

  <?php } else {?>
    $('body').removeClass('location').addClass('nolocation');
  <?php } ?>
});      



$('#searchsubmit').on('click', function () {
	
    if ($('#searcform').valid()) {
		
		
		document.getElementById("searcform").submit(); 
		}
		
			});



   


$(".backtop").click(function() {
     $("html, body").animate({ scrollTop: 0 }, "slow");
     return false;
  });
  
  
  $("#stickytrigger").click(function(){
	  $(".sticky-functions").toggleClass("stickyopen");
	  $(".sticky-functions").toggleClass("hidesticky");
  });
  
  $(".menuhover").hover(function(){
	  $(".menuhover").removeClass("active");
	  $(this).addClass("active");
	
	  var imgsrc = $(".menuhover.active").attr("data-img");
	 $("#menuimage").attr("src", imgsrc);
		
	
	  
  });
  
  
  

</script>
</body>
</html>
