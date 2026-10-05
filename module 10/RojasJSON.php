<!-- Dan Rojas
Mod 10.2
04-Oct-26 -->

<!-- A program containing a form to collect 8 different data points, validate, and return said data in JSON format  -->

<?php
$title = "Dan's JSON page";

$jsonData = "";
$errors = [];

// 1. First Name
$firstName = $_POST["firstName"] ?? "";
if ($firstName === "") {
    $errors[] = "First name is required.";
}

// 2. Last Name
$lastName = $_POST["lastName"] ?? "";
if ($lastName === "") {
    $errors[] = "Last name is required.";
}

// 3. Age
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

// 4. Email
$email = $_POST["email"] ?? "";
if ($email === "") {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email address is invalid.";
}

// 5. Phone
$phone = $_POST["phone"] ?? "";
if ($phone === "") {
    $errors[] = "Phone is required.";
} else {
    $phoneDigits = preg_replace("/\D/", "", $phone);

    if (strlen($phoneDigits) !== 10) {
        $errors[] = "Phone number must contain 10 digits.";
    }
}

// 6. City
$city = $_POST["city"] ?? "";
if ($city === "") {
    $errors[] = "City is required.";
}

// 7. State
$state = $_POST["state"] ?? "";
if ($state === "") {
    $errors[] = "State is required.";
}

// 8. Country
$country = $_POST["country"] ?? "";
if ($country === "") {
    $errors[] = "Country is required.";
}

if (empty($errors)) {
    $data = [
        "firstName" => $firstName,
        "lastName" => $lastName,
        "age" => $age_int,
        "email" => $email,
        "phone" => $phone,
        "city" => $city,
        "state" => $state,
        "country" => $country
    ];

    $jsonData = json_encode($data, JSON_PRETTY_PRINT);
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

    <h1>User input</h1>
    <form method="POST">
        <table border="1">
            <tr>
                <td>First Name:</td>
                <td><input type="text" name="firstName" required></td>
            </tr>
            <tr>
                <td>Last Name:</td>
                <td><input type="text" name="lastName" required></td>
            </tr>
            <tr>
                <td>Age:</td>
                <td><input type="number" name="age" required></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Phone:</td>
                <td><input type="tel" name="phone" required></td>
            </tr>
            <tr>
                <td>City:</td>
                <td><input type="text" name="city" required></td>
            </tr>
            <tr>
                <td>State:</td>
                <td><input type="text" name="state" required></td>
            </tr>
            <tr>
                <td>Country:</td>
                <td><input type="text" name="country" required></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" value="Submit" style="width: 100%;"></td>
            </tr>
        </table>
    </form>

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

    <?php } elseif ($jsonData !== "") { ?>
        <!-- Disaply JSON data -->
        <h1>JSON data</h1>
        <pre><?= htmlspecialchars($jsonData) ?></pre>
    <?php } ?>
</body>

</html>