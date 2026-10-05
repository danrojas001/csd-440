<!-- Dan Rojas
Mod 7.2
12-Sep-26 -->

<!-- Receieves, validates and returns user input in a table or presents a table with all user input errors -->

<?php

$title = "Dan's Form Answers page";

$errors = [];

// 1. firstName
$firstName = $_POST["firstName"] ?? "";
if ($firstName === "") {
    $errors[] = "First name is required.";
}

// 2. lastName
$lastName = $_POST["lastName"] ?? "";
if ($lastName === "") {
    $errors[] = "Last name is required.";
}

// 3.Email
$email = $_POST["email"] ?? "";
if ($email === "") {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email address is invalid.";
}

// 4. Age
$age = $_POST["age"] ?? "";
if ($age === "") {
    $errors[] = "Age is required.";
} elseif (filter_var($age, FILTER_VALIDATE_INT) === false) {
    $errors[] = "Age must be a whole number value.";
} else {
    $age_int = (int)$age;
    if ($age_int < 1 || $age_int > 122) {
        $errors[] = "Age must be between 1 and 122.";
    }
}

// 5. Favorite Food
$favfood = $_POST["favFood"] ?? "";
$validFood = [
    "Sandwich",
    "Burrito",
    "Pad Thai"
];
if ($favfood === "" || !in_array($favfood, $validFood, true)) {
    $errors[] = "Do not modify and submit invlaid options.";
}

// 6. Are you Human?
$isHuman = isset($_POST["isHuman"]);

// 7. GPA
$gpa = $_POST["gpa"] ?? "";
if ($gpa === "") {
    $errors[] = "GPA is required";
} elseif (!is_numeric($gpa)) {
    $errors[] = "GPA must be a numeric value.";
} else {
    $gpa_float = (float)$gpa;
    if ($gpa_float < 0 || $gpa_float > 4) {
        $errors[] = "GPA must be between 0 and 4.";
    }
}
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

    <?php if (!empty($errors)) { ?>

        <!-- Return error messages for all errors made during input -->
        <h1>Errors</h1>
        <table border="3" bordercolor="black">
            <?php foreach ($errors as $error) { ?>
                <tr>
                    <td>
                        <?= $error ?>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <a class="back" href="RojasForm.php">Return to Form</a>

    <?php } else { ?>

        <!-- Return validated and correct input -->
        <h1>Form Answers</h1>
        <table border="3" bordercolor="black">
            <tr>
                <th>Field</th>
                <th>Data</th>
            </tr>
            <tr>
                <td>First Name</td>
                <td><?= $firstName ?></td>
            </tr>
            <tr>
                <td>Last Name</td>
                <td><?= $lastName ?></td>
            </tr>
            <tr>
                <td>Email</td>
                <td><?= $email ?></td>
            </tr>
            <tr>
                <td>Age</td>
                <td><?= $age ?></td>
            </tr>
            <tr>
                <td>Favorite Food</td>
                <td><?= $favfood ?></td>
            </tr>
            <tr>
                <td>Human?</td>
                <td><?= $isHuman ?></td>
            </tr>
            <tr>
                <td>GPA</td>
                <td><?= $gpa ?></td>
            </tr>
        </table>

        <a class="back" href="RojasForm.php">Return to Form</a>

    <?php } ?>


</body>