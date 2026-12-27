<?php $options_header = ['title' => 'Tạo Bill Fake TIMO Bank Chuyển Khoản']; ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/head.php'); ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/nav.php'); ?>
<main>
    <div class="container">
        <div class="flex flex-col md:flex-row gap-4 pb-5">
            <div class="w-full md:w-3/4">
                <form class="hk-timo hk-refresh-form space-y-6">
                    <fieldset class="relative">
                        <div
                            class="grid grid-cols-1 sm:grid-cols-1 gap-3 nui-card nui-card-rounded-lg nui-card-default relative p-5 md:mx-0 shadow-lg border-none">
                            <legend class="mb-6-none">
                                <p class="nui-heading nui-heading-md nui-weight-bold nui-lead-none" tag="h3"><i
                                        class="ri-bank-fill me-1"></i> Tạo Bill TIMO Bank</p>
                                <span
                                    class="nui-text nui-content-xs nui-weight-normal nui-lead-normal text-muted-400">Hãy
                                    nhập đầy đủ thông tin để tạo bill</span>
                            </legend>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="30" for="tennguoigui">Tên Người
                                        Gửi</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input textarea" name="tennguoigui"
                                                placeholder="Nguyen Van A" value="Nguyen Van A" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <div
                                        class="nui-input-number-wrapper nui-input-number-default nui-input-number-md nui-input-number-rounded-sm grow">
                                        <label class="nui-input-label" for="sotienchuyen" data-limit-text="20">Số Tiền
                                            Chuyển</label>
                                        <div class="nui-input-number-outer">
                                            <input type="text" class="nui-input-number td-format-money"
                                                data-td-msg="Số tiền chuyển phải là một con số!" name="sotienchuyen"
                                                placeholder="Ví dụ: 100,000,000" value="100,000,000" required>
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
                                    <label class="nui-input-label" data-limit-text="17" for="stkgui">Số Tài Khoản Người
                                        Gửi</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="stkgui"
                                                placeholder="Ví dụ: 902<?=WsRandomString::Number(10)?>"
                                                value="9021030811365" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="45" for="tennguoinhan">Tên Người
                                        Nhận</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input td-format-text" name="tennguoinhan"
                                                placeholder="NGUYEN VAN B" value="NGUYEN VAN B" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1" id="nganhangnhan">
                                <div
                                    class="nui-select-wrapper nui-select-default nui-select-md nui-select-rounded-md nui-has-icon">
                                    <label class="nui-select-label" for="nganhangnhan">Ngân Hàng Nhận</label>
                                    <div class="nui-select-outer">
                                        <select name="nganhangnhan" class="nui-select">
                                            <option value="ACB - Ngan hang A Chau">ACB</option>
                                            <option
                                                value="Agribank - Ngan hang Nong nghiep va Phat trien Nong thon Viet Nam">
                                                Agribank</option>
                                            <option value="BIDV - Ngan hang Dau tu va Phat trien Viet Nam">BIDV</option>
                                            <option value="VietinBank - Ngan hang Cong Thuong Viet Nam">VietinBank
                                            </option>
                                            <option value="Vietcombank - Ngan hang Ngoai Thuong Viet Nam">Vietcombank
                                            </option>
                                            <option value="Techcombank - Ngan hang Ky Thuong Viet Nam">Techcombank
                                            </option>
                                            <option value="MB - Ngan hang Quan Doi">MB</option>
                                            <option value="TPBank - Ngan hang Tien Phong">TPBank</option>
                                            <option value="VPBank - Ngan hang Viet Nam Thinh Vuong">VPBank</option>
                                            <option value="Sacombank - Ngan hang Sai Gon Thuong Tin">Sacombank</option>
                                            <option value="HDBank - Ngan hang Phat trien TPHCM">HDBank</option>
                                            <option value="VIB - Ngan hang Quoc Te Viet Nam">VIB</option>
                                            <option value="SHB - Ngan hang Sai Gon - Ha Noi">SHB</option>
                                            <option value="OCB - Ngan hang Phuong Dong">OCB</option>
                                            <option value="SCB - Ngan hang Sai Gon">SCB</option>
                                            <option value="ABBANK - Ngan hang An Binh">ABBANK</option>
                                            <option value="BaovietBank - Ngan hang Bao Viet">BaovietBank</option>
                                            <option value="SeABank - Ngan hang Dong Nam A">SeABank</option>
                                            <option value="KienlongBank - Ngan hang Kien Long">KienlongBank</option>
                                            <option value="VietBank - Ngan hang Viet Nam Thuong Tin">VietBank</option>
                                            <option value="Eximbank - Ngan hang Xuat nhap khau Viet Nam">Eximbank
                                            </option>
                                            <option value="LPBank - Ngan hang Buu dien Lien Viet">LPBank</option>
                                            <option value="Nam A Bank - Ngan hang Nam A">Nam A Bank</option>
                                            <option value="VietCapitalBank - Ngan hang Ban Viet">VietCapitalBank
                                            </option>
                                            <option value="NCB - Ngan hang Quoc Dan">NCB</option>
                                            <option value="PVcomBank - Ngan hang Dai Chung Viet Nam">PVcomBank</option>
                                            <option value="Standard Chartered - Ngan hang Standard Chartered">Standard
                                                Chartered</option>
                                            <option value="HSBC - Ngan hang HSBC Viet Nam">HSBC</option>
                                            <option value="Shinhan Bank - Ngan hang Shinhan Viet Nam">Shinhan Bank
                                            </option>
                                            <option value="UOB - Ngan hang UOB Viet Nam">UOB</option>
                                            <option value="Woori Bank - Ngan hang Woori Viet Nam">Woori Bank</option>
                                            <option value="IBK - Ngan hang Cong nghiep Han Quoc">IBK</option>
                                            <option value="KEB Hana - Ngan hang KEB Hana Viet Nam">KEB Hana</option>
                                            <option value="OceanBank - Ngan hang Dai Duong">OceanBank</option>
                                            <option value="CIMB - Ngan hang CIMB Viet Nam">CIMB</option>
                                            <option value="OCBC - Ngan hang OCBC Viet Nam">OCBC</option>
                                            <option value="StandardChartered - Ngan hang Standard Chartered Viet Nam">
                                                Standard Charterd</option>
                                            <option value="BoA - Bank of America Viet Nam">BoA</option>
                                            <option value="Santander - Ngan hang Santander Viet Nam">Santander</option>
                                            <option value="BNP Paribas - Ngan hang BNP Paribas Viet Nam">BNP Paribas
                                            </option>
                                            <option value="MBBank - Ngân hàng Quân đội (tên đầy đủ)">MBBank</option>
                                            <option value="TPBank - Ngân hàng Tiên Phong (tên đầy đủ)">TPBank</option>
                                            <option value="OCB - Ngân hàng Phương Đông (tên đầy đủ)">OCB</option>
                                            <option value="LienVietPostBank - Ngân hàng Bưu điện Liên Việt">
                                                LienVietPostBank</option>
                                            <option value="VRB - Ngân hàng Bảo Việt">VRB</option>
                                            <option value="SC - Standard Chartered">SC</option>
                                            <option value="CitiBank - Ngan hang CitiBank Viet Nam">CitiBank</option>
                                            <option value="JPMorgan - Ngan hang JPMorgan Viet Nam">JPMorgan</option>
                                            <option value="GoldmanSachs - Ngan hang Goldman Sachs Viet Nam">GoldmanSachs
                                            </option>
                                            <option value="MorganStanley - Ngan hang Morgan Stanley Viet Nam">
                                                MorganStanley</option>
                                            <option value="DeutscheBank - Ngan hang Deutsche Bank Viet Nam">DeutscheBank
                                            </option>
                                            <option value="HSBC - Ngan hang HSBC Viet Nam">HSBC</option>


                                        </select>


                                        <div class="nui-select-icon">
                                            <i class="ri-bank-fill"></i>
                                        </div>
                                        <div class="nui-select-chevron nui-chevron">
                                            <svg aria-hidden="true" viewBox="0 0 24 24"
                                                class="nui-select-chevron-inner">
                                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="17" for="stknhan">Số Tài Khoản Người
                                        Nhận</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="stknhan"
                                                placeholder="Ví dụ: 10<?=WsRandomString::Number(9)?>" value="18666761"
                                                required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="7" for="magiaodich">Mã Giao
                                        Dịch</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="magiaodich"
                                            value="<?=WsRandomString::Number(6)?>"
                                            placeholder="Ví dụ: <?=WsRandomString::Number(6)?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="25" for="thoigianchuyen">Thời Gian
                                        Chuyển</label>
                                    <div class="nui-input-outer">
                                        <input type="text" class="nui-input" name="thoigianchuyen"
                                            value="<?=date('d/m/Y H:i')?>" placeholder="Ví dụ: <?=date('d/m/Y H:i')?>"
                                            required>
                                        <div class="nui-input-icon">
                                            <i class="ri-calendar-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div
                                    class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm nui-has-icon">
                                    <label class="nui-input-label" data-limit-text="5" for="thoigianchuyen">Thời Gian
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
                            <div class="col-span-1">
                                <label class="nui-label text-[0.825rem]" for="noidungchuyen" data-limit-text="37">Nội
                                    Dung Chuyển</label>
                                <div
                                    class="nui-textarea-wrapper nui-textarea-default nui-textarea-md nui-textarea-rounded-sm nui-textarea-not-resize">
                                    <div class="nui-textarea-outer">
                                        <textarea class="nui-textarea" name="noidungchuyen" rows="3"
                                            placeholder="Ví dụ: NGUYEN VAN A chuyen tien"
                                            required>NGUYEN VAN A chuyen tien</textarea>
                                    </div>
                                </div>
                            </div>
                            <?php include($_SERVER['DOCUMENT_ROOT'].'/function/insert/button/vip.status.php');?>
                            <div class="col-span-1">
                                <?php include_once($_SERVER['DOCUMENT_ROOT'].'/function/insert/modal/bill-setting.php');?>
                            </div>
                            <?php include_once($_SERVER['DOCUMENT_ROOT'].'/function/insert/button/taobill.php');?>
                        </div>
                    </fieldset>
                </form>
            </div>
            <div class="w-full card-demo-bill hidden md:block">
                <div class="col-span-6 sm:col-span-3">
                    <div
                        class="router-link-active router-link-exact-active group relative flex w-full flex-col overflow-hidden rounded-2xl kq-bill">
                        <?=$Bill->Demo('https://files.catbox.moe/lcykao.png');?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php'); ?>