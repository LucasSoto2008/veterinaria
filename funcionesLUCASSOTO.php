<?php

function obtenerFactorEspecie(string $especie): float
{
    return match ($especie) {
        "perro"              => 1.0,
        "gato"               => 1.1,
        "conejo", "hamster"  => 1.2,
        "reptil", "ave"      => 1.35,
        default              => 1.15,
    };
}

function obtenerDescuentoEdad(int $edad): float
{
    if ($edad < 1) {
        return 0.15;
    } elseif ($edad <= 8) {
        return 0.0;
    } else {
        return 0.10;
    }
}

function calcularPrecio(int $precioBase, string $especie, int $edad): float
{
    $factor    = obtenerFactorEspecie($especie);
    $descuento = obtenerDescuentoEdad($edad);
    return round($precioBase * $factor * (1 - $descuento), 2);
}
function generarFicha(string $nombre, string $especie, int $edad, float $peso, bool $vacunado): string
{
    $vacunado_texto = $vacunado ? "Sí" : "No";
    $etapa          = ($edad >= 7) ? "Senior" : "Adulto joven";
    $edad_meses     = $edad * 12;
    $peso_gramos    = $peso * 1000;

    return "
    <table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;font-family:sans-serif;'>
        <tr style='background:#2c7a3a;color:white;'>
            <th colspan='2'>🐾 FICHA DE MASCOTA</th>
        </tr>
        <tr><td><strong>Paciente</strong></td><td>$nombre ($especie)</td></tr>
        <tr><td><strong>Edad</strong></td><td>$edad años ($edad_meses meses) — $etapa</td></tr>
        <tr><td><strong>Peso</strong></td><td>$peso kg ($peso_gramos gramos)</td></tr>
        <tr><td><strong>Vacunado</strong></td><td>$vacunado_texto</td></tr>
    </table><br>";
}

function generarPresupuesto(string $nombre, string $especie, int $edad, array $serviciosSeleccionados): float
{
    $total = 0;
    foreach ($serviciosSeleccionados as $servicio => $precioBase) {
        $total += calcularPrecio($precioBase, $especie, $edad);
    }
    return round($total, 2);
}


$servicios = [
    "consulta"    => 3500,
    "vacuna"      => 5000,
    "cirugia"     => 25000,
    "internacion" => 8000,
    "peluqueria"  => 4000,
];

$mascotas = [
    ["Firulais", "perro",  4,  8.5, true],
    ["Mishi",    "gato",   2,  4.2, true],
    ["Rex",      "reptil", 10, 1.8, false],
];

foreach ($mascotas as [$nombre, $especie, $edad, $peso, $vacunado]) {
    echo generarFicha($nombre, $especie, $edad, $peso, $vacunado);

    echo "<p><strong>Precios para $nombre:</strong></p><ul>";
    foreach ($servicios as $servicio => $precioBase) {
        $precio = calcularPrecio($precioBase, $especie, $edad);
        echo "<li>" . ucfirst($servicio) . ": $" . number_format($precio, 2, ',', '.') . "</li>";
    }
    echo "</ul>";
}

echo "<h3>Ejemplos del enunciado</h3><pre>";
echo "calcularPrecio(3500, 'gato', 2)    = " . calcularPrecio(3500, "gato", 2)    . "\n"; // 3850
echo "calcularPrecio(3500, 'reptil', 10) = " . calcularPrecio(3500, "reptil", 10) . "\n"; // 4252.5
echo "</pre>";

$serviciosVisita = ["consulta" => 3500, "vacuna" => 5000];
$total = generarPresupuesto("Mishi", "gato", 2, $serviciosVisita);
echo "<p>★ Presupuesto visita Mishi (consulta + vacuna): $" . number_format($total, 2, ',', '.') . "</p>";
