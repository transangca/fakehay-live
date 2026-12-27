<head>
    <style>
.stat-card {
  text-align: center;
  padding: 1rem;
  position: relative;
  overflow: hidden;
  background-color: #1e293b;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 5px;
  height: 100%;
  background: linear-gradient(to bottom, var(--primary), var(--secondary));
}
.card {
  background-color: #1e293b;
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  box-shadow: var(--shadow);
  transition: all 0.3s ease;
  border: 1px solid var(--border);
}

.card:hover {
  box-shadow: var(--shadow-hover);
  transform: translateY(-3px);
}
:root {
  --primary: #2563eb;
  --primary-dark: #1e40af;
  --secondary: #10b981;
  --accent: #f59e0b;
  --danger: #ef4444;
  --dark: #1e293b;
  --darker: #0f172a;
  --light: #f8fafc;
  --gray: #64748b;
  --card-bg: #ffffff;
  --text-primary: #1e293b;
  --text-secondary: #64748b;
  --border: #e2e8f0;
  --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  --shadow-hover: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}
    </style>
</head>
<div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
    <div>
        <h3
            class="nui-heading nui-heading-lg nui-weight-semibold nui-lead-tight text-muted-800 dark:text-muted-100 mb-1">
            <span>
                <?php
                if (strpos($current_url, 'fake-bill-doanh-nghiep')!==false) 
                {?>
                Fake Bill Chuyển Khoản Doanh Nghiệp
                <?php } elseif (strpos($current_url, 'fake-so-du')!==false) 
                {?>
                Fake Bill Số Dư Doanh Nghiệp
                <?php } elseif (strpos($current_url, 'fake-bdsd')!==false) 
                {?>
                Fake Bill Biến Động Doanh Nghiệp
                <?php }
                ?>
            </span>
        </h3>
    </div>
    <div class="flex gap-2 sm:justify-end">
        <button type="button" target="bill-chuyen-khoan"
            class="nui-button-action <?=(strpos($current_url, 'fake-bill-doanh-nghiep')!==false) ? 'nui-button-primary' : 'nui-button-default';?> nui-button-rounded-lg bill-transfer">
            <?php if (strpos($current_url, 'fake-bill-doanh-nghiep')!==false): ?>
            <i class="ri-arrow-left-s-line me-1"></i>
            <?php endif;?>
            Bill chuyển khoản
        </button>
        <button type="button" target="bill-so-du"
            class="nui-button-action <?=(strpos($current_url, 'fake-so-du')!==false) ? 'nui-button-primary' : 'nui-button-default';?> nui-button-rounded-lg bill-transfer">
            <?php if (strpos($current_url, 'fake-so-du')!==false): ?>
            <i class="ri-arrow-left-s-line me-1"></i>
            <?php endif;?>
            Bill số dư
        </button>
        <button type="button" target="bill-bien-dong"
            class="nui-button-action <?=(strpos($current_url, 'fake-bdsd')!==false) ? 'nui-button-primary' : 'nui-button-default';?> nui-button-rounded-lg bill-transfer">
            <?php if (strpos($current_url, 'fake-bdsd')!==false): ?>
            <i class="ri-arrow-left-s-line me-1"></i>
            <?php endif;?>
            Bill biến động
        </button>
    </div>
</div>
<!-- / Bill Chuyển Khoản / -->
<div class="grid lg:grid-cols-5 md:grid-cols-1 gap-6 mt-6 select-none mb-6 <?php if (strpos($current_url, 'fake-bill-doanh-nghiep')===false): ?>hidden<?php endif;?>"
    id="bill-chuyen-khoan">
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill/techdn">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/techcombank.png" alt="Logo Techcombank" class="nui-avatar-img">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>Techcombank</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +3195;?> bill</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill/bidvdn">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/bidv.png" alt="Logo BIDV" class="nui-avatar-img">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>BIDV</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +4247;?> bill</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill/vp-bank-dn">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/vpbank-neo.png" alt="Logo PVBANK" class="nui-avatar-img">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>VP Bank</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +2159;?> bill</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
</div>
<!-- / Bill Số Dư / -->
<div class="grid lg:grid-cols-5 md:grid-cols-1 gap-6 mt-6 select-none mb-6 <?php if (strpos($current_url, 'fake-so-du')===false): ?>hidden<?php endif;?>"
    id="bill-so-du">
    <div class="nui-placeholder-page-content">
        <p class="nui-placeholder-page-subtitle <?=isMobile() ? '' : 'text-nowrap'?> text-red-500">OkBill.Org - Hiện Chưa Cập Nhật Fake Số Dư Doanh Nghiệp!</p>
    </div>
</div>
<!-- / Bill Biến Động / -->
<div class="grid lg:grid-cols-5 md:grid-cols-1 gap-6 mt-6 select-none mb-6 <?php if (strpos($current_url, 'fake-bdsd')===false): ?>hidden<?php endif;?>"
    id="bill-bien-dong">
    <div class="nui-placeholder-page-content">
        <p class="nui-placeholder-page-subtitle <?=isMobile() ? '' : 'text-nowrap'?> text-red-500">OkBill.Org - Hiện Chưa Cập Nhật Fake Biến Động Số Dư Doanh Nghiệp!</p>
    </div>
</div>
</div>