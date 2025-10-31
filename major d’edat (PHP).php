  <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nota = $_POST["nota"];

        if (is_numeric($nota)) {
            $nota = floatval($nota); // Convertir a número decimal
            
            if ($nota >= 1 && $nota <= 10) {
                if ($nota >= 5) {
                    echo "<p style='color: green;'>✅ Aprovat amb un $nota</p>";
                } else {
                    echo "<p style='color: red;'>❌ Suspès amb un $nota</p>";
                }
            } else {
                echo "<p style='color: orange;'>⚠️ La nota ha de ser entre 1 i 10.</p>";
            }
        } else {
            echo "<p style='color: orange;'>⚠️ No has introduït un número vàlid.</p>";
        }
    }
    ?>
</body>
</html>