<?php
include("../config/db.php");
include("header.php");

// Lógica para ELIMINAR Materia
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    // Nota: Si la materia ya está en un horario, fallará por seguridad de la base de datos
    $conn->query("DELETE FROM materias WHERE id_materia = $id");
}

// Lógica para AGREGAR Materia
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $conn->query("INSERT INTO materias (nombre) VALUES ('$nombre')");
}

$materias = $conn->query("SELECT * FROM materias");
?>

<div class="container-fluid">
    <h2 class="mb-4 text-success"><i class="bi bi-book"></i> Catálogo de Materias</h2>
    
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Nombre de la Materia</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Programación Web" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button name="agregar" class="btn btn-success w-100">
                        <i class="bi bi-plus-circle"></i> Agregar Materia
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive bg-white p-3 rounded shadow-sm border">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre de la Materia</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($m = $materias->fetch_assoc()): ?>
                <tr>
                    <td><?= $m['id_materia'] ?></td>
                    <td><?= $m['nombre'] ?></td>
                    <td class="text-center">
                        <a href="?eliminar=<?= $m['id_materia'] ?>" 
                           class="btn btn-sm btn-outline-danger" 
                           onclick="return confirm('¿Estás seguro de eliminar esta materia?')">
                            <i class="bi bi-trash"></i> Eliminar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</main>
</div>
</div>
</body>
</html>