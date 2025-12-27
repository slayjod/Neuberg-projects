</div>
</div>                <!-- Footer -->
</div>

	<footer>
	<div class="col-md-6 col-sm-6 col-xs-6">

	</div>
	<div class="col-md-6 col-sm-6 col-xs-6 powered-container">
	<div  style="float:right">	<?php echo date('Y'); ?> &copy;  Neuberg Diagnostics </div>
    </div>
    </footer>
	<div class="scroll-to-top">
		<i class="icon-arrow-up"></i>
	</div>

<!-- END FOOTER -->
<!-- BEGIN JAVASCRIPTS(Load javascripts at bottom, this will reduce page load time) -->
<!-- BEGIN CORE PLUGINS -->
<!--[if lt IE 9]>
<script src="../../assets/global/plugins/respond.min.js"></script>
<script src="../../assets/global/plugins/excanvas.min.js"></script>
<![endif]-->
<script src="assets/global/plugins/jquery.min.js" type="text/javascript"></script>
<script src="assets/global/plugins/jquery-migrate.min.js" type="text/javascript"></script>
<script src="assets/global/scripts/jquery.mCustomScrollbar.concat.min.js" type="text/javascript"></script>
<!-- IMPORTANT! Load jquery-ui.min.js before bootstrap.min.js to fix bootstrap tooltip conflict with jquery ui tooltip -->
<script src="assets/global/plugins/jquery-ui/jquery-ui.min.js" type="text/javascript"></script>
<script src="assets/global/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<script src="assets/global/plugins/bootstrap-hover-dropdown/bootstrap-hover-dropdown.min.js" type="text/javascript"></script>
<script src="assets/global/plugins/jquery-slimscroll/jquery.slimscroll.min.js" type="text/javascript"></script>
<script src="assets/global/plugins/jquery.blockui.min.js" type="text/javascript"></script>
<script src="assets/global/plugins/jquery.cokie.min.js" type="text/javascript"></script>
<script src="assets/global/plugins/uniform/jquery.uniform.min.js" type="text/javascript"></script>
<script src="assets/global/plugins/bootstrap-switch/js/bootstrap-switch.min.js" type="text/javascript"></script>
<!-- END CORE PLUGINS -->
<!-- BEGIN PAGE LEVEL PLUGINS -->
<script type="text/javascript" src="assets/global/plugins/jquery-validation/js/jquery.validate.min.js"></script>
<script type="text/javascript" src="assets/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="vendor/datepicker/jquery-ui.js"></script>

<!--<script type="text/javascript" src="assets/global/plugins/bootstrap-wysihtml5/wysihtml5-0.3.0.js"></script>
<script type="text/javascript" src="assets/global/plugins/bootstrap-wysihtml5/bootstrap-wysihtml5.js"></script>
<script type="text/javascript" src="assets/global/plugins/ckeditor/ckeditor.js"></script>-->
<script type="text/javascript" src="assets/global/plugins/bootstrap-markdown/js/bootstrap-markdown.js"></script>
<script type="text/javascript" src="assets/global/plugins/bootstrap-markdown/lib/markdown.js"></script>
<!-- END PAGE LEVEL PLUGINS -->
<!-- BEGIN PAGE LEVEL STYLES -->
<!-- END CORE PLUGINS -->
<!-- BEGIN PAGE LEVEL SCRIPTS -->
<script src="assets/global/scripts/metronic.js" type="text/javascript"></script>
<script src="assets/admin/layout3/scripts/layout.js" type="text/javascript"></script>
<script src="assets/admin/layout2/scripts/quick-sidebar.js" type="text/javascript"></script>
<script src="assets/admin/layout3/scripts/demo.js" type="text/javascript"></script>
<script src="assets/admin/pages/scripts/tasks.js" type="text/javascript"></script>
<!-- END PAGE LEVEL SCRIPTS -->

<!-- BEGIN PAGE LEVEL PLUGINS -->
<script src="plugins/select2/select2.full.min.js" type="text/javascript"></script>
<script type="text/javascript" src="assets/js/datatables.min.js"></script>
<!--<script type="text/javascript" src="assets/global/plugins/datatables/media/js/dataTables.fixedColumns.min.js"></script>
<script type="text/javascript" src="assets/global/plugins/datatables/plugins/bootstrap/dataTables.bootstrap.js"></script>
 END PAGE LEVEL PLUGINS -->


<script src="assets/admin/pages/scripts/table-managed.js"></script>
<script src="assets/global/scripts/sweetalert-dev.js" type="text/javascript"></script>
<script src="assets/plugins/sweetalert/dist/sweetalert.min.js"></script>


<script src="assets/global/scripts/jquery.validate.js" type="text/javascript"></script>
<script src="assets/global/scripts/additional-methods.js" type="text/javascript"></script>
<!-- <script src="assets/plugins/jquery-ui/jquery-ui.min.js"></script>
END JAVASCRIPTS -->

  <!-- iCheck -->
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>

	  <!-- Selectbox search -->


<script src="js/jquery.multiselect.js" type="text/javascript"></script>
<script src="plugins/multiselect/js/jquery.multi-select.js" type="text/javascript"></script>
<script src="plugins/timepicker/jquery.ui.timepicker.js" type="text/javascript"></script>

<script src="js/jquery.mCustomScrollbar.min.js" type="text/javascript"></script>
<script src="js/fileinput.min.js" type="text/javascript"></script>
<link href="plugins/summereditor/summernote.css" rel="stylesheet" />
<script src="plugins/summereditor/summernote.js"></script>


<script>
jQuery(document).ready(function() {
  $(".tbldatatable").dataTable();
   Metronic.init(); // init metronic core componets
   Layout.init(); // init layout
   Demo.init(); // init demo features
  // QuickSidebar.init(); // init quick sidebar

 Tasks.initDashboardWidget(); // init tash dashboard widget


 var currentPath  = window.location.pathname;
	var splitPath = currentPath.split('/');
	var cPath = splitPath[splitPath.length-1];

	if(cPath.indexOf('_') != -1){
		var cPathSplit = cPath.split('_');
		if(cPathSplit[0].length > 0){

			$('.dropdown-menu li').removeClass('open');
			$('.page-sidebar-menu  a').each(function(){
				var href = $.trim($(this).attr('href'));
				var hrefSplit = href.split('_');

				if(hrefSplit[0] == cPathSplit[0]){
					$(this).closest('li').addClass('open');
					$(this).closest('ul').parent().addClass('open');
				}
			});
		}
	}


});
</script>
  <?php // include "includes/notification.php";  ?>
      <script type="text/javascript">
		$(document).ready(function(){

			$('.summernote').summernote({
			  height: 250,
			  width:600,                 // set editor height
			  minHeight: null,             // set minimum height of editor
			  maxHeight: null,             // set maximum height of editor
			  focus: true           // set focus to editable area after initializing summernote
			});
		});
