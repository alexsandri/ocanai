<?php

$page = (isset($_GET['page']) && $_GET['page']) ? $_GET['page'] : '';



// this configuration path for website

define('PATH', 'https://ocanai.co.id'); // isi path dari website anda

define('SITE_URL', PATH . 'index.php');

define('POSITION_URL', PATH . '?page=' . $page);



// this configuration for database website

define('DB_HOST', 'localhost'); // host yang di gunakan

define('DB_USERNAME', 'ocanaico_ocanai'); // username host

define('DB_PASSWORD', 'Ocanai@2019'); // password host

define('DB_NAME', 'ocanaico_ocanai'); // database yang di gunakan

?>
