<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'bacabank-donluu-new') {
    $tennguoinhan = $_POST["tennguoinhan"];
    $stknhan = FormatNumber::PREG($_POST["stknhan"]);
    $sotienchuyen = FormatNumber::PREG($_POST["sotienchuyen"]);
    $thoigianchuyen = $_POST["thoigianchuyen"];
    $thoigiantrendt = $_POST["thoigiantrendt"];
    $noidungchuyen = $_POST["noidungchuyen"];
    $mgd = $_POST["mgd"];
    $nganhangnhan = $_POST["nganhangnhan"];
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/bacabank-donluu-new.jpg';
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    $image = imagecreatefromjpeg($phoiBank);
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/bill-settings/light.php';
    if (empty($iconPins) || !file_exists($iconPins)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Hãy chọn dung lượng pin ở cài đặt thông số."]));
    }
    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image);
    }    
    function canchinhphai($image, $fontsize, $y, $textColor, $font, $text, $customX = null)
    {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $imageWidth = imagesx($image);
        $x = ($customX === null) ? ($imageWidth - $textWidth - 100) : $customX;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    
    function canchinhphai1($image, $fontsize, $y, $textColor, $font, $text, $customX = null, $maxWidth = null)
{
    $fontSize = $fontsize;
    $imageWidth = imagesx($image);

    // Nếu không truyền maxWidth thì lấy chiều rộng ảnh - 100px (chừa khoảng cách mép phải)
    if ($maxWidth === null) {
        $maxWidth = $imageWidth - 800;
    }

    // Tách text thành các từ
    $words = explode(" ", $text);
    $lines = [];
    $currentLine = "";

    foreach ($words as $word) {
        $testLine = $currentLine === "" ? $word : $currentLine . " " . $word;
        $box = imagettfbbox($fontSize, 0, $font, $testLine);
        $testWidth = $box[2] - $box[0];

        // Nếu dòng hiện tại + word mới vượt quá maxWidth thì xuống dòng
        if ($testWidth > $maxWidth) {
            $lines[] = $currentLine;
            $currentLine = $word;
        } else {
            $currentLine = $testLine;
        }
    }
    // Thêm dòng cuối
    if ($currentLine !== "") {
        $lines[] = $currentLine;
    }

    // Vẽ từng dòng, canh phải
    foreach ($lines as $line) {
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $line);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $x = ($customX === null) ? ($imageWidth - $textWidth - 100) : $customX;

        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $line);
        $y += $fontSize + 8; // xuống hàng, cách nhau 8px (tùy chỉnh thêm)
    }
}

    
    function canchinhphai2($image, $fontsize, $y, $textColor, $font, $text, $customX = 98)
    {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $imageWidth = imagesx($image);
        $x = $imageWidth - $textWidth - $customX;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    function canchinhgiua($image, $fontsize, $y, $textColor, $font, $text)
    {
        $fontSize = (int) $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $imageWidth = imagesx($image);
        $x = (int) (($imageWidth - $textWidth) / 2);
        $y = (int) $y;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }

    function canletrai($image, $fontsize, $y, $textColor, $font, $text, $x_tcb)
    {
        $fontSize = (int) $fontsize;
        $x = (int) $x_tcb;
        $y = (int) $y;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    function canchinhphai_nh($image, $fontSize, $y, $textColor, $font, $text, $lineHeight = 1.2, $defaultMaxCharsPerLine = 1)
    {
        $imageWidth = imagesx($image);
        $textLength = strlen($text);
        if ($textLength > 15) {
            $maxCharsPerLine = 20; 
        } else {
            $maxCharsPerLine = $defaultMaxCharsPerLine;
        }
        $lines = explode("\n", wordwrap($text, $maxCharsPerLine, "\n"));
        for ($index = 0; $index < min(2, count($lines)); $index++) {
            $line = $lines[$index];
            $textBoundingBox = imagettfbbox($fontSize, 0, $font, $line);
            $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
            $x = $imageWidth - $textWidth - 98;
            imagettftext($image, (int)$fontSize, 0, (int)$x, (int)($y + ($index * $fontSize * $lineHeight)), $textColor, $font, $line);
        }
    }
    function canchinhphai_noidung($image, $fontSize, $y, $textColor, $font, $text, $lineHeight = 1.2, $defaultMaxCharsPerLine = 1)
    {
        $imageWidth = imagesx($image);
        $textLength = strlen($text);
        if ($textLength > 15) {
            $maxCharsPerLine = 15; 
        } else {
            $maxCharsPerLine = $defaultMaxCharsPerLine;
        }
        $lines = explode("\n", wordwrap($text, $maxCharsPerLine, "\n"));
        for ($index = 0; $index < min(2, count($lines)); $index++) {
            $line = $lines[$index];
            $textBoundingBox = imagettfbbox($fontSize, 0, $font, $line);
            $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
            $x = $imageWidth - $textWidth - 98;
            imagettftext($image, (int)$fontSize, 0, (int)$x, (int)($y + ($index * $fontSize * $lineHeight)), $textColor, $font, $line);
        }
    }
    $textBox = imagettfbbox(46, 0, $fontPath.'acb/UTM HelveBold.ttf', FormatNumber::TD($sotienchuyen));
    $vndBox = imagettfbbox(26, 0, $fontPath.'acb/NivaSmallCaps-Light.ttf', 'VND');
    $textWidth = $textBox[2] - $textBox[0];
    $vndWidth = $vndBox[2] - $vndBox[0];
    $xAmount = round((imagesx($image) - $textWidth - $vndWidth - 15) / 2);
    $yAmount = 525;
    $xVND = round($xAmount + $textWidth + 15);
    $yVND = 495;
    canchinhgiua($image, 60, 590, imagecolorallocate($image, 242,182,50), $fontPath.'Orion/oriond.ttf', FormatNumber::TD($sotienchuyen, 2). ' VND');
    canchinhgiua($image, 34, 670, imagecolorallocate($image, 181,181,183), $fontPath.'Orion/oriond.ttf', $thoigianchuyen);
    canchinhphai1($image, 38, 1045, imagecolorallocate($image, 255, 255, 255), $fontPath.'Orion/oriond.ttf', $tennguoinhan);
    canchinhphai($image, 38, 930, imagecolorallocate($image, 255, 255, 255), $fontPath.'Orion/oriond.ttf', $stknhan);
    //canletrai($image, 39, 90, imagecolorallocate($image, 255, 255, 255), $fontPath.'common/San Francisco/SanFranciscoDisplay-Semibold.otf', $thoigiantrendt, 100);
    canchinhphai($image, 34, 1550, imagecolorallocate($image, 255, 255, 255), $fontPath.'Orion/oriond.ttf', $noidungchuyen);
    canchinhphai_nh($image, 34, 1340, imagecolorallocate($image, 255, 255, 255), $fontPath.'SVN-Gilroy/SVN-Gilroy Bold.woff', $nganhangnhan,1.7);
    canchinhphai($image, 38, 1965, imagecolorallocate($image, 255, 255, 255), $fontPath.'Orion/oriond.ttf', $mgd);
    //canchinhphai($image, 33, 2277, imagecolorallocate($image, 255, 255, 255), $fontPath.'Orion/oriond.ttf', 'Thành công');
    //canchinhphai($image, 34, 1860, imagecolorallocate($image, 255, 255, 255), $fontPath.'SVN-Gilroy/SVN-Gilroy Bold.woff','Người chuyển trả phí');
    //canchinhphai($image, 34, 1953, imagecolorallocate($image, 255, 255, 255), $fontPath.'Orion/oriond.ttf', '0');

    //CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"],$iconDynamicsIsland);
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);
    $namebill = ['Bacabank','Chuyển Khoản'];
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php';
}
