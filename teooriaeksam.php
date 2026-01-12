<?php
require_once("funktioon.php");
global $yhendus;
if(!empty($_REQUEST["teooriatulemus"])){
    teoriatulemus($_REQUEST["teooriatulemus"], $_REQUEST["id"]);
}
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
        see_table();
    ?>
</table>
</body>
</html>