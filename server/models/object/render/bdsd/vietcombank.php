<?php
use LavenderFakebill\Models\Object\Render\Watermark;

if (isset($_POST['action']) && $_POST['action'] === 'bdsd-vietcombank') {
    $stk = FormatNumber::PREG($_POST["stk"]);
    $ctkchuyen = trim($_POST["ctk-chuyen"]);
    $thoigiantrendt = $_POST["thoigiantrendt"];
    // === BDSD 1 === //
    $sotiengd = FormatNumber::PREG($_POST["sotiengd"]);
    $soduchinh = $_POST["soduchinh"];
    $phuongthuc = $_POST["phuongthuc"];
    $ctknhan = trim($_POST["ctk-nhan"]);
    $stknhan = trim($_POST["stk-nhan"]);
    $magiaodich = $_POST["magiaodich"];
    $thoigianchuyen = $_POST["thoigianchuyen"];
    $noidungchuyen = $_POST["noidungchuyen"];
    $time = $_POST["time"];
    // === BDSD 2 === //
    $sotiengd2 = FormatNumber::PREG($_POST["sotiengd2"]);
    $soduchinh2 = $_POST["soduchinh2"];
    $phuongthuc2 = $_POST["phuongthuc2"];
    $ctknhan2 = trim($_POST["ctk-nhan2"]);
    $stknhan2 = trim($_POST["stk-nhan2"]);
    $magiaodich2 = $_POST["magiaodich2"];
    $thoigianchuyen2 = $_POST["thoigianchuyen2"];
    $noidungchuyen2 = $_POST["noidungchuyen2"];
    $time2 = $_POST["time2"];
    // === BDSD 3 === //
    $sotiengd3 = FormatNumber::PREG($_POST["sotiengd3"]);
    $soduchinh3 = $_POST["soduchinh3"];
    $phuongthuc3 = $_POST["phuongthuc3"];
    $ctknhan3 = trim($_POST["ctk-nhan3"]);
    $stknhan3 = trim($_POST["stk-nhan3"]);
    $magiaodich3 = $_POST["magiaodich3"];
    $thoigianchuyen3 = $_POST["thoigianchuyen3"];
    $noidungchuyen3 = $_POST["noidungchuyen3"];
    $time3 = $_POST["time3"];
    // === BDSD 4 === //
    $sotiengd4 = FormatNumber::PREG($_POST["sotiengd4"]);
    $soduchinh4 = $_POST["soduchinh4"];
    $phuongthuc4 = $_POST["phuongthuc4"];
    $ctknhan4 = trim($_POST["ctk-nhan4"]);
    $stknhan4 = trim($_POST["stk-nhan4"]);
    $magiaodich4 = $_POST["magiaodich4"];
    $thoigianchuyen4 = $_POST["thoigianchuyen4"];
    $noidungchuyen4 = $_POST["noidungchuyen4"];
    $time4 = $_POST["time4"];
    // === BDSD 5 === //
    $sotiengd5 = FormatNumber::PREG($_POST["sotiengd5"]);
    $soduchinh5 = $_POST["soduchinh5"];
    $phuongthuc5 = $_POST["phuongthuc5"];
    $ctknhan5 = trim($_POST["ctk-nhan5"]);
    $stknhan5 = trim($_POST["stk-nhan5"]);
    $magiaodich5 = $_POST["magiaodich5"];
    $thoigianchuyen5 = $_POST["thoigianchuyen5"];
    $noidungchuyen5 = $_POST["noidungchuyen5"];
    $time5 = $_POST["time5"];
    
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/bdsd/vietcombank/vietcombank-phoi.png';
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    $image = imagecreatefrompng($phoiBank);

    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/bill-settings/dark.php';

    // ====== Hàm hỗ trợ ======

    // Viết chữ xuống dòng nếu quá dài
    function BDSD($image, $text, $x, $y, $fontSize, $fontFile, $color, $margin, $maxLines = 4) {
    $imageWidth = imagesx($image);
    $maxLineWidth = $imageWidth - 3 * $margin;

    // Tách từ, loại các khoảng trắng thừa
    $words = preg_split('/\s+/', trim($text));
    $n = count($words);
    if ($n === 0) return;

    $lines = [];
    $wordIndex = 0;

    for ($lineNum = 0; $lineNum < $maxLines; $lineNum++) {
        if ($wordIndex >= $n) break; // hết từ rồi

        $currentLine = '';

        // Nối từ vào dòng hiện tại cho đến khi đầy hoặc hết từ
        while ($wordIndex < $n) {
            $word = $words[$wordIndex];
            $testLine = ($currentLine === '') ? $word : ($currentLine . ' ' . $word);
            $box = imagettfbbox($fontSize, 0, $fontFile, $testLine);
            $textWidth = $box[2] - $box[0];

            if ($textWidth <= $maxLineWidth) {
                // vẫn vừa -> nhận từ này
                $currentLine = $testLine;
                $wordIndex++;
            } else {
                // không vừa
                if ($currentLine === '') {
                    // một từ dài hơn 1 dòng: cố gắng lấy phần ký tự vừa khung
                    $part = '';
                    $len = mb_strlen($word);
                    for ($k = 0; $k < $len; $k++) {
                        $candidate = $part . mb_substr($word, $k, 1);
                        $tb2 = imagettfbbox($fontSize, 0, $fontFile, $candidate);
                        if (($tb2[2] - $tb2[0]) > $maxLineWidth) break;
                        $part = $candidate;
                    }
                    if ($part === '') {
                        // không lấy được ký tự nào (rất hiếm) -> đặt nguyên từ (có thể tràn)
                        $currentLine = $word;
                        $wordIndex++;
                    } else {
                        $currentLine = $part;
                        // đưa phần còn lại của từ vào mảng words ngay sau vị trí hiện tại
                        $remainder = mb_substr($word, mb_strlen($part));
                        if ($remainder !== '') {
                            array_splice($words, $wordIndex + 1, 0, [$remainder]);
                            $n = count($words);
                        }
                        $wordIndex++;
                    }
                }
                // đã đầy dòng -> dừng thêm từ vào currentLine
                break;
            }
        }

        $lines[] = $currentLine;

        // Nếu đây là dòng cuối cùng cho phép mà vẫn còn từ thừa => thêm "..." rồi dừng
        if ($lineNum === $maxLines - 1 && $wordIndex < $n) {
            $lastLine = $lines[$lineNum];
            // cắt bớt ký tự cho vừa với "..."
            while (true) {
                $tb = imagettfbbox($fontSize, 0, $fontFile, $lastLine . '...');
                $w = $tb[2] - $tb[0];
                if ($w <= $maxLineWidth) break;
                if (mb_strlen($lastLine) === 0) break;
                $lastLine = mb_substr($lastLine, 0, -1);
            }
            $lines[$lineNum] = $lastLine . '...';
            break;
        }
    }

    // Vẽ từng dòng lên ảnh
    foreach ($lines as $line) {
        imagettftext($image, $fontSize, 0, intval($x), intval($y), $color, $fontFile, $line);
        $y += intval($fontSize * 1.7);
    }
}

    // Viết chữ căn lề trái (mobile banking)
    function canletraibdsdvcb($image, $fontsize, $y, $textColor, $font, $text, $x_tcb) {
        $fontSize = $fontsize;
        $lines = explode('<br>', $text);
        $lineHeight = $fontsize * 1.5;
        foreach ($lines as $i => $line) {
            $yOffset = $y + ($i * $lineHeight);
            imagettftext($image, $fontSize, 0, $x_tcb, $yOffset, $textColor, $font, $line);
        }
    }

    // Thêm ảnh con với tọa độ x,y
    function addOverlay($image, $overlayPath, $x, $y, $scale = 1) {
        if (!file_exists($overlayPath)) return $image;
        $overlay = imagecreatefrompng($overlayPath);
        $ow = imagesx($overlay);
        $oh = imagesy($overlay);

        // Resize nếu cần
        if ($scale != 1) {
            $newW = intval($ow * $scale);
            $newH = intval($oh * $scale);
            $tmp = imagecreatetruecolor($newW, $newH);
            imagealphablending($tmp, false);
            imagesavealpha($tmp, true);
            imagecopyresampled($tmp, $overlay, 0, 0, 0, 0, $newW, $newH, $ow, $oh);
            imagedestroy($overlay);
            $overlay = $tmp;
            $ow = $newW;
            $oh = $newH;
        }

        imagecopy($image, $overlay, $x, $y, 0, 0, $ow, $oh);
        imagedestroy($overlay);
        return $image;
    }

    // Thêm ảnh con căn giữa ngang, chỉ chỉnh Y
    function addOverlayCenterX($image, $overlayPath, $y, $scale = 1) {
        if (!file_exists($overlayPath)) return $image;
        $overlay = imagecreatefrompng($overlayPath);
        $ow = imagesx($overlay);
        $oh = imagesy($overlay);

        // Resize nếu cần
        if ($scale != 1) {
            $newW = intval($ow * $scale);
            $newH = intval($oh * $scale);
            $tmp = imagecreatetruecolor($newW, $newH);
            imagealphablending($tmp, false);
            imagesavealpha($tmp, true);
            imagecopyresampled($tmp, $overlay, 0, 0, 0, 0, $newW, $newH, $ow, $oh);
            imagedestroy($overlay);
            $overlay = $tmp;
            $ow = $newW;
            $oh = $newH;
        }

        $imageWidth = imagesx($image);
        $x = intval(($imageWidth - $ow) / 2);

        imagecopy($image, $overlay, $x, $y, 0, 0, $ow, $oh);
        imagedestroy($overlay);
        return $image;
    }

    // Thêm overlay theo cách bạn muốn
    // Ảnh căn giữa 1
    $image = addOverlayCenterX($image, $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/bdsd/vietcombank/vietcombank-con1.png', 620, 1.9);
    // Ảnh căn giữa 2
    $image = addOverlayCenterX($image, $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/bdsd/vietcombank/vietcombank-con1.png', 990, 1.9);
    // Ảnh căn giữa 3
    $image = addOverlayCenterX($image, $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/bdsd/vietcombank/vietcombank-con1.png', 1360, 1.9);
    // Ảnh căn giữa 4
    $image = addOverlayCenterX($image, $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/bdsd/vietcombank/vietcombank-con1.png', 1730, 1.9);
    // Ảnh căn giữa 5
    $image = addOverlayCenterX($image, $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/bill/bdsd/vietcombank/vietcombank-con1.png', 2100, 1.9);

    // ====== Sinh nội dung ======
// BDSD1
if ($phuongthuc === 'chuyentien') {
    if (empty($ctknhan) || empty($stknhan)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Vui lòng điền đầy đủ thông tin!"]));
    }
        $hk_bdsd = "Số dư TK VCB ".$stk." -".FormatNumber::TD($sotiengd,2)."VND lúc ". $thoigianchuyen.". Số dư ".$soduchinh."VND. Ref $magiaodich. $noidungchuyen.CT tu $stk $ctkchuyen den $stknhan $ctknhan";
    } else if ($phuongthuc === 'nhantien') {
        $hk_bdsd = "Số dư TK VCB ".$stk." +".FormatNumber::TD($sotiengd,2)."VND lúc ". $thoigianchuyen.". Số dư ".$soduchinh."VND. Ref $magiaodich. $noidungchuyen";
    } else {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Method bill has been blocked."]));
    }

// BDSD2
    if ($phuongthuc2 === 'chuyentien2') {
    if (empty($ctknhan2) || empty($stknhan2)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Vui lòng điền đầy đủ thông tin!"]));
    }
        $hk_bdsd2 = "Số dư TK VCB ".$stk." -".FormatNumber::TD($sotiengd2,2)."VND lúc ". $thoigianchuyen2.". Số dư ".$soduchinh2."VND. Ref $magiaodich2. $noidungchuyen2.CT tu $stk $ctkchuyen den $stknhan2 $ctknhan2";
    } else if ($phuongthuc2 === 'nhantien2') {
        $hk_bdsd2 = "Số dư TK VCB ".$stk." +".FormatNumber::TD($sotiengd2,2)."VND lúc ". $thoigianchuyen2.". Số dư ".$soduchinh2."VND. Ref $magiaodich2. $noidungchuyen2";
    } else {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Method bill has been blocked."]));
    }
// BDSD3
    if ($phuongthuc3 === 'chuyentien3') {
    if (empty($ctknhan3) || empty($stknhan3)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Vui lòng điền đầy đủ thông tin!"]));
    }
        $hk_bdsd3 = "Số dư TK VCB ".$stk." -".FormatNumber::TD($sotiengd3,2)."VND lúc ". $thoigianchuyen3.". Số dư ".$soduchinh3."VND. Ref $magiaodich3. $noidungchuyen3.CT tu $stk $ctkchuyen den $stknhan3 $ctknhan3";
    } else if ($phuongthuc3 === 'nhantien3') {
        $hk_bdsd3 = "Số dư TK VCB ".$stk." +".FormatNumber::TD($sotiengd3,2)."VND lúc ". $thoigianchuyen3.". Số dư ".$soduchinh3."VND. Ref $magiaodich3. $noidungchuyen3";
    } else {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Method bill has been blocked."]));
    }
// BDSD4
    if ($phuongthuc4 === 'chuyentien4') {
    if (empty($ctknhan4) || empty($stknhan4)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Vui lòng điền đầy đủ thông tin!"]));
    }
        $hk_bdsd4 = "Số dư TK VCB ".$stk." -".FormatNumber::TD($sotiengd4,2)."VND lúc ". $thoigianchuyen4.". Số dư ".$soduchinh4."VND. Ref $magiaodich4. $noidungchuyen4.CT tu $stk $ctkchuyen den $stknhan4 $ctknhan4";
    } else if ($phuongthuc4 === 'nhantien4') {
        $hk_bdsd4 = "Số dư TK VCB ".$stk." +".FormatNumber::TD($sotiengd4,2)."VND lúc ". $thoigianchuyen4.". Số dư ".$soduchinh4."VND. Ref $magiaodich4. $noidungchuyen4";
    } else {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Method bill has been blocked."]));
    }
// BDSD5
    if ($phuongthuc5 === 'chuyentien5') {
    if (empty($ctknhan5) || empty($stknhan5)) {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Vui lòng điền đầy đủ thông tin!"]));
    }
        $hk_bdsd5 = "Số dư TK VCB ".$stk." -".FormatNumber::TD($sotiengd5,2)."VND lúc ". $thoigianchuyen5.". Số dư ".$soduchinh5."VND. Ref $magiaodich5. $noidungchuyen5.CT tu $stk $ctkchuyen den $stknhan5 $ctknhan5";
    } else if ($phuongthuc5 === 'nhantien5') {
        $hk_bdsd5 = "Số dư TK VCB ".$stk." +".FormatNumber::TD($sotiengd5,2)."VND lúc ". $thoigianchuyen5.". Số dư ".$soduchinh5."VND. Ref $magiaodich5. $noidungchuyen5";
    } else {
        exit(JSON_FORMATTER(["status" => -1, "msg" => "Method bill has been blocked."]));
    }

    // Viết chữ
    //                  ngang, dọc, size                                                                                                0 biet, tối đa 4 dòng
    // BDSD 1
    BDSD($image, $hk_bdsd, 105, 740, 30, $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', imagecolorallocate($image, 28,28,28), 90, 4);
    canletraibdsdvcb($image, 26, 690, imagecolorallocate($image, 131,131,131), $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', $time, 90);
    // BDSD 2
    BDSD($image, $hk_bdsd2, 105, 1110, 30, $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', imagecolorallocate($image, 28,28,28), 90, 4);
    canletraibdsdvcb($image, 26, 1060, imagecolorallocate($image, 131,131,131), $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', $time2, 90);
    // BDSD 3
    BDSD($image, $hk_bdsd3, 105, 1480, 30, $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', imagecolorallocate($image, 28,28,28), 90, 4);
    canletraibdsdvcb($image, 26, 1430, imagecolorallocate($image, 131,131,131), $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', $time3, 90);
    // BDSD 4
    BDSD($image, $hk_bdsd4, 105, 1850, 30, $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', imagecolorallocate($image, 28,28,28), 90, 4);
    canletraibdsdvcb($image, 26, 1800, imagecolorallocate($image, 131,131,131), $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', $time4, 90);
    // BDSD 5
    BDSD($image, $hk_bdsd5, 105, 2220, 30, $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', imagecolorallocate($image, 28,28,28), 90, 4);
    canletraibdsdvcb($image, 26, 2170, imagecolorallocate($image, 131,131,131), $fontPath.'common/San Francisco/SanFranciscoText-Regular.otf', $time5, 90);
    
    canletraibdsdvcb($image, 31, 73, imagecolorallocate($image, 10,9,8), $fontPath.'common/San Francisco/SanFranciscoDisplay-Semibold.otf', $thoigiantrendt, 90);

    // Render các icon phụ
    CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"], $iconDynamicsIsland);
    
    
    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image,0.8,20,120);
    }
    
    // Xuất ảnh base64
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);

    $namebill = ['MB Bank','Biến Động'];
    require($_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php');
}
