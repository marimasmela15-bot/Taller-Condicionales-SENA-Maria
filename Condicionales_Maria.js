// ==================================
// RETO A - CONTROL DE INGRESO
// ==================================

console.log("#################################");
console.log("#      CONTROL DE INGRESO      #");
console.log("#################################");

let edad = 20;
let tieneEntrada = true;

if (edad >= 18 && tieneEntrada) {

    console.log("✔ Usuario autorizado");

} else if (edad >= 18 && !tieneEntrada) {

    console.log("⚠ Entrada requerida");

} else {

    console.log("✖ Acceso bloqueado por edad");
}



// ==================================
// RETO B - NIVEL DEL JUGADOR
// ==================================

console.log("\n---------------------------------");
console.log("      NIVEL DEL JUGADOR");
console.log("---------------------------------");

let puntaje = 2;

switch (puntaje) {

    case 1:
        console.log("Categoría: Básico");
        break;

    case 2:
        console.log("Categoría: Avanzado");
        break;

    case 3:
        console.log("Categoría: Experto");
        break;

    default:
        console.log("Puntaje inválido");
}