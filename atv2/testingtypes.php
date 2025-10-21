<?php
// bool
echo "<center><h1> Types test </h1></center>";
echo "<h2> Scalable types </h2>";
echo "<h2>Bool</h2>";
$truetest = True;
if ($truetest) {
    echo "$truetest <br>";
}

// int
echo "<h2>Int</h2>";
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

// float
echo "<h2>Float</h2>";
$a = 1.234;
echo "$a <br>";
$b = 1.2e3;
echo "$b <br>";
$c = 7E-10;
echo "$c <br>";
$d = 1_234.567;
echo "$d <br>";

# em comparações de ponto flutuante é importante definir um valor de casas decimais máximas aceitáveis
$a = 1.23456789;
$b = 1.23456780;
$epsilon = 0.00001;
# pode utilizar a função round() para aproximar valores como 1.99999 será igual a 2
if (abs($a - $b) < $epsilon) {
    echo "equal <br>";
}
 $a = "variable string example";
echo "<h2>String</h2>";

echo 'This is a string with single quote, that cannot be interpolated and will read a single quote as the end of the sentence, you need to add a \\ into a single quote backwards like this d\'agua<br>'; 
echo "This is a quote string that can interpolate variables in it without problems, example: $a <br>";
echo "<pre>"; # tag para o navegador respeitar a indentação do heredoc
echo <<< END
    This is a Heredoc string
        That can interpret indentation, spaces and interpolation
                $a
                    That's another way to put strings in PHP <br>
    END;
echo <<< 'END'
    This is a Nowdoc string
        Similar to Heredoc but cannot interpolate strings
            Now doc will read then literally $a
    END;
echo "</pre>";

echo "<br>Array interpolation:<br>";
$array = ["example","car","array"];
echo "Thats a $array[0] of an $array[2] interpolation";

echo "<h2> Arrays </h2><br>";

$array1 = [1,2,3];
$array2 = [
    "example" => "2",
    "example2" => "1"
];

echo "Simple array example:<br>";
print_r($array1);
echo "<br>Arrays are actually a map, now you'll se an array as a map example: <br>";
print_r($array2);
echo "<br>Showing the \"example\" array position: $array2[example]<br>";
echo "Deconstructing an array:<br>";
$source_array = ['foo', 'bar', 'baz'];

[$foo, $bar, $baz] = $source_array;

echo $foo, PHP_EOL;    // shows "foo"
echo $bar, PHP_EOL;    // shows "bar"
echo $baz, PHP_EOL;    // shows "baz"
echo "<br>";
$source_array = [
    [1, 'John'],
    [2, 'Jane'],
];
foreach ($source_array as [$id, $name]) {
    echo "{$id}: '{$name}'\n";
}
echo "<br>Ignoring elements:<br>";
[$foo, $bar, $baz] = $source_array;
[,$bar] = $source_array;
echo $bar;
?>