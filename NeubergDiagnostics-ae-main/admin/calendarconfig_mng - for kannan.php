<?php 
$menudisp = "city";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeCity($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public1_url."error.php");
}
else if(trim($res_modm_prm['ViewPrm'])=="0") {
	header("Location:".admin_public1_url."error.php");
}
//check permission - END

?>  



<div class="page-head">
		<div class="container-fluid">
			<!-- BEGIN PAGE TITLE -->
			<div class="page-title col-md-12">
				<h1>Manage Calendar
				 <span class="btn-group pull-right">
		
			
		</span></h1>
				 
			</div>
			<!-- END PAGE TITLE -->
	
		</div>
	</div>
<!-- Page-Title - START -->

<!-- Page-Title - START -->



 <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
		<div class="panel panel-default">
			<div class="panel-heading">
				<h3 class="panel-title">Calendar List</h3>
			
			</div>
            <br/>
            
			<div id="calendar"></div>
           
	   </div>
	</div>
</div>
</div>

<!-- Main Content - End -->      
          
<?php include "includes/footer.php"; ?>  	


  <!-- page related css and js -->
<link href="assets/plugins/fullcalendar/dist/fullcalendar.css" rel="stylesheet">	

<script src="assets/plugins/moment/moment.js"></script>
<script src="assets/plugins/fullcalendar/dist/fullcalendar.min.js"></script>
<!--<script src="assets/pages/jquery.fullcalendar.js"></script>-->


<script>
 $(document).ready(function() {
		
		$('#calendar').fullCalendar({ 
			header: {
				left: 'prev,next today',
				center: 'title',
				right: 'month'
			},
			weekends: true,
			//defaultDate: '2017-02-04',
			//navLinks: true, // can click day/week names to navigate views
			selectable: true,			
			selectHelper: true,			
			defaultView: 'month',  
            handleWindowResize: true,   
            height: $(window).height() - 200,
			select: function(start, end) {				
			var title = prompt('Title:');
			
				var eventData;
				if (title) {
					//save to db
					$.ajax({
						url: 'ajax_actions.php',
						type: 'POST',
						dataType : 'json',
						data: 'action=save_holiday_setup&e_title='+title+'&e_start_date='+start.format()+'&e_end_date='+end.format(),
						beforeSend: loading(),
						success: function(response) {
							eventData = {
								title: title,
								start: start,
								end: end
							};
							$('#calendar').fullCalendar('renderEvent', eventData, true); // stick? = true								
							
							//location.reload();
							unloading();	
						},
						error: function(response) {
							alert("something missing please try again sometime");
							unloading();
						}
					});
				}
				$('#calendar').fullCalendar('unselect');
				
			},
			editable: true,
			eventLimit: true, // allow "more" link when too many events
			events: function(start, end, timezone, callback) {				
				$.ajax({
					url: 'ajax_actions.php',
					type: 'POST',
					dataType : 'json',
					data: 'action=get_holiday_list&start_date='+start.format()+'&end_date='+end.format(),
					beforeSend: loading(),
					success: function(response) {
						var events = [];
						
						if(!!response.rslt){
							$.map(response.rslt, function( r ) {
								events.push({
									id: r.e_id,
									title: r.e_title,
									start: r.e_startdate,
									end: r.e_enddate
								});								
							});
						}
						callback(events);	
						//alert(response);
						unloading();	
					}
				});
				
				$(".fc-sat").each(function(i,el){
					$(this).css("background-color", "#FFF7F7");
				});
				$(".fc-sun").each(function(i,el){
					$(this).css("background-color", "#FFF7F7");
				});
			},
			eventClick: function(calEvent, jsEvent, view) {
				e_id= calEvent.id;
				//alert(e_id);
				
				swal({
					title: "Are you sure?",
					text: "You will not be able to recover this details!",
					type: "warning",
					showCancelButton: true,
					confirmButtonColor: "#DD6B55",
					confirmButtonText: "Yes, delete it!",
					closeOnConfirm: true
				},
				function () {
					$.ajax({
						url: 'ajax_actions.php',
						type: 'POST',
						dataType : 'json',
						data: 'action=delete_holiday_setup&e_id='+e_id,
						beforeSend: loading(),
						success: function(response) {
							$('#calendar').fullCalendar('removeEvents', calEvent._id);
							unloading();	
						}
					});	
					$('#calendar').fullCalendar('unselect');
				});				
			},
			eventDrop:function(event, delta, revertFunc) {				
				$.ajax({
					url: 'ajax_actions.php',
					type: 'POST',
					dataType : 'json',
					data: 'action=update_holiday_setup_fordrop&e_id='+event.id+'&e_start_date='+event.start.format()+'&e_end_date='+event.end.format(),
					beforeSend: loading(),
					success: function(response) {												
						//location.reload();
						unloading();	
					},
					error: function(response) {
						alert("something missing please try again sometime");
						unloading();
					}
				});		
				
			}
		});	

		
		$(".fc-sat").each(function(i,el){
			$(this).css("background-color", "#FFF7F7");
		});
		$(".fc-sun").each(function(i,el){
			$(this).css("background-color", "#FFF7F7");
		});

		
	});   
</script>	
