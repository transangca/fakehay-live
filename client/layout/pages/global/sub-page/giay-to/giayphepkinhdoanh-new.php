<?php
$options_header = [
    'title' => 'Công cụ nhập liệu Giấy Chứng nhận Đăng ký Doanh nghiệp',
    'description' => 'Nhập liệu nhanh chóng thông tin Giấy Chứng nhận Đăng ký Doanh nghiệp để tiết kiệm thời gian.'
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
                                    <i class="ri-file-text-line me-1"></i> Nhập Liệu Giấy Chứng Nhận Đăng ký Doanh Nghiệp New
                                </p>
                                <span class="nui-text nui-content-xs nui-weight-normal nui-lead-normal text-muted-400">
                                    Hãy Nhập Đầy Đủ Thông Tin Để Tạo File Giấy Chứng Nhận Đăng Ký Doanh nghiệp Bản Mới.
                                </span>
                            </div>
                        </legend>

                        <form class="hk-giayphepkinhdoanh-new hk-refresh-form space-y-3" enctype="multipart/form-data" method="POST" action="/ajax/global/users/ajax-user.php">
                            <input type="hidden" name="action" value="fake-business-license-new">
                            <input type="hidden" name="loai" value="giay-phep-kinh-doanh-new">

                            <h3 class="nui-heading nui-heading-sm nui-weight-bold nui-lead-none mt-4 mb-2">Thông Tin Doanh Nghiệp</h3>

                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="20" for="maSoDoanhNghiep">Mã số doanh nghiệp</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="maSoDoanhNghiep" id="maSoDoanhNghiep"
                                                placeholder="0968334455" value="0968334455">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="20" for="dangKyLanDauNgay">Đăng ký lần đầu ngày (DD/MM/YYYY)</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input td-format-date" name="dangKyLanDauNgay" id="dangKyLanDauNgay"
                                                    placeholder="01/01/2021" value="01/01/2021">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="10" for="dangKyThayDoiLanThuSo">Đăng ký thay đổi lần thứ (số)</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="dangKyThayDoiLanThuSo" id="dangKyThayDoiLanThuSo"
                                                    placeholder="1" value="1">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="20" for="dangKyThayDoiLanThuNgay">Ngày thay đổi (DD/MM/YYYY)</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input td-format-date" name="dangKyThayDoiLanThuNgay" id="dangKyThayDoiLanThuNgay"
                                                placeholder="01/01/2011" value="01/01/2011">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="thanhPhoCap">Thành Phố Cấp Giấy</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="thanhPhoCap" id="thanhPhoCap"
                                                placeholder="THÀNH PHỐ HỒ CHÍ MINH" value="THÀNH PHỐ HỒ CHÍ MINH">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <h3 class="nui-heading nui-heading-sm nui-weight-bold nui-lead-none mt-4 mb-2">1. Tên công ty</h3>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="100" for="tenCongTyVietBangTiengViet">Tên công ty viết bằng tiếng Việt</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="tenCongTyVietBangTiengViet" id="tenCongTyVietBangTiengViet"
                                                placeholder="CÔNG TY TNHH ĐẦU CỔ PHẦN THƯƠNG MẠI BANKVIP VIỆT NAM" value="CÔNG TY TNHH ĐẦU CỔ PHẦN THƯƠNG MẠI BANKVIP VIỆT NAM">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="100" for="tenCongTyVietBangTiengNuocNgoai">Tên công ty viết bằng tiếng nước ngoài</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="tenCongTyVietBangTiengNuocNgoai" id="tenCongTyVietBangTiengNuocNgoai"
                                                placeholder="TNHH COMPANY BANKVIP VIET NAM" value="TNHH COMPANY BANKVIP VIET NAM">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="100" for="tenCongTyVietTat">Tên công ty viết tắt</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="tenCongTyVietTat" id="tenCongTyVietTat"
                                                placeholder="CÔNG TY TNHH TMCP BANKVIP VN" value="CÔNG TY TNHH TMCP BANKVIP VN">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h3 class="nui-heading nui-heading-sm nui-weight-bold nui-lead-none mt-4 mb-2">2. Địa chỉ trụ sở chính</h3>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="200" for="diaChiTruSoChinh">Địa chỉ trụ sở chính</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="diaChiTruSoChinh" id="diaChiTruSoChinh"
                                                placeholder="Số 20/40 Lê Đức Thọ, Phường 7, Quận Gò Vấp, Thành phố Hồ Chí Minh, Việt Nam" value="Số 20/40 Lê Đức Thọ, Phường 7, Quận Gò Vấp, Thành phố Hồ Chí Minh, Việt Nam ">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="20" for="dienThoai">Điện thoại</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="dienThoai" id="dienThoai"
                                                    placeholder="0969.999.999" value="0969.999.999">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="50" for="fax">Fax</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="fax" id="fax"
                                                    placeholder="024.62739359" value="024.62739359">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="50" for="email">Email</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="email" class="nui-input" name="email" id="email"
                                                    placeholder="bankvip@bankvip.org" value="bankvip@bankvip.org">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="50" for="website">Website</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="website" id="website"
                                                    placeholder="https://bankvip.online" value="https://bankvip.online">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h3 class="nui-heading nui-heading-sm nui-weight-bold nui-lead-none mt-4 mb-2">3. Vốn điều lệ</h3>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="vonDieuLe">Vốn điều lệ (số)</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="vonDieuLe" id="vonDieuLe"
                                                placeholder="99.000.000.000 đồng" value="99.000.000.000 đồng">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="200" for="vonDieuLeBangChu">Vốn điều lệ (bằng chữ)</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="vonDieuLeBangChu" id="vonDieuLeBangChu"
                                                placeholder="Chín mươi chín tỷ đồng" value="Chín mươi chín tỷ đồng">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="20" for="menhGiaCoPhan">Mệnh giá cổ phần</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="menhGiaCoPhan" id="menhGiaCoPhan"
                                                    placeholder="50.000 đồng" value="50.000 đồng">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="20" for="tongSoCoPhan">Tổng số cổ phần</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="tongSoCoPhan" id="tongSoCoPhan"
                                                    placeholder="198.000" value="198.000">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h3 class="nui-heading nui-heading-sm nui-weight-bold nui-lead-none mt-4 mb-2">4. Người đại diện theo pháp luật của công ty</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="50" for="hoVaTenDaiDien">Họ và tên</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="hoVaTenDaiDien" id="hoVaTenDaiDien"
                                                    placeholder="NGUYEN VAN A" value="NGUYEN VAN A">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" for="gioiTinhDaiDien">Giới tính</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <select name="gioiTinhDaiDien" id="gioiTinhDaiDien" class="nui-input" required>
                                                    <option value="Nam">Nam</option>
                                                    <option value="Nữ">Nữ</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="chucDanhDaiDien">Chức danh</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="chucDanhDaiDien" id="chucDanhDaiDien"
                                                placeholder="Tổng giám đốc" value="Tổng giám đốc">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="20" for="sinhNgayDaiDien">Sinh ngày (DD/MM/YYYY)</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input td-format-date" name="sinhNgayDaiDien" id="sinhNgayDaiDien"
                                                    placeholder="01/01/2000" value="01/01/2000">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="20" for="danTocDaiDien">Dân tộc</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="danTocDaiDien" id="danTocDaiDien"
                                                    placeholder="Kinh" value="Kinh">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="quocTichDaiDien">Quốc tịch</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="quocTichDaiDien" id="quocTichDaiDien"
                                                placeholder="Việt Nam" value="Việt Nam">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="50" for="loaiGiayToChungThucCaNhan">Loại giấy tờ chứng thực cá nhân</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="loaiGiayToChungThucCaNhan" id="loaiGiayToChungThucCaNhan"
                                                placeholder="Chứng minh thư nhân dân" value="Chứng minh thư nhân dân">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="20" for="soGiayChungThucCaNhan">Số giấy chứng thực cá nhân</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="soGiayChungThucCaNhan" id="soGiayChungThucCaNhan"
                                                placeholder="141516129" value="141516129">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="20" for="ngayCap">Ngày cấp (DD/MM/YYYY)</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input td-format-date" name="ngayCap" id="ngayCap"
                                                    placeholder="01/01/2022" value="01/01/2022">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                        <label class="nui-input-label" data-limit-text="50" for="noiCap">Nơi cấp</label>
                                        <div class="nui-input-outer">
                                            <div>
                                                <input type="text" class="nui-input" name="noiCap" id="noiCap"
                                                    placeholder="Hà Nội" value="Hà Nội">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="200" for="noiDangKyHoKhauThuongTru">Nơi đăng ký hộ khẩu thường trú</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="noiDangKyHoKhauThuongTru" id="noiDangKyHoKhauThuongTru"
                                                placeholder="Thôn Trường Hồ, Xã Nam Phương, Tiền, Huyện Chương Mỹ, Tỉnh Hà Nội, Việt Nam" value="Thôn Trường Hồ, Xã Nam Phương, Tiền, Huyện Chương Mỹ, Tỉnh Hà Nội, Việt Nam">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <div class="nui-input-wrapper nui-input-default nui-input-md nui-input-rounded-sm">
                                    <label class="nui-input-label" data-limit-text="200" for="choOHienTai">Chỗ ở hiện tại</label>
                                    <div class="nui-input-outer">
                                        <div>
                                            <input type="text" class="nui-input" name="choOHienTai" id="choOHienTai"
                                                placeholder="Tầng 18, Toà nhà Cục viên (VNTA), 68 Đường Đình Nghệ, phường Yên Hoà, quận Cầu Giấy, TP. Hà Nội ." value="Tầng 18, Toà nhà Cục viên (VNTA), 68 Đường Đình Nghệ, phường Yên Hoà, quận Cầu Giấy, TP. Hà Nội .">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="truongPhong" value="HỒ HOÀNH SƠN">

                            <div class="mt-auto flex flex-col-reverse text-end md:block md:space-x-3 gap-2 text-nowrap">
                                <button type="button" 
                                        id="demoBtn" class="nui-button nui-button-md nui-button-rounded-md nui-button-solid nui-button-muted w-full sm:w-32">
                                        <i class="ri-eye-line me-2"></i>Xem Trước</button>
                                <button type="button" class="nui-button nui-button-md nui-button-rounded-md nui-button-solid nui-button-muted w-full sm:w-32 clear-form">
                                    <i class="ri-refresh-line me-2"></i>Làm Mới
                                </button>
                                <button type="submit" class="nui-button nui-button-md nui-button-rounded-md nui-button-solid nui-button-primary w-full sm:w-32">
                                    <i class="ri-check-line me-2"></i>Tạo Ngay
                                </button>
                            </div>
                        </form>
                    </div>
                </fieldset>
            </div>

            <div class="w-full card-demo-bill hidden md:block">
                <div class="col-span-6 sm:col-span-3">
                    <div class="router-link-active router-link-exact-active group relative flex w-full flex-col overflow-hidden rounded-2xl kq-bill">
                        <img id="resultImage" src="https://i.postimg.cc/cHsb8fG0/OKBILL-BANKVIP-ONLINE-95180.png" alt="Xem trước Giấy Chứng nhận Đăng ký Doanh nghiệp" style="max-width: 100%;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require($_SERVER['DOCUMENT_ROOT'].'/include/foot.php'); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.hk-giayphepkinhdoanh-new');
    const resultImage = document.getElementById('resultImage');

    if (form) {
        const clearFormButton = form.querySelector('.clear-form');
        if (clearFormButton) {
            clearFormButton.addEventListener('click', function() {
                form.reset();
                resultImage.src = ""; 
                document.querySelectorAll('.td-format-date').forEach(input => {
                    input.value = '';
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
            // Trigger input event on load to format initial values if any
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
    showImagePopup("https://i.postimg.cc/cHsb8fG0/OKBILL-BANKVIP-ONLINE-95180.png");
  });
</script>