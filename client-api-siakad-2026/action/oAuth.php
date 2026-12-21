<?php 
$modulid = isset($_POST['modulid']) ? $_POST['modulid'] : 'all';
$userid = isset($_POST['userid']) ? $_POST['userid'] : '';
$password = isset($_POST['keypass']) ? $_POST['keypass'] : '';

echo '<form method="post">';
echo '<div style="margin-bottom:10px;">Modul ID <input type="text" name="userid" value="'.$modulid.'" size="50"></div>';
echo '<div style="margin-bottom:10px;">User ID <input type="text" name="userid" value="'.$userid.'" size="100"></div>';
echo '<div style="margin-bottom:10px;">Password <input type="password" name="keypass" value="'.$password.'" size="100"></div>';
echo '<div style="margin-bottom:10px;"><input type="submit" name="SLOGIN" value=" LOGIN "></div>';
echo '</form>';

$response = '';
if ($userid!='' && $password!='') {
	$parameter = array(
		'action'=>'oAuth',
		'modulid'=>($modulid=='' ? 'B' : $modulid),
		'userid'=>$userid,
		'password'=>$password,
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

	if (isset($parameter['password'])) {
		$parameter['password'] = '*******';
	}
	echo '<h2>Request Spesifik data ke Kampus</h2>';
	echo '<ol>';
	echo '<li>URL : '.$config['url'].'</li>';
	echo '<li>Input Params : '.json_encode($parameter).'</li>';
	echo '<li>hash tring diatas dengan Client_id = '.$config['client_id'].', version = '.$config['version'].', keysecret = '.substr($config['secret_key'],0,5).'*****.<hr />Hasil Hashing String: '.$hashed_string.'</li>';
	echo '<li>Request URL Ke '.$config['url'].' dan post raw data: '.json_encode($data).'</div>';
	echo '</ol>';


	echo $response = _curl_api($config['url'], json_encode($data));

	$result_data = json_decode($response,true);
	echo '<h2>Hasil</h2>';
	echo $response.'<hr />';
	if (is_array($result_data)) {
		echo '<pre>';
		print_r($result_data);
		echo '</pre>';
	} else echo 'Tidak ADA response';
}
?>