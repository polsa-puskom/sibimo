<?php
$im = new Imagick();
$im->newImage(100, 100, new ImagickPixel('red'));
header('Content-Type: image/png');
echo $im;