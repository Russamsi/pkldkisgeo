<?php
// pertemuan 2 - PHP Dasar
// sintaks PHP

// standar Output
// echo, print sama saja bisa untuk mencetak array
// print_r
// var_dump untuk menghitung jumlah huruf dan spasi

// penulisan sintaks php
// 1. php di dalam html
// 2. html di dalam php

// variabel dan tipe data
// variabel
// tidak boleh diawali dengan angka, tapi boleh mengandung angka
// $nama = "geo";
// echo "Halo, nama saya $nama";

// operator
// aritmatika
// + - * / %
// echo 1 + 1;
// $x = 10;
// $y = 20;
// echo $x * $y;

// penggabung string / concatenation / concat
// .
// untuk memakai spasi . " " .
// $nama_depan ="geo";
// $nama_belakang ="russamsi";
// echo $nama_depan . " " . $nama_belakang;

// Assignment
// =, +=, -=, *=, /=, %=, .=
// $x = 1;
// $x -=5;
// echo $x;
// $nama = "geo";
// $nama .= " ";
// $nama .= "russamsi";
// echo $nama;

// perbandingan
// <, >, <=, >=, ==, !=
// var_dump(1 == "1");


// identitas
// ===, !==
// var_dump(1 === "1");

// logika
// &&, ||, !
$x = 30;
var_dump($x < 20 || $x % 2 == 0);



?>