$(function () {
  $('[data-toggle="tooltip"]').tooltip()
		 });
$(document).ready(function(){
//alert($(window).height());
//$(".page-sidebar").css("min-height",($(window).height()-20)+"px");
//if()

});

	</script>
<script>


	$('ul.nav li.notificationblock').click(function() {

			if($(this).hasClass('open')){


		$.ajax({
			method     : 'POST',
			dataType   : 'text',
			url		   : "<?php echo BASE_URL; ?>ajaxnotification.php",
			data       : 'tag=noticlear&notiids='+$('.notificationblock #notiids').val(),
			cache: false,
			success: function(response){
				//notificationtop();
				$('.notificationblock .badge').html('');
			},
			error:function(msg) {
				//unloading();
			}
		});

			}
			else
			{
				$.ajax({
			method     : 'POST',
			dataType   : 'json',
			url		   : "<?php echo BASE_URL; ?>ajaxnotification.php",
			data       : 'tag=getnoti&notiids='+$('.notificationblock #notiids').val(),
			cache: false,
			success: function(response){

				$('.notificationblock .notification-content').html(response.noti_cont);

			},
			error:function(msg) {

			},

		});

		$.ajax({
			method     : 'POST',
			dataType   : 'text',
			url		   : "<?php echo BASE_URL; ?>ajaxnotification.php",
			data       : 'tag=noticlear&notiids='+$('.notificationblock #notiids').val(),
			cache: false,
			success: function(response){
				//notificationtop();
				$('.notificationblock .badge').html('');
			},
			error:function(msg) {
				//unloading();
			}
		});

			}

		});
	function downloadcsv(tagname)
	  {
		  $(location).attr('href','common_download.php?act='+tagname+'&'+$("#search").serialize());
	  }
</script>
<script type="text/javascript">
var sucmsg = 'has been added successfully';
var exsmsg = 'Already Exists';
var upmsg  = 'has been updated successfully';
var reqmsg = 'Required fields should not be empty';
var delmsg = 'Deleted successfully';
var statusmsg= 'Status updated successfully';
var exsmsg_email = 'Email ID already exists. Please try with other email ID to create account.';
var exsmsg_phone = 'Mobile number already exists. Please try with other mobile number create account.';
var exsmsg_reference = 'Reference exists with other data. Cannot be deleted.';
var oldpass_reference = 'Old Password doesn`t match. Please enter right password.';
var othmsg = 'Opps!!@ Server Error. Please retry again.';
var exsmsg_refstats = 'Reference exists with other data. Cannot Perform the action.';
var beaconexist = 'Beacon Id Already refered the another vehicle';
var dataGridHdn;

//checkbox style
 $(function () {
    $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%' // optional
     });
	 $(".select2").select2();




 });

jQuery(document).ready(function($){
	var currentPath  = window.location.pathname;
	var splitPath = currentPath.split('/');
	var cPath = splitPath[splitPath.length-1];
	if(cPath.indexOf('_') != -1){
		var cPathSplit = cPath.split('_');
		if(cPathSplit[0].length > 0){
			$('.submenu li').removeClass('active');
			$('.navigation-menu a').each(function(){
				var href = $.trim($(this).attr('href'));
				var hrefSplit = href.split('_');
				if(hrefSplit[0] == cPathSplit[0]){
					$(this).closest('li').addClass('active');
					$(this).closest('ul').parent().addClass('active');
				}
			});
		}
	}
});

//Accept Number only function - START
 function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}
//Accept Number only function - END

//Data table all page display grid common function - START
 function datatblCal(hdnFld)
	{
	   var iColumns = $('#tblresult thead th').length;  // count all column length
	   var sortrmvcloumn1 = parseInt(iColumns-2); // sorting remove to action column
	   var sortrmvcloumn2 = parseInt(iColumns-1); // sorting remove to status column


	var autoid = $('#autoid').val();

	 var i=0;
		var frmid='';

		if($('#frmpara').length>0)
		{
			frmid="&frmpara="+$('#frmpara').val();

		}

	    var i=0;
        var dataTable = $('#tblresult').dataTable( {
		initComplete: function () {
			if(typeof hdnFld !='undefined'){
			}
			unloading();
        },
            "processing": true,
			//aoColumnDefs: [ { bSortable: true, aTargets: [ '_all' ] },{ bSortable: true, aTargets: [0] }],
			"columnDefs": [ { "targets": [sortrmvcloumn1,sortrmvcloumn2], "orderable": false } ],
			"destroy" : true,
            "serverSide": true,
            "stateSave": true,
			"bStateSave" : true,
			"language": { "processing": loading() },
            "ajax":{
				url :"display-grid-data.php?finaltab="+$('#disptblname').val()+frmid+'&autoid='+autoid, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $("#tblresult").append('<tbody class="employee-grid-error"><tr><th colspan="4">No data found in the server</th></tr></tbody>');
					unloading();
                }
            },

        } );
}
//Data table all page display grid common function - END


