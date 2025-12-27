
<?php 
	
	//print_r($getCity); die();
	/*if((isset($_SESSION['location'])&& $_SESSION['location']!='') && (count($getCity)<1)) {
		//echo "if"; die();
		$_SESSION['location'] = '21';
		$_SESSION['location_name'] = 'Dubai';
	} else if(count($getCity)==1) {
		//echo "else if"; die();
		$_SESSION['location'] = $getCity[0]['ciid'];
		$_SESSION['location_name'] = $getCity[0]['cityname'];
	} else {
		//echo "else"; die();
		$_SESSION['location'] = '';
		$_SESSION['location_name'] = '';
	}*/
	if($_SESSION['location'] == '') {
		$_SESSION['location'] = '21';
		$_SESSION['location_name'] = 'Dubai';
	}
?>
<header class="navbar-fixed-top main-header">
<div id="load" style=" background:url(<?php echo BASE_URL; ?>static/images/overly.png) repeat; width:100%; display:none; height:100%; position:fixed;top:0; left:0;z-index: 999999 !important; padding-top:1%; ">
  <table width="100%" height="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td align="center" valign="middle">
        <table width="100%" align="center" style="border:0px solid #f0f0f0;" border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td align="center" valign="middle">
              <div align="center" class="loading" style="border:0px solid #fff;">
                <div class="loader">
                  <span class="loadbg">
                    <img src="<?php echo BASE_URL; ?>static/images/loader.gif" width=" 75px" />
                  </span>
                </div>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
 <div class="searchbox-top">
    <div class="container">
 <div class="col-md-12">
        <div class="row">
          <form class="" action="<?php echo BASE_URL; ?>search" method="get" name="searcform" id="searcform">
            <div class="input-group">
              <input type="text" class="form-control searchbox jsrequired" name="s" id="header_search" placeholder="Search for Health Packages / Tests / Labs">
              <span class="input-group-btn">
                <button class="btn btn-default" id="searchsubmit" type="button">
                  <i class="fa fa-search"></i>
                </button>
              </span>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
  <div class="container">
    <div class="header_wrapper">
      <div class="headermob-applink">
       
       
		
		<div class="mbileapp">
			<!--<span>
		<div class="down_contain text-center">
             <a target="_blank" href="https://play.google.com/store/apps/details?id=com.neuberg&amp;hl=en_IN">
                 <i class="fa fa-android"></i>
             </a>
             <a target="_blank" href="https://apps.apple.com/in/app/neuberg/id1473957953">
                 <i class="fa fa-apple"></i>
			 </a>
         </div>
		<div class="hidden-xs">Download App</div>
		</span>-->
		 <div id="google_translate_element"></div>
		<span class="downloadreport-btn">
           <!-- <a href="http://reports.minervadiagnostics.com/" target="_blank">
              <span><i class="fa fa-download" aria-hidden="true"></i></span>
              <span>Download Report</span>
            </a>-->
            
            <a href="https://himes1.simplexworld.com/Minerva/ReferrerLogin" target="_blank">
              <span><i class="fa fa-download" aria-hidden="true"></i></span>
              <span>Download Report</span>
            </a>            
          </span>
		  
		
	
         
        <!--Mobile Call Us-->
                   <span class="callbtnhed">
            <a href="tel:+971 4 3343727">
              <span><i class="fa fa-phone" aria-hidden="true"></i></span>
              <span>+971 4 3343727</span>
            </a>
          </span>
          
       
                   
         
          <!--Mobile Call Us-->
          
      
       </div>
     </div>
      <div class="navbar-header">
        <div class="logo-wraper">
          <a href="<?php echo BASE_URL; ?>">
            <img src="<?php echo BASE_URL; ?>static/assets/images/logo-new.png" class="img-responsive" alt="Neuberg Diagnostics">
          </a>
        </div>
		
      </div>
	  <div class="nav_bar_container">
        <nav class="navbar navbar-default">
          <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav">
			<li class="<?php if ($menu_disp == 'home'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>">Home</a>
			  </li>
			    <li class="<?php if ($menu_disp == 'about_us' || $menu_disp == 'team' || $menu_disp == 'quality' || $menu_disp == 'gallery' || $menu_disp == 'brands'|| $menu_disp == 'networks'|| $menu_disp == 'awards' ){ echo " active ";}?> dropdown">
                <a href="<?php echo BASE_URL; ?>about_us">About Us</a>
				<ul class="dropdown-menu">
				<li class="<?php if ($menu_disp == 'team'){ echo "active";}?>">
				<a href="<?php echo BASE_URL; ?>team">Team</a>
				</li>
				<li class="<?php if ($menu_disp == 'quality'){ echo "active";}?>">
				<a href="<?php echo BASE_URL; ?>quality">Quality</a>
				</li>
				<li class="<?php if ($menu_disp == 'gallery'){ echo "active";}?>">
				<a href="<?php echo BASE_URL; ?>gallery">Gallery</a>
				</li>
			</ul>
              </li>
			 

			 <?php /*?> <li class="<?php if ($menu_disp == 'events'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>events">Events</a>
			  </li><?php */?>
			  <!--<li class="<?php if ($menu_disp == 'Packages'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>services">Packages</a>
			  </li>--> 
			  <li class="<?php if ($menu_disp == 'services'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>services">Services</a>
			  </li>
			  <li class="<?php if ($menu_disp == 'test'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>test">Find a Tests</a>
			  </li>
			  <li class="<?php if ($menu_disp == 'packages'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>packages/">Packages</a>
			  </li>
			  <li class="custom-dropdown megamenu-dropdown <?php if ($menu_disp == 'technicalcapabilities'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>technicalcapabilities"><span>Technical Capabilities</span></a>
				<div class="fullwidth-dropdown">
				<div class="container">
				<div class="leftmenubar">
				<ul class="dropdown-inner">
					<li><a href="<?php echo BASE_URL; ?>technicalcapabilities#biochemistry" class="active menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/biochemist.jpg">Biochemistry</a></li>
					<li>
					<a href="<?php echo BASE_URL; ?>technicalcapabilities#microbiology" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/microbio.jpg">Microbiology
					</a>
					</li>
					<li>
					<a href="<?php echo BASE_URL; ?>technicalcapabilities#hematology" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/hematology.jpg">Hematology
					</a>
					</li>
					<li>
					<a href="<?php echo BASE_URL; ?>technicalcapabilities#histopathology" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/histo.jpg">
					Histopathology
					</a>
					</li>
					<li>
					<a href="<?php echo BASE_URL; ?>technicalcapabilities#molecular-biology" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/molbio.jpg">
					Molecular Biology
					</a>
					</li>
				</ul>
				<ul class="dropdown-inner">
					<li>
					<a href="<?php echo BASE_URL; ?>technicalcapabilities#genomics" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/genome.jpg">
					Genomics
					</a>
					</li>
					<li>
					<a href="<?php echo BASE_URL; ?>technicalcapabilities#personalized-medicine" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/persmed.jpg">Personalized Medicine
					</a>
					</li>
					<li>
					<a href="<?php echo BASE_URL; ?>technicalcapabilities#metabolomics" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/metabol.jpg">
					Metabolomics
					</a>
					</li>
					<li>
					<a href="<?php echo BASE_URL; ?>technicalcapabilities#proteomics" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/proteomics.jpg">
					Proteomics
					</a>
					</li>
					<li><a href="<?php echo BASE_URL; ?>technicalcapabilities#new-born-screening" class="menuhover" data-img="<?php echo BASE_URL; ?>static/assets/images/techcap/newborn.jpg">New Born Screening (NBS)</a></li>
				</ul>
				</div>
				<div class="menuimage-wraper">
					 
						<img src="<?php echo BASE_URL; ?>static/assets/images/techcap/biochemist.jpg" id="menuimage" class="img-responsive" alt="Neuberg Diagnostics">
					
				</div>
				</div>
				</div>
              </li>
			<?php /*?>  <li class="<?php if ($menu_disp == 'Testimonials'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>testimonials">Testimonials</a>
			  </li><?php */?>
			  
			  <li class="<?php if ($menu_disp == 'events' || $menu_disp == 'featured_stories' || $menu_disp == 'news_clipping'|| $menu_disp == 'blog' || $menu_disp == 'eventdetail'){ echo " active ";}?> dropdown">
                <a href="<?php echo BASE_URL; ?>events">Media</a>
				<ul class="dropdown-menu">
					<li class="<?php if ($menu_disp == 'events' || $menu_disp == 'eventdetail'){ echo "active";}?>">
					<a href="<?php echo BASE_URL; ?>events">Events</a>
					</li>
					<li class="<?php if ($menu_disp == 'blog'){ echo "active";}?>">
					<!--<a href="<?php //echo BASE_URL; ?>blog" target="_blank">Blog</a>-->
					<a href="https://neubergdiagnostics.com/blog/" target="_blank">Blog</a>
					</li>
				</ul>
              </li>
			  
			  <li class="<?php if ($menu_disp == 'contact_us'){ echo " active ";}?>">
                <a href="<?php echo BASE_URL; ?>contact-us">Contact Us</a>
			  </li>
			  
			  
             

        </ul>
      </div>
		</nav>
    </div>
	<div class="text-right header-right">
		<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
			<span class="sr-only">Toggle navigation</span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		  </button>
		  
        <ul class="list-inline">
     
          <li class="mobilesearch">
            <a href="javascript:void(0);" class="white-btn dropdown-toggle locationmodal">
              <span>
                <i class="fa fa-map-marker"></i>
              </span>
            </a>
          </li>
          <li class="location_dropdown">
            <?php
			if(isset($_SESSION['location'])&& $_SESSION['location']!=''){?>
              <a href="javascript:void(0);" class="locationmodal">
                <span>
                  <i class="fa fa-map-marker"></i>
                  <?php echo  $_SESSION['location_name']; ?> </span>
              </a>
              <?php } else{?>
              <a href="javascript:void(0);" class="locationmodal">
                <span>
                  <i class="fa fa-map-marker"></i> location</span>
              </a>
              <?php } ?>

            

          </li>

          <?php /* if (!isset($_SESSION['userID']) && $_SESSION['userID']== '') {?>

          <li class="dropdown">


            <a href="<?php echo BASE_URL; ?>login" class="white-btn">
              <span>
                <img src="<?php echo BASE_URL; ?>static/assets/images/user.png" class="img-responsive" alt="Neuberg">
              </span>
              <span class="btns-text">Login</span>
            </a>
            <!--<ul class="dropdown-menu">
              <li>
                <a href="<?php echo BASE_URL; ?>login">
                  <span>
                    <img src="<?php echo BASE_URL; ?>static/assets/images/user.png" class="img-responsive" alt="Neuberg">
                  </span>
                  <span>Customer Login</span>
                </a>
              </li>
            </ul>-->
          </li>
          <?php  } else {?>

          <li class="dropdown">


            <a href="#" class="white-btn dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
              <span>
                <img src="<?php echo BASE_URL; ?>static/assets/images/user.png" class="img-responsive" alt="Neuberg">
              </span>
              <span class="username-wraper btns-text">
                <?php echo $getProfile['firstname'];?>
              </span>
            </a>
            <ul class="dropdown-menu">
              <li>
                <a href="<?php echo BASE_URL; ?>profile">
                  <span>
                    <img src="<?php echo BASE_URL; ?>static/assets/images/user.png" class="img-responsive" alt="Neuberg">
                  </span>
                  <span>My Profile</span>
                </a>
              </li>
              <li>
                <a href="<?php echo BASE_URL; ?>logout">
                  <span>
                    <img src="<?php echo BASE_URL; ?>static/assets/images/user.png" class="img-responsive" alt="Neuberg">
                  </span>
                  <span>Logout</span>
                </a>
              </li>
            </ul>
          </li>



          <?php  } */ ?>
          <?php //if( $menu_disp == "packages" || $menu_disp == "mycart" || $menu_disp == "packages_details"){ ?>
     <!--     <li class="add_card">
            <a href="<?php //echo BASE_URL; ?>mycart" class="white-btn dropdown-toggle">
              <span>
                <img src="<?php //echo BASE_URL; ?>static/assets/images/cart.png" class="img-responsive" alt="Neuberg">
              </span>
              <span class="btns-text">Cart</span>


              <span class="add_count" id="add_count"><?php //if($getcartcount){ ?><?php //echo $getcartcount?><?php // } ?></span>

            </a>

          </li> -->
          <?php //}?>

          <li>
            <a href="javascript:void(0);" class="search-trig">
              <i class="fa fa-search"></i>
            </a>
          </li>

        </ul>
      </div>
	<div class="groupof">
		<a href="https://neubergdiagnostics.com/" target="_blank"><span>Group Of</span><span><img src="<?php echo BASE_URL; ?>static/assets/images/grpof.png" class="img-responsive" alt="Neuberg Minerva"></span></a>
	</div>
  </div>

</header>
<div id="dummyheader" class=""></div>


