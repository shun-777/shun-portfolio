<?php
// URL //
const _FULL_URL = 'https://shun-portfolio.site';
const _INDEX_URL = _WEB_ROOT;
const _DESIGN_URL = _WEB_ROOT .'design.php';
const _CODING_URL = _WEB_ROOT .'coding.php';
const _WRITING_URL = _WEB_ROOT .'writing.php';
const _MUSIC_URL = _WEB_ROOT .'music.php';

// LINKS
const _LITLINK_URL = 'https://lit.link/shunwebdesign';
const _BLOG_URL ='https://note.com/shun_webcreator';
const _X_URL = 'https://x.com/Mint_Webmaster';
const _INSTA_URL = 'https://www.instagram.com/shunwebdesign/';
const _GITHUB_URL = 'https://github.com/shun-777';
const _QIITA_URL = 'https://qiita.com/shun-777';
const _TERATAIL_URL = 'https://teratail.com/users/shun-777';

// common ページタイトル
const _SITE_TITLE = 'SHUN | ポートフォリオ';

// グローバルメニュー
const _TOP_TITLE = 'トップ';
const _PROFILE_TITLE = 'プロフィール';
const _CLIENT_TITLE = '業務実績';
const _WORKS_TITLE = '制作物';

const _COPYRIGHT = '&copy;2026 SHUN Portfolio All Rights Reserved.';

