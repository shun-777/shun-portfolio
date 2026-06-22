<?php
	session_start();
	require('./common/ini.php');

	$viewPage = basename(__FILE__, ".php");
	$themeColor = 'purple';

	// lowerHead.inc.php
	$pageDescription = '動画編集のページです。';
	$pageKeywords = 'ポートフォリオ,動画編集';
	$favicon = _IMG_DIR . 'icon-video.ico';

	// lowerFV.inc.php
	$catchCopy = 'YouTube、TikTok、企業PR、etc...';
	$headerBgClass = 'header-video-bg';

	// lowerProfile.inc.php
	$aboutCatch =
	'動画編集スキルで<span class="about-color font-weight-bold">感動を生み出す</span>';

	$aboutHistory =
	'◆経歴<br>';

	$aboutQualification =
	'◆関連資格<br>';

	$aboutLinks =
	'◆ブログ：<a href="" alt="">note</a><br>◆SNS：<a href="" alt="">Twitter</a>';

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
