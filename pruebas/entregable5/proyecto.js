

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
// comprobarPrecio(50000)