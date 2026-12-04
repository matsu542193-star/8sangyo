<?php
/*
Template Name: 害獣駆除トップ（8産業）
Description: 害獣駆除のトップページ（蜂の巣駆除産業／8産業）。デザイン・文章はこのファイルに入っています。
*/
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$gaichu_url    = get_permalink();
$gaichu_assets = get_stylesheet_directory_uri() . '/gaichu';
$gaichu_home   = home_url( '/' );

/* wp_head・wp_body_open・wp_footer は呼ぶが、出力からは「アクセス解析のタグ（GTM・GA）」だけを残す。
   AFFINGERのCSS・title・description・canonical などが二重に出てデザインやSEOが崩れるのを防ぐため。 */
function gaichu_keep_analytics( $buffer, $tag ) {
	preg_match_all( '#<' . $tag . '\b[^>]*>.*?</' . $tag . '>#is', $buffer, $m );
	$keep = array();
	foreach ( $m[0] as $block ) {
		if ( preg_match( '/googletagmanager|gtag\(|dataLayer/i', $block ) ) {
			$keep[] = $block;
		}
	}
	return implode( "\n", $keep );
}
ob_start();
wp_head();
$gaichu_head_analytics = gaichu_keep_analytics( ob_get_clean(), 'script' );
ob_start();
if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
}
$gaichu_body_analytics = gaichu_keep_analytics( ob_get_clean(), 'noscript' );
?><!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>埼玉・飯能の害獣駆除｜ネズミ・アライグマ・ハクビシン・蜂の巣｜蜂の巣駆除産業（8産業）</title>
<meta name="description" content="埼玉県飯能市を拠点に、ネズミ・アライグマ・ハクビシン・コウモリ・鳩・蜂の巣の害獣駆除を行う蜂の巣駆除産業（8産業）。仲介サイト・代理店を通さず8産業が直接うかがうので、中間マージン0円。施工実績1,000件以上。入間・狭山・日高・所沢・青梅・坂戸・熊谷など埼玉県・東京都西多摩エリアに対応。電話・LINEで相談できます。">
<link rel="canonical" href="<?php echo esc_url( $gaichu_url ); ?>">
<meta name="theme-color" content="#0c0c0c">
<meta property="og:type" content="website">
<meta property="og:locale" content="ja_JP">
<meta property="og:site_name" content="蜂の巣駆除産業（8産業）">
<meta property="og:title" content="埼玉・飯能の害獣駆除は、地元の専門店へ｜蜂の巣駆除産業（8産業）">
<meta property="og:description" content="ネズミ・アライグマ・ハクビシン・コウモリ・鳩・蜂の巣の駆除。仲介サイト・代理店を通さないから、中間マージン0円。電話・LINEで相談できます。">
<meta property="og:url" content="<?php echo esc_url( $gaichu_url ); ?>">
<!-- [OGP画像] 1200×630 のWebPまたはJPGが届いたら og:image を追加 -->
<meta name="twitter:card" content="summary_large_image">

<!-- 日本語フォントは子テーマから自前配信（ページで使う文字だけに絞った軽量版） -->
<link rel="preload" as="font" type="font/woff2" href="<?php echo esc_url( $gaichu_assets ); ?>/fonts/zkg-400.woff2?ver=20261204" crossorigin>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' fill='%23C33A1F'/%3E%3Ctext x='16' y='24' font-size='24' font-family='serif' font-weight='700' text-anchor='middle' fill='%23fff'%3E8%3C/text%3E%3C/svg%3E">

<script>
  /* 動きを許可している環境だけ、出現アニメーション用の初期状態（非表示）を有効にする。
     ライブラリが読めなかった場合も2.5秒で必ず表示に戻す。 */
  (function () {
    var d = document.documentElement;
    if (window.matchMedia && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      d.classList.add('motion-on');
      setTimeout(function () { if (!window.__motionReady) d.classList.remove('motion-on'); }, 2500);
    }
  })();
</script>

<style>
@font-face { font-family: "Zen Kaku Gothic New"; font-style: normal; font-weight: 400; font-display: swap; src: url("<?php echo esc_url( $gaichu_assets ); ?>/fonts/zkg-400.woff2?ver=20261204") format("woff2"); }
@font-face { font-family: "Zen Kaku Gothic New"; font-style: normal; font-weight: 500; font-display: swap; src: url("<?php echo esc_url( $gaichu_assets ); ?>/fonts/zkg-500.woff2?ver=20261204") format("woff2"); }
@font-face { font-family: "Zen Kaku Gothic New"; font-style: normal; font-weight: 700; font-display: swap; src: url("<?php echo esc_url( $gaichu_assets ); ?>/fonts/zkg-700.woff2?ver=20261204") format("woff2"); }
@font-face { font-family: "Zen Kaku Gothic New"; font-style: normal; font-weight: 900; font-display: swap; src: url("<?php echo esc_url( $gaichu_assets ); ?>/fonts/zkg-900.woff2?ver=20261204") format("woff2"); }
@font-face { font-family: "Shippori Mincho B1"; font-style: normal; font-weight: 700; font-display: swap; src: url("<?php echo esc_url( $gaichu_assets ); ?>/fonts/smb-700.woff2?ver=20261204") format("woff2"); }
@font-face { font-family: "Shippori Mincho B1"; font-style: normal; font-weight: 800; font-display: swap; src: url("<?php echo esc_url( $gaichu_assets ); ?>/fonts/smb-800.woff2?ver=20261204") format("woff2"); }

