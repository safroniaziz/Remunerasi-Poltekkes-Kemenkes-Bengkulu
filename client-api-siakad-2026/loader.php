<?php 

if (!defined('loader_api_siakad')) {
	define('loader_api_siakad',1);
	date_default_timezone_set('Asia/Jakarta');

	error_reporting(E_ALL);
	ini_set('display_errors',1);

	$arr_menu = array(
		'oAuth2'=>'Login System V2',
		'config'=>'Get Konfigurasi seperti Tahun Akademik Aktif',
		'referensi'=>'Data Referensi',
		'prodi'=>'Data Prodi',
		'dosen'=>'Data Dosen',
		'matakuliah'=>'Data Mata Kuliah',
		'ruang'=>'Ruang Kuliah',
		'jam'=>'Jam Kuliah',
		'kelasperkuliahan'=>'Kelas Perkuliahan',
		'pesertakuliah'=>'Peserta Kuliah',
		'pesertakuliah~2'=>'Kelas Perkuliahan Mode Array',
		'presensi'=>'Data Presensi',
	);
}
?>