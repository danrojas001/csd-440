<!-- Dan Rojas
Mod 8.2
20-Sep-26 -->

<!-- A program that provides the user 4 buttons to create, populate (with a small data set), query (displays table data), and drop the chili_peppers table -->

<?php
$title = "Dan's create, populate, query, and drop Table page";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli("localhost", "student1", "pass", "baseball_01");

if ($conn->connect_error) {
    die("ERROR: Unable to connect: " . $conn->connect_error);
}

$message = "";
$rows = [];

if (isset($_POST["action"])) {

    switch ($_POST["action"]) {

        // Create Table
        case "create":
            $sql = "CREATE TABLE IF NOT EXISTS chili_peppers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) UNIQUE,
            origin VARCHAR(50),
            scoville INT,
            color VARCHAR(50)
            )";

            if ($conn->query($sql)) {
                $message = "Chili Peppers table created succesfully.";
            } else {
                $message = "ERROR: " . $conn->error;
            }
            break;

        // Populate Table
        case "populate":
            $sql = "INSERT INTO chili_peppers (name, origin, scoville, color)
            VALUES
            ('jalapeno', 'mexico', 8000, 'green'),
            ('serrano', 'mexico', 23000, 'green'),
            ('habanero', 'mexico', 350000, 'orange'),
            ('ghost', 'india', 1000000, 'red'),
            ('reaper', 'usa', 2200000, 'red'
            )";

            if ($conn->query($sql)) {
                $message = "Chili Peppers table populated succesfully.";
            } else {
                $message = "ERROR: " . $conn->error;
            }
            break;

        // Query Table
        case "query":
            $sql = "SELECT * FROM chili_peppers";
            $result = $conn->query($sql);

            if ($result === false) {
                $message = "Chili Peppers table does not exist.";
            } elseif ($result->num_rows === 0) {
                $message = "Chili Peppers table contains no records.";
            } else {
                while ($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                }
                $message = "Chili Peppers table queried successfully.";
            }
            break;


        // Drop Table
        case "drop":
            $sql = "DROP TABLE IF EXISTS chili_peppers";

            if ($conn->query($sql)) {
                $message = "Chili Peppers table dropped succesfully.";
            } else {
                $message = "ERROR: " . $conn->error;
            }
            break;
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

    <form method="POST">
        <button type="submit" name="action" value="create">Create Table</button>
        <button type="submit" name="action" value="populate">Populate Table</button>
        <button type="submit" name="action" value="query">Query Table</button>
        <button type="submit" name="action" value="drop">Drop Table</button>
    </form>

    <?php if ($message) { ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php } ?>

    <?php if (!empty($rows)) { ?>
        <h2>Chili Peppers</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Origin</th>
                <th>Scoville</th>
                <th>Color</th>
            </tr>
            <?php foreach ($rows as $row) { ?>
                <tr>
                    <td><?= htmlspecialchars($row["id"]) ?></td>
                    <td><?= htmlspecialchars($row["name"]) ?></td>
                    <td><?= htmlspecialchars($row["origin"]) ?></td>
                    <td><?= number_format($row["scoville"]) ?></td>
                    <td><?= htmlspecialchars($row["color"]) ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>

</body>

</html>