<?php
class Labtest extends Controller {
	function index()
	{
	    $common=$this->loadModel('common_model');
		$usermodel=$this->loadModel('user_model');
	 
	
	 	$template = $this->loadView('labtest_view');
		
	 
		$template->render();		
		
	 
	}		

}

?>
