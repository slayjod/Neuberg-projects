<?php 
				
			include_once "session.php";
			$time=time();
			
			Logoutadmin($db);
				
			session_destroy();
			
			header("Location:index.php?err=lo");
			exit;
		
?>