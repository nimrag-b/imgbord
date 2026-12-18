<?php 
session_start();

$captcha = bin2hex(random_bytes(3));

$_SESSION["captcha"] = $captcha;  

// Generate a 50x24 standard captcha image
$im = imagecreatetruecolor(70, 24);  

// Blue color
$bg = imagecolorallocate($im, 22, 86, 165);

// White color
$fg = imagecolorallocate($im, 255, 255, 255);
 
// Give the image a blue background
imagefill($im, 0, 0, $bg); 
 
// Print the captcha text in the image
// with random position & size
$x = 0;
for ($i = 0; $i < strlen($captcha); $i++){
    //echo $captcha[$i];
    $x = $x + rand(3, 7);
    imagechar($im,rand(1, 7),$x, rand(1, 7), $captcha[$i], $fg);
    $x = $x + 6;
}
//imagestring($im, rand(1, 7), rand(1, 7),
//            rand(1, 7),  $captcha, $fg);
 
// VERY IMPORTANT: Prevent any Browser Cache!!
header("Cache-Control: no-store,
            no-cache, must-revalidate"); 
 
// The PHP-file will be rendered as image
header('Content-type: image/png');

// Finally output the captcha as
// PNG image the browser
imagepng($im); 

?>