//Data table all page display grid common function - START
 function datatblCaldash(hdnFld)
	{
	   var iColumns = $('#tblresult thead th').length;  // count all column length
	   var sortrmvcloumn1 = parseInt(iColumns-2); // sorting remove to action column
	   var sortrmvcloumn2 = parseInt(iColumns-1); // sorting remove to status column


	var autoid = $('#autoid').val();

	 var i=0;
		var frmid='';

		if($('#frmpara').length>0)
		{
			frmid="&frmpara="+$('#frmpara').val();

		}

	    var i=0;
        var dataTable = $('#tblresult').dataTable( {
		initComplete: function () {
			if(typeof hdnFld !='undefined'){
			}
			unloading();
        },
            "processing": true,
			//aoColumnDefs: [ { bSortable: true, aTargets: [ '_all' ] },{ bSortable: true, aTargets: [0] }],
			"columnDefs": [ { "targets": [sortrmvcloumn1,sortrmvcloumn2], "orderable": false } ],
			"destroy" : true,
            "serverSide": true,
			"stateSave": true,
			"bStateSave" : true,
			"language": { },
            "ajax":{
				url :"display-grid-data.php?finaltab="+$('#disptblname').val()+frmid+'&autoid='+autoid, // json datasource
                type: "post",  // method  , by default get
                error: function(){  // error handling
                    $("#tblresult").append('<tbody class="employee-grid-error"><tr><th colspan="4">No data found in the server</th></tr></tbody>');
					unloading();
                }
            },

        } );
}
//Data table all page display grid common function - END


	//Active / inactive change all page common function - START
			function funchangestatusManuval(t,$frm,$par,$lodlnk){
			  	swal({
		title: "Are you sure?",
        text: "Sure You want to change the status?",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes, Change it!",
        closeOnConfirm: true
    },
	function () {
		$.ajax({
			url        : $frm,
			method     : 'POST',
			dataType   : 'json',
			data       : $par,
			beforeSend: function() {
				loading();
 			},
			success: function(response){
				unloading();
				if(response.rslt == '6')
				{
					swal("Success!", statusmsg, "success");
					//datatblCal(dataGridHdn);
					
						$(location).attr('href', $lodlnk);
				}
				else if(response.rslt == '7')
				{
					swal("Failure!", exsmsg_refstats, "warning");
				}
				else{
					swal("Failure!", othmsg, "warning");
				}
			}
		});
    });
  			}
			//Active / inactive change all page common function - END
			
			
			//Delete data all page common function - START Manuval
			function funStatsManuval(t,$frm,$par,$lodlnk){
				
				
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
			url        : $frm,
			method     : 'POST',
			dataType   : 'json',
			data       : $par,
			beforeSend: function() {
				loading();
 			},
			success: function(response){
				unloading();
				if(response.rslt == '5')
				{
					swal("Success!", delmsg, "success");
						$(location).attr('href', $lodlnk);
					//datatblCal(dataGridHdn);
				}
				else if(response.rslt == '7')
				{
					swal("Failure!", exsmsg_refstats, "warning");
				}
			}
		});

    });
 
		
 			 }

//Save data to db all page common function - START
function funSubmt($frm,$urll,$acts,$stats,$lodlnk)
{
	if ($('#'+$acts).valid()) {
		$("button").attr('disabled',true);

		$.ajax({
			url        : $urll,
			method     : 'POST',
			dataType   : 'json',
			data       : $("#"+$acts).serialize(),
			beforeSend: function() {
				loading();
 			},
			success: function(response){

			    if(response.rslt == "1"){
					swal("Success!", $stats +' '+ sucmsg, "success");
					$("#"+$acts)[0].reset();
					$(location).attr('href', $lodlnk);
				}
				else if(response.rslt == "2"){
					swal("Update!", $stats +' '+ upmsg, "success");
					$("#"+$acts)[0].reset();
					$(location).attr('href', $lodlnk);
				}
			    else if(response.rslt == "3"){
					if(!(typeof response.n_msg==='undefined'))
					{
					exsmsg=response.n_msg;
					}
					swal("Failure!", $stats +' '+ exsmsg, "warning");
				}
				else if(response.rslt == "4"){
					swal("Failure!", $stats +' '+ reqmsg, "warning");
				}
				else if(response.rslt == "13"){
					swal("Failure!", $stats +' '+ beaconexist, "warning");
				}

				else{
					swal("Failure!", othmsg, "warning");
				}

				unloading();
				$("button").attr('disabled',false);

			}
		});
	}
}
//Save data to db all page common function - END

//Save data to db Image upload page common function - START
function funSubmtWithImg($frm,$urll,$acts,$stats,$lodlnk)
{

	if ($('#'+$acts).valid()) {
		$("button").attr('disabled',true);

		var m_data = new FormData();

		var formdatas = $("#"+$acts).serializeArray();

		$.each( formdatas, function( key, value ) {
			 m_data.append( value.name, value.value);
		});
		if($stats == 'user'){
			m_data.append( 'user_photo', $('input[name=user_photo]')[0].files[0]);
		}
		
		if($stats == 'city'){
			m_data.append( 'banner_photo', $('input[name=banner_photo]')[0].files[0]);
			m_data.append( 'location_logo', $('input[name=location_logo]')[0].files[0]);
			
		}
		
		if($stats == 'managelab'){
	
			m_data.append( 'location_logo', $('input[name=location_logo]')[0].files[0]);
			
		}
		
		
		
		
		
			if($stats == 'newsevent'){			
			m_data.append( 'newsimage', $('input[name=newsimage]')[0].files[0]);			
		}
		
		if($stats == 'news'){			
			m_data.append( 'newsimage', $('input[name=newsimage]')[0].files[0]);			
		}
		
		
		if($frm == 'frmmobilebanner'){
			m_data.append( 'image', $('input[name=image]')[0].files[0]);
		}
		if($frm == 'frmgallery'){
			m_data.append( 'image', $('input[name=image]')[0].files[0]);
		}
		
		if($frm == 'frmbanner'){
			m_data.append( 'image', $('input[name=image]')[0].files[0]);
		}
		
		
		if($frm == 'frmpackage'){
				 m_data.append( 'pdf', $('input[name=pdf]')[0].files[0]);	
				 	m_data.append( 'banner_photo', $('input[name=banner_photo]')[0].files[0]);
	 
		}
		
		if($frm == 'frmpackagetestcomponents'){
				 m_data.append( 'pdf', $('input[name=pdf]')[0].files[0]);	
				
	 
		}
		
		if ($stats == 'testmanagement') {
                m_data.append('test_bulkupload', $('input[name=test_bulkupload]')[0].files[0]);
            }
		
		if($frm == 'frmbrand'){
			m_data.append( 'image', $('input[name=image]')[0].files[0]);
		}
		
		
		 if($stats == 'pressrelease'){
			m_data.append( 'pressimage', $('input[name=pressimage]')[0].files[0]);		
		}
		
			if($stats == 'newsimage'){
			var fileInput = document.getElementById ("newsimage");
            var message = "";
            if ('files' in fileInput) {
                if (fileInput.files.length == 0) {
                    message = "Please browse for one or more files.";
                } else {
                    for (var i = 0; i < fileInput.files.length; i++) {
                        message += "<br /><b>" + (i+1) + ". file</b><br />";
                        var file = fileInput.files[i];
                        m_data.append('newsimage[]', file);                       
                    }
                }
            }									
		}
		
		
		if($stats == 'newseventimage'){
			var fileInput = document.getElementById ("newsimage");
            var message = "";
            if ('files' in fileInput) {
                if (fileInput.files.length == 0) {
                    message = "Please browse for one or more files.";
                } else {
                    for (var i = 0; i < fileInput.files.length; i++) {
                        message += "<br /><b>" + (i+1) + ". file</b><br />";
                        var file = fileInput.files[i];
                        m_data.append('newsimage[]', file);                       
                    }
                }
            }									
		}
		
		/*
		if($stats == 'floorplan'){
			m_data.append( 'driverfile', $('input[name=driverfile]')[0].files[0]);
		}
		if($stats == 'banners'){
			m_data.append( 'bannerimage', $('input[name=bannerimage]')[0].files[0]);
		}
		if($stats == 'package'){
			m_data.append( 'package_img', $('input[name=package_img]')[0].files[0]);
		}
		if($stats == 'tariff'){
			m_data.append( 'tariff_img', $('input[name=tariff_img]')[0].files[0]);
		}
		if($stats == 'testimonials'){
			m_data.append( 'testimonial_Img', $('input[name=testimonial_Img]')[0].files[0]);
		}

		if($stats == 'addons'){
			m_data.append( 'addon_Img', $('input[name=addon_Img]')[0].files[0]);
		}

		if($stats == 'tag'){
			m_data.append( 'tag_icon', $('input[name=tag_icon]')[0].files[0]);
		}

		if($stats == 'fileupload'){
			m_data.append( 'uploadsheet', $('input[name=uploadsheet]')[0].files[0]);
		}

		if($stats == 'activity'){
			m_data.append( 'activity_icon', $('input[name=activity_icon]')[0].files[0]);
			m_data.append( 'activity_bannerimg', $('input[name=activity_bannerimg]')[0].files[0]);
			m_data.append( 'activity_featuredimg', $('input[name=activity_featuredimg]')[0].files[0]);
			m_data.append( 'activity_pdf', $('input[name=activity_pdf]')[0].files[0]);

			var uploadimgcnt = $("[id*=hdbImgcnt]").val();

			if (uploadimgcnt > 0) {
				m_data.append( 'uploadimgcnt', uploadimgcnt);

				for (i = 1; i <= parseInt(uploadimgcnt); i++) {
					var fileInput = document.getElementById ("FileUpload"+i);

					if (fileInput.files.length > 0) {
						for (var p = 0; p < fileInput.files.length; p++) {
							var file = fileInput.files[p];
							m_data.append('activity_images[]', file);
						}
					}
				}

			}


		}
*/

		$.ajax({
			url        : $urll,
			type	   : 'POST',
			dataType   : 'json',
			processData: false,
            contentType: false,
			data       : m_data,
			beforeSend: function() {
				loading();
 			},
			success: function(response){

			    if(response.rslt == "1"){
					swal("Success!", $stats +' '+ sucmsg, "success");
					$("#"+$acts)[0].reset();
					$(location).attr('href', $lodlnk);
				}
				else if(response.rslt == "2"){
					swal("Update!", $stats +' '+ upmsg, "success");
					$("#"+$acts)[0].reset();
					$(location).attr('href', $lodlnk);
				}
			    else if(response.rslt == "3"){
					swal("Failure!", $stats +' '+ exsmsg, "warning");
				}
				else if(response.rslt == "4"){
					swal("Failure!", $stats +' '+ reqmsg, "warning");
				}
				else if(response.rslt == "13"){
					swal("Failure!", $stats +' '+ response.msg, "warning");
				}
				else if(response.rslt == "8"){
					swal("Failure!", $stats +' '+ response.msg, "warning");
				}
				else{
					swal("Failure!", othmsg, "warning");
				}

				unloading();
				$("button").attr('disabled',false);

			}
		});
	}
}
//Save data to db Image upload page common function - END


