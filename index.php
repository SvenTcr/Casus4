<?php
include 'db.php';

$resultaat = "";

if(isset($_POST['bereken'])) {

    $getal1 = $_POST['getal1'];
    $getal2 = $_POST['getal2'];
    $bewerking = $_POST['bewerking'];

    switch($bewerking) {

        case "optellen":
            $resultaat = $getal1 + $getal2;
            break;

        case "aftrekken":
            $resultaat = $getal1 - $getal2;
            break;

        case "vermenigvuldigen":
            $resultaat = $getal1 * $getal2;
            break;

        case "delen":

            if($getal2 == 0) {
                $resultaat = "Kan niet delen door 0";
            } else {
                $resultaat = $getal1 / $getal2;
            }

            break;

        case "macht":
            $resultaat = pow($getal1, $getal2);
            break;

        case "modulo":
            $resultaat = $getal1 % $getal2;
            break;

        case "wortel":
            $resultaat = sqrt($getal1);
            break;
    }

    // Afronden
    if(is_numeric($resultaat) && $_POST['decimalen'] != "") {

        $decimalen = intval($_POST['decimalen']);

        $resultaat = round($resultaat, $decimalen);
    }

    // Opslaan in database
    if(is_numeric($resultaat)) {

        $sql = "INSERT INTO berekeningen 
                (getal1, getal2, bewerking, resultaat)
                VALUES
                ('$getal1', '$getal2', '$bewerking', '$resultaat')";

        $conn->query($sql);
    }
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Uitgebreide Rekenmachine</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Geweldige Rekenmachine</h1>

    <form method="POST">

        <input type="number"
               step="any"
               name="getal1"
               placeholder="Eerste getal"
               required>

        <input type="number"
               step="any"
               name="getal2"
               placeholder="Tweede getal">

        <select name="bewerking">

            <option value="optellen">Optellen (+)</option>

            <option value="aftrekken">Aftrekken (-)</option>

            <option value="vermenigvuldigen">Vermenigvuldigen (*)</option>

            <option value="delen">Delen (/)</option>

            <option value="macht">Macht (^)</option>

            <option value="modulo">Modulo (%)</option>

            <option value="wortel">Wortel √</option>

        </select>

         <input type="number"
               name="decimalen"
               placeholder="Aantal decimalen">

        <button type="submit" name="bereken">

            Bereken

        </button>

    </form>

    <div class="resultaat">

        <h2>Resultaat:</h2>

        <p>

            <?php echo $resultaat; ?>

        </p>

    </div>

    <br>

    <a href="history.php">

        Bekijk geschiedenis

    </a>

</div>

</body>
</html>
