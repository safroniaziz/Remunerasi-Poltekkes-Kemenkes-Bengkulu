1. sample.php adalah link contoh petunjuk penggunaan
2. cara penggunaan client api

/* prepare */
// include enkripsi dengan aes
include_once 'aes.funct.php';
// include curl remote api
include_once 'curl.api.php';
// config url dan secret key nya
include_once 'config.php';

include action/{sesuai modulnya}
	- mahasiswa
	- login
	- dosen dll

3. contoh dosen

$parameter = array(
	'action'=>'dosen',
	'nodos'=>array('0725118603','DSNL0031'),
	'search'=>'',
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

4. Khusus untuk Login V2 (lebih aman), perlu setting konfigurasi javascript
	[PERHATIAN SISTEM V2 INI TIDAK BISA DIJALANKAN DI LOCALHOST / HARUS DI HOSTING TEMPAT APLIKASI PIHAK KETIGA, KARENA SISTEM LOGIN BERDASAR index,html dengan javascript, dan terkena privilege CROSS ORIGIN DARI BROWSER (inspect element nanti ada errornya klo dari localhost)]

	- buka file oAuth2Client/index.html
		{isi nya dapat di copy di embed kan di skrip login di aplikasi pihak ketiga / sicakep }
	- buka file oAuth2Client/oAuth2ClientSiakad.js
	- pada config 'url_callback':'https://siakad.poltekkesbengkulu.ac.id.ac.id/application/api/client-api-siakad/oAuth2SiakadCallback.php'
		{ini adalah alamat callback menerima token dari login yang berhasil, token di eksekusi di file itu, mendapat informasi data dosen / mahasiswa, kemudian di eksekusi sbg sesi login di aplikasi sicakep }
	- alamat diatas disesuaikan seusai tempat hosting sicakep / pihak ketiga