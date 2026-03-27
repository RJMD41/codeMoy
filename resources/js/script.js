const modal = document.getElementById("miModal");
const abrir = document.getElementById("abrirModal");
const cerrar = document.querySelector(".cerrar");

abrir.addEventListener("click", function(e) {
  e.preventDefault(); // Evita que el <a> recargue
  modal.style.display = "block";
});

cerrar.addEventListener("click", () => {
  modal.style.display = "none";
});

window.addEventListener("click", (e) => {
  if (e.target === modal) {
    modal.style.display = "none";
  }
});