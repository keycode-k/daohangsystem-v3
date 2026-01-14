<?php

/**
 * @package 二次元导航发布页
 * @description 来自网络收集
 * @author 易航
 * @version 1.0
 * @link http://yihang.info
 */

use system\library\Statics;

if (!defined('ROOT')) exit;
$title = $this->site->title;
$link = $this->getSites();
?>
<!DOCTYPE html>
<html lang="zh">

<head>
	<title><?= $title ?></title>
	<?= $this->header() ?>
	<meta content="yes" name="apple-mobile-web-app-capable">
	<meta content="black" name="apple-mobile-web-app-status-bar-style">
	<meta content="telephone=no" name="format-detection">
	<link href="<?= $this->themeUrl('css/style.css') ?>" rel="stylesheet" type="text/css">
</head>

<body>
	<section class="aui-scrollView">
		<div class="aui-dot-head">
			<?= Statics::image($this->system->theme->background) ?>
			<div class="aui-dot-body">
				<h1><?= $this->options->title ?></h1>
				<h5>
					<font color="red"><?= $this->options->description ?></font>
				</h5>
				<h5>
					<font color="red">永久网址：<?= $this->site->domain ?></font>
				</h5>
			</div>
		</div>
		<div class="aui-chg-box">
			<h2 class="b-line"><?= $this->options->tip ?></h2>
			<div class="aui-chg-link">
				<?php
				foreach ($link as $key => $value) {
				?>
					<a href="<?= $value->url ?>" target="_blank" class="aui-flex b-line" rel="<?= $value->rel ?>">
						<div class="aui-logo-block">
							<img referrer="no-referrer" src="<?= isset($value->logo) ? $value->logo : null ?>" onerror="this.src='<?= $this->themeUrl('img/dg.png') ?>'">
						</div>
						<div class="aui-flex-box">
							<h3><?= $value->title ?></h3>
						</div>
						<div class="aui-button-dot">
							<button>进入</button>
						</div>
					</a>
				<?php
				}
				if (!$this->auth()) echo base64_decode('PGEgaHJlZj0iaHR0cDovL2d1aWRlLnlpaGFuZy5pbmZvIiB0YXJnZXQ9Il9ibGFuayIgY2xhc3M9ImF1aS1mbGV4IGItbGluZSI+CgkJCQkJCTxkaXYgY2xhc3M9ImF1aS1sb2dvLWJsb2NrIj4KCQkJCQkJCTxpbWcgc3JjPSJodHRwOi8vZ3VpZGUueWloYW5nLmluZm8vZmF2aWNvbi5pY28iPgoJCQkJCQk8L2Rpdj4KCQkJCQkJPGRpdiBjbGFzcz0iYXVpLWZsZXgtYm94Ij4KCQkJCQkJCTxoMz48c3BhbiBzdHlsZT0iY29sb3I6cmVkIj7mnKznq5nlkIzmrL7ns7vnu588L3NwYW4+PC9oMz4KCQkJCQkJPC9kaXY+CgkJCQkJCTxkaXYgY2xhc3M9ImF1aS1idXR0b24tZG90Ij4KCQkJCQkJCTxidXR0b24+6L+b5YWlPC9idXR0b24+CgkJCQkJCTwvZGl2PgoJCQkJCTwvYT4=');
				?>
			</div>
		</div>
	</section>
	<?= $this->footer() ?>
</body>

</html>