const botonCrear = document.querySelector('.boton-mas');
const modal = document.querySelector('.modal-overlay');
const botonCerrar = document.querySelector('.boton-cerrar-modal');
const inputNombre = document.querySelector('#nombre-usuario');
const inputHistoria = document.querySelector('#texto-historia');
const botonPublicar = document.querySelector('.boton-publicar');
const contenedorHistorias = document.querySelector('.contenedor-historias')

botonCrear.addEventListener('click', function(){
     modal.style.display = 'flex';
})

botonCerrar.addEventListener('click', function(){
         modal.style.display = 'none';
})

botonPublicar.addEventListener('click', function() {
    // 1. Extraemos lo que el usuario escribió usando .value
    const nombreEscrito = inputNombre.value.trim();
    const historiaEscrita = inputHistoria.value.trim();

    if(nombreEscrito === "" || historiaEscrita === ""){
        alert("Llena los espacios de nombre y descripcion");
        return;
    }

    // 2. Lo imprimimos en la consola para verificar
    console.log("¡Nueva historia lista para el sistema!");
    console.log("Autor:", nombreEscrito);
    console.log("Contenido:", historiaEscrita);

    const nuevaTarjeta = `
        <div class="historia">
            <div class="foto-perfil"></div>
            <div class="texto-h">${nombreEscrito}</div>
        </div>
    `;

    contenedorHistorias.insertAdjacentHTML('beforeend', nuevaTarjeta);

    // 3. Cerramos el modal automáticamente (usando la variable que ya tenías)
    modal.style.display = 'none';

    // 4. Limpiamos las cajas para que queden en blanco para el futuro
    inputNombre.value = '';
    inputHistoria.value = '';
});
document.addEventListener('keydown', function(event){
     if(event.key === 'Escape'){

        modal.style.display = 'none';
        console.log("Modal cerrado por la tecla Esc")
     }
})
