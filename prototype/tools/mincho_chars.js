// 明朝体で実際に描かれる文字をウェイト別に集める（build_wp.py のフォント軽量化用）。
// 使い方: プロトタイプを http://localhost:8765/index.html で配信して node prototype/tools/mincho_chars.js
const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch(); const p = await b.newPage({viewport:{width:1440,height:900}});
  await p.goto('http://localhost:8765/index.html',{waitUntil:'networkidle'});
  const out = await p.evaluate(() => {
    const r = {700:new Set(), 800:new Set()};
    const add = (el, pseudo) => {
      const cs = getComputedStyle(el, pseudo);
      if (!cs.fontFamily.includes('Shippori')) return;
      const w = +cs.fontWeight >= 750 ? 800 : 700;
      let t = pseudo ? cs.content.replace(/^"|"$/g,'') : [...el.childNodes].filter(n=>n.nodeType===3).map(n=>n.textContent).join('');
      for (const c of t) r[w].add(c);
    };
    for (const el of document.querySelectorAll('body *')) { add(el); add(el,'::before'); add(el,'::after'); }
    return {700:[...r[700]].join(''), 800:[...r[800]].join('')};
  });
  require('fs').writeFileSync('mincho-chars.json', JSON.stringify(out));
  console.log(out[700].length, out[800].length, out[800]);
  await b.close();
})();
