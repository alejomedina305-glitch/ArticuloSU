//contador
document.getElementById("btn+").addEventListener("click", function() {
    let contador = document.getElementById("contador");
    contador.textContent = parseInt(contador.textContent) + 1;
});

document.getElementById("btn-").addEventListener("click", function() {
    let contador = document.getElementById("contador");
    contador.textContent = parseInt(contador.textContent) - 1;
});

//form
document.getElementById("miFormulario").addEventListener("submit", function(event) {
    event.preventDefault();
    let nombre = document.getElementById("nombre").value;
    nombreenviado.textContent = "Nombre enviado: " + nombre;
});

//semaforo
document.getElementById("rojo").addEventListener("click", function() {
    document.getElementById("semaforo").style.backgroundColor = "red";
});

document.getElementById("amarillo").addEventListener("click", function() {
    document.getElementById("semaforo").style.backgroundColor = "yellow";
});

document.getElementById("verde").addEventListener("click", function() {
    document.getElementById("semaforo").style.backgroundColor = "green";
});