<!--
Dan Rojas
Mod 1.3
12-Aug-26
-->

<!-- simple php file with html output to prove correct installation of xampp -->

<?php
$title = "Dan's First PHP page";
$greeting = "Hello and welcome.";
?>

<?php
date_default_timezone_set("America/Chicago");
$date = date("F j, Y G:i");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
</head>
<body>
    <header>
        <h1><?= $title ?></h1>
    </header>
    <main>
        <p><?= $greeting ?></p>
        <p><?php echo "Today's date/time is $date"?> CST.</p>
    </main>

</body>
</html>