//Save data to db all page common function - START
function funyaxisSubmt($frm,$urll,$acts,$stats,$lodlnk)
{
	var chk_valid = check_validate();

//	alert(chk_valid);
$lodlnk = $lodlnk  + '?bid='+$('#blockboxid').val();



    if(chk_valid == true){
		if ($('#'+$acts).valid()) {
			$("button").attr('disabled',true);
			$.ajax({
				url        : $urll,
				method     : 'POST',
				dataType   : 'json',
				data       : $("#"+$acts).serialize(),
				beforeSend: function() {
					loading();
				},
				success: function(response){

					if(response.rslt == "1"){
						swal("Success!", $stats +' '+ sucmsg, "success");
						$("#"+$acts)[0].reset();
						$(location).attr('href', $lodlnk);
					}
					else if(response.rslt == "2"){
						swal("Update!", $stats +' '+ upmsg, "success");
						$("#"+$acts)[0].reset();
						$(location).attr('href', $lodlnk);
					}
					else if(response.rslt == "3"){
						swal("Failure!", $stats +' '+ exsmsg, "warning");
					}
					else if(response.rslt == "4"){
						swal("Failure!", $stats +' '+ reqmsg, "warning");
					}
					else if(response.rslt == "13"){
						swal("Failure!", $stats +' '+ beaconexist, "warning");
					}

					else{
						swal("Failure!", othmsg, "warning");
					}

					unloading();
					$("button").attr('disabled',false);

				}
			});

		}
	}
}
//Save data to db all page common function - END

function check_validate(){


  var i = 1;

  var rtn_value = true;


  $( ".divyaxis .form-group" ).each(function() {
	 $(".txtupperlmt-"+i).removeClass("error");
	 $(".txtlowerlmt-"+i).removeClass("error");
	 $(".txttickval-"+i).removeClass("error");
	    if( $(".txtaxisname-"+i).val() !=''){

		if( parseFloat($(".txtupperlmt-"+i).val())==parseFloat(0.00000)){
				  $(".txtupperlmt-"+i).addClass("error");
				swal("Please Enter Valid Upper Limit!");
				rtn_value = false;

	   }
	    	else if( parseFloat($(".txttickval-"+i).val())==parseFloat(0.00000)){
		 		$(".txttickval-"+i).addClass("error");
				swal("Please Enter Valid Tick Interval!");
				rtn_value = false;

	   }



 else if( parseFloat($(".txtupperlmt-"+i).val())< parseFloat($(".txtlowerlmt-"+i).val())){
	  $(".txtupperlmt-"+i).addClass("error");
	  $(".txtlowerlmt-"+i).addClass("error");
	 swal("Upper Limit Greater Then Lower Limit!");
			rtn_value = false;
	  }
}
i = ++ i;


});






return rtn_value;

}


//Active / inactive change all page common function - START
function funchangestatus(t,$frm,$par){
	swal({
		title: "Are you sure?",
        text: "Sure You want to change the status?",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes, Change it!",
        closeOnConfirm: true
    },
	function () {
		$.ajax({
			url        : $frm,
			method     : 'POST',
			dataType   : 'json',
			data       : $par,
			beforeSend: function() {
				loading();
 			},
			success: function(response){
				unloading();
				
				if(response.rslt == '6')
				{
					swal("Success!", statusmsg, "success");
					datatblCal(dataGridHdn);
				}
				else if(response.rslt == '7')
				{ 	
					swal("Failure!", exsmsg_refstats, "warning");
				}
				else{
					swal("Failure!", othmsg, "warning");
				}
			}
		});
    });
}
//Active / inactive change all page common function - END

