<?php 
date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL);
ini_set('display_errors',1);

include_once 'aes.funct.php';
include_once 'curl.api.php';
include_once 'config_callback.php';

$parameter = array(
	'action'=>'oAuthToken',
	'token'=>(isset($_GET['token']) ? $_GET['token'] : ''),
);
$hashed_string = aes_encrypt(
	json_encode($parameter),
	$config['client_id'],
	$config['version'],
	$config['secret_key']
);
$data = array(
	'client_id' => $config['client_id'],
	'data' => $hashed_string,
);


echo '<div style="margin-bottom:14px">
Url Akses: '.$config['url'].'<br />';
echo '</div>';
$response = _curl_api($config['url'], json_encode($data));

echo '<textarea style="width:100%;height:100px;">';
echo $response;
echo '</textarea>';
echo '<hr />';
echo '<pre>';
print_r(json_decode($response,true));
?>