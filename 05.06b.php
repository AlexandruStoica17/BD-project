 <!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Contracte neachitate</title>
</head>
<body>

<h2>Contracte neachitate</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <input type="submit" value="Afișează contractele neachitate" name="showUnpaidContracts">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "system";
    $password = "password";
    $dbname = "Alex";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexiune eșuată: " . $conn->connect_error);
    }

    $query = "SELECT cj.id_cj
              FROM Contract_j cj
              LEFT JOIN Rata r ON cj.id_cj = r.id_cj
              GROUP BY cj.id_cj, cj.onorar
              HAVING COALESCE(SUM(r.suma), 0) < cj.onorar";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo '<div style="margin: calc(33vh - 100px) auto 0 auto; width: 50%;">';
        echo '<table style="width: 100%; text-align: center; border-collapse: collapse;">';
        echo '<tr><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">Contract neachitat</th></tr>';

        while ($row = $result->fetch_assoc()) {
            echo "<tr><td style='border: 1px solid #000; font-size: 20px;'>" . $row["id_cj"] . "</td></tr>";
        }

        echo '</table>';
        echo '</div>';
        echo '<button onclick="window.location.href=\'home.html\'" style="margin-top: 200px; margin-left: 700px; padding: 10px 20px; font-size: 18px;">Revenire</button></div>';

    } else {
        echo "Nu s-au găsit rezultate pentru contractele neachitate.";
    }

    $conn->close();
}
?>
</body>
</html>