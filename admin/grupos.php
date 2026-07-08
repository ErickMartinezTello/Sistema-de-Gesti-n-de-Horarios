<?php
include("../config/db.php");
include("header.php"); // Usamos el diseño del sidebar que hicimos antes

// 1. Lógica para INSERTAR un grupo cuando se presiona el botón
if (isset($_POST['agregar'])) {
    $carrera = $_POST['carrera'];
    $semestre = $_POST['semestre']; // Puedes simplificarlo con un input por ahora
    $letra = $_POST['letra'];
    $ciclo = 1; // Valor temporal hasta que crees la tabla de ciclos

    $sql = "INSERT INTO grupos (id_carrera, id_semestre, letra, id_ciclo) 
            VALUES ('$carrera', '$semestre', '$letra', '$ciclo')";
    $conn->query($sql);
}

// 2. Obtener las carreras de la BD para llenar el selector (Select)
$carreras_db = $conn->query("SELECT * FROM carreras");

// 3. Obtener los grupos ya creados para mostrarlos en la tabla
$grupos = $conn->query("
    SELECT g.id_grupo, c.nombre as carrera, g.id_semestre, g.letra 
    FROM grupos g 
    JOIN carreras c ON g.id_carrera = c.id_carrera
");
?>

<div class="container-fluid">
    <h1 class="h2 mb-4">Gestión de Grupos</h1>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3 text-success">Crear Nuevo Grupo</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Carrera</label>
                    <select name="carrera" class="form-select" required>
                        <option value="">Selecciona una carrera...</option>
                        <?php while($c = $carreras_db->fetch_assoc()): ?>
                            <option value="<?= $c['id_carrera'] ?>"><?= $c['nombre'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Semestre</label>
                    <input type="number" name="semestre" class="form-control" placeholder="Ej: 1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Letra/Grupo</label>
                    <input type="text" name="letra" class="form-control" placeholder="Ej: A" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button name="agregar" class="btn btn-success w-100">
                        <i class="bi bi-plus-circle"></i> Registrar Grupo
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white p-3 rounded shadow-sm">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Carrera</th>
                    <th>Semestre</th>
                    <th>Grupo</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $grupos->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id_grupo'] ?></td>
                    <td><?= $row['carrera'] ?></td>
                    <td><?= $row['id_semestre'] ?>°</td>
                    <td><span class="badge bg-primary px-3"><?= $row['letra'] ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>