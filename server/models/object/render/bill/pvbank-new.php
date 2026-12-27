<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'pvbank-new') {
    $tennguoinhan = $_POST["tennguoinhan"];
    $stk = $_POST["stk"];
    $sotienchuyen = FormatNumber::PREG($_POST["sotienchuyen"]);
    $nganhangnhan = $_POST["nganhangnhan"];
    $thoigianchuyen = $_POST["thoigianchuyen"];
    $thoigiantrendt = $_POST["thoigiantrendt"];
    $magiaodich = $_POST["magiaodich"];
    $noidungchuyen = $_POST["noidungchuyen"];
    $gd = FormatNumber::PREG($_POST["gd"]);
    $convertGD = [
        1 => ['themeName' => 'pvcombanklight', 'themeDisplay' => 'dark', 'colorMoney' => '0,0,0', 'colorContent' => '0,0,0'],
        2 => ['themeName' => 'pvcombankdark', 'themeDisplay' => 'light', 'colorMoney' => '255,255,255', 'colorContent' => '255,255,255'],
    ];
    $gdData = $convertGD[$gd] ?? [
        'themeName' => 'pvbcombanklight',
        'themeDisplay' => 'dark',
        'colorMoney' => '0,0,0',
        'colorContent' => '0,0,0'
    ];
    $themeName = $gdData['themeName'];
    $themeDisplay = $gdData['themeDisplay'];
    list($rMoney, $gMoney, $bMoney) = explode(',', $gdData['colorMoney']);
    list($rContent, $gContent, $bContent) = explode(',', $gdData['colorContent']);
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/'.$themeName.'.png';
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    $iconBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/icon/bank/'.$nganhangnhan.'.png';
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/bill-settings/'.$themeDisplay.'.php';
    $image = imagecreatefrompng($phoiBank);
    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image,1,30);
    }    
    if (!file_exists($iconBank)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Ngân hàng nhận không hợp lệ."]));
    } else {
        function canchinhphai($image, $fontsize, $y, $textColor, $font, $text, $customX = 98)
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
            $fontSize = $fontsize;
            $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
            $textWidth = (int) ($textBoundingBox[2] - $textBoundingBox[0]);
            $imageWidth = imagesx($image);
            $x = (int) (($imageWidth - $textWidth) / 2);
            imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
        }

        function canletrai($image, $fontsize, $y, $textColor, $font, $text) {
        $fontSize = $fontsize;
        $x = 99;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
        }
        function canbentrai($image, $fontsize, $y, $textColor, $font, $text, $leftPadding = 145)
        {
            $fontSize = $fontsize;
            $x = $leftPadding; 
            imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
        }
        function canbentrai_nganhang($image, $y, $textColor, $font, $iconBank, $name_bank, $fontSize, $iconOffsetY = 10, $leftPadding = 90)
        {
            $icon = imagecreatefrompng($iconBank);
            list($iconWidth, $iconHeight) = ($name_bank === 'ACB') ? [89, 89] : [73, 73];
            $resizedIcon = imagecreatetruecolor($iconWidth, $iconHeight);
            imagealphablending($resizedIcon, false);
            imagesavealpha($resizedIcon, true);
            imagecopyresampled(
                $resizedIcon,
                $icon,
                0, 0, 0, 0,
                $iconWidth, $iconHeight,
                imagesx($icon), imagesy($icon)
            );
            $x = $leftPadding;
            $iconY = $y - $iconHeight + $iconOffsetY;
            imagecopy($image, $resizedIcon, round($x), round($iconY), 0, 0, $iconWidth, $iconHeight);
            $textX = round($x + $iconWidth + 25); 
            imagettftext($image, $fontSize, 0, $textX, round($y), $textColor, $font, $name_bank);
            imagedestroy($icon);
            imagedestroy($resizedIcon);
        }

        $mbbank = [
            'vietinbank' => 'Vietinbank',
            'vietcombank' => 'Vietcombank',
            'techcombank' => 'Techcombank',
            'acbbank' => 'AB Bank',
            'agribank' => 'Agribank',
            'bidv' => 'BIDV',
            'sacombank' => 'Sacombank',
            'mbbank' => 'MB Bank',
            'namabank' => 'Namabank',
            'dongabank' => 'Dongabank',
            'ocb' => 'OCB',
            'tpbank' => 'TP Bank',
            'vpbank' => 'VP Bank',
            'sgb' => 'Saigonbank',
            'vib' => 'VIB',
            'seabank' => 'Seabank',
        ];
        $name_bank = isset($mbbank[$nganhangnhan]) ? $mbbank[$nganhangnhan] : ucfirst($nganhangnhan);
       function sotien($image, $fontSize, $y, $textColor, $font, $text, $currencyFontSize, $currencyColor, $currencyFont) {
        $parts = explode(' ₫', $text);
        $numberText = $parts[0];
        $currencyText = ' ₫';
        $numberBox = imagettfbbox($fontSize, 0, $font, $numberText);
        $numberWidth = $numberBox[2] - $numberBox[0];
        $currencyBox = imagettfbbox($currencyFontSize, 0, $currencyFont, $currencyText);
        $currencyWidth = $currencyBox[2] - $currencyBox[0];

        $totalWidth = $numberWidth + 5 + $currencyWidth;
        $imageWidth = imagesx($image);
        $startX = (int)(($imageWidth - $totalWidth) / 2);
        $currencyX = (int)($startX + $numberWidth + 9);
        $currencyYOffset = 15;
        imagettftext($image, $fontSize, 0, $startX, (int)$y, $textColor, $font, $numberText);
        imagettftext(
            $image,
            $currencyFontSize,
            0,
            $currencyX,
            (int)($y - $currencyYOffset),
            $currencyColor,
            $currencyFont,
            $currencyText
        );
    }  
    function canletrai2($image, $fontsize, $y, $textColor, $font, $text) {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $x = 645;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
        canletrai($image, 42, 105, imagecolorallocate($image, $rContent, $gContent, $bContent), $fontPath . 'common/San Francisco/SanFranciscoDisplay-Semibold.otf', $thoigiantrendt,136);
        // canchinhgiua($image, 75, 840, imagecolorallocate($image, 0,0,0), $fontPath.'common/San Francisco/SanFranciscoDisplay-Semibold.otf', FormatNumber::TD($sotienchuyen, 2).' đ');
        sotien($image, 75, 840,imagecolorallocate($image, $rMoney, $gMoney, $bMoney),$fontPath . 'common/San Francisco/SanFranciscoDisplay-Semibold.otf',number_format($sotienchuyen, 0, ',', ',') . ' ₫', 45,imagecolorallocate($image, $rContent, $gContent, $bContent),$fontPath . 'common/San Francisco/SanFranciscoDisplay-Semibold.otf');
        canchinhgiua($image, 34, 920, imagecolorallocate($image, 95, 102, 116), $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', $thoigianchuyen);
        canletrai($image, 40, 1115, imagecolorallocate($image, $rContent, $gContent, $bContent), $fontPath.'common/San Francisco/SanFranciscoText-Medium.otf', $tennguoinhan);
        canbentrai_nganhang($image, 1315, imagecolorallocate($image, $rContent, $gContent, $bContent), $fontPath.'common/San Francisco/SanFranciscoText-Medium.otf', $iconBank, $name_bank, 38, $name_bank === 'ACB' ? 25 :17);
        canletrai2($image, 36, 1305, imagecolorallocate($image, $rContent, $gContent, $bContent), $fontPath.'common/San Francisco/SanFranciscoText-Medium.otf', $stk);
        canletrai($image, 36, 1540, imagecolorallocate($image, $rContent, $gContent, $bContent), $fontPath.'common/San Francisco/SanFranciscoText-Medium.otf', $noidungchuyen);
        canletrai($image, 36, 1730, imagecolorallocate($image, $rContent, $gContent, $bContent), $fontPath.'common/San Francisco/SanFranciscoText-Medium.otf', $magiaodich);
        canletrai($image, 36, 1915, imagecolorallocate($image, $rContent, $gContent, $bContent), $fontPath . 'common/San Francisco/SanFranciscoText-Medium.otf', "Chuyển nhanh Napas");
        CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"],$iconDynamicsIsland);
        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        $base64 = base64_encode($imageData);
        imagedestroy($image);
        $namebill = ['PVBank-New','Chuyển Khoản'];
        require($_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php');
    }
}