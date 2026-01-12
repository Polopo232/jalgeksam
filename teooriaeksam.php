<?php
require_once("config.php");
global $yhendus;
if(!empty($_REQUEST["teooriatulemus"])){
    $kask=$yhendus->prepare(
        "UPDATE jalgrattaeksam SET teooriatulemus=? WHERE id=?");
    $kask->bind_param("ii", $_REQUEST["teooriatulemus"], $_REQUEST["id"]); $kask->execute();
}
$kask=$yhendus->prepare("SELECT id, eesnimi, perekonnanimi   FROM jalgrattaeksam WHERE teooriatulemus=-1");
$kask->bind_result($id, $eesnimi, $perekonnanimi);
$kask->execute();
?>
<!doctype html>
<html>
<head><title>Teooriaeksam</title>
    <link rel="stylesheet" href="style.css"></head>
<body>
<?php include('nav.php'); ?>
<h1>Teooriaeksam</h1>
<table>
    <?php
    while($kask->fetch()){
        echo "<tr><td>$eesnimi</td><td>$perekonnanimi</td><td>
            <form action='?'>
                <input type='hidden' name='id' value='$id' />
                <input type='number' name='teooriatulemus' min='0' max='100' />
                <input type='submit' value='Sisesta tulemus' />
            </form></td></tr>";
    }
    ?>
</table>
</body>
</html>