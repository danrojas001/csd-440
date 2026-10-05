<!-- Dan Rojas
Mod 9.2
27-Sep-26 -->

<!-- The Query page which takes a pepper name (UNIQUE) from a dropdown and querys the chili_peppers table for its associated data -->


<?php
$title = "Dan's Pepper Search page";

mysqli_report(MYSQLI_REPORT_OFF);

// DB connection
$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

if ($conn->connect_error) {
    die("ERROR: Unable to connect: " . $conn->connect_error);
}

// Get list of names for dropdown
$sql = "SELECT name FROM chili_peppers Order BY name";
$result = $conn->query($sql);

// Get record by pepper name
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];

    $stmt = $conn->prepare("SELECT * FROM chili_peppers WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();

    $pepper = $stmt->get_result()->fetch_assoc();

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
        <label for="name">Pepper:</label>
        <select name="name">
            <?php
            while ($row = $result->fetch_assoc()) { ?>
                <option value="<?= htmlspecialchars($row["name"]) ?>">
                    <?= htmlspecialchars($row["name"]) ?>
                </option>
            <?php } ?>
        </select>
        <button type="submit">Display Pepper Info</button>
    </form>
    <br>
    <?php
    if (isset($pepper)) { ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Origin</th>
                <th>Scoville</th>
                <th>Color</th>
            </tr>
            <tr>
                <td><?= htmlspecialchars($pepper["id"]) ?></td>
                <td><?= htmlspecialchars($pepper["name"]) ?></td>
                <td><?= htmlspecialchars($pepper["origin"]) ?></td>
                <td><?= number_format($pepper["scoville"]) ?></td>
                <td><?= htmlspecialchars($pepper["color"]) ?></td>
            </tr>
        </table>
    <?php } ?>
</body>

</html>