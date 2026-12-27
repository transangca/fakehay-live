<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'fake-vietjet-air') {
    $ngaybay = $_POST["ngaybay"];
    $giokhoihanh = $_POST["giokhoihanh"];
    $gioden = $_POST["gioden"];
    $soghe = $_POST["soghe"];
    $chuyenbay = $_POST["chuyenbay"];
    $soga = $_POST["soga"];
    $ten = $_POST["ten"];
    $ditu = $_POST["ditu"];
    $noiden = $_POST["noiden"];
    $socua = $_POST["socua"];
    $manoidi = $_POST["manoidi"];
    $manoiden = $_POST["manoiden"];
    $madatcho = $_POST["madatcho"];
    $ssrcode = $_POST["ssrcode"];
    $thoigiantrendt = $_POST["thoigiantrendt"];
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/giay-to/velenmaybay/vja.png';
    $fontPath = $_SERVER['DOCUMENT_ROOT'].'/'.__FONTS__.'/';
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/bill-settings/dark.php';
    $image = imagecreatefrompng($phoiBank);
    if (empty($iconPins) || !file_exists($iconPins)) {
            exit(JSON_FORMATTER(["status" => -1, "msg" => "Hãy chọn dung lượng pin ở cài đặt thông số."]));
        }
    if (isset($_POST["xem-truoc"]) && $_POST["xem-truoc"] === 'yes') {
        $image = Watermark::Render($image);
    }

    function canchinhphai($image, $fontsize, $y, $textColor, $font, $text, $customX = null) {
        $textBoundingBox = imagettfbbox($fontsize, 0, $font, $text);
        $textWidth = $textBoundingBox[2] - $textBoundingBox[0];
        $x = ($customX === null) ? (imagesx($image) - $textWidth - 96) : $customX;
        imagettftext($image, $fontsize, 0, $x, $y, $textColor, $font, $text);
    }
    function canchinhtrai($image, $fontsize, $y, $textColor, $font, $text, $customX = null) {
    $x = ($customX === null) ? 96 : $customX; // Mặc định cách lề trái 96px nếu không chỉ định customX
    imagettftext($image, $fontsize, 0, $x, $y, $textColor, $font, $text);
    }
    function canletrai($image, $fontsize, $y, $textColor, $font, $text, $x_tcb)
        {
            $fontSize = (int)$fontsize;
            $x = (int)$x_tcb; 
            $y = (int)$y;
            imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
        }
    //                      dọc                                                                                         ngang
    canchinhphai($image, 20, 540, imagecolorallocate($image, 0, 0, 0), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $ditu, 90);
    canchinhphai($image, 63, 630, imagecolorallocate($image, 0, 0, 0), $fontPath.'common/Roboto/Roboto-Regular.ttf', $manoidi, 90);
    canchinhphai($image, 20, 540, imagecolorallocate($image, 0, 0, 0), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $noiden, 620);
    canchinhphai($image, 63, 630, imagecolorallocate($image, 0, 0, 0), $fontPath.'common/Roboto/Roboto-Regular.ttf', $manoiden, 655);
    
    canchinhphai($image, 25, 780, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $ten, 90);
    
    canchinhphai($image, 24, 900, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $ngaybay, 90);
    canchinhphai($image, 24, 900, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $chuyenbay, 409);
    canchinhphai($image, 24, 900, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $madatcho, 700);
    
    canchinhphai($image, 24, 1010, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $socua, 90);
    canchinhphai($image, 24, 1010, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $giokhoihanh, 300);
    canchinhphai($image, 24, 1010, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $soghe, 600);
    canchinhphai($image, 24, 1010, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $gioden, 820); // SEQ
    
    canchinhphai($image, 24, 1120, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $soga, 90); // REQUEST
    canchinhphai($image, 24, 1120, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $ssrcode, 750);
    
    canletrai($image, 32, 81, imagecolorallocate($image, 0, 1, 2), $fontPath.'common/San Francisco/SanFranciscoDisplay-Semibold.otf', $thoigiantrendt, 110);
    CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"],$iconDynamicsIsland);
    define('__LIBS__', 'public/src/vtd/libs');
    require_once $_SERVER['DOCUMENT_ROOT'].'/' . __LIBS__ . '/qrcode/qrcode.class.php';
    $qr = new QRCode();
    $qr->setErrorCorrectLevel('H');
    $qr->addData("https://www.vietjetair.com/vi/managebooking?bookingCode=" . urlencode($chuyenbay));
    $qr->make();
    $qrImage = $qr->createImage(30, 30);
    $qrTargetWidth = 250;
    $qrTargetHeight = 250;
    $qrResized = imagecreatetruecolor($qrTargetWidth, $qrTargetHeight);
    $white = imagecolorallocate($qrResized, 255, 255, 255);
    imagefill($qrResized, 0, 0, $white);
    imagecopyresampled($qrResized, $qrImage, 0, 0, 0, 0, $qrTargetWidth, $qrTargetHeight, imagesx($qrImage), imagesy($qrImage));
    imagecopy($image, $qrResized, 360, 1350, 0, 0, $qrTargetWidth, $qrTargetHeight);
    imagedestroy($qrImage);
    imagedestroy($qrResized);


    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);

    $namebill = ['Vé Máy Bay VietJet Air','Giấy tờ'];
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php';
    }