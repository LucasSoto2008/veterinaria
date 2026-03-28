<?php

$nombre   = "Firulais";   // nombre de la mascota
$especie  = "perro";      // perro, gato, conejo, etc.
$edad     = 4;            // años
$peso     = 8.5;          // kg
$vacunado = true;         // true o false
$duenio   = "Ana García"; // nombre del dueño

echo "<h2>var_dump de cada variable</h2>";
echo "<pre>";
var_dump($nombre);
var_dump($especie);
var_dump($edad);
var_dump($peso);
var_dump($vacunado);
var_dump($duenio);
echo "</pre>";

$edad_meses  = $edad * 12;
$peso_gramos = $peso * 1000;
$etapa       = ($edad >= 7) ? "Senior" : "Adulto joven";
$vacunado_texto = $vacunado ? "Sí" : "No";

echo "<h2>=== FICHA DE MASCOTA ===</h2>";
echo "<pre>";
echo "Paciente : $nombre ($especie)\n";
echo "Dueño    : $duenio\n";
echo "Edad     : $edad años ($edad_meses meses) — $etapa\n";
echo "Peso     : $peso kg ($peso_gramos gramos)\n";
echo "Vacunado : $vacunado_texto\n";
echo "</pre>";

$ultima_visita    = '2024-11-15';
$dias_transcurridos = (int) ((time() - strtotime($ultima_visita)) / 86400);

echo "<h3>★ Desafío extra</h3>";
echo "<pre>";
echo "Última visita : $ultima_visita\n";
echo "Días transcurridos : $dias_transcurridos días\n";
echo "</pre>";