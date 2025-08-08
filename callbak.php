<?php
header ('Content-Type:application/json');
// Receive the JSON POST data from M-Pesa
$stkCallbackResponse = file_get_contents('php://input');

$logfile = "Mpesastkresponse.json";
$log = fopen($logfile, "a");
fwrite($log, $stkCallbackResponse);
fclose($log);