define('_CLIENT_ROW', [
	[
		'id' => 1,
		'page' => ['top','design'],
		'title' => 'ニューコースト新浦安',
		'image' => './assets/images/client/newcoast.jpg',
		'alt' => '',
		'desc' => 'イベント系のバナー作成業務',
		'tech' => '-',
		'tool' => 'Photoshop、illustrator',
		'work_type' => '派遣社員',
		'url' => 'https://www.newcoast.jp/',
		'category' => ['achievement-designer', 'banner'],
		'modalDesc' => 'イベント系のバナー作成業務。具体的には毎月更新でトップバナーPC用、SP用、ライン＠画像をPhotoshopで制作しました。（一部素材の展開や加工はillustratorを使用しました。）'
	],
	[
		'id' => 2,
		'page' => ['top', 'design'],
		'title' => '神楽坂五〇番 父の日バナー',
		'image' => './assets/images/client/kagurazaka50ban-banner.JPG',
		'alt' => '',
		'desc' => 'オンラインショップのイベントバナー作成業務',
		'tech' => '-',
		'tool' => 'Photoshop、illustrator',
		'work_type' => 'アルバイト',
		'url' => 'https://store.50ban.jp/',
		'category' => ['achievement-designer', 'banner'],
		'modalDesc' => 'ネットショップのイベントバナー作成業務。デザインをPhotoshopで制作しました。（一部素材の展開や加工はillustratorを使用しました。）'
	],
	[
		'id' => 3,
		'page' => ['top', 'design'],
		'title' => '神楽坂五〇番 父の日LP',
		'image' => './assets/images/client/kagurazaka50ban-lp.JPG',
		'alt' => '',
		'desc' => 'オンラインショップのイベントLP作成業務',
		'tech' => '-',
		'tool' => 'Photoshop、illustrator',
		'work_type' => 'アルバイト',
		'url' => 'https://store.50ban.jp/',
		'category' => ['achievement-designer', 'lp-designer'],
		'modalDesc' => 'ネットショップのイベントLP作成業務。デザインをPhotoshopで制作し、ShopifyにHTMLページを挿入して作成しました。（一部素材の展開や加工はillustratorを使用しました。）'
	],
	[
		'id' => 101,
		'page' => ['top', 'coding'],
		'title' => 'ホテナビ',
		'image' => './assets/images/client/work1.PNG',
		'alt' => '',
		'desc' => 'レジャーホテル予約サイトの新規ページ追加業務',
		'tech' => 'HTML、CSS、jQuery',
		'tool' => 'Dreamweaver、Photoshop、illustrator',
		'work_type' => '派遣社員',
		'url' => 'https://www.usen-almex.jp/is/products/web/hotenavi.html',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => 'レジャーホテルの検索サービスにおける新規ページの追加業務。具体的にはPSDのカンプを見ながら、HTMLテンプレートにCSSでカラーリングや画像挿入などを行い、動きの部分は主にjQueryで実装しました。'
	],
	[
		'id' => 102,
		'page' => ['top', 'coding'],
		'title' => 'ハピホテ',
		'image' => './assets/images/client/work2.PNG',
		'alt' => '',
		'desc' => 'レジャーホテル予約サイトのHP更新、画像調整、データ入力業務',
		'tech' => 'Photoshop',
		'tool' => '-',
		'work_type' => '派遣社員',
		'url' => 'https://happyhotel.jp/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => 'レジャーホテルの検索サービスにおける新規ページの追加業務。具体的には指示書に従って画像の挿入やテキストのデータ入力業務を行いました。'
	],
	[
		'id' => 103,
		'page' => ['top', 'coding'],
		'title' => 'フルスタック株式会社',
		'image' => './assets/images/client/work3.PNG',
		'alt' => '',
		'desc' => 'コーポレートサイトのコーディング業務',
		'tech' => 'HTML、CSS、Typescript、Vue.js',
		'tool' => 'VSCode',
		'work_type' => '正社員',
		'url' => 'https://full-stack.co.jp/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => '就職したSES会社において、実績づくりも兼ねて内勤業務ということで、コーポレートサイトの作成業務を経験させて頂きました。<br>具体的にはチーム制で作業し、Vue.js環境でコンポーネントの作成を行いました。<br>※2024/06 現在ではReact.js（Next.js）環境にリニューアルしている様です。'
	],
	[
		'id' => 104,
		'page' => ['top', 'coding'],
		'title' => 'リクルーター株式会社',
		'image' => './assets/images/client/work4.PNG',
		'alt' => '',
		'desc' => '人材派遣会社のWebサイト制作業務、更新、管理業務',
		'tech' => 'HTML、CSS、Typescript、React、Next.js',
		'tool' => 'VSCode',
		'work_type' => '正社員',
		'url' => 'https://recruiter-jp.com/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => 'こちらもSES会社において、実績づくりも兼ねて内勤業務ということで、クライアント様のコーポレートサイトの作成業務を経験させて頂きました。<br>具体的にはチーム制で作業し、Next.js環境でコンポーネントの作成を行いました。'
	],
	[
		'id' => 105,
		'page' => ['top', 'coding'],
		'title' => 'ムーミンの会',
		'image' => './assets/images/client/moomin.JPG',
		'alt' => '',
		'desc' => '保育園グループのWebサイト制作業務',
		'tech' => 'HTML、SCSS、JavaScript、jQuery、WordPress',
		'tool' => 'VSCode',
		'work_type' => 'アルバイト',
		'url' => 'https://moomin-asobi.org/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => 'Web制作会社において、アシスタントコーダーとして一部ページを担当しました。'
	],
	[
		'id' => 106,
		'page' => ['top', 'coding'],
		'title' => 'Japan Bridge行政書士法人',
		'image' => './assets/images/client/japanbridge.JPG',
		'alt' => '',
		'desc' => '行政書士事務所のWebサイト制作業務',
		'tech' => 'HTML、CSS、jQuery、WordPress',
		'tool' => 'VSCode',
		'work_type' => 'アルバイト',
		'url' => 'http://jbridge.or.jp/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => 'Web制作会社において、トップページ、ごあいさつ、事業案内など一部ページのコーディングを担当しました。'
	],
	[
		'id' => 107,
		'page' => ['top', 'coding'],
		'title' => 'Staff Orico',
		'image' => './assets/images/client/japanbridge.JPG',
		'alt' => '',
		'desc' => '人事・総務・経理会社のWebサイト修正、更新業務',
		'tech' => 'HTML、CSS、jQuery、WordPress',
		'tool' => 'VSCode',
		'work_type' => 'アルバイト',
		'url' => 'https://www.stafforico.co.jp/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => 'ドロップダウンメニューの実装などサイトの一部改修、テキスト変更などの更新業務を担当しました。'
	],
	[
		'id' => 108,
		'page' => ['top', 'coding'],
		'title' => '全国製麺共同組合連合会',
		'image' => './assets/images/client/zenmenren.JPG',
		'alt' => '',
		'desc' => '製麺共同組合のWebサイト更新、管理業務',
		'tech' => 'HTML、CSS、WordPress',
		'tool' => 'VSCode',
		'work_type' => 'アルバイト',
		'url' => 'https://zenmenren.or.jp/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => '製麺共同組合の一般向けページ、会員向けページの更新業務を担当しました。'
	],
	[
		'id' => 109,
		'page' => ['top', 'coding'],
		'title' => 'みそ健康づくり委員会',
		'image' => './assets/images/client/miso.JPG',
		'alt' => '',
		'desc' => '味噌についてのメディアサイトのWeb更新業務',
		'tech' => 'HTML、CSS、WordPress',
		'tool' => 'VSCode',
		'work_type' => 'アルバイト',
		'url' => 'https://miso.or.jp/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => 'Webサイトの新着ページとYouTube動画の更新業務を担当しました。'
	],
	[
		'id' => 110,
		'page' => ['top', 'coding'],
		'title' => '神楽坂五〇番 オンラインショップ',
		'image' => './assets/images/client/kagurazaka50ban.JPG',
		'alt' => '',
		'desc' => '肉まんオンラインショップの商品登録、更新、管理業務',
		'tech' => 'HTML、CSS、jQuery、Shopify',
		'tool' => 'VSCode',
		'work_type' => 'アルバイト',
		'url' => 'https://store.50ban.jp/',
		'category' => ['achievement-coder', 'website-coder'],
		'modalDesc' => 'Shopifyを用いた商品登録とWebページの更新業務を担当しました。'
	],
	[
		'id' => 111,
		'page' => ['top', 'coding'],
		'title' => 'スポーツメモラビリア',
		'image' => './assets/images/client/memorabiria.JPG',
		'alt' => '',
		'desc' => 'スポーツプレミア記念用品ショップの特集LP制作業務',
		'tech' => 'HTML、SCSS、jQuery',
		'tool' => 'VSCode',
		'work_type' => 'アルバイト',
		'url' => 'https://authentico.jp/',
		'category' => ['achievement-coder', 'lp-coder'],
		'modalDesc' => 'スポーツ関連商品の特集LPのコーディング業務を担当しました。'
	],
	[
		'id' => 201,
		'page' => ['top', 'video'],
		'title' => 'sample',
		'image' => './assets/images/sample.jpg',
		'alt' => '',
		'desc' => '表示サンプル',
		'tech' => '-',
		'tool' => '-',
		'work_type' => '表示サンプル',
		'url' => './assets/images/sample.jpg',
		'category' => ['achievement-video', 'shorts'],
		'modalDesc' => '表示サンプルです。'
	],
	[
		'id' => 301,
		'page' => ['top', 'writing'],
		'title' => 'sample',
		'image' => './assets/images/sample.jpg',
		'alt' => '',
		'desc' => '表示サンプル',
		'tech' => '-',
		'tool' => '-',
		'work_type' => '表示サンプル',
		'url' => './assets/images/sample.jpg',
		'category' => ['achievement-writer', 'blog'],
		'modalDesc' => '表示サンプルです。'
	],
	[
		'id' => 401,
		'page' => ['music'],
		'title' => 'sample',
		'image' => './assets/images/sample.jpg',
		'alt' => '',
		'desc' => '各種制作業務',
		'tech' => '-',
		'tool' => '-',
		'work_type' => '個人事業主',
		'url' => './assets/images/sample.jpg',
		'category' => ['achievement-music'],
		'modalDesc' => '表示サンプルです。'
	],
	[
		'id' => 501,
		'page' => ['design', 'coding', 'writing'],
		'title' => 'クラウドワークス',
		'image' => './assets/images/freelance/crowdworks.jpg',
		'alt' => '',
		'desc' => '各種制作業務',
		'tech' => '-',
		'tool' => '-',
		'work_type' => '個人事業主',
		'url' => 'https://crowdworks.jp/public/employees/5488865',
		'category' => ['achievement-designer', 'achievement-coder', 'achievement-writer'],
		'modalDesc' => 'クラウドワークスの受注実績です。'
	],
	[
		'id' => 502,
		'page' => ['design', 'coding', 'writing'],
		'title' => 'ランサーズ',
		'image' => './assets/images/freelance/lancers.jpg',
		'alt' => '',
		'desc' => '各種制作業務',
		'tech' => '-',
		'tool' => '-',
		'work_type' => '個人事業主',
		'url' => 'https://www.lancers.jp/profile/mintn?ref=header_menu',
		'category' => ['achievement-designer', 'achievement-coder', 'achievement-writer'],
		'modalDesc' => 'ランサーズの受注実績です。'
	],
	[
		'id' => 503,
		'page' => ['design', 'coding', 'writing'],
		'title' => 'ココナラ',
		'image' => './assets/images/freelance/coconala.jpg',
		'alt' => '',
		'desc' => '各種制作業務',
		'tech' => '-',
		'tool' => '-',
		'work_type' => '個人事業主',
		'url' => 'https://coconala.com/users/3012393',
		'category' => ['achievement-designer', 'achievement-coder', 'achievement-writer'],
		'modalDesc' => 'ココナラの受注実績です。'
	],
]);

