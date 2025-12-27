<?php 
$menudisp = "newsevent";
$baseFilename = basename($_SERVER['PHP_SELF']);
include "includes/header.php"; 
include "includes/Mdme-functions.php";
$mdme = getMdmeNews($db,'');
include_once "includes/pagepermission.php";

$getsize = getimagesize_large($db,'newsevents','large');
$imageval = explode('-',$getsize);
$imgheight = $imageval[1];
$imgwidth = $imageval[0];

//check permission - START
if(!($res_modm_prm)){
	header("Location:".admin_public_url."error.php");
}
else if(trim($res_modm_prm['ViewPrm'])=="0") {
	header("Location:".admin_public_url."error.php");
}
//check permission - END
$module_title = getModuleTitle($db, $baseFilename);

$view = $_REQUEST['id'];
$countgetimages = $db->get_var("select count(*) from  ".tbl_newseventimage." where newseventid='".$view."'");
?>  

   
 
 
 
 
  		  <!-- Main Content - START -->
<div class="page-content">
<div class="container-fluid">
	<div class="col-md-12 nopad">
	<?php include "common/dpselect-functions.php"; ?>
	<div class="panel panel-default">
                            <div class="panel-heading"><h3 class="panel-title"> Upload Image   </h3></div>
                            <div class="panel-body">
                           <form id="jvalidate" name="frmNews" role="form" class="form-horizontal" action="#" method="post" enctype='multipart/form-data' >
				   <input type="hidden" name="action" value="moreimage" />
                   <input type="hidden" name="edit_id" value="<?php echo $view; ?> "  />
                   
                 <!--  <div class="form-group" id="photos">
                      <label class="col-sm-2 control-label">Photo</label>
                      <div class="col-sm-4 user_info_photo">					    
                            <input class="product_images jsrequired " multiple="multiple" id="newsimage" data-jfiler-limit="3" name="newsimage[]" type="file" fi-type="" >
							Allowed Extension ( jpg, png, gif )
                      </div>
                    </div>-->
                    
                    <div class="form-group">	
                      <label class="col-sm-3 control-label">Images</label>
                      <div class="col-sm-6">
							<div class="form-upload product_img">					  
								<input class="product_images <?php if($act != 'update'){?>jsrequired<?php }?>" id="newsimage"  fi-limit="5" name="newsimage[]"
                                 type="file" fi-type="" multiple="multiple" >					
							</div>
							
							<div class="form-upload" id="uploadedProducts" style="width: 800px;">							
							</div>
                      </div>
                    </div>
                    
                    <div class="form-group">	
                   <label class="col-sm-3 control-label">&nbsp;</label>
                        <div class="col-sm-4">
							<div class="form-upload ">					
                          Image Size should be <?php echo $imgwidth .' * '. $imgheight;?>
                          </div>
                          </div>
                      </div>
                    
                  <div class="form-group text-right">
                  <div class="row">
                    <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('frmNews','jvalidate','newseventimage','newsevent_mng.php');" >Cancel</button>
                    <button class="btn submit-btn waves-effect waves-light" type="button" onClick="javascript:funSubmtWithImg('frmNews','newsevent_actions.php','jvalidate','newseventimage','newsevent_moreimage.php?id=<?php echo $view;?>');" >
                    <span id="spSubmit"><i class="fa fa-save"></i> <?php echo $btn; ?></span></button>
                 </div>
                 </div>
                   </form>
        
        
    	        
                <form class="form-horizontal" action="newsevent_actions.php" id="jvalidate1" name="noimg" method="post" >
	      <input type="hidden" value="moreimageupdate" name="action" id="action">
    	  <input type="hidden" value="<?php echo $view; ?>" name="edit_id" id="edit_id">             
            
