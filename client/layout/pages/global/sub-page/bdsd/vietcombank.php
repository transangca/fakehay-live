<?php $options_header = ['title' => 'Tạo Bill Fake Biến Động Số Dư Vietcombank'];?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/head.php'); ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/nav.php'); ?>
<main>
    <div class="container">
        <div class="flex flex-col md:flex-row gap-4 pb-5">
            <div class="w-full md:w-3/4">
                <form class="hk-bdsd-vietcombank hk-refresh-form space-y-6">
                    <fieldset class="relative">
                        <div
                            class="grid grid-cols-1 sm:grid-cols-1 gap-3 nui-card nui-card-rounded-lg nui-card-default relative p-5 md:mx-0 shadow-lg border-none">
                            <legend class="mb-6-none flex flex-col md:flex-row justify-between items-start">
                                <div class="text-left">
                                    <p class="nui-heading nui-heading-md nui-weight-bold nui-lead-none">
                                        <i class="ri-bank-fill me-1"></i> Tạo Bill Biến Động Vietcombank
                                    </p>
                                    <span
                                        class="nui-text nui-content-xs nui-weight-normal nui-lead-normal text-muted-400">
                                        Hãy nhập đầy đủ thông tin để tạo bill
                                    </span>
                                </div>
                            </legend>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="ctk-chuyen">Chủ Tài Khoản</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="ctk-chuyen"
                                                placeholder="Ví dụ: OKBILL"
                                                value="OKBILL" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="20" for="stk">Số Tài Khoản</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="stk"
                                                placeholder="Ví dụ: 10<?=WsRandomString::Number(9)?>"
                                                value="10239821021" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="5" for="thoigianchuyen">Thời
                                        Gian
                                        Trên
                                        ĐT </label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="thoigiantrendt"
                                            value="<?=date('H:i')?>" placeholder="Ví dụ: 00:00" required>
                                        <div class="nui-input-icon">
                                            <i class="ri-time-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="border-muted-200 dark:border-muted-700 my-3 h-px w-full border-t"></div>
                            <p class="nui-heading nui-heading-md nui-weight-bold nui-lead-none" style="color: #9164f6">
                                Biến Động Số Dư 1
                            </p>
                            <div class="col-span-1">
                                <div class="nui-select-wrapper nui-select-default nui-select-md nui-select-rounded-md">
                                    <label class="nui-select-label" for="phuongthuc">Hình Thức Biến Động</label>
                                    <div class="nui-select-outer">
                                        <select class="nui-select" name="phuongthuc" id="phuongthuc-bdsd-vietcombank1">
                                        <option value="chuyentien">Chuyển Tiền (Trừ Tiền)</option>
                                    <option value="nhantien">Nhận Tiền</option>
                                        </select>
                                        <div class="nui-select-chevron nui-chevron">
                                            <svg aria-hidden="true" viewBox="0 0 24 24"
                                                class="nui-select-chevron-inner">
                                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="time">Ngày
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="time"
                                            value="Hôm nay • <?=date('H:i');?>" placeholder="Ví dụ: Hôm nay • <?=date('H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="sotiengd" data-limit-text="30">Số Tiền Giao Dịch</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="sotiengd"
                                                placeholder="Ví dụ: 20,000,000" value="20,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="soduchinh" data-limit-text="30">Số Dư Chính</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="soduchinh"
                                                placeholder="Ví dụ: 50,000,000" value="50,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="ctk-nhan">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="40" for="ctk-nhan">Chủ Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="ctk-nhan"
                                            value="NGUYEN VAN B" placeholder="Ví dụ: NGUYEN VAN B"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="stk-nhan">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="30" for="stk-nhan">Số Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="stk-nhan"
                                            value="10<?=WsRandomString::Number(9)?>" placeholder="Ví dụ: 10<?=WsRandomString::Number(9)?>"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="thoigianchuyen">Thời
                                        Gian
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="thoigianchuyen"
                                            value="<?=date('d/m/y H:i');?>" placeholder="Ví dụ: <?=date('d/m/y H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="magiaodich">Mã Giao
                                        Dịch</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="magiaodich"
                                                placeholder="Ví dụ: <?=WsRandomString::Number(6)?>"
                                                value="<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <label class="nui-label text-[0.825rem]" for="noidungchuyen" data-limit-text="50">Nội
                                    Dung Chuyển</label>
                                <div
                                    class="nui-textarea-wrapper nui-textarea-default nui-textarea-md nui-textarea-rounded-sm nui-textarea-not-resize">
                                    <div class="nui-textarea-outer">
                                        <textarea class="nui-textarea" name="noidungchuyen" rows="3"
                                            placeholder="Ví dụ: thanh toan tien fake bdsd okbill 1"
                                            required>thanh toan tien fake bdsd okbill 1</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- ==== BDSD 2 ==== -->
                            <div class="border-muted-200 dark:border-muted-700 my-3 h-px w-full border-t"></div>
                            <p class="nui-heading nui-heading-md nui-weight-bold nui-lead-none" style="color: #9164f6">
                                Biến Động Số Dư 2
                            </p>
                            <div class="col-span-1">
                                <div class="nui-select-wrapper nui-select-default nui-select-md nui-select-rounded-md">
                                    <label class="nui-select-label" for="phuongthuc2">Hình Thức Biến Động</label>
                                    <div class="nui-select-outer">
                                        <select class="nui-select" name="phuongthuc2" id="phuongthuc-bdsd-vietcombank2">
                                        <option value="chuyentien2">Chuyển Tiền (Trừ Tiền)</option>
                                    <option value="nhantien2">Nhận Tiền</option>
                                        </select>
                                        <div class="nui-select-chevron nui-chevron">
                                            <svg aria-hidden="true" viewBox="0 0 24 24"
                                                class="nui-select-chevron-inner">
                                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="time2">Ngày
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="time2"
                                            value="Hôm nay • <?=date('H:i');?>" placeholder="Ví dụ: Hôm nay • <?=date('H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="sotiengd2" data-limit-text="30">Số Tiền Giao Dịch</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="sotiengd2"
                                                placeholder="Ví dụ: 20,000,000" value="20,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="soduchinh2" data-limit-text="30">Số Dư Chính</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="soduchinh2"
                                                placeholder="Ví dụ: 50,000,000" value="50,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="ctk-nhan2">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="40" for="ctk-nhan2">Chủ Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="ctk-nhan2"
                                            value="NGUYEN VAN B" placeholder="Ví dụ: NGUYEN VAN B"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="stk-nhan2">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="30" for="stk-nhan2">Số Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="stk-nhan2"
                                            value="10<?=WsRandomString::Number(9)?>" placeholder="Ví dụ: 10<?=WsRandomString::Number(9)?>"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="thoigianchuyen2">Thời
                                        Gian
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="thoigianchuyen2"
                                            value="<?=date('d/m/y H:i');?>" placeholder="Ví dụ: <?=date('d/m/y H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="magiaodich2">Mã Giao
                                        Dịch</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="magiaodich2"
                                                placeholder="Ví dụ: <?=WsRandomString::Number(6)?>"
                                                value="<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <label class="nui-label text-[0.825rem]" for="noidungchuyen2" data-limit-text="50">Nội
                                    Dung Chuyển</label>
                                <div
                                    class="nui-textarea-wrapper nui-textarea-default nui-textarea-md nui-textarea-rounded-sm nui-textarea-not-resize">
                                    <div class="nui-textarea-outer">
                                        <textarea class="nui-textarea" name="noidungchuyen2" rows="3"
                                            placeholder="Ví dụ: thanh toan tien fake bdsd okbill 2"
                                            required>thanh toan tien fake bdsd okbill 2</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- ==== BDSD 3 ==== -->
                            <div class="border-muted-200 dark:border-muted-700 my-3 h-px w-full border-t"></div>
                            <p class="nui-heading nui-heading-md nui-weight-bold nui-lead-none" style="color: #9164f6">
                                Biến Động Số Dư 3
                            </p>
                            <div class="col-span-1">
                                <div class="nui-select-wrapper nui-select-default nui-select-md nui-select-rounded-md">
                                    <label class="nui-select-label" for="phuongthuc3">Hình Thức Biến Động</label>
                                    <div class="nui-select-outer">
                                        <select class="nui-select" name="phuongthuc3" id="phuongthuc-bdsd-vietcombank3">
                                        <option value="chuyentien3">Chuyển Tiền (Trừ Tiền)</option>
                                    <option value="nhantien3">Nhận Tiền</option>
                                        </select>
                                        <div class="nui-select-chevron nui-chevron">
                                            <svg aria-hidden="true" viewBox="0 0 24 24"
                                                class="nui-select-chevron-inner">
                                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="time3">Ngày
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="time3"
                                            value="Hôm nay • <?=date('H:i');?>" placeholder="Ví dụ: Hôm nay • <?=date('H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="sotiengd3" data-limit-text="30">Số Tiền Giao Dịch</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="sotiengd3"
                                                placeholder="Ví dụ: 20,000,000" value="20,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="soduchinh3" data-limit-text="30">Số Dư Chính</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="soduchinh3"
                                                placeholder="Ví dụ: 50,000,000" value="50,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="ctk-nhan3">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="40" for="ctk-nhan3">Chủ Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="ctk-nhan3"
                                            value="NGUYEN VAN B" placeholder="Ví dụ: NGUYEN VAN B"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="stk-nhan3">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="30" for="stk-nhan3">Số Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="stk-nhan3"
                                            value="10<?=WsRandomString::Number(9)?>" placeholder="Ví dụ: 10<?=WsRandomString::Number(9)?>"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="thoigianchuyen3">Thời
                                        Gian
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="thoigianchuyen3"
                                            value="<?=date('d/m/y H:i');?>" placeholder="Ví dụ: <?=date('d/m/y H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="magiaodich3">Mã Giao
                                        Dịch</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="magiaodich3"
                                                placeholder="Ví dụ: <?=WsRandomString::Number(6)?>"
                                                value="<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <label class="nui-label text-[0.825rem]" for="noidungchuyen3" data-limit-text="50">Nội
                                    Dung Chuyển</label>
                                <div
                                    class="nui-textarea-wrapper nui-textarea-default nui-textarea-md nui-textarea-rounded-sm nui-textarea-not-resize">
                                    <div class="nui-textarea-outer">
                                        <textarea class="nui-textarea" name="noidungchuyen3" rows="3"
                                            placeholder="Ví dụ: thanh toan tien fake bdsd okbill 3"
                                            required>thanh toan tien fake bdsd okbill 3</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- ==== BDSD 4 ==== -->
                            <div class="border-muted-200 dark:border-muted-700 my-3 h-px w-full border-t"></div>
                            <p class="nui-heading nui-heading-md nui-weight-bold nui-lead-none" style="color: #9164f6">
                                Biến Động Số Dư 4
                            </p>
                            <div class="col-span-1">
                                <div class="nui-select-wrapper nui-select-default nui-select-md nui-select-rounded-md">
                                    <label class="nui-select-label" for="phuongthuc4">Hình Thức Biến Động</label>
                                    <div class="nui-select-outer">
                                        <select class="nui-select" name="phuongthuc4" id="phuongthuc-bdsd-vietcombank4">
                                        <option value="chuyentien4">Chuyển Tiền (Trừ Tiền)</option>
                                    <option value="nhantien4">Nhận Tiền</option>
                                        </select>
                                        <div class="nui-select-chevron nui-chevron">
                                            <svg aria-hidden="true" viewBox="0 0 24 24"
                                                class="nui-select-chevron-inner">
                                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="time4">Ngày
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="time4"
                                            value="Hôm nay • <?=date('H:i');?>" placeholder="Ví dụ: Hôm nay • <?=date('H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="sotiengd4" data-limit-text="30">Số Tiền Giao Dịch</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="sotiengd4"
                                                placeholder="Ví dụ: 20,000,000" value="20,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="soduchinh4" data-limit-text="30">Số Dư Chính</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="soduchinh4"
                                                placeholder="Ví dụ: 50,000,000" value="50,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="ctk-nhan4">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="40" for="ctk-nhan4">Chủ Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="ctk-nhan4"
                                            value="NGUYEN VAN B" placeholder="Ví dụ: NGUYEN VAN B"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="stk-nhan4">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="30" for="stk-nhan4">Số Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="stk-nhan4"
                                            value="10<?=WsRandomString::Number(9)?>" placeholder="Ví dụ: 10<?=WsRandomString::Number(9)?>"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="thoigianchuyen4">Thời
                                        Gian
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="thoigianchuyen4"
                                            value="<?=date('d/m/y H:i');?>" placeholder="Ví dụ: <?=date('d/m/y H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="magiaodich4">Mã Giao
                                        Dịch</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="magiaodich4"
                                                placeholder="Ví dụ: <?=WsRandomString::Number(6)?>"
                                                value="<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <label class="nui-label text-[0.825rem]" for="noidungchuyen4" data-limit-text="50">Nội
                                    Dung Chuyển</label>
                                <div
                                    class="nui-textarea-wrapper nui-textarea-default nui-textarea-md nui-textarea-rounded-sm nui-textarea-not-resize">
                                    <div class="nui-textarea-outer">
                                        <textarea class="nui-textarea" name="noidungchuyen4" rows="3"
                                            placeholder="Ví dụ: thanh toan tien fake bdsd okbill 4"
                                            required>thanh toan tien fake bdsd okbill 4</textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- ==== BDSD 5 ==== -->
                            <div class="border-muted-200 dark:border-muted-700 my-3 h-px w-full border-t"></div>
                            <p class="nui-heading nui-heading-md nui-weight-bold nui-lead-none" style="color: #9164f6">
                                Biến Động Số Dư 5
                            </p>
                            <div class="col-span-1">
                                <div class="nui-select-wrapper nui-select-default nui-select-md nui-select-rounded-md">
                                    <label class="nui-select-label" for="phuongthuc5">Hình Thức Biến Động</label>
                                    <div class="nui-select-outer">
                                        <select class="nui-select" name="phuongthuc5" id="phuongthuc-bdsd-vietcombank5">
                                        <option value="chuyentien5">Chuyển Tiền (Trừ Tiền)</option>
                                    <option value="nhantien5">Nhận Tiền</option>
                                        </select>
                                        <div class="nui-select-chevron nui-chevron">
                                            <svg aria-hidden="true" viewBox="0 0 24 24"
                                                class="nui-select-chevron-inner">
                                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="time5">Ngày
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="time5"
                                            value="Hôm nay • <?=date('H:i');?>" placeholder="Ví dụ: Hôm nay • <?=date('H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="sotiengd5" data-limit-text="30">Số Tiền Giao Dịch</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="sotiengd5"
                                                placeholder="Ví dụ: 20,000,000" value="20,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="soduchinh5" data-limit-text="30">Số Dư Chính</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="soduchinh5"
                                                placeholder="Ví dụ: 50,000,000" value="50,000,000" required>
                                            <div class="nui-input-number-buttons">
                                                <button type="button" btn="destroy"><i
                                                        class="ri-close-line"></i></button>
                                                <button type="button" btn="minus"><i
                                                        class="ri-subtract-line"></i></button>
                                                <button type="button" btn="plus"><i class="ri-add-line"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="ctk-nhan5">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="40" for="ctk-nhan5">Chủ Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="ctk-nhan5"
                                            value="NGUYEN VAN B" placeholder="Ví dụ: NGUYEN VAN B"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="stk-nhan5">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="30" for="stk-nhan5">Số Tài Khoản Nhận</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="stk-nhan5"
                                            value="10<?=WsRandomString::Number(9)?>" placeholder="Ví dụ: 10<?=WsRandomString::Number(9)?>"
                                            required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="thoigianchuyen5">Thời
                                        Gian
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="thoigianchuyen5"
                                            value="<?=date('d/m/y H:i');?>" placeholder="Ví dụ: <?=date('d/m/y H:i');?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="magiaodich5">Mã Giao
                                        Dịch</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="magiaodich5"
                                                placeholder="Ví dụ: <?=WsRandomString::Number(6)?>"
                                                value="<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>.<?=WsRandomString::Number(6)?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <label class="nui-label text-[0.825rem]" for="noidungchuyen5" data-limit-text="50">Nội
                                    Dung Chuyển</label>
                                <div
                                    class="nui-textarea-wrapper nui-textarea-default nui-textarea-md nui-textarea-rounded-sm nui-textarea-not-resize">
                                    <div class="nui-textarea-outer">
                                        <textarea class="nui-textarea" name="noidungchuyen5" rows="3"
                                            placeholder="Ví dụ: thanh toan tien fake bdsd okbill 5"
                                            required>thanh toan tien fake bdsd okbill 5</textarea>
                                    </div>
                                </div>
                            </div>
                          <?php include($_SERVER['DOCUMENT_ROOT'].'/function/insert/button/vip.status.php');?>
                            <div class="col-span-1">
                                <?php include($_SERVER['DOCUMENT_ROOT'].'/function/insert/modal/bill-setting.php');?>
                            </div>
                            <?php include($_SERVER['DOCUMENT_ROOT'].'/function/insert/button/taobill.php');?>
                        </div>
                    </fieldset>
                </form>
            </div>
            <div class="w-full card-demo-bill hidden md:block">
                <div class="col-span-6 sm:col-span-3">
                    <div
                        class="router-link-active router-link-exact-active group relative flex w-full flex-col overflow-hidden rounded-2xl kq-bill">
                        <?=$Bill->Demo('https://i.postimg.cc/nzGTGX50/949b3a46-c58d-434e-ac71-316b0daa3acc.png');?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php'); ?>