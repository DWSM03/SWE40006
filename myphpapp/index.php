<?php
// myphpapp/index.php
// Simple app to prove this is your work for Task 3.3
$appName = "Dulan PHP App";
$today = date("l, d F Y H:i:s");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"/>
  <title><?php echo $appName; ?></title>
</head>
<body>
  <div style="text-align:center; margin-top:40px;">
    <h1><?php echo "Hello from PHP, Dulan!"; ?></h1>
    <p>This site was deployed for SWE40006 Task 3.3.</p>
    <p>Server time: <strong><?php echo $today; ?></strong></p>
  </div>
</body>
</html>
