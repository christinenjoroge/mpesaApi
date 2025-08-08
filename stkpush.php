<?php
// include the access token file 
include 'accesstoken.php';
date_default_timezone_set('Africa/Nairobi');
$processrequesturl='https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';
$callbackurl= 'https://furniture.christine.co.ke/Darajaapp/callback.php';
$passkey='bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919';
$BusinesShortcode='174379';
$Timestamp=date('YmdHis');
// Encript Data to get password 
$password=base64_encode($BusinesShortcode.$passkey.$Timestamp);
$phone = '254707714158';
$money = '1';
$PartyA = $phone;
$PartyB= $BusinesShortcode;
$AccountReference='Furniture';
$TransactionDesc='stkpush test';
$Amount= $money;
$stkpushheader=['Content-Type:application/json','Authorization: Bearer '  .$access_token];
// intiate the curl
$curl=curl_init();
curl_setopt($curl, CURLOPT_URL, $processrequesturl);
curl_setopt($curl, CURLOPT_HTTPHEADER, $stkpushheader);
$curl_POST_data= array(
    // fill in the request payments valid values 
    'BusinessShortCode' => $BusinesShortcode,
    'Password'  => $password,
    'Timestamp'=>  $Timestamp,
    'TransactionType'=> 'CustomerPayBillOnline',
    'Amount'=> $Amount,
    'PartyA' => $PartyA,
    'PartyB' => $PartyB,
    'PhoneNumber' => $PartyA,
    'CallBackURL'=> $callbackurl,
    'AccountReference'=> $AccountReference,
    'TransactionDesc'=> $TransactionDesc,
    
);

$data_string= json_encode($curl_POST_data);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data_string);
$curl_response=curl_exec($curl);

echo "$curl_response";