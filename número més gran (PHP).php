<!DOCTYPE html>
<html>
<head>
    <title>Trobar el número més gran</title>
    <meta charset="UTF-8">
</head>
<body>
    <h2>Introdueix tres números</h2>
    
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = (float) $_POST["num1"];
        $num2 = (float) $_POST["num2"];
        $num3 = (float) $_POST["num3"];
        
        $major = max($num1, $num2, $num3);
        
        echo "<h3>El número més gran és: $major</h3>";
    }
    ?>
    
    <form method="post">
        Primer número: <input type="text" name="num1" required><br><br>
        Segon número: <input type="text" name="num2" required><br><br>
        Tercer número: <input type="text" name="num3" required><br><br>
        <input type="submit" value="Trobar el major">
    </form>
</body>
</html>