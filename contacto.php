<?php
require "conexion.php";

$mensajeExito = "";
$mensajeError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"]);
    $nombre = trim($_POST["nombre"]);
    $asunto = trim($_POST["asunto"]);
    $comentario = trim($_POST["comentario"]);

    if ($correo === "" || $nombre === "" || $asunto === "" || $comentario === "") {
        $mensajeError = "Todos los campos son obligatorios.";
    } else {
        $sql = "INSERT INTO contacto (correo, nombre, asunto, comentario) VALUES (:correo, :nombre, :asunto, :comentario)";
        $consulta = $conexion->prepare($sql);
        $consulta->bindParam(":correo", $correo);
        $consulta->bindParam(":nombre", $nombre);
        $consulta->bindParam(":asunto", $asunto);
        $consulta->bindParam(":comentario", $comentario);
        $consulta->execute();

        $mensajeExito = "Tu mensaje fue enviado correctamente. Gracias por contactarnos.";
    }
}

require "header.php";
?>

<h1 class="mb-4">Contacto</h1>

<?php if ($mensajeExito !== ""): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($mensajeExito); ?></div>
<?php endif; ?>

<?php if ($mensajeError !== ""): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($mensajeError); ?></div>
<?php endif; ?>

<form method="POST" action="contacto.php" class="col-md-6">
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>
    <div class="mb-3">
        <label for="correo" class="form-label">Correo</label>
        <input type="email" class="form-control" id="correo" name="correo" required>
    </div>
    <div class="mb-3">
        <label for="asunto" class="form-label">Asunto</label>
        <input type="text" class="form-control" id="asunto" name="asunto" required>
    </div>
    <div class="mb-3">
        <label for="comentario" class="form-label">Comentario</label>
        <textarea class="form-control" id="comentario" name="comentario" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Enviar Mensaje</button>
</form>

<?php
require "footer.php";