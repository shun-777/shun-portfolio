<?php
	session_start();
	require('./common/ini.php');

	$viewPage = basename(__FILE__, ".php");

	require_once _TEMPLATE_PATH . 'head.inc.php';
?>
<body class="top">
	<header class="header">
		<nav class="header-nav">
			<div class="inner header-nav-content">
				<div class="header-logo">SHUN</div>
				<ul class="header-nav-list">
					<li><a href="#"><?= _TOP_TITLE ?></a></li>
					<li><a href="#about"><?= _PROFILE_TITLE ?></a></li>
					<li><a href="#achievements"><?= _CLIENT_TITLE ?></a></li>
				</ul>
			</div>
		</nav>
		<div class="bg1"></div>
		<div class="bg2"></div>
		<div class="bg3"></div>
		<div class="bg4"></div>
		<div class="eyechatch-box">
			<p>ご覧いただきありがとうございます。</p>
			<h1>ポートフォリオサイト｜SHUN</h1>
			<p>オンラインコンテンツ制作のスペシャリスト、総合クリエイターを目指しています。</p>
		</div>
		<div class="works-link-container">
			<div class="works-link-btn works-link-btn-design">
					<a href="<?= _DESIGN_URL ?>" class="works-link-btn-a"><i class="fas fa-phone-alt fa-position-left"></i>Webデザイン</a>
			</div>
			<div class="works-link-btn works-link-btn-coding">
					<a href="<?= _CODING_URL ?>" class="works-link-btn-a"><i class="fas fa-phone-alt fa-position-left"></i>Webコーディング</a>
			</div>
			<div class="works-link-btn works-link-btn-writing">
					<a href="<?= _WRITING_URL ?>" class="works-link-btn-a"><i class="fas fa-phone-alt fa-position-left"></i>Webライティング</a>
			</div>
	</div>
	</header>
	<main>
		<section class="about" id="about">
			<div class="inner about-inner">
				<div class="about-left">
					<h2 class="pc-hidden sp-about-title">プロフィール</h2>
					<img src="./assets/images/about.jpg" alt="">
					<div class="links">
						<p>◆Links：<a href="<?= _LITLINK_URL ?>">lit.link</a></p>
						<p>◆Blog：<a href="<?= _BLOG_URL ?>">note</a></p>
						<p>◆SNS：<a href="<?= _X_URL ?>">X（Twitter）</a></p>
						<p>◆SNS：<a href="<?= _INSTA_URL ?>">Instagram</a></p>
						<p>◆VCS：<a href="<?= _GITHUB_URL ?>">GitHub</a></p>
						<p>◆QASite：<a href="<?= _QIITA_URL ?>">Qiita</a></p>
						<p>◆QASite：<a href="<?= _TERATAIL_URL ?>">teratail</a></p>
					</div>
					<div class="qr">
						<img src="./assets/images/qr.PNG" alt="">
					</div>
				</div>
				<div class="about-right">
					<h2 class="sp-hidden">プロフィール</h2>
					<div class="about-content-slider">
						<div class="about-content active">
							<p class="about-subtitle">目標はオンラインコンテンツの<span class="default-catch">総合クリエイター！</span></p>
							<p>ご覧頂きありがとうございます。<br><b>井上駿一</b>と申します。</p>
							<p class="text-muted mt-2"><b>◆ビジョン</b><br>WEB制作を中心にオンラインコンテンツ制作のスペシャリストとして貢献したいと考えております。</p>
							<p class="text-muted mt-2"><b>◆保有資格</b><br>ITパスポート、Webデザイン技能検定2級、SEO検定1級、ビジネス著作権検定初級、Photoshopクリエイター能力認定試験 エキスパート、illustratorクリエイター能力認定試験 スタンダード、色彩検定2級、WEBライティング技能検定(WEBライティング実務士)</p>
						</div>
						<div class="about-content">
							<p class="about-subtitle"><span class="design-catch">お客様目線で</span>売れる設計を作るデザイナー</p>
							<p class="text-muted mt-2"><b>◆Webデザイナーとしての経験</b><br>→早稲田電子IT Webサイトクリエータ科卒業（Photoshop、illustratorの操作方法の基礎を学ぶ）<br>→U-NEXT系列関連会社に入社（Photoshopにてコーディングカンプの確認、illustratorにてテンプレートを元にしたパンフレットの作成）<br>→有料オンラインスクール「デイトラ」にてWebデザインを独習<br>→デザイン100本ノックと称し、トレース＆模写の下積み自主練習を実施<br>→現在Web制作会社にてイベント系のバナー作成やショッピングサイトのLP制作を担当しています。</p>
						</div>
						<div class="about-content">
							<p class="about-subtitle">オールマイティな<span class="corder-catch">フルスタックエンジニア</span></p>
							<p class="text-muted mt-2"><b>◆Webコーダー/Webエンジニアとしての経験</b><br>
								→早稲田電子IT Webサイトクリエータ科卒業（HTML、CSS、JavaScript、jQueryの操作方法の基礎を学ぶ）<br>→U-NEXT系列関連会社に就職(インハウスWebコーダーとして制作業務を2年2ヶ月経験)<br>→有料オンラインスクール「デイトラ」にてWebコーディングを独習<br>→フルスタック株式会社にてSES案件を経験し、社内研修の担当講師の一人に抜擢され、後輩にHTML、CSS、jQueryなどを教える経験を積む<br>→Web制作会社にてWebサイトコーディング業務の担当経験があります。</p>
						</div>
						<div class="about-content">
							<p class="about-subtitle"><span class="writer-catch">人の心を動かす</span>Webライター</p>
							<p class="text-muted mt-2"><b>◆Webライターとしての経験</b><br>
								→大学時代に購入した情報商材がきっかけでアフィリエイトをはじめ、無料ブログを200サイト作成しSEOライティングを学ぶ<br>→ストアカの講座に申し込んだのがきっかけで、野口真代先生のライティング講座を受講する（ライカレ0期生）<br>→趣味の魚釣りについて電子書籍を執筆する。<br>→ヒューマンアカデミー「たのまな」にてWebライター養成講座を受講する。<br>→現在はSNS運用業務を中心にライティングを学習中です。</p>
						</div>
					</div>
					<div class="slider-controls">
						<button class="prev">&laquo;</button>
						<button class="next">&raquo;</button>
					</div>
				</div>
			</div>
		</section>

		<?php include('./template/client.inc.php'); ?>

		<!-- <section class="contact">
			<div class="inner contact-inner">
				<h2>お問い合わせ</h2>
				<p>業務依頼、質問等ありましたら、お気軽にお問い合わせ下さい。</p>
				<form action="post">
					<input type="text" placeholder="お名前">
					<input type="email" placeholder="メールアドレス">
					<textarea name="" id="" cols="30" rows="10" placeholder="お問い合わせ内容"></textarea>
					<button>送信</button>
				</form>
			</div>
		</section> -->
	</main>

	<?php include('./template/footer.inc.php'); ?>

</body>
</html>