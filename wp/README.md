# 8sangyo.com に「害獣駆除トップ」を入れる手順（ロリポップ × AFFINGER）

できあがりのURL：**https://8sangyo.com/gaichu/**（蜂の巣のトップ `https://8sangyo.com/` と地域ページ・記事はそのまま）

入れるもの：`8sangyo-gaichu-addon.zip`（このフォルダ）。中身は2つだけ。

| ファイル | 置き場所 | 役割 |
|---|---|---|
| `tpl-gaichu-top.php` | 子テーマ `affinger-child` の中 | 固定ページ用テンプレート「害獣駆除トップ（8産業）」。デザイン・文章・構造化データが全部入っている |
| `gaichu/` フォルダ | 同じく `affinger-child` の中 | 写真・フォント（使う文字だけの軽量版）・動きのプログラム・ライセンス |

- **既存のファイルは1つも上書きしない**（新しいファイルを足すだけ）。蜂の巣のページ・記事・AFFINGERの設定には影響しない。
- Googleアナリティクス・タグマネージャーは、今のサイトの設定をそのまま引き継いで動く（このページだけAFFINGERのデザインを読み込まないようにしてあり、解析タグだけ残す作り）。

---

## 1. バックアップ（必ず先に。3つ取る）

1. **サイトまるごと**：WordPress管理画面 →「All-in-One WP Migration」→「エクスポート」→「エクスポート先」→「ファイル」→ できたファイルをパソコンに保存。
2. **データベース**：ロリポップのユーザー専用ページ →「サーバーの管理・設定」→「データベース」→「操作する」→「phpMyAdmin を開く」→ ログイン → 上のタブ「エクスポート」→「実行」→ 保存。
3. **子テーマ**：ロリポップのユーザー専用ページ →「サーバーの管理・設定」→「ロリポップ！FTP」→ WordPressのフォルダ（`wp-content` が入っているフォルダ）→ `wp-content/themes/affinger-child` を開いて、中のファイルをダウンロード。

3つとも保存できたら、次へ。

## 2. ファイルを置く

1. パソコンで `8sangyo-gaichu-addon.zip` を解凍する（`affinger-child` フォルダが出てくる）。
2. ロリポップ！FTP で `wp-content/themes/affinger-child/` を開く。
3. 解凍した `affinger-child` の**中身**（`tpl-gaichu-top.php` と `gaichu` フォルダ）を、そこにアップロード。
   - `gaichu` フォルダは中に `fonts`・`images`・`licenses` があるので、フォルダごとアップロード（FTPがフォルダに対応していない場合は、同じ名前のフォルダを作ってから中身を入れる）。

## 3. ページを作って、公開前に確認

1. WordPress管理画面 →「固定ページ」→「新規追加」。
2. タイトル：`害獣駆除`（本文は空のままでOK。表示はテンプレートの中身が使われる）。
3. 右側の設定：
   - 「URL（パーマリンク）」のスラッグを `gaichu` にする。
   - 「テンプレート」で **害獣駆除トップ（8産業）** を選ぶ。
4. **「下書き保存」→「プレビュー」**で確認（この時点ではまだ誰にも見えない）。
   - パソコンとスマホで見た目が崩れていないか
   - 電話ボタン・LINEボタン・「蜂の巣駆除の専門ページ」のリンク
5. 問題なければ「公開」。

### うまくいかないときの戻し方
- ページを「下書き」に戻せば、すぐ見えなくなる。
- それでもおかしければ、FTPで足した `tpl-gaichu-top.php` と `gaichu` フォルダを消すだけで、元どおり（ほかは何も変えていない）。

## 4. 公開後にやること

1. **サイト内からリンクを張る**：蜂の巣のトップや、グローバルメニューに「害獣駆除」→ `/gaichu/` を追加（「外観」→「メニュー」）。サイト内のリンクがあると、Googleに早く見つけてもらえる。
2. **Search Console**：`https://8sangyo.com/gaichu/` を「URL検査」→「インデックス登録をリクエスト」。
   - 今の 8sangyo.com はサイトマップ（`/wp-sitemap.xml`）が出ていない。プラグインかAFFINGERの設定で止めている可能性があるので、あとで確認する。
3. **旧サイト（gaichu8san.peewee.jp）**：新しいURLへの転送（301）を設定してから、閉じる。
4. **Googleビジネスプロフィール（飯能本部）**：ウェブサイト欄は `https://8sangyo.com/` のままでOK。サービス欄に害獣駆除を足すときは `/gaichu/` を使う。

## 文章や料金を直すとき

ページの中身は `tpl-gaichu-top.php` に入っている。直すときは、リポジトリの `prototype/index.html` を直して、次で作り直す（フォントも使う文字に合わせて作り直される）。

```
python3 prototype/tools/build_wp.py --motion prototype/tools/motion-lite.js --fonts <Google FontsのTTFフォルダ> --mincho-chars prototype/tools/mincho-chars.json
```

- 明朝体で描く文字（見出し・番号）が変わったときは、先に `node prototype/tools/mincho_chars.js` で `mincho-chars.json` を作り直す。
- フォント：Zen Kaku Gothic New・Shippori Mincho B1（SIL Open Font License 1.1）。Motion（MIT）。ライセンス文は `gaichu/licenses/` に同梱。

## 確認済みのこと（ローカルでWordPressの関数を模した環境で表示して確認）
- PC・スマホとも、はみ出し・重なりなし。
- Lighthouse（スマホ）：Performance 89〜93、Accessibility 100、Best Practices 100、SEO 100。
- AFFINGERのtitle・description・canonical・CSSが二重に出ないこと、GA・GTMのタグだけ残ること。
- 構造化データ：事業者（`8sangyo.com/#business`）・サイト・ページ・パンくず（ホーム › 害獣駆除）・FAQ がすべて正しいJSON。
