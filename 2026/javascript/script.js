let n1=45;
let n2=70;
let res= n1+n2;
console.log(res);

function validaciones() {
    let nombre = document.getElementById("nombre").value;
    if (nombre === "") {
        document.getElementById("error").innerHTML = "<strong>El campo nombre es obligatorio</strong>";
        document.getElementById("nombre").style.borderColor = "red";
    }
}