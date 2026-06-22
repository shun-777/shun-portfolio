<?php
	session_start();
	require('./common/ini.php');

	$viewPage = basename(__FILE__, ".php");
	$themeColor = 'green';

	// lowerHead.inc.php
	$pageDescription = 'Webライティングのページです。';
	$pageKeywords = 'ポートフォリオ,Webライティング';
	$favicon = _IMG_DIR . 'icon-writing.ico';

	// lowerFV.inc.php
	$catchCopy = 'SEOライティング、ECサイト記事作成、SNS投稿文、電子書籍etc...';
	$headerBgClass = 'header-writing-bg';

	// lowerProfile.inc.php
	$aboutCatch =
	'Webライティングの<span class="about-color font-weight-bold">スペシャリストを目指す！</span>';

	$aboutHistory =
	'◆経歴/ライター歴<br>→アフィリエイト無料ブログ200サイト作成しSEOライティングを学ぶ<br>→<a href="https://twitter.com/webcopyschool">野口真代先生</a>のライカレ0期生';

	$aboutQualification =
	'◆関連資格<br>SEO検定1級、WEBライティング技能検定(WEBライティング実務士)、JMWA在宅WEBライター養成講座、ビジネス著作権検定初級';

	$aboutLinks =
	'◆ブログ：<a href="https://note.com/webmaster1" alt="">note</a><br>◆SNS：<a href="https://twitter.com/Mint_Webmaster" alt="">Twitter</a>';

	// lowerWorks.inc.php
	$works_filter = [
		'all' => 'All',
		'ebook' => '電子書籍',
		'sample' => 'サンプル記事',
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
		</main>

		<?php include('./template/lowerFooter.inc.php'); ?>

	</body>
</html>