//Delete data all page common function - START
function funStats(t,$frm,$par){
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
			url        : $frm,
			method     : 'POST',
			dataType   : 'json',
			data       : $par,
			beforeSend: function() {
				loading();
 			},
			success: function(response){
				unloading();
				if(response.rslt == '5')
				{
					swal("Success!", delmsg, "success");
					datatblCal(dataGridHdn);
				}
				else if(response.rslt == '7')
				{
					swal("Failure!", exsmsg_refstats, "warning");
				}
			}
		});

    });
 }

//Delete data all page common function - END

//Cancel all page common function - START
function funCancel($frm,$acts,$stats,$lodlnk)
{
	swal({
		title: "Are you sure?",
		text: "Are you sure to cancel?",
		type: "warning",
		showCancelButton: true,
		confirmButtonColor: "#DD6B55",
		confirmButtonText: "Ok",
		closeOnConfirm: true
	},
	function () {
		$("#"+$acts)[0].reset();
		$(location).attr('href', $lodlnk);
	});
}
//Cancel all page common function - END

</script>


<script type="text/javascript">
var sucmsg = 'has been added successfully';
var exsmsg = 'Already Exists';
var upmsg  = 'has been updated successfully';
var reqmsg = 'Required fields should not be empty';
var delmsg = 'Deleted successfully';
var statusmsg= 'Status updated successfully';
var exsmsg_email = 'Email ID already exists. Please try with other email ID to create account.';
var exsmsg_phone = 'Mobile number already exists. Please try with other mobile number create account.';
var exsmsg_reference = 'Reference exists with other data. Cannot be deleted.';
var oldpass_reference = 'Old Password doesn`t match. Please enter right password.';
var othmsg = 'Opps!!@ Server Error. Please retry again.';
var exsmsg_refstats = 'Reference exists with other data. Cannot Perform the action.';
var imgmsg = 'Error : image size must be 1000 x 1000 pixels.';
var dataGridHdn;

 //checkbox style
 $(function () {
	 <?php if(basename($_SERVER['PHP_SELF']) != 'product_form.php'){?>
    $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%' // optional
     });
	 <?php }?>
	 $(".select2").select2();

	 	$('#parentcategoryid').multiselect({
			selectAll:true,search : true
			});

			// onclick trigger function
			/*$('input:checkbox').on('ifToggled', function() {
			 alert(this.value);
			});*/

 });


   function callCateroy_f(v,frmact)
 {

	var vl=v;
	if(frmact == 'speciality'){
		var ccategoryID = '<?php echo $res_ed['specialityID'];?>';
	}
	else if(frmact == 'group'){
		var ccategoryID = '<?php echo $res_ed['categoryid'];?>';
	}
	else if(frmact == 'service'){
		var ccategoryID = '<?php echo $res_ed['serviceID'];?>';
	}
	else{
	var ccategoryID = '<?php echo $res_ed['categoryID'];?>';
	}

	var cparentId = '<?php echo $res_ed['parentId'];?>';

		   var v= '<?php echo $_SESSION["RoleId"];?>';
	 if (typeof vl != 'undefined' && vl!='' && vl!=null)
	 {
			$.ajax({
			type: "POST",
			data : 'act=getCatList&stid='+vl+'&roid='+v+'&frmact='+frmact+'&cparentId='+cparentId+'&categoryID='+ccategoryID+'&acts=<?php echo ($_REQUEST['act'] != '') ? 'edit' : 'add';?>',
			dataType : 'text',
			url: 'common/ajax-functions.php',
			beforesend:loading(),
			success: function(msg){
			if(msg!='0'){
				$(".selCat").html(msg);
				//$("#txtRoleId").select2();
					if(frmact == 'group'){

					}
					if(frmact == 'category'){
						$('#parentcategoryid').multiselect({
							selectAll:true,search : true
						});
					}
					if(frmact == 'speciality'){
					/*$('#parentspeciality').multiselect({
						selectAll:true,search : true
						});	*/
					}
					else
					{
							$('#SelCatId').multiselect(
						{
							search:true,
							selectAll:true,
							selectGroup:true

						});

					}

				$('#divcate').css('display','block');
			 }
			else
				$('#divcate').css('display','none');
				unloading();
			$("#jvalidate").validate();

			}
		});

	 }

 }


  function Upload() {
    //Get reference of FileUpload.
    var fileUpload = document.getElementById("newsimage");

    //Check whether the file is valid Image.
    var regex = new RegExp("([a-zA-Z0-9\s_\\.\-:])+(.jpg|.png|.gif)$");
    if (regex.test(fileUpload.value.toLowerCase())) {

        //Check whether HTML5 is supported.
        if (typeof (fileUpload.files) != "undefined") {
            //Initiate the FileReader object.
            var reader = new FileReader();
            //Read the contents of Image File.
            reader.readAsDataURL(fileUpload.files[0]);
            reader.onload = function (e) {
                //Initiate the JavaScript Image object.
                var image = new Image();

                //Set the Base64 string return from FileReader as source.
                image.src = e.target.result;

                //Validate the File Height and Width.
                image.onload = function () {
                    var height = this.height;
                    var width = this.width;
                    if (height < 1000 || width < 1000) {
                        alert("Height and Width must be abouve 1000px.");
						document.getElementById("newsimage").value ='';
                        return false;
                    }
                    alert("Uploaded image has valid Height and Width.");
                    return true;
                };

            }
        } else {
            alert("This browser does not support HTML5.");
            return false;
        }
    } else {
        alert("Please select a valid Image file.");
        return false;
    }
}

