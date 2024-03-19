<?php 
$worker = $_POST['worker'];
$image = $_POST['img_no'];
$date = date_create();
$date =  date_timestamp_get($date);
$to_write = $image . '-'.$worker.'-'. $date;

$file = './server/main/skip.txt';
$fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
fwrite($fp, PHP_EOL);
fwrite($fp, $to_write);
fclose($fp);  
?>