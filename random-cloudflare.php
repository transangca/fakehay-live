<?php
require $_SERVER['DOCUMENT_ROOT'].'/function/connect/config.ini.php';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edge Random Studio</title>
  <style>
    :root{--bg:#070b14;--card:#111827cc;--line:#22304a;--text:#e7edf9;--soft:#94a3b8;--accent:#4f9cf9;--accent2:#7c3aed}
    *{box-sizing:border-box}
    body{margin:0;font-family:Inter,Segoe UI,Roboto,Arial,sans-serif;color:var(--text);background:radial-gradient(1200px 600px at 90% -10%,#22408d44,transparent),radial-gradient(900px 500px at -10% 90%,#5b21b644,transparent),var(--bg)}
    .wrap{max-width:1120px;margin:0 auto;padding:28px 20px 60px}
    .top{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:24px}
    .brand{font-weight:700;font-size:20px;letter-spacing:.2px}
    .pill{font-size:12px;color:#dbeafe;background:#1d4ed81f;border:1px solid #2563eb66;padding:7px 10px;border-radius:999px}
    .hero{display:grid;grid-template-columns:1.1fr .9fr;gap:18px}
    .card{background:var(--card);border:1px solid var(--line);border-radius:18px;backdrop-filter:blur(10px)}
    .hero-main{padding:26px}
    h1{font-size:38px;line-height:1.1;margin:0 0 10px;letter-spacing:-.03em}
    .sub{margin:0;color:var(--soft);line-height:1.65}
    .cta{margin-top:20px;display:flex;gap:10px;flex-wrap:wrap}
    .btn{border:0;cursor:pointer;border-radius:12px;padding:12px 15px;font-weight:700}
    .btn-primary{color:#fff;background:linear-gradient(135deg,var(--accent),var(--accent2));box-shadow:0 12px 32px #2563eb66}
    .btn-ghost{color:var(--text);background:#0f172a;border:1px solid #334155}
    .hero-side{padding:18px;display:grid;gap:12px}
    .kpi{padding:14px;border-radius:14px;background:#0b1222;border:1px solid #21304d}
    .kpi p{margin:0;color:var(--soft);font-size:13px}
    .kpi h3{margin:8px 0 0;font-size:26px}
    .grid{margin-top:18px;display:grid;grid-template-columns:1fr 1fr;gap:18px}
    .panel{padding:20px}
    .panel h2{margin:0 0 12px;font-size:20px}
    .field{display:grid;gap:7px;margin-bottom:12px}
    .field label{font-size:13px;color:var(--soft)}
    .input{width:100%;padding:11px 12px;border-radius:10px;border:1px solid #334155;background:#0b1222;color:var(--text)}
    .result{display:grid;gap:8px;margin-top:8px}
    .badge{font-size:12px;color:#c7d2fe;background:#3730a31f;border:1px solid #6366f166;padding:6px 10px;border-radius:999px;display:inline-flex}
    .mono{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}
    table{width:100%;border-collapse:collapse}
    th,td{padding:11px 8px;border-bottom:1px solid #22304a;text-align:left;font-size:13px}
    th{color:#93c5fd;font-weight:600}
    .empty{color:var(--soft);font-size:13px}
    @media (max-width:980px){.hero{grid-template-columns:1fr}.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <div class="brand">Edge Random Studio</div>
      <div class="pill">Random data inspired by modern edge dashboard</div>
    </div>
    <section class="hero">
      <div class="card hero-main">
        <h1>Website random data phong cách hiện đại</h1>
        <p class="sub">Tạo dữ liệu ngẫu nhiên theo loại, lưu SQL, xem lịch sử tức thì. Mẫu này dựng để bạn có một landing sạch, sắc nét và đủ backend để mở rộng thành sản phẩm thực tế.</p>
        <div class="cta">
          <button id="genNow" class="btn btn-primary">Random ngay</button>
          <button id="saveNow" class="btn btn-ghost">Lưu vào SQL</button>
        </div>
      </div>
      <div class="card hero-side">
        <div class="kpi">
          <p>Tổng bản ghi đã lưu</p>
          <h3 id="totalSaved">0</h3>
        </div>
        <div class="kpi">
          <p>Dữ liệu mới nhất</p>
          <h3 id="latestType">-</h3>
        </div>
      </div>
    </section>
    <section class="grid">
      <div class="card panel">
        <h2>Random Generator</h2>
        <div class="field">
          <label>Loại dữ liệu</label>
          <select id="kind" class="input">
            <option value="token">Token</option>
            <option value="email">Email</option>
            <option value="username">Username</option>
            <option value="slug">Slug</option>
          </select>
        </div>
        <div class="field">
          <label>Độ dài</label>
          <input id="size" class="input" type="number" min="6" max="64" value="18">
        </div>
        <div class="result">
          <span class="badge" id="statusText">Chưa tạo dữ liệu</span>
          <div class="input mono" id="preview">-</div>
        </div>
      </div>
      <div class="card panel">
        <h2>Lịch sử gần đây</h2>
        <div id="listWrap" class="empty">Đang tải...</div>
      </div>
    </section>
  </div>
  <script>
    const kindEl = document.getElementById('kind');
    const sizeEl = document.getElementById('size');
    const previewEl = document.getElementById('preview');
    const statusEl = document.getElementById('statusText');
    const totalSavedEl = document.getElementById('totalSaved');
    const latestTypeEl = document.getElementById('latestType');
    const listWrapEl = document.getElementById('listWrap');
    let current = null;

    async function fetchState() {
      const res = await fetch('/api/random-cloudflare?mode=list');
      const data = await res.json();
      renderList(data.items || []);
      totalSavedEl.textContent = String(data.total || 0);
      latestTypeEl.textContent = data.items && data.items[0] ? data.items[0].kind : '-';
    }

    function renderList(items) {
      if (!items.length) {
        listWrapEl.innerHTML = '<div class="empty">Chưa có dữ liệu trong SQL</div>';
        return;
      }
      const rows = items.map((item) => `<tr><td>${item.kind}</td><td class="mono">${item.value}</td><td>${item.created_at}</td></tr>`).join('');
      listWrapEl.innerHTML = `<table><thead><tr><th>Loại</th><th>Giá trị</th><th>Thời gian</th></tr></thead><tbody>${rows}</tbody></table>`;
    }

    async function generate() {
      const payload = {
        kind: kindEl.value,
        size: Number(sizeEl.value || 18)
      };
      const res = await fetch('/api/random-cloudflare?mode=generate', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      current = data.item;
      previewEl.textContent = current.value;
      statusEl.textContent = 'Đã tạo dữ liệu mới';
    }

    async function saveCurrent() {
      if (!current) {
        statusEl.textContent = 'Bạn cần random trước khi lưu';
        return;
      }
      const res = await fetch('/api/random-cloudflare?mode=save', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(current)
      });
      const data = await res.json();
      statusEl.textContent = data.message || 'Đã lưu';
      await fetchState();
    }

    document.getElementById('genNow').addEventListener('click', generate);
    document.getElementById('saveNow').addEventListener('click', saveCurrent);
    fetchState();
  </script>
</body>
</html>
