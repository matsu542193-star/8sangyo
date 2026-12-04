"""index.html（墨×朱のエディトリアル版）から、あたたかい「家」版 index-warm.html を作る。

文章・構造化データ・FAQは index.html と共通。見た目（色・書体・ヒーローの形）だけを差し替える。
文章を直すときは index.html だけ直して、このスクリプトを実行する。

使い方: python3 prototype/tools/build_warm.py
"""
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC, OUT = ROOT / "index.html", ROOT / "index-warm.html"

OLD_FONT = ("https://fonts.googleapis.com/css2?family=Shippori+Mincho+B1:wght@700;800&amp;"
            "family=Zen+Kaku+Gothic+New:wght@400;500;700;900&amp;display=swap")
NEW_FONT = ("https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic:wght@500;700;900&amp;"
            "family=Zen+Kaku+Gothic+New:wght@400;500;700&amp;display=swap")

# ヒーロー：全面写真 → 左に文章、右に「家の形」の写真枠
OLD_HERO_START = '  <img class="hero__media"'
NEW_HERO = '''  <div class="wrap hero__body">
    <div class="hero__text">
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
    <div class="hero__visual">
      <div class="house">
        <img class="hero__media" src="images/hero-1500.webp" srcset="images/hero-800.webp 800w, images/hero-1500.webp 1500w" sizes="(min-width: 1024px) 46vw, 100vw" alt="駆除したスズメバチの大きな巣と蜂酒の瓶。その後ろで、8産業の代表・松木（右）と入間支部の杉山（左）が畑の前にしゃがんで笑っている" width="1500" height="1125" fetchpriority="high" decoding="async">
      </div>
      <div class="hero__box">
        <dl><dt>中間マージン</dt><dd class="num">0<span>円</span></dd></dl>
        <p>仲介サイト・代理店を通さないから、手数料の上乗せなし。その分、お手頃に。</p>
      </div>
    </div>
  </div>
'''

