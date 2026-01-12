<?php
$servername = 'localhost';
$kasutajanimi = 'jaleks';
$parool = "12345";
$andmebaasinimi = 'jaleks';

$yhendus = new mysqli($servername, $kasutajanimi, $parool, $andmebaasinimi);
$yhendus->set_charset("utf8");
