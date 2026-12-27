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


.page-header {
  text-align: center;
  margin: 2rem 0;
}

@keyframes glowText {
  0%   { text-shadow: 0 0 5px var(--primary), 0 0 10px var(--primary); }
  50%  { text-shadow: 0 0 20px var(--primary), 0 0 40px var(--secondary); }
  100% { text-shadow: 0 0 5px var(--primary), 0 0 10px var(--primary); }
}

.page-title {
  font-size: 2.2rem;
  font-weight: 800;
  color: white;
  margin-bottom: 0.5rem;
  position: relative;
  display: inline-block;
  text-transform: uppercase; 
  animation: glowText 2s infinite ease-in-out;
}

.page-title::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 4px;
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  border-radius: 2px;
}

.page-subtitle {
  color: var(--gray);
  font-size: 1.1rem;
  max-width: 600px;
  margin: 0 auto;
}

.page-title::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 4px;
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  border-radius: 2px;
}
    </style>
</head>
<div class="page-header">
    <h1 class="page-title"><?=$TD->Setting('name-site')?></h1>
    <p class="page-subtitle">Hệ Thống Fake CCCD, CMND</p>
</div>
<div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
</div>
<!-- / FAKE CCCD BY THANHPHUCVN & THANHPHUCDEV / -->
<div class="grid lg:grid-cols-5 md:grid-cols-1 gap-6 mt-6 select-none mb-6" id="bill-chuyen-khoan">
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-cccd-loai-1">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="../public/src/ntp/img/dash/CCCD.png" alt="Logo CCCD" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>CCCD (Loại 1)</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +3195;?></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-cccd-loai-2">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="../public/src/ntp/img/dash/CCCD.png" alt="Logo CCCD" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>CCCD (Loại 2)</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +4247;?></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-cccd-new">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="../public/src/ntp/img/dash/CCCD.png" alt="Logo CCCD" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>CCCD (New)</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +2159;?></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-cccd-tp1">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="../public/src/ntp/img/dash/CCCD.png" alt="Logo CCCD" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>CCCD Loại 1 (Cầm Tay)</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +5139;?></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-cccd-tp-new">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="../public/src/ntp/img/dash/CCCD.png" alt="Logo CCCD" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>CCCD Loại 2 (Cầm Tay)</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +3792;?></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-cccd-vneid">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="../public/src/ntp/img/dash/CCCD.png" alt="Logo CCCD" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>CCCD (VNeID)</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +2078;?></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/tao-qr/cccd">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="../public/src/ntp/img/dash/CCCD.png" alt="Logo CCCD" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>Tạo Qr CCCD</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank','type' => 'Chuyển Khoản']) +2078;?></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
</div>
</div>