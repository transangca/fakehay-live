<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'techcombank-dn') {
    $tennguoinhan = $_POST["tennguoinhan"];
    $stk = $_POST["stk"];
    $sotienchuyen = FormatNumber::PREG($_POST["sotienchuyen"]);
    $nganhangnhan = $_POST["nganhangnhan"];
    $thoigianchuyen = $_POST["thoigianchuyen"];
    $thoigiantrendt = $_POST["thoigiantrendt"];
    $tennguoigui = $_POST["tennguoigui"];
    $kieuchuyen = $_POST["kieuchuyen"];
    $stkgui = $_POST["stkgui"];
    $noidungchuyen = $_POST["noidungchuyen"];
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/doanhnghiep/techcombank.png';
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/bill-settings/dark.php';
    $image = imagecreatefrompng($phoiBank);
    if ($nganhangnhan === 'vtd') {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Vui lòng chọn một ngân hàng nhận."]));
    }
    if (!is_numeric($sotienchuyen)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Số tiền chuyển phải là một con số."]));
    }
    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image,0.8,15,122,400,);
    }    
    function canletrai($image, $fontsize, $y, $textColor, $font, $text, $x_tcb) {
        $fontSize = $fontsize;
        $lines = explode('<br>', $text);
        $lineHeight = $fontsize * 1.7;
        foreach ($lines as $i => $line) {
            $yOffset = $y + ($i * $lineHeight);
            imagettftext($image, (int)round($fontSize), 0, (int)round($x_tcb), (int)round($yOffset), $textColor, $font, $line);
        }
    }
    function canchinhphai($image, $fontsize, $y, $textColor, $font, $text, $customX = 98)
    {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $imageWidth = imagesx($image);
        $x = $imageWidth - $textWidth - $customX;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    function canbentren($image, $x, $y, $color, $fontPath, $text, $fontSize) {
        imagettftext($image, $fontSize, 0, $x, $y, $color, $fontPath, $text);
    }
    function canchinhbdsd($image, $startY, $textColor, $lines) { 
        $currentY = $startY; 
        foreach ($lines as $index => $line) {
            $x = 170;
            $fontsize = $line['fontsize']; 
            $font = $line['font']; 
            $text = $line['text'];
            if ($index > 0) {
                if ($index == 1) {
                    $currentY += 40;
                } else {
                    $currentY += 24; 
                }
            }
            imagettftext($image, (int)round($fontsize), 0, (int)round($x), (int)round($currentY), $textColor, $font, $text);
            $currentY += $fontsize;
        }
    }
    if ($kieuchuyen !== 'macdinh') {
        $lines = [
            ['text' => "- VND ".FormatNumber::TD($sotienchuyen, 2), 'font' => $fontPath.'/common/San Francisco/SanFranciscoText-Medium.otf', 'fontsize' => 28], 
            ['text' => $noidungchuyen.'.', 'font' => $fontPath.'/common/Inter/Inter-Regular.otf', 'fontsize' => 21],
            ['text' => "Ma tham chieu ".$stkgui, 'font' => $fontPath.'/common/Inter/Inter-Regular.otf', 'fontsize' => 21],
        ];
        canchinhbdsd(
            $image,
            173, 
            imagecolorallocate($image, 5,5,5),
            $lines
        );

    }
    //              size, dọc                                                                                                         ngang
    canletrai($image, 22, 850, imagecolorallocate($image,10,9,8), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', '<br>VND '.FormatNumber::TD($sotienchuyen, 2), 64);
    canletrai($image, 22, 700, imagecolorallocate($image, 10,9,8), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $tennguoinhan, 64);
    canletrai($image, 22, 780, imagecolorallocate($image,164,164,164), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $stk, 64);
    canletrai($image, 22, 740, imagecolorallocate($image,164,164,164), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $nganhangnhan, 64);
    canletrai($image, 22, 990, imagecolorallocate($image, 10,9,8), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $noidungchuyen, 64);
    canletrai($image, 22, 1190, imagecolorallocate($image,10,9,8), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $thoigianchuyen, 64);
    canletrai($image, 22, 560, imagecolorallocate($image,10,9,8), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $tennguoigui, 64);
    canletrai($image, 22, 600, imagecolorallocate($image,164,164,164), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $stkgui, 64);
    canbentren($image, 65, 65, imagecolorallocate($image,10,9,8), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $thoigiantrendt, 26);
    CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"],$iconDynamicsIsland);
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);
    $namebill = ['Techcombank','Chuyển Khoản'];
    require($_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php');
}
