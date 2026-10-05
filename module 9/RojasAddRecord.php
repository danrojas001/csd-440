<!-- Dan Rojas
Mod 9.2
27-Sep-26 -->

<!-- The Add page which allows the user to add a single new chili pepper to the chili_peppers table -->


<?php
$title = "Dan's Pepper Add page";

mysqli_report(MYSQLI_REPORT_OFF);

// DB connection
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

if ($conn->connect_error) {
    die("ERROR: Unable to connect: " . $conn->connect_error);
}

$message = "";

// INSERT user input as new record
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strtolower($_POST["name"]);
    $origin = strtolower($_POST["origin"]);
    $scoville = $_POST["scoville"];
    $color = strtolower($_POST["color"]);

    $stmt = $conn->prepare("INSERT INTO chili_peppers (name, origin, scoville, color) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $name, $origin, $scoville, $color);

    if ($stmt->execute()) {
        $message = "New pepper successfully added.";
    } else {
        $message = "ERROR: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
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
    <br>
    <form method="POST">
        <table border="1">
            <tr>
                <td><label for="name">Name:</label></td>
                <td><input type="text" name="name" required></td>
            </tr>
            <tr>
                <td><label for="origin">Pepper Origin:</label></td>
                <td><input type="text" name="origin" required></td>
            </tr>
            <tr>
                <td><label for="scoville">Scoville:</label></td>
                <td><input type="number" name="scoville" required></td>
            </tr>
            <tr>
                <td><label for="color">Color:</label></td>
                <td><input type="text" name="color" required></td>
            </tr>
        </table>
        <br>
        <button type="submit">Add chili pepper</button>
    </form>
    <br>
    <?php if ($message) { ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php } ?>

</body>

</html>