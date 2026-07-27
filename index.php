<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenkins Auto Deployment</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            text-align:center;
            margin-top:100px;
        }

        .container{
            width:600px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        h1{
            color:#0078D7;
        }

        p{
            font-size:18px;
        }

        .time{
            color:green;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>rafan</h1>

    <p>This PHP application is deployed automatically using Jenkins.</p>

    <p class="time">
        <?php
            date_default_timezone_set("Asia/Kolkata");
            echo "Server Time: " . date("d-m-Y h:i:s A");
        ?>
    </p>

</div>

</body>
</html>