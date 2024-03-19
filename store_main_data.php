<?php
$worker = $_POST['worker'];
$data = $_POST['json'];
$image = $_POST['img_no'];
$job = $_POST['job_no'];
$iteration = $_POST['iteration'];
$user_iteration = $_POST['user_it'];
$mean_iou = $_POST['mean_iou'];

$points_inside = intval($_POST['points_inside']);
$points_outside = intval($_POST['points_outside']);
$sum_points = $points_inside + $points_outside;
$ratio = bcdiv($points_inside, $sum_points, 3);

$date = date_create();
$date = date_timestamp_get($date);
$to_write = $date . '-' . $image . '-' . $worker . '-' . $data;

// store actual content
$file = './results/' . $image . "-" . $job . "-" . $iteration . '.txt';
$fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
fwrite($fp, PHP_EOL);
fwrite($fp, $to_write);
fclose($fp);

// set finished flag
if ($user_iteration == 5) {
    $file = './results/' . $image . "-" . $job . '.txt';
    $fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
    fwrite($fp, PHP_EOL);
    fwrite($fp, 'done');
    fclose($fp);

    // save payment
    $file = './server/payment/payment.txt';
    $fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
    fwrite($fp, PHP_EOL);
    if ($mean_iou > 0.6) {
        fwrite($fp, $worker . ',yes,' . $mean_iou);
    } else {
        fwrite($fp, $worker . ',no,' . $mean_iou);
    }
    fclose($fp);
}

if (is_nan($ratio) || ($ratio < 0.75)) {
    // create log file for user
    $file = './server/user_logs/payment/no/' . $worker . '__' . round(floatval($f1), 2) . '.txt';
    $fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
    fwrite($fp, PHP_EOL);
    fwrite($fp, $date . ',' . $worker . ',' . $image . "-" . $job . "-" . $iteration);
    fwrite($fp, ',ratio,' . $ratio . ',inside,' . $points_inside . ',outside,' . $points_outside);
    fclose($fp);

    // add userdata to general overview
    $file = './server/user_logs/payment/all.txt';
    $fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
    fwrite($fp, PHP_EOL);
    fwrite($fp, $date . ',' . $worker . ',no,' . $image . "-" . $job . "-" . $iteration);
    fwrite($fp, ',ratio,' . $ratio . ',inside,' . $points_inside . ',outside,' . $points_outside);
    fclose($fp);
} else {
    // create log file for user
    $file = './server/user_logs/payment/yes/' . $worker . '__' . round(floatval($f1), 2) . '.txt';
    $fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
    fwrite($fp, PHP_EOL);
    fwrite($fp, $date . ',' . $worker . ',' . $image . "-" . $job . "-" . $iteration);
    fwrite($fp, ',ratio,' . $ratio . ',inside,' . $points_inside . ',outside,' . $points_outside);
    fclose($fp);

    // add userdata to general overview
    $file = './server/user_logs/payment/all.txt';
    $fp = fopen($file, (file_exists($file)) ? 'a' : 'w');
    fwrite($fp, PHP_EOL);
    fwrite($fp, $date . ',' . $worker . ',yes,' . $image . "-" . $job . "-" . $iteration);
    fwrite($fp, ',ratio,' . $ratio . ',inside,' . $points_inside . ',outside,' . $points_outside);
    fclose($fp);
}
