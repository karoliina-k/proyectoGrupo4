

function comprobarPrecio(preciool) { // Recibe como parámetro el precio que queremos comprobar
if ((preciool !== "") && // Si el precio no está vacío
    (!Number.isNaN(Number(preciool))) && //  Se Comprueba que el valor se pueda convertir en número, sea positivo o negativo
    (Number(preciool) > 0)){

  return true;  
      
}else {// Si no se cumplen las conddiciones anteriores

return false;

}

}


function validarPreciool (){ //Se crea la función validar precio
let preciool = document.getElementById("preciool").value; // // Se recoge el valor del campo precio del formulario y se guarda en la variable preciool
if (comprobarPrecio(preciool)) { // Si se cumple la función de comprobar precio
    
    document.getElementById("mensajePrecio").textContent = "Precio válido"; // Se imprime que el valor es valido porque cumple condiciones anteriores

} else { // Si no se cumplen las conddiciones anteriores imprime precio no valido
    
    document.getElementById("mensajePrecio").textContent = "Precio no válido";
    
}
}


// comprobarPrecio("")
// comprobarPrecio(0)
// comprobarPrecio(-50000)
// comprobarPrecio("aaaaa")
// comprobarPrecio("50000aaaaa")
/

function filtrarPrecios(precioMinimo, precioMaximo){ // Se  crea la función filtrarPrecios (pasando parámetros precioMinimo y precioMaximo)
let preciosPisos = [400, 650, 900, 1200]; // Let precioPisos guarda los precios de los pisos en un array 
let pisosFiltrados = []; //  Se crea un array vacío para guardar los precios filtrados


preciosPisos.forEach(precioPiso => { // Recorre el array preciosPisos y en cada iteración pasa el valor a precioPiso

    if ((precioPiso >= precioMinimo) && (precioPiso <= precioMaximo)) { // Se establece condición:  Si el precioPiso está entre PrecioMinimo y precioMaximo
        pisosFiltrados.push(precioPiso); // Si se cumple la condición anterior, añade precioPiso al array pisosFiltrados mediante push()
}); // Aquí acaba el forEach

return pisosFiltrados; // Devuelve los precios de los pisosFiltrados.
}
