<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Calcul Salarii</title>
</head>
<body>

<h2>Calcul salarii angajați</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <input type="submit" value="Arată medie salarII" name="showSalaries">
</form>

<?php
$servername = "localhost";
$username = "system";
$password = "password";
$dbname = "Alex";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexiune eșuată: " . $conn->connect_error);
    }

    $query = "SELECT cm.id_angajat, p.nume AS nume_avocat, 
                SUM(cm.salar_baza + COALESCE(comisioane.suma_comisioane, 0)) AS salariu_total
                FROM Contract_m cm
                LEFT JOIN (
                    SELECT cj.id_avocat, SUM(r.suma) AS suma_comisioane
                    FROM Contract_j cj
                    JOIN Rata r ON cj.id_cj = r.id_cj
                    WHERE MONTH(cj.data) = MONTH(CURRENT_DATE()) -- Specificați luna dorită aici, înlocuind CURRENT_DATE() cu data dorită
                    GROUP BY cj.id_avocat
                ) AS comisioane ON cm.id_angajat = comisioane.id_avocat
                JOIN Persoana p ON p.id_p = cm.id_angajat
                WHERE cm.functie = 'avocat'
                GROUP BY cm.id_angajat";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo '<div style="margin: calc(33vh - 100px) auto 0 auto; width: 50%;">';
        echo '<table style="width: 100%; text-align: center; border-collapse: collapse;">';
        echo '<tr><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">ID Angajat</th><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">Nume Avocat</th><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">Salariu Total</th></tr>';

        while ($row = $result->fetch_assoc()) {
            echo "<tr><td style='border: 1px solid #000; font-size: 20px;'>" . $row["id_angajat"] . "</td><td style='border: 1px solid #000; font-size: 20px;'>" . $row["nume_avocat"] . "</td><td style='border: 1px solid #000; font-size: 20px;'>" . $row["salariu_total"] . "</td></tr>";
        }

        echo '</table>';
        echo '</div>';
        echo '<button onclick="window.location.href=\'home.html\'" style="margin-top: 200px; margin-left: 700px; padding: 10px 20px; font-size: 18px;">Revenire</button></div>';

    } else {
        echo "Nu s-au găsit rezultate pentru calculul salariilor.";
    }

    $conn->close();
}
?>
</body>
</html>
