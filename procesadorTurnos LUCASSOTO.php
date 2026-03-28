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

$precios_base = [
    "consulta"    => 3500,
    "vacuna"      => 5000,
    "cirugia"     => 25000,
    "internacion" => 8000,
    "peluqueria"  => 4000,
];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: turno.html");
    exit;
}

$nombre_mascota = htmlspecialchars(trim($_POST["nombre_mascota"] ?? ""));
$especie        = htmlspecialchars(trim($_POST["especie"]        ?? ""));
$edad_raw       = htmlspecialchars(trim($_POST["edad"]           ?? ""));
$peso_raw       = htmlspecialchars(trim($_POST["peso"]           ?? ""));
$duenio         = htmlspecialchars(trim($_POST["duenio"]         ?? ""));
$email          = htmlspecialchars(trim($_POST["email"]          ?? ""));
$servicio       = htmlspecialchars(trim($_POST["servicio"]       ?? ""));
$mensaje        = htmlspecialchars(trim($_POST["mensaje"]        ?? ""));

$errores = [];

if (empty($nombre_mascota)) $errores[] = "El nombre de la mascota es obligatorio.";
if (empty($especie))        $errores[] = "La especie es obligatoria.";
if (empty($duenio))         $errores[] = "El nombre del dueño es obligatorio.";
if (empty($servicio))       $errores[] = "El servicio es obligatorio.";

if (empty($email)) {
    $errores[] = "El email es obligatorio.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El email no tiene un formato válido.";
}

if ($edad_raw === "") {
    $errores[] = "La edad es obligatoria.";
} else {
    $edad = (int) $edad_raw;
    if ($edad < 0 || $edad > 30) {
        $errores[] = "La edad debe estar entre 0 y 30 años.";
    }
}

if ($peso_raw === "") {
    $errores[] = "El peso es obligatorio.";
} else {
    $peso = (float) $peso_raw;
    if ($peso <= 0) {
        $errores[] = "El peso debe ser mayor a 0 kg.";
    }
}

if (!empty($errores)) {
    echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'>
          <title>Error — Turno</title>
          <style>
            body { font-family: sans-serif; max-width:600px; margin:40px auto; padding:0 20px; background:#f4f9f4; }
            ul.errores { color: red; background:#fff0f0; border:1px solid red; padding:10px 20px; border-radius:4px; }
            label { display:block; margin-top:12px; font-weight:bold; }
            input, select, textarea { width:100%; padding:8px; margin-top:4px; border:1px solid #aaa; border-radius:4px; box-sizing:border-box; }
            button { margin-top:18px; padding:10px 28px; background:#2c7a3a; color:white; border:none; border-radius:4px; cursor:pointer; }
          </style></head><body>";

    echo "<h1>🐾 Veterinaria San Martín</h1>";
    echo "<h2>Corregí los siguientes errores:</h2>";
    echo "<ul class='errores'>";
    foreach ($errores as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul>";

    $val_nombre   = htmlspecialchars($_POST["nombre_mascota"] ?? "");
    $val_especie  = $_POST["especie"]  ?? "";
    $val_edad     = htmlspecialchars($_POST["edad"]    ?? "");
    $val_peso     = htmlspecialchars($_POST["peso"]    ?? "");
    $val_duenio   = htmlspecialchars($_POST["duenio"]  ?? "");
    $val_email    = htmlspecialchars($_POST["email"]   ?? "");
    $val_servicio = $_POST["servicio"] ?? "";
    $val_mensaje  = htmlspecialchars($_POST["mensaje"] ?? "");

    $opciones_especie  = ["perro","gato","conejo","reptil","ave","otro"];
    $opciones_servicio = array_keys($precios_base);

    $html_especie  = "";
    foreach ($opciones_especie as $op) {
        $sel = ($op === $val_especie) ? " selected" : "";
        $html_especie .= "<option value='$op'$sel>" . ucfirst($op) . "</option>";
    }

    $html_servicio = "";
    foreach ($opciones_servicio as $op) {
        $sel = ($op === $val_servicio) ? " selected" : "";
        $html_servicio .= "<option value='$op'$sel>" . ucfirst($op) . "</option>";
    }

    echo "
    <form action='procesar_turno.php' method='POST'>
        <label>Nombre de la mascota *</label>
        <input type='text' name='nombre_mascota' value='$val_nombre' required>

        <label>Especie *</label>
        <select name='especie' required>
            <option value=''>-- Seleccioná --</option>
            $html_especie
        </select>

        <label>Edad (años) *</label>
        <input type='number' name='edad' value='$val_edad' min='0' max='30' required>

        <label>Peso (kg) *</label>
        <input type='number' name='peso' value='$val_peso' min='0' step='0.1' required>

        <label>Nombre del dueño *</label>
        <input type='text' name='duenio' value='$val_duenio' required>

        <label>Email *</label>
        <input type='email' name='email' value='$val_email' required>

        <label>Servicio *</label>
        <select name='servicio' required>
            <option value=''>-- Seleccioná --</option>
            $html_servicio
        </select>

        <label>Mensaje</label>
        <textarea name='mensaje' rows='4'>$val_mensaje</textarea>

        <button type='submit'>Volver a enviar</button>
    </form>
    </body></html>";
    exit;
}

$precio_base  = $precios_base[$servicio];
$precio_final = calcularPrecio($precio_base, $especie, $edad);
$precio_fmt   = "$" . number_format($precio_final, 2, ',', '.');

echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'>
      <title>Turno Confirmado — Veterinaria San Martín</title>
      <style>
        body { font-family: sans-serif; max-width:600px; margin:40px auto; padding:0 20px; background:#f4f9f4; }
        .box { background:white; border:2px solid #2c7a3a; border-radius:8px; padding:24px; }
        h2   { color:#2c7a3a; }
        p    { margin: 6px 0; }
        a    { color:#2c7a3a; }
      </style></head><body>";

echo "<div class='box'>";
echo "<h2>✅ === TURNO CONFIRMADO ===</h2>";
echo "<p><strong>Mascota :</strong> $nombre_mascota ($especie, $edad años, $peso kg)</p>";
echo "<p><strong>Dueño   :</strong> $duenio — $email</p>";
echo "<p><strong>Servicio:</strong> " . ucfirst($servicio) . "</p>";
echo "<p><strong>Precio estimado:</strong> $precio_fmt</p>";
if (!empty($mensaje)) {
    echo "<p><strong>Observaciones:</strong> $mensaje</p>";
}
echo "<br><p>Nos contactaremos para confirmar el horario.</p>";
echo "<p><a href='turno.html'>← Solicitar otro turno</a></p>";
echo "</div></body></html>";
