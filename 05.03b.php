<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Căutare Contracte</title>
</head>
<body>

<h2>Căutare contracte</h2>

<!-- Formularul HTML pentru trimiterea datelor -->
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <input type="submit" value="Afișează contractele cu comision 40%" name="searchContracts">
</form>

<?php
// Verificarea dacă s-a trimis formularul
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['searchContracts'])) {
    $servername = "localhost";
    $username = "system";
    $password = "password";
    $dbname = "Alex";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexiune eșuată: " . $conn->connect_error);
    }

    // Utilizarea procedurii ContracteComision
    $query = "CALL ContracteComision();";

    $result = $conn->query($query);

    if ($result) {
        if ($result->num_rows > 0) {
            echo '<div style="margin: calc(33vh - 100px) auto 0 auto; width: 50%;">'; // Container centrat la aproximativ 1/3 din partea de sus a paginii

            echo '<table style="width: 100%; text-align: center; border-collapse: collapse;">'; // Deschidem tabelul și eliminăm spațiul dintre celule
            echo '<tr><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">Contract muncă</th><th style="border: 1px solid #000; font-size: 24px; background-color: #f0f0f0;">Salariu bază</th></tr>'; // Headerul tabelului cu linii

            while ($row = $result->fetch_assoc()) {
                // Afișare rezultate
                echo "<tr><td style='border: 1px solid #000; font-size: 20px;'>" . $row["id_cm"] . "</td><td style='border: 1px solid #000; font-size: 20px;'>" . $row["salar_baza"] . "</td></tr>";
            }

            echo '</table>'; // Închidem tabelul

            echo '</div>'; // Închidem containerul centrat
        } else {
            echo "Nu s-au găsit rezultate pentru exercițiul 5.03 b)";
        }
    } else {
        echo "Eroare la executarea procedurii stocate";
    }

    $conn->close();
}
?>

<!-- Butonul pentru revenire -->
<button onclick="window.location.href='http://localhost/projectt/home.html'" style="display: block; margin: 20px auto; padding: 10px 20px; font-size: 18px;">Revenire</button>

</body>
</html>
