<?php 
$worker =  $_POST['worker'];
$data = $_POST['json'];
$image = $_POST['img_no'];
$date = date_create();
$date =  date_timestamp_get($date);
$to_write = $date . '~#'.$worker.'~#'.$image.'~#'. $data;

$file = './server/survey/'.$date.'.txt';
$fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
fwrite($fp, PHP_EOL);
fwrite($fp, $to_write);
fclose($fp);  
?>