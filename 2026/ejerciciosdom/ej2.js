//agregar li
let n = 4;
document.getElementById("btnadd").addEventListener("click", function() {
    let nuevoli = document.createElement("li");
    nuevoli.textContent = "Cosa " + n;
    document.getElementById("cosas").appendChild(nuevoli);
    n++;
});