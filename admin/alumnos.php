<?php
include("../config/db.php");
include("header.php");

// Lógica para ELIMINAR Alumno
if (isset($_GET['eliminar'])) {
    $mat = $_GET['eliminar'];
    $conn->query("DELETE FROM alumnos WHERE matricula = '$mat'");
}

// Lógica para AGREGAR Alumno
if (isset($_POST['agregar'])) {
    $matricula = $_POST['matricula'];
    $nombre = $_POST['nombre'];
    $carrera = $_POST['carrera'];
    $semestre = $_POST['semestre'];
    $grupo = $_POST['grupo'];

    $sql = "INSERT INTO alumnos (matricula, nombre_completo, id_carrera, id_semestre, id_grupo, estado) 
            VALUES ('$matricula', '$nombre', $carrera, $semestre, $grupo, 'ORDINARIO')";
    $conn->query($sql);
}

// Consultas para llenar los SELECTS del formulario
$carreras_db = $conn->query("SELECT * FROM carreras");
$grupos_db = $conn->query("SELECT g.id_grupo, c.clave, g.letra FROM grupos g JOIN carreras c ON g.id_carrera = c.id_carrera");

// Consulta para mostrar la TABLA
$alumnos = $conn->query("
    SELECT a.matricula, a.nombre_completo, c.nombre as carrera_nom, g.letra 
    FROM alumnos a
    LEFT JOIN carreras c ON a.id_carrera = c.id_carrera
    LEFT JOIN grupos g ON a.id_grupo = g.id_grupo
");
?>

<div class="container-fluid">
    <h2 class="mb-4 text-success"><i class="bi bi-people"></i> Gestión de Alumnos</h2>
    
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">Registrar Nuevo Alumno</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <input name="matricula" class="form-control" placeholder="Matrícula" required>
                </div>
                <div class="col-md-5">
                    <input name="nombre" class="form-control" placeholder="Nombre Completo" required>
                </div>
                <div class="col-md-4">
                    <select name="carrera" class="form-select" required>
                        <option value="">Seleccionar Carrera...</option>
                        <?php while($c = $carreras_db->fetch_assoc()): ?>
                            <option value="<?= $c['id_carrera'] ?>"><?= $c['nombre'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number" name="semestre" class="form-control" placeholder="Semestre (1-8)" required>
                </div>
                <div class="col-md-3">
                    <select name="grupo" class="form-select" required>
                        <option value="">Seleccionar Grupo...</option>
                        <?php while($g = $grupos_db->fetch_assoc()): ?>
                            <option value="<?= $g['id_grupo'] ?>"><?= $g['clave'] ?> - <?= $g['letra'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 text-end">
                    <button name="agregar" class="btn btn-success px-4">Guardar Alumno</button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive bg-white p-3 rounded shadow-sm border">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Matrícula</th>
                    <th>Nombre</th>
                    <th>Carrera</th>
                    <th>Grupo</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $alumnos->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= $row['matricula'] ?></strong></td>
                    <td><?= $row['nombre_completo'] ?></td>
                    <td><?= $row['carrera_nom'] ?></td>
                    <td><span class="badge bg-info text-dark">G-<?= $row['letra'] ?></span></td>
                    <td class="text-center">
                        <a href="?eliminar=<?= $row['matricula'] ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('¿Dar de baja a este alumno?')">
                            <i class="bi bi-person-x"></i>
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