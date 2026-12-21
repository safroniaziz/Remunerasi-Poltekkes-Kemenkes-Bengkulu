<?php
// Copy file ini jadi config.php lalu isi credential sesuai pemberian admin siakad.
// JANGAN commit config.php ke git (sudah di .gitignore).

$config = array(
	'url'        => 'https://siakad.poltekkesbengkulu.ac.id/application/api/index.php',
	'client_id'  => 'ISI_CLIENT_ID',
	'version'    => '1.0',
	'secret_key' => 'ISI_SECRET_KEY',
);
