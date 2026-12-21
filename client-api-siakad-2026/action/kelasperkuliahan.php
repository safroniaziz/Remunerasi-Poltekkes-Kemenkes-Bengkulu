<?php 
$parameter = array(
	'action'=>'kelasperkuliahan',
//	'thsms'=>'20222',	// Tahun Akademik (5 digit angka)
//	'kdjen'=>'D',		// Kode Jenjang 
//	'kdpst'=>'39304',		// Kode Prodi
/*
	'kdkmk'=>'',		// Search Kode MK (Optional) array (Optional)
	'id_kls'=>'',		// search ID Kelas Perkuliahan | can string or */
	'thsms'=>'20222',
	'kdjen'=>'D',
	'kdpst'=>'39304',
//	'nodos'=>'39304010',
	'kodemk'=>'',		// Search Kode MK (Optional) array (Optional)
//	'id_kls'=>'20221E15401IIIBD.5.310',	
	'kelas_kuliah'=>'',	// Search Kelas (Optional) 
	'kelas_prodi'=>'',	// Search Kelas Prodi (Reguler atau Karyawan - Kode dapat dilihat di get Prodi) (Optional) 
//	'sks_mk'=>array('praktikum'),	// teori | praktikum | praktikum_lapangan | simulasi [ dapat diisi array('teori','praktikum') atau hanya praktikum saja isiannya ] (Optional) 
	'search'=>'',		// Search Kode Mata Kuliah / Nama Mata Kuliah Sesuai (Optional)
	'offset'=>'0',		// Search Kode Mata Kuliah / Nama Mata Kuliah Sesuai (Optional)
	'limit'=>'10',		// Search Kode Mata Kuliah / Nama Mata Kuliah Sesuai (Optional)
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