define('_WORKS_ROW', [
	[
		'id' => 1,
		'page' => ['design'],
		'title' => 'Instagram投稿画像',
		'image' => './assets/images/works/production1-thumb.png',
		'alt' => '',
		'desc' => '【コンペ応募作品】Instagram投稿画像',
		'tech' => '-',
		'tool' => 'Canva',
		'url' => 'images/works/production1.png',
		'category' => ['banner'],
		'modalDesc' => 'コンペ応募作品'
	],
	[
		'id' => 2,
		'page' => ['design'],
		'title' => 'Webデザイン',
		'image' => './assets/images/works/sample.jpg',
		'alt' => '',
		'desc' => 'Webデザイン',
		'tech' => '-',
		'tool' => '-',
		'url' => 'images/works/sample.jpg',
		'category' => ['sample'],
		'modalDesc' => 'Webデザイン テスト'
	],
	[
		'id' => 101,
		'page' => ['coding'],
		'title' => 'ECサイト（Node.js）',
		'image' => './assets/images/works/webshop.png',
		'alt' => '',
		'desc' => 'ECサイト（Node.js）',
		'tech' => 'Node.js、Express、EJS、SQLite',
		'tool' => 'VSCode',
		'url' => 'https://github.com/shun-777/webshop',
		'category' => ['original'],
		'modalDesc' => 'Node.js、Express、EJS、SQLiteを使用して、会員機能付きECサイトを開発しました。<br>ユーザー認証、管理者機能、商品管理、カート機能、購入処理まで実装済。決済機能（API接続）やセキュリティー強化等は未実装。'
	],
	[
		'id' => 102,
		'page' => ['coding'],
		'title' => '早稲田電子IT教育センター',
		'image' => './assets/images/works/personal.PNG',
		'alt' => '',
		'desc' => '早稲田電子IT教育センター',
		'tech' => 'HTML、CSS、jQuery',
		'tool' => 'Dreamweaver',
		'url' => 'https://works.wit-it.co.jp/2901/works/p03/index.html',
		'category' => ['original', 'school'],
		'modalDesc' => '職業訓練校での卒業作品、個人課題です。'
	],
	[
		'id' => 103,
		'page' => ['coding'],
		'title' => '早稲田電子IT教育センター',
		'image' => './assets/images/works/team_J.jpg',
		'alt' => '',
		'desc' => '早稲田電子IT教育センター',
		'tech' => 'HTML、CSS、jQuery',
		'tool' => 'Dreamweaver',
		'url' => 'https://works.wit-it.co.jp/2901/works/team_J/',
		'category' => ['original', 'school'],
		'modalDesc' => '職業訓練校での卒業作品、チーム課題です。'
	],
	[
		'id' => 301,
		'page' => ['writing'],
		'title' => 'Amazon 電子書籍 Kindle版',
		'image' => './assets/images/works/ebook_TOP.jpg',
		'alt' => '',
		'desc' => 'Amazonで電子書籍を出版しました。',
		'tech' => '-',
		'tool' => 'GoogleDocument',
		'url' => 'https://www.amazon.co.jp/dp/B09SPSV3J5',
		'category' => ['ebook'],
		'modalDesc' => '趣味の釣りについてAmazonで電子書籍を出版しました。最高位：釣りカテゴリーで新着ランキング1位。'
	],
	[
		'id' => 302,
		'page' => ['writing'],
		'title' => 'サンプル記事 短文（400文字）',
		'image' => './assets/images/works/sample_short.jpg',
		'alt' => '',
		'desc' => 'サンプル記事を書いてみました。',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/works/sample_short.pdf',
		'category' => ['sample'],
		'modalDesc' => 'クラウドソーシングなどの受注をイメージしてサンプル記事を書いてみました。テーマ：生活の知恵'
	],
	[
		'id' => 303,
		'page' => ['writing'],
		'title' => 'サンプル記事 中文（800文字）',
		'image' => './assets/images/works/sample_middle.jpg',
		'alt' => '',
		'desc' => 'サンプル記事を書いてみました。',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/works/sample_middle.pdf',
		'category' => ['sample'],
		'modalDesc' => 'クラウドソーシングなどの受注をイメージしてサンプル記事を書いてみました。テーマ：セールスライティングについて'
	],
	[
		'id' => 204,
		'page' => ['writing'],
		'title' => 'サンプル記事 長文（3000文字）',
		'image' => './assets/images/works/sample_long.jpg',
		'alt' => '',
		'desc' => 'サンプル記事を書いてみました。',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/works/sample_long.pdf',
		'category' => ['sample'],
		'modalDesc' => 'クラウドソーシングなどの受注をイメージしてサンプル記事を書いてみました。テーマ：言葉の力とWebライティングについて'
	],
]);

