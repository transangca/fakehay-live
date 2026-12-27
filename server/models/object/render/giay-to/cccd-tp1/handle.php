<?php
header('Content-Type: application/json');
if (isset($_POST['action']) && $_POST['action'] === 'fake-cccd-tp1') {
    if ($SSC->check()) {
        exit(JSON_FORMATTER(["status" => -1, 'msg' => "Vui lòng đăng nhập để sử dụng dịch vụ!"]));
    }
    $loai = $_POST["loai"];
    if ($loai === 'cccd-mat-truoc-tp1') {
        $hovaten = strtoupper(strtolower($_POST["hovaten"]))?? null;
        $gioitinh = $_POST["gioitinh"]?? null;
        $ngaysinh = $_POST["ngaysinh"]?? null;
        $socccd = $_POST["socccd"]?? null;
        $quequan = $_POST["quequan"]?? null;
        $thuongtru = $_POST["thuongtru"]?? null;
        $ngayhethan = $_POST["ngayhethan"]?? null;
        $quoctich = $_POST["quoctich"]?? null;
        $anhthe = $_POST['anhthe'] ?? null;
        if (empty($hovaten)||empty($gioitinh)||empty($ngaysinh)||empty($socccd)||empty($quequan)||empty($thuongtru)||empty($ngayhethan)||empty($anhthe)||empty($quoctich)) {
            die(JSON_FORMATTER([
                "status" => -1,
                "msg" => "Không được bỏ trống mục nào!",
            ]));
        }
        if (!isDate($ngaysinh)) {
            die(JSON_FORMATTER([
                "status" => -1,
                "msg" => "Ngày sinh không hợp lệ, định dạng phải là dd/mm/yyyy (ngày/tháng/năm)",
            ]));
        } elseif (!isDate($ngayhethan)) {
            die(JSON_FORMATTER([
                "status" => -1,
                "msg" => "Ngày hết hạn không hợp lệ, định dạng phải là dd/mm/yyyy (ngày/tháng/năm).",
            ]));
        }
        if (isset($_POST['anhthe']) && !empty($_POST['anhthe'])) {
            $phoicccd = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/giay-to/cccd-tp1/cccd-tp1.jpg';
            if (preg_match('/^data:image\/(\w+);base64,/', $anhthe, $type)) {
                $data = substr($anhthe, strpos($anhthe, ',') + 1);
                $type = strtolower($type[1]);
                if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
                    die(JSON_FORMATTER([
                        "status" => -1,
                        "msg" => "Ảnh thẻ chỉ hỗ trợ các định dạng JPG/PNG/JPEG.",
                    ]));
                }
                $data = base64_decode($data);
                $size = strlen($data);
                if (!WsCheckIMG::SizeLimit($size, 4)) { 
                    die(JSON_FORMATTER([
                        "status" => -1,
                        "msg" => "Kích thước của ảnh không được vượt quá giới hạn cho phép (4MB).",
                    ]));
                }
                if ($data === false) {
                    die(JSON_FORMATTER([
                        "status" => -1,
                        "msg" => "Lỗi giải mã dữ liệu ảnh thẻ.",
                    ]));
                }
                $phoicccd2 = imagecreatefromjpeg($phoicccd);
                $anhthe_img = imagecreatefromstring($data);
                //                                               Lên  Xuống       Rộng Dài
                imagecopyresampled($phoicccd2, $anhthe_img, 328, 410, 0, 0, 164, 223, imagesx($anhthe_img), imagesy($anhthe_img));
                imagedestroy($anhthe_img);
                $image = $phoicccd2;

            } else {
                die(JSON_FORMATTER([
                    "status" => -1,
                    "msg" => "Vui lòng upload file ảnh thẻ.",
                ]));
            }
        } else {
            $phoicccd = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/giay-to/cccd-tp1/cccd-tp1.jpg';
            $image = imagecreatefromjpeg($phoicccd);
        }

    } else {
        $dacdiemnhandang = $_POST["dacdiem-nhandang"];
        $ngaylamcccd = $_POST["ngaylam-cccd"];
        $tencuctruong = $_POST["tencuctruong"];
        $mrz = $_POST["mrz"];
        $socccd = $_POST["socccd"]?? null;
        if (!isDate($ngaylamcccd)) {
            die(JSON_FORMATTER([
                "status" => -1,
                "msg" => "Ngày làm cccd không hợp lệ, định dạng phải là dd/mm/yyyy (ngày/tháng/năm)",
            ]));
        }
        $phoicccd = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/giay-to/cccd-tp1/cccd-tp1.jpg';
    }

    if ($loai === 'cccd-mat-truoc-tp1') {
        $qrcode = sprintf(
            'https://quickchart.io/qr?text=%s&light=0000&ecLevel=H&format=png&size=700',
            urlencode(
                sprintf('%s|%s|%s|%s|%s|%s|%s',
                    $socccd,
                    WsRandomString::Number(9),
                    $hovaten,
                    str_replace('/', '', $ngaysinh),
                    $gioitinh,
                    $thuongtru,
                    str_replace('/', '', $ngayhethan)
                )
            )
        );
        $qr_img = imagecreatefrompng($qrcode);
    } else {
        $phoicccd = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/giay-to/cccd-tp1/cccd-sau-tp1.jpg';
    $image = imagecreatefromjpeg($phoicccd);
    }

    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';

    function infocccd($image, $fontsize, $y, $textColor, $font, $text, $customX = null)
    {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $imageWidth = imagesx($image);
        $x = $customX !== null ? $customX : 753;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    function noithuongchu($image, $fontsize, $y, $textColor, $font, $text, $customX = null)
    {
        $fontSize = $fontsize;
        $lineX = 515;
        $firstLineX = $customX !== null ? $customX : 753;
        $maxWidth = 8;
        $words = explode(' ', $text);
        $firstLine = '';
        $D2 = '';
        foreach ($words as $word) {
            $testLine = trim($firstLine.' '.$word);
            $textBoundingBox = imagettfbbox($fontSize, 0, $font, $testLine);
            $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
            if (mb_strlen($firstLine) < $maxWidth && $textWidth <= imagesx($image) - $firstLineX) {
                $firstLine = $testLine;
            } else {
                $D2 .= ($D2 ? ' ' : '').$word;
            }
        }
        $firstLineWithoutComma = str_replace(',', '', $firstLine);
        if (!empty($firstLineWithoutComma)) {
            imagettftext($image, $fontSize, 0, $firstLineX, $y, $textColor, $font, trim($firstLineWithoutComma));
        }

        if (!empty($D2)) {
            imagettftext($image, $fontSize, 0, $lineX, $y + ($fontSize + 12), $textColor, $font, trim($D2));
        }
    }
    function canlematsau($image, $fontsize, $y, $textColor, $font, $text, $customX = null)
    {
        $fontSize = $fontsize;
        $x = $customX !== null ? $customX : 753;
        $shadow = imagecolorallocate($image, 0, 0, 0);
        $maxChars = 35;
        $words = explode(' ', $text);
        $lines = [];
        $currentLine = '';
        foreach ($words as $word) {
            if (mb_strlen($currentLine.' '.$word, 'UTF-8') <= $maxChars) {
                $currentLine .= ($currentLine === '' ? '' : ' ').$word;
            } else {
                $lines[] = $currentLine;
                $currentLine = $word;
            }
        }
        if (!empty($currentLine)) {
            $lines[] = $currentLine;
        }
        foreach ($lines as $line) {
            imagettftext($image, $fontSize, 0, $x, $y, $shadow, $font, $line);
            imagettftext($image, $fontSize, 0, round($x + 0.1), round($y + 0), $textColor, $font, $line);
            $y += $fontSize + 5;
        }
    }
    function canlecuctruong($image, $fontsize, $y, $textColor, $font, $text, $customX = null)
    {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $imageWidth = imagesx($image);
        $x = $customX !== null ? $customX : 723;
        if (mb_strlen($text) > 15) {
            $x -= 75;
        }
        imagettftext($image, $fontSize, 0, round($x), $y, $textColor, $font, $text);
    }
    function Rn($length)
    {
        return substr(str_shuffle(str_repeat('0123456789', $length)), 0, $length);
    }

    function MRZ()
    {
        global $socccd;
        $id = 'IDVNM'.Rn(10).$socccd.'<<'.Rn(1);
        $line2 = Rn(8).'M'.Rn(8).'VNM';
        $randomNumber = Rn(1);
        $line2 .= str_repeat('<', 30 - strlen($line2) - 1);
        $line2 .= $randomNumber;
        return [$id, $line2];
    }

    function canlemrz($image, $fontsize, $y, $textColor, $font, $text, $customX = null)
    {
        $fontSize = $fontsize;
        $x = $customX !== null ? $customX : 370;
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
    if ($loai === 'cccd-mat-truoc-tp1') {
        //                                  ngang, dọc
        imagecopyresampled($image, $qr_img, 885, 280, 0, 0, 80, 80, imagesx($qr_img), imagesy($qr_img));
        //              size, dọc                                                                                           ngang
        infocccd($image, 25, 462, imagecolorallocate($image, 84,88,100), $fontPath.'common/Arial/Arial Bold.ttf', $socccd, 585);
        infocccd($image, 19, 520, imagecolorallocate($image, 67,58,63), $fontPath.'common/Arial/Arial Regular.ttf', $hovaten, 515);
        infocccd($image, 17, 548, imagecolorallocate($image, 67,58,63), $fontPath.'common/Arial/Arial Regular.ttf', $ngaysinh, 710);
        infocccd($image, 17, 575, imagecolorallocate($image, 67,58,63), $fontPath.'common/Arial/Arial Regular.ttf', $gioitinh, 633);
        infocccd($image, 17, 575, imagecolorallocate($image, 67,58,63), $fontPath.'common/Arial/Arial Regular.ttf', $quoctich, 880);
        infocccd($image, 17, 630, imagecolorallocate($image, 67,58,63), $fontPath.'common/Arial/Arial Regular.ttf', $quequan, 515);
        infocccd($image, 13.7, 665, imagecolorallocate($image, 67,58,63), $fontPath.'common/Arial/Arial Regular.ttf', $ngayhethan, 416);
        noithuongchu($image, 17, 657, imagecolorallocate($image, 67,58,63), $fontPath.'common/Arial/Arial Regular.ttf', $thuongtru, 800);
    } else {
        [$D1, $D2] = MRZ();
        $D3 = $mrz.str_repeat('<', 30 - strlen($mrz));
        canlematsau($image, 15, 305, imagecolorallocate($image, 42,34,31), $fontPath.'common/Arial/Arial Regular.ttf', $dacdiemnhandang, 278);
        //canlecuctruong($image, 32, 1417, imagecolorallocate($image, 28, 32, 31), $fontPath.'common/Arial/Arial Regular.ttf', $tencuctruong, 723);
        canlematsau($image, 14.5, 340, imagecolorallocate($image, 50, 43, 37), $fontPath.'common/Arial/Arial Regular.ttf', $ngaylamcccd, 580);
        canlemrz($image, 30, 625, imagecolorallocate($image, 28, 32, 31), $fontPath.'common/Arial/OCR-B 10 BT.ttf', $D1, 295);
        canlemrz($image, 30, 665, imagecolorallocate($image, 28, 32, 31), $fontPath.'common/Arial/OCR-B 10 BT.ttf', $D2, 295);
        canlemrz($image, 30, 705, imagecolorallocate($image, 28, 32, 31), $fontPath.'common/Arial/OCR-B 10 BT.ttf', $D3, 295);
    }
    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);
   if (!isset($user['rank']) || !in_array($user['rank'], ['admin', 'leader'])) {
    $requiredVIP = intval(preg_replace('/\D/', '', $TD->Setting('giataogiayto') ?? ''));
    $currentVIP = intval(preg_replace('/\D/', '', $plans->TD('tengoi', $taikhoan) ?? ''));
        if ($requiredVIP > 0 && $currentVIP < $requiredVIP) {
            $action = ($currentVIP === 0) ? "mua" : "tối thiểu";
            die(JSON_FORMATTER([
                "status" => -1,
                "msg" => "Vui lòng $action gói " . strtoupper($TD->Setting('giataogiayto')) . " để sử dụng tính năng fake cccd!",
            ]));
        }
    }
    
    die(JSON_FORMATTER([
        "status" => 200,
        "msg" => "Tạo cccd thành công!",
        "img" => $base64,
        "info" => ['type' => [$loai], 'sex' => [$gioitinh ?? 'N/A']],
    ]));
}
