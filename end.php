<?php
$number_of_imgs = 20;
$number_of_jobs = 5;
$shortest_time = 99999999;
for ($in = 1; $in <= $number_of_imgs; $in++) {
    for ($it = 1; $it <= $number_of_jobs; $it++) {
        $file_to_check1 = "results/" . $in . "-" . $it . ".txt"; // Set for path/folder to check !
        $existing = file_exists($file_to_check1);
        if ($existing) {
            $last_mod = filemtime($file_to_check1);
            $cur_time = time();
            $time_since_last_mod = ($cur_time - $last_mod) / 60;
            if ($time_since_last_mod < $shortest_time) { // to be set=number of images per job and waiting time
                $shortest_time = $time_since_last_mod;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>No free slots</title>

  <style>
    body {
      background-color: #f1f1f1;
      font-family: Arial, Helvetica, sans-serif;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 20px);
      color: #222;
      padding: 10px;
      margin: 0;
    }

    span {
      font-size: 50px;
    }

    h1 {
      font-size: 36px;
    }

    h2 {
      font-size: 22px;
    }

    p {
      box-shadow: 0 0 3px 0 rgba(0, 0, 0, 0.5);
      padding: 20px 15px;
      border-radius: 15px;
      background-color: white;
      color: black;
      font-size: 20px;
      user-select: all;
      word-break: break-all;
    }
  </style>

</head>

<body>
  <span>⏳</span>
  <h1>No free campaign slots, please try again later...</h1>
  <h2>Next job will be available in approx. <?php echo round(20 - $shortest_time, 1) ?> minutes.</h2>
</body>