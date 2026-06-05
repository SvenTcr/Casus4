<?php
include 'db.php';

$sql = "SELECT * FROM history ORDER BY id DESC";

$errorMessage = "";
$result = $conn->query($sql);

if ($result === false) {
    $errorMessage = "Databasefout: " . $conn->error;
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Geschiedenis</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Geschiedenis</h1>

    <table>

        <tr>

            <th>ID</th>
            <th>Getal 1</th>
            <th>Getal 2</th>
            <th>Bewerking</th>
            <th>Resultaat</th>

        </tr>

        <?php if (!empty($errorMessage)): ?>
            <tr>
                <td colspan="5" style="color: red; text-align: center;">
                    <?php echo htmlspecialchars($errorMessage); ?>
                </td>
            </tr>
        <?php elseif ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()) { ?>

            <tr>

         <td><?php echo $row['id']; ?></td>

            <td><?php echo $row['getal1']; ?></td>

            <td><?php echo $row['getal2']; ?></td>

            <td><?php echo $row['bewerking']; ?></td>

            <td><?php echo $row['resultaat']; ?></td>

        </tr>

            <?php } ?>
        <?php elseif (empty($errorMessage)): ?>
            <tr>
                <td colspan="5" style="text-align: center;">
                    Geen historische berekeningen gevonden.
                </td>
            </tr>
        <?php endif; ?>

    </table>

    <br>

    <a href="index.php">

        Terug

    </a>

</div>

</body>
</html>
