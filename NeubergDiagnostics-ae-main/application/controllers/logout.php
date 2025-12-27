<?php
class logout extends Controller {	
	function index()
	{		
	     session_regenerate_id(); 
		 session_destroy();			
		 	
		 header("Location:".BASE_URL."");
		 exit;						
	}	
}

?>
