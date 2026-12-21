<?php 
$parameter = array(
	'action'=>'pesertakuliah',
	'thsms'=>'20222',
	'id_kls'=>'20222D3930427-16LLUC621',	
	'search'=>'',					// Search NIM / Nama Sesuai (Optional)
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