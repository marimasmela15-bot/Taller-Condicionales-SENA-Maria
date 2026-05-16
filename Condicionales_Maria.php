<?php

/* =========================
   RETO A - CONTROL INGRESO
   ========================= */

print "<div style='background:#f2f2f2; padding:15px; border-radius:10px; width:400px;'>";

print "<h3 style='color:darkblue;'>CONTROL DE INGRESO</h3>";

$edad = 20;
$tieneEntrada = true;

if ($edad >= 18 && $tieneEntrada) {

    print "<span style='color:green;'>
            ✔ Usuario autorizado para ingresar
           </span>";

} elseif ($edad >= 18 && !$tieneEntrada) {

    print "<span style='color:orange;'>
            ⚠ Debe presentar una entrada válida
           </span>";

} else {

    print "<span style='color:red;'>
            ✖ No puede ingresar por ser menor de edad
           </span>";
}

print "</div>";



/* =========================
   RETO B - NIVEL JUGADOR
   ========================= */

print "<br><br>";

print "<div style='background:#eef7ff; padding:15px; border-left:6px solid blue; width:400px;'>";

print "<h3>NIVEL DEL JUGADOR</h3>";

$puntaje = 2;

switch ($puntaje) {

    case 1:
        print "Categoría asignada: Básico";
        break;

    case 2:
        print "Categoría asignada: Avanzado";
        break;

    case 3:
        print "Categoría asignada: Experto";
        break;

    default:
        print "Error: Puntaje fuera de rango";
}

print "</div>";

?>