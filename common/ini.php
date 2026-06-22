<?php

// サーバーパス //
const _SERVER_ROOT = '/home/xs202510/shun-portfolio.site/public_html/';
const _PROFILE_NAME = '';  // プロジェクトのルート名
const _PROFILE_ROOT = _SERVER_ROOT . _PROFILE_NAME . '';
const _COMMON_DIR = _SERVER_ROOT .'common/';

// ホームパスやテンプレートパスの設定
const _HOME_PATH = '';
const _WEB_PATH = _PROFILE_ROOT . _HOME_PATH;
const _TEMPLATE_PATH = _WEB_PATH . 'template/';

// ウェブパスの設定（URL パス）
const _WEB_ROOT = '/';

// アセットディレクトリ
const _ASSETS_DIR = _WEB_ROOT .'assets/';
const _CSS_DIR = _ASSETS_DIR .'css/';
const _IMG_DIR = _ASSETS_DIR .'img/';
const _JS_DIR = _ASSETS_DIR .'js/';
const _LIB_DIR = _ASSETS_DIR .'lib/';
const _SCSS_DIR = _ASSETS_DIR .'scss/';
const _VIDEO_DIR = _ASSETS_DIR .'video/';

// メイン・グローバルディレクトリ
const _MAIN_DIR = _WEB_ROOT .'main/';
const _CONTACT_DIR = _WEB_ROOT .'contact/';
const _LEGALS_DIR = _WEB_ROOT .'legals/';

// 事業部ディレクトリ
const _WEB_DIR = _WEB_ROOT .'01-web-creation/';
const _SCHOOL_DIR = _WEB_ROOT .'02-school/';
const _SUPPORT_DIR = _WEB_ROOT .'03-support/';

// WordPressディレクトリ
const _BLOG_DIR = _WEB_ROOT .'blog/';

require('define.inc.php');
?>
