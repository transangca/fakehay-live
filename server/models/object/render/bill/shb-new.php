<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'shb-new') {
    $magiaodich = $_POST["magiaodich"];
    $noidung = $_POST["noidung"];
    $nguoigui = $_POST["nguoichuyen"];
    $sotienchuyen = FormatNumber::PREG($_POST["sotienchuyen"]);
    $stknguoigui = $_POST["stknguoichuyen"];
    $nguoinhan = $_POST["nguoinhan"];
    $bank_nhan = $_POST["bank_nhan"];
    $stknguoinhan = $_POST["stknguoinhan"];
    $thoigiantrendt = $_POST["thoigiantrendt"];
    $thoigianchuyen = $_POST["thoigianchuyen"];
    $code = $_POST["code"] ?? ''; 
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/shb-new.png';
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/bill-settings/dark.php';
    $image = imagecreatefrompng($phoiBank);
    if ($bank_nhan === 'vtd') {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Vui lòng chọn một ngân hàng nhận."]));
    }
    if (!is_numeric($sotienchuyen)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Số tiền chuyển phải là một con số."]));
    }
    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image,0.8,15,122,400,);
    }  
    function canlephai($image, $fontsize, $y, $textColor, $font, $text) {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $x = imagesx($image) - 40 - $textWidth- 60;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    function canbentren($image, $x, $y, $color, $fontPath, $text, $fontSize)
    {
        imagettftext($image, $fontSize, 0, $x, $y, $color, $fontPath, $text);
    }
    function canlephai2($image, $fontsize, $y, $textColor, $font, $text) {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $x = 270;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    function drawBankIcon($image, $code, $shb, $iconY)
{
    if (empty($code)) {
        error_log("⚠️ drawBankIcon: Mã ngân hàng rỗng.");
        return;
    }

    $iconPath = $_SERVER['DOCUMENT_ROOT'] . '/' . __IMG__ . '/icon/bank/' . $code . '.png';

    if (!file_exists($iconPath)) {
        error_log("❌ drawBankIcon: Không tìm thấy icon: $iconPath");
        return;
    }

    $icon = imagecreatefrompng($iconPath);
    if (!$icon) {
        error_log("❌ drawBankIcon: Không thể tạo ảnh từ: $iconPath");
        return;
    }

    $icon = imagescale($icon, 135, 135);
    $x = $shb ? 450 - (73 + 25) / 2 - 30 : 180 - (73 + 25) / 2 - 30;
    imagecopy($image, $icon, (int)$x, $iconY, 0, 0, 135, 135);
    imagedestroy($icon);
}

    $fontRegular = $fontPath . 'Be_Vietnam_Pro/BeVietnamPro-Regular.ttf';
    $fontBold = $fontPath . 'Be_Vietnam_Pro/BeVietnamPro-Bold.ttf';
    $fontTime = $fontPath . 'common/San Francisco/SanFranciscoText-Semibold.otf';

    $textColor = imagecolorallocate($image, 39, 38, 100);
    $grayColor = imagecolorallocate($image, 100, 99, 107);
    $blueColor = imagecolorallocate($image, 73, 155, 231);

    $bankMap = [
    'ICB' => ['code' => 'VIETINBANK', 'code1' => 'VIETINBANK'],
    'VCB' => ['code' => 'VCB', 'code1' => 'Vietcombank'],
    'TCB' => ['code' => 'TCB', 'code1' => 'Techcombank'],
    'BIDV' => ['code' => 'BIDV', 'code1' => 'BIDV'],
    'VARB' => ['code' => 'VARB', 'code1' => 'Agribank'],
    'STB' => ['code' => 'STB', 'code1' => 'Sacombank'],
    'ACB' => ['code' => 'ACBBANK', 'code1' => 'ACB'],
    'MB' => ['code' => 'MB', 'code1' => 'MBbank'],
    'TPB' => ['code' => 'TPB', 'code1' => 'TPBank'],
    'VIB' => ['code' => 'VIB', 'code1' => 'VIB'],
    'VPB' => ['code' => 'VPB', 'code1' => 'VPbank'],
    'SHB' => ['code' => 'SHB', 'code1' => 'SHB'],
    'OCB' => ['code' => 'OCB', 'code1' => 'ocb-bank'],
    'NAB' => ['code' => 'NAB', 'code1' => 'NAB'],
    ];

    $bank_nhan = $_POST["bank_nhan"];
    $code = $bankMap[$bank_nhan]['code'] ?? '';
    $code1 = $bankMap[$bank_nhan]['code1'] ?? '';
    if (empty($code)) {
    error_log("⚠️ Không tìm thấy mã ngân hàng cho: '$bank_nhan'");
    }
    canbentren($image, 150, 110, imagecolorallocate($image, 0, 0, 0), $fontPath . 'common/San Francisco/SanFranciscoDisplay-Medium.otf', $thoigiantrendt, 43);
    $soTienFormatted = FormatNumber::TD($sotienchuyen, 2);
    $fontSoTien = $fontPath . 'common/San Francisco/SanFranciscoDisplay-Medium.otf';
    $fontVND = $fontPath . 'common/San Francisco/SanFranciscoDisplay-Regular.otf';
    $colorSoTien = imagecolorallocate($image, 0, 0, 0);
    $colorVND = imagecolorallocate($image, 143,141,134);
    $fontSizeSoTien = 57;
    $fontSizeVND = 37;
    $bboxTien = imagettfbbox($fontSizeSoTien, 0, $fontSoTien, $soTienFormatted);
    $bboxVND = imagettfbbox($fontSizeVND, 0, $fontVND, ' VND');
    $totalWidth = ($bboxTien[2] - $bboxTien[0]) + ($bboxVND[2] - $bboxVND[0]);
    $xStart = 270; 
    $y = 655;
    imagettftext($image, $fontSizeSoTien, 0, $xStart, $y, $colorSoTien, $fontSoTien, $soTienFormatted);
    $xVND = $xStart + ($bboxTien[2] - $bboxTien[0]) + 18; 
    imagettftext($image, $fontSizeVND, 0, $xVND, $y, $colorVND, $fontVND, ' VND');
    canlephai2($image, 34, 918, imagecolorallocate($image, 0, 0, 0), $fontPath . 'common/San Francisco/SanFranciscoText-Medium.otf', $nguoigui);
    canlephai2($image, 32, 990, imagecolorallocate($image, 116,114,106), $fontPath . 'common/San Francisco/SanFranciscoText-Medium.otf','SHB' . ' | ' . $stknguoigui);
    canlephai2($image, 34, 1212, imagecolorallocate($image, 0, 0, 0), $fontPath . 'common/San Francisco/SanFranciscoText-Medium.otf', $nguoinhan);
    canlephai2($image, 32, 1284, imagecolorallocate($image, 116,114,106), $fontPath . 'common/San Francisco/SanFranciscoText-Medium.otf',$bank_nhan . ' | ' . $stknguoinhan);
    canlephai($image, 32, 1402, imagecolorallocate($image, 0,0,0),$fontPath . 'common/San Francisco/SanFranciscoText-Medium.otf', $thoigianchuyen);
    canlephai($image, 32, 1525, imagecolorallocate($image, 0,0,0), $fontPath . 'common/San Francisco/SanFranciscoText-Medium.otf', $noidung);
    $shb = false;
    drawBankIcon($image, $code, $shb, $shb ? 500 : 1162);
    canlephai($image, 32, 1645, imagecolorallocate($image, 0,0,0), $fontPath . 'common/San Francisco/SanFranciscoText-Medium.otf', $magiaodich);
    CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"],$iconDynamicsIsland);
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);
    $namebill = ['SHB-New','Chuyển Khoản'];
    require($_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php');
}