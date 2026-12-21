<?php 
$parameter = array(
	'action'=>'pesertakuliah',
	'thsms'=>'20261',
		// Tahun Akademik (5 digit angka) (Wajib) - update sesuai thsms aktif
	'id_kls'=>array('GANTI_ID_KLS_1','GANTI_ID_KLS_2'),
		// ID Kelas Perkuliahan | can string or array (Wajib) - ambil dari response kelasperkuliahan
	'search'=>'',					
		// Search NIM / Nama Sesuai (Optional)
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