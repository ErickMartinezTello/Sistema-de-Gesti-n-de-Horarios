<?php
include("../config/db.php");
include("header.php");

// Lógica para ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $conn->query("DELETE FROM docentes WHERE id_docente = $id");
}

// Lógica para AGREGAR
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $conn->query("INSERT INTO docentes (nombre) VALUES ('$nombre')");
}

$docentes = $conn->query("SELECT * FROM docentes");
?>

<div class="container-fluid">
    <h2 class="mb-4 text-success">Catálogo de Docentes</h2>
    
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-8">
                    <input type="text" name="nombre" class="form-control" placeholder="Nombre completo del docente" required>
                </div>
                <div class="col-md-4">
                    <button name="agregar" class="btn btn-success w-100">Agregar Docente</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive bg-white p-3 rounded shadow-sm border">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre del Docente</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($d = $docentes->fetch_assoc()): ?>
                <tr>
                    <td><?= $d['id_docente'] ?></td>
                    <td><?= $d['nombre'] ?></td>
                    <td class="text-center">
                        <a href="?eliminar=<?= $d['id_docente'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar docente?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>