/* ============ 0. Tokens ============ */
html, body { background: #ffffff; }
:root {
  --bg-dark: #0c0c0c;
  --bg: #ffffff;
  --bg-sub: #F4F4F2;
  --ink: #1E1E1E;
  --ink-sub: #5A5A5A;
  --rule: #DADADA;
  --shu: #C33A1F;          /* 朱：メインボタン／番号／小見出しラベル の3種類だけ */
  --shu-hover: #8f2915;
  --shu-on-dark: #ff9a85;
  --line: #06C755;
  --f-sans: "Zen Kaku Gothic New", "Hiragino Kaku Gothic ProN", "Hiragino Sans", "Noto Sans JP", Meiryo, sans-serif;
  --f-mincho: "Shippori Mincho B1", "Hiragino Mincho ProN", "Yu Mincho", serif;
  --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
  --gutter: 20px;
  --max: 1200px;
  --bar-h: 64px;
}
@media (min-width: 768px) { :root { --gutter: 40px; } }
@media (min-width: 1200px) { :root { --gutter: 56px; } }

/* ============ 1. Base ============ */
*, *::before, *::after { box-sizing: border-box; }
html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; scroll-padding-top: 80px; }
@media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
body {
  margin: 0;
  font-family: var(--f-sans);
  font-size: 16px;
  line-height: 1.85;
  color: var(--ink);
  font-weight: 400;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  overflow-x: clip;
  padding-bottom: calc(var(--bar-h) + env(safe-area-inset-bottom));
  line-break: strict;
}
/* 文節での改行は、見出しと短い説明文だけ（本文全体にかけると描画が重くなる） */
.hero__lead, .sec-lead, .hero__box p, .final p { word-break: auto-phrase; }
@media (min-width: 1024px) { body { font-size: 17px; padding-bottom: 0; } }
::selection { background: rgba(195, 58, 31, .22); }
img, svg, video, iframe { display: block; max-width: 100%; }
a { color: inherit; text-underline-offset: .2em; text-decoration-thickness: 1px; }
a:hover { text-decoration-thickness: 2px; }
:focus-visible { outline: 2px solid var(--ink); outline-offset: 3px; }
.on-dark :focus-visible, .hero :focus-visible { outline-color: #fff; }
h1, h2, h3, h4 { margin: 0; font-feature-settings: "palt"; letter-spacing: .03em; font-weight: 700; line-height: 1.35; word-break: auto-phrase; text-wrap: balance; }
p { margin: 0; }
ul, ol { margin: 0; padding: 0; list-style: none; }
table { border-collapse: collapse; width: 100%; }
.mincho { font-family: var(--f-mincho); font-weight: 800; }
.num { font-variant-numeric: tabular-nums; }
.sr-only { position: absolute !important; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
.skip { position: absolute; left: 12px; top: -60px; z-index: 100; background: var(--ink); color: #fff; padding: 10px 16px; }
.skip:focus { top: 12px; }
/* グリッドの子が表の最小幅で広がらないように */
.summary__grid > *, .sec-head > *, .price-grid > *, .corp > *, .services > *, .greet > *, .media-grid > *, .area-grid > *, .faq-wrap > *, .hero__body > *, .kodawari > * { min-width: 0; }
.wrap { width: 100%; max-width: calc(var(--max) + var(--gutter) * 2); margin: 0 auto; padding: 0 var(--gutter); }
.section { padding: 88px 0; }
@media (min-width: 1024px) { .section { padding: 128px 0; } }
.section--sub { background: var(--bg-sub); }
.on-dark { background: var(--bg-dark); color: #fff; }

/* 仮の枠 [ ]：未確定の情報。勝手に埋めない */
.tbd {
  display: inline-block;
  padding: 0 .45em;
  border: 1px dashed #9a9a9a;
  background: repeating-linear-gradient(-45deg, transparent 0 6px, rgba(0,0,0,.035) 6px 12px);
  color: var(--ink-sub);
  font-size: .9em;
  line-height: 1.7;
  border-radius: 2px;
  font-weight: 500;
}
.on-dark .tbd { color: #c9c9c9; border-color: #6a6a6a; background: rgba(255,255,255,.04); }

/* 写真待ちのグレー枠 */
.ph {
  --ph-bg: #E9E8E4; --ph-mark: #9c9a94;
  position: relative;
  background: var(--ph-bg);
  display: flex; align-items: flex-end;
  overflow: hidden;
}
/* 四隅のトンボ（印刷の目印）。写真が入ったら枠ごと差し替える */
.ph::after {
  content: "";
  position: absolute; inset: 14px;
  background:
    linear-gradient(var(--ph-mark), var(--ph-mark)) left top / 18px 1px,
    linear-gradient(var(--ph-mark), var(--ph-mark)) left top / 1px 18px,
    linear-gradient(var(--ph-mark), var(--ph-mark)) right top / 18px 1px,
    linear-gradient(var(--ph-mark), var(--ph-mark)) right top / 1px 18px,
    linear-gradient(var(--ph-mark), var(--ph-mark)) left bottom / 18px 1px,
    linear-gradient(var(--ph-mark), var(--ph-mark)) left bottom / 1px 18px,
    linear-gradient(var(--ph-mark), var(--ph-mark)) right bottom / 18px 1px,
    linear-gradient(var(--ph-mark), var(--ph-mark)) right bottom / 1px 18px;
  background-repeat: no-repeat;
  pointer-events: none;
}
.ph__label {
  position: relative; z-index: 1;
  margin: 28px; padding: 0;
  font-size: 13px; line-height: 1.6; color: var(--ink-sub);
}
.ph__label b { display: block; color: var(--ink); font-weight: 700; letter-spacing: .14em; font-size: 12px; margin-bottom: 2px; }

/* ============ 2. Labels / headings ============ */
.label {
  display: inline-flex; align-items: center; gap: 10px;
  font-size: 13px; letter-spacing: .16em; font-weight: 700;
  color: var(--shu);
  text-transform: uppercase;
}
.label::before { content: ""; width: 28px; height: 1px; background: currentColor; }
.on-dark .label { color: var(--shu-on-dark); }
.sec-head { display: grid; gap: 18px; margin-bottom: 48px; }
@media (min-width: 1024px) {
  .sec-head { grid-template-columns: 220px 1fr; align-items: start; gap: 40px; margin-bottom: 64px; }
}
.sec-num {
  font-family: var(--f-mincho); font-weight: 800;
  font-size: 15px; letter-spacing: .08em; color: var(--shu);
  display: flex; align-items: baseline; gap: 12px;
}
.sec-num strong { font-size: 56px; line-height: 1; letter-spacing: -.02em; }
.on-dark .sec-num { color: var(--shu-on-dark); }
.sec-title { font-size: clamp(26px, 4.2vw, 44px); line-height: 1.4; letter-spacing: .01em; }
.sec-lead { margin-top: 18px; color: var(--ink-sub); max-width: 40em; }
.on-dark .sec-lead { color: rgba(255,255,255,.74); }

/* ============ 3. Buttons ============ */
.btn {
  --btn-bg: var(--ink); --btn-fg: #fff; --btn-dot-bg: #fff; --btn-dot-fg: var(--ink);
  display: inline-flex; align-items: center; justify-content: space-between; gap: 16px;
  min-height: 56px; padding: 8px 8px 8px 26px;
  border-radius: 999px;
  background: var(--btn-bg); color: var(--btn-fg);
  font-size: 16px; font-weight: 700; letter-spacing: .04em; line-height: 1.3;
  text-decoration: none;
  transition: background-color .2s var(--ease-out), transform .2s var(--ease-out);
}
.btn:active { transform: scale(.97); }
.btn__dot {
  flex: none; width: 40px; height: 40px; border-radius: 50%;
  display: grid; place-items: center;
  background: var(--btn-dot-bg); color: var(--btn-dot-fg);
  transition: transform .35s var(--ease-out);
}
.btn__dot svg { width: 18px; height: 18px; }
.btn:hover .btn__dot { transform: rotate(-45deg); }
.btn--shu { --btn-bg: var(--shu); --btn-dot-fg: var(--shu); }
.btn--shu:hover { --btn-bg: var(--shu-hover); }
.btn--line { --btn-bg: var(--line); --btn-fg: #0c0c0c; --btn-dot-bg: #0c0c0c; --btn-dot-fg: var(--line); }
.btn--line:hover { --btn-bg: #05b04b; }
.btn--ghost { --btn-bg: transparent; --btn-fg: var(--ink); --btn-dot-bg: var(--ink); --btn-dot-fg: #fff; box-shadow: inset 0 0 0 1px var(--ink); }
.btn--ghost:hover { --btn-bg: var(--bg-sub); }
.on-dark .btn--ghost { --btn-fg: #fff; --btn-dot-bg: #fff; --btn-dot-fg: var(--ink); box-shadow: inset 0 0 0 1px rgba(255,255,255,.5); }
.on-dark .btn--ghost:hover { --btn-bg: rgba(255,255,255,.08); }
.btn small { display: block; font-size: 12px; font-weight: 500; letter-spacing: .02em; opacity: .85; }
.btn-row { display: flex; flex-wrap: wrap; gap: 12px; }

/* ============ 4. Header ============ */
.site-header {
  position: fixed; inset: 0 0 auto 0; z-index: 50;
  color: #fff;
  transition: background-color .3s var(--ease-out), color .3s var(--ease-out), box-shadow .3s var(--ease-out);
}
.site-header.is-solid { background: rgba(255,255,255,.96); color: var(--ink); box-shadow: 0 1px 0 var(--rule); backdrop-filter: saturate(1.4) blur(8px); }
.site-header__in { display: flex; align-items: center; justify-content: space-between; gap: 24px; height: 72px; }
.logo { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; }
.logo__mark {
  width: 40px; height: 40px; flex: none;
  background: var(--shu); color: #fff;
  display: grid; place-items: center;
  font-family: var(--f-mincho); font-weight: 800; font-size: 28px; line-height: 1;
  padding-bottom: 2px;
}
.logo__text { display: grid; line-height: 1.2; }
.logo__text b { font-size: 19px; font-weight: 900; letter-spacing: .04em; }
.logo__text span { font-size: 12px; letter-spacing: .08em; opacity: .8; }
.gnav { display: none; }
@media (min-width: 1100px) {
  .gnav { display: block; }
  .gnav ul { display: flex; gap: 28px; }
  .gnav a { font-size: 14px; font-weight: 500; text-decoration: none; letter-spacing: .04em; padding: 8px 0; }
  .gnav a:hover { text-decoration: underline; }
}
.header-tel { display: none; }
@media (min-width: 768px) {
  .header-tel { display: inline-flex; min-height: 48px; padding: 6px 6px 6px 20px; font-size: 15px; }
  .header-tel .btn__dot { width: 36px; height: 36px; }
}
.header-actions { display: flex; align-items: center; gap: 12px; }
.menu-btn {
  width: 48px; height: 48px; border: 0; border-radius: 50%;
  background: transparent; color: inherit; cursor: pointer;
  display: grid; place-items: center;
  box-shadow: inset 0 0 0 1px currentColor;
}
.menu-btn span, .menu-btn span::before, .menu-btn span::after { display: block; width: 18px; height: 1.5px; background: currentColor; position: relative; transition: transform .3s var(--ease-out); }
.menu-btn span::before, .menu-btn span::after { content: ""; position: absolute; left: 0; }
.menu-btn span::before { top: -6px; } .menu-btn span::after { top: 6px; }
@media (min-width: 1100px) { .menu-btn { display: none; } }
.drawer {
  position: fixed; inset: 0; z-index: 60;
  background: var(--bg-dark); color: #fff;
  padding: 96px var(--gutter) 40px;
  display: none; overflow-y: auto;
}
.drawer.is-open { display: block; }
.drawer ul { border-top: 1px solid rgba(255,255,255,.18); }
.drawer li { border-bottom: 1px solid rgba(255,255,255,.18); }
.drawer a.drawer__link { display: flex; justify-content: space-between; padding: 18px 0; font-size: 20px; font-weight: 700; text-decoration: none; }
.drawer .btn-row { margin-top: 32px; }
.drawer .btn { width: 100%; }
.drawer__close { position: absolute; top: 12px; right: var(--gutter); width: 48px; height: 48px; border: 0; border-radius: 50%; background: transparent; color: #fff; box-shadow: inset 0 0 0 1px rgba(255,255,255,.6); font-size: 24px; cursor: pointer; }

/* ============ 5. Hero ============ */
.hero {
  position: relative; isolation: isolate;
  min-height: 100vh; min-height: 100svh;
  background: var(--bg-dark); color: #fff;
  display: flex; flex-direction: column; justify-content: flex-start;
  overflow: hidden;
}
.hero__media { position: absolute; inset: 0; z-index: -2; transform-origin: 60% 40%; }
img.hero__media { display: block; width: 100%; height: 100%; object-fit: cover; object-position: 50% 62%; }
/* 写真ありのヒーロー：スマホは「写真 → 文章」の縦積み、PCは右に写真・左は墨で文章を読みやすく */
@media (max-width: 1023px) {
  .hero { min-height: 0; }
  img.hero__media { position: relative; z-index: 0; height: auto; aspect-ratio: 4 / 3.2; object-position: 50% 70%; }
  .hero::before { background: linear-gradient(180deg, rgba(12,12,12,.62) 0, rgba(12,12,12,.3) 80px, rgba(12,12,12,0) 130px); height: 140px; }
  .hero .hero__body { padding-top: 28px; }
}
@media (min-width: 1024px) {
  img.hero__media { left: 34%; width: 66%; object-position: 50% 50%; }
  .hero__ghost { display: none; }
}
.hero__media.ph { --ph-bg: radial-gradient(120% 90% at 75% 20%, #2b2a27 0%, #141413 60%, #0c0c0c 100%); --ph-mark: rgba(255,255,255,.3); align-items: flex-start; justify-content: flex-end; }
.hero__media.ph::after { display: none; }
.hero__media .ph__label { margin: 92px var(--gutter) 0 var(--gutter); font-size: 12px; color: rgba(255,255,255,.6); text-align: right; }
.hero__media .ph__label b { color: rgba(255,255,255,.85); }
/* 大きな「8」を薄く敷く（装飾。読み上げ・コントラスト判定の対象外にするため疑似要素で） */
.hero__ghost { position: absolute; z-index: -1; left: 52vw; top: 6vh; width: 50vw; height: 100vh; overflow: hidden; pointer-events: none; }
@media (max-width: 767px) { .hero__ghost { display: none; } }
.hero__ghost::before { content: "8"; font-family: var(--f-mincho); font-weight: 800; font-size: min(118vh, 62vw); line-height: .8; display: block; color: rgba(255,255,255,.035); }
/* 右端の縦書き（PCのみ） */
.hero__tate { display: none; }
@media (min-width: 1024px) {
  .hero__tate {
    display: block; position: absolute; right: var(--gutter); top: 170px;
    writing-mode: vertical-rl; font-family: var(--f-mincho); font-weight: 700;
    font-size: 15px; letter-spacing: .42em; color: rgba(255,255,255,.72);
    padding-top: 40px; border-top: 1px solid rgba(255,255,255,.3);
  }
}
/* フィルムの粒子（暗い面のデジタル臭さを消す） */
.hero::after, .on-dark::before, .site-footer::before {
  content: ""; position: absolute; inset: 0; pointer-events: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='2' stitchTiles='stitch'/%3E%3CfeColorMatrix values='0 0 0 0 1 0 0 0 0 1 0 0 0 0 1 0 0 0 .6 0'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
  opacity: .05;
}
.hero::after { z-index: 0; }
.on-dark, .site-footer { position: relative; isolation: isolate; }
.on-dark::before, .site-footer::before { z-index: -1; }
.hero::before {
  content: ""; position: absolute; inset: 0; z-index: -1;
  background: linear-gradient(180deg, rgba(12,12,12,.35) 0%, rgba(12,12,12,0) 28%, rgba(12,12,12,.25) 55%, rgba(12,12,12,.88) 100%);
}
@media (min-width: 1024px) {
  .hero::before {
    background:
      linear-gradient(90deg, #0c0c0c 34%, rgba(12,12,12,.72) 44%, rgba(12,12,12,.2) 60%, rgba(12,12,12,0) 72%),
      linear-gradient(180deg, rgba(12,12,12,.4) 0%, rgba(12,12,12,0) 22%, rgba(12,12,12,0) 62%, rgba(12,12,12,.85) 100%);
  }
}
.hero__body, .hero__band { position: relative; z-index: 1; }
/* 上端を固定（フォント読み込みでの位置ずれ防止）しつつ、画面下寄りに置く */
.hero__band { margin-top: auto; }
.hero__body { padding-top: max(168px, calc(100svh - 720px)); padding-bottom: 36px; display: grid; gap: 32px; align-items: end; }
@media (min-width: 1024px) { .hero__body { grid-template-columns: 1fr 260px; padding-bottom: 48px; } }
.hero__eyebrow { font-size: 13px; letter-spacing: .12em; font-weight: 700; color: rgba(255,255,255,.86); display: flex; align-items: center; gap: 12px; }
.hero__eyebrow::before { content: ""; width: 28px; height: 1px; background: currentColor; }
.hero h1 {
  margin-top: 20px;
  font-size: clamp(40px, 7.4vw, 100px);
  line-height: 1.18; letter-spacing: -.01em; font-weight: 700;
  text-shadow: 0 16px 38px rgba(0,0,0,.32);
}
.hero h1 .kicker { display: block; font-size: clamp(17px, 1.9vw, 24px); font-weight: 700; letter-spacing: .08em; margin-bottom: .55em; text-shadow: none; color: rgba(255,255,255,.88); }
.hero h1 .line { display: block; white-space: nowrap; }
.hero h1 .mincho { font-weight: 800; letter-spacing: .02em; }
.hero__lead { margin-top: 24px; line-height: 1.75; max-width: 34em; color: rgba(255,255,255,.86); text-shadow: 0 2px 18px rgba(0,0,0,.42); }
.hero .btn-row { margin-top: 32px; }
@media (max-width: 520px) { .hero .btn-row .btn { width: 100%; } }
.hero__box {
  border: 1px solid rgba(255,255,255,.4);
  padding: 20px 22px;
  background: rgba(12,12,12,.42);
  backdrop-filter: blur(6px);
  justify-self: start;
  min-width: 220px;
}
.hero__box dl { margin: 0; }
.hero__box dt { font-size: 13px; letter-spacing: .1em; color: rgba(255,255,255,.8); }
.hero__box dd { margin: 6px 0 0; font-family: var(--f-mincho); font-weight: 800; font-size: 44px; line-height: 1.1; }
.hero__box dd span { font-size: 22px; margin-left: 4px; }
.hero__box p { margin-top: 10px; font-size: 13px; line-height: 1.6; color: rgba(255,255,255,.78); }
@media (min-width: 1024px) { .hero__box { justify-self: end; } }
.hero__band { border-top: 1px solid rgba(255,255,255,.22); }
.hero__band ul { display: grid; grid-template-columns: 1fr 1fr; }
@media (min-width: 900px) { .hero__band ul { grid-template-columns: repeat(4, 1fr); } }
.hero__band li { padding: 16px 12px 18px 0; font-size: 14px; line-height: 1.5; color: rgba(255,255,255,.82); }
.hero__band li + li { padding-left: 16px; border-left: 1px solid rgba(255,255,255,.22); }
@media (max-width: 899px) { .hero__band li:nth-child(3) { border-left: 0; padding-left: 0; } .hero__band li:nth-child(n+3) { border-top: 1px solid rgba(255,255,255,.22); } }
.hero__band strong { display: block; color: #fff; font-size: 18px; font-weight: 900; letter-spacing: .02em; }

/* ============ 6. Tables ============ */
.table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; border-top: 2px solid var(--ink); }
.on-dark .table-scroll { border-top-color: #fff; }
.table-scroll:focus-visible { outline-offset: 4px; }
.scroll-hint { display: block; margin-top: 10px; font-size: 13px; color: var(--ink-sub); }
.on-dark .scroll-hint { color: rgba(255,255,255,.7); }
@media (min-width: 900px) { .scroll-hint { display: none; } }
.tbl { min-width: 640px; }
.tbl th, .tbl td { text-align: left; vertical-align: top; padding: 18px 16px; border-bottom: 1px solid var(--rule); }
.tbl thead th { font-size: 14px; color: var(--ink-sub); font-weight: 500; letter-spacing: .06em; padding-top: 14px; padding-bottom: 14px; }
.tbl tbody th { font-weight: 700; white-space: nowrap; }
.tbl th:first-child, .tbl td:first-child { padding-left: 0; }
.on-dark .tbl th, .on-dark .tbl td { border-bottom-color: rgba(255,255,255,.18); }
.on-dark .tbl thead th { color: rgba(255,255,255,.66); }
.tbl--kv { min-width: 0; }
.tbl--kv th { width: 28%; min-width: 7.5em; }
@media (max-width: 600px) {
  .tbl--kv tr { display: block; padding: 14px 0; border-bottom: 1px solid var(--rule); }
  .tbl--kv th, .tbl--kv td { display: block; width: auto; border: 0; padding: 0; }
  .tbl--kv th { font-size: 14px; color: var(--ink-sub); margin-bottom: 4px; }
}

/* ============ 7. Summary (AIO) ============ */
.summary { padding: 72px 0; border-bottom: 1px solid var(--rule); }
.summary__grid { display: grid; gap: 24px; }
@media (min-width: 1024px) { .summary__grid { grid-template-columns: 220px 1fr; gap: 40px; } }
.summary h2 { font-size: 22px; margin-top: 12px; }
.summary .note { margin-top: 12px; font-size: 14px; color: var(--ink-sub); }

/* ============ 8. Reason (dark) ============ */
.compare th.is-us, .compare td.is-us { background: rgba(255,255,255,.06); }
.compare thead th.is-us { color: #fff; font-weight: 700; }
.compare td.is-us strong { font-size: 18px; }
.compare td { color: rgba(255,255,255,.82); }
.compare td.is-us { color: #fff; }
.reason__foot { margin-top: 28px; display: grid; gap: 14px; font-size: 14px; color: rgba(255,255,255,.66); }
.reason__points { margin-top: 64px; display: grid; gap: 0; border-top: 1px solid rgba(255,255,255,.18); }
@media (min-width: 900px) { .reason__points { grid-template-columns: repeat(3, 1fr); } }
.reason__points li { padding: 28px 0; border-bottom: 1px solid rgba(255,255,255,.18); }
@media (min-width: 900px) { .reason__points li { padding: 32px 28px 32px 0; border-bottom: 0; } .reason__points li + li { padding-left: 28px; border-left: 1px solid rgba(255,255,255,.18); } }
.reason__points h3 { font-size: 19px; display: flex; gap: 14px; align-items: baseline; }
.reason__points h3 span { font-family: var(--f-mincho); color: var(--shu-on-dark); font-size: 15px; }
.reason__points p { margin-top: 10px; color: rgba(255,255,255,.74); font-size: 15px; }

/* ============ 9. Pest ============ */
.pest td:last-child { min-width: 16em; }
.pest tbody th small { display: block; font-weight: 400; font-size: 13px; color: var(--ink-sub); white-space: normal; }
.kodawari {
  margin-top: 96px; padding-top: 40px;
  border-top: 1px solid var(--ink);
  display: grid; gap: 24px;
}
.kodawari h3 { font-family: var(--f-mincho); font-weight: 800; font-size: clamp(26px, 6.4vw, 34px); line-height: 1.5; letter-spacing: .06em; }
.kodawari__text p { margin-top: 16px; color: var(--ink-sub); }
.kodawari__text .label { margin-top: 0; }
.kodawari .ph { aspect-ratio: 4 / 3; }
@media (min-width: 900px) {
  .kodawari { grid-template-columns: auto minmax(0, 1fr) minmax(0, 1.15fr); gap: 56px; align-items: start; padding-top: 56px; }
  .kodawari h3 { writing-mode: vertical-rl; font-size: clamp(30px, 3vw, 40px); line-height: 1.7; letter-spacing: .12em; height: 15.6em; word-break: keep-all; }
  .kodawari__text { padding-top: 8px; }
  .kodawari .ph { aspect-ratio: 4 / 5; }
}

/* ============ 10. After-care flow ============ */
.flow { display: grid; gap: 0; counter-reset: flow; border-top: 1px solid var(--ink); }
@media (min-width: 900px) { .flow { grid-template-columns: repeat(4, 1fr); } }
.flow li { position: relative; padding: 24px 0 26px; border-bottom: 1px solid var(--rule); }
@media (min-width: 900px) {
  .flow li { padding: 28px 28px 28px 0; border-bottom: 0; }
  .flow li + li { padding-left: 28px; border-left: 1px solid var(--rule); }
  .flow li:not(:last-child)::after { content: ""; position: absolute; right: -7px; top: 38px; width: 12px; height: 12px; border-top: 1px solid var(--ink); border-right: 1px solid var(--ink); transform: rotate(45deg); background: var(--bg-sub); }
}
.flow__n { font-family: var(--f-mincho); font-weight: 800; color: var(--shu); font-size: 15px; letter-spacing: .06em; }
.flow h3 { font-size: 19px; margin-top: 6px; }
.flow p { margin-top: 8px; font-size: 15px; color: var(--ink-sub); }

/* ============ 11. Services 03/04 ============ */
.services { display: grid; gap: 72px; }
@media (min-width: 1024px) { .services { grid-template-columns: 1fr 1fr; gap: 64px; } }
.services .sec-head { grid-template-columns: 1fr; margin-bottom: 32px; gap: 14px; }
.svc-list { border-top: 1px solid var(--ink); }
.svc-list li { display: grid; grid-template-columns: 9em 1fr; gap: 16px; padding: 18px 0; border-bottom: 1px solid var(--rule); }
@media (max-width: 520px) { .svc-list li { grid-template-columns: 1fr; gap: 4px; } }
.svc-list b { font-weight: 700; }
.svc-list span { color: var(--ink-sub); font-size: 15px; }

/* ============ 12. Corporate ============ */
.corp { display: grid; gap: 40px; }
@media (min-width: 1024px) { .corp { grid-template-columns: 1fr 1fr; gap: 64px; align-items: start; } }
.corp .ph { aspect-ratio: 3 / 2; }
.corp__plans { margin-top: 28px; display: grid; grid-template-columns: 1fr 1fr; border-top: 1px solid var(--ink); }
.corp__plans div { padding: 20px 16px 20px 0; border-bottom: 1px solid var(--rule); }
.corp__plans div + div { padding-left: 16px; border-left: 1px solid var(--rule); }
.corp__plans dt { font-weight: 700; }
.corp__plans dd { margin: 6px 0 0; color: var(--ink-sub); font-size: 15px; }

/* ============ 13. Price ============ */
.price-grid { display: grid; gap: 56px; }
@media (min-width: 1024px) { .price-grid { grid-template-columns: 1.4fr 1fr; gap: 64px; } }
.price td.amount { white-space: nowrap; }
.price tbody th small { display: block; font-weight: 400; font-size: 13px; color: var(--ink-sub); white-space: normal; margin-top: 2px; }
.price td.amount .tbd { display: block; width: fit-content; margin-top: 6px; }
.price td:last-child { min-width: 14em; }
.factors { border-top: 1px solid var(--ink); }
.factors li { display: grid; grid-template-columns: 2.4em 1fr; padding: 18px 0; border-bottom: 1px solid var(--rule); }
.factors li span { font-family: var(--f-mincho); font-weight: 800; color: var(--shu); }
.factors li b { display: block; }
.factors li p { font-size: 15px; color: var(--ink-sub); margin-top: 4px; }
.notes { margin-top: 20px; font-size: 14px; color: var(--ink-sub); display: grid; gap: 6px; }
.notes li { padding-left: 1em; text-indent: -1em; }
.notes li::before { content: "※"; }

/* ============ 14. Guarantee / license ============ */
.trust { display: grid; gap: 1px; background: var(--rule); border: 1px solid var(--rule); }
@media (min-width: 900px) { .trust { grid-template-columns: 1fr 1fr; } }
.trust > div { background: #fff; padding: 32px 28px; }
.trust h3 { font-size: 22px; margin-top: 12px; }
.trust p { margin-top: 12px; color: var(--ink-sub); }
.trust ul { margin-top: 16px; display: grid; gap: 8px; }

/* ============ 15. Steps ============ */
.steps { display: grid; gap: 0; border-top: 1px solid var(--ink); }
@media (min-width: 900px) { .steps { grid-template-columns: repeat(4, 1fr); } }
.steps li { padding: 28px 0; border-bottom: 1px solid var(--rule); }
@media (min-width: 900px) { .steps li { padding: 32px 24px 32px 0; } .steps li + li { padding-left: 24px; border-left: 1px solid var(--rule); } }
.steps__n { font-family: var(--f-mincho); font-weight: 800; color: var(--shu); font-size: 44px; line-height: 1; letter-spacing: -.02em; }
.steps h3 { margin-top: 16px; font-size: 19px; }
.steps p { margin-top: 8px; font-size: 15px; color: var(--ink-sub); }

/* ============ 16. FAQ ============ */
.faq-group + .faq-group { margin-top: 56px; }
.faq-group h3 { font-size: 15px; letter-spacing: .1em; color: var(--ink-sub); font-weight: 700; margin-bottom: 14px; }
.faq-list { border-top: 1px solid var(--ink); }
.faq-item { border-bottom: 1px solid var(--rule); }
.faq-item summary {
  list-style: none; cursor: pointer;
  display: grid; grid-template-columns: 2em 1fr 28px; gap: 8px; align-items: start;
  padding: 20px 0; font-weight: 700; font-size: 17px; line-height: 1.6;
}
.faq-item summary::-webkit-details-marker { display: none; }
.faq-item summary::before { content: "Q"; font-family: var(--f-mincho); font-weight: 800; font-size: 20px; line-height: 1.35; }
.faq-item summary::after {
  content: ""; width: 14px; height: 14px; margin: 6px auto 0;
  background: linear-gradient(currentColor, currentColor) center/14px 1.5px no-repeat, linear-gradient(currentColor, currentColor) center/1.5px 14px no-repeat;
  transition: transform .3s var(--ease-out);
}
.faq-item[open] summary::after { transform: rotate(45deg); }
.faq-a { display: grid; grid-template-columns: 2em 1fr 28px; gap: 8px; padding: 0 0 22px; color: var(--ink-sub); }
.faq-a::before { content: "A"; font-family: var(--f-mincho); font-weight: 800; font-size: 20px; line-height: 1.35; color: var(--ink); }
@media (min-width: 1024px) { .faq-wrap { display: grid; grid-template-columns: 220px 1fr; gap: 40px; } }

/* ============ 17. Greeting ============ */
.greet { display: grid; gap: 40px; }
@media (min-width: 1024px) { .greet { grid-template-columns: 5fr 7fr; gap: 72px; align-items: start; } }
.greet .ph { aspect-ratio: 4 / 5; }
.greet__stat { display: flex; flex-wrap: wrap; gap: 32px 48px; margin: 36px 0; padding: 24px 0; border-top: 1px solid var(--ink); border-bottom: 1px solid var(--rule); }
.greet__stat div { display: grid; }
.greet__stat dt { font-size: 14px; color: var(--ink-sub); }
.greet__stat dd { margin: 2px 0 0; font-family: var(--f-mincho); font-weight: 800; font-size: clamp(40px, 5.4vw, 64px); line-height: 1.1; letter-spacing: -.01em; }
.greet__stat dd small { font-family: var(--f-sans); font-size: 18px; font-weight: 700; margin-left: 4px; letter-spacing: 0; }
.greet__body { display: grid; gap: 16px; }
.greet__sign { margin-top: 28px; text-align: right; }
.greet__sign span { display: block; font-size: 14px; color: var(--ink-sub); }
.greet__sign b { font-family: var(--f-mincho); font-weight: 800; font-size: 26px; letter-spacing: .1em; }

/* ============ 18. Media / research ============ */
.media-grid { display: grid; gap: 48px; }
@media (min-width: 1024px) { .media-grid { grid-template-columns: 1fr 1.1fr; gap: 64px; align-items: start; } }
.media-list { border-top: 1px solid rgba(255,255,255,.4); }
.media-list li { padding: 22px 0; border-bottom: 1px solid rgba(255,255,255,.18); }
.media-list h3 { font-size: 19px; }
.media-list p { margin-top: 6px; color: rgba(255,255,255,.74); font-size: 15px; }
.video-frame { aspect-ratio: 16 / 9; }
.video-frame.ph { --ph-bg: #171716; --ph-mark: rgba(255,255,255,.35); }
.video-frame .ph__label { color: rgba(255,255,255,.7); }
.video-frame .ph__label b { color: #fff; }
.video-cap { margin-top: 12px; font-size: 14px; color: rgba(255,255,255,.66); }

/* ============ 19. Area ============ */
.area-grid { display: grid; gap: 48px; }
@media (min-width: 1024px) { .area-grid { grid-template-columns: 1fr 1.25fr; gap: 64px; } }
.area-grid .ph { aspect-ratio: 1 / 1; }
.branch { border-top: 1px solid var(--ink); }
.branch li { display: grid; grid-template-columns: 1fr auto; gap: 6px 16px; padding: 20px 0; border-bottom: 1px solid var(--rule); align-items: center; }
.branch h3 { font-size: 18px; }
.branch p { grid-column: 1 / 2; color: var(--ink-sub); font-size: 15px; }
.branch .map { grid-column: 2; grid-row: 1 / span 3; font-size: 14px; }
.branch .addr { font-size: 14px; }
@media (max-width: 767px) {
  .branch li { grid-template-columns: 1fr; }
  .branch .map { grid-column: 1; grid-row: auto; justify-self: start; margin-top: 4px; }
}
.towns { margin-top: 24px; font-size: 15px; color: var(--ink-sub); }

/* ============ 20. Voices ============ */
.voices { display: grid; gap: 1px; background: var(--rule); border: 1px solid var(--rule); }
@media (min-width: 900px) { .voices { grid-template-columns: repeat(3, 1fr); } }
.voices li { background: #fff; padding: 28px 24px; min-height: 180px; display: flex; flex-direction: column; justify-content: space-between; gap: 16px; }
.voices p { color: var(--ink-sub); font-size: 15px; }
.voices-cta { margin-top: 32px; display: flex; flex-wrap: wrap; gap: 16px 32px; align-items: center; }
.voices-cta p { color: var(--ink-sub); font-size: 15px; }

/* ============ 21. Final CTA ============ */
.final { padding: 112px 0 120px; }
.final h2 { font-size: clamp(30px, 5.2vw, 64px); line-height: 1.35; }
.final h2 .mincho { display: block; }
.final p { margin-top: 24px; max-width: 36em; color: rgba(255,255,255,.78); }
.final .btn-row { margin-top: 40px; }
.final .final__tel { max-width: none; }
.final__tel { margin-top: 64px; padding-top: 28px; border-top: 1px solid rgba(255,255,255,.22); font-size: 15px; color: rgba(255,255,255,.74); }
.final__tel a { font-family: var(--f-mincho); font-weight: 800; font-size: clamp(34px, 8.6vw, 120px); line-height: 1.05; color: #fff; text-decoration: none; letter-spacing: 0; display: block; white-space: nowrap; margin: 8px 0 12px; }
.final__tel a:hover { color: var(--shu-on-dark); }

/* ============ 22. Footer ============ */
.site-footer { background: var(--bg-dark); color: rgba(255,255,255,.78); border-top: 1px solid rgba(255,255,255,.14); padding: 48px 0 40px; font-size: 14px; overflow: hidden; }
.footer__word { display: block; margin: 0 0 32px; line-height: .78; pointer-events: none; }
.footer__word::before { content: "8産業"; font-family: var(--f-mincho); font-weight: 800; font-size: clamp(96px, 25vw, 360px); letter-spacing: -.02em; color: rgba(255,255,255,.07); white-space: nowrap; }
.site-footer .logo { color: #fff; }
.footer__grid { display: grid; gap: 28px; }
@media (min-width: 900px) { .footer__grid { grid-template-columns: 1fr auto; align-items: end; } }
.footer__nav { display: flex; flex-wrap: wrap; gap: 8px 24px; margin-top: 20px; }
.footer__nav a { text-decoration: none; }
.footer__nav a:hover { text-decoration: underline; }
.sns { display: flex; gap: 10px; }
.sns a { width: 48px; height: 48px; border-radius: 50%; display: grid; place-items: center; box-shadow: inset 0 0 0 1px rgba(255,255,255,.4); color: #fff; }
.sns a:hover { background: rgba(255,255,255,.1); }
.sns svg { width: 20px; height: 20px; }
.footer__meta { margin-top: 28px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,.14); display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px 24px; font-size: 13px; color: rgba(255,255,255,.62); }

/* ============ 23. Mobile fixed bar ============ */
.mbar {
  position: fixed; inset: auto 0 0 0; z-index: 40;
  display: grid; grid-template-columns: 1fr 1fr;
  height: calc(var(--bar-h) + env(safe-area-inset-bottom));
  padding-bottom: env(safe-area-inset-bottom);
  background: var(--bg-dark);
  box-shadow: 0 -1px 0 rgba(255,255,255,.12);
}
.mbar a { display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; font-weight: 700; font-size: 16px; letter-spacing: .04em; }
.mbar a svg { width: 20px; height: 20px; }
.mbar__tel { background: var(--shu); color: #fff; }
.mbar__line { background: var(--line); color: #0c0c0c; }
@media (min-width: 1024px) { .mbar { display: none; } }

/* ============ 23b. 朱の差し色を、各セクションの本文色より優先する ============ */
.section .label, .kodawari .label, .trust .label { color: var(--shu); }
.on-dark .label, .final .label { color: var(--shu-on-dark); }
.flow .flow__n, .steps .steps__n { color: var(--shu); }
.faq-wrap .sec-title { font-size: clamp(26px, 3vw, 34px); }

/* ============ 24. Motion initial states (JSが動く環境のみ) ============ */
.motion-on [data-hero],
.motion-on [data-reveal],
.motion-on [data-reveal-group] > * { opacity: 0; }
/* 見出しと説明文は最初から表示（LCPを遅らせない）。ぼかし→くっきりだけを動かす */
.motion-on [data-hero-soft] { filter: blur(8px); transform: translateY(16px); }
</style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "HomeAndConstructionBusiness",
      "@id": "<?php echo esc_url( $gaichu_home ); ?>#business",
      "name": "蜂の巣駆除産業（8産業）",
      "alternateName": ["8産業", "蜂の巣駆除産業"],
      "description": "埼玉県飯能市を拠点に、ネズミ・アライグマ・ハクビシン・コウモリ・鳩・蜂の巣の駆除を行う専門業者。仲介サイト・代理店を通さず、相談から作業まで直接お受けします。",
      "url": "<?php echo esc_url( $gaichu_home ); ?>",
      "telephone": "+81-70-2670-6907",
      "foundingDate": "2020",
      "founder": { "@type": "Person", "name": "松木 裕和" },
      "areaServed": [
        { "@type": "AdministrativeArea", "name": "埼玉県" },
        { "@type": "AdministrativeArea", "name": "東京都西多摩地域" },
        { "@type": "City", "name": "飯能市" },
        { "@type": "City", "name": "日高市" },
        { "@type": "City", "name": "入間市" },
        { "@type": "City", "name": "狭山市" },
        { "@type": "City", "name": "所沢市" },
        { "@type": "City", "name": "青梅市" },
        { "@type": "City", "name": "坂戸市" },
        { "@type": "City", "name": "熊谷市" }
      ],
      "knowsAbout": ["ネズミ駆除", "アライグマ駆除", "ハクビシン駆除", "コウモリ駆除", "鳩対策", "蜂の巣駆除", "スズメバチ駆除"],
      "sameAs": [
        "https://www.instagram.com/8sangyou/",
        "https://www.tiktok.com/@8sangyou",
        "https://www.youtube.com/@8sangyo",
        "<?php echo esc_url( $gaichu_home ); ?>"
      ],
      "address": {
        "@type": "PostalAddress",
        "postalCode": "357-0045",
        "addressRegion": "埼玉県",
        "addressLocality": "飯能市",
        "streetAddress": "笠縫417-20",
        "addressCountry": "JP"
      },
      "hasMap": "https://maps.app.goo.gl/ZwidxYAwoXA5SyF18",
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
        "opens": "08:00",
        "closes": "22:00"
      },
      "priceRange": "8,800円〜"
    },
    {
      "@type": "WebSite",
      "@id": "<?php echo esc_url( $gaichu_home ); ?>#website",
      "url": "<?php echo esc_url( $gaichu_home ); ?>",
      "name": "蜂の巣駆除産業（8産業）",
      "inLanguage": "ja",
      "publisher": { "@id": "<?php echo esc_url( $gaichu_home ); ?>#business" }
    },
    {
      "@type": "WebPage",
      "@id": "<?php echo esc_url( $gaichu_url ); ?>#webpage",
      "url": "<?php echo esc_url( $gaichu_url ); ?>",
      "name": "埼玉・飯能の害獣駆除｜ネズミ・アライグマ・ハクビシン・蜂の巣｜蜂の巣駆除産業（8産業）",
      "isPartOf": { "@id": "<?php echo esc_url( $gaichu_home ); ?>#website" },
      "about": { "@id": "<?php echo esc_url( $gaichu_home ); ?>#business" },
      "dateModified": "2026-12-04",
      "inLanguage": "ja",
      "breadcrumb": { "@id": "<?php echo esc_url( $gaichu_url ); ?>#breadcrumb" }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "<?php echo esc_url( $gaichu_url ); ?>#breadcrumb",
      "itemListElement": <?php
$gaichu_crumbs = array( array( 'name' => 'ホーム', 'item' => $gaichu_home ) );
if ( ! is_front_page() ) {
	$gaichu_crumbs[] = array( 'name' => '害獣駆除', 'item' => $gaichu_url );
}
$gaichu_items = array();
foreach ( $gaichu_crumbs as $i => $c ) {
	$gaichu_items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['item'] );
}
echo wp_json_encode( $gaichu_items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
?>
    }
  ]
}
</script>
<!-- FAQ_JSONLD_START -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "@id": "<?php echo esc_url( $gaichu_url ); ?>#faq",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "天井裏から音がします。何の動物かわかりますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "足音の大きさや聞こえる時間帯、フンの形でおおよその見当がつきます。LINEで写真・動画・録音を送っていただければ、現地に伺う前に見立てをお伝えします。"
      }
    },
    {
      "@type": "Question",
      "name": "市役所では駆除してもらえませんか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "多くの自治体では、家の中の害獣駆除の作業そのものは行っておらず、民間の業者に依頼するのが一般的です。お住まいの自治体の案内もあわせてご確認ください。"
      }
    },
    {
      "@type": "Question",
      "name": "駆除にはどのくらいの期間がかかりますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "被害の状況によりますが、調査から対策まで数日〜30日程度が目安です。"
      }
    },
    {
      "@type": "Question",
      "name": "子どもやペットがいても大丈夫ですか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "状況に合わせて薬剤や方法を調整し、お子さまやペットに配慮して作業します。気になることは事前にお伝えください。"
      }
    },
    {
      "@type": "Question",
      "name": "駆除したあと、また戻ってきませんか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "侵入口の封鎖まで行うことで、再発のリスクを下げます。作業日から3か月以内に再発した場合は、無料で再対応します。"
      }
    },
    {
      "@type": "Question",
      "name": "コウモリや鳩を自分で捕まえてもいいですか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "コウモリや鳩は鳥獣保護管理法の対象で、許可なく捕まえたり傷つけたりすることはできません。追い出しと侵入防止で対応しますので、ご相談ください。"
      }
    },
    {
      "@type": "Question",
      "name": "どんな種類の蜂の巣でも駆除できますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "スズメバチ・アシナガバチ・ミツバチなど、種類を問わず対応しています。巣の場所がわかる写真があれば、LINEで送ってください。蜂の巣駆除の料金や対応エリアは、蜂の巣駆除の専門ページにまとめています。"
      }
    },
    {
      "@type": "Question",
      "name": "料金はいつ決まりますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "現地で被害の範囲や侵入口の数を確かめてから、お見積りをお出しします。ご納得いただいてから作業に入ります。"
      }
    },
    {
      "@type": "Question",
      "name": "現地調査に費用はかかりますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "害獣の現地調査・お見積りは無料です。蜂の巣駆除で、調査に時間を要する場合のみ、現地調査が一部有料となります（費用がかかる場合は、事前にお伝えします）。"
      }
    },
    {
      "@type": "Question",
      "name": "仲介サイトから頼むのと、何が違いますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "8産業は仲介サイトや代理店を通さないので、仲介の手数料（中間マージン）が料金に上乗せされません。その分、費用をおさえられます。相談の電話・LINEも、作業も8産業が直接お受けします。"
      }
    },
    {
      "@type": "Question",
      "name": "駆除と一緒に、フンの掃除や部屋の片付けも頼めますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "はい。駆除・封鎖から、フン清掃・消毒、傷んだ物の運び出し、ハウスクリーニングまでまとめてお受けします。"
      }
    },
    {
      "@type": "Question",
      "name": "遺品整理や不用品回収だけでも頼めますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "はい。遺品整理、残置物撤去、不用品回収、運搬・引っ越し、ハウスクリーニングは、駆除とは別に単独でもご依頼いただけます。"
      }
    },
    {
      "@type": "Question",
      "name": "アパートや空き家の定期管理をお願いできますか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "はい。空き家管理、害獣・害虫の定期点検、草刈り・竹伐採、外壁洗浄・修繕を、月額・年間プランでお受けしています。"
      }
    },
    {
      "@type": "Question",
      "name": "対応エリアはどこですか？",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "埼玉県・東京都西多摩エリアです。飯能本部と、入間支部・原市場・青梅支部・所沢支部・坂戸・熊谷広域支部・西東京支部の5支部から伺います。"
      }
    }
  ]
}
</script>
<!-- FAQ_JSONLD_END -->
<?php echo $gaichu_head_analytics; // phpcs:ignore ?>
</head>
<body>
<?php echo $gaichu_body_analytics; // phpcs:ignore ?>
<a class="skip" href="#main">本文へスキップ</a>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-tel" viewBox="0 0 24 24"><path d="M6.6 3.5h3l1.4 4.2-2 1.3a12 12 0 0 0 6 6l1.3-2 4.2 1.4v3A2.1 2.1 0 0 1 18.3 20 15.6 15.6 0 0 1 4 5.7a2.1 2.1 0 0 1 2.6-2.2Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></symbol>
  <symbol id="i-line" viewBox="0 0 24 24"><path d="M12 3.5c-5 0-9 3.2-9 7.2 0 3.6 3.2 6.6 7.5 7.1.3.1.7.2.8.5.1.3 0 .7 0 1l-.1.8c0 .3-.2 1 .9.5s5.7-3.4 7.8-5.8c1.4-1.6 2.1-3.1 2.1-4.6 0-4-4-7.2-9-7.2Z" fill="currentColor"/></symbol>
  <symbol id="i-ig" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="17" height="17" rx="4.5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/></symbol>
  <symbol id="i-tt" viewBox="0 0 24 24"><path d="M14 3.5v11.2a3.3 3.3 0 1 1-3.3-3.3M14 3.5c.4 2.6 2.2 4.3 5 4.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-ext" viewBox="0 0 24 24"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
</svg>

<!-- ======================= HEADER ======================= -->
<header class="site-header" id="top">
  <div class="wrap site-header__in">
    <a class="logo" href="#top">
      <span class="logo__mark" aria-hidden="true">8</span>
      <span class="logo__text"><b>8産業</b><span>蜂の巣駆除産業</span></span>
    </a>
    <nav class="gnav" aria-label="メインメニュー">
      <ul>
        <li><a href="#reason">選ばれる理由</a></li>
        <li><a href="#pest">害獣駆除</a></li>
        <li><a href="#price">料金・保証</a></li>
        <li><a href="#faq">よくある質問</a></li>
        <li><a href="#company">事業者情報</a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <a class="btn btn--shu header-tel" href="tel:07026706907"><span class="num">070-2670-6907</span><span class="btn__dot" aria-hidden="true"><svg><use href="#i-tel"/></svg></span></a>
      <button class="menu-btn" type="button" aria-controls="drawer" aria-expanded="false"><span></span><b class="sr-only">メニューを開く</b></button>
    </div>
  </div>
</header>

<div class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="メニュー">
  <button class="drawer__close" type="button" aria-label="メニューを閉じる">×</button>
  <ul>
    <li><a class="drawer__link" href="#reason">選ばれる理由</a></li>
    <li><a class="drawer__link" href="#pest">害獣駆除</a></li>
    <li><a class="drawer__link" href="#price">料金・保証</a></li>
    <li><a class="drawer__link" href="#faq">よくある質問</a></li>
    <li><a class="drawer__link" href="#company">事業者情報</a></li>
  </ul>
  <div class="btn-row">
    <a class="btn btn--shu" href="tel:07026706907">電話で相談する<span class="btn__dot" aria-hidden="true"><svg><use href="#i-tel"/></svg></span></a>
    <a class="btn btn--line" href="https://lin.ee/UTsaYtx" target="_blank" rel="noopener">LINEで写真を送る<span class="btn__dot" aria-hidden="true"><svg><use href="#i-line"/></svg></span></a>
  </div>
</div>

<main id="main">

<!-- ======================= HERO ======================= -->
<section class="hero" aria-labelledby="hero-title">
  <img class="hero__media" src="<?php echo esc_url( $gaichu_assets ); ?>/images/hero-1500.webp" srcset="<?php echo esc_url( $gaichu_assets ); ?>/images/hero-800.webp 800w, <?php echo esc_url( $gaichu_assets ); ?>/images/hero-1500.webp 1500w" sizes="(min-width: 1024px) 66vw, 100vw" alt="駆除したスズメバチの大きな巣と蜂酒の瓶。その後ろで、8産業の代表・松木（右）と入間支部の杉山（左）が畑の前にしゃがんで笑っている" width="1500" height="1125" fetchpriority="high" decoding="async">

  <span class="hero__ghost" aria-hidden="true"></span>
  <p class="hero__tate" aria-hidden="true">埼玉県・東京都西多摩　害獣駆除の専門店</p>

  <div class="wrap hero__body">
    <div>
      <p class="hero__eyebrow" data-hero>PEST CONTROL ／ 埼玉県・東京都西多摩</p>
      <h1 id="hero-title" data-hero-soft>
        <span class="kicker">埼玉・飯能の</span>
        <span class="line">害獣駆除は、</span>
        <span class="line"><span class="mincho">地元の専門店</span>へ。</span>
      </h1>
      <p class="hero__lead" data-hero-soft>8産業は、飯能市を拠点にネズミ・アライグマ・ハクビシン・コウモリ・鳩・蜂の駆除を行う専門業者です。仲介サイトや代理店を通さず、8産業が直接うかがうので、仲介の手数料がかからない分、費用をおさえられます。</p>
      <div class="btn-row" data-hero>
        <a class="btn btn--shu" href="tel:07026706907">電話で相談する<span class="btn__dot" aria-hidden="true"><svg><use href="#i-arrow"/></svg></span></a>
        <a class="btn btn--line" href="https://lin.ee/UTsaYtx" target="_blank" rel="noopener">LINEで写真を送る<span class="btn__dot" aria-hidden="true"><svg><use href="#i-line"/></svg></span></a>
      </div>
    </div>
    <div class="hero__box" data-hero>
      <dl><dt>中間マージン</dt><dd class="num">0<span>円</span></dd></dl>
      <p>仲介サイト・代理店を通さないから、手数料の上乗せなし。その分、お手頃に。</p>
    </div>
  </div>

  <div class="hero__band" data-hero>
    <ul class="wrap">
      <li><strong>1,000件以上</strong>施工実績</li>
      <li><strong>200件以上</strong>Googleクチコミ</li>
      <li><strong>本部＋5支部</strong>埼玉・西多摩</li>
      <li><strong>テレビ取材</strong>飯能日高ケーブルテレビ</li>
    </ul>
  </div>
</section>

<!-- ======================= SUMMARY (AIO) ======================= -->
<section class="summary" aria-labelledby="summary-title">
  <div class="wrap summary__grid">
    <div>
      <p class="label">Summary</p>
      <h2 id="summary-title">このページの要点</h2>
    </div>
    <div>
      <div class="table-scroll" tabindex="0" role="region" aria-label="このページの要点（表）">
        <table class="tbl tbl--kv">
          <tbody>
            <tr><th scope="row">対応する害獣</th><td>ネズミ、アライグマ、ハクビシン、コウモリ、鳩、蜂の巣（スズメバチ・アシナガバチ・ミツバチほか）</td></tr>
            <tr><th scope="row">対応エリア</th><td>埼玉県・東京都西多摩エリア（飯能・日高・入間・狭山・所沢・青梅・坂戸・熊谷ほか）</td></tr>
            <tr><th scope="row">料金</th><td>現地で被害の範囲を確かめてからお見積り。目安は基本料金15,000円〜（税別）、蜂の巣駆除は8,800円〜（税込）（<a href="#price">料金表</a>）</td></tr>
            <tr><th scope="row">期間の目安</th><td>調査から対策まで数日〜30日程度（被害の状況によります）</td></tr>
            <tr><th scope="row">そのほかの対応</th><td>フン清掃・消毒、片付け・遺品整理、ハウスクリーニング、外壁洗浄・塗装、リフォーム、空き家・物件の定期管理</td></tr>
            <tr><th scope="row">相談方法</th><td>電話 <a href="tel:07026706907" class="num">070-2670-6907</a>／<a href="https://lin.ee/UTsaYtx" target="_blank" rel="noopener">公式LINE</a>（写真・動画を送れます）</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- ======================= 01 REASON ======================= -->
<section class="section on-dark" id="reason" aria-labelledby="reason-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="sec-num"><strong>01</strong>選ばれる理由</p>
      <div>
        <h2 class="sec-title" id="reason-title">同じ駆除でも、<br>頼み方で値段が変わります。</h2>
        <p class="sec-lead">ネットで「害獣駆除」と検索すると、上位には仲介サイトや代理店がたくさん並びます。そこから頼むと、実際に作業する業者の料金に、仲介の手数料が上乗せされることがあります。8産業は、相談から作業まで直接お受けします。</p>
      </div>
    </div>

    <div class="table-scroll" tabindex="0" role="region" aria-label="仲介サイト経由と8産業の比較表" data-reveal>
      <table class="tbl compare">
        <thead>
          <tr><th scope="col">比べるところ</th><th scope="col">仲介サイト・代理店からたのむ</th><th scope="col" class="is-us">8産業に直接たのむ</th></tr>
        </thead>
        <tbody>
          <tr><th scope="row">中間マージン</th><td>仲介手数料が料金に含まれることがある</td><td class="is-us"><strong>0円</strong></td></tr>
          <tr><th scope="row">来る業者</th><td>登録している業者の中から手配される</td><td class="is-us">8産業が自社で施工（下請けに出しません）</td></tr>
          <tr><th scope="row">相談の窓口</th><td>受付窓口と、作業する業者が別</td><td class="is-us">電話・LINEとも8産業に直接つながる</td></tr>
          <tr><th scope="row">価格の目安</th><td><span class="tbd">[比較データ準備中]</span></td><td class="is-us"><span class="tbd">[比較データ準備中]</span></td></tr>
        </tbody>
      </table>
    </div>
    <span class="scroll-hint" aria-hidden="true">表は横にスクロールできます →</span>
    <div class="reason__foot">
      <p>※「価格の目安」は、比較対象と調査時期を明記できるデータが揃ってから掲載します。</p>
    </div>

    <ul class="reason__points" data-reveal-group>
      <li><h3><span>i.</span>地元に6つの拠点</h3><p>飯能本部を中心に、入間・原市場・青梅・所沢・坂戸・熊谷広域・西東京に支部があります。土地の地形や、この辺りに多い害獣の傾向をふまえて対策します。</p></li>
      <li><h3><span>ii.</span>駆除のあとまで一括</h3><p>侵入口の封鎖、フンの清掃・消毒、傷んだ物の運び出し、ハウスクリーニングまで、まとめてお任せいただけます。</p></li>
      <li><h3><span>iii.</span>写真1枚から相談できる</h3><p>「何の音かわからない」段階で大丈夫です。LINEで写真や動画を送っていただければ、おおよその見立てをお伝えします。</p></li>
    </ul>
  </div>
</section>

<!-- ======================= 02 PEST ======================= -->
<section class="section" id="pest" aria-labelledby="pest-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="sec-num"><strong>02</strong>害獣・害虫駆除</p>
      <div>
        <h2 class="sec-title" id="pest-title">音・フン・におい。<br>サインから、相手を見きわめます。</h2>
        <p class="sec-lead">天井裏の足音や、ベランダのフンには、それぞれ特徴があります。何がいるのかを確かめてから、その相手に合ったやり方で駆除と再発防止を行います。</p>
      </div>
    </div>

    <div class="table-scroll" tabindex="0" role="region" aria-label="対象の害獣・害虫と、よくあるサイン、主な対応" data-reveal>
      <table class="tbl pest">
        <thead><tr><th scope="col">対象</th><th scope="col">よくあるサイン</th><th scope="col">主な対応</th></tr></thead>
        <tbody>
          <tr><th scope="row">ネズミ</th><td>夜、天井裏や壁の中でカリカリ・トトトと音がする。黒く細長いフン、配線や断熱材のかじり跡。</td><td>侵入口の特定と封鎖、駆除、フンの清掃・消毒</td></tr>
          <tr><th scope="row">アライグマ<br>ハクビシン</th><td>天井裏をドスドス歩く重い足音。天井のシミ、強いにおい、同じ場所に固まったフン。</td><td>追い出しと侵入口の封鎖、フン尿の清掃・消毒、傷んだ断熱材などの運び出し</td></tr>
          <tr><th scope="row">コウモリ</th><td>夕方、軒下や戸袋のすき間から出入りする。ベランダや壁ぎわに、小さく崩れやすいフン。</td><td>追い出しと侵入防止（法律上、許可なく捕獲できないため）、フン清掃</td></tr>
          <tr><th scope="row">鳩</th><td>ベランダや室外機まわりにフンがたまる。小枝が集められ、巣が作られている。</td><td>巣の撤去、フン清掃・消毒、寄せつけないための対策</td></tr>
          <tr><th scope="row">蜂の巣<small>スズメバチ・アシナガバチ・ミツバチほか</small></th><td>軒下・植え込み・屋根裏などに巣がある。同じ場所を蜂が何度も行き来している。</td><td>巣の駆除・撤去（<a href="<?php echo esc_url( $gaichu_home ); ?>">蜂の巣駆除の専門ページ</a>）</td></tr>
        </tbody>
      </table>
    </div>
    <span class="scroll-hint" aria-hidden="true">表は横にスクロールできます →</span>

    <div class="kodawari" data-reveal>
      <h3>オオスズメバチは生け捕り。<br>蜂酒として命をつなぎます。</h3>
      <div class="kodawari__text">
        <p class="label">8産業のこだわり</p>
        <p>駆除したオオスズメバチは、できるだけ生きたまま捕まえ、蜂酒（焼酎漬け）にしています。奪う命を、ただ捨てるだけにしない。蜂の巣駆除から始まった8産業の、ひとつのけじめです。</p>
      </div>
      <div class="ph" role="img" aria-label="写真の配置場所：オオスズメバチの蜂酒">
        <span class="ph__label"><b>PHOTO — 蜂酒</b>オオスズメバチの焼酎漬け（瓶）／縦4:5</span>
      </div>
    </div>
  </div>
</section>

<!-- ======================= AFTER CARE ======================= -->
<section class="section section--sub" aria-labelledby="after-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="label">After care</p>
      <div>
        <h2 class="sec-title" id="after-title">駆除のあとも、まとめてお任せ。</h2>
        <p class="sec-lead">害獣がいなくなっても、フンやにおい、傷んだ断熱材は残ります。業者を何社も探さなくていいように、元の暮らしに戻るところまで8産業でお受けします。</p>
      </div>
    </div>
    <ol class="flow" data-reveal-group>
      <li><p class="flow__n num">STEP 1</p><h3>駆除・封鎖</h3><p>害獣を追い出し・駆除し、入ってきた穴やすき間をふさぎます。</p></li>
      <li><p class="flow__n num">STEP 2</p><h3>フン清掃・消毒</h3><p>天井裏などにたまったフン尿を取り除き、消毒します。</p></li>
      <li><p class="flow__n num">STEP 3</p><h3>傷んだ物の運び出し</h3><p>汚れた断熱材や、かじられた荷物などを運び出します。</p></li>
      <li><p class="flow__n num">STEP 4</p><h3>ハウスクリーニング</h3><p>においや汚れが気になる部屋を、仕上げにきれいにします。</p></li>
    </ol>
  </div>
</section>

<!-- ======================= 03 / 04 SERVICES ======================= -->
<section class="section" aria-label="片付け・整理と、住まいのメンテナンス">
  <div class="wrap services">
    <div id="tidy">
      <div class="sec-head" data-reveal>
        <p class="sec-num"><strong>03</strong>片付け・整理</p>
        <h2 class="sec-title">家の中を、<br>空っぽにするところまで。</h2>
      </div>
      <ul class="svc-list" data-reveal-group>
        <li><b>遺品整理</b><span>ご家族と相談しながら、残す物と手放す物を分けて整理します。</span></li>
        <li><b>残置物撤去</b><span>空き家や退去後の部屋に残った家具・荷物を運び出します。</span></li>
        <li><b>不用品回収</b><span>大型の家具や家電など、1点からご相談ください。</span></li>
        <li><b>運搬・引っ越し</b><span>近距離の運搬や、家具の移動をお手伝いします。</span></li>
        <li><b>ハウスクリーニング</b><span>片付けのあと、次に住む人が気持ちよく使えるように整えます。</span></li>
      </ul>
    </div>
    <div id="maintenance">
      <div class="sec-head" data-reveal>
        <p class="sec-num"><strong>04</strong>住まいのメンテナンス</p>
        <h2 class="sec-title">傷んだところを、<br>直すところまで。</h2>
      </div>
      <ul class="svc-list" data-reveal-group>
        <li><b>外壁洗浄・塗装</b><span>フン汚れやコケを洗い流し、必要に応じて塗り直します。</span></li>
        <li><b>内装リフォーム</b><span>シミのついた天井や、傷んだ床・壁を張り替えます。</span></li>
        <li><b>解体</b><span>物置・小屋などの解体や、内装の撤去を行います。</span></li>
        <li><b>ごみ屋敷対応</b><span>ご本人やご家族の気持ちに配慮しながら、片付けと清掃を進めます。</span></li>
      </ul>
    </div>
  </div>
</section>

<!-- ======================= 05 CORPORATE ======================= -->
<section class="section section--sub" id="corporate" aria-labelledby="corp-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="sec-num"><strong>05</strong>法人・物件の定期管理</p>
      <div>
        <h2 class="sec-title" id="corp-title">空き家も、管理物件も、<br>見回りから修繕まで。</h2>
        <p class="sec-lead">不動産会社・管理会社・オーナー様向けに、定期の見回りと点検をお受けしています。害獣が入りやすい空き家や、草木の伸びやすい物件も、まとめてお任せください。</p>
      </div>
    </div>
    <div class="corp">
      <div>
        <ul class="svc-list" data-reveal-group>
          <li><b>空き家管理</b><span>定期的な見回り、換気、郵便物や外まわりの確認。</span></li>
          <li><b>害獣・害虫の定期点検</b><span>侵入の跡やフンの有無を確認し、早めに手を打ちます。</span></li>
          <li><b>草刈り・竹伐採</b><span>伸びた草木や竹を刈り、害獣の隠れ場所を減らします。</span></li>
          <li><b>外壁洗浄・修繕</b><span>汚れや傷みを見つけたら、そのまま修繕までご相談いただけます。</span></li>
        </ul>
        <dl class="corp__plans" data-reveal>
          <div><dt>月額プラン</dt><dd><span class="tbd">[内容・料金]</span></dd></div>
          <div><dt>年間プラン</dt><dd><span class="tbd">[内容・料金]</span></dd></div>
        </dl>
      </div>
      <div class="ph" role="img" aria-label="写真の配置場所：空き家の見回り・草刈りの様子" data-reveal>
        <span class="ph__label"><b>PHOTO — 法人・物件管理</b>空き家の見回りや草刈りの様子／3:2</span>
      </div>
    </div>
  </div>
</section>

<!-- ======================= PRICE ======================= -->
<section class="section" id="price" aria-labelledby="price-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="label">Price</p>
      <div>
        <h2 class="sec-title" id="price-title">料金の目安</h2>
        <p class="sec-lead">害獣駆除の料金は、被害の状況や、ご自宅・飲食店・工場など建物の広さで前後します。現地で確かめてからお見積りをお出しし、ご納得いただいてから作業に入ります。</p>
      </div>
    </div>
    <div class="price-grid">
      <div data-reveal>
        <div class="table-scroll" tabindex="0" role="region" aria-label="料金の目安（表）">
          <table class="tbl price">
            <thead><tr><th scope="col">内容</th><th scope="col">料金の目安</th><th scope="col">備考</th></tr></thead>
            <tbody>
              <tr><th scope="row">害獣駆除<small>ネズミ・アライグマ・ハクビシン・コウモリ・鳩</small></th><td class="amount">基本料金 15,000円〜（税別）</td><td>被害の状況や、飲食店・工場など建物の広さで前後します。現地で確かめてお見積りします</td></tr>
              <tr><th scope="row">蜂の巣駆除<small>スズメバチ・アシナガバチ・ミツバチほか</small></th><td class="amount">8,800円〜（税込）</td><td>蜂の種類・巣の大きさ・場所で変わります。<a href="<?php echo esc_url( $gaichu_home ); ?>price/">蜂の巣駆除の料金を詳しく見る</a></td></tr>
              <tr><th scope="row">侵入口の封鎖・フン清掃・消毒</th><td class="amount">現地でお見積り</td><td>必要な作業だけをご提案します</td></tr>
              <tr><th scope="row">お見積り</th><td class="amount">無料</td><td>蜂の巣駆除で調査に時間を要する場合のみ、現地調査が一部有料になります</td></tr>
            </tbody>
          </table>
        </div>
        <span class="scroll-hint" aria-hidden="true">表は横にスクロールできます →</span>
        <ul class="notes">
          <li>害獣の現地調査・お見積りは無料です。蜂の巣駆除で、調査に時間を要する場合のみ、現地調査が一部有料となります（費用がかかる場合は、事前にお伝えします）。</li>
          <li>料金は、被害の状況や、飲食店・工場など建物の広さによって前後します。</li>
          <li>お見積りの金額にご納得いただいてから作業します。お見積り後の追加請求はありません。</li>
          <li>お支払い方法：<span class="tbd">[支払い方法]</span></li>
        </ul>
      </div>
      <div data-reveal>
        <h3 class="sr-only">料金が決まる要素</h3>
        <p class="label">料金が決まる要素</p>
        <ol class="factors" style="margin-top:16px">
          <li><span class="num">1</span><div><b>被害の範囲</b><p>天井裏の一部だけか、家全体に広がっているか。</p></div></li>
          <li><span class="num">2</span><div><b>侵入口の数</b><p>ふさぐ必要のある穴・すき間がいくつあるか。</p></div></li>
          <li><span class="num">3</span><div><b>作業の高さ・足場</b><p>屋根の上や高い外壁など、足場が必要かどうか。</p></div></li>
          <li><span class="num">4</span><div><b>清掃の範囲</b><p>フン尿の量や、運び出す断熱材・荷物の量。</p></div></li>
        </ol>
      </div>
    </div>
  </div>
</section>

<!-- ======================= GUARANTEE / LICENSE ======================= -->
<section class="section section--sub" id="guarantee" aria-labelledby="guarantee-title">
  <div class="wrap">
    <h2 class="sr-only" id="guarantee-title">再発保証と資格・登録</h2>
    <div class="trust" data-reveal-group>
      <div>
        <p class="label">Guarantee</p>
        <h3>再発保証</h3>
        <p>侵入口の封鎖まで行い、再発のリスクを下げます。作業日から3か月以内に再発したときは、無料で再対応します。</p>
        <ul>
          <li>蜂の巣：同じ場所に再発した場合は、無料で再対応します。</li>
          <li>害獣：侵入口の封鎖後に再発した場合は、無料で再対応します。</li>
          <li>保証期間：作業日から3か月</li>
        </ul>
      </div>
      <div>
        <p class="label">License</p>
        <h3>資格・登録</h3>
        <p>8産業が持っている資格・登録です。</p>
        <ul>
          <li><span class="tbd">[資格・登録 1]</span></li>
          <li><span class="tbd">[資格・登録 2]</span></li>
          <li><span class="tbd">[資格・登録 3]</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ======================= FLOW ======================= -->
<section class="section" id="flow" aria-labelledby="flow-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="label">Flow</p>
      <h2 class="sec-title" id="flow-title">ご依頼の流れ</h2>
    </div>
    <ol class="steps" data-reveal-group>
      <li><p class="steps__n num">01</p><h3>電話・LINEで相談</h3><p>「何の音かわからない」で大丈夫です。LINEなら写真や動画を送れるので、話が早く進みます。</p></li>
      <li><p class="steps__n num">02</p><h3>現地調査・お見積り</h3><p>侵入口や被害の範囲を確かめ、お見積りをお出しします（無料）。蜂の巣駆除で調査に時間を要する場合のみ、一部有料です。</p></li>
      <li><p class="steps__n num">03</p><h3>駆除・封鎖</h3><p>お見積りにご納得いただいてから作業します。追い出し・駆除と、侵入口の封鎖を行います。</p></li>
      <li><p class="steps__n num">04</p><h3>清掃・アフター</h3><p>フン清掃・消毒など必要な仕上げを行い、再発保証の内容をご説明します。</p></li>
    </ol>
  </div>
</section>

<!-- ======================= FAQ ======================= -->
<section class="section section--sub" id="faq" aria-labelledby="faq-title">
  <div class="wrap faq-wrap">
    <div data-reveal>
      <p class="label">FAQ</p>
      <h2 class="sec-title" id="faq-title" style="margin-top:14px">よくある質問</h2>
    </div>
    <div>
      <div class="faq-group">
        <h3>駆除について</h3>
        <div class="faq-list">
          <details class="faq-item"><summary>天井裏から音がします。何の動物かわかりますか？</summary><div class="faq-a"><p>足音の大きさや聞こえる時間帯、フンの形でおおよその見当がつきます。LINEで写真・動画・録音を送っていただければ、現地に伺う前に見立てをお伝えします。</p></div></details>
          <details class="faq-item"><summary>市役所では駆除してもらえませんか？</summary><div class="faq-a"><p>多くの自治体では、家の中の害獣駆除の作業そのものは行っておらず、民間の業者に依頼するのが一般的です。お住まいの自治体の案内もあわせてご確認ください。</p></div></details>
          <details class="faq-item"><summary>駆除にはどのくらいの期間がかかりますか？</summary><div class="faq-a"><p>被害の状況によりますが、調査から対策まで数日〜30日程度が目安です。</p></div></details>
          <details class="faq-item"><summary>子どもやペットがいても大丈夫ですか？</summary><div class="faq-a"><p>状況に合わせて薬剤や方法を調整し、お子さまやペットに配慮して作業します。気になることは事前にお伝えください。</p></div></details>
          <details class="faq-item"><summary>駆除したあと、また戻ってきませんか？</summary><div class="faq-a"><p>侵入口の封鎖まで行うことで、再発のリスクを下げます。作業日から3か月以内に再発した場合は、無料で再対応します。</p></div></details>
          <details class="faq-item"><summary>コウモリや鳩を自分で捕まえてもいいですか？</summary><div class="faq-a"><p>コウモリや鳩は鳥獣保護管理法の対象で、許可なく捕まえたり傷つけたりすることはできません。追い出しと侵入防止で対応しますので、ご相談ください。</p></div></details>
          <details class="faq-item"><summary>どんな種類の蜂の巣でも駆除できますか？</summary><div class="faq-a"><p>スズメバチ・アシナガバチ・ミツバチなど、種類を問わず対応しています。巣の場所がわかる写真があれば、LINEで送ってください。蜂の巣駆除の料金や対応エリアは、<a href="<?php echo esc_url( $gaichu_home ); ?>">蜂の巣駆除の専門ページ</a>にまとめています。</p></div></details>
        </div>
      </div>
      <div class="faq-group">
        <h3>料金について</h3>
        <div class="faq-list">
          <details class="faq-item"><summary>料金はいつ決まりますか？</summary><div class="faq-a"><p>現地で被害の範囲や侵入口の数を確かめてから、お見積りをお出しします。ご納得いただいてから作業に入ります。</p></div></details>
          <details class="faq-item"><summary>現地調査に費用はかかりますか？</summary><div class="faq-a"><p>害獣の現地調査・お見積りは無料です。蜂の巣駆除で、調査に時間を要する場合のみ、現地調査が一部有料となります（費用がかかる場合は、事前にお伝えします）。</p></div></details>
          <details class="faq-item"><summary>仲介サイトから頼むのと、何が違いますか？</summary><div class="faq-a"><p>8産業は仲介サイトや代理店を通さないので、仲介の手数料（中間マージン）が料金に上乗せされません。その分、費用をおさえられます。相談の電話・LINEも、作業も8産業が直接お受けします。</p></div></details>
          <details class="faq-item"><summary>支払い方法は何がありますか？</summary><div class="faq-a"><p><span class="tbd">[支払い方法]</span></p></div></details>
        </div>
      </div>
      <div class="faq-group">
        <h3>片付け・法人について</h3>
        <div class="faq-list">
          <details class="faq-item"><summary>駆除と一緒に、フンの掃除や部屋の片付けも頼めますか？</summary><div class="faq-a"><p>はい。駆除・封鎖から、フン清掃・消毒、傷んだ物の運び出し、ハウスクリーニングまでまとめてお受けします。</p></div></details>
          <details class="faq-item"><summary>遺品整理や不用品回収だけでも頼めますか？</summary><div class="faq-a"><p>はい。遺品整理、残置物撤去、不用品回収、運搬・引っ越し、ハウスクリーニングは、駆除とは別に単独でもご依頼いただけます。</p></div></details>
          <details class="faq-item"><summary>アパートや空き家の定期管理をお願いできますか？</summary><div class="faq-a"><p>はい。空き家管理、害獣・害虫の定期点検、草刈り・竹伐採、外壁洗浄・修繕を、月額・年間プランでお受けしています。</p></div></details>
          <details class="faq-item"><summary>対応エリアはどこですか？</summary><div class="faq-a"><p>埼玉県・東京都西多摩エリアです。飯能本部と、入間支部・原市場・青梅支部・所沢支部・坂戸・熊谷広域支部・西東京支部の5支部から伺います。</p></div></details>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ======================= GREETING ======================= -->
<section class="section" id="greeting" aria-labelledby="greet-title">
  <div class="wrap greet">
    <div class="ph" role="img" aria-label="写真の配置場所：代表 松木 裕和の写真" data-reveal>
      <span class="ph__label"><b>PHOTO — 代表</b>松木 裕和（作業着・現場で）／縦4:5</span>
    </div>
    <div data-reveal>
      <p class="label">Message</p>
      <h2 class="sec-title" id="greet-title" style="margin-top:14px">代表あいさつ</h2>
      <dl class="greet__stat">
        <div><dt>施工実績</dt><dd class="num"><span data-count="1000">1,000</span><small>件以上</small></dd></div>
        <div><dt>創業</dt><dd class="num">2020<small>年から</small></dd></div>
      </dl>
      <div class="greet__body">
        <p><span class="tbd">[代表あいさつ本文]</span></p>
      </div>
      <p class="greet__sign"><span>蜂の巣駆除産業（8産業）代表</span><b>松木 裕和</b></p>
    </div>
  </div>
</section>

<!-- ======================= MEDIA / RESEARCH ======================= -->
<section class="section on-dark" id="media" aria-labelledby="media-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="label">Media &amp; Research</p>
      <div>
        <h2 class="sec-title" id="media-title">取材・研究・開発協力、<br>喜んでお受けします。</h2>
        <p class="sec-lead">現場で見てきた害獣・害虫のことを、必要としている方にお伝えします。お問い合わせは電話・LINEからどうぞ。</p>
      </div>
    </div>
    <div class="media-grid">
      <ul class="media-list" data-reveal-group>
        <li><h3>テレビ・雑誌・Web</h3><p>害獣・蜂の被害や、季節ごとの注意点についての取材。</p></li>
        <li><h3>大学・研究機関</h3><p>生息状況の調査や、捕獲した個体・巣についてのご相談。</p></li>
        <li><h3>製品開発</h3><p>防除グッズ・資材の試用や、現場目線での意見出し。</p></li>
      </ul>
      <div data-reveal>
        <!-- YouTubeは軽量化のため、クリックで読み込む形（サムネイル＋再生ボタン）にする -->
        <div class="video-frame ph" role="img" aria-label="動画の配置場所：飯能日高ケーブルテレビの取材動画">
          <span class="ph__label"><b>MOVIE — 取材動画（YouTube）</b>飯能日高ケーブルテレビ取材／16:9 <span class="tbd">[YouTube URL]</span></span>
        </div>
        <p class="video-cap">飯能日高ケーブルテレビで取材を受けました。</p>
      </div>
    </div>
  </div>
</section>

<!-- ======================= AREA ======================= -->
<section class="section" id="area" aria-labelledby="area-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="label">Area</p>
      <div>
        <h2 class="sec-title" id="area-title">対応エリアと拠点</h2>
        <p class="sec-lead">埼玉県・東京都西多摩エリアに、飯能本部と5つの支部から伺います。</p>
      </div>
    </div>
    <div class="area-grid">
      <div class="ph" role="img" aria-label="図の配置場所：6拠点と対応エリアの地図" data-reveal>
        <span class="ph__label"><b>MAP — 対応エリア地図</b>6拠点と対応エリアを示した簡易地図／1:1</span>
      </div>
      <div data-reveal>
        <ul class="branch">
          <li><h3>飯能本部</h3><p>飯能市・日高市</p><p class="addr">〒357-0045 埼玉県飯能市笠縫417-20</p><a class="map" href="https://maps.app.goo.gl/ZwidxYAwoXA5SyF18" target="_blank" rel="noopener">Googleマップ・クチコミ</a></li>
          <li><h3>入間支部</h3><p>入間市・狭山市</p><p class="addr">〒358-0024 埼玉県入間市久保稲荷2-13-1</p><a class="map" href="https://www.google.com/maps/search/?api=1&amp;query=埼玉県入間市久保稲荷2-13-1" target="_blank" rel="noopener">Googleマップで見る</a></li>
          <li><h3>原市場・青梅支部</h3><p>飯能市原市場・青梅市・東京都西多摩</p><p class="addr">〒357-0122 埼玉県飯能市中藤中郷382-4</p><a class="map" href="https://www.google.com/maps/search/?api=1&amp;query=埼玉県飯能市中藤中郷382-4" target="_blank" rel="noopener">Googleマップで見る</a></li>
          <li><h3>所沢支部</h3><p>所沢市周辺</p><p class="addr">〒359-1143 埼玉県所沢市宮本町1-16-20 メゾンドルミエール</p><a class="map" href="https://www.google.com/maps/search/?api=1&amp;query=埼玉県所沢市宮本町1-16-20+メゾンドルミエール" target="_blank" rel="noopener">Googleマップで見る</a></li>
          <li><h3>坂戸・熊谷広域支部</h3><p>坂戸市・鶴ヶ島市・熊谷市周辺</p><p class="addr">〒350-2207 埼玉県鶴ヶ島市若葉2-3-11</p><a class="map" href="https://www.google.com/maps/search/?api=1&amp;query=埼玉県鶴ヶ島市若葉2-3-11" target="_blank" rel="noopener">Googleマップで見る</a></li>
          <li><h3>西東京支部</h3><p>東大和市・武蔵村山市・東村山市周辺</p><p class="addr">〒207-0033 東京都東大和市芋窪5-1162-7</p><a class="map" href="https://www.google.com/maps/search/?api=1&amp;query=東京都東大和市芋窪5-1162-7" target="_blank" rel="noopener">Googleマップで見る</a></li>
        </ul>
        <p class="towns">上記以外の地域も、まずはご相談ください。</p>
      </div>
    </div>
  </div>
</section>

<!-- ======================= VOICES ======================= -->
<section class="section section--sub" id="voice" aria-labelledby="voice-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="label">Voice</p>
      <div>
        <h2 class="sec-title" id="voice-title">お客様の声</h2>
        <p class="sec-lead">飯能本部のGoogleマップには、200件以上のクチコミをいただいています。</p>
      </div>
    </div>
    <ul class="voices" data-reveal-group>
      <li><p><span class="tbd">[掲載許可を得たGoogleクチコミ 1]</span></p><p>— <span class="tbd">[支部名・投稿時期]</span></p></li>
      <li><p><span class="tbd">[掲載許可を得たGoogleクチコミ 2]</span></p><p>— <span class="tbd">[支部名・投稿時期]</span></p></li>
      <li><p><span class="tbd">[掲載許可を得たGoogleクチコミ 3]</span></p><p>— <span class="tbd">[支部名・投稿時期]</span></p></li>
    </ul>
    <div class="voices-cta">
      <a class="btn btn--ghost" href="https://maps.app.goo.gl/ZwidxYAwoXA5SyF18" target="_blank" rel="noopener">飯能本部のGoogleクチコミを見る<span class="btn__dot" aria-hidden="true"><svg><use href="#i-ext"/></svg></span></a>
      <p>※クチコミは、ご本人の許可をいただいたものだけを掲載します。</p>
    </div>
  </div>
</section>

<!-- ======================= COMPANY ======================= -->
<section class="section" id="company" aria-labelledby="company-title">
  <div class="wrap">
    <div class="sec-head" data-reveal>
      <p class="label">Company</p>
      <h2 class="sec-title" id="company-title">事業者情報</h2>
    </div>
    <div data-reveal>
      <table class="tbl tbl--kv" style="border-top:2px solid var(--ink)">
        <tbody>
          <tr><th scope="row">屋号</th><td>蜂の巣駆除産業（8産業）</td></tr>
          <tr><th scope="row">代表</th><td>松木 裕和</td></tr>
          <tr><th scope="row">創業</th><td>2020年</td></tr>
          <tr><th scope="row">所在地（飯能本部）</th><td>〒357-0045 埼玉県飯能市笠縫417-20</td></tr>
          <tr><th scope="row">電話</th><td><a href="tel:07026706907" class="num">070-2670-6907</a></td></tr>
          <tr><th scope="row">受付時間</th><td>年中無休　朝8時〜夜10時（LINEは24時間受付）</td></tr>
          <tr><th scope="row">対応エリア</th><td>埼玉県・東京都西多摩エリア</td></tr>
          <tr><th scope="row">拠点</th><td>飯能本部／入間支部／原市場・青梅支部／所沢支部／坂戸・熊谷広域支部／西東京支部</td></tr>
          <tr><th scope="row">事業内容</th><td>害獣・害虫駆除（ネズミ・アライグマ・ハクビシン・コウモリ・鳩・蜂の巣）、フン清掃・消毒、片付け・整理、住まいのメンテナンス、法人・物件の定期管理</td></tr>
          <tr><th scope="row">支払い方法</th><td><span class="tbd">[支払い方法]</span></td></tr>
          <tr><th scope="row">資格・登録</th><td><span class="tbd">[資格・登録]</span></td></tr>
          <tr><th scope="row">LINE</th><td><a href="https://lin.ee/UTsaYtx" target="_blank" rel="noopener">公式LINEで相談する</a></td></tr>
          <tr><th scope="row">蜂の巣駆除の専門ページ</th><td><a href="<?php echo esc_url( $gaichu_home ); ?>">8sangyo.com</a></td></tr>
          <tr><th scope="row">SNS</th><td><a href="https://www.instagram.com/8sangyou/" target="_blank" rel="noopener">Instagram</a>／<a href="https://www.tiktok.com/@8sangyou" target="_blank" rel="noopener">TikTok</a>／<a href="https://www.youtube.com/@8sangyo" target="_blank" rel="noopener">YouTube</a></td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ======================= FINAL CTA ======================= -->
<section class="final on-dark" aria-labelledby="final-title">
  <div class="wrap">
    <p class="label" data-reveal>Contact</p>
    <h2 id="final-title" data-reveal style="margin-top:20px"><span class="mincho">「これって何の音？」</span>それだけで大丈夫です。</h2>
    <p data-reveal>天井裏の音、ベランダのフン、軒下の巣。正体がわからないままでも、まずはご相談ください。LINEなら写真や動画を送るだけで、おおよその見立てをお伝えします。</p>
    <div class="btn-row" data-reveal>
      <a class="btn btn--shu" href="tel:07026706907">電話で相談する<span class="btn__dot" aria-hidden="true"><svg><use href="#i-arrow"/></svg></span></a>
      <a class="btn btn--line" href="https://lin.ee/UTsaYtx" target="_blank" rel="noopener">LINEで写真を送る<span class="btn__dot" aria-hidden="true"><svg><use href="#i-line"/></svg></span></a>
    </div>
    <p class="final__tel" data-reveal>お電話はこちら<a href="tel:07026706907" class="num">070-2670-6907</a>受付時間 年中無休　朝8時〜夜10時（LINEは24時間受付）</p>
  </div>
</section>

</main>

<!-- ======================= FOOTER ======================= -->
<footer class="site-footer">
  <div class="wrap">
    <span class="footer__word" aria-hidden="true"></span>
    <div class="footer__grid">
      <div>
        <a class="logo" href="#top"><span class="logo__mark" aria-hidden="true">8</span><span class="logo__text"><b>8産業</b><span>蜂の巣駆除産業</span></span></a>
        <nav class="footer__nav" aria-label="フッターメニュー">
          <a href="#reason">選ばれる理由</a><a href="#pest">害獣駆除</a><a href="#price">料金・保証</a><a href="#faq">よくある質問</a><a href="#area">対応エリア</a><a href="#company">事業者情報</a>
        </nav>
      </div>
      <div class="sns">
        <a href="https://www.instagram.com/8sangyou/" target="_blank" rel="noopener" aria-label="Instagram"><svg aria-hidden="true"><use href="#i-ig"/></svg></a>
        <a href="https://www.tiktok.com/@8sangyou" target="_blank" rel="noopener" aria-label="TikTok"><svg aria-hidden="true"><use href="#i-tt"/></svg></a>
        <a href="https://lin.ee/UTsaYtx" target="_blank" rel="noopener" aria-label="公式LINE"><svg aria-hidden="true"><use href="#i-line"/></svg></a>
      </div>
    </div>
    <div class="footer__meta">
      <p>最終更新日：<time datetime="2026-12-04">2026年12月4日</time></p>
      <p>&copy; 蜂の巣駆除産業（8産業）</p>
    </div>
  </div>
</footer>

<!-- スマホ下部の固定ボタン -->
<nav class="mbar" aria-label="お問い合わせ">
  <a class="mbar__tel" href="tel:07026706907"><svg aria-hidden="true"><use href="#i-tel"/></svg>電話する</a>
  <a class="mbar__line" href="https://lin.ee/UTsaYtx" target="_blank" rel="noopener"><svg aria-hidden="true"><use href="#i-line"/></svg>LINE相談</a>
</nav>

<script defer src="<?php echo esc_url( $gaichu_assets ); ?>/motion-lite.js?ver=20261204"></script>
<script>
/* ---------- UI（ヘッダー・メニュー） ---------- */
(function () {
  var header = document.querySelector('.site-header');
  var onScroll = function () { header.classList.toggle('is-solid', window.scrollY > 40); };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  var drawer = document.getElementById('drawer');
  var openBtn = document.querySelector('.menu-btn');
  var closeBtn = drawer.querySelector('.drawer__close');
  function setOpen(open) {
    drawer.classList.toggle('is-open', open);
    openBtn.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
    (open ? closeBtn : openBtn).focus();
  }
  openBtn.addEventListener('click', function () { setOpen(true); });
  closeBtn.addEventListener('click', function () { setOpen(false); });
  drawer.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && drawer.classList.contains('is-open')) setOpen(false); });
  window.addEventListener('resize', function () { if (window.innerWidth >= 1100 && drawer.classList.contains('is-open')) setOpen(false); });
})();

