<?php
// bool
$truetest = True;
if ($truetest) {
    echo "$truetest <br>";
}

// int

$a = 1234; // decimal
echo "$a <br>";
$a = 0123; // número octal (equivalente a 83 em decimal)
echo "$a <br>";
$a = 0x1A; // número hexadecimal (equivalente a 26 em decimal)
echo "$a <br>";
$a = 0b11111111; // número binário (equivalente a 255 em decimal)
echo "$a <br>";
$a = 1_234_567; // número decimal (a partir do PHP 7.4.0)
echo "$a <br>";
?>