//submenu highlight function - START
 jQuery(document).ready(function($){


	 $("#product_name").keypress(function() {
                var $this = $(this);
                window.setTimeout(function() {

                   $("#product_url").val($this.val().toLowerCase().replace(/[^A-Z0-9]/ig, "-"));
                }, 0);
            });

 	$('#ifhome').hide();


	 /************ New & event page start*************/





	 $('input[name="chooses"]').on('ifChecked', function (event){
	 if(this.value == 1){
		$('#photos').show();
	    $('#videos').hide();
		$('#newsimage').addClass('jsrequired');
		$('#txtvideourl').removeClass('jsrequired');
	 }
	 else if(this.value == 2)
	 {
		$('#photos').hide();
	    $('#videos').show();
		$('#txtvideourl').addClass('jsrequired');
		$('#newsimage').removeClass('jsrequired');
	 }
	 else
	 {
		$('#photos').hide();
	    $('#videos').hide();
		$('#newsimage').removeClass('jsrequired');
		$('#txtvideourl').removeClass('jsrequired');
	 }
	});
	 /************ New & event page end*************/





	 $("#txtcountrycode").bind("input",function(){
        this.value= this.value.toUpperCase();
});


	var currentPath  = window.location.pathname;
	var splitPath = currentPath.split('/');
	var cPath = splitPath[splitPath.length-1];
	if(cPath.indexOf('_') != -1){
		var cPathSplit = cPath.split('_');
		if(cPathSplit[0].length > 0){
			$('.treeview-menu li').removeClass('active');
			$('.sidebar-menu a').each(function(){
				var href = $.trim($(this).attr('href'));
				var hrefSplit = href.split('_');
				if(hrefSplit[0] == cPathSplit[0]){
					$(this).closest('li').addClass('active');
					$(this).closest('ul').parent().addClass('active');
				}
			});
		}
	}
	$('.attribute_scroll').mCustomScrollbar(
{
	setHeight:330,
	theme:"dark-3"
}
);

	$("#bannerimage").fileinput({
            showUpload: false,
            showCaption: false,
            fileType: "any"
    });
/*	$("#user_photo").fileinput({
            showUpload: false,
			maxSize: 3,
            showCaption: false,
            fileType: "any"
    });*/

	$("#albumimg,#pressimg,#brochureimage").fileinput({
            showUpload: false,
            showCaption: false,
            fileType: "any"
    });

	$("#smilefile").fileinput({
            showUpload: false,
            showCaption: false,
            fileType: "pdf"
    });
		$("#smilecover").fileinput({
            showUpload: false,
            showCaption: false,
            fileType: "pdf"
    });


	$("#clientfile,#partnerfile").fileinput({
            showUpload: false,
            showCaption: false,
            fileType: "pdf"
    });
		$("#clientlogo,#partnerlogo").fileinput({
            showUpload: false,
            showCaption: false,
            fileType: "pdf"
    });



	$("#categoryImage,#pressimage,#categorybannerImage,#servicebannerImage,#serviceImage,#menuImage").fileinput({
            showUpload: false,
            showCaption: false,
            fileType: "any"
    });


	$("#txtendson").change(function () {
		var startDate = document.getElementById("txtstartson").value;
		var endDate = document.getElementById("txtendson").value;

		if ((Date.parse(startDate) >= Date.parse(endDate))) {
			swal("Failure!", 'End date should be greater than Start date', "warning");
			document.getElementById("txtendson").value = "";
		}
	});

	$("#txtstartson").change(function () {
		var startDate = document.getElementById("txtstartson").value;
		var endDate = document.getElementById("txtendson").value;

		if ((Date.parse(startDate) >= Date.parse(endDate))) {
			swal("Failure!", 'Start date should be less than end date', "warning");
			document.getElementById("txtstartson").value = "";
		}
	});


$('#txtstartson,#txtendson,#txtnewsdate,#albumdate,#pressdate,#smiledate,#storydate,#hrnewsdate').datepicker({					
				dateFormat: "mm-dd-yy",				
                changeMonth: true,
                changeYear: true,
                yearRange: "-100:+20",
				maxDate: new Date			
	}).on('changeDate', function(e){
    $(this).datepicker('hide');
});

	 $('#sdate1,#edate1').datepicker(
	 {
				dateFormat: "dd/mm/yy",
                changeMonth: true,
                changeYear: true,
                yearRange: "-100:+20",
				maxDate: new Date
	 });

	  $('#leavesdate,#leaveedate').datepicker(
	 {
				dateFormat: "mm/dd/yy",
                changeMonth: true,
                changeYear: true,
                yearRange: "-100:+20",
				minDate: new Date
	 });

	 $('#historysdate,#historyedate').datepicker(
	 {
				dateFormat: "mm/dd/yy",
                changeMonth: true,
                changeYear: true,
                yearRange: "-100:+20"

	 });
	 
	  $('#txtnewsdate').datepicker(
	 {
				dateFormat: "mm/dd/yy",
                changeMonth: true,
                changeYear: true,
                yearRange: "-100:+20"

	 });




});
//submenu highlight function - END



	

//Accept Number only function - START
 function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        return false;
    }
    return true;
}


 function isNumberWithDOt(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode != 46) {
        return false;
    }
    return true;
}

function isNumberWithDOtAddSpace(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode != 46 && charCode != 32) {
        return false;
    }
    return true;
}
//Accept Number only function - END




function remove_sorting_columns(){
	var iColumns = $('#tblresult thead th').length;  // count all column length
	var sortrmvcloumn1 = parseInt(iColumns-2); // sorting remove to action column
	var sortrmvcloumn2 = parseInt(iColumns-1); // sorting remove to status column
	if(iColumns == 10){
		var sortrmvcloumn3 = parseInt(iColumns-3); // sorting remove to status column
	}
	else
	{
		var sortrmvcloumn3 = '';
	}

	disptblclumn = $('#disptblname').val();
	var temprow=[];
	var rmvfilterclumn = 0;

	if(disptblclumn == "customfields"){
		rmvfilterclumn = $('#rmvsorting_clumns').val();
	}

	if(disptblclumn == "appliedcount" || disptblclumn == "customerreviews"){
		rmvfilterclumn = $('#rmvsorting_clumns').val();
	}


	if(rmvfilterclumn == 0){
		if(iColumns == 10){
		temprow.push(sortrmvcloumn1,sortrmvcloumn2,sortrmvcloumn3);
		}
		else
		{
				temprow.push(sortrmvcloumn1,sortrmvcloumn2);
		}
		return temprow;
	}
	else{
		var row = rmvfilterclumn.split(",").map(Number);
		$.each(row, function( index, value ) {
		 temprow.push(parseInt(value));
		});
		if(iColumns == 10){
		temprow.push(sortrmvcloumn1,sortrmvcloumn2);
		}
		else
		{
		temprow.push(sortrmvcloumn1,sortrmvcloumn2,sortrmvcloumn3);
		}
		return temprow;
	}

}

//Data table all page display grid common function - END


//Delete data all page common function - END

function remove(arr, item) {
      for(var i = arr.length; i--;) {
          if(arr[i] === item) {
              arr.splice(i, 1);
          }
      }
  }

//image extension validation
function imageformatcheck(a,b)
{
var val = a;
switch(val.substring(val.lastIndexOf('.') + 1).toLowerCase()){
	case 'gif': case 'jpg': case 'png': case 'jpeg':  case 'JPEG' :  case 'PNG':
		$('.erroimg').html(' ');
		break;
	default:
		$('#'+b).val('');
		//$('.erroimg').html('Please choose valid image format');
			swal("Failure!", 'Please choose valid image format', "warning");
			return false;
		break;
}
}

