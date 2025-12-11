[11:56, 12/3/2025] kepin: <?php
//$_GET

$mahasiswa = [
    [
    "nama" => "geo",
    "nrp" => "151501010",
    "email" => "geo@gmail.com",
    "jurusan" => "Ilmu komunikasi",
    "gambar" => "geo.jpg"
    ],
    [
    "nama" => "ananda",
    "nrp" => "151501011",
    "email" => "ananda@gmail.com",
    "jurusan" => "Ilmu komunikasi",
    "gambar" => "heru.jpg"

    ],
];  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <ul>
        <?php foreach( $mahasiswa as $mhs) : ?>
            <li>
                <a href="latihan2.php?nama=<?= $mhs["nama"];?>&nrp=<?= $mhs["nrp"]; ?>&email=<?= $mhs["email"]; ?> &jurusan=<?= $mhs["jurusan"];?>&gambar=<?= $mhs["gambar"];?>"><?= $mhs["nama"]; ?></a>
            </li>
            <?php endforeach; ?>
        </ul>
</body>
</html>
[11:56, 12/3/2025] kepin: lat 1 per 7
[11:56, 12/3/2025] kepin: <?php
//cek apakah tidak ada data di $_GET
if(!isset($_GET["nama"]) ||
 !isset($_GET["nrp"]) || 
 !isset($_GET["email"]) ||
 !isset($_GET["jurusan"]) ||
 !isset($_GET["gambar"])
) {
    //redirect
    header("Location: latihan1.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
</head>
<body>
    
<ul>
    <li><img src="img/<?= $_GET["gambar"]; ?>"></li>
    <li><?= $_GET["nama"]; ?></li>
    <li><?= $_GET["nrp"]; ?></li>
    <li><?= $_GET["email"]; ?></li>
    <li><?= $_GET["jurusan"]; ?></li>
</ul>

<a href="latihan1.php">Kembali Ke Daftar Mahasiswa</a>
</body>
</html>