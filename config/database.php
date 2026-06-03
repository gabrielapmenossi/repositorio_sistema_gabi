<?php

$localhost = 'localhost';
$my_user = "root";
$my_password = "";
$my_db = "sistema_gabi_db";

error_reporting(1);
mysqli_report(MYSQLI_REPORT_OFF);
$mysqli = mysqli_connect($localhost, $my_user, $my_password, $my_db);
if (mysqli_connect_errno()) {
    throw new RuntimeException('mysqli connection error: ' . mysqli_connect_error());
}

/* Defina o conjunto de caracteres desejado após estabelecer uma conexão */
mysqli_set_charset($mysqli, 'utf8mb4');
if (mysqli_errno($mysqli)) {
    throw new RuntimeException('mysqli error: ' . mysqli_error($mysqli));
}
