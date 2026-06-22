<?php
	session_start();
	require('./common/ini.php');

	$viewPage = basename(__FILE__, ".php");
	$themeColor = 'blue';

	// lowerHead.inc.php
	$pageDescription = 'Webコーディング、Webエンジニアリングのページです。';
	$pageKeywords = 'ポートフォリオ,Webコーディング,Webエンジニアリング,Webプログラミング';
	$favicon = _IMG_DIR . 'icon-coding.ico';

	// lowerFV.inc.php
	$catchCopy = 'Web制作のフルスタックエンジニアを目指しています。';
	$headerBgClass = 'header-coding-bg';

	// lowerProfile.inc.php
	$aboutCatch =
	'Webエンジニアの<span class="about-color font-weight-bold">スペシャリストを目標す！</span>';

	$aboutHistory =
	'◆経歴<br>→早稲田電子IT Webサイトクリエータ科卒業<br>→U-NEXT系列関連会社に就職<br>(インハウスWebコーダーとして制作業務を2年2ヶ月経験)<br>→有料オンラインスクール「デイトラ」にてWebコーディングを独習<br>→フルスタック株式会社にてSES案件を経験し、社内研修の担当講師の一人に抜擢され、後輩にHTML、CSS、jQueryなどを教える経験を積む<br>Web制作会社にてバナーやLP制作などのWebデザイン業務とWebサイトコーディングの業務も担当した経験があります。';

	$aboutQualification =
	'◆関連資格<br>ITパスポート、Webデザイン技能検定2級、SEO検定1級、ビジネス著作権検定初級';

	$aboutLinks =
	'◆Blog：<a href="https://note.com/webmaster1" alt="">note</a><br>◆SNS：<a href="https://twitter.com/Mint_Webmaster" alt="">Twitter</a><br>◆VCS：<a href="https://github.com/shun-777" alt="">GitHub</a><br>◆QASite：<a href="https://qiita.com/shun-777" alt="">Qiita</a><br>◆QASite：<a href="https://teratail.com/users/shun-777" alt="">teratail</a>';

	// lowerWorks.inc.php
	$works_filter = [
		'all' => 'All',
		'original' => 'Original',
		'reproduction' => 'Reproduction',
		'school' => 'School',
	];

	// lowerStudies.inc.php
	$studies_filter = [
		'all' => 'All',
		'tutorial' => 'Tutorial',
		'course' => 'Course',
	];

	require_once _TEMPLATE_PATH . 'lowerHead.inc.php';
?>
	<body class="<?=$viewPage?>">

		<?php include('./template/lowerHeader.inc.php'); ?>

		<main>
			<?php include('./template/lowerFV.inc.php'); ?>

			<?php include('./template/lowerProfile.inc.php'); ?>

			<?php include('./template/lowerClient.inc.php'); ?>

			<?php include('./template/lowerWorks.inc.php'); ?>

			<?php include('./template/lowerStudies.inc.php'); ?>
		</main>

		<?php include('./template/lowerFooter.inc.php'); ?>

	</body>
</html>
