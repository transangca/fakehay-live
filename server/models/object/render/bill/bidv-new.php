<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'bidv-new') {
    $tenNguoiNhan = $_POST['tennguoinhan'] ?? ''; 
    $stk = FormatNumber::PREG($_POST["stk"]);
    $sotienchuyen = FormatNumber::PREG($_POST["sotienchuyen"]);
    $thoigianchuyen = $_POST["thoigianchuyen"];
    $thoigiantrendt = $_POST["thoigiantrendt"];
    $mathamchieu = $_POST["mathamchieu"];
    $bank_nhan = $_POST["bank_nhan"];
    $noidungchuyen = $_POST["noidungchuyen"];
    $code = $_POST["code"] ?? ''; 
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    $themeDisplay ='light';
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/bidv-new.png';
    $image = imagecreatefrompng($phoiBank);
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/bill-settings/light.php';
    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image);
    }    
    function canchinhphai($image, $fontsize, $y, $textColor, $font, $text, $customX = null)
    {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $imageWidth = imagesx($image);
        if ($customX) {
            $x = $imageWidth - $textWidth - 354;
        } else {
            $x = ($customX == null) ? ($imageWidth - $textWidth - 240) : $customX;
        }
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
    function canlephai($image, $fontsize, $y, $textColor, $font, $text, $wrap = false) {
        $fontSize = $fontsize;
        $maxWidth = imagesx($image) - 730;
        $x = 624;
        if ($wrap) {
            $words = explode(' ', $text);
            $line = '';
            $yOffset = 0;
            foreach ($words as $word) {
                $testLine = $line.($line ? ' ' : '').$word;
                $textBoundingBox = imagettfbbox($fontSize, 0, $font, $testLine);
                $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
                if ($textWidth > $maxWidth) {
                    imagettftext($image, $fontSize, 0, $x, $y + $yOffset, $textColor, $font, $line);
                    $line = $word;
                    $yOffset += 50;
                } else {
                    $line = $testLine;
                }
            }
            if ($line) {
                imagettftext($image, $fontSize, 0, $x, $y + $yOffset, $textColor, $font, $line);
            }
            return $yOffset + 50; 
        } else {
            $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
            $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
            if ($textWidth + $x > imagesx($image)) {
                $x = 443;
            }
            imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
            return 48;
        }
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
    function BIDV($image, $fontsize, $startY, $BIDV, $maxLines = 5)
    {
        extract($GLOBALS);
        $imageWidth = imagesx($image);
        $fontSize = (int)$fontsize;
        $lines = [];
        $currentLine = '';
        $currentLineParts = [];
        foreach ($BIDV as $part) {
            $words = preg_split('/(\s+)/u', $part['text'], -1, PREG_SPLIT_DELIM_CAPTURE);
            foreach ($words as $word) {
                $testLine = $currentLine.$word;
                $box = imagettfbbox($fontSize, 0, $part['font'], $testLine);
                $textWidth = $box[2] - $box[0];
                if ($textWidth > $imageWidth - 150) {
                    $lines[] = $currentLineParts;
    
                    if (count($lines) >= $maxLines) {
                        break 2;
                    }
                    $currentLine = $word;
                    $currentLineParts = [[
                        'text' => $word,
                        'font' => $part['font'],
                        'color' => $part['color'],
                    ]];
                } else {
                    $currentLine .= $word;
                    $currentLineParts[] = [
                        'text' => $word,
                        'font' => $part['font'],
                        'color' => $part['color'],
                    ];
                }
            }
        }
    
        if (count($lines) < $maxLines) {
            $lines[] = $currentLineParts;
        }
        foreach ($lines as $i => $lineParts) {
            $lineWidth = 0;
            $wordCount = count($lineParts);
            foreach ($lineParts as $part) {
                $box = imagettfbbox($fontSize, 0, $part['font'], $part['text']);
                $lineWidth += $box[2] - $box[0];
            }
            $spaceBetweenWords = 1; 
            $x = (imagesx($image) - $lineWidth) / 2;
            $y = $startY + $i * ($fontSize + 38);
    
            $currentX = $x;
    
            foreach ($lineParts as $j => $part) {
                if ($part['text'] === '/') {
                    $currentX += 1.8; 
                }
                imagettftext($image, $fontSize, 0, (int)$currentX, (int)$y, $part['color'], $part['font'], $part['text']);
                $box = imagettfbbox($fontSize, 0, $part['font'], $part['text']);
                $currentX += $box[2] - $box[0];
    
                if ($part['text'] === '/') {
                    $currentX += 5;
                }
                $currentX += $spaceBetweenWords;  
            }
        }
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

    $icon = imagescale($icon, 40, 40);
    $x = $shb ? 245 - (73 + 25) / 2 - 30 : 270 - (73 + 25) / 2 - 30;
    imagecopy($image, $icon, (int)$x, $iconY, 0, 0, 40, 40);
    imagedestroy($icon);
    }
    function drawBankName($image, $text, $font, $size, $color, $x, $y) {
        imagettftext($image, $size, 0, $x, $y, $color, $font, $text);
    }
    $bankMap = [
    'NHTMCP CONG THUONG VN' => ['code' => 'VIETINBANK', 'code1' => 'VIETINBANK'],
    'NHTMCP NGOAI THUONG VN' => ['code' => 'VCB', 'code1' => 'Vietcombank'],
    'NHTMCP KY THUONG VN' => ['code' => 'TCB', 'code1' => 'Techcombank'],
    'NHTMCP DAU TU VA PHAT TRIEN VN' => ['code' => 'BIDV', 'code1' => 'BIDV'],
    'NGAN HANG NN&PTNT VN' => ['code' => 'VARB', 'code1' => 'Agribank'],
    'NHTMCP SAI GON THUONG TIN' => ['code' => 'STB', 'code1' => 'Sacombank'],
    'NHTMCP A CHAU' => ['code' => 'ACBBANK', 'code1' => 'ACB'],
    'NHTMCP QUAN DOI' => ['code' => 'MB', 'code1' => 'MBbank'],
    'NHTMCP TIEN PHONG' => ['code' => 'TPB', 'code1' => 'TPBank'],
    'NHTMCP QUOC TE VN' => ['code' => 'VIB', 'code1' => 'VIB'],
    'NHTMCP VIET NAM THINH VUONG' => ['code' => 'VPB', 'code1' => 'VPbank'],
    'NHTMCP SAIGON - HA NOI' => ['code' => 'SHB', 'code1' => 'SHB'],
    'NHTMCP PHUONG DONG' => ['code' => 'OCB', 'code1' => 'ocb-bank'],
    'NHTMCP NAM A' => ['code' => 'NAB', 'code1' => 'NAB'],
    'NHTMCP QUOC TE VIET NAM' => ['code' => 'VIB', 'code1' => 'VIB'],
    ];

    $bank_nhan = $_POST["bank_nhan"];
    $code = $bankMap[$bank_nhan]['code'] ?? '';
    $code1 = $bankMap[$bank_nhan]['code1'] ?? '';
    if (empty($code)) {
    error_log("⚠️ Không tìm thấy mã ngân hàng cho: '$bank_nhan'");
    }
    function removeAccentsAndToUpper($string) {
    if ($string === null) return '';
    $string = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
    return strtoupper($string);
    }
    function canletrai($image, $fontsize, $y, $textColor, $font, $text, $x_tcb)
    {
        $fontSize = (int) $fontsize;
        $x = (int) $x_tcb;
        $y = (int) $y;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    $words2s = explode(' ', removeAccentsAndToUpper($_POST['name_nhan']));
    if (count($words2s) <= 4) {
    } else {
    $middleIndex = ceil(count($words2s) / 2);
    $firstPart = implode(' ', array_slice($words2s, 0, $middleIndex));
    }
    $nameNhan = removeAccentsAndToUpper($_POST['tennguoinhan'] ?? '');
    $maxCharsPerLine = 24;
    if (strlen($nameNhan) <= $maxCharsPerLine) {
    canletrai($image, 39, 9999, imagecolorallocate($image, 39, 38, 100), $fontPath . '/Be_Vietnam_Pro/BeVietnamPro-Regular.ttf', $nameNhan, 270);
    } else {
    $firstLine = substr($nameNhan, 0, strrpos(substr($nameNhan, 0, $maxCharsPerLine), ' ')); 
    $secondLine = trim(substr($nameNhan, strlen($firstLine)));
    canletrai($image, 39, 99999, imagecolorallocate($image, 39, 38, 100), $fontPath . '/Be_Vietnam_Pro/BeVietnamPro-Regular.ttf', $firstLine, 270);
    canletrai($image, 39, 9999, imagecolorallocate($image, 39, 38, 100), $fontPath . '/Be_Vietnam_Pro/BeVietnamPro-Regular.ttf', $secondLine, 270);
    }
    $noidung = $_POST['noidungchuyen']; 
    $words = explode(' ', $noidung); 
    if (strlen($noidung) <= 36) {
    imagettftext($image, 38, 0, 99, 1383, imagecolorallocate($image, 29, 29, 29), $fontPath . 'common/Mulish/timebill.ttf', $noidung);
    } else {
    $firstPart = substr($noidung, 0, 36); 
    $secondPart = substr($noidung, 36);
    imagettftext($image, 38, 0, 99, 1360, imagecolorallocate($image, 29, 29, 29), $fontPath . 'common/Mulish/timebill.ttf', $firstPart);
    imagettftext($image, 37, 0, 99, 1430, imagecolorallocate($image, 29, 29, 29), $fontPath . 'common/Mulish/timebill.ttf', $secondPart);
    }
    canletrai($image, 34, 1553, imagecolorallocate($image, 29, 29, 29), $fontPath . 'common/Mulish/timebill.ttf', $_POST['mathamchieu'], 110);
    canletrai($image, 39, 914, imagecolorallocate($image, 29, 29, 29), $fontPath . 'common/Mulish/Kinetika-SemiBold.ttf', removeAccentsAndToUpper($_POST['name_nhan']), 210);
    canletrai($image, 34, 1000, imagecolorallocate($image, 29, 29, 29), $fontPath . 'common/Mulish/chuan.ttf', $_POST['stk'], 320);
    imagettftext($image, 36, 0, 98, 766, imagecolorallocate($image, 100, 99, 107), $fontPath . 'common/Mulish/timebill.ttf', $_POST['thoigianchuyen']);
    canletrai($image, 34, 1073, imagecolorallocate($image, 29, 29, 29), $fontPath . 'common/Mulish/Kinetika-SemiBold.ttf', removeAccentsAndToUpper($_POST['bank_nhan']), 250);
    $bidv = false;
    drawBankIcon($image, $code, $bidv, $bidv ? 500 : 1038);

    if (count($words) <= 4) {
    } else {
    }
    imagettftext($image, 43, 0, 130, 110, imagecolorallocate($image, 248, 254, 252), $fontPath.'common/San Francisco/SanFranciscoText-Semibold.otf', $thoigiantrendt);

    $soTienRaw = $_POST['sotienchuyen'] ?? '0';
    $soTienClean = str_replace(',', '', $soTienRaw);
    $soTien = floatval($soTienClean);
    $soTienFormatted = number_format($soTien, 0, ',', ',');
    $currency = 'VND';

    $fontDigit = $fontPath.'common/Mulish/chuan.ttf';
    $fontComma = $fontPath.'common/Mulish/ARIALBD.TTF';
    $fontCurrency = $fontDigit;

    $fontSizeDigit = 80;
    $fontSizeCurrency = 32;
    $y = 686;
    $x = 95;
    $color = imagecolorallocate($image, 9, 72, 63);

    for ($i = 0; $i < strlen($soTienFormatted); $i++) {
    $char = $soTienFormatted[$i];
    $font = ($char === ',') ? $fontComma : $fontDigit;
    $fontSize = $fontSizeDigit;

    $bbox = imagettfbbox($fontSize, 0, $font, $char);
    $charWidth = $bbox[2] - $bbox[0];

    imagettftext($image, $fontSize, 0, $x, $y, $color, $font, $char);
    $x += $charWidth + 2; 
    }
    imagettftext($image, $fontSizeCurrency, 0, $x + 15, $y - 3, $color, $fontCurrency, $currency);
    imagettftext($image, $fontSizeCurrency, 0, $x + 15, $y - 3, $color, $fontCurrency, $currency);
    if (count($words) <= 6) {
    } else {
    $middleIndex = ceil(count($words) / 2);
    $firstPart = implode(' ', array_slice($words, 0, $middleIndex));
    $secondPart = implode(' ', array_slice($words, $middleIndex));
     
    }
    CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"],$iconDynamicsIsland);
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);
    $namebill = ['BIDV-New','Chuyển Khoản'];
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php';
}
