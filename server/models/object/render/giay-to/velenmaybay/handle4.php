<?php
use LavenderFakebill\Models\Object\Render\Watermark;
if (isset($_POST['action']) && $_POST['action'] === 'fake-vevietnam-airline') {
    $ngaybay = $_POST["ngaybay"];
    $hangve = $_POST["hangve"];
    $giokhoihanh = $_POST["giokhoihanh"];
    $gioden = $_POST["gioden"];
    $soghe = $_POST["soghe"];
    $chuyenbay = $_POST["chuyenbay"];
    $soga = $_POST["soga"];
    $ten = $_POST["ten"];
    $ditu = $_POST["ditu"];
    $noiden = $_POST["noiden"];
    $giocomat = $_POST["giocomat"];
    $socua = $_POST["socua"];
    $sonhom = $_POST["sonhom"];
    $manoidi = $_POST["manoidi"];
    $manoiden = $_POST["manoiden"];
    $thoigiantrendt = $_POST["thoigiantrendt"];
    $phoiBank = $_SERVER['DOCUMENT_ROOT'].'/'.__IMG__.'/phoi/giay-to/velenmaybay/vna.png';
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
    function canletrai($image, $fontsize, $y, $textColor, $font, $text, $x_tcb)
        {
            $fontSize = (int)$fontsize;
            $x = (int)$x_tcb; 
            $y = (int)$y;
            imagettftext($image, $fontSize, 0, $x, $y, $textColor, $font, $text);
        }
    canchinhphai($image, 24, 580, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $ngaybay, 470);
    canchinhphai($image, 25, 768, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $hangve, 32);
    canchinhphai($image, 24, 985, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $giokhoihanh, 470);
    canchinhphai($image, 24, 1080, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $gioden, 470);
    canchinhphai($image, 24, 768, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $soghe, 470);
    canchinhphai($image, 24, 580, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $chuyenbay, 32);
    canchinhphai($image, 24, 858, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $soga, 32);
    canchinhphai($image, 24, 890, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $giocomat, 470);
    canchinhphai($image, 20, 377, imagecolorallocate($image, 90, 90, 90), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $ditu, 32);
    canchinhphai($image, 68, 470, imagecolorallocate($image, 0, 0, 0), $fontPath.'common/Roboto/Roboto-Regular.ttf', $manoidi, 32);
    canchinhphai($image, 20, 377, imagecolorallocate($image, 90, 90, 90), $fontPath.'Ubuntu/Ubuntu-Medium.ttf', $noiden, 675);
    canchinhphai($image, 68, 470, imagecolorallocate($image, 0, 0, 0), $fontPath.'common/Roboto/Roboto-Regular.ttf', $manoiden, 720);
    canchinhphai($image, 25, 675, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $ten, 32);
    canchinhphai($image, 24, 985, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $socua, 32);
    canchinhphai($image, 24, 1080, imagecolorallocate($image, 0,0,0), $fontPath.'common/Roboto/Roboto-Bold.ttf', $sonhom, 32);
    canletrai($image, 32, 81, imagecolorallocate($image, 0, 1, 2), $fontPath.'common/San Francisco/SanFranciscoDisplay-Semibold.otf', $thoigiantrendt, 110);
    CaiDatPhuTro($image, $vachsong, $iconTinHieu, $iconPins, $_POST["tin-hieu"],$iconDynamicsIsland);
    define('__LIBS__', 'public/src/vtd/libs');
    require_once $_SERVER['DOCUMENT_ROOT'].'/' . __LIBS__ . '/qrcode/qrcode.class.php';
    $qr = new QRCode();
    $qr->setErrorCorrectLevel('H');
    $qr->addData("https://www.vietnamairlines.com/booking/check?code=" . urlencode($chuyenbay));
    $qr->make();
    $qrImage = $qr->createImage(35, 35);
    $qrTargetWidth = 300;
    $qrTargetHeight = 300;
    $qrResized = imagecreatetruecolor($qrTargetWidth, $qrTargetHeight);
    $white = imagecolorallocate($qrResized, 255, 255, 255);
    imagefill($qrResized, 0, 0, $white);
    imagecopyresampled($qrResized, $qrImage, 0, 0, 0, 0, $qrTargetWidth, $qrTargetHeight, imagesx($qrImage), imagesy($qrImage));
    imagecopy($image, $qrResized, 330, 1110, 0, 0, $qrTargetWidth, $qrTargetHeight);
    imagedestroy($qrImage);
    imagedestroy($qrResized);


    ob_start();
    imagepng($image);
    $imageData = ob_get_clean();
    $base64 = base64_encode($imageData);
    imagedestroy($image);

    $namebill = ['Vé Máy Bay Vietnam Airlines','Giấy tờ'];
    require $_SERVER['DOCUMENT_ROOT'].'/server/models/object/global/checkRenderModel.php';
    }