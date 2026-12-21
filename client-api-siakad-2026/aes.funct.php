<?php 
function aes_encrypt( $string, $client_id,$version,$secret_key) {
    $secret_iv = $secret_key.$version.$client_id;
    $output = false;
    $encrypt_method = "AES-256-CBC";
    $key = substr(hash( 'sha256', $secret_key),0,32);
    $iv =  substr(hash( 'sha256', $secret_iv),0, 16 );
		
	$string_time = date('Y-m-d H:i:s').':'.$secret_key;
	$output_rand = base64_encode( openssl_encrypt( $string_time, $encrypt_method, $key, 0, $iv ) );
	
    $key = hash( 'sha256', md5($secret_key.$output_rand));
	$output = base64_encode( openssl_encrypt( $string, $encrypt_method, $key, 0, $iv ) );
    return $output_rand.':'.$output;
}

?>