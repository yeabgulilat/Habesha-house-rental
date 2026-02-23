<?php
// Create a simple default house image
$width = 400;
$height = 300;

// Create image
$image = imagecreate($width, $height);

// Colors
$bg_color = imagecolorallocate($image, 248, 249, 250);
$house_color = imagecolorallocate($image, 233, 236, 239);
$roof_color = imagecolorallocate($image, 220, 53, 69);
$door_color = imagecolorallocate($image, 108, 117, 125);
$window_color = imagecolorallocate($image, 23, 162, 184);
$text_color = imagecolorallocate($image, 108, 117, 125);

// Fill background
imagefill($image, 0, 0, $bg_color);

// Draw house body
imagefilledrectangle($image, 50, 100, 350, 250, $house_color);

// Draw roof
$roof_points = array(
    50, 100,   // left bottom
    200, 50,   // top
    350, 100   // right bottom
);
imagefilledpolygon($image, $roof_points, 3, $roof_color);

// Draw door
imagefilledrectangle($image, 150, 180, 190, 250, $door_color);

// Draw windows
imagefilledrectangle($image, 220, 130, 260, 170, $window_color);
imagefilledrectangle($image, 280, 130, 320, 170, $window_color);

// Add text
imagestring($image, 3, 160, 270, "Default House", $text_color);

// Save image
imagejpeg($image, 'assets/images/default-house.jpg', 90);
imagedestroy($image);

echo "Default house image created successfully!";
?>