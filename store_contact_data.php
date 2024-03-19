<?php 
$data = $_POST['json'];
$uniqid = uniqid();
$file = './server/contact/'.$uniqid.'.txt';
$fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
fwrite($fp, PHP_EOL);
fwrite($fp, $data);
fclose($fp);  
?>