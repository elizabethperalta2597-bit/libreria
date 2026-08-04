<?php
require "conexion.php";
require "header.php";

$consulta = $conexion->query("SELECT id_autor, nombre, apellido, ciudad, estado, pais FROM autores ORDER BY apellido, nombre");
$autores = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="mb-4">Autores</h1>

<p>Total de autores disponibles: <?php echo count($autores); ?></p>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Ciudad</th>
            <th>Estado</th>
            <th>Pais</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($autores as $autor): ?>
        <tr>
            <td><?php echo htmlspecialchars($autor["nombre"]); ?></td>
            <td><?php echo htmlspecialchars($autor["apellido"]); ?></td>
            <td><?php echo htmlspecialchars($autor["ciudad"]); ?></td>
            <td><?php echo htmlspecialchars($autor["estado"]); ?></td>
            <td><?php echo htmlspecialchars($autor["pais"]); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php
require "footer.php";