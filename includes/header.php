<?php
function utf8($string = '') {
    return htmlentities($string, ENT_COMPAT, 'UTF-8', false);
}
?><!DOCTYPE html>

<html lang="en">

<head>

<title><?php echo utf8($pageTitle); ?></title>

<meta charset="UTF-8" />
<meta name="description" content="<?php echo utf8($metaDescription); ?>" />
<meta name="keywords" content="<?php echo utf8($metaKeywords); ?>" />
<meta name="robots" content="index, follow" />

<link rel="stylesheet" href="/c/style.css" />
<link rel="stylesheet" href="/c/jquery.lightbox-0.5.css" />

<!--[if IE 8]><style>div#content img, div#photos img { -ms-filter: 'progid:DXImageTransform.Microsoft.Shadow(Strength=5, Direction=135, Color="#808080")'; }</style><![endif]-->
<!--[if lt IE 8]><style>div#content img, div#photos img { filter: progid:DXImageTransform.Microsoft.Shadow(Strength=5, Direction=135, Color='#808080'); }</style><![endif]-->

<script src="/j/jquery-1.7.1.min.js"></script>
<script src="/j/jquery.lightbox-0.5.min.js"></script>
<script src="/j/script.js"></script>

</head>

<body>
	
<div id="title">
	<a href="/"><h1><span>Malcolm R. White</span></h1></a>
	<h5>Author and publisher of Transport, Maritime, and local History Books</h5>
</div>