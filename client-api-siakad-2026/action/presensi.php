<?php 
$parameter = array(
	'action'=>'absensi.get',
	'thsms'=>'20261',	// tahun akademik
	'kdjen'=>'E',		// kode jenjang
	'kdpst'=>'48401',	// kode prodi
	'id_kls'=>'', 	// id kelas perkuliahan 20252C74230HKI-1B1401206',	
	'kodemk'=>'F510424',	// by Kode B1401206',	
	'nodos'=>'',	// optional by dosen
	'date1'=>'',	// optional rentang tanggal mulai Y-m-d
	'date2'=>'',	// optional rentang tanggal akhir Y-m-d
	'offset'=>'',		// mulai data dari 0 / 10 (Optional)
	'limit'=>'',		// batas (Optional)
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


$response = _curl_api($config['url'], json_encode($data));
?>