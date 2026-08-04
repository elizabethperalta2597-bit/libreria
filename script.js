document.addEventListener("DOMContentLoaded", function () {
    var buscador = document.getElementById("buscadorLibros");

    if (buscador) {
        buscador.addEventListener("keyup", function () {
            var texto = buscador.value.toLowerCase();
            var tarjetas = document.querySelectorAll(".tarjetaLibro");

            tarjetas.forEach(function (tarjeta) {
                var titulo = tarjeta.querySelector(".card-title").textContent.toLowerCase();
                if (titulo.indexOf(texto) !== -1) {
                    tarjeta.style.display = "";
                } else {
                    tarjeta.style.display = "none";
                }
            });
        });
    }
});