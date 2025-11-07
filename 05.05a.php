<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Căutare Contracte</title>
</head>
<body>

<h2>Căutare contracte</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label for="id_cj">Id contract juridic:</label>
    <input type="text" id="id_cj" name="id_cj" placeholder="Introduceți id-ul contractului juridic"><br><br>

    <input type="submit" value="Caută contracte" name="searchContracts">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['searchContracts'])) {
    $servername = "localhost";
    $username = "system";
    $password = "password";
    $dbname = "Alex";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexiune eșuată: " . $conn->connect_error);
    }

    $id_cj_input = $_POST['id_cj'];

    $query = "SELECT * FROM Contract_j cj1
              WHERE obiect = 'Asistenta juridica'
              AND EXISTS (
                  SELECT 1 FROM Contract_j cj2
                  WHERE cj2.id_cj = $id_cj_input AND cj1.onorar > cj2.onorar
              )";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo '<div style="margin: calc(33vh - 100px) auto 0 auto; width: 50%;">'; // Container centrat la aproximativ 1/3 din partea de sus a paginii

        echo '<table style="width: 100%; text-align: center; border-collapse: collapse;">'; // Deschidem tabelul și eliminăm spațiul dintre celule
        echo '<tr><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">Contract</th><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">Onorar</th></tr>'; // Headerul tabelului cu linii

        while ($row = $result->fetch_assoc()) {
            echo "<tr><td style='border: 1px solid #000; font-size: 20px;'>" . $row["id_cj"] . "</td><td style='border: 1px solid #000; font-size: 20px;'>" . $row["onorar"] . "</td></tr>";
        }

        echo '</table>'; // Închidem tabelul
        echo '</div>'; // Închidem containerul centrat
    } else {
        echo "Nu s-au găsit rezultate pentru exercițiul 5.05 a)";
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
