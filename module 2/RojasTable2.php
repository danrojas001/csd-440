<!-- 
Dan Rojas
Mod 2.2
16-Aug-26 
-->

<!-- A program that creates an HTML table using a PHP nested loop structure
 filled with random numbers while not using PHP to display table tags -->

<?php
$title = "Dan's Table2 page";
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
        <table border='1'>
            <thead>
                <tr>
                    <td colspan='10'>10 X 10 random number table</td>
                </tr>
            </thead>
            <tbody>
                <?php
                for ($i = 0; $i < 10; ++$i) {
                ?>
                    <tr>
                        <?php
                        for ($j = 0; $j < 10; ++$j) {
                        ?>
                            <td>
                                <?php
                                echo (rand(1, 9));
                                ?>
                            </td>
                        <?php
                        }
                        ?>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </main>
</body>

</html>