
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Căutare Contracte</title>
</head>
<body>

<h2>Căutare contracte</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label for="an">An:</label>
    <input type="text" id="an" name="an" placeholder="Introduceți anul"><br><br>

    <label for="min_pagini">Număr minim de pagini:</label>
    <input type="text" id="min_pagini" name="min_pagini" placeholder="Introduceți numărul minim de pagini"><br><br>

    <label for="max_pagini">Număr maxim de pagini:</label>
    <input type="text" id="max_pagini" name="max_pagini" placeholder="Introduceți numărul maxim de pagini"><br><br>

    <input type="submit" value="Caută" name="searchContracts">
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

    $an = $_POST['an'];
    $min_pagini = $_POST['min_pagini'];
    $max_pagini = $_POST['max_pagini'];

    $query = "SELECT * FROM Contract_j WHERE YEAR(data) = '$an' AND obiect = 'Asistenta juridica' AND nr_pagini BETWEEN '$min_pagini' AND '$max_pagini'";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo '<div style="margin: calc(33vh - 100px) auto 0 auto; width: 50%;">'; 

        echo '<table style="width: 100%; text-align: center; border-collapse: collapse;">'; 
        echo '<tr style="background-color: #f0f0f0;"><th style="border: 1px solid #000; font-size: 24px;">Contract</th><th style="border: 1px solid #000; font-size: 24px;">Număr pagini</th></tr>'; 

        while ($row = $result->fetch_assoc()) {
            
            echo "<tr><td style='border: 1px solid #000; font-size: 20px;'>" . $row["obiect"] . "</td><td style='border: 1px solid #000; font-size: 20px;'>" . $row["nr_pagini"] . "</td></tr>";
        }

        echo '</table>'; 

        echo '</div>'; 
    } else {
        echo "Nu s-au găsit rezultate pentru criteriile introduse.";
    }

    $conn->close();
}
?>

<!-- Butonul pentru revenire -->
<button onclick="window.location.href='http://localhost/projectt/home.html'" style="display: block; margin: 20px auto; padding: 10px 20px; font-size: 18px;">Revenire</button>


</body>
</html>