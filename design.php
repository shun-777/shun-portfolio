<?php
	session_start();
	require('./common/ini.php');

	$viewPage = basename(__FILE__, ".php");
	$themeColor = 'pink';

	// lowerHead.inc.php
	$pageDescription = 'Webデザインのページです。';
	$pageKeywords = 'ポートフォリオ,Webデザイン';
	$favicon = _IMG_DIR . 'icon-design.ico';

	// lowerFV.inc.php
	$catchCopy = 'サイトデザイン、LPデザイン、バナー制作、ロゴ作成、画像編集etc...';
	$headerBgClass = 'header-design-bg';

	// lowerProfile.inc.php
	$aboutCatch =
	'<span class="about-color font-weight-bold">売れるWebページ</span>と導線を設計する！';

	$aboutHistory =
	'◆経歴</b><br>◇早稲田電子IT Webサイトクリエータ科卒業（Photoshop、illustratorの操作方法＆HTML、CSS、jQuery、WordPress、PHPの基礎を学ぶ）<br>◇U-NEXT系列関連会社に入社（Photoshopにてコーディングカンプの確認、illustratorにてテンプレートを元にしたパンフレットの作成）<br>◇有料オンラインスクール「デイトラ」にてWebデザインを独習<br>◇デザイン100本ノックと称し、トレース＆模写の下積み自主練習を実施<br>◇SES会社に入社（XDにてコーディングカンプの確認）<br>◇現在Web制作会社にてコーディング業務に加えて、イベント系のバナー作成やショッピングサイトのLP制作を担当しています。';

	$aboutQualification =
	'◆関連資格</b><br>Webデザイン技能検定2級、Photoshopクリエイター能力認定試験 エキスパート、illustratorクリエイター能力認定試験 スタンダード、色彩検定2級、ビジネス著作権検定初級';

	$aboutLinks =
	'<b>◆ブログ</b>:<a href="https://note.com/webmaster1" alt="">note</a><br><b>◆SNS</b>：<a href="https://twitter.com/Mint_Webmaster" alt="">X(Twitter)</a>';

	// lowerWorks.inc.php
	$works_filter = [
		'all' => 'All',
		'banner' => '各種バナー広告',
		'thumbnail' => 'サムネイル',
		'richmenu' => 'リッチメニュー',
		'landingpage' => 'LP',
		'website' => 'Webサイト',
		'webapp' => 'Webアプリ',
		'businesscard' => '名刺',
		'flyer' => 'チラシ',
		'poster' => 'ポスター',
	];

	// lowerStudies.inc.php
	$studies_filter = [
		'all' => 'All',
		'xd' => 'Adobe XD',
		'photoshop' => 'Photoshop',
		'illustrator' => 'illustrator',
		'figma' => 'Figma',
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
