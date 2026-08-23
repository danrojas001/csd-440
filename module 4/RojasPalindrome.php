<!--
Dan Rojas
Mod 4.2
19-Aug-26
-->

<!-- A program that displays an array words forwards and backwords and states if they are palindromes -->

<?php
$title = "Dan's Palindrome page";
$words = array("racecar", "level", "rotor", "burrtio", "taco", "torta");

function palindromeChecker(String $word)
{
    echo "<td> $word </td>", "<td>", strrev($word), "</td>"; // Places the word and it's reversed version in their own <td> elements
    if ($word == strrev($word)) { // Compares the word as given with reversed version
        echo "<td> This is a Palindrome. </td>";
    } else {
        echo "<td> This is not a Palindrome. </td>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        td {
            padding: 5px;
        }

        thead tr {
            background-color: lightblue;
            font-weight: bold;
        }
    </style>
    <title><?= $title ?></title>
</head>

<body>
    <header>
        <h1><?= $title ?></h1>
    </header>
    <main>
        <table border="3" bordercolor="black">
            <thead>
                <tr>
                    <td>Forwards</td>
                    <td>Backwards</td>
                    <td>Is this a palindrome?</td>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($words as $word) {
                ?>
                    <tr>
                        <?php
                        palindromeChecker($word);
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