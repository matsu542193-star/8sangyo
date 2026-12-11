"""prototype/index.html から、8sangyo.com に入れる WordPress プラグイン「8産業 害獣駆除トップ」を作る。

管理画面の「プラグイン → 新規追加 → プラグインのアップロード」で入れられる zip にする（FTP不要・テーマは変更しない）。
有効化すると、固定ページのテンプレート一覧に「害獣駆除トップ（8産業）」が増える。

作るもの（wp/8sangyo-gaichu/ 以下）:
  8sangyo-gaichu.php      … プラグイン本体（テンプレートの登録だけ）
  template.php            … ページの中身（デザイン・文章・構造化データ）
  gaichu/motion-lite.js   … 動き用ライブラリ（animate・inView・stagger だけの軽量版）
  gaichu/fonts/*.woff2    … ページで使う文字だけに絞った日本語フォント（自前配信）
  gaichu/images/*.webp    … 写真
  gaichu/licenses/        … フォント（OFL）・Motion（MIT）のライセンス
そして wp/8sangyo-gaichu.zip にまとめる。

使い方: python3 prototype/tools/build_wp.py --motion <motion-lite.js> --fonts <TTFフォルダ>
  motion-lite.js : esbuild で `export { animate, inView, stagger } from 'motion'` を IIFE（global名 Motion）にしたもの
  TTFフォルダ    : google/fonts の ZenKakuGothicNew-{Regular,Medium,Bold,Black}.ttf と ShipporiMinchoB1-{Bold,ExtraBold}.ttf
"""
import argparse
import html
import json
import re
import shutil
import zipfile
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
REPO = ROOT.parent
SRC = ROOT / "index.html"
OUT = REPO / "wp" / "8sangyo-gaichu"
ZIP = REPO / "wp" / "8sangyo-gaichu.zip"
OLD = "https://gaichu8san.peewee.jp/wordpress/"
VER = "20261204"

FONTS = [  # (TTFファイル名, font-family, weight, 出力名)
    ("ZenKakuGothicNew-Regular.ttf", "Zen Kaku Gothic New", 400, "zkg-400"),
    ("ZenKakuGothicNew-Medium.ttf", "Zen Kaku Gothic New", 500, "zkg-500"),
    ("ZenKakuGothicNew-Bold.ttf", "Zen Kaku Gothic New", 700, "zkg-700"),
    ("ZenKakuGothicNew-Black.ttf", "Zen Kaku Gothic New", 900, "zkg-900"),
    ("ShipporiMinchoB1-Bold.ttf", "Shippori Mincho B1", 700, "smb-700"),
    ("ShipporiMinchoB1-ExtraBold.ttf", "Shippori Mincho B1", 800, "smb-800"),
]

PLUGIN_PHP = r'''<?php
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
'''

PHP_HEAD = r'''<?php
/* 害獣駆除トップ（8産業）：8sangyo-gaichu.php から読み込まれる。直接開いても何も出さない。 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$gaichu_url    = get_permalink();
$gaichu_assets = plugin_dir_url( __FILE__ ) . 'gaichu';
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
?>'''

BREADCRUMB_PHP = '''<?php
$gaichu_crumbs = array( array( 'name' => 'ホーム', 'item' => $gaichu_home ) );
if ( ! is_front_page() ) {
	$gaichu_crumbs[] = array( 'name' => '害獣駆除', 'item' => $gaichu_url );
}
$gaichu_items = array();
foreach ( $gaichu_crumbs as $i => $c ) {
	$gaichu_items[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['item'] );
}
echo wp_json_encode( $gaichu_items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
?>'''

FOOTER_PHP = '''<?php
ob_start();
wp_footer();
echo gaichu_keep_analytics( ob_get_clean(), 'script' ); // phpcs:ignore
?>
'''


def replace_once(s: str, old: str, new: str) -> str:
    if s.count(old) != 1:
        raise SystemExit(f"置き換え元が1か所ではない（{s.count(old)}か所）: {old[:70]!r}")
    return s.replace(old, new)


