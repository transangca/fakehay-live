<?php
header('Content-Type: application/json');
if (isset($_POST['action']) && $_POST['action'] === 'fake-biamo') {
    if ($SSC->check()) {
        exit(JSON_FORMATTER(["status" => -1, 'msg' => "Vui lòng đăng nhập để sử dụng dịch vụ!"]));
    }
    $loai = $_POST["loai"];
    if ($loai === 'biamo') {
        $hovaten = strtoupper(strtolower($_POST["hovaten"])) ?? null;
        $ngaysinh = $_POST["ngaysinh"] ?? null;
        $p = $_POST["p"] ?? null;
        $maso = $_POST["maso"] ?? null;
        $anhthe = $_POST['anhthe'] ?? null;

        if (empty($hovaten) || empty($ngaysinh) || empty($hovaten) || empty($hovaten) || empty($hovaten) || empty($hovaten) || empty($hovaten) || empty($hovaten)) {
            die(JSON_FORMATTER([
                "status" => -1,
                "msg" => "Không được bỏ trống mục nào!",
            ]));
        }

        if (!empty($anhthe)) {
            $phoicccd = $_SERVER['DOCUMENT_ROOT'] . '/' . __IMG__ . '/phoi/giay-to/biamo/mo.jpg';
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
                imagecopyresampled($phoicccd2, $anhthe_img, 230, 85, 0, 0, 475, 600, imagesx($anhthe_img), imagesy($anhthe_img));
                // ngang - dọc - - kích cỡ ảnh in lên ngang - dọc
                imagedestroy($anhthe_img);
                $image = $phoicccd2;
            } else {
                die(JSON_FORMATTER([
                    "status" => -1,
                    "msg" => "Vui lòng upload file ảnh thẻ.",
                ]));
            }
        } else {
            $phoicccd = $_SERVER['DOCUMENT_ROOT'] . '/' . __IMG__ . '/phoi/giay-to/biamo/mo.jpg';
            $image = imagecreatefromjpeg($phoicccd);
        }

        

        $fontPath = $_SERVER['DOCUMENT_ROOT'] . '/' . __FONTS__ . '/';
        
        function canchinhgiua($image, $fontsize, $y, $textColor, $font, $text)
    {
        $fontSize = $fontsize;
        $textBoundingBox = imagettfbbox($fontSize, 0, $font, $text);
        $textWidth = (int) ($textBoundingBox[2] - $textBoundingBox[0]);
        $imageWidth = imagesx($image);
        $x = (int) (($imageWidth - $textWidth) / 2);
        imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
    }
        
        //               cỡ, dọc                                                                                  ngang
        canchinhgiua($image, 55, 870, imagecolorallocate($image, 236,246,248), $fontPath . 'biamo/UVNAiCap_R.TTF', $hovaten);
        canchinhgiua($image, 48, 780, imagecolorallocate($image, 236,246,248), $fontPath . 'biamo/UVNAiCap_R.TTF', $p);
        canchinhgiua($image, 65, 1000, imagecolorallocate($image, 236,246,248), $fontPath . 'biamo/UVNAiCap_R.TTF', $ngaysinh);
        canchinhgiua($image, 50, 1100, imagecolorallocate($image, 236,246,248), $fontPath . 'biamo/UVNAiCap_R.TTF', 'TỪ TRẦN: '.$maso);
        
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
                    "msg" => "Vui lòng $action gói " . strtoupper($TD->Setting('giataogiayto')) . " để sử dụng tính năng fake giấy tờ!",
                ]));
            }
        }

        die(JSON_FORMATTER([
            "status" => 200,
            "msg" => "Tạo cáo phó thành công!",
            "img" => $base64,
            "info" => ['type' => [$loai], 'sex' => [$gioitinh ?? 'N/A']],
        ]));
    }
}
