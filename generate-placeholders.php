<?php

$uploadPath = __DIR__ . '/uploads/';

$products = [
    'mobile1.jpg' => ['iPhone 15',      '#1a1a1a', '#ffffff'],
    'mobile2.jpg' => ['Galaxy S24',     '#1c3a5e', '#ffffff'],
    'mobile3.jpg' => ['OnePlus 12',     '#8B0000', '#ffffff'],
    'mobile4.jpg' => ['Vivo X300 Pro',  '#1a1a2e', '#ffffff'],
    'mobile5.jpg' => ['Xiaomi 14 Pro',  '#ff6600', '#ffffff'],
    'mobile6.jpg' => ['Realme GT 6',    '#003366', '#ffffff'],
    'mobile7.jpg' => ['iPhone 15 Pro',  '#2c2c2c', '#ffffff'],
    'mobile8.jpg' => ['Galaxy A55',     '#003366', '#ffffff'],
];

$banners = [
    'banner1.jpg' => ['iPhone 15 - Now Available', 'Starting ₹74,999', '#111111'],
    'banner2.jpg' => ['Samsung Galaxy S24',         'Galaxy AI is Here',  '#1c3a5e'],
    'banner3.jpg' => ['OnePlus 12 Flagship',        'Hasselblad Camera',  '#8B0000'],
];

function createProductPlaceholder($path, $name, $bg, $text) {
    $w = 400; $h = 400;
    $img = imagecreatetruecolor($w, $h);
    $bgColor   = sscanf($bg, '#%02x%02x%02x');
    $textColor = sscanf($text, '#%02x%02x%02x');
    $bg_c  = imagecolorallocate($img, ...$bgColor);
    $txt_c = imagecolorallocate($img, ...$textColor);
    $acc   = imagecolorallocate($img, 232, 93, 4); // Orange accent

    imagefill($img, 0, 0, $bg_c);

    $rx = intval($w * 0.3); $ry = intval($h * 0.12);
    $rw = intval($w * 0.4); $rh = intval($h * 0.76);
    imagefilledroundrect($img, $rx, $ry, $rx+$rw, $ry+$rh, 20, $acc);
    imagefilledroundrect($img, $rx+5, $ry+30, $rx+$rw-5, $ry+$rh-20, 16, $bg_c);

    imagefilledellipse($img, $rx+$rw/2, $ry+15, 20, 6, $bg_c); // notch
    imagefilledellipse($img, $rx+$rw/2, $ry+$rh-10, 18, 18, $txt_c); // home

    imagestring($img, 3, intval($w/2 - strlen($name)*4), intval($h*0.85), $name, $txt_c);
    imagestring($img, 2, intval($w/2 - 30), intval($h*0.90), 'MOB-STORE', $acc);

    imagejpeg($img, $path, 90);
    imagedestroy($img);
}

function createBannerPlaceholder($path, $title, $subtitle, $bg) {
    $w = 1200; $h = 400;
    $img = imagecreatetruecolor($w, $h);
    $bgColor = sscanf($bg, '#%02x%02x%02x');
    $bg_c    = imagecolorallocate($img, ...$bgColor);
    $white   = imagecolorallocate($img, 255, 255, 255);
    $orange  = imagecolorallocate($img, 232, 93, 4);
    $grey    = imagecolorallocate($img, 170, 170, 170);

    imagefill($img, 0, 0, $bg_c);

    imagefilledrectangle($img, 0, 0, 6, $h, $orange);

    for ($x = 0; $x < $w; $x += 40) {
        $lc = imagecolorallocatealpha($img, 255,255,255, 120);
        imageline($img, $x, 0, $x, $h, $lc);
    }

    imagestring($img, 5, 60, 140, strtoupper($title), $white);
    imagestring($img, 3, 60, 180, $subtitle, $grey);
    imagestring($img, 3, 60, 220, 'www.mob-store.com', $orange);

    imagejpeg($img, $path, 90);
    imagedestroy($img);
}

function imagefilledroundrect($img, $x1, $y1, $x2, $y2, $radius, $color) {
    imagefilledrectangle($img, $x1 + $radius, $y1, $x2 - $radius, $y2, $color);
    imagefilledrectangle($img, $x1, $y1 + $radius, $x2, $y2 - $radius, $color);
    imagefilledellipse($img, $x1 + $radius, $y1 + $radius, $radius*2, $radius*2, $color);
    imagefilledellipse($img, $x2 - $radius, $y1 + $radius, $radius*2, $radius*2, $color);
    imagefilledellipse($img, $x1 + $radius, $y2 - $radius, $radius*2, $radius*2, $color);
    imagefilledellipse($img, $x2 - $radius, $y2 - $radius, $radius*2, $radius*2, $color);
}

echo "Generating product images...\n";
foreach ($products as $file => [$name, $bg, $text]) {
    $path = $uploadPath . 'products/' . $file;
    if (!file_exists($path)) {
        createProductPlaceholder($path, $name, $bg, $text);
        echo "  Created: $file\n";
    } else {
        echo "  Exists: $file (skipped)\n";
    }
}

echo "Generating banner images...\n";
foreach ($banners as $file => [$title, $subtitle, $bg]) {
    $path = $uploadPath . 'banners/' . $file;
    if (!file_exists($path)) {
        createBannerPlaceholder($path, $title, $subtitle, $bg);
        echo "  Created: $file\n";
    } else {
        echo "  Exists: $file (skipped)\n";
    }
}

echo "\nDone! Placeholder images generated successfully.\n";
echo "You can replace these with real product photos anytime.\n";
