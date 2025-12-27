<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
   
                
	<?php if($menu_disp == "iona"){?>
	<title>IONA 2018</title>
	<?php  } else if(!empty($headcss)){ 
	
	 echo $headcss; 
	 
	 } else {?>
	 <title>Neuberg Diagnostics Laboratory | Lab system and digital vehicle tracking</title>
     <meta name="description" content="Neuberg Diagnostics (Middle East) functions on state of the art equipments & technology, backed by experienced medical professionals and time tested processes that ensure high accuracy and quality of reporting."/>
	 <?php } ?>
  
	<meta property="og:site_name" content="Neuberg Diagnostics">
	<meta property="og:title" content="Neubergdiagnostics Middle East | Enhance Lives with Holistic Healthcare" />
	<meta property="og:description" content="Neuberg Diagnostics (Middle East) functions on state of the art equipments & technology, backed by experienced medical professionals and time tested processes that ensure high accuracy and quality of reporting." />
	<meta property="og:image" content="<?php echo BASE_URL; ?>static/assets/images/logo.png">
	<meta property="og:type" content="website" />
    
    <link rel="shortcut icon" type="image/png" href="<?php echo BASE_URL; ?>static/assets/images/favicon.png"/>
    

	
	<?php if($menu_disp == "mycart" || $menu_disp == "lab_details" || $menu_disp == "profile" || $menu_disp == "guestcheckout"){?>
	  <!--custom css for material datetime picker -->
    <link href="<?php echo BASE_URL; ?>static/assets/date-picker/icon.css" rel="stylesheet">
         <link type="text/css" href="<?php echo BASE_URL; ?>static/assets/js/select2/select2.min.css" rel="stylesheet" />	
    <link href="<?php echo BASE_URL; ?>static/assets/date-picker/material-datetime-picker.css" rel="stylesheet">
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" integrity="sha512-H9jrZiiopUdsLpg94A333EfumgUBpO9MdbxStdeITo+KEIMaNfHNvwyjjDJb+ERPaRS6DpyRlKbvPUasNItRyw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	
    <!--custom css for material datetime picker -->
	<?php } ?>
		
   	<link href="<?php echo BASE_URL; ?>static/assets/css/style-index.css" rel="stylesheet">
	<style>
	body{
	    top: 0px !important;
	}
	body.loading:before {
    content: "";
    display: inline-block;
    width: 100%;
    height: 100%;
    position: fixed;
    top: 0;
    left: 0;
    background-color: white;
    z-index: 3333;
}
#google_translate_element{
    float:right;
    border-radius: 30px;
    overflow: hidden;
}
.goog-te-gadget-simple{
    background-color: #f7941e !important;
    border: none !important;
    padding: 5px;
    height: 29px;
    line-height: 23px;
    width: 150px;
    text-align: left;
}
.goog-te-gadget-simple>span, .goog-te-gadget-simple>span a{
    width: 100%;
}
.goog-te-gadget-simple>span a{
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0px 20px 0px 10px;
}
.goog-te-menu2, .goog-te-menu-frame table {
    width: 150px !important;
}
.goog-te-gadget-simple .goog-te-menu-value span{
    color: #FFF !important;
}
.goog-te-gadget-simple .goog-te-menu-value span{border-left: none !important;}
img.goog-te-gadget-icon, .goog-te-gadget-simple .goog-te-menu-value img, iframe.goog-te-banner-frame{
    display: none;
}
	</style>
	<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
	<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages : 'ar,en', layout: google.translate.TranslateElement.InlineLayout.SIMPLE}, 'google_translate_element');
}
</script>
    
    <!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-157446416-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-157446416-1');
</script>


</head>
