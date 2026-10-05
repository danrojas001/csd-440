<!-- Dan Rojas
Mod 9.2
27-Sep-26 -->

<!-- The index page for mod 9.2 -->


<?php
$title = "Dan's Pepper Index page";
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
        <nav>
            <a href="RojasIndex.php">HOME</a><br>
            <a href="RojasQueryRecord.php">QUERY RECORD</a><br>
            <a href="RojasAddRecord.php">ADD RECORD</a>
        </nav>
    </header>
</body>

</html>