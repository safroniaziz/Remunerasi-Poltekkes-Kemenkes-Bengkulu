var oAuth2Siakad = {
	'url':'https://siakad.poltekkesbengkulu.ac.id/',
	'params':{
		'client_id':'23060001',
		'oAuth2':true,
		'mod':'form',
		'theme':'theme-1', /* theme-1 | theme-2 */
		'title':'Single Sign On SIAKAD',
	},
	'type':'all',
	'jquery':true,	// optional if you have jquery fill false
	'bootstrap':true,	// optione if you have bootstrap fill false
	/* data login dikirim ke server client / format data json -> simpan di database client untuk data yang dikirim di folder ini ../oAuth2SiakadCallback.php*/
	'url_callback':'https://siakad.poltekkesbengkulu.ac.id/application/client-api-siakad/oAuth2SiakadCallback.php',
	
}