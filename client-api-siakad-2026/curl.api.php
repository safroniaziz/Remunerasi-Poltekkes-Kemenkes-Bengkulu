<?php 
function _curl_api($url, $post = '', $options = '') {
	$header = array();
	if ($options!='' && is_array($options)) {
		if (isset($options['header'])) {
			foreach ($options['header'] as $v)
				$header[] = $v;
		}
	} else {
		$header[] = 'Content-Type: application/json';
		$header[] = "Accept-Encoding: gzip, deflate";
		$header[] = "Cache-Control: max-age=0";
		$header[] = "Connection: keep-alive";
		$header[] = "Accept-Language: en-US,en;q=0.8,id;q=0.6";
	}
	
	if (function_exists('curl_init')) {
		
	} else die('modul curl php not loaded');
	
	$ch = curl_init();
	$curl_options = array(
		CURLOPT_URL=>$url,
		CURLOPT_HTTPHEADER=> $header,
		CURLOPT_HEADER=>(isset($options['HEADER']) ? $options['HEADER'] : false),
		CURLOPT_RETURNTRANSFER=>(isset($options['RETURNTRANSFER']) ? $options['RETURNTRANSFER'] : true),
		CURLOPT_FOLLOWLOCATION=>(isset($options['FOLLOWLOCATION']) ? $options['FOLLOWLOCATION'] : true),
		CURLOPT_ENCODING=>(isset($options['ENCODING']) ? $options['ENCODING'] : true),
		CURLOPT_TIMEOUT=>(isset($options['TIMEOUT']) ? $options['TIMEOUT'] : 30),
		CURLOPT_MAXREDIRS=>(isset($options['MAXREDIRS']) ? $options['MAXREDIRS'] : 10),
		CURLOPT_USERAGENT=>(isset($options['USERAGENT']) ? $options['USERAGENT'] : "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/37.0.2062.120 Safari/537.36"),
		CURLOPT_HTTP_VERSION=>(isset($options['HTTP_VERSION']) ? $options['HTTP_VERSION'] : CURL_HTTP_VERSION_1_1),
	);
	if (substr($url,0,5)=='https') {
		$curl_options[CURLOPT_SSL_VERIFYPEER] =  false;
		$curl_options[CURLOPT_SSL_VERIFYHOST] =  false;
	}
	if (isset($options['NOBODY'])) {
		$curl_options[CURLOPT_NOBODY] = $options['NOBODY'];

	}
	if (isset($options['VERBOSE'])) {
		$curl_options[CURLOPT_VERBOSE]=$options['VERBOSE'];
	}
	if (isset($options['AUTOREFERER'])) {
		$curl_options[CURLOPT_AUTOREFERER]=$options['AUTOREFERER'];
	}
	if (isset($post) && $post<>'')
	{
		if (isset($verb)) {
			$curl_options[CURLOPT_CUSTOMREQUEST] = $verb;
		} else
			$curl_options[CURLOPT_POST] = true;
		$curl_options[CURLOPT_POSTFIELDS] = $post;
	}
	@curl_setopt_array($ch,$curl_options);

	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

	$rs = curl_exec($ch);
	$statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	if ($statusCode<>200) {
		curl_close($ch);
		return '{"status":"990","message":"Url Tidak Valid"}';
	} else
	if(empty($rs)){
//		var_dump($rs, curl_error($ch));
		
		curl_close($ch);
		return '{"status":"997","message":"emptydata"}';
	}
	curl_close($ch);
	return $rs;
}
?>