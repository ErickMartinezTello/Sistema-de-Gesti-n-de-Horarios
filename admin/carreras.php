<?php 
include("../config/db.php");
include("header.php"); // Cargamos el diseño lateral

// Lógica para insertar
if (isset($_POST['agregar'])) {
    $clave = $_POST['clave'];
    $nombre = $_POST['nombre'];
    $sql = "INSERT INTO carreras (clave, nombre) VALUES ('$clave', '$nombre')";
    $conn->query($sql);
}

$carreras = $conn->query("SELECT * FROM carreras");
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Gestión de Carreras</h1>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="clave" class="form-control" placeholder="Clave (Ej: ISIC)" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre de la Carrera" required>
            </div>
            <div class="col-md-2">
                <button name="agregar" class="btn btn-success w-100">Agregar</button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive bg-white p-3 rounded shadow-sm">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Clave</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $carreras->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_carrera'] ?></td>
                <td><span class="badge bg-secondary"><?= $row['clave'] ?></span></td>
                <td><?= $row['nombre'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</main></div></div></body></html>