def page_chars(s: str) -> str:
    body = re.sub(r"<script\b(?![^>]*ld\+json)[^>]*>.*?</script>", " ", s, flags=re.S)
    body = re.sub(r"<style\b[^>]*>(.*?)</style>", lambda m: " ".join(re.findall(r'content:\s*"([^"]*)"', m.group(1))), body, flags=re.S)
    text = html.unescape(re.sub(r"<[^>]+>", " ", body))
    chars = set(text)
    chars |= {chr(c) for c in range(0x20, 0x7F)}            # 英数字・記号
    chars |= {chr(c) for c in range(0x3000, 0x3100)}        # 句読点・ひらがな・カタカナ
    chars |= {chr(c) for c in range(0xFF01, 0xFF5F)}        # 全角英数・記号
    chars |= set("〜・…「」『』（）【】→←↑↓○●◎△▲□■※〒")
    return "".join(sorted(c for c in chars if c.strip()))


def build_fonts(src_dir: Path, out_dir: Path, chars: str, mincho: dict) -> str:
    from fontTools import subset
    out_dir.mkdir(parents=True, exist_ok=True)
    faces = []
    for ttf, family, weight, name in FONTS:
        opts = subset.Options()
        opts.flavor = "woff2"
        opts.layout_features = ["kern", "palt", "vert", "vrt2", "vkrn", "vpal", "liga", "ccmp", "locl"]
        font = subset.load_font(str(src_dir / ttf), opts)
        sub = subset.Subsetter(opts)
        text = chars
        if family.startswith("Shippori"):  # 明朝は見出し・番号だけなので、実際に明朝で描く文字＋英数字に絞る
            text = mincho[str(weight)] + "".join(chr(c) for c in range(0x20, 0x7F)) + "、。・「」（）〜"
        sub.populate(text=text)
        sub.subset(font)
        dest = out_dir / f"{name}.woff2"
        subset.save_font(font, str(dest), opts)
        print(f"  フォント {dest.name}: {dest.stat().st_size // 1024}KB")
        faces.append(
            f'@font-face {{ font-family: "{family}"; font-style: normal; font-weight: {weight}; font-display: swap; '
            f'src: url("<?php echo esc_url( $gaichu_assets ); ?>/fonts/{name}.woff2?ver={VER}") format("woff2"); }}'
        )
    return "\n".join(faces)


