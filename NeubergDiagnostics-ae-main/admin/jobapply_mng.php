<?php 
$attributesdisp = "jobapply";
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmepostjob($db,'');
include_once "includes/pagepermission.php";

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public_url."error.php");
}
else if(trim($res_modm_prm['ViewPrm'])=="0") {
	header("Location:".admin_public_url."error.php");
}
//check permission - END

$getjob = $db->get_a_line("select jobtitle count from  ".tbl_job_apply."  where jobId = '".$_REQUEST['id']."'");


?> 



 <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
		<div class="box-body">	
          <h1>
          View Applied Canditates - <?php echo  $getjob['jobtitle'];?>
          </h1>
		  <span class="bg-title"></span>
          <ol class="breadcrumb">
          	<li> <a href="postjob_mng.php"> <span class="btn btn-block btn-primary"><i class="fa fa-backward"></i> Back</span></a></li>
          </ol>
		</div>  
        </section>

        <!-- Main content -->
        <section class="content">        
		  <input type="hidden" name="disptblname" id="disptblname" value="<?php echo "jobapply"; ?>" />
           <input type="hidden" name="autoid" id="autoid" value="<?php echo $_REQUEST['id']; ?>" />
		   <div class="row">
    		 <div class="col-xs-12">     
	             <div class="box">
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="tblresult" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                      
						 <th>Name</th>
                         <th>Email</th>
                          <th>Mobile</th>
                         <th>Applied on</th>
                         <th>Action</th>
                      </tr>
                    </thead>
                    
					
                  </table>
                </div><!-- /.box-body -->
              </div><!-- /.box -->

            </div><!-- /.col -->
          </div><!-- /.row -->        
          
		  
          <!-- Main row -->
          
<?php include "includes/footer.php"; ?>  	

 <script>
      $(function () {       
		datatblCal(dataGridHdn);
		
		
      });
  </script>	               