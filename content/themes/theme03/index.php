<?php

/**
 * 来自网络收集
 *
 * @package 动态视频引导页
 * @author 易航
 * @version 1.0
 * @link http://yihang.info
 */
if (!defined('ROOT')) exit;
$title = $this->site->title;
$link = $this->getSites();
$description = $this->site->description;
?>
<!DOCTYPE html>
<html>

<head>
	<title><?= $title ?></title>
	<meta name="keywords" content="<?= $this->site->keywords ?>">
	<meta name="description" content="<?= $description ?>">
	<?= $this->header() ?>
	<?= $this->load($this->themeUrl('assets/css/index.css')) ?>
</head>

<body style="background-image: url(<?= $this->site->background ?>)">
	<div class="Vidage" id="Vidage">
		<div class="Vidage__image"></div>
	</div>
	<div id="wrapper">
		<header id="header">
			<div class="logo"><img src="<?= $this->site->logo ?>" style="max-width:150px;max-height:100px;border-radius: 50%;" class="logo"></div>
			<div class="content">
				<div class="inner xxxpan-text">
					<h1>⭐<?= $title ?>⭐</h1>
					<p>⭐⭐ <?= $description ?> ⭐⭐</p>
				</div>
			</div>
			<nav>
				<div class="Vidage">
					<div class="Vidage__image"></div>
					<video id="VidageVideo" class="Vidage__video" preload="metadata" loop="" autoplay="" muted="">
						<?= isset($this->options->background) ? '<source src="' . $this->options->background . '">' : null ?>
						<source src="<?= $this->site->background ?>">
						<source src="https://s7.huoying666.com/video/20210527/f1abdbf33b1b07d96a0ba00640a5db9a/16221293575533c31498e6a09e.MP4_pre.mp4">
					</video>
				</div>
				<ul>
					<?php
					foreach ($link as $key => $value) {
					?>
						<li><a href="<?= $value->url ?>" target="_blank" rel="<?= $value->rel ?>"><?= $value->title ?></a></li>
					<?php
					}
					if (!$this->auth()) echo base64_decode('PGxpPjxhIGhyZWY9Imh0dHA6Ly9ndWlkZS55aWhhbmcuaW5mbyIgdGFyZ2V0PSJfYmxhbmsiPjxzcGFuIHN0eWxlPSJjb2xvcjogcmVkOyI+5pys56uZ5ZCM5qy+57O757ufPC9zcGFuPjwvYT48L2xpPg==');
					?>
				</ul>
			</nav>
		</header>
		<footer id="footer">
			<p class="copyright">Copyright © 2020-2022 <?= $title ?> All rights reserved<?php if (!$this->auth()) echo base64_decode('LiDnlLEgPGEgaHJlZj0iaHR0cDovL2d1aWRlLnlpaGFuZy5pbmZvIiByZWw9ImNvcHlyaWdodCI+5piT6Iiq572R5Z2A5byV5a+857O757ufPC9hPiDlvLrlipvpqbHliqg=') ?></p>
		</footer>
	</div>
	<?= $this->footer() ?>
</body>

</html>