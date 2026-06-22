<?php
	session_start();
	require('./common/ini.php');

	$viewPage = basename(__FILE__, ".php");
	$themeColor = 'black';

	// lowerHead.inc.php
	$pageDescription = '音楽制作のページです。';
	$pageKeywords = 'ポートフォリオ,音楽制作';
	$favicon = _IMG_DIR . 'icon-music.ico';

	// lowerFV.inc.php
	$catchCopy = '作詞、作曲、編曲、etc...';
	$headerBgClass = 'header-music-bg';

	// lowerProfile.inc.php
	$aboutCatch =
	'ギター音楽の<span class="about-color font-weight-bold">スペシャリストを目指す！</span>';

	$aboutHistory =
	'◆経歴<br>';

	$aboutQualification =
	'◆関連資格<br>';

	$aboutLinks =
	'◆ブログ：<a href="https://note.com/guitarschool777" alt="">note</a><br>◆SNS：<a href="https://twitter.com/guitarschool777" alt="">Twitter</a>';

	require_once _TEMPLATE_PATH . 'lowerHead.inc.php';
?>
	<body class="<?=$viewPage?>">

		<?php include('./template/lowerHeader.inc.php'); ?>

		<main>
			<?php include('./template/lowerFV.inc.php'); ?>

			<?php include('./template/lowerProfile.inc.php'); ?>

			<?php include('./template/lowerClient.inc.php'); ?>
		</main>

		<?php include('./template/lowerFooter.inc.php'); ?>

	</body>
</html>
