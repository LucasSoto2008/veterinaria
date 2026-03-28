<?php

$nombre  = "Firulais";
$especie = "perro";
$edad    = 4; // años

$servicios = [
    "consulta"    => 3500,
    "vacuna"      => 5000,
    "cirugia"     => 25000,
    "internacion" => 8000,  // por día
    "peluqueria"  => 4000,
];

$factor_especie = match ($especie) {
    "perro"            => 1.0,
    "gato"             => 1.1,
    "conejo", "hamster"=> 1.2,
    "reptil", "ave"    => 1.35,
    default            => 1.15,
};

if ($edad < 1) {
    $descuento = 0.15; // 15% — cachorros/crías
} elseif ($edad <= 8) {
    $descuento = 0;    // sin descuento
} else {
    $descuento = 0.10; // 10% — senior
}

$factor_pct   = ($factor_especie - 1) * 100;
$descuento_pct = $descuento * 100;

echo "<h2>=== TABLA DE PRECIOS PARA $nombre ===</h2>";
echo "<pre>";
foreach ($servicios as $servicio => $precio_base) {
    $precio_final = $precio_base * $factor_especie * (1 - $descuento);
    $nota = ($servicio === "internacion") ? " (por día)" : "";
    echo ucfirst($servicio) . ": $" . number_format($precio_final, 2, ',', '.') . "$nota\n";
}
echo "\nFactor especie: x$factor_especie | Descuento por edad: {$descuento_pct}%\n";
echo "</pre>";

$precio_internacion = $servicios["internacion"] * $factor_especie * (1 - $descuento);

echo "<h3>★ Desafío extra — Internación día a día</h3>";
echo "<pre>";
for ($dias = 1; $dias <= 7; $dias++) {
    $total = $precio_internacion * $dias;
    echo "$dias día(s): $" . number_format($total, 2, ',', '.') . "\n";
}
echo "</pre>";
