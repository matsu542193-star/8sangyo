<?php
/**
 * Plugin Name: 8産業 害獣駆除トップ
 * Description: 固定ページのテンプレートに「害獣駆除トップ（8産業）」を追加します。ページの中身（デザイン・文章・構造化データ）は template.php に入っています。止めるときは、このプラグインを停止するだけで元に戻ります。
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: 蜂の巣駆除産業（8産業）
 * License: GPL-2.0-or-later
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
const GAICHU8_TEMPLATE = 'gaichu8-top';

/* 固定ページの「テンプレート」選択肢に追加 */
add_filter( 'theme_page_templates', function ( $templates ) {
	$templates[ GAICHU8_TEMPLATE ] = '害獣駆除トップ（8産業）';
	return $templates;
} );

/* そのテンプレートを選んだページだけ、このプラグインの template.php で表示する */
add_filter( 'template_include', function ( $template ) {
	if ( is_page() && GAICHU8_TEMPLATE === get_page_template_slug( get_queried_object_id() ) ) {
		return __DIR__ . '/template.php';
	}
	return $template;
} );
