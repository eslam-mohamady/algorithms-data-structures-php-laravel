<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mini Search Engine</title>
<style>
  body { font-family: system-ui, sans-serif; max-width: 680px; margin: 40px auto; padding: 0 16px; color: #222; }
  h1 { font-size: 1.6rem; }
  #box { width: 100%; padding: 12px; font-size: 1.1rem; border: 1px solid #999; border-radius: 8px; box-sizing: border-box; }
  #suggestions { list-style: none; margin: 4px 0 0; padding: 0; border: 1px solid #ddd; border-radius: 8px; }
  #suggestions:empty { display: none; }
  #suggestions li { padding: 8px 12px; cursor: pointer; }
  #suggestions li:hover { background: #f0f0f0; }
  .result { margin: 18px 0; }
  .result b { font-size: 1.05rem; }
  .score { color: #777; font-size: .85rem; margin-left: 8px; }
  #status { color: #777; margin-top: 12px; }
</style>
</head>
<body>
<h1>Mini Search Engine</h1>
<input id="box" type="search" placeholder="Try: inverted index, bloom filter, cache..." autocomplete="off" autofocus>
<ul id="suggestions"></ul>
<div id="status"></div>
<div id="results"></div>

<script>
const box = document.getElementById('box');
const sugg = document.getElementById('suggestions');
const results = document.getElementById('results');
const status = document.getElementById('status');
let timer;

// small helper: put text into the page safely (no HTML injection)
function el(tag, text, cls) {
  const e = document.createElement(tag);
  e.textContent = text;
  if (cls) e.className = cls;
  return e;
}

// wait 200 ms after the last key before asking the server (debounce)
box.addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(suggest, 200);
});
box.addEventListener('keydown', (e) => { if (e.key === 'Enter') { sugg.replaceChildren(); search(); } });

async function suggest() {
  const q = box.value.trim();
  if (q.length < 1) { sugg.replaceChildren(); return; }
  const res = await fetch('/suggest?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } });
  if (!res.ok) { sugg.replaceChildren(); return; }
  const data = await res.json();
  sugg.replaceChildren(...data.suggestions.map((s) => {
    const li = el('li', s);
    li.addEventListener('click', () => { box.value = s; sugg.replaceChildren(); search(); });
    return li;
  }));
}

async function search() {
  const q = box.value.trim();
  if (q.length < 2) { return; }
  const res = await fetch('/search?q=' + encodeURIComponent(q), { headers: { Accept: 'application/json' } });
  if (res.status === 429) { status.textContent = 'Too many requests, wait a second.'; return; }
  if (!res.ok) { status.textContent = 'Error ' + res.status; return; }
  const data = await res.json();
  status.textContent = data.results.length + ' results' + (data.cached ? ' (from cache)' : '');
  results.replaceChildren(...data.results.map((r) => {
    const div = el('div', '', 'result');
    const title = el('b', r.title);
    title.append(el('span', r.score.toFixed(2), 'score'));
    div.append(title, el('div', r.snippet));
    return div;
  }));
}

// open /?q=bloom to start with a search already done
const initial = new URLSearchParams(location.search).get('q');
if (initial) { box.value = initial; search(); }
</script>
</body>
</html>
