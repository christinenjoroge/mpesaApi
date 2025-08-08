<?php
// Your sandbox credentials 
$consumerkey='26lowWiL8Z6Yta9pwyA7kpaGIh9cpYv0NNPuCNSYba4BlUUr';
$consumersecret='qDBs1vBdby1DRXfvQecndq7W2CsEFAznZlhRneLoH13NwU3AmO73j3dAYVSSSw2T';

// Daraja sandbox url for accesstoken 
$access_token_url='https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

//set headers
$headers =['Content-Type: application/json;charset=utf8'];

// initialize cURL
$curl= curl_init($access_token_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HEADER, false);
curl_setopt($curl, CURLOPT_USERPWD, $consumerkey.':'.$consumersecret);

// execute and get the response 
$response = curl_exec($curl);
$status=Curl_getinfo($curl,CURLINFO_HTTP_CODE);

 $result =json_decode($response);
 echo $access_token = $result->access_token;
curl_close($curl);

?>