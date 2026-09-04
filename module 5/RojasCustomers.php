<!--
Dan Rojas
Mod 5.2
30-Aug-26
-->

<!-- A program that takes an array of customers and displays variations of that list using array_filter() -->

<?php
include 'Functions.php';
$title = "Dan's Customers page";

// Array of customers
$customers = [
    [
        "firstName" => "Saige",
        "lastName"  => "Fuentes",
        "age"       => 18,
        "phone"     => "202-555-0143"
    ],
    [
        "firstName" => "Bowen",
        "lastName"  => "Higgins",
        "age"       => 35,
        "phone"     => "312-555-0177"
    ],
    [
        "firstName" => "Leighton",
        "lastName"  => "Kramer",
        "age"       => 22,
        "phone"     => "415-555-0112"
    ],
    [
        "firstName" => "Kylan",
        "lastName"  => "Gentry",
        "age"       => 24,
        "phone"     => "617-555-0195"
    ],
    [
        "firstName" => "Amelie",
        "lastName"  => "Griffith",
        "age"       => 31,
        "phone"     => "702-555-0104"
    ],
    [
        "firstName" => "Franklin",
        "lastName"  => "Sierra",
        "age"       => 48,
        "phone"     => "212-555-0168"
    ],
    [
        "firstName" => "Marceline",
        "lastName"  => "Avila",
        "age"       => 15,
        "phone"     => "305-555-0731"
    ],
    [
        "firstName" => "Jaylen",
        "lastName"  => "Blackwell",
        "age"       => 10,
        "phone"     => "206-555-0155"
    ],
    [
        "firstName" => "Saoirse",
        "lastName"  => "Conrad",
        "age"       => 74,
        "phone"     => "512-555-0189"
    ],
    [
        "firstName" => "Dilan",
        "lastName"  => "Wolf",
        "age"       => 21,
        "phone"     => "404-555-0120"
    ]
];

// Functions used in array_filter()
function startsWithFirstHalf(String $firstName)
{
    $firstLetter = strtoupper(substr($firstName, 0, 1));
    return $firstLetter >= "A" && $firstLetter <= "M";
}

function startsWithSecondHalf(String $lastName)
{
    $firstLetter = strtoupper(substr($lastName, 0, 1));
    return $firstLetter >= "N" && $firstLetter <= "Z";
}

function oldEnoughToDrink(int $age)
{
    return $age >= 21;
}

function containsNumberSeven(String $phone)
{
    return str_contains((string) $phone, "7");
}

// New arrays created by using array_filter()
$firstHalfCustomers = array_filter($customers, function ($customer) {
    return startsWithFirstHalf($customer["firstName"]);
});

$secondHalfCustomers = array_filter($customers, function ($customer) {
    return startsWithSecondHalf($customer["lastName"]);
});

$ofAgeCustomers = array_filter($customers, function ($customer) {
    return oldEnoughToDrink($customer["age"]);
});

$phoneContainsSeven = array_filter($customers, function ($customer) {
    return containsNumberSeven($customer["phone"]);
});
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
                    <td colspan='4'>All customers</td>
                </tr>
                <tr>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Age</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $customer) { ?>
                    <tr>
                        <td><?= $customer["firstName"] ?></td>
                        <td><?= $customer["lastName"] ?></td>
                        <td><?= $customer["age"] ?></td>
                        <td><?= $customer["phone"] ?></td>
                    <?php }; ?>
            </tbody>
        </table>
        <br>
        <table border='1'>
            <thead>
                <tr>
                    <td colspan='4'>First names starting with A-M</td>
                </tr>
                <thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Age</th>
                        <th>Phone</th>
                    </tr>
                </thead>
            </thead>
            <tbody>
                <?php foreach ($firstHalfCustomers as $customer) { ?>
                    <tr>
                        <td><?= $customer["firstName"] ?></td>
                        <td><?= $customer["lastName"] ?></td>
                        <td><?= $customer["age"] ?></td>
                        <td><?= $customer["phone"] ?></td>
                    <?php }; ?>
            </tbody>
        </table>
        <br>
        <table border='1'>
            <thead>
                <tr>
                    <td colspan='4'>Last names starting with N-Z</td>
                </tr>
                <thead>
                    <tr>
                        <th>Last Name</th>
                        <th>First Name</th>
                        <th>Age</th>
                        <th>Phone</th>
                    </tr>
                </thead>
            </thead>
            <tbody>
                <?php foreach ($secondHalfCustomers as $customer) { ?>
                    <tr>
                        <td><?= $customer["lastName"] ?></td>
                        <td><?= $customer["firstName"] ?></td>
                        <td><?= $customer["age"] ?></td>
                        <td><?= $customer["phone"] ?></td>
                    <?php }; ?>
            </tbody>
        </table>
        <br>
        <table border='1'>
            <thead>
                <tr>
                    <td colspan='4'>Old enough to drink (21)</td>
                </tr>
                <thead>
                    <tr>
                        <th>Age</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Phone</th>
                    </tr>
                </thead>
            </thead>
            <tbody>
                <?php foreach ($ofAgeCustomers as $customer) { ?>
                    <tr>
                        <td><?= $customer["age"] ?></td>
                        <td><?= $customer["lastName"] ?></td>
                        <td><?= $customer["firstName"] ?></td>
                        <td><?= $customer["phone"] ?></td>
                    <?php }; ?>
            </tbody>
        </table>
        <br>
        <table border='1'>
            <thead>
                <tr>
                    <td colspan='4'>Phone number cointains a '7'</td>
                </tr>
                <thead>
                    <tr>
                        <th>Phone</th>
                        <th>Age</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                    </tr>
                </thead>
            </thead>
            <tbody>
                <?php foreach ($phoneContainsSeven as $customer) { ?>
                    <tr>
                        <td><?= $customer["phone"] ?></td>
                        <td><?= $customer["age"] ?></td>
                        <td><?= $customer["lastName"] ?></td>
                        <td><?= $customer["firstName"] ?></td>
                    <?php }; ?>
            </tbody>
        </table>
    </main>
</body>

</html>