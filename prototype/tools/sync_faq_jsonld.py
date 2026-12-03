"""index.html の「よくある質問」から FAQPage の JSON-LD を作り直す。

画面の質問・回答とJSON-LDを常に一致させるためのスクリプト。
仮の枠（class="tbd"）を含む質問は、確定するまでJSON-LDに入れない。

使い方: python3 prototype/tools/sync_faq_jsonld.py
"""
import html
import json
import re
from pathlib import Path

PAGE = Path(__file__).resolve().parent.parent / "index.html"
START, END = "<!-- FAQ_JSONLD_START -->", "<!-- FAQ_JSONLD_END -->"


def text(fragment: str) -> str:
    return html.unescape(re.sub(r"<[^>]+>", "", fragment)).strip()


def main() -> None:
    src = PAGE.read_text(encoding="utf-8")
    items = re.findall(
        r'<details class="faq-item"><summary>(.*?)</summary><div class="faq-a">(.*?)</div></details>',
        src, re.S)
    entities, skipped = [], []
    for q, a in items:
        if 'class="tbd"' in a or 'class="tbd"' in q:
            skipped.append(text(q))
            continue
        entities.append({"@type": "Question", "name": text(q),
                         "acceptedAnswer": {"@type": "Answer", "text": text(a)}})
    data = {"@context": "https://schema.org", "@type": "FAQPage",
            "@id": "https://gaichu8san.peewee.jp/wordpress/#faq", "mainEntity": entities}
    block = (START + '\n<script type="application/ld+json">\n'
             + json.dumps(data, ensure_ascii=False, indent=2) + "\n</script>\n" + END)
    new = re.sub(re.escape(START) + r".*?" + re.escape(END), lambda _: block, src, flags=re.S)
    PAGE.write_text(new, encoding="utf-8")
    print(f"FAQ: {len(items)}問中 {len(entities)}問をJSON-LDに出力"
          + (f"（未確定のため除外: {', '.join(skipped)}）" if skipped else ""))


if __name__ == "__main__":
    main()