define('_STUDIES_ROW', [
	[
		'id' => 1,
		'page' => ['design'],
		'title' => 'Adobe XD クイックスタート',
		'image' => './assets/images/studies/xd_quickstart.png',
		'alt' => '',
		'desc' => 'Adobe XD クイックスタート',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/n8f50bb49ecf3',
		'category' => ['xd'],
		'modalDesc' => 'Adobe XD クイックスタート'
	],
	[
		'id' => 2,
		'page' => ['design'],
		'title' => 'Adobe XD ことはじめ',
		'image' => './assets/images/studies/xd_kotohajime.PNG',
		'alt' => '',
		'desc' => 'Adobe XD ことはじめ',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/n3122b765b783',
		'category' => ['xd'],
		'modalDesc' => 'Adobe XD ことはじめ'
	],
	[
		'id' => 3,
		'page' => ['design'],
		'title' => 'Adobe XD Trail',
		'image' => './assets/images/studies/xd_trail.PNG',
		'alt' => '',
		'desc' => 'Adobe XD Trail',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/nc5ed1e1a2b33',
		'category' => ['xd'],
		'modalDesc' => 'Adobe XD Trail'
	],
	[
		'id' => 4,
		'page' => ['design'],
		'title' => 'Adobe Photoshop ことはじめ',
		'image' => './assets/images/studies/photoshop_kotohajime.PNG',
		'alt' => '',
		'desc' => 'Adobe Photoshop ことはじめ',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/nfc8b661c1e7e',
		'category' => ['photoshop'],
		'modalDesc' => 'Adobe Photoshop ことはじめ'
	],
	[
		'id' => 5,
		'page' => ['design'],
		'title' => 'Adobe Photoshop チュートリアル',
		'image' => './assets/images/studies/photoshop_tutorial.PNG',
		'alt' => '',
		'desc' => 'Adobe Photoshop チュートリアル',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/n3ce542c0ae68',
		'category' => ['photoshop'],
		'modalDesc' => 'Adobe Photoshop チュートリアル'
	],
	[
		'id' => 6,
		'page' => ['design'],
		'title' => 'Photoshopクリエイター能力認定試験',
		'image' => './assets/images/studies/photoshop_expert.png',
		'alt' => '',
		'desc' => 'Photoshopクリエイター能力認定試験',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/studies/photoshop_expert.png',
		'category' => ['photoshop'],
		'modalDesc' => 'Photoshopクリエイター能力認定試験'
	],
	[
		'id' => 7,
		'page' => ['design'],
		'title' => 'Adobe illustrator ことはじめ',
		'image' => './assets/images/studies/illustrator_kotohajime.PNG',
		'alt' => '',
		'desc' => 'Adobe illustrator ことはじめ',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/n617997dc04a7',
		'category' => ['illustrator'],
		'modalDesc' => 'Adobe illustrator ことはじめ'
	],
	[
		'id' => 8,
		'page' => ['design'],
		'title' => 'Adobe illustrator チュートリアル',
		'image' => './assets/images/studies/illustrator_tutorial.PNG',
		'alt' => '',
		'desc' => 'Adobe illustrator チュートリアル',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/n464c779d1567',
		'category' => ['illustrator'],
		'modalDesc' => 'Adobe illustrator チュートリアル'
	],
	[
		'id' => 9,
		'page' => ['design'],
		'title' => 'illustratorクリエイター能力認定試験',
		'image' => './assets/images/studies/illustrator_standard.jpg',
		'alt' => '',
		'desc' => 'illustratorクリエイター能力認定試験',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/studies/illustrator_standard.jpg',
		'category' => ['illustrator'],
		'modalDesc' => 'illustratorクリエイター能力認定試験'
	],
	[
		'id' => 10,
		'page' => ['design'],
		'title' => 'デザインのドリル#1',
		'image' => './assets/images/studies/designdrill1.png',
		'alt' => '',
		'desc' => 'デザインのドリル#1',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/n83d86575cdba',
		'category' => ['photoshop'],
		'modalDesc' => 'デザインのドリル#1'
	],
	[
		'id' => 11,
		'page' => ['design'],
		'title' => 'デザインのドリル#2',
		'image' => './assets/images/studies/designdrill2.png',
		'alt' => '',
		'desc' => 'デザインのドリル#2',
		'tech' => '-',
		'tool' => '-',
		'url' => 'https://note.com/shun_webcreator/n/n83d86575cdba',
		'category' => ['photoshop'],
		'modalDesc' => 'デザインのドリル#2'
	],
	[
		'id' => 12,
		'page' => ['design'],
		'title' => 'デイトラ Webデザインコース',
		'image' => './assets/images/studies/daytra_syokyu_banner_trace2.PNG',
		'alt' => '',
		'desc' => 'デイトラ Webデザインコース',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/studies/daytra_syokyu_banner_trace2.PNG',
		'category' => ['figma'],
		'modalDesc' => 'デイトラ Webデザインコース'
	],
	[
		'id' => 13,
		'page' => ['design'],
		'title' => 'デイトラ Webデザインコース',
		'image' => './assets/images/studies/daytra_syokyu_banner_trace3.PNG',
		'alt' => '',
		'desc' => 'デイトラ Webデザインコース',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/studies/daytra_syokyu_banner_trace3.PNG',
		'category' => ['figma'],
		'modalDesc' => 'デイトラ Webデザインコース'
	],
	[
		'id' => 14,
		'page' => ['design'],
		'title' => 'デイトラ Webデザインコース',
		'image' => './assets/images/studies/daytra_syokyu_lp_trace.PNG',
		'alt' => '',
		'desc' => 'デイトラ Webデザインコース',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/studies/daytra_syokyu_lp_trace.PNG',
		'category' => ['figma'],
		'modalDesc' => 'デイトラ Webデザインコース'
	],
	[
		'id' => 15,
		'page' => ['design'],
		'title' => 'デイトラ Webデザインコース',
		'image' => './assets/images/studies/daytra_syokyu_lp_trace_sp.PNG',
		'alt' => '',
		'desc' => 'デイトラ Webデザインコース',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/studies/daytra_syokyu_lp_trace_sp.PNG',
		'category' => ['figma'],
		'modalDesc' => 'デイトラ Webデザインコース'
	],
	[
		'id' => 16,
		'page' => ['design'],
		'title' => 'デイトラ Webデザインコース',
		'image' => './assets/images/studies/daytra_syokyu_meishi_trace.PNG',
		'alt' => '',
		'desc' => 'デイトラ Webデザインコース',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/studies/daytra_syokyu_meishi_trace.PNG',
		'category' => ['figma'],
		'modalDesc' => 'デイトラ Webデザインコース'
	],
	[
		'id' => 17,
		'page' => ['design'],
		'title' => 'デイトラ Webデザインコース',
		'image' => './assets/images/studies/daytra_tyukyu_site.PNG',
		'alt' => '',
		'desc' => 'デイトラ Webデザインコース',
		'tech' => '-',
		'tool' => '-',
		'url' => './assets/images/studies/daytra_tyukyu_site.PNG',
		'category' => ['figma'],
		'modalDesc' => 'デイトラ Webデザインコース'
	],
		[
		'id' => 101,
		'page' => ['coding'],
		'title' => 'MDN 公式チュートリアル',
		'image' => './assets/images/studies/mdn.PNG',
		'alt' => '',
		'desc' => 'MDN 公式チュートリアル',
		'tech' => 'HTML、CSS、JS',
		'tool' => 'VSCode',
		'url' => 'https://note.com/shun_webcreator/n/n882e886011b8',
		'category' => ['tutorial'],
		'modalDesc' => 'MDN 公式チュートリアルの学習記録です。'
	],
	[
		'id' => 102,
		'page' => ['coding'],
		'title' => 'Vue.js 公式チュートリアル',
		'image' => './assets/images/studies/vue.PNG',
		'alt' => '',
		'desc' => 'Vue.js 公式チュートリアル',
		'tech' => 'HTML、CSS、jS、Vue.js',
		'tool' => 'VSCode',
		'url' => 'https://note.com/shun_webcreator/n/n8109e02fa298',
		'category' => ['tutorial'],
		'modalDesc' => 'Vue.js 公式チュートリアルの学習記録です。'
	],
	[
		'id' => 103,
		'page' => ['coding'],
		'title' => 'Nuxt.js チュートリアル',
		'image' => './assets/images/studies/nuxt.PNG',
		'alt' => '',
		'desc' => 'Nuxt.js チュートリアル',
		'tech' => 'HTML、CSS、jS、Vue.js、Nuxt.js',
		'tool' => 'VSCode',
		'url' => 'https://note.com/shun_webcreator/n/n48631ea8272f',
		'category' => ['tutorial'],
		'modalDesc' => 'Nuxt.js チュートリアルの学習記録です。'
	],
	[
		'id' => 104,
		'page' => ['coding'],
		'title' => 'React.js 公式チュートリアル',
		'image' => './assets/images/studies/react.PNG',
		'alt' => '',
		'desc' => 'React.js 公式チュートリアル',
		'tech' => 'HTML、CSS、jS、React.js',
		'tool' => 'VSCode',
		'url' => 'https://note.com/shun_webcreator/n/n9385e9db1f35',
		'category' => ['tutorial'],
		'modalDesc' => 'React.js 公式チュートリアルの学習記録です。'
	],
	[
		'id' => 105,
		'page' => ['coding'],
		'title' => 'Next.js チュートリアル',
		'image' => './assets/images/studies/next.PNG',
		'alt' => '',
		'desc' => 'Next.js チュートリアル',
		'tech' => 'HTML、CSS、jS、React.js、Next.js',
		'tool' => 'VSCode',
		'url' => 'https://note.com/shun_webcreator/n/nff651569480a',
		'category' => ['tutorial'],
		'modalDesc' => 'Next.js チュートリアルの学習記録です。'
	],
	[
		'id' => 106,
		'page' => ['coding'],
		'title' => 'デイトラ Web制作コース',
		'image' => './assets/images/studies/daytra_coding.JPG',
		'alt' => '',
		'desc' => 'デイトラ Web制作コース',
		'tech' => 'HTML、CSS、jQuery、JS、WordPress',
		'tool' => 'VSCode',
		'url' => 'https://edu.daily-trial.com/app/dashboard',
		'category' => ['course'],
		'modalDesc' => 'デイトラ Web制作コースの学習記録です。'
	],
	[
		'id' => 107,
		'page' => ['coding'],
		'title' => 'Progate（プロゲート）',
		'image' => './assets/images/studies/progate.jpg',
		'alt' => '',
		'desc' => 'Progate（プロゲート）',
		'tech' => 'HTML、CSS、jQuery、JS、PHP',
		'tool' => 'VSCode',
		'url' => 'https://prog-8.com/dashboard',
		'category' => ['course'],
		'modalDesc' => 'Progate（プロゲート）の学習記録です。'
	],
	[
		'id' => 108,
		'page' => ['coding'],
		'title' => 'ドットインストール',
		'image' => './assets/images/studies/dotinstall.PNG',
		'alt' => '',
		'desc' => 'ドットインストール',
		'tech' => 'HTML、CSS、jQuery、JS、PHP',
		'tool' => 'VSCode',
		'url' => 'https://dotinstall.com/users/mint777',
		'category' => ['course'],
		'modalDesc' => 'ドットインストールの学習記録です。'
	],
	[
		'id' => 109,
		'page' => ['coding'],
		'title' => 'paizaラーニング',
		'image' => './assets/images/studies/paiza.PNG',
		'alt' => '',
		'desc' => 'paizaラーニング',
		'tech' => 'HTML、CSS、jQuery、JS、PHP',
		'tool' => 'VSCode',
		'url' => 'https://paiza.jp/works/mypage',
		'category' => ['course'],
		'modalDesc' => 'paizaラーニングの学習記録です。'
	],
	[
		'id' => 110,
		'page' => ['coding'],
		'title' => 'Udemy',
		'image' => './assets/images/studies/udemy.PNG',
		'alt' => '',
		'desc' => 'Udemy',
		'tech' => 'HTML、CSS、jQuery、JS、PHP',
		'tool' => 'VSCode',
		'url' => 'https://www.udemy.com/home/my-courses/learning/',
		'category' => ['course'],
		'modalDesc' => 'Udemyの学習記録です。'
	],
]);

// // お問い合わせ通知メール送信 //
// const _WEB_SEND_REPORT_MAIL_URL = _WEB_ROOT .'mail.php';

// const _COMPANY_NAME_KEY = 'company_name';
// const _NAME_KEY = 'customer-name';
// const _PERSON_IN_CHARGE_KEY = 'person_in_charge';
// const _TEL_KEY = 'customer-tel';
// const _EMAIL_KEY = 'mail_address';
// const _MESSAGE_KEY = 'customer-message';

// const _FROM_MAIL_ADDRESS = 'info@shun-portfolio.site';
// const _REPORT_MAIL_SUBJECT = 'HPから問い合わせがありました';
// const _REPORT_MAIL_BODY = '＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝

// 会社名：[' ._COMPANY_NAME_KEY. ']
// お名前：[' ._NAME_KEY. ']
// 電話番号：[' ._TEL_KEY. ']
// メールアドレス：[' ._EMAIL_KEY. ']
// お問い合わせ内容：
// [' ._MESSAGE_KEY. ']

// ＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝＝

// 日時：[today]
// IP：[ip]
// HOST：[host]
// UserAgent：[browser]
// リンク元：[link_url]';

?>