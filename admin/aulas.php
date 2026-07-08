<?php
include("../config/db.php");
include("header.php");

// 1. Lógica para ELIMINAR Aula
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    // Intentar eliminar (fallará si el aula ya está asignada en horarios_grupo)
    $query = $conn->query("DELETE FROM aulas WHERE id_aula = $id");
    
    if($query){
        echo "<script>alert('Aula eliminada correctamente'); window.location='aulas.php';</script>";
    } else {
        echo "<script>alert('No se puede eliminar: El aula está en uso en un horario.');</script>";
    }
}

// 2. Lógica para AGREGAR Aula
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $conn->query("INSERT INTO aulas (nombre) VALUES ('$nombre')");
}

$aulas = $conn->query("SELECT * FROM aulas");
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-success"><i class="bi bi-door-open"></i> Gestión de Aulas</h1>
    </div>

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-success mb-3">Registrar Nueva Aula o Laboratorio</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-9">
                    <label class="form-label fw-bold">Nombre del Espacio</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Aula 204, Laboratorio de Redes, etc." required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button name="agregar" class="btn btn-success w-100 shadow-sm">
                        <i class="bi bi-plus-lg"></i> Guardar Aula
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive bg-white p-3 rounded shadow-sm border">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 100px;">ID</th>
                    <th>Nombre de la Ubicación</th>
                    <th class="text-center" style="width: 150px;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($a = $aulas->fetch_assoc()): ?>
                <tr>
                    <td><span class="text-muted">#<?= $a['id_aula'] ?></span></td>
                    <td class="fw-bold"><?= $a['nombre'] ?></td>
                    <td class="text-center">
                        <a href="?eliminar=<?= $a['id_aula'] ?>" 
                           class="btn btn-sm btn-outline-danger" 
                           onclick="return confirm('¿Seguro que quieres eliminar esta aula? Esta acción no se puede deshacer.')">
                            <i class="bi bi-trash3"></i> Eliminar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</main></div></div></body></html>