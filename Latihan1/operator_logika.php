<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logika</title>
</head>
<body>
    <?php
    $nilai = 80;
    if ($nilai >= 75) 
    {echo "Lulus";} else 
    {echo "Tidak Lulus";}
    echo "<br>";?>

    <?php
    $nilai = 60;
    if ($nilai >= 75) 
    {echo "Lulus";} else 
    {echo "Tidak Lulus";}
    echo "<br>";?>

    <?php
    $nilai = 77;
    if ($nilai >= 90) 
    {echo "A";} elseif ($nilai >= 80) 
    {echo "B";} elseif ($nilai >= 70) 
    {echo "C";} else 
    {echo "D";}?>

    <?php
$warnaFavorit = "merah";

switch ($warnaFavorit) {
    case "merah":
        echo "Warna favorit Anda adalah merah!";
        break;
    case "biru":
        echo "Warna favorit Anda adalah biru!";
        break;
    case "hijau":
        echo "Warna favorit Anda adalah hijau!";
        break;
    default:
        echo "Warna favorit Anda bukan merah, biru, atau hijau!";
}
?>




    

</body>
</html>