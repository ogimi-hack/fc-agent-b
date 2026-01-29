<?php
// Contact Form 7で自動挿入されるPタグ、brタグを削除
add_filter('wpcf7_autop_or_not', 'wpcf7_autop_return_false');
function wpcf7_autop_return_false() {
  return false;
}

function replace_wp_jquery_with_cdn() {
  // 1. WordPressの同梱のjQueryを外す
  wp_deregister_script('jquery');

  // 2. CDN経由でjQueryを読み込む（ヘッダー内で。フッター内で読み込みたい場合は第五引数をtrueにする。）
  wp_enqueue_script('jquery', 'https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js', array(), '3.7.1', false);
}
add_action('wp_enqueue_scripts', 'replace_wp_jquery_with_cdn');