<?php 

$parameter = array(
	'action'=>'referensi',
	'key'=>'jabatan-struktural', 
		// jenjang-studi
		// status-dosen | status-mahasiswa 
		// jabatan-struktural | jabatan-fungsional | ikatan-kerja		
		//	matakuliah-wajib	(Wajin / Pilihan)
		//	matakuliah-kolompok (Jenis Kelompok MK)
		//	matakuliah-jeniskurikulum (Jenis Kurikulum)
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