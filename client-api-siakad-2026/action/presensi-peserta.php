<?php 
$parameter = array(
	'action'=>'absensi.peserta',
	'id_kls'=>'20252C74230HKI-1B1401206', 	// id kelas perkuliahan 20252C74230HKI-1B1401206 or array	
	'pertemuanke'=>array(),		// value only or array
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


$response = _curl_api($config['url'], json_encode($data),'');
?>