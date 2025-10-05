<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operator</title>
</head>
<body>
    
    <?php
    $a = 3;
    $b = 7;
    $c = $a + $b;
    echo "<br>";
    echo $c; // pertambahan
    echo "<br>";
    var_dump($c);
    ?> 

    <?php
    $a = 7;
    $b = 3;
    $c = $a - $b;
    echo "<br>";
    echo $c; // pengurangan
    echo "<br>";
    var_dump($c);
    ?>

    <?php
    $a = 7;
    $b = 3;
    $c = $a * $b;
    echo "<br>";
    echo $c; //perkalian
    echo "<br>";
    var_dump($c);
    ?>

    <?php
    $a = 7;
    $b = 3;
    $c = $a / $b;
    echo "<br>";
    echo $c; // pembagian
    echo "<br>";
    var_dump($c);
    ?>

    <?php
    $a = 7;
    $b = 3;
    $c = $a % $b;
    echo "<br>";
    echo $c; // sisa bagi(modulus)
    echo "<br>";
    var_dump($c);
    ?>

    <?php
    $a = 7;
    $b = 3;
    $c = $a ** $b;
    echo "<br>";
    echo $c; // pangkat
    echo "<br>";
    var_dump($c);
    ?>

</body>
</html>