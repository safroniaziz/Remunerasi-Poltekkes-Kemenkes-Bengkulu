<?php 

$parameter = array(
	'action'=>'config',
	'key'=>'thsms', // key default tahun akademik berjalan
);

$hashed_string = aes_encrypt(
	json_encode($parameter),
	$config['client_id'],
	$config['version'],
	$config['secret_key'],
);

$data = array(
	'client_id' => $config['client_id'],
	'data' => $hashed_string,
);

$response = _curl_api($config['url'], json_encode($data));
?>