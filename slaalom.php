<?php
require_once("funktioon.php");

global $yhendus;
if(!empty($_REQUEST["korras_id"])){
    slaalomKorras($_REQUEST["korras_id"]);
}
if(!empty($_REQUEST["vigane_id"])){
    slaalomVigane($_REQUEST["vigane_id"]);
}
?>
<!doctype html>
<html>
<head>
    <title>Slaalom</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include('nav.php'); ?>
<h1>Slaalom</h1>
<table>
    <?php
    slaalomtabel();
    ?>
</table>
</body>
</html>