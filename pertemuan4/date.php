<?php
// date
// untuk menampilkan tanggal dengan format tertentu
//    echo date("1, d-M-Y ");

// time
// UNIX timestamp / EPOCH time
// detik yang sudah berlalu sejak 1 januari 1970
//    echo time();
//  echo date("1", time()-60*60*24*100);

// mktime
// untuk membuat sendiri detik
// mktime(0,0,0,0,0,0,)
// jam, menit, detik, bulan, tanggal, tahun
//  echo date ("1", mktime(0,0,0,1,15,2008));

// strtotime
echo date ("1",strtotime("15 january 2008"));
?>