WARM_CSS = r'''
/* ===================================================================
   WARM THEME：家・やさしさ・地域密着（ヒロのパーソナルカラーから）
   =================================================================== */
:root {
  --bg-dark: #3A2E26;            /* 焦げ茶（梁・柱の色） */
  --bg: #FBF7F0;                 /* 生成り */
  --bg-sub: #F3ECE1;             /* 土壁 */
  --ink: #2E2723;
  --ink-sub: #6B5F57;
  --rule: #E4DACB;
  --shu: #F39A3B;                /* Mental Colour：メインボタン */
  --shu-hover: #E5862A;
  --shu-on-dark: #FFB070;
  --accent-text: #B4501A;        /* 柿色：番号・小見出し（文字として読める濃さ） */
  --f-mincho: "Zen Maru Gothic", "Hiragino Maru Gothic ProN", "Zen Kaku Gothic New", sans-serif;
}
html, body { background: var(--bg); }
body { color: var(--ink); }
::selection { background: rgba(243, 154, 59, .3); }
.section--sub { background: var(--bg-sub); }
h1, h2, h3 { font-family: var(--f-mincho); }

/* 差し色：ボタンは明るいオレンジ＋焦げ茶の文字、番号とラベルは柿色 */
.btn--shu { --btn-fg: var(--ink); --btn-dot-bg: var(--ink); --btn-dot-fg: var(--shu); }
.mbar__tel { background: var(--shu); color: var(--ink); }
.label, .section .label, .kodawari .label, .trust .label { color: var(--accent-text); }
.on-dark .label, .final .label { color: var(--shu-on-dark); }
.sec-num, .flow .flow__n, .steps .steps__n, .factors li span, .greet__stat dd { color: var(--accent-text); }
.on-dark .sec-num { color: var(--shu-on-dark); }
.reason__points h3 span { color: var(--shu-on-dark); }
/* ラベルの頭は「屋根」の形 */
.label::before, .hero__eyebrow::before {
  width: 12px; height: 12px; background: none;
  border-top: 2px solid currentColor; border-left: 2px solid currentColor;
  transform: translateY(3px) rotate(45deg); border-radius: 2px 0 0 0; margin-right: 2px;
}

/* ロゴ：家の形のマーク */
.logo__mark { background: var(--shu); color: var(--ink); clip-path: polygon(50% 0, 100% 38%, 100% 100%, 0 100%, 0 38%); padding-top: 10px; font-weight: 900; }

/* ヘッダー：明るいヒーローの上なので最初から濃い文字 */
.site-header { color: var(--ink); }
.site-header.is-solid { background: rgba(251, 247, 240, .96); }

/* ヒーロー */
.hero { background: var(--bg); color: var(--ink); min-height: 0; overflow: visible; }
.hero::before, .hero::after { display: none; }
.hero__body { padding-top: 120px; padding-bottom: 56px; gap: 48px; align-items: center; }
@media (min-width: 1024px) { .hero__body { grid-template-columns: 1.05fr .95fr; padding-top: 136px; padding-bottom: 72px; gap: 56px; } }
.hero__eyebrow { color: var(--accent-text); }
.hero h1 { text-shadow: none; font-size: clamp(38px, 6vw, 80px); font-weight: 900; line-height: 1.25; letter-spacing: .01em; }
.hero h1 .kicker { color: var(--ink-sub); font-weight: 700; }
.hero h1 .mincho { font-weight: 900; color: var(--accent-text); }
.hero__lead { color: var(--ink-sub); text-shadow: none; }
.hero__visual { position: relative; }
.hero__visual img.hero__media { position: absolute; inset: 0; width: 100%; height: 100%; aspect-ratio: auto; }
.hero::before { display: none; }
.house {
  position: relative; overflow: hidden;
  aspect-ratio: 1 / 1.02;
  clip-path: polygon(50% 0, 100% 30%, 100% 100%, 0 100%, 0 30%);
}
.house .hero__media { position: absolute; inset: 0; z-index: auto; object-position: 50% 50%; }
.hero__media.ph { --ph-bg: #E9DFCF; --ph-mark: #B3A593; align-items: center; justify-content: center; }
.hero__media.ph::after { display: block; inset: 32% 22px 22px 22px; }
.hero__media .ph__label { margin: 22% 32px 0; text-align: center; color: var(--ink-sub); font-size: 13px; }
.hero__media .ph__label b { color: var(--ink); }
.hero__box {
  position: relative; margin-top: 16px;
  background: #fff; color: var(--ink); border: 1px solid var(--rule);
  border-radius: 16px; box-shadow: 0 10px 30px rgba(58, 46, 38, .12);
  backdrop-filter: none; width: fit-content; max-width: 280px;
}
/* 付箋は屋根の斜めの余白に（写真の蜂の巣・人を隠さない） */
@media (min-width: 1024px) { .hero__box { position: absolute; left: -48px; top: 0; margin: 0; max-width: 232px; padding: 18px 20px; } }
.hero__box dt { color: var(--ink-sub); }
.hero__box dd { color: var(--accent-text); }
.hero__box p { color: var(--ink-sub); }
.hero__band { border-top: 1px solid var(--rule); background: #fff; }
.hero__band li { color: var(--ink-sub); }
.hero__band li + li { border-left-color: var(--rule); }
@media (max-width: 899px) { .hero__band li:nth-child(n+3) { border-top-color: var(--rule); } }
.hero__band strong { color: var(--ink); font-family: var(--f-mincho); }
.hero :focus-visible { outline-color: var(--ink); }

/* 写真枠：角を少し丸く、木や紙の色に */
.ph { --ph-bg: #EDE4D6; --ph-mark: #B3A593; border-radius: 20px; }
.hero__media.ph { border-radius: 0; }
.video-frame.ph { --ph-bg: #4A3D33; --ph-mark: rgba(255,255,255,.35); }

/* 表・リスト */
.table-scroll { border-top-color: var(--ink); }
.trust > div, .voices li { background: #fff; }
.trust, .voices { border-radius: 20px; overflow: hidden; }
.kodawari { border-top-color: var(--ink); }

/* 最後のCTA */
.final__tel a { font-weight: 900; }

/* フッター：ヒロのパーソナルカラー9色を細い帯に */
.palette { display: grid; grid-template-columns: repeat(9, 1fr); height: 6px; margin: -48px 0 42px; }
.palette i:nth-child(1) { background: #A8006A; } .palette i:nth-child(2) { background: #0096CF; }
.palette i:nth-child(3) { background: #EEE600; } .palette i:nth-child(4) { background: #0088CC; }
.palette i:nth-child(5) { background: #00ADDE; } .palette i:nth-child(6) { background: #00B0E0; }
.palette i:nth-child(7) { background: #F39A3B; } .palette i:nth-child(8) { background: #00A04E; }
.palette i:nth-child(9) { background: #F4A900; }
.footer__word::before { color: rgba(255, 255, 255, .06); }
'''


def replace_once(s: str, old: str, new: str) -> str:
    if s.count(old) != 1:
        raise SystemExit(f"置き換え元が見つからない（または複数ある）: {old[:60]!r}")
    return s.replace(old, new)


def main() -> None:
    s = SRC.read_text(encoding="utf-8")
    s = s.replace(OLD_FONT, NEW_FONT)  # preload と noscript の2か所
    s = replace_once(s, '<meta name="theme-color" content="#0c0c0c">', '<meta name="theme-color" content="#FBF7F0">')
    s = s.replace("%23C33A1F", "%23F39A3B").replace("fill='%23fff'%3E8", "fill='%232E2723'%3E8")

    # ヒーローを組み替え（全面写真〜下の帯の手前まで）
    start = s.index(OLD_HERO_START)
    end = s.index('  <div class="hero__band" data-hero>')
    # ヒーロー以外（index.html 側）の写真の位置指定は家版では使わない
    s = s[:start] + NEW_HERO + "\n" + s[end:]

    s = replace_once(s, "</style>", WARM_CSS + "</style>")
    s = replace_once(s, '<footer class="site-footer">',
                     '<footer class="site-footer">\n  <div class="palette" aria-hidden="true">' + "<i></i>" * 9 + "</div>")
    OUT.write_text(s, encoding="utf-8")
    print(f"作成: {OUT.relative_to(ROOT.parent)}")


if __name__ == "__main__":
    main()