<!--	            <div align="right">&nbsp;(To delete image uncheck the Delete check box)&nbsp;</div>
-->   				<div class="box">
                  <div class="box-body">
                  <table id="tblresult" class="table  table-striped">
                        <thead>
                            <tr>
                                 <th>Sno</th>
                                 <th>Image</th>
                                 <th>Sort</th>
                                 <th align="center">Status</th>
                                  <th>
                                 <!-- <input type="checkbox" id="papproveal2">-->
                                 Delete</th>
                                 
                            </tr>
                        </thead>
                    <tbody>
                    <?php 
					if($countgetimages > 0){
                    $j = 1;
                    $check = '';
					 
	
					$getallimg = $db->get_rsltset("select * from   ".tbl_newseventimage." where newseventid='$view' order by newsimgid asc");
					$getimg1 = $db->get_a_line("select group_concat(newsimgid) as newsimgid from  ".tbl_newseventimage." where newseventid='$view' order by newsimgid asc");
					 
					foreach($getallimg as $getimg){
                 		 $i = $getimg['newsimgid'];
   						?>
                    <tr class="odd gradeX">
                            <td><?php echo $j;?></td>
                             <td>
							 	<?php if($getimg['imgname']!=""){ ?>
			                            <img id="blah" width="50" src="<?php echo image_baseurl; ?>events/<?php echo $getimg['imgname']; ?>" alt="" />
            	                <?php }?>
                             </td>
                             <td> 
                           		<input type="hidden" name="productimgid" id="productimgid<?php echo $getimg['newsimgid'];?>" value="<?php echo $getimg1['newsimgid'];?>" />
                                <input type="text"   maxlength="3" onkeypress="return CheckNumericKeyInfowithoutDot(event.keyCode, event.which);" name="image1order<?php echo $getimg['newsimgid'];?>" id="image1order<?php echo $getimg['newsimgid'];?>" placeholder="Image Sort order" class="form-control" value="<?=$getimg['imgorder']?>"  />
                             </td>                                            
                            
                            <td align="center">
                              <input name="status<?php echo $getimg['newsimgid'];?>" <?php if($getimg['IsActive']==1){echo $check="checked";} ?> id="modules-<?php echo $getimg['newsimgid'];?>" value="1" type="checkbox">
                              <input type="hidden" name="image<?php echo $getimg['newsimgid'];?>id" id="image<?php echo $getimg['newsimgid'];?>id" placeholder="Image Sort order" class="form-control" value="<?=$getimg['newsimgid']?>" />
                            </td>
                            
                            
                          <td class="center">   
                             <input  class='product_image_del'  name="imagestatus<?php echo $getimg['newsimgid'];?>" <?php echo $imgcheck; ?> id="modules-<?php echo $getimg['newsimgid'];?>" value="1" type="checkbox">
                             <input type="hidden" name="productim<?php echo $getimg['newsimgid'];?>" value="<?php echo $getimg['imgname']; ?>" />
                             <input name="imgname<?php echo $getimg['newsimgid'];?>" value="<?php echo root; ?>uploads/news/<?php echo $getimg['imgname']; ?>" type="hidden">                    
                          </td>
                       </tr>                    
                    <?php $j++;}?>                                           
                    <?php
					}
					else
					{?>
                    <td colspan="6" align="center">No News Image Found</td>
                    <?php }?>
                     </tbody>                                        
                </table>
              </div>                        
          </div>
             
          
                
            <!-- Button (Double) -->
          <?php if($countgetimages > 0){?>
            <div class="form-group">
              <div class="row">
              <div class="col-lg-12 text-right nopad">
                   <button class="btn btn-purple waves-effect waves-light" type="reset" onClick="javascript:funCancel('noimg','jvalidate1','moreimageupdate','newsevent_mng.php');" >Cancel</button>
       <!-- <input type="submit" class="btn bg-maroon margin pull-right" value="Update" />-->
                <button class="btn submit-btn waves-effect waves-light" type="button" onClick="javascript:funSubmt('noimg','newsevent_actions.php','jvalidate1','moreimageupdate','newsevent_moreimage.php?id=<?php echo $view;?>');" >

   <span id="spSubmit"><i class="fa fa-save"></i> Update</span></button>

                        </div>
                        </div>
              </div>
          <?php }?>
          </form>

							 
                            </div> <!-- panel-body -->
      </div> <!-- panel -->	
	
	
		
	</div>
</div>
</div>
</div>
</div>
 
		  
          <!-- Main row -->
          
<?php include "includes/footer.php"; ?>  	


<script type="text/javascript" src="<?php echo BASE_URL_ADMIN;?>js/jquery.filer.min.js"></script>
<script type="text/javascript" src="<?php echo BASE_URL_ADMIN;?>js/multiple-select.js"></script>
<script>
jQuery(document).ready(function(){	
 
 	$("#newsimage").filer({	
	filesLimit : 5,	
		showThumbs: true,		
		extensions: ['jpg', 'jpeg', 'png', 'gif'],
		
		changeInput: '<div class="jFiler-input-dragDrop"><div class="jFiler-input-inner"><div class="jFiler-input-icon"><i class="icon-jfi-folder"></i></div><div class="jFiler-input-text"><h3>Click on this box</h3> <span style="display:inline-block; margin: 15px 0">or</span></div><a class="jFiler-input-choose-btn blue">Browse Files</a></div></div>',
		
		theme: "dragdropbox",
		dragDrop : true,
		templates: {
				box: '<ul class="jFiler-items-list jFiler-items-grid"></ul>',
				item: '<li class="jFiler-item">\
							<div class="jFiler-item-container">\
								<div class="jFiler-item-inner">\
									<div class="jFiler-item-thumb">\
										<div class="jFiler-item-status"></div>\
										<div class="jFiler-item-info">\
											<span class="jFiler-item-title"><b title="{{fi-name}}">{{fi-name | limitTo: 5}}</b></span>\
											<span class="jFiler-item-others">{{fi-size2}}</span>\
										</div>\
										{{fi-image}}\
									</div>\
									<div class="jFiler-item-assets jFiler-row">\
										<ul class="list-inline pull-left"></ul>\
										<ul class="list-inline pull-right">\
											<li><a class="icon-jfi-trash jFiler-item-trash-action"></a></li>\
										</ul>\
									</div>\
								</div>\
							</div>\
						</li>',
				itemAppend: '<li class="jFiler-item">\
								<div class="jFiler-item-container">\
									<div class="jFiler-item-inner">\
										<div class="jFiler-item-thumb">\
											<div class="jFiler-item-status"></div>\
											<div class="jFiler-item-info">\
												<span class="jFiler-item-title"><b title="{{fi-name}}">{{fi-name | limitTo: 25}}</b></span>\
												<span class="jFiler-item-others">{{fi-size2}}</span>\
											</div>\
											{{fi-image}}\
										</div>\
										<div class="jFiler-item-assets jFiler-row">\
											<ul class="list-inline pull-left">\
												<li><span class="jFiler-item-others">{{fi-icon}}</span></li>\
											</ul>\
											<ul class="list-inline pull-right">\
												<li><a class="icon-jfi-trash jFiler-item-trash-action"></a></li>\
											</ul>\
										</div>\
									</div>\
								</div>\
							</li>',
				itemAppendToEnd: false,
				removeConfirmation: true,
				_selectors: {
					list: '.jFiler-items-list',
					item: '.jFiler-item',
					remove: '.jFiler-item-trash-action'
				}
		}
	});
});
</script>