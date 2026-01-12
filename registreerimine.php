<?php
require_once("funktioon.php");
global $yhendus;
if(isSet($_REQUEST["sisestusnupp"])){
    $eesnimi = $_REQUEST["eesnimi"];
    $perekonnanimi = $_REQUEST["perekonnanimi"];

    registrerimine($eesnimi, $perekonnanimi);

        header("Location: teooriaeksam.php");
        exit();
}
?>
<!doctype html>
<html>
<head>
    <title>Kasutaja registreerimine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include('nav.php'); ?>
<h1>Registreerimine</h1>
<?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form action="?">
    <dl>
        <dt>Eesnimi:</dt>
        <dd><input type="text" name="eesnimi" /></dd>
        <dt>Perekonnanimi:</dt>
        <dd><input type="text" name="perekonnanimi" /></dd>
        <dt><input type="submit" name="sisestusnupp" value="Sisesta" /></dt>
    </dl>
</form>
</body>
</html>