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
                if (strpos($current_url, 'fake-bill-priority')!==false) 
                {?>
                Fake Bill Chuyển Khoản
                <?php } elseif (strpos($current_url, 'fake-so-du')!==false) 
                {?>
                Fake Bill Số Dư
                <?php } elseif (strpos($current_url, 'fake-bdsd')!==false) 
                {?>
                Fake Bill Biến Động
                <?php }
                ?>
            </span>
        </h3>
    </div>
    <div class="flex gap-2 sm:justify-end">
        <button type="button" target="bill-chuyen-khoan"
            class="nui-button-action <?=(strpos($current_url, 'fake-bill-priority')!==false) ? 'nui-button-primary' : 'nui-button-default';?> nui-button-rounded-lg bill-transfer">
            <?php if (strpos($current_url, 'fake-bill-priority')!==false): ?>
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
<div class="grid lg:grid-cols-5 md:grid-cols-1 gap-6 mt-6 select-none mb-6 <?php if (strpos($current_url, 'fake-bill-priority')===false): ?>hidden<?php endif;?>"
    id="bill-chuyen-khoan">
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/mb-bank-priority">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/mb-priority.png" alt="Logo Mbbank Priority" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                MB
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Priority</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'MB Bank Priority','type' => 'Chuyển Khoản'])+6353;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/mb-bank-priority-new">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/mb-priority.png" alt="Logo Mbbank Priority" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                MB New
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Priority</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'MB Bank Priority','type' => 'Chuyển Khoản']) +4357;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/mbbank-priority-donluu">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/mb-priority.png" alt="Logo Mbbank Priority" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                MB Đơn Lưu
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Priority</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'MB Bank Priority','type' => 'Chuyển Khoản']) +2851;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/mb-bank-private">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="https://i.postimg.cc/0jqpHBXf/6154334878859119016-removebg-preview.png" alt="Logo Mbbank Priority" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                MB
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Private</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'MB Bank Private','type' => 'Chuyển Khoản']) +5357;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/mbbank-private-donluu">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="https://i.postimg.cc/0jqpHBXf/6154334878859119016-removebg-preview.png" alt="Logo Mbbank Priority" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                MB Đơn Lưu
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Private</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'MB Bank Priority','type' => 'Chuyển Khoản']) +6357;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/seabank-premium">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/seapre.png" alt="Logo Seabank Premium" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                Seabank
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Premium</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'Seabank Premium','type' => 'Chuyển Khoản'])+7356;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/acb-privilege">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/acbpri.png" alt="Logo Acb Privilege" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                ACB
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Privilege</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'ACB Privilege','type' => 'Chuyển Khoản'])+2663;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/vietcombank-priority">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/vcbpri.png" alt="Logo VCB Priority" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                Vietcombank
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Priority</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'Vietcombank-Priority','type' => 'Chuyển Khoản'])+4258;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/vietcombank-galaxy">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/vcbglx.png" alt="Logo VCB Galaxy" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                Vietcombank
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Galaxy</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'VCB-Galaxy','type' => 'Chuyển Khoản'])+7235;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/bidv-premier">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/bidvpri.png" alt="Logo BIDV Premier" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                BIDV Premier
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Premier</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'BIDV-Premier','type' => 'Chuyển Khoản'])+5259;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/vietinbank-priority">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="https://i.postimg.cc/3xn2Sz9Y/c4941a67-a3a3-48c4-8ba8-16d4b5fca0ef-removebg-preview.png" alt="Logo Vietinbank Primium" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                Vietinbank
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Premium</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'Vietcombank-Galaxy-New','type' => 'Chuyển Khoản']) +3564;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/vietcombank-galaxy-new">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/vcbglx.png" alt="Logo VCB Galaxy" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                Vietcombank New
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Galaxy</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'Vietcombank-Galaxy-New','type' => 'Chuyển Khoản'])+5234;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div> 
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill-chuyen-khoan/vietcombank-priority-new">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/vcbpri.png" alt="Logo VCB Galaxy" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                Vietcombank New
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Priority</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'Vietcombank-Galaxy-New','type' => 'Chuyển Khoản'])+4275;?> bill
                        </p>
                    </div>
                </div>
            </a>
        </div>
    </div> 
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill/vietcombank-galaxy-congty">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/vcbglx.png" alt="Logo VCB Galaxy" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                Vietcombank Chuyển Khoản Công Ty
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Galaxy</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'VCB-Galaxy','type' => 'Chuyển Khoản'])+7235;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-bill/vietcombank-priority-congty">
                <div class="flex flex-col">
                    <div class="logo-ck-full nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/vcbpri.png" alt="Logo VCB Priority" class="">
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="flex items-baseline justify-center space-x-1">
                            <h4
                                class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                                Vietcombank Chuyển Khoản Công Ty
                            </h4>
                            <span class="text-sm relative -top-1 text-muted-500">&nbsp;|Priority</span>
                        </div>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo:
                            <?=$Bill->totalCreated(['namebill' => 'Vietcombank-Priority','type' => 'Chuyển Khoản'])+4258;?> bill
                        </p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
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
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-so-du/mb-bank-priority">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/mbbank.png" alt="Logo Mb Bank"
                                class="nui-avatar-img">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>MB Bank</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank Priority','type' => 'Số Dư'])+5584;?> bill</p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Công Thương</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-so-du/priority-mbpri">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/mbbank2.png" alt="Logo Mb Bank"
                                class="nui-avatar-img">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>MB Bank (Loại 1)</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank Priority Loại 1','type' => 'Số Dư'])+5358;?> bill</p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Công Thương</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-bank">
        <div class="card stat-card nui-card nui-card-rounded-lg nui-card-default p-6 shadow-lg border-none">
            <a href="javascript:;" data-target-href="/fake-so-du/priority-vcb">
                <div class="flex flex-col">
                    <div class="nui-avatar nui-avatar-md mx-auto mb-4">
                        <div class="nui-avatar-inner">
                            <img src="/<?=__IMG__?>/icon/bank/vietcombank.png" alt="Logo Vietcombank Priority" class="nui-avatar-img">
                        </div>
                    </div>
                    <div class="text-center">
                        <h4
                            class="nui-heading nui-heading-md nui-weight-bold nui-lead-tight text-muted-800 dark:text-muted-100">
                            <span>Vietcombank</span>
                        </h4>
                        <p class="text-muted-400 font-sans fs-14px mt-1">Đã tạo: <?=$Bill->totalCreated(['namebill' => 'MB Bank Loại 1','type' => 'Số Dư'])+3379;?> bill</p>
                        <!-- <p class="nui-paragraph nui-paragraph-xs nui-weight-normal nui-lead-normal p-1">
                            <span class="text-muted-400">Ngân hàng Quân Đội</span>
                        </p> -->
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
<!-- / Bill Biến Động / -->
<div class="grid lg:grid-cols-5 md:grid-cols-1 gap-6 mt-6 select-none mb-6 <?php if (strpos($current_url, 'fake-bdsd')===false): ?>hidden<?php endif;?>"
    id="bill-bien-dong">
    <div class="nui-placeholder-page-content">
        <p class="nui-placeholder-page-subtitle <?=isMobile() ? '' : 'text-nowrap'?> text-red-500">OkBill.Org - Hiện Chưa Cập Nhật Fake Biến Động Số Dư Bill Priority!</p>
    </div>
</div>
</div>