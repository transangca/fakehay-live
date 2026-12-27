<?php $options_header = ['title' => 'Thuê APP Bank Ảo']; ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/head.php'); ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/nav.php'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<main>
<style>
  :root{
    --bg:#0b1330; --surface:#0f173b; --border:#222a55;
    --text:#eaf0ff; --muted:#aab3d8;
    --primary:#a78bfa; --primary-dark:#7c3aed; --ring:rgba(167,139,250,.35);
    --radius:16px; --shadow:0 8px 30px rgba(8,10,26,.35);
  }
  html{color-scheme:dark}
  body{background:var(--bg);color:var(--text)}
  .container{max-width:1200px;margin:0 auto;padding:10px 16px}
  .section-title{font-size:22px;font-weight:800;margin:6px 0 18px}

  /* ===== PRICING (5 plans) ===== */
  .pricing{display:grid;gap:16px;grid-template-columns:1fr}
  @media(min-width:700px){.pricing{grid-template-columns:repeat(2,1fr)}}
  @media(min-width:1000px){.pricing{grid-template-columns:repeat(3,1fr)}}
  @media(min-width:1280px){.pricing{grid-template-columns:repeat(5,1fr)}}
  .plan{
    background:linear-gradient(180deg, rgba(124,58,237,.06), transparent), var(--surface);
    border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow);
    padding:18px; display:flex; flex-direction:column; gap:10px;
  }
  .plan h3{margin:0;font-size:16px;color:#cad3ff}
  .price{
    font-size:26px;font-weight:900;margin:2px 0 4px;
    background:linear-gradient(90deg,var(--primary),#fff);
    -webkit-background-clip:text;background-clip:text;color:transparent
  }
  .btn{
    appearance:none;border:1px solid #323867;background:#121a44;color:var(--text);
    padding:10px 14px;border-radius:12px;cursor:pointer;font-weight:800;font-size:14px;
    transition:.12s ease; align-self:flex-start
  }
  .btn:hover{transform:translateY(-1px);border-color:#4650a3}
  .btn:focus{outline:none;box-shadow:0 0 0 6px var(--ring)}
  .btn-primary{background:linear-gradient(180deg,var(--primary),var(--primary-dark));border-color:#5b3fd6;color:#fff}

  /* ===== DOWNLOAD WRAPPER ===== */
  .grid-2{display:grid;gap:18px;grid-template-columns:1fr}
  @media(min-width:1024px){.grid-2{grid-template-columns:1fr 1fr}}
  .box{
    background:linear-gradient(180deg, rgba(124,58,237,.06), transparent), var(--surface);
    border:1px solid var(--border); border-radius:var(--radius); box-shadow:var(--shadow)
  }
  .box-head{display:flex;align-items:center;gap:10px;padding:14px 16px;border-bottom:1px solid var(--border)}
  .box-title{font-weight:800}
  .box-body{padding:10px}

  /* ===== ROW ITEM ===== */
  .item{
    background:linear-gradient(180deg,rgba(255,255,255,.02),transparent),#0e1636;
    border:1px solid #28305a;border-radius:14px;padding:8px 10px;margin:10px 0;
    transition:border-color .15s ease, background .15s ease
  }
  .item:hover{border-color:#3a4584;background:#101a41}
  .row{display:grid;grid-template-columns:auto 1fr auto;align-items:center;gap:12px;min-height:68px}
  .logo{width:44px;height:44px;border-radius:10px;overflow:hidden;border:1px solid rgba(167,139,250,.25);background:#0b1230}
  .logo img{width:100%;height:100%;object-fit:cover;display:block}
  .meta{min-width:0}
  .name{font-weight:800;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
  .vendor{font-size:13px;color:var(--muted);line-height:1.35}
  .act{display:flex;align-items:center;gap:10px;justify-self:end}
  .dl{
    display:inline-flex;align-items:center;gap:8px;
    padding:9px 14px;border-radius:12px;background:#182257;border:1px solid #3a4584;color:#eaf0ff;
    text-decoration:none;font-weight:900;white-space:nowrap
  }
  .dl:hover{filter:brightness(1.08)}

  @media(max-width:520px){
    .row{grid-template-columns:auto 1fr;gap:10px}
    .act{grid-column:1 / -1;justify-content:space-between}
  }
  .muted{color:var(--muted);font-size:12px}
  .priority {
    filter: sepia(0.3) saturate(0.2) hue-rotate(155deg) brightness(0.4) contrast(0.8);
    }
.quote-block.yellow {
  position: relative;
  background: transparent;
  padding: 20px;
  border-radius: 8px;
  margin: 25px 0;
  color: #fff;
  z-index: 1;
  width: 100%;              
  box-sizing: border-box;   
}


.quote-block.yellow::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border: 3px dashed red;
  border-radius: 8px;
  animation: blinkBorder 1s infinite;
  pointer-events: none;
}

@keyframes blinkBorder {
  0%   { opacity: 1; }
  50%  { opacity: 0; }
  100% { opacity: 1; }
}

.quote-block .quote-title {
  font-weight: bold;
  margin-bottom: 10px;
  color: red;
  font-size: 16px;
  text-align: center;
}

.custom-list {
  margin: 0;
  padding-left: 20px;
  list-style-type: disc;
}

.custom-list li {
  margin-bottom: 8px;
  font-size: 15px;
  line-height: 1.6;
}

/* tối ưu cho màn hình nhỏ */
@media (max-width: 480px) {
  .quote-block.yellow {
    padding: 5px; 
  }
  .custom-list li {
    font-size: 10px; 
    line-height: 2;
  }
}
</style>
<section class="container">
  <!-- ===== PRICING ===== -->
  <h2 class="section-title">Thuê Ứng Dụng Bank Ảo</h2>
  <div class="pricing">
          <article class="plan">
        <h3>1 Ngày</h3>
        <div class="price">100.000đ</div>
        <a class="btn " href="https://t.me/ThanhPhucVn" target="_blank">Liên hệ</a>
      </article>
          <article class="plan">
        <h3>3 Ngày</h3>
        <div class="price">250.000đ</div>
        <a class="btn " href="https://t.me/ThanhPhucVn" target="_blank">Liên hệ</a>
      </article>
          <article class="plan">
        <h3>1 Tuần</h3>
        <div class="price">450.000đ</div>
        <a class="btn " href="https://t.me/ThanhPhucVn" target="_blank">Liên hệ</a>
      </article>
          <article class="plan">
        <h3>1 Tháng</h3>
        <div class="price">1.000.000đ</div>
        <a class="btn " href="https://t.me/ThanhPhucVn" target="_blank">Liên hệ</a>
      </article>
          <article class="plan">
        <h3>3 Tháng</h3>
        <div class="price">2.000.000đ</div>
        <a class="btn " href="https://t.me/ThanhPhucVn" target="_blank">Liên hệ</a>
      </article>
      </div>
      <br></br>
  <!-- ===== DOWNLOADS ===== -->
  <h2 id="downloads" class="section-title">Tải xuống</h2>
  <div class="quote-block yellow">
  <div class="quote-title">⚠️ Lưu Ý Khi Tải Ứng Dụng</div>
  <div class="quote-content">
    <ul class="custom-list">
      <li>Thiết bị <b class="highlight">iPhone/iOS</b> cần có chứng chỉ để cài đặt ứng dụng, bạn phải biết cách cài, nếu không hãy liên hệ admin để được hỗ trợ cài (có phí).</li>
      <li>Thiết bị <b class="highlight">Android</b> chỉ cần tải file về và cài đặt như bình thường và nhớ cấp quyền đầy đủ.</li>
    </ul>
  </div>
</div>

        </div>
  <div class="grid-2">
    <!-- iOS -->
    <div class="box">
      <div class="box-head">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a5.4 5.4 0 0 0-5.4 5.4v1.2H4.8A2.4 2.4 0 0 0 2.4 11v6a2.4 2.4 0 0 0 2.4 2.4h14.4A2.4 2.4 0 0 0 21.6 17v-6a2.4 2.4 0 0 0-2.4-2.4h-1.8V7.4A5.4 5.4 0 0 0 12 2z"/></svg>
        <div class="box-title">File iOS (IPA)</div>
      </div>
      <div class="box-body">
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://diadiembank.com/wp-content/uploads/2024/11/icon-mbbank.svg" alt=""></div>
              <div class="meta">
                <div class="name">MBBank</div>
                <div class="vendor">Ngân hàng TMCP Quân Đội</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://diadiembank.com/wp-content/uploads/2024/11/icon-mbbank.svg" class="priority" alt=""></div>
              <div class="meta">
                <div class="name">MBBank Priority</div>
                <div class="vendor">Ngân hàng TMCP Quân Đội</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://i.postimg.cc/FHgc42vV/mb30-4.webp" alt=""></div>
              <div class="meta">
                <div class="name">MBBank 30/4</div>
                <div class="vendor">Ngân hàng TMCP Quân Đội</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://i.postimg.cc/FHgc42vV/mb30-4.webp" class="priority" alt=""></div>
              <div class="meta">
                <div class="name">MB Bank Priority 30/4</div>
                <div class="vendor">Ngân hàng TMCP Quân Đội</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://hienlaptop.com/wp-content/uploads/2024/12/logo-vietcombank-vector-11.png" alt=""></div>
              <div class="meta">
                <div class="name">Vietcombank</div>
                <div class="vendor">Ngân hàng TMCP Ngoại Thương</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://hienlaptop.com/wp-content/uploads/2024/12/logo-vietcombank-vector-11.png" class="priority" alt=""></div>
              <div class="meta">
                <div class="name">Vietcombank Priority</div>
                <div class="vendor">Ngân hàng TMCP Ngoại Thương</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://s3-symbol-logo.tradingview.com/techcombank--600.png" alt=""></div>
              <div class="meta">
                <div class="name">Techcombank</div>
                <div class="vendor">Ngân hàng TMCP Kỹ Thương</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://cdn.haitrieu.com/wp-content/uploads/2022/02/Icon-TPBank.png" alt=""></div>
              <div class="meta">
                <div class="name">TPBank</div>
                <div class="vendor">Ngân hàng TMCP Tiên Phong</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://play-lh.googleusercontent.com/VZvcjFEfEKrKHZyGtbZYgdHoMGzBmdMQlUX6eKfJuttY7FP-0jGlftcS8Qb7y1nXDkcP" alt=""></div>
              <div class="meta">
                <div class="name">BIDV</div>
                <div class="vendor">Ngân hàng TMCP Đầu tư và Phát triển</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://cdn.haitrieu.com/wp-content/uploads/2022/01/Logo-VietinBank-CTG-Ori.png" alt=""></div>
              <div class="meta">
                <div class="name">Vietinbank</div>
                <div class="vendor">Ngân hàng TMCP Công Thương</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
              </div>
    </div>

    <!-- Android -->
    <div class="box">
      <div class="box-head">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M7.5 4l1-1.73L9.73 4H14.3l1.23-1.73L16.5 4H19a2 2 0 0 1 2 2v9a3 3 0 0 1-3 3h-1v2a1 1 0 0 1-1.7.72L12 18.5l-3.3 2.22A1 1 0 0 1 7 20v-2H6a3 3 0 0 1-3-3V6a2 2 0 0 1 2-2h2.5z"/></svg>
        <div class="box-title">File Android (APK)</div>
      </div>
      <div class="box-body">
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://diadiembank.com/wp-content/uploads/2024/11/icon-mbbank.svg" alt=""></div>
              <div class="meta">
                <div class="name">MBBank</div>
                <div class="vendor">Ngân hàng TMCP Quân Đội</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://diadiembank.com/wp-content/uploads/2024/11/icon-mbbank.svg" class="priority" alt=""></div>
              <div class="meta">
                <div class="name">MBBank Priority</div>
                <div class="vendor">Ngân hàng TMCP Quân Đội</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://i.postimg.cc/FHgc42vV/mb30-4.webp" alt=""></div>
              <div class="meta">
                <div class="name">MBBank 30/4</div>
                <div class="vendor">Ngân hàng TMCP Quân Đội</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://i.postimg.cc/FHgc42vV/mb30-4.webp" class="priority" alt=""></div>
              <div class="meta">
                <div class="name">MB Bank Priority 30/4</div>
                <div class="vendor">Ngân hàng TMCP Quân Đội</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://hienlaptop.com/wp-content/uploads/2024/12/logo-vietcombank-vector-11.png" alt=""></div>
              <div class="meta">
                <div class="name">Vietcombank</div>
                <div class="vendor">Ngân hàng TMCP Ngoại Thương</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://hienlaptop.com/wp-content/uploads/2024/12/logo-vietcombank-vector-11.png" class="priority" alt=""></div>
              <div class="meta">
                <div class="name">Vietcombank Priority</div>
                <div class="vendor">Ngân hàng TMCP Ngoại Thương</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://s3-symbol-logo.tradingview.com/techcombank--600.png" alt=""></div>
              <div class="meta">
                <div class="name">Techcombank</div>
                <div class="vendor">Ngân hàng TMCP Kỹ Thương</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://cdn.haitrieu.com/wp-content/uploads/2022/02/Icon-TPBank.png" alt=""></div>
              <div class="meta">
                <div class="name">TPBank</div>
                <div class="vendor">Ngân hàng TMCP Tiên Phong</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://play-lh.googleusercontent.com/VZvcjFEfEKrKHZyGtbZYgdHoMGzBmdMQlUX6eKfJuttY7FP-0jGlftcS8Qb7y1nXDkcP" alt=""></div>
              <div class="meta">
                <div class="name">BIDV</div>
                <div class="vendor">Ngân hàng TMCP Đầu tư và Phát triển</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
                  <div class="item">
            <div class="row">
              <div class="logo"><img src="https://cdn.haitrieu.com/wp-content/uploads/2022/01/Logo-VietinBank-CTG-Ori.png" alt=""></div>
              <div class="meta">
                <div class="name">Vietinbank</div>
                <div class="vendor">Ngân hàng TMCP Công Thương</div>
              </div>
              <div class="act">
                <a class="dl" href="https://t.me/OkBillOrg_BankAo" target="_blank" rel="nofollow">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3v10.17l3.59-3.58L17 11l-5 5-5-5 1.41-1.41L11 13.17V3h1zM5 18h14v2H5z"/></svg>
                  Tải xuống
                </a>
              </div>
            </div>
          </div>
              </div>
    </div>
  </div>

  <p class="muted" style="margin-top:12px">* Đây là bảng giá tham khảo, quý khách cần thuê vui lòng liên hệ CSKH để được hỗ trợ.</p>
</section>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php'); ?>