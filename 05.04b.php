<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Afișare Detalii Contracte</title>
</head>
<body>

<h2>Afișare detalii contracte</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <input type="submit" value="Afișează detalii contracte" name="showDetails">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['showDetails'])) {
    $servername = "localhost";
    $username = "system";
    $password = "password";
    $dbname = "Alex";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexiune eșuată: " . $conn->connect_error);
    }

    $query = "SELECT DISTINCT a.id_cj AS Contract1,
                      a.id_r AS `Nr Rata`,
                      a.data,
                      a.suma,
                      b.id_cj AS Contract2,
                      CASE
                          WHEN MOD((SELECT MAX(id_r) FROM rata x WHERE x.id_cj = b.id_cj), 2) = 1 THEN NULL
                          ELSE b.id_r
                      END AS `Nr Rata`,
                      CASE
                          WHEN MOD((SELECT MAX(id_r) FROM rata y WHERE y.id_cj = b.id_cj), 2) = 1 THEN NULL
                          ELSE b.data
                      END AS `Data`,
                      CASE
                          WHEN MOD((SELECT MAX(id_r) FROM rata z WHERE z.id_cj = b.id_cj), 2) = 1 THEN NULL
                          ELSE b.suma
                      END AS `Suma`
              FROM rata a
              INNER JOIN rata b ON a.id_cj = b.id_cj
              WHERE a.id_r > 0 AND a.id_r < b.id_r AND a.id_r = b.id_r - 1
              ORDER BY a.id_cj, a.id_r";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo '<div style="margin: calc(33vh - 100px) auto 0 auto; width: 50%;">'; // Container centrat la aproximativ 1/3 din partea de sus a paginii

        while ($row = $result->fetch_assoc()) {
            // Afișare rezultate
            echo "<p style='text-align: center; font-size: 20px; margin-top: 20px;'>Contract1: " . $row["Contract1"] . " - Contract2: " . $row["Contract2"] . "</p>";
        }

        echo '</div>'; // Închidem containerul centrat
    } else {
        echo "Nu s-au găsit rezultate pentru exercițiul 5.04 b)";
    }

    $conn->close();
}
?>

<!-- Butonul pentru revenire -->
<div style="text-align: center; margin-top: 20px;">
    <button onclick="window.location.href='home.html'" style="padding: 10px 20px; font-size: 18px;">Revenire</button>
</div>

</body>
</html>
