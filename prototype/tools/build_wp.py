"""prototype/index.html から、8sangyo.com（AFFINGER子テーマ）に足すファイル一式を作る。

作るもの（wp/affinger-child/ 以下。子テーマのフォルダにそのまま足す。既存ファイルは上書きしない）:
  tpl-gaichu-top.php      … 固定ページ用テンプレート「害獣駆除トップ（8産業）」
  gaichu/motion-lite.js   … 動き用ライブラリ（animate・inView・stagger だけの軽量版）
  gaichu/fonts/*.woff2    … ページで使う文字だけに絞った日本語フォント（自前配信）
  gaichu/images/*.webp    … 写真
そして wp/8sangyo-gaichu-addon.zip にまとめる。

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
OUT = REPO / "wp" / "affinger-child"
ZIP = REPO / "wp" / "8sangyo-gaichu-addon.zip"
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

PHP_HEAD = r'''<?php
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
                  "<!-- 日本語フォントは子テーマから自前配信（ページで使う文字だけに絞った軽量版） -->\n"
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
    (OUT / "tpl-gaichu-top.php").write_text(s, encoding="utf-8")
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
