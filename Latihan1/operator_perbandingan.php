<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perbandingan</title>
</head>
<body>
    <?php
    $a = 5;
    $b = "5";
    echo "<br>";
    var_dump($a == $b); //Mengembalikan nilai true jika kedua nilai sama
    ?>

    <?php
    $a = 5;
    $b = "5";
    echo "<br>";
    var_dump($a === $b); //Mengembalikan nilai true jika kedua nilai sama dan memiliki tipe data yang sama 
    ?>

    <?php
    $a = 5;
    $b = "2";
    echo "<br>";
    var_dump($a < $b); 
    ?>

    <?php
    $a = 5;
    $b = "2";
    echo "<br>";
    var_dump($a > $b); 
    ?>

</body>
</html>