<?php
// $mahasiswa = [["geo","151501010","geo@gmail.com","Ilmu komunikasi"],
//               ["ananda","151500000","ananda@gmail.com","Ilmu komunikasi"],
// ];

//array associative
//definisi sama seperti array numerik, kecuali
//keynya adalah string yang kita buat sendiri
$mahasiswa = [
    [
    "nama" => "tums",
    "nrp" => "151501010",
    "email" => "tums@gmail.com",
    "jurusan" => "Ilmu komunikasi",
    "gambar" => "tums.jpg"
    ],
    [
    "nama" => "ner",
    "nrp" => "151501011",
    "email" => "ner@gmail.com",
    "jurusan" => "Ilmu komunikasi",
    "gambar" => "ner.jpg"

    ],
];  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>

    <?php foreach( $mahasiswa as $mhs) : ?>
    <ul>
        <li>
            <img src="img/<?= $mhs ["gambar"]; ?>">
        </li>
        <li> Nama : <?= $mhs["nama"]; ?></li>
        <li>  NRP : <?= $mhs["nrp"]; ?></li>
        <li> Email : <?= $mhs["email"]; ?></li>
        <li> Jurusan : <?= $mhs["jurusan"]; ?></li>
    </ul>
    <?php endforeach; ?>

</body>
</html