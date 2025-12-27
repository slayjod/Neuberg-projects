<?php 
$menudisp = "city";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeCity($db,'');
include_once "includes/pagepermission.php";



include "common/dpselect-functions.php"; 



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
            <div class="col-md-12 ">
			<div id="calendar"></div>
            </div>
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
			
			    $('#createEventModal').modal('show');
				  }
		 });
    });
	function funSubmtCalender(){
	 // $('#submitButton').on('click', function(e){
	//	  alert('asd');
    // We don't want this to act as a link so cancel the link action
   // e.preventDefault();

				if ($('#addCalender').valid()) {
				
				    $("#createEventModal").modal('hide');
					
					
					 var title= $('#title').val();
					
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
					
							

   // doSubmit();
	
	}
	//else{alert('asdasd');}
	
		$('#calendar').fullCalendar('unselect');
	 }
  
  /* function doSubmit(){
    $("#createEventModal").modal('hide');
    console.log($('#apptStartTime').val());
    console.log($('#apptEndTime').val());
    console.log($('#apptAllDay').val());
    alert("form submitted");
        
    $("#calendar").fullCalendar('renderEvent',
        {
            title: $('#patientName').val(),
            start: new Date($('#apptStartTime').val()),
            end: new Date($('#apptEndTime').val()),
            allDay: ($('#apptAllDay').val() == "true"),
        },
        true);
   }*/



		 
</script>	

<div id="calendar"></div>

<div class="modal fade" tabindex="-1" role="dialog" id="createEventModal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Calendar Config</h4>
      </div>
      <div class="modal-body">
      	<div class="col-md-12 nopad">
      
        <form id="addCalender" name="addCalender" role="form" class="form-horizontal" action="#" method="post" >
        
         <div class="form-group">
                  <label class="col-md-3 control-label">Title * </label>
                  <div class="col-md-9">
                    <input type="text" class="form-control" required name="title" id="title" value="<?php echo $res_ed['fname']; ?>" />
                  </div>
                </div>
        
           <div class="form-group">
                  <label class="col-md-3 control-label">Designation *</label>
                  <div class="col-md-9">
                  <div>
                    <?php   echo getSelectBox_Center($db, 'center[]', 'required  ',$res_ed['center'], 'multiple '.$disab,$res_ed['center']);?>
                   
                  </div>
                  </div>
                </div>
        
        <div class="form-group">
                      <label class="col-md-3 control-label">Is Leave ?</label>
                      <div class="col-md-9">
                          <div class="icheck">
							<label>
							  <input type="checkbox" id="chkstatus" name="chkstatus" <?php echo $chk; ?> />
							  <a data-original-title="Check this box to make active. Uncheck for inactive" style="color:#000;cursor:pointer;" data-toggle="tooltip" title=""><img src="images/BlueQuestion.png" style="vertical-align: sub;"></a>
							</label>
						  </div>   
                      </div>
                    </div>
                    
                    
         <div class="form-group">
                      <label class="col-md-3 control-label">Booking Available ?
</label>
                      <div class="col-md-9 p-t-8">
                          <div class="icheck">
							<label>
							  <input type="checkbox" id="chkstatus" name="chkstatus" <?php echo $chk; ?> />
							  <a data-original-title="Check this box to make active. Uncheck for inactive" style="color:#000;cursor:pointer;" data-toggle="tooltip" title=""><img src="images/BlueQuestion.png" style="vertical-align: sub;"></a>
							</label>
						  </div>   
                      </div>
                    </div>
                    
                     <button type="button" class="btn btn-primary" id="submitButton" onClick="javascript:funSubmtCalender();" >Save</button>
                    
         </form>    
         
         </div>       
                    
      </div>
      <div class="modal-footer">
      

      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->


  