function pdfformatcheck(a,b)
{
var val = a;
switch(val.substring(val.lastIndexOf('.') + 1).toLowerCase()){
	case 'pdf':
		$('.erroimg').html(' ');
		break;
	default:
		$('#'+b).val('');
		swal("Failure!", 'Please choose valid file format (PDF only)', "warning");
		$('.product_images').val(' ');
		return false;
		//$('.erroimg').html('Please choose valid image format');
		break;
}
}





var _validFileExtensions = [".pdf"];
function ValidateSingleInput(oInput) {
    if (oInput.type == "file") {
        var sFileName = oInput.value;
         if (sFileName.length > 0) {
            var blnValid = false;
            for (var j = 0; j < _validFileExtensions.length; j++) {
                var sCurExtension = _validFileExtensions[j];
                if (sFileName.substr(sFileName.length - sCurExtension.length, sCurExtension.length).toLowerCase() == sCurExtension.toLowerCase()) {
                    blnValid = true;
                    break;
                }
            }

            if (!blnValid) {
				swal("Failure!", sFileName + " is invalid, allowed extensions are: " + _validFileExtensions.join(", "), "warning");
                 oInput.value = "";
                return false;
            }
        }
    }
    return true;
}

//Save data to db all page common function - END

//Save data to db all page common function - START
function funSubmtNoMsg($frm,$urll,$acts,$stats,$lodlnk)
{
	if ($('#'+$acts).valid()) {
		$("button").attr('disabled',true);

		$.ajax({
			url        : $urll,
			method     : 'POST',
			dataType   : 'json',
			data       : $("#"+$acts).serialize(),
			beforeSend: function() {
				loading();
 			},
			success: function(response){

			    if(response.rslt == "1"){
					$("#"+$acts)[0].reset();
					$(location).attr('href', $lodlnk);
				}
				else if(response.rslt == "2"){
					swal("Update!", $stats +' '+ upmsg, "success");
					$("#"+$acts)[0].reset();
					$(location).attr('href', $lodlnk);
				}
			    else if(response.rslt == "3"){
					swal("Failure!", $stats +' '+ exsmsg, "warning");
				}
				else if(response.rslt == "4"){
					swal("Failure!", $stats +' '+ reqmsg, "warning");
				}
				else{
					swal("Failure!", othmsg, "warning");
				}

				unloading();
				$("button").attr('disabled',false);

			}
		});
	}
}
//Save data to db all page common function - END



 //coupon code generate
function randomString() {
	var chars = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXTZabcdefghiklmnopqrstuvwxyz";
	var string_length = 6;
	var randomstring = '';
	for (var i=0; i<string_length; i++) {
		var rnum = Math.floor(Math.random() * chars.length);
		randomstring += chars.substring(rnum,rnum+1);
	}
	document.getElementById('CouponCode').value = randomstring;
}



function validateFloatKeyPress(el) {
    var v = parseFloat(el.value);
    el.value = (isNaN(v)) ? '' : v.toFixed(2);
}


//Data table all page display grid common function - START
 function datatblCalAdvanceSearch(hdnFld)
	{
 	   var iColumns = $('#tblresult thead th').length;  // count all column length
	   var sortrmvcloumn1 = parseInt(iColumns-2); // sorting remove to action column
	   var sortrmvcloumn2 = parseInt(iColumns-1); // sorting remove to status column

	console.log($("#search").serializeArray());
	    var i=0;
        var dataTable = $('#tblresult').dataTable( {
		initComplete: function () {
			if(typeof hdnFld !='undefined'){
			}
			unloading();
        },
            "processing": true,
			//aoColumnDefs: [ { bSortable: true, aTargets: [ '_all' ] },{ bSortable: true, aTargets: [0] }],
			"columnDefs": [ { "targets": [sortrmvcloumn1,sortrmvcloumn2], "orderable": false } ],
			"destroy" : true,
            "serverSide": true,
			"stateSave": false,
			
			//"bStateSave" : false,
			"language": { "processing": loading() },
            "ajax":{
                url :"display-grid-data.php?finaltab="+$('#disptblname').val(), // json datasource
                type: "post",  // method  , by default get
				data : $("#search").serializeArray(),
                error: function(){  // error handling
                    $("#tblresult").append('');
					unloading();
                }
            },


        } );
}
//Data table all page display grid common function - END



//Data table all page display grid common function - START
 function datatblchannel(hdnFld)
	{
 	   var iColumns = $('#tblresult thead th').length;  // count all column length
	   var sortrmvcloumn1 = parseInt(iColumns-2); // sorting remove to action column
	   var sortrmvcloumn2 = parseInt(iColumns-1); // sorting remove to status column

	console.log($("#search").serializeArray());
	    var i=0;
        var dataTable = $('#tblresult').dataTable( {
		initComplete: function () {
			if(typeof hdnFld !='undefined'){
			}
			unloading();
        },
            "processing": true,
			//aoColumnDefs: [ { bSortable: true, aTargets: [ '_all' ] },{ bSortable: true, aTargets: [0] }],
			"columnDefs": [ { "targets": [sortrmvcloumn1,sortrmvcloumn2], "orderable": false },{
                "targets": [ 0,1 ],
                "visible": false,
                "searchable": false
            } ],
			"destroy" : true,
            "serverSide": true,
			"stateSave": true,
			//"bStateSave" : false,
			"language": { "processing": loading() },
            "ajax":{
                url :"display-grid-data.php?finaltab="+$('#disptblname').val(), // json datasource
                type: "post",  // method  , by default get
				data : $("#search").serializeArray(),
                error: function(){  // error handling
                    $("#tblresult").append('');
					unloading();
                }
            },


        } );



}
//Data table all page display grid common function - END



///for multiselect remove text on hitting backspace
$.fn.select2.amd.require(['select2/selection/search'], function (Search) {
    var oldRemoveChoice = Search.prototype.searchRemoveChoice;

    Search.prototype.searchRemoveChoice = function () {
        oldRemoveChoice.apply(this, arguments);
        this.$search.val('');
    };


});
///for multiselect remove text on hitting backspace
 </script>
 <script type="text/javascript">
 $(function () {
  $('[data-toggle="tooltip"]').tooltip()
})

    function onlyAlphabets(evt)
    {
        var keyCode = (evt.which) ? evt.which : evt.keyCode
        if ((keyCode < 65 || keyCode > 90) && (keyCode < 97 || keyCode > 123) && keyCode != 32 && keyCode > 47)

        return false;
            return true;
    }
