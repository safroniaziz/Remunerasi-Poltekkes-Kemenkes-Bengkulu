Anda Dapat Akses Link Sample OAuth2 dan terdapat di folder "oAuth2Client" 
<a href="https://siakad.poltekkesbengkulu.ac.id/application/client-api-siakad/oAuth2Client/index.html" target="_blank"> Klik Disini Untuk Akses Langsung </a>
<br /><br />
Skrip sample itu tidak dapat bekerja di localhost, harus di web server online.
<hr />
<textarea style="width:100%;height:200px;"><?php echo file_get_contents('oAuth2Client/index.html'); ?></textarea>

<br />
<b>Pada Tag HTML anda wajib menyertakan TAG : </b><br />
<input type="text" value='<div class=container-fluid id=oAuth2Siakad></div>' style="width:100%;">
<hr />
Pada Folder oAuth2Client terdapat 3 file: 
<ul>
<li>oAuth2ClientSiakad.css untuk kustom css</li>
<li>oAuth2ClientSiakad.js untuk Konfigurasi Client Akses Login</li>
<li>dan skrip remote <input type="text" value='<script src="https://siakad.poltekkesbengkulu.ac.id/application/js/oAuth2/"></script>' style="width:100%;"></li>
</ul>

<h2 >Example:</h2>
<iframe src="oAuth2Client/index.html" frameborder="0" width="100%" height="800"></iframe>