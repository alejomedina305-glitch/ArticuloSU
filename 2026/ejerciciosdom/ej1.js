//cambiar color
let parrafos = document.getElementsByTagName("p");
document.getElementById("btnclr").addEventListener("click", function() {
    if (parrafos[0].style.color === "red") {
        parrafos[0].style.color = "black";
    } else {
        parrafos[0].style.color = "red";
    }
}); 

//cambiar texto
document.getElementById("btntxt").addEventListener("click", function() {
    if (parrafos[0].textContent === "HOLA") {
        parrafos[0].textContent = "hola";
    } else {
        parrafos[0].textContent = "HOLA";
    }
}); 

//cambiar tamaño
document.getElementById("btn+").addEventListener("click", function() {
    let fontSize = parseFloat(window.getComputedStyle(parrafos[0]).fontSize);
    parrafos[0].style.fontSize = (fontSize + 2) + "px";
}); 

document.getElementById("btn-").addEventListener("click", function() {
    let fontSize = parseFloat(window.getComputedStyle(parrafos[0]).fontSize);
    parrafos[0].style.fontSize = (fontSize - 2) + "px";
}); 
