<?php
// bool
echo "<center><h1> Teste de tipos </h1></center>";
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
    echo "iguais <br>";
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
?>