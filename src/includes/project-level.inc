<?php
$isAngularApp = true;
include('global/head/includes/head.inc'); /* required */
$baseHref = str_replace('\\', '/', str_replace($_SERVER['DOCUMENT_ROOT'], '', dirname(__DIR__, 1))) . '/';
?>
<base href="<?= $baseHref ?>">
<title><?=$pageTitle?> - <?=$Title?></title>
<meta name="description" content="<?=$pageDescription?>">
<meta name="keywords" content="<?=$pageKeywords?>">

<link rel="stylesheet" type="text/css" href="static/bundles/styles.css?v=1.0.2" />
