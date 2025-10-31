<?php
// Demanar tres números a l'usuari
echo "Introdueix el primer número: ";
$num1 = (float) fgets(STDIN);

echo "Introdueix el segon número: ";
$num2 = (float) fgets(STDIN);

echo "Introdueix el tercer número: ";
$num3 = (float) fgets(STDIN);

// Trobar el número més gran
$major = $num1;

if ($num2 > $major) {
    $major = $num2;
}

if ($num3 > $major) {
    $major = $num3;
}

// Mostrar el resultat
echo "El número més gran és: $major\n";
?>