<?php 
$parameter = array(
	'action'=>'matakuliah',
	'thsms'=>'20262',	// Tahun Akademik (5 digit angka)
	'kdjen'=>'D',		// Kode Jenjang
	'kdpst'=>'14301',		// Kode Prodi (14301 = STr Keperawatan)
	'kdkmk'=>'',		// Search Kode MK (Optional) | can string or array (Optional)
	'id_mk'=>'',		// search ID MK Perkuliahan | can string or array (Optional)
	'search'=>'',		// Search Kode Mata Kuliah / Nama Mata Kuliah Sesuai (Optional)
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