function checkall_country(a){
    /*  if ($('#chkstatus'+a).is(':checked')) {
		alert('df');
	  	 $('.check'+a).prop('checked', true);
	 }
	 else
	 {
		$('.check'+a).prop('checked', false);
	 }*/
}

//order status
function orderstatus(val,val1,userids)
{
	$.ajax({
	  url:'ajax_actions.php',
	  data:'orderstatus='+val+'&orderid='+val1+'&userids='+userids+'&action=orderstatus',
	  type:'post',
	  beforeSend: function() {
				loading();
 			},
	  success:function(data){
		  
		//  alert('asd');
		  unloading();
		  location.reload(); 
	//	 window.location = '<?php echo admin_public_url;?>orders_mng.php?s='+data;
	  }
	});
}

//payment status
function booking_payment_status(val,val1)
{
	
	$.ajax({
	  url:'ajax_actions.php',
	  data:'payment_status='+val+'&cid='+val1+'&action=booking_payment_status',
	  dataType   : 'json',
	  beforeSend: function() {
				loading();
 			},
	  success:function(response){
		  
		//  alert('asd');
	//	alert(response);
		  if(response.rslt == "2"){
			  
			 
					swal("Update!", 'Payment Status Updated', "success");
					datatblCal(dataGridHdn);

				}
			    else{
				//	 alert(response.rslt);
					swal("Failure!", 'Faild to update  ', "warning");
				}
		    unloading();
		  //location.reload(); 
	//	 window.location = '<?php echo admin_public_url;?>orders_mng.php?s='+data;
	  }
	});
}
function PaymentTransactionModalShow(cid){
	
	var m_data = 'action=getPaymentTransactionDetails&cid='+cid;
	
	$.ajax({
		url        : 'ajax_actions.php',
		method     : 'POST',
		dataType   : 'json',
		data       : m_data,
		beforeSend: function() {
			loading();
		},
		success: function(response){ 
			//$("#result_CandidateJobMapping").html(response.rslt_html);
			//loadDataTable();
			unloading();
			if(response.rslt=='1'){
				//$("#result_AssignedCandidateJobMapping").html(response.rslt_html);
				//$('#myModalFollowup').modal('show');
				
				$("#myModalPaymentTransactionDetails .modal_PaymentTransactionDetails").html(response.rslt_html);
				$('#myModalPaymentTransactionDetails').modal('show');
				$('#modal_PaymentTransactionDetails table.payment_status').addClass('table table-striped table-bordered dataTable');
				$('#modal_PaymentTransactionDetails').addClass('table-responsive');
				$(".payment_status td:contains('order_id')").html('Order Id');
				$(".payment_status td:contains('tracking_id')").html('Tracking Id');
				
				
			}
			
		}
	});
}


function PaymentTransactionModalShowBooking(cid){
	
	var m_data = 'action=getPaymentTransactionDetailsBooking&cid='+cid;
	
	$.ajax({
		url        : 'ajax_actions.php',
		method     : 'POST',
		dataType   : 'json',
		data       : m_data,
		beforeSend: function() {
			loading();
		},
		success: function(response){ 
			//$("#result_CandidateJobMapping").html(response.rslt_html);
			//loadDataTable();
			unloading();
			if(response.rslt=='1'){
				//$("#result_AssignedCandidateJobMapping").html(response.rslt_html);
				//$('#myModalFollowup').modal('show');
				
				$("#myModalPaymentTransactionDetails .modal_PaymentTransactionDetails").html(response.rslt_html);
				$('#myModalPaymentTransactionDetails').modal('show');
				$('#modal_PaymentTransactionDetails table.payment_status').addClass('table table-striped table-bordered dataTable');
				$('#modal_PaymentTransactionDetails').addClass('table-responsive');
				$(".payment_status td:contains('order_id')").html('Order Id');
				$(".payment_status td:contains('tracking_id')").html('Tracking Id');
				
				
			}
			
		}
	});
}


function PaymentTransactionModalShowGuestBooking(cid){
	
	var m_data = 'action=getPaymentTransactionDetailsGuestBooking&cid='+cid;
	
	$.ajax({
		url        : 'ajax_actions.php',
		method     : 'POST',
		dataType   : 'json',
		data       : m_data,
		beforeSend: function() {
			loading();
		},
		success: function(response){ 
			//$("#result_CandidateJobMapping").html(response.rslt_html);
			//loadDataTable();
			unloading();
			if(response.rslt=='1'){
				//$("#result_AssignedCandidateJobMapping").html(response.rslt_html);
				//$('#myModalFollowup').modal('show');
				
				$("#myModalPaymentTransactionDetails .modal_PaymentTransactionDetails").html(response.rslt_html);
				$('#myModalPaymentTransactionDetails').modal('show');
				$('#modal_PaymentTransactionDetails table.payment_status').addClass('table table-striped table-bordered dataTable');
				$('#modal_PaymentTransactionDetails').addClass('table-responsive');
				$(".payment_status td:contains('order_id')").html('Order Id');
				$(".payment_status td:contains('tracking_id')").html('Tracking Id');
				
				
			}
			
		}
	});
}

function PaymentTransactionModalShowHomeVisit(cid){
	
	var m_data = 'action=getPaymentTransactionModalShowHomeVisit&cid='+cid;
	
	$.ajax({
		url        : 'ajax_actions.php',
		method     : 'POST',
		dataType   : 'json',
		data       : m_data,
		beforeSend: function() {
			loading();
		},
		success: function(response){ 
			//$("#result_CandidateJobMapping").html(response.rslt_html);
			//loadDataTable();
			unloading();
			if(response.rslt=='1'){
				//$("#result_AssignedCandidateJobMapping").html(response.rslt_html);
				//$('#myModalFollowup').modal('show');
				
				$("#myModalPaymentTransactionDetails .modal_PaymentTransactionDetails").html(response.rslt_html);
				$('#myModalPaymentTransactionDetails').modal('show');
				$('#modal_PaymentTransactionDetails table.payment_status').addClass('table table-striped table-bordered dataTable');
				$('#modal_PaymentTransactionDetails').addClass('table-responsive');
				$(".payment_status td:contains('order_id')").html('Order Id');
				$(".payment_status td:contains('tracking_id')").html('Tracking Id');
				
				
			}
			
		}
	});
}


// $(".tablecont").mCustomScrollbar({
// 					theme:"dark"
// 			});
 </script>

 <!--js for colorpicker--->

  	<script src="assets/js/jpicker-1.1.6.min.js" type="text/javascript"></script>
	
	
	
	<script type="text/javascript" src="js/jquery.filer.min.js"></script>
<script type="text/javascript" src="js/multiple-select.js"></script>
	
  	



</body>

</html>
