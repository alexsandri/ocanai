<!DOCTYPE html>

<html class="no-js" lang="id-ID">

<head itemscope itemtype="http://schema.org/WebSite">

	<meta charset="UTF-8">

	<!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame -->

	<!--[if IE ]>

	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

	<![endif]-->

	<link rel="profile" href="http://gmpg.org/xfn/11" />

  <link rel="icon" href="<?php echo PATH ?>resources/images/favicon.png" type="image/x-icon" />

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta name="apple-mobile-web-app-capable" content="yes">

  <meta name="apple-mobile-web-app-status-bar-style" content="black">

  <meta itemprop="name" content="EQUALITA Learning Centre" />

  <meta itemprop="url" content="<?php echo PATH; ?>" />



<link rel="pingback" href="<?php echo PATH; ?>/xmlrpc.php" />

	<title>EQUALITA Learning Centre</title>



<link rel="shortcut icon" href="<?php echo PATH; ?>/resources/images/favicon.ico"/>



<link rel='stylesheet' id='fontawesome-css'  href='<?php echo PATH; ?>resources/css/font-awesome.min.css' type='text/css' media='all' />

<link rel="stylesheet" href="<?php echo PATH; ?>/resources/css/bootstrap.min.css">



<script src="<?php echo PATH; ?>/resources/js/jquery.min.js"></script>

<script src="<?php echo PATH; ?>/resources/js/bootstrap.min.js"></script>





   <meta property="description" content="Graphic Designer atau Desainer Grafis merupakan seorang yang mengupayakan komunikasi melalui elemen visual. Spanduk yang kamu lihat di jalan, iklan pada

majalah yang kamu baca" />

    <meta property="og:type" content="article" />

    <meta property="og:site_name" content="OCANAI">

		<meta property="og:title" content="Bahasa Inggris" />

		<meta property="og:image" itemprop="image" content="<?php echo PATH ?>resources/images/ecdd8bc3718f10e1f5c0ddf310277d68.jpeg" />

		<meta property="og:description" content="Graphic Designer atau Desainer Grafis merupakan seorang yang mengupayakan komunikasi melalui elemen visual. Spanduk yang kamu lihat di jalan, iklan pada" />

		<meta property="og:url" content="<?php echo PATH ?>page/det/bahasa-indonesia" />



		<meta property="fb:app_id" content="ocanai">

    <meta property="fb:admin" content="ocanai">

    <meta property="og:image:type" content="image/jpeg">

    <meta property="article:author" content="www.ocanai.co.id">

  	<meta property="url" content="<?php echo PATH ?>page/det/bahasa-indonesia" />



		<meta name="twitter:card" content="summary_large_image">

		<meta name="twitter:site" content="@ocanai">

		<meta name="twitter:creator" content="@ocanai">

		<meta name="twitter:title" content="Graphic Designer">

		<meta name="twitter:description" content="Graphic Designer atau Desainer Grafis merupakan seorang yang mengupayakan komunikasi melalui elemen visual. Spanduk yang kamu lihat di jalan, iklan pada">

		<meta name="twitter:image" content="<?php echo PATH ?>resources/images/ecdd8bc3718f10e1f5c0ddf310277d68.jpeg">

		<meta name="twitter:domain" content="ocanai.co.id">

</head>

<body>

	 <div>

		 <div class="container">

  <h2><a href="<?php echo PATH; ?>"><span class=" 	glyphicon glyphicon-home"></span></a> EQUALITA Learning Centre</h2>

	<?php

		$view = new View($viewName);

		$view->bind('data', $data);

		$view->forceRender();

		?>







</body>

</html>

