<?php
if(isset($_GET['id']))
{
$var_1 = $_GET['id'];
	
$dir = "../uploads/resume/"; // trailing slash is important
$file = $dir . $var_1;

if (file_exists($file))
    {
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
	header('Content-Type: application/pdf');
    header('Content-Type: application/vnd.ms-excel');
	header('Content-Type: application/vnd.ms-powerpoint');
    header('Content-Disposition: attachment; filename='.basename($file));
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($file));
    ob_clean();
    flush();
    readfile($file);
    exit;
    }
} //- the missing closing brace
?>