/* ---------- Motion（motion.dev） ---------- */
window.addEventListener('DOMContentLoaded', function () {
  var root = document.documentElement;
  var M = window.Motion;
  if (!root.classList.contains('motion-on') || !M) { root.classList.remove('motion-on'); return; }
  window.__motionReady = true;
  var animate = M.animate, inView = M.inView, stagger = M.stagger;
  var ease = [0.22, 1, 0.36, 1];

  /* 1画面目：効果は2つ（背景のズームアウト／文字の順番表示） */
  var media = document.querySelector('.hero__media');
  if (media && innerWidth >= 1024) animate(media, { scale: [1.08, 1] }, { duration: 2.6, ease: ease });
  /* 順番：小見出し → 見出し → 説明 → ボタン → 0円の枠 → 下の帯 */
  var heroSeq = Array.from(document.querySelectorAll('.hero [data-hero], .hero [data-hero-soft]'));
  heroSeq.forEach(function (el, i) {
    var soft = el.hasAttribute('data-hero-soft');
    animate(el,
      soft ? { y: [16, 0], filter: ['blur(8px)', 'blur(0px)'] }
           : { opacity: [0, 1], y: [24, 0], filter: ['blur(10px)', 'blur(0px)'] },
      { duration: 0.9, ease: ease, delay: 0.1 + i * 0.14 });
  });

  /* スクロールで順に表示（1回だけ） */
  inView('[data-reveal]', function (el) {
    animate(el, { opacity: [0, 1], y: [28, 0] }, { duration: 0.8, ease: ease });
  }, { amount: 0.15 });
  inView('[data-reveal-group]', function (el) {
    animate(Array.from(el.children), { opacity: [0, 1], y: [24, 0] }, { duration: 0.7, ease: ease, delay: stagger(0.1) });
  }, { amount: 0.15 });

  /* 実績のカウントアップ（0 → 1,000） */
  inView('[data-count]', function (el) {
    var target = Number(el.getAttribute('data-count'));
    animate(0, target, {
      duration: 1.6, ease: [0.16, 1, 0.3, 1],
      onUpdate: function (v) { el.textContent = Math.round(v).toLocaleString('ja-JP'); }
    });
  }, { amount: 0.6 });
});
</script>
<?php
ob_start();
wp_footer();
echo gaichu_keep_analytics( ob_get_clean(), 'script' ); // phpcs:ignore
?>
</body>
</html>
