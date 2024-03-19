<?php
    $data = $_POST['pic'];
	$worker = $_POST['worker'];	
    list($type, $data) = explode(';', $data);
    list(, $data)      = explode(',', $data);
    $data =  str_replace(' ','+',$data);
	$data = base64_decode($data);

    $not_exists = true;
    $not_exists2 = true;
    $iteration = 1;
    $counter = 1;

    $date = date_create();
    $date =  date_timestamp_get($date);
    $to_write = $date . '-'. $action;


 

    while($not_exists){

        if (!file_exists('./server/user_logs/'.$worker.'_'.$iteration)) {
            mkdir('./server/user_logs/'.$worker.'_'.$iteration, 0777, true);
        }

        $file = './server/user_logs/'.$worker.'_'.$iteration.'.txt';
        if (file_exists($file)){
            $last_mod = filemtime($file);
            $cur_time = time();
            $time_since_last_mod = ($cur_time - $last_mod)/60;
            if ($time_since_last_mod > 20){
                $iteration += 1;
                if ($iteration == 100){
                    return;
                }
            }
            else{
                $not_exists = false;
            }
        }
        else{
            $not_exists = false;
        }
    }

    while($not_exists2){
        $file = './server/user_logs/'.$worker.'_'.$iteration.'/'.$counter.'.png';
        if (file_exists($file)){
            $counter += 1;
        }
        else{
            $not_exists2 = false;
        }
    }

    file_put_contents('./server/user_logs/'.$worker.'_'.$iteration.'/'.$counter.'.png', $data);
    die;
?>