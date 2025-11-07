<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Căutare Clienți pentru Avocat</title>
</head>
<body>

<h2>Căutare clienți pentru avocat</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label for="avocat">Nume avocat:</label>
    <input type="text" id="avocat" name="avocat">
    <input type="submit" value="Caută clienți" name="searchClients">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['searchClients'])) {
    $servername = "localhost";
    $username = "system";
    $password = "password";
    $dbname = "Alex";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexiune eșuată: " . $conn->connect_error);
    }

    // Obține numele introdus în câmpul avocat din formular
    $avocat = $_POST['avocat'];

    // Construiește interogarea SQL folosind numele introdus
    $query = "SELECT p_client.nume AS nume_client
              FROM Contract_j cj
              JOIN Persoana p_client ON cj.id_client = p_client.id_p
              JOIN Persoana p_avocat ON cj.id_avocat = p_avocat.id_p
              WHERE p_avocat.nume = '$avocat'";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo '<div style="margin: calc(33vh - 100px) auto 0 auto; width: 50%;">'; // Container centrat la aproximativ 1/3 din partea de sus a paginii

        echo '<table style="width: 100%; text-align: center; border-collapse: collapse;">'; // Deschidem tabelul și eliminăm spațiul dintre celule
        echo '<tr style="background-color: #f0f0f0;"><th style="border: 1px solid #000; font-size: 24px;">Nume client</th></tr>'; // Headerul tabelului cu linii

        while ($row = $result->fetch_assoc()) {
            // Afișăm fiecare rând în tabel cu linii între celule
            echo "<tr><td style='border: 1px solid #000; font-size: 20px;'>" . $row["nume_client"] . "</td></tr>";
        }

        echo '</table>'; // Închidem tabelul

        echo '</div>'; // Închidem containerul centrat
    } else {
        echo "Nu s-au găsit rezultate pentru exercițiul 5.04 a)";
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
