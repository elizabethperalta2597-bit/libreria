<?php
require "header.php";
?>

<div class="p-5 mb-4 bg-light rounded-3 text-center">
    <h1 class="display-5 fw-bold">Bienvenido a nuestra Libreria en Linea</h1>
    <p class="col-md-8 mx-auto fs-5">
        Consulta nuestro catalogo completo de libros y conoce a los autores disponibles.
        Si tienes alguna pregunta, contactanos directamente desde el portal.
    </p>
    <div class="d-flex justify-content-center gap-3 mt-4">
        <a href="libros.php" class="btn btn-primary btn-lg">Ver Libros</a>
        <a href="autores.php" class="btn btn-outline-secondary btn-lg">Ver Autores</a>
    </div>
</div>

<?php
require "footer.php";