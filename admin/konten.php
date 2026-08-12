<?php
$module = $_GET['module'];
if ($module == 'dimensi'){
	include "modul/mod_dimensi/dimensi.php";
}
elseif ($module == 'input_dimensi'){
	include "modul/mod_dimensi/input_dimensi.php";
}
elseif ($module == 'variabel'){
	include "modul/mod_variabel/variabel.php";
}
elseif ($module == 'input_variabel'){
	include "modul/mod_variabel/input_variabel.php";
}
elseif ($module == 'survey'){
	include "survey.php";
}
elseif ($module == 'komentar'){
	include "komentar.php";
}
elseif ($module == 'hasil'){
	include "modul/mod_report/hasil.php";
}
elseif ($module == 'kenyataan'){
	include "modul/mod_kenyataan/kenyataan.php";
}
elseif ($module == 'harapan'){
	include "modul/mod_harapan/harapan.php";
}
elseif ($module == 'user'){
	include "modul/mod_user/user.php";
}
elseif ($module == 'update_user'){
	include "modul/mod_user/update_user.php";
}
elseif ($module == 'input_admin'){
	include "modul/mod_admin/input_admin.php";
}
elseif ($module == 'admin'){
	include "modul/mod_admin/admin.php";
}
elseif ($module == 'responden'){
	include "modul/mod_admin/responden.php";
}
else{
include "home.php";
}
?>

