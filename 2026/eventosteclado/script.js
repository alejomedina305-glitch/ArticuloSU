const status = document.querySelector(".status");
const keys = [];

document.addEventListener("keydown", (ev) => {
    ev.preventDefault();
    const { key, code } = ev;
    status.innerHTML =
        `Has pulsado la tecla <code>${key}</code> (${code}).<br>`
        + status.innerHTML;
    keys.push({ key, code });
    console.log(keys);
});