<?php
$Campaign_id = $_GET["campaign"] ?? "demo_campaign";
$Worker_id = $_GET["worker"] ?? "demo_worker";
$Rand_key = $_GET["rand_key"] ?? "demo_key";
$My_secret_key = "2a0f6d1b74e582f9ee21c8e899bb014163431b1491255737db06bb587703cfcf";
$String_final = $Campaign_id . $Worker_id . $Rand_key . $My_secret_key;
$vcode_for_proof = "mw-" . hash("sha256", $String_final);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VCODE</title>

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
            max-width: 720px;
        }
    </style>

</head>

<body>
    <span>ℹ️</span>
    <h1>Demo build – proof codes disabled</h1>
    <h2>The live campaign showed a unique crowdsourcing platform proof code on this screen.</h2>
    <p>
        For this public demo the backend that tracked worker IDs and generated proof codes remains offline, so no
        personal identifiers or results ever leave your browser session.
    </p>
</body>

</html>