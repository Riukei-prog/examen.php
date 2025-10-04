(Contador de Pares e Impares)
<?php
$pares = 0;
$impares = 0;

for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 == 0) {
        $pares++;
    } else {
        $impares++;
    }
}

echo "Pares: $pares<br>";
echo "Impares: $impares";
?>

(Tabla de Multiplicar del 8)
<?php
for ($i = 1; $i <= 10; $i++) {
    echo "8 × $i = " . (8 * $i) . "<br>";
}
?>

(Juego: Adivina el Número)
<?php
$numeroSecreto = 7;
$intento = 1;

while ($intento != $numeroSecreto) {
    echo "Intento: $intento<br>";
    $intento++;
}

echo "¡Número adivinado! Era el $numeroSecreto.";
?>

(Suma de Impares del 1 al 100)
<?php
$suma = 0;

for ($i = 1; $i <= 100; $i += 2) {
    $suma += $i;
}

echo "La suma de impares del 1 al 100 es: $suma";
?>

(Verificación para Licencia de Conducir)
<?php
$edad = 30;

if ($edad >= 18 && $edad <= 65) {
    echo "Puede obtener la licencia de conducir.";
} else {
    echo "No cumple los requisitos.";
}
?>

(Dibujo de un Cuadrado con #)

<?php
for ($fila = 1; $fila <= 5; $fila++) {
    for ($col = 1; $col <= 5; $col++) {
        echo "# ";
    }
    echo "<br>";
}
?>

<?php
for ($fila = 1; $fila <= 5; $fila++) {
    for ($col = 1; $col <= 5; $col++) {
        echo "# ";
    }
    echo "<br>";
}
?>

(Clasificación de un Número)
<?php
$numero = -5;

if ($numero > 0) {
    echo "El número es positivo.";
} elseif ($numero < 0) {
    echo "El número es negativo.";
} else {
    echo "El número es cero.";
}
?>

(Impresión Condicional: Mar y Tierra)
<?php
for ($i = 1; $i <= 30; $i++) {
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "MarTierra<br>";
    } elseif ($i % 3 == 0) {
        echo "Mar<br>";
    } elseif ($i % 5 == 0) {
        echo "Tierra<br>";
    } else {
        echo "$i<br>";
    }
}
?>

(Clasificación de Temperatura)
<?php
$temperatura = 22;

if ($temperatura < 10) {
    echo "Fría";
} elseif ($temperatura <= 25) {
    echo "Templada";
} else {
    echo "Calurosa";
}
?>

(Cuenta Regresiva de Año Nuevo)
<?php
for ($i = 10; $i >= 1; $i--) {
    echo "$i...<br>";
}
echo "¡Feliz Año Nuevo!";
?>