def main() -> None:
    ap = argparse.ArgumentParser()
    ap.add_argument("--motion", required=True, type=Path)
    ap.add_argument("--fonts", required=True, type=Path)
    ap.add_argument("--mincho-chars", required=True, type=Path, help="明朝で描く文字（ウェイト別JSON）。tools/mincho_chars.js で作る")
    a = ap.parse_args()

    s = SRC.read_text(encoding="utf-8")
    if "<?" in s:
        raise SystemExit("index.html に '<?' があるとPHPとして解釈されるので中止")

    if OUT.exists():
        shutil.rmtree(OUT)
    assets = OUT / "gaichu"
    (assets / "images").mkdir(parents=True)
    shutil.copy(a.motion, assets / "motion-lite.js")
    shutil.copytree(ROOT / "tools" / "licenses", assets / "licenses")  # フォント（OFL）・Motion（MIT）のライセンス
    for img in sorted((ROOT / "images").glob("*.webp")):
        shutil.copy(img, assets / "images" / img.name)
    faces = build_fonts(a.fonts, assets / "fonts", page_chars(s), json.loads(a.mincho_chars.read_text(encoding="utf-8")))

    A = '<?php echo esc_url( $gaichu_assets ); ?>'
    PAGE = '<?php echo esc_url( $gaichu_url ); ?>'
    HOME = '<?php echo esc_url( $gaichu_home ); ?>'

    # Google Fonts → 自前配信（@font-face をインラインCSSの先頭に。本文の普通の太さだけ先読み）
    s = re.sub(r'\n<link rel="preconnect" href="https://fonts\.googleapis\.com">\n<link rel="preconnect" href="https://fonts\.gstatic\.com" crossorigin>\n', "\n", s)
    s = re.sub(r'<link rel="preload" as="style" href="https://fonts\.googleapis\.com[^\n]*\n', "", s)
    s = re.sub(r'<noscript><link rel="stylesheet" href="https://fonts\.googleapis\.com[^\n]*\n', "", s)
    s = s.replace("<!-- 日本語フォントは描画を止めないよう非同期で読み込む（届くまでは端末のフォントで表示） -->",
                  "<!-- 日本語フォントはプラグインから自前配信（ページで使う文字だけに絞った軽量版） -->\n"
                  f'<link rel="preload" as="font" type="font/woff2" href="{A}/fonts/zkg-400.woff2?ver={VER}" crossorigin>')
    s = replace_once(s, "<style>", "<style>\n" + faces + "\n")

    # 構造化データ：事業者・サイトは 8sangyo.com 全体、ページ・パンくず・FAQ はこのページ
    s = s.replace(f'"{OLD}#business"', f'"{HOME}#business"').replace(f'"{OLD}#website"', f'"{HOME}#website"')
    s = replace_once(s, f'      "url": "{OLD}",\n      "telephone"', f'      "url": "{HOME}",\n      "telephone"')
    s = replace_once(s, f'      "url": "{OLD}",\n      "name": "蜂の巣駆除産業（8産業）"', f'      "url": "{HOME}",\n      "name": "蜂の巣駆除産業（8産業）"')
    bc = re.search(r'      "itemListElement": \[\n.*?\n      \]', s, flags=re.S)
    s = s[:bc.start()] + '      "itemListElement": ' + BREADCRUMB_PHP + s[bc.end():]
    s = s.replace(OLD, PAGE)  # canonical・og:url・WebPage・FAQ の @id

    # 写真・動き・リンク
    s = s.replace('src="images/', f'src="{A}/images/').replace('images/hero-800.webp 800w, images/hero-1500.webp', f'{A}/images/hero-800.webp 800w, {A}/images/hero-1500.webp')
    s = replace_once(s, '<script defer src="https://cdn.jsdelivr.net/npm/motion@14.14.0/dist/motion.js"></script>',
                     f'<script defer src="{A}/motion-lite.js?ver={VER}"></script>')
    s = s.replace('href="https://8sangyo.com/price/" target="_blank" rel="noopener"', f'href="{HOME}price/"')
    s = s.replace('href="https://8sangyo.com/" target="_blank" rel="noopener"', f'href="{HOME}"')
    s = s.replace('"https://8sangyo.com/"', f'"{HOME}"')  # sameAs

    # アクセス解析タグ
    s = replace_once(s, "</head>", "<?php echo $gaichu_head_analytics; // phpcs:ignore ?>\n</head>")
    s = re.sub(r"<body([^>]*)>", r"<body\1>\n<?php echo $gaichu_body_analytics; // phpcs:ignore ?>", s, count=1)
    s = replace_once(s, "</body>", FOOTER_PHP + "</body>")

    s = PHP_HEAD + s
    (OUT / "template.php").write_text(s, encoding="utf-8")
    (OUT / "8sangyo-gaichu.php").write_text(PLUGIN_PHP, encoding="utf-8")
    if "gaichu8san.peewee.jp" in s or "cdn.jsdelivr" in s or "fonts.googleapis" in s:
        raise SystemExit("外部URLが残っている")

    ZIP.unlink(missing_ok=True)
    with zipfile.ZipFile(ZIP, "w", zipfile.ZIP_DEFLATED) as z:
        for f in sorted(OUT.rglob("*")):
            if f.is_file():
                z.write(f, f.relative_to(OUT.parent))
    print(f"作成: {OUT.relative_to(REPO)}/ と {ZIP.relative_to(REPO)}（{ZIP.stat().st_size // 1024}KB）")


if __name__ == "__main__":
    main()
