<!-- Dan Rojas
Mod 7.2
12-Sep-26 -->

<!-- A program that prompts a user to enter seven different fields of data, using a minimum of four different data type entries -->

<?php
$title = "Dan's Form page";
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
    <form action="RojasPost.php" method="post">
        <table>
            <tr>
                <!-- 1. String text -->
                <td><label for="firstName">First Name:</label></td>
                <td><input type="text" id="firstName" name="firstName"></td>
            </tr>

            <tr>
                <!-- 2. String text -->
                <td><label for="lastName">Last Name:</label></td>
                <td><input type="text" id="lastName" name="lastName"></td>
            </tr>

            <tr>
                <!-- 3. Email text -->
                <td><label for="email">Email:</label></td>
                <td><input type="email" id="email" name="email"></td>
            </tr>

            <tr>
                <!-- 4. Int number -->
                <td><label for="age">Age:</label></td>
                <td><input type="number" id="age" name="age" min="1" max="122"></td>
            </tr>

            <tr>
                <!-- 5. String dropdown -->
                <td><label for="favFood">Pick your favorite:</label></td>
                <td>
                    <select id="favFood" name="favFood">
                        <option value="Sandwich">Sandwich</option>
                        <option value="Burrito">Burrito</option>
                        <option value="Pad Thai">Pad Thai</option>
                    </select>
                </td>
            </tr>

            <tr>
                <!-- 6. Boolean checkbox -->
                <td>Are you human?</td>
                <td>
                    <input type="checkbox" id="isHuman" name="isHuman" value="yes">
                    <label for="isHuman">Yes</label>
                </td>
            </tr>

            <tr>
                <!-- 7. Float number -->
                <td><label for="gpa">Current GPA:</label></td>
                <td><input type="number" id="gpa" name="gpa" min="0" max="4" step=".01"></td>
            </tr>

            <tr>
                <td><input type="submit" value="Submit"></td>
            </tr>
        </table>
    </form>
</body>

</html>