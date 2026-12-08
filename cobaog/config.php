<?php

date_default_timezone_set('Asia/Jakarta');

$page = (isset($_GET['page']) && $_GET['page']) ? $_GET['page'] : '';



// this configuration path for website

define('PATH', 'http://ocanai.co.id/cobaog/'); // isi path dari website anda

define('PATHAPP', 'http://ocanai.co.id/cobaog/');

define('SITE_URL', PATH . 'index.php');

define('POSITION_URL', PATH . '?page=' . $page);



define('FILE_URL', PATH . 'resources/files/');

define('IMG_URL', PATH . 'resources/images/');







// this configuration for database website

define('DB_HOST', 'localhost'); // host yang di gunakan

define('DB_USERNAME', 'ocanaico_ocanai'); // username host

define('DB_PASSWORD', 'Ocanai@2019'); // password host

define('DB_NAME', 'ocanaico_ocanai'); // database yang di gunakan

?>

