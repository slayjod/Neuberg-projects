<?php include('includes/top.php'); ?>
<body class="innerPage errorpage">
<?php include('includes/header.php'); 

?>
<div id="dummyheader"></div>
  <section class="erropage-section">
    <div class="container">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
			
			<div class="black-title text-pink m-b-20">
             <?php if($getservice=='contact'){
				 $text='Thanks for contacting us! We will get in touch with you shortly.';
				 } else if($getservice=='services'){
					 $text='Thanks for the enquiry! We will get in touch with you shortly.';
					 } else if($getservice=='homevisit'){
						 
					$text='Thanks for booking the home visit! We will get in touch with you shortly.';
					 } 
					  else if($getservice=='homehealth'){
						 
					$text='Thanks for booking the home visit! We will get in touch with you shortly.';
					 }
					 else {$text='Thanks for spending your valuable time. <br/>We will reach you soon...';
					 }
			echo $text; 

			?>
			</div>
			
			
			<div class="p-t-20">
            <a href="<?php echo BASE_URL; ?>" class="common-btn goto-home">Go to homepage</a>
          </div>
			
          	<div class="black-title text-pink m-b-20">
            <br/><br/>
           Recent Posts
            <br/><br/>
            <iframe src="https://neubergdiagnostics.com/blog/posts.php" width="100%" height="300px" style="box-shadow: none;border: 0;"></iframe>
			</div>
			
    </div>
    </div>
  </section>

 <?php include('includes/footer.php'); ?>