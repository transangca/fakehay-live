<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'timo') {
    $sotienchuyen = FormatNumber::PREG($_POST["sotienchuyen"]);
    $tennguoigui = $_POST["tennguoigui"];
    $tennguoinhan = $_POST["tennguoinhan"];
    $nganhangnhan = $_POST["nganhangnhan"];
    $stkgui = $_POST["stkgui"];
    $stknhan = $_POST["stknhan"];
    $magiaodich = $_POST["magiaodich"];
    $thoigianchuyen = $_POST["thoigianchuyen"];
    $noidungchuyen = $_POST["noidungchuyen"];
    $thoigiantrendt = $_POST["thoigiantrendt"];
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/timo1.png';
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    $image = imagecreatefrompng($phoiBank);

    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/bill-settings/dark.php';

    if (empty($iconPins) || !file_exists($iconPins)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Hãy chọn dung lượng pin ở cài đặt thông số."]));
    }

    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image);
    }

    if (!function_exists('canchinhgiua')) {
        function canchinhgiua($image, $text, $font, $size, $color, $vnd_font, $vnd_size, $vnd_color, $y)
        {
            if (!file_exists($font) || !file_exists($vnd_font)) return;

            $text_bbox = imagettfbbox($size, 0, $font, $text);
            $text_width = $text_bbox[2] - $text_bbox[0];

            $vnd_bbox = imagettfbbox($vnd_size, 0, $vnd_font, ' VND');
            $vnd_width = $vnd_bbox[2] - $vnd_bbox[0];

            $total_width = $text_width + 5 + $vnd_width;

            $image_width = imagesx($image);
            $start_x = (int)(($image_width - $total_width) / 2);

            imagettftext($image, $size, 0, $start_x, $y, $color, $font, $text);
            imagettftext($image, $vnd_size, 0, $start_x + $text_width + 5, $y, $vnd_color, $vnd_font, ' VND');
        }
    }
    function canchinhgiua2($image, $color, $font, $text, $y, $size)
    {
        $bbox = imagettfbbox($size, 0, $font, $text);
        $textWidth = $bbox[2] - $bbox[0];
        $imageWidth = imagesx($image);
        $x = (int)(($imageWidth - $textWidth) / 2);
        imagettftext($image, $size, 0, $x, $y, $color, $font, $text);
    }
    if (!function_exists('canletrai')) {
        function canletrai($image, $fontsize, $y, $textColor, $font, $text, $x)
        {
            imagettftext($image, $fontsize, 0, $x, $y, $textColor, $font, $text);
        }
    }
    function canbentren($image, $x, $y, $color, $fontPath, $text, $fontSize) {
        imagettftext($image, $fontSize, 0, $x, $y, $color, $fontPath, $text);
    }
    $fontVND  = $fontPath . 'common/San Francisco/SanFranciscoText-Semibold.otf';
    $fontSotien = $fontPath . 'common/San Francisco/SanFranciscoDisplay-Semibold.otf';
    $sotienFormatted = ($sotienchuyen < 0 ? '-' : '-') . number_format(abs($sotienchuyen), 0, '.', '.');
    canchinhgiua($image, $sotienFormatted, $fontSotien, 45, imagecolorallocate($image, 9,10,15), $fontVND, 29, imagecolorallocate($image, 9,10,15), 570);
    canletrai($image, 24, 690, imagecolorallocate($image, 9,10,15), $fontPath . 'common/Noto Sans/NotoSans-Regular.ttf', $tennguoigui, 203);
    canletrai($image, 22, 778, imagecolorallocate($image, 116,117,122), $fontPath . 'common/Noto Sans/NotoSans-Regular.ttf', $stkgui, 203);
    canletrai($image, 22, 883, imagecolorallocate($image, 9,10,15), $fontPath . 'common/Noto Sans/NotoSansGeorgian-Regular.ttf', $tennguoinhan, 203);
    $nganhangnhan = strlen($nganhangnhan) > 34 ? mb_substr($nganhangnhan, 0, 34).'...' : $nganhangnhan;
    canletrai($image, 22, 933, imagecolorallocate($image, 113,118,122), $fontPath . 'common/Noto Sans/NotoSansJP-Medium.ttf', $nganhangnhan, 203);
    canletrai($image, 22, 977, imagecolorallocate($image, 116,117,122), $fontPath . 'common/Noto Sans/NotoSans-Regular.ttf', $stknhan, 203);
    canletrai($image, 22, 1075, imagecolorallocate($image, 20,21,23), $fontPath . 'common/Noto Sans/NotoSans-Regular.ttf', $noidungchuyen, 203);
    canchinhgiua2($image, imagecolorallocate($image, 119,120,122), $fontPath . 'common/Noto Sans/NotoSans-Regular.ttf', $thoigianchuyen, 500, 18);
    canletrai($image, 18, 269, imagecolorallocate($image, 116,117,122), $fontPath . 'common/Noto Sans/NotoSans-Regular.ttf', $magiaodich, 650);
    canbentren($image, 70, 55, imagecolorallocate($image, 1, 1, 1), $fontPath.'/common/San Francisco/SanFranciscoDisplay-Semibold.otf', $thoigiantrendt, 26);
    CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"], $iconDynamicsIsland);
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);

    $namebill = ['Timo','Chuyển Khoản'];
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php';
}
