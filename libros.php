<?php
require "conexion.php";
require "header.php";

$consulta = $conexion->query("SELECT id_titulo, titulo, tipo, precio FROM titulos ORDER BY titulo");
$libros = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="mb-4">Catalogo de Libros</h1>

<p>Total de libros disponibles: <?php echo count($libros); ?></p>

<div class="mb-4">
    <input type="text" id="buscadorLibros" class="form-control" placeholder="Buscar libro por titulo...">
</div>

<div class="row row-cols-1 row-cols-md-3 g-4" id="listaLibros">
<?php foreach ($libros as $libro): ?>
    <div class="col tarjetaLibro" data-categoria="<?php echo htmlspecialchars($libro["tipo"]); ?>">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($libro["titulo"]); ?></h5>
                <p class="card-text text-muted"><?php echo htmlspecialchars($libro["tipo"]); ?></p>
                <p class="card-text fs-5 fw-bold">
                    <?php
                        if ($libro["precio"] !== null) {
                            echo "$" . number_format($libro["precio"], 2);
                        } else {
                            echo "Precio no disponible";
                        }
                    ?>
                </p>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<script src="script.js"></script>

<?php
require "footer.php";