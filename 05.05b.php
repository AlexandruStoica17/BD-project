<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Căutare Avocați</title>
</head>
<body>

<h2>Căutare avocați cu un singur contract de asistență juridică</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <input type="submit" value="Caută avocați" name="searchLawyers">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['searchLawyers'])) {
    $servername = "localhost";
    $username = "system";
    $password = "password";
    $dbname = "Alex";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexiune eșuată: " . $conn->connect_error);
    }

    $query2 = "SELECT p.nume
              FROM Persoana p
              WHERE p.id_p IN (
                  SELECT c1.id_avocat FROM Contract_j c1
                  WHERE c1.obiect = 'Asistenta juridica'
                  AND NOT EXISTS (
                      SELECT 1 FROM Contract_j c2
                      WHERE c2.id_avocat = c1.id_avocat
                      AND c2.id_cj <> c1.id_cj
                      AND c2.obiect = 'Asistenta juridica'
                  )
              )";

    $result2 = $conn->query($query2);

    if ($result2->num_rows > 0) {
        echo '<div style="margin: calc(33vh - 100px) auto 0 auto; width: 50%;">'; // Container centrat la aproximativ 1/3 din partea de sus a paginii

        echo '<table style="width: 100%; text-align: center; border-collapse: collapse;">'; // Deschidem tabelul și eliminăm spațiul dintre celule
        echo '<tr><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">Nume avocat</th></tr>'; // Headerul tabelului cu linii

        while ($row = $result2->fetch_assoc()) {
            echo "<tr><td style='border: 1px solid #000; font-size: 20px;'>" . $row["nume"] . "</td></tr>";
        }

        echo '</table>'; // Închidem tabelul
        echo '</div>'; // Închidem containerul centrat
    } else {
        echo "Nu s-au găsit rezultate pentru exercițiul 5.05 b)";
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
