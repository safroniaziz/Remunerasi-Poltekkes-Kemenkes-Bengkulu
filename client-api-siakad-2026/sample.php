<?php 

include_once dirname(__FILE__).'/loader.php';
include_once dirname(__FILE__).'/aes.funct.php';
include_once dirname(__FILE__).'/curl.api.php';
include_once dirname(__FILE__).'/config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

$data_sample = array();
$data_sample = isset($config['sample']) ? $config['sample'] : array();

echo '<div style="float:left;width:25%; border-right:1px solid #ccc;padding-right:1%;">';
echo '<ul>';
foreach ($arr_menu as $k=>$v) {
	if ($k==$action) {
		echo '<li><a href="?action='.$k.'"><b>'.$v.'</b></a></li>';
	} else {
		echo '<li><a href="?action='.$k.'">'.$v.'</a></li>';
	}
}
echo '</ul>';
echo '</div>';

echo '<div style="float:right;width:73%;">';
if ($action!='' && file_exists('action/'.$action.'.php')) {
	include_once 'action/'.$action.'.php';
	if (isset($response)) {
		echo '<textarea style="width:100%;height:100px;">';
		echo $response;
		echo '</textarea>';
		echo '<hr />';
		echo '<pre>';
		print_r(json_decode($response,true));
	}
}
echo '</div>';

?>