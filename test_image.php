<?php

$imagePath = 'storage/app/public/products/sample_1_1.webp';
if (file_exists($imagePath)) {
    $info = getimagesize($imagePath);
    echo 'sample_1_1.webp: ' . $info[0] . 'x' . $info[1] . ' pixels' . PHP_EOL;
} else {
    echo 'File not found: ' . $imagePath . PHP_EOL;
}
