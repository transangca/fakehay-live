<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'fake-bambo') {
    $ten = $_POST["ten"];
    $maso = $_POST["maso"];
    $madatcho = $_POST["madatcho"];
    $giobay = $_POST["giobay"];
    $gioden = $_POST["gioden"];
    $ngaybay = $_POST["ngaybay"];
    $ditu = $_POST["ditu"];
    $chuyenbay = $_POST["chuyenbay"];
    $den = $_POST["den"];
    $hanhly = $_POST["hanhly"];
    $tel = $_POST["tel"];
    // $stk = FormatNumber::PREG($_POST["stk"]);
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/giay-to/velenmaybay/bambo.png';
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    $image = imagecreatefrompng($phoiBank);
    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image);
    }    
    function canchinhphai($image, $fontsize, $y, $textColor, $font, $text, $customX = null)
    {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $imageWidth = imagesx($image);
        $x = ($customX === null) ? ($imageWidth - $textWidth - 96) : $customX;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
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

    function canletraigpkd(
    $image, 
    $fontsize, 
    $y, 
    $textColor, 
    $font, 
    $text, 
    $x_tcb
) {
    $fontSize = (int) $fontsize;
    $x        = (int) $x_tcb;
    $y        = (int) $y;

    imagettftext(
        $image, 
        $fontSize, 
        0, 
        $x, 
        $y, 
        $textColor, 
        $font, 
        $text
    );
}

    // function canchinhphai_noidung($image, $fontSize, $y, $textColor, $font, $text, $lineHeight = 1.2)
    // {
    //     $lines = explode("\n", $text);
    //     $imageWidth = imagesx($image);
    //     for ($index = 0; $index < min(2, count($lines)); $index++) {
    //         $line = $lines[$index];
    //         $textBoundingBox = imagettfbbox($fontSize, 0, $font, $line);
    //         $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
    //         $x = $imageWidth - $textWidth - 85;

    //         imagettftext($image, (int) $fontSize, 0, (int) $x, (int) ($y + ($index * $fontSize * $lineHeight)), $textColor, $font, $line);
    //     }
    // }
    // // $textBox = imagettfbbox(46, 0, $fontPath.'acb/UTM HelveBold.ttf', FormatNumber::TD($sotienchuyen));
    // $vndBox = imagettfbbox(26, 0, $fontPath.'acb/NivaSmallCaps-Light.ttf', 'VND');
    // $textWidth = $textBox[2] - $textBox[0];
    // $vndWidth = $vndBox[2] - $vndBox[0];
    // $xAmount = round((imagesx($image) - $textWidth - $vndWidth - 15) / 2);
    // $yAmount = 525;
    // $xVND = round($xAmount + $textWidth + 15);
    // $yVND = 495;
    function drawWrappedText(
    $image, 
    $fontSize, 
    $startY, 
    $lineHeight, 
    $textColor, 
    $fontPath, 
    $text, 
    $maxWidth, 
    $x
) {
    $words = explode(' ', $text);
    $line = '';
    $y = (int) $startY;

    foreach ($words as $word) {
        $testLine = $line . ' ' . $word;
        $bbox = imagettfbbox($fontSize, 0, $fontPath, $testLine);
        $lineWidth = $bbox[2] - $bbox[0];

        if ($lineWidth > $maxWidth && $line !== '') {
            imagettftext($image, $fontSize, 0, (int)$x, $y, $textColor, $fontPath, trim($line));
            $line = $word;
            $y += (int) round($fontSize * $lineHeight);
        } else {
            $line = $testLine;
        }
    }

    // Dòng cuối cùng
    if ($line !== '') {
        imagettftext($image, $fontSize, 0, (int)$x, $y, $textColor, $fontPath, trim($line));
    }
}
    $ditu = mb_convert_encoding($ditu, 'UTF-8');
    
    canchinhphai($image, 14, 150, imagecolorallocate($image, 0,0,0), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', '1. '.$ten.' /'.$maso, 10);
    canchinhphai($image, 20, 158, imagecolorallocate($image, 215, 14, 24), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $madatcho, 430);
    canchinhphai($image, 14, 235, imagecolorallocate($image, 215, 14, 24), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $chuyenbay, 465);
    canchinhphai($image, 14, 268, imagecolorallocate($image, 97, 120, 154), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $ditu, 465);
    canchinhphai($image, 14, 302, imagecolorallocate($image, 97, 120, 154), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $den, 465);
    canchinhphai($image, 14, 336, imagecolorallocate($image, 97, 120, 154), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $giobay, 465);
    canchinhphai($image, 14, 369, imagecolorallocate($image, 97, 120, 154), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $gioden, 465);
    canchinhphai($image, 14, 236, imagecolorallocate($image, 215, 14, 24), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $ngaybay, 775);
    canchinhphai($image, 14, 268, imagecolorallocate($image, 215, 14, 24), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $hanhly.'KG', 944);
    canchinhphai($image, 14, 439, imagecolorallocate($image, 38, 38, 38), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $tel, 68);
    
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);
    $namebill = ['Vé Lên Máy Bay','Giấy tờ'];
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php';
    if (!isset($user['rank']) || !in_array($user['rank'], ['admin', 'leader'])) {
    $requiredVIP = intval(preg_replace('/\D/', '', $TD->Setting('giataogiayto') ?? ''));
    $currentVIP = intval(preg_replace('/\D/', '', $plans->TD('tengoi', $taikhoan) ?? ''));
        if ($requiredVIP > 0 && $currentVIP < $requiredVIP) {
            $action = ($currentVIP === 0) ? "mua" : "tối thiểu";
            die(JSON_FORMATTER([
                "status" => -1,
                "msg" => "Vui lòng $action gói " . strtoupper($TD->Setting('giataogiayto')) . " để sử dụng tính năng fake vé máy bay!",
            ]));
        }
    }
}
