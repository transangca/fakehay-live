<?php
$options_header = [
    'title' => 'Tạo Cáo Phó',
    'description' => 'Tạo cáo phó online nhanh chóng, dễ dàng, không cần Photoshop.'
];
?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/head.php'); ?>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/nav.php'); ?>
    <main>
    <div class="container">
        <div class="flex flex-col md:flex-row gap-4 pb-5">
            <div class="w-full md:w-3/5">
                <fieldset class="relative">
                    <div
                        class="grid grid-cols-1 sm:grid-cols-1 gap-3 nui-card nui-card-rounded-lg nui-card-default relative p-5 md:mx-0 shadow-lg border-none">
                        <legend class="mb-6-none flex flex-col md:flex-row justify-between items-start">
                            <div class="text-left">
                                <p class="nui-heading nui-heading-md nui-weight-bold nui-lead-none">
                                    <i class="ri-bank-fill me-1"></i> Tạo Giấy Cáo Phó
                                </p>
                                <span class="nui-text nui-content-xs nui-weight-normal nui-lead-normal text-muted-400">
                                    Hãy nhập đầy đủ thông tin để tạo cáo phó
                                </span>
                            </div>
                            <div
                                class="mt-4 md:mt-0 md:ml-auto flex items-center gap-2 justify-center md:justify-start w-full md:w-auto">
                                <button type="button" class="nui-button-action nui-button-success nui-button-rounded-sm"
                                    data-togger-panel="#panel-1">
                                    <i class="ri-arrow-drop-down-line"></i>
                                    <span>Cáo Phó</span>
                                </button>
                            </div>
                        </legend>
                        <div id="panel-1">
                            <form class="hk-caopho hk-refresh-form space-y-3" enctype="multipart/form-data">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="33" for="hovaten"> Họ Và Tên
                                                <span class="cursor-pointer"
                                                    data-nui-tooltip="Họ và tên phải viết có dấu và full in hoa"><i
                                                        class="ri-question-line"></i></span></label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="hovaten"
                                                        placeholder="Ví dụ: PHÙNG GIA KHANG" value="PHÙNG GIA KHANG" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="4" for="ngaysinh"> Năm
                                                Sinh</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="ngaysinh"
                                                        value="2006" placeholder="eg: 2006" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="4" for="p">Giờ Chết</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="p"
                                                        value="18" placeholder="eg: 18" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="4" for="maso">Phút Chết 
                                            </label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="maso"
                                                        value="30" placeholder="eg: 30" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="2" for="quequan">Ngày</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="quequan"
                                                        value="13"
                                                        placeholder="eg: 13" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="2" for="socccd">Tháng</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="number" class="nui-input" name="socccd"
                                                        value="05"
                                                        placeholder="eg: 05"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="1" for="thuongtru">Năm</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="thuongtru"
                                                        value="5"
                                                        placeholder="eg: 5"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="4" for="ngayhethan"> Nhằm Ngày</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="ngayhethan"
                                                        value="08" placeholder="eg: 08" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="4" for="quoctich">Nhằm Tháng</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="quoctich"
                                                        value="05" placeholder="eg: 05" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="4" for="noicap">Nhằm Năm</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="noicap"
                                                        value="2025" 
                                                        placeholder="eg: 2025" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="4" for="code1">Tuổi</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="code1"
                                                        value="18" 
                                                        placeholder="eg: 18" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="100" for="code2"> Quê Quán</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="code2"
                                                        value="Hà Nội" 
                                                        placeholder="eg: Hà Nội" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="100" for="dchi"> Địa Chỉ</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="dchi"
                                                        value="Số 123, Phan Văn Trị, Tân Bình" 
                                                        placeholder="eg: Số 123, Phan Văn Trị, Tân Bình" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="100" for="noichon"> Nơi Chôn</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="noichon"
                                                        value="Nghĩa trang Củ Chi, Thành phố Hồ Chí Minh" 
                                                        placeholder="eg: Nghĩa trang Củ Chi, Thành phố Hồ Chí Minh" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="5" for="gionhapquan">Giờ Nhập Quan</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="gionhapquan"
                                                        value="19" 
                                                        placeholder="eg: 19" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="10" for="ngaynhapquan">Ngày Nhập Quan</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="ngaynhapquan"
                                                        value="27/06/2025" 
                                                        placeholder="eg: 27/06/2025" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="5" for="gionhapquan">Giờ Động Quan</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="giodongquan"
                                                        value="19" 
                                                        placeholder="eg: 19" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-span-1">
                                        <div
                                            class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                            <label class="nui-input-label" data-limit-text="10" for="ngaynhapquan">Ngày Động Quan</label>
                                            <div class="nui-input-outer">
                                                <div>
                                                    <input type="text" class="nui-input" name="ngaydongquan"
                                                        value="28/06/2025" 
                                                        placeholder="eg: 28/06/2025" 
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" for="thoigianchuyen">
                                            Ảnh Thẻ / Tạo ảnh
                                            thẻ <a class="text-warning-600"
                                                href="https://taoanhdep.com/cong-cu-tao-anh-the-online/"
                                                target="_blank">tại đây</a> (chọn nền trắng - kích thước
                                            3x4) (<a style="color: red">*</a>)</label>
               
                                        <div role="button" tabindex="-1" class="wt-upload-container">
                                            <div class="nui-focus border-muted-300 dark:border-muted-700 hover:border-muted-400 focus:border-muted-400 dark:hover:border-muted-600 dark:focus:border-muted-700 group cursor-pointer rounded-lg border-[3px] border-dashed p-8 transition-colors duration-300"
                                                tabindex="0" role="button">
                                                <div class="p-5 text-center"><svg xmlns="http://www.w3.org/2000/svg"
                                                        xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                                                        role="img"
                                                        class="icon text-muted-400 group-hover:text-primary-500 group-focus:text-primary-500 mb-2 size-10 transition-colors duration-300"
                                                        width="1em" height="1em" viewBox="0 0 24 24" data-v-b4402e20="">
                                                        <path fill="currentColor"
                                                            d="M5.5 20A5.5 5.5 0 0 1 0 14.5A5.5 5.5 0 0 1 5.5 9c1-2.35 3.3-4 6-4c3.43 0 6.24 2.66 6.5 6.03l.5-.03c2.5 0 4.5 2 4.5 4.5S21 20 18.5 20zm0-10C3 10 1 12 1 14.5S3 19 5.5 19h13a3.5 3.5 0 0 0 3.5-3.5a3.5 3.5 0 0 0-3.5-3.5c-.56 0-1.1.13-1.57.37l.07-.87A5.5 5.5 0 0 0 11.5 6a5.51 5.51 0 0 0-5.31 4.05zm6.5 7v-5.25L14.25 14l.75-.66l-3.5-3.5l-3.5 3.5l.75.66L11 11.75V17z">
                                                        </path>
                                                    </svg>
                                                    <h4 class="text-muted-400 font-sans text-sm"> Kéo và thả tệp vào
                                                        đây - Yêu cầu file dưới 2MB </h4>
                                                    <div><span
                                                            class="text-muted-400 font-sans text-[0.7rem] font-semibold uppercase">
                                                            Hoặc </span></div><label for="file"
                                                        class="text-muted-400 group-hover:text-primary-500 group-focus:text-primary-500 cursor-pointer font-sans text-sm underline underline-offset-4 transition-colors duration-300">
                                                        Chọn tệp </label>
                                                </div>
                                            </div>
                                            <input type="file" accept="image/*" class="hidden" id="wt-upload">
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="action" value="fake-caopho">
                                <input type="hidden" name="loai" value="caopho">
                                <div
                                    class="mt-auto flex flex-col-reverse text-end md:block md:space-x-3 gap-2 text-nowrap">
                                    <button type="button" 
                                        id="demoBtn" class="nui-button nui-button-md nui-button-rounded-md nui-button-solid nui-button-muted w-full sm:w-32">
                                        <i class="ri-eye-line me-2"></i>Xem Trước</button>
                                    <button type="button"
                                        class="nui-button nui-button-md nui-button-rounded-md nui-button-solid nui-button-muted w-full sm:w-32 clear-form">
                                        <i class="ri-refresh-line me-2"></i>Làm Mới
                                    </button>
                                    <button type="submit"
                                        class="nui-button nui-button-md nui-button-rounded-md nui-button-solid nui-button-primary w-full sm:w-32">
                                        <i class="ri-check-line me-2"></i>Tạo Ngay
                                    </button>
                                </div>
                        </div>
                        </form>
                        </form>
                    </div>
                </fieldset>
            </div>
            <div class="w-full card-demo-bill hidden md:block">
                <div class="col-span-6 sm:col-span-3">
                    <div
                        class="router-link-active router-link-exact-active group relative flex w-full flex-col overflow-hidden rounded-2xl kq-bill">
                        <?=$Bill->Demo('https://i.postimg.cc/pXDq0d9b/FAKE-CAOPHO-M-T-TR-C-Ok-Bill-Org-64973.png');?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center modal z-[200] hidden select-none"
        id="huongdan-cccd">
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div
                class="dark:bg-muted-800 w-full bg-white text-left align-middle shadow-xl transition-all rounded-md max-w-xl z-[9999]">
                <div class="flex w-full items-center justify-between p-4">
                    <h3 class="text-gray-900 text-lg font-medium"><i class="ri-question-line"></i> Giải Thích Số Căn
                        Cước
                    </h3>
                    <button type="button"
                        class="nui-button-close nui-button-sm nui-button-rounded-full nui-button-default close-modal">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="nui-button-icon">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M18 6 6 18M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="w-full items-center gap-x-2 justify-top">
                    <div class="p-4">
                        <strong style="color:#6576ff">[+] Hướng dẫn nhập số cccd để quét mã ra đúng giới tính.</strong>
                        <ul class="mt-2">
                            <li class="fs-14px">• Hãy biết căn cước có tối đa 12 số, trong đó 3 số đầu tiên của 12 số
                                chính là mã tỉnh/thành nơi mà công dân đăng ký khai sinh.</li>
                            <li class="fs-14px mt-1">• Bấm <a style="color:#6576ff"
                                    href="https://thuvienphapluat.vn/chinh-sach-phap-luat-moi/vn/ho-tro-phap-luat/tu-van-phap-luat/50225/tra-cuu-ma-63-tinh-thanh-tren-the-can-cuoc-cong-dan-3-so-dau-the-can-cuoc-cong-dan"
                                    target="_blank">vào đây</a> để xem danh sách mã số tỉnh thành.</li>
                            <li class="fs-14px mt-1">• 1 số tiếp theo <span class="font-semibold">(tức số thứ 4 của 12
                                    số)</span> đó là mã giới tính | công dân nào sinh năm từ 1900 -> 1999 sẽ được tính 0 là Nam/ 1 là Nữ | Còn công dân sinh năm 2000 trở lên thì 2 là Nam/ 3 là Nữ.</li>
                            <li class="fs-14px mt-1">• 2 số kế tiếp <span class="font-semibold">(sau mã số giới
                                    tính)</span> đó là số năm sinh <span class="font-semibold">(lấy 2 số cuối năm
                                    sinh)</span> | Ví dụ công dân sinh năm 1999 thì sẽ lấy 2 số cuối là 99.</li>
                            <li class="fs-14px mt-1">• 6 số cuối cùng là mã ngẫu nhiên.</li>
                        </ul>
                        <div
                            class="border-muted-200 dark:border-muted-700 mb-4 space-y-5 border-b-2 border-dashed px-4 pb-4">
                        </div>
                        <strong class="mt-6" style="color:#fb6205">[-] Ví dụ công dân thế kỉ 20.</strong>
                        <ul class="mt-2">
                            <li class="fs-14px">• Công dân sinh ngày 13/06/1997, thì số cccd sẽ là 3 số mã tĩnh+1 số
                                giới tính+2 số năm sinh+6 số ngẫu nhiên sẽ thành: <b
                                    style="color: red;">086097982876</b></li>
                        </ul>
                        <div
                            class="border-muted-200 dark:border-muted-700 mb-4 space-y-5 border-b-2 border-dashed px-4 pb-4">
                        </div>
                        <strong class="mt-6" style="color:#fb6205">[-] Ví dụ công dân thế kỉ 21.</strong>
                        <ul class="mt-2">
                            <li class="fs-14px">• Công dân sinh ngày 13/06/2002, thì số cccd sẽ là 3 số mã tĩnh+1 số
                                giới tính+2 số năm sinh+6 số ngẫu nhiên sẽ thành: <b
                                    style="color: red;">086203982876</b></li>
                        </ul>
                    </div>
                    <div class="flex w-full items-center gap-x-2 justify-end p-4">
                        <div class="flex gap-x-2">
                            <button type="button" target-modal="close"
                                class="nui-button nui-button-md nui-button-rounded-sm nui-button-solid nui-button-default"><i
                                    class="ri-close-line me-2"></i>Đóng</button>
                        </div>
                    </div>
                </div>
            </div>
