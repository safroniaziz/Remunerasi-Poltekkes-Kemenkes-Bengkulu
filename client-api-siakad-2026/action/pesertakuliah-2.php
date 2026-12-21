<?php 
$parameter = array(
	'action'=>'pesertakuliah',
	'thsms'=>'20222',				
		// Tahun Akademik (5 digit angka) (Wajib)
	'id_kls'=>array('20222D3930427-16LLUC621','20222D3930427-16LLUB613'),	
		// ID Kelas Perkuliahan | can string or array (Wajib)
	'search'=>'',					
		// Search NIM / Nama Sesuai (Optional)
);

$hashed_string = ApiEnc::encrypt(
	$parameter,
	$config['client_id'],
	$config['version'],
	$config['secret_key']
);
$data = array(
	'client_id' => $config['client_id'],
	'data' => $hashed_string,
);


$response = _curl_api($config['url'], json_encode($data));
?>