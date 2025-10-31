<?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lletra = strtolower($_POST["lletra"]);

    if (!ctype_alpha($lletra)) {
      echo "<p>No has introduït una lletra vàlida.</p>";
    } else {
      $vocals = ['a', 'e', 'i', 'o', 'u'];
      if (in_array($lletra, $vocals)) {
        echo "<p>La lletra <strong>$lletra</strong> és una <strong>vocal</strong>.</p>";
      } else {
        echo "<p>La lletra <strong>$lletra</strong> és una <strong>consonant</strong>.</p>";
      }
    }
  }
  ?>
</body>
</html>