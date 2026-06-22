<?php

// サーバーパス //
const _SERVER_ROOT = 'C:/xampp/htdocs/';
const _PROFILE_NAME = 'shun-portfolio/';  // プロジェクトのルート名
const _PROFILE_ROOT = _SERVER_ROOT . _PROFILE_NAME . '/';
const _COMMON_DIR = _SERVER_ROOT .'common/';

// ホームパスやテンプレートパスの設定
const _HOME_PATH = '';
const _WEB_PATH = _PROFILE_ROOT . _HOME_PATH;
const _TEMPLATE_PATH = _WEB_PATH . 'template/';

// ウェブパスの設定（URL パス）
const _WEB_ROOT = '/shun-portfolio/';

// アセットディレクトリ
const _ASSETS_DIR = _WEB_ROOT .'assets/';
const _CSS_DIR = _ASSETS_DIR .'css/';
const _IMG_DIR = _ASSETS_DIR .'images/';
const _JS_DIR = _ASSETS_DIR .'js/';
const _LIB_DIR = _ASSETS_DIR .'lib/';
const _SCSS_DIR = _ASSETS_DIR .'scss/';
const _VIDEO_DIR = _ASSETS_DIR .'video/';

require('define.inc.php');

// // 開発用リモートIP
// const _DEV_REMOTE_ADDR = '118.237.144.170';

// // ログをコンソールに出力する関数
// function console_log($data){
//     echo '<script>';
//     echo 'console.log('.json_encode($data).')';
//     echo '</script>';
// }
?>
