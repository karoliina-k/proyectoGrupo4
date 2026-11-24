const inputFoto=document.getElementById("fotografia"); //Busca la fotografía en el HTML.
const vistaPrevia=document.getElementById("vista-previa"); //Busca la vista previa de la fotografía en el HTML.
const resultado=document.getElementById("resultado-foto"); //Busca el párrafo donde mostramos el resultado. 
let fotoSeleccionada=null; //Crea una variable para guardar la foto, inicialmente sin valor. 

//Seleccionamos una fotografía. 
inputFoto.addEventListener("change", function () {
    const archivo=this.files[0];

    if (!archivo) return;

//Comprobamos que sea una imagen. 

    if (!archivo.type.startsWith("image/")) {
        resultado.textContent="ERROR: No es una imagen";
        vistaPrevia.style.display="none";
        fotoSeleccionada=null;
        return;
}
}