</main>
<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.hk-caopho');
    if (form) {
        const clearFormButton = form.querySelector('.clear-form');
        if (clearFormButton) {
            clearFormButton.addEventListener('click', function() {
                form.reset();
                document.getElementById('resultImage').src = "";
                document.querySelectorAll('.td-format-date').forEach(input => {
                    let initialValue = input.value;
                    let value = initialValue.replace(/\D/g, '');
                    let formattedValue = '';
                    if (value.length > 0) {
                        formattedValue = value.substring(0, 2);
                        if (value.length >= 3) { formattedValue += '/' + value.substring(2, 4); }
                        if (value.length >= 5) { formattedValue += '/' + value.substring(4, 8); }
                    }
                    input.value = formattedValue;
                });
            });
        }
        document.querySelectorAll('.td-format-date').forEach(input => {
            input.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                let formattedValue = '';

                if (value.length > 0) {
                    formattedValue = value.substring(0, 2);
                    if (value.length >= 3) { formattedValue += '/' + value.substring(2, 4); }
                    if (value.length >= 5) { formattedValue += '/' + value.substring(4, 8); }
                }
                this.value = formattedValue;
            });
            input.dispatchEvent(new Event('input'));
        });
    }
});
</script>
<script>
  if (window.innerWidth > 768) {
    document.getElementById("demoBtn").style.display = "none";
  }
  const style = document.createElement("style");
  style.textContent = `
    .overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.6);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
    }
    .popup-box {
      position: relative;
      background: transparent;
      max-width: 80%;
      max-height: 80%;
    }
    .popup-box img {
      max-width: 100%;
      max-height: 100%;
      border-radius: 8px;
      display: block;
    }
    .close-btn {
      position: absolute;
      top: -12px;
      right: -12px;
      background: red;
      color: white;
      border: none;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      line-height: 28px;
      text-align: center;
    }
  `;
  document.head.appendChild(style);

  function showImagePopup(url) {
    const overlay = document.createElement("div");
    overlay.className = "overlay";

    const popup = document.createElement("div");
    popup.className = "popup-box";

    const img = document.createElement("img");
    img.src = url;

    const closeBtn = document.createElement("button");
    closeBtn.className = "close-btn";
    closeBtn.innerText = "×";

    closeBtn.addEventListener("click", () => overlay.remove());

    popup.appendChild(closeBtn);
    popup.appendChild(img);
    overlay.appendChild(popup);
    document.body.appendChild(overlay);
  }

  document.getElementById("demoBtn").addEventListener("click", () => {
    showImagePopup("https://i.postimg.cc/pXDq0d9b/FAKE-CAOPHO-M-T-TR-C-Ok-Bill-Org-64973.png?v=972");
  });
</script>