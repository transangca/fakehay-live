<?php
$options_header = ['title' => 'Giới Thiệu Kiếm Tiền Hoa Hồng'];
require($_SERVER['DOCUMENT_ROOT'].'/include/head.php');
require($_SERVER['DOCUMENT_ROOT'].'/include/nav.php');
?>
<main>
    <div class="w-full pb-24">
        <div class="border-muted-200 dark:border-muted-800 border-b py-6">
            <div class="flex flex-col items-center gap-3 text-center sm:flex-row sm:text-start">
                <div class="nui-icon-box nui-box-md nui-box-pastel nui-box-primary nui-mask nui-mask-blob">
                    <i class="ri-user-add-line fs-20px"></i>
                </div>
                <div>
                    <h2
                        class="nui-heading nui-heading-2xl nui-weight-medium nui-lead-normal text-muted-800 dark:text-white">
                        Chào, <a><?=$taikhoan?? 'Khách Hàng'?></a>!</h2>
                    <p
                        class="nui-paragraph nui-paragraph-sm nui-weight-normal nui-lead-normal text-muted-500 dark:text-muted-400">
                        Giới thiệu càng nhiều người đăng ký bạn càng giàu, tụi nó đăng ký, bạn ngồi rung đùi là có tiền
                        💸.</p>
                </div>
                <!-- <div class="sm:ms-auto">
                    <button class="nui-button nui-button-rounded nui-button-medium nui-button-solid nui-button-primary">
                        <span>Add Contact</span>
                    </button>
                </div> -->
            </div>
        </div>
        <div class="py-0">
            <div class="nui-card nui-card-rounded-sm nui-card-default-off shadow-lg p-4 thanhdieu-border-card popular">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="relative px-4 flex flex-col">
    <span class="font-medium tracking-widest text-xs uppercase text-muted-400 text-nowrap">
        Tổng Người Đã Mời
    </span>
    <div class="flex items-center gap-3 mt-1">
        <div class="size-10 shrink-0 rounded-full bg-emerald-500/20 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-500">
            <i class="ri-user-follow-line fs-20px"></i>
        </div>
        <div>
            <div class="text-lg font-semibold text-muted-800 dark:text-muted-100">0
</div>
            <div class="hidden sm:flex items-center">
                <i class="ri-checkbox-circle-fill text-emerald-500 me-1"></i>
                <span class="text-xs text-muted-400">Tổng người bạn đã giới thiệu</span>
            </div>
        </div>
    </div>
</div>
                    <div class="relative px-4 flex flex-col md:border-s border-muted-200 dark:border-muted-700">
                        <span class="font-medium tracking-widest text-xs uppercase text-muted-400 text-nowrap">Hoa Hồng
                            Nhận
                            Được</span>
                        <div class="flex items-center gap-3 mt-1">
                            <div
                                class="size-10 shrink-0 rounded-full bg-emerald-500/20 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-500">
                                <i class="ri-money-dollar-circle-line fs-20px"></i>
                            </div>
                            <div>
                                <div class="text-lg font-semibold text-muted-800 dark:text-muted-100">
    0đ
</div>
<div class="hidden sm:flex items-center">
    <i class="ri-checkbox-circle-fill text-emerald-500 me-1"></i>
    <span class="text-xs text-muted-400">Số dư hoa hồng còn khả dụng</span>
</div>

                            </div>
                        </div>
                    </div>
                    <div class="relative px-4 flex flex-col md:border-s border-muted-200 dark:border-muted-700">
                        <span class="font-medium tracking-widest text-xs uppercase text-muted-400 text-nowrap">Tỷ Lệ Hoa
                            Hồng</span>
                        <div class="flex items-center gap-3 mt-1">
                            <div
                                class="size-10 shrink-0 rounded-full bg-emerald-500/20 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-500">
                                <i class="ri-line-chart-line fs-20px"></i>
                            </div>
                            <div>
                                <div
                                    class="text-lg font-semibold text-muted-800 dark:text-muted-100">
                                    10%</div>
                                <div class="hidden sm:flex items-center">
                                    <i class="ri-checkbox-circle-fill text-emerald-500 me-1"></i>
                                    <span class="text-xs text-muted-400">Phần trăm hoa hồng nhận được</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="relative px-4 flex flex-col md:border-s border-muted-200 dark:border-muted-700">
                        <span class="font-medium tracking-widest text-xs uppercase text-muted-400 text-nowrap">Tổng Tiền
                            Đã
                            Rút</span>
                        <div class="flex items-center gap-3 mt-1">
                            <div
                                class="size-10 shrink-0 rounded-full bg-emerald-500/20 dark:bg-emerald-500/10 flex items-center justify-center text-emerald-500">
                                <i class="ri-wallet-3-line fs-20px"></i>
                            </div>
                            <div>
                                <div
                                    class="text-lg font-semibold text-muted-800 dark:text-muted-100">
                                    <?= number_format($user['ref_rut'] ?? 0, 0, '', ',') ?>đ
                                </div>
                                <div class="hidden sm:flex items-center">
                                    <i class="ri-checkbox-circle-fill text-emerald-500 me-1"></i>
                                    <span class="text-xs text-muted-400">Tổng số tiền đã rút từ hoa hồng</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Referral Link Section -->
        <div class="py-6">
            <div
                class="bg-primary-800 relative flex flex-col justify-between gap-y-6 overflow-hidden rounded-2xl p-8 sm:flex-row mb-5">
                <div class="absolute -bottom-10 -start-10 size-48 rounded-full bg-white/10"></div>
                <div class="absolute -end-24 -top-10 hidden size-80 rounded-full bg-white/10 sm:block"></div>
                <div class="relative z-20">
    <h5 class="font-heading text-sm leading-none font-medium tracking-normal mb-1 text-white">
        Liên Kết Giới Thiệu Của Bạn
    </h5>
    <p class="font-sans text-base leading-normal font-semibold tracking-normal mb-2 text-white">
        Hãy chia sẻ liên kết và kiếm tiền ngay!
    </p>

    <div class="mt-4 flex flex-row gap-3 items-center">

        <?php if (isset($user['user_id'])): ?>
    <?php
        // Lấy domain hiện tại
        $current_domain = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'];
        $ref_link = $current_domain . "/ref/" . urlencode($user['user_id']);
    ?>
    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-lg flex-1 w-full">
        <div class="nui-input-outer">
            <input type="text" class="nui-input bg-white/20 text-white border-white/30"
                   value="<?= htmlspecialchars($ref_link) ?>" readonly>
        </div>
    </div>
    <a data-ws-copy="<?= $taikhoan ?? 'Khách Hàng' ?> đang mời bạn đăng ký tài khoản <?=$TD->Setting('name-site')?>!
Link giới thiệu: <?= $ref_link ?>"
       class="w-8 h-8 flex items-center justify-center rounded-md border border-muted-100 dark:border-muted-800 dark:bg-muted-800 text-muted-500 dark:text-muted-100 dark:hover:bg-muted-700 active:bg-muted-100 dark:active:bg-muted-600 transition-all duration-300"
       title="Sao chép link giới thiệu">
        <i class="ri-file-copy-line text-sm"></i>
    </a>
<?php else: ?>
    <p class="text-white italic">Đăng nhập để lấy liên kết giới thiệu.</p>
<?php endif; ?>


    </div>
</div>
                0
            <div class="relative z-20 sm:text-end">
                <h5 class="font-heading text-sm leading-none font-medium tracking-normal mb-1 text-white">Tiến độ rút tiền</h5>
            <p class="font-sans text-lg leading-normal font-bold tracking-normal mb-2 text-white">
                <span class="text-warning-600">0đ</span> 
                <span class="text-primary-300">/</span> 
                <span class="text-success-400">20,000đ</span>
            </p>
                    
                    <button disabled
                    class="nui-button nui-button-md nui-button-rounded-md text-nowrap nui-button-solid nui-button-lavender nui-button-primary w-full sm:w-36">
                    Chưa Đủ Chỉ Tiêu
            </button>
                </div>
            </div>
        </div>
        <div class="py-0">
            <div
                class="nui-card nui-card-rounded-sm nui-card-default shadow-lg border-none bg-gradient-to-br from-primary-50/50 to-white dark:from-muted-800 dark:to-muted-900">
                <div class="p-5">
                    <div class="flex items-center justify-between mb-6">
                        <h3
                            class="nui-heading nui-heading-xl nui-weight-medium nui-lead-normal text-muted-800 dark:text-white flex items-center">
                            <i class="ri-guide-line me-3 text-primary-500"></i>
                            Hướng Dẫn Kiếm Tiền
                        </h3>
                        <div class="hidden sm:block">
                            <span
                                class="px-3 py-1 rounded-full bg-primary-500/10 text-primary-500 text-xs font-medium">Dễ
                                dàng kiếm tiền</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div
                            class="relative flex p-4 rounded-xl bg-white dark:bg-muted-800 shadow-sm border border-muted-200 dark:border-muted-700 overflow-hidden">
                            <div class="absolute top-0 start-0 h-full w-1 bg-primary-500"></div>
                            <div
                                class="size-12 shrink-0 rounded-full bg-primary-500/20 dark:bg-primary-500/10 flex items-center justify-center text-primary-500 me-4">
                                <span class="text-lg font-bold">1</span>
                            </div>
                            <div class="mb-2 ms-4">
                                <h4 class="font-medium text-muted-800 dark:text-muted-100 text-base mb-1">Chia sẻ liên
                                    kết</h4>
                                <p class="text-muted-500 dark:text-muted-400 text-sm mb-2">Sao chép liên kết giới thiệu
                                    và chia sẻ với bạn bè</p>
                                <div class="flex items-center text-xs text-muted-400">
                                    <i class="ri-information-line me-1"></i>
                                    <span>Rải link đâu cũng được: Telegram, Zalo, tin nhắn gạ địt đều ok</span>
                                </div>
                            </div>
                        </div>
                        <div
                            class="relative flex p-4 rounded-xl bg-white dark:bg-muted-800 shadow-sm border border-muted-200 dark:border-muted-700 overflow-hidden">
                            <div class="absolute top-0 start-0 h-full w-1 bg-warning-500"></div>
                            <div
                                class="size-12 shrink-0 rounded-full bg-warning-500/20 dark:bg-warning-500/10 flex items-center justify-center text-warning-500 me-4">
                                <span class="text-lg font-bold">2</span>
                            </div>
                            <div class="mb-2 ms-4">
                                <h4 class="font-medium text-muted-800 dark:text-muted-100 text-base mb-1">Đăng ký & Nạp
                                    tiền</h4>
                                <p class="text-muted-500 dark:text-muted-400 text-sm mb-2">Bạn bè bạn đăng ký rồi móc ví
                                    nạp vào web là bạn có tiền liền tay</p>
                                <div class="flex items-center text-xs text-muted-400">
                                    <i class="ri-information-line me-1"></i>
                                    <span>Nhớ nhắc họ phải nạp tiền nhó, phải như vậy chúng ta cùng nhau có tiền</span>
                                </div>
                            </div>
                        </div>
                        <div
                            class="relative flex p-4 rounded-xl bg-white dark:bg-muted-800 shadow-sm border border-muted-200 dark:border-muted-700 overflow-hidden">
                            <div class="absolute top-0 start-0 h-full w-1 bg-success-500"></div>
                            <div
                                class="size-12 shrink-0 rounded-full bg-success-500/20 dark:bg-success-500/10 flex items-center justify-center text-success-500 me-4">
                                <span class="text-lg font-bold">3</span>
                            </div>
                            <div class="mb-2 ms-4">
                                <h4 class="font-medium text-muted-800 dark:text-muted-100 text-base mb-1">Nhận hoa hồng
                                </h4>
                                <p class="text-muted-500 dark:text-muted-400 text-sm mb-2">Nhận
                                    10% hoa hồng khi người dùng nạp tiền</p>
                                <div class="flex items-center text-xs text-muted-400">
                                    <i class="ri-information-line me-1"></i>
                                    <span>Hoa hồng được cộng trực tiếp vào tài khoản của bạn</span>
                                </div>
                            </div>
                        </div>
                        <div
                            class="relative flex p-4 rounded-xl bg-white dark:bg-muted-800 shadow-sm border border-muted-200 dark:border-muted-700 overflow-hidden">
                            <div class="absolute top-0 start-0 h-full w-1 bg-info-500"></div>
                            <div
                                class="size-12 shrink-0 rounded-full bg-info-500/20 dark:bg-info-500/10 flex items-center justify-center text-info-500 me-4">
                                <span class="text-lg font-bold">4</span>
                            </div>
                            <div class="mb-2 ms-4">
                                <h4 class="font-medium text-muted-800 dark:text-muted-100 text-base mb-1">Rút tiền</h4>
                                <p class="text-muted-500 dark:text-muted-400 text-sm mb-2">Khi đạt đến mức tối thiểu
                                    20,000đ, bạn có thể yêu cầu rút tiền</p>
                                <div class="flex items-center text-xs text-muted-400">
                                    <i class="ri-information-line me-1"></i>
                                    <span>Tiền được chuyển qua tài khoản ngân hàng</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--
        <hr class="separator mt-5">
        <h3
            class="nui-heading nui-heading-xl nui-weight-medium nui-lead-normal text-warning-500 flex items-center mt-4">
            🤑 Lịch Sử Rút Tiền
        </h3>
        <div class="flex items-center justify-between py-6">
            <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-lg nui-has-icon">
                <div class="nui-input-outer">
                    <input type="search" class="nui-input" id="search" placeholder="Có không giữ mất thì tìm...">
                    <div class="nui-input-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            aria-hidden="true" role="img" class="icon nui-input-icon-inner" width="1em" height="1em"
                            viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21l-4.3-4.3"></path>
                            </g>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2 hidden md:block">
                <span class="text-muted-400 font-sans text-sm total-records">0-0</span>
            </div>
        </div>
        <div class="mt-2 overflow-x-auto ThanhDieu_dataTables_wrapper" id="ThanhDieu_DataTables_Table">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <th class="text-muted-400 dark:text-muted-300 px-4 pb-3 text-start font-sans text-xs font-semibold">
                        <span>STT</span>
                    </th>
                    <th class="text-muted-400 dark:text-muted-300 px-4 pb-3 text-start font-sans text-xs font-semibold">
                        <span>Số Tài Khoản</span>
                    </th>
                    <th class="text-muted-400 dark:text-muted-300 px-4 pb-3 text-start font-sans text-xs font-semibold">
                        <span>Ngân Hàng</span>
                    </th>
                    <th class="text-muted-400 dark:text-muted-300 px-4 pb-3 text-start font-sans text-xs font-semibold">
                        <span>Số Tiền Rút</span>
                    </th>
                    <th
                        class="text-muted-400 dark:text-muted-300 px-4 pb-3 text-start font-sans text-xs font-semibold md:w-1/5">
                        <span>Ghi Chú</span>
                    </th>
                    <th class="text-muted-400 dark:text-muted-300 px-4 pb-3 text-start font-sans text-xs font-semibold">
                        <span>Thời Gian</span>
                    </th>
                    <th class="text-muted-400 dark:text-muted-300 px-4 pb-3 text-start font-sans text-xs font-semibold">
                        <span>Trạng Thái</span>
                    </th>
                </thead>
                <tbody class="rl-history-withdraw">
                    <tr class="odd">
                        <td colspan="6" class="dataTables_empty text-muted-400 fs-13px text-center p-1">Không có lịch sử...</td>
                    </tr>
                </tbody>
            </table>
            <hr class="separator">
        </div>  -->
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php'); ?>