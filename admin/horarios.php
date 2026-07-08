<?php
include("../config/db.php");
include("header.php"); // Carga el diseño con la barra lateral

// 1. Lógica para INSERTAR HORARIO
if (isset($_POST['agregar'])) {
    $grupo = $_POST['grupo'];
    $dia = $_POST['dia'];
    $materia = $_POST['materia'];
    $docente = $_POST['docente'];
    $aula = $_POST['aula'];
    $inicio = $_POST['inicio'];
    $fin = $_POST['fin'];

    // 1. VALIDACIÓN: ¿El docente ya tiene clase a esa hora?
    $choque_docente = $conn->query("SELECT * FROM horarios_grupo WHERE id_docente = $docente AND id_dia = $dia 
        AND (('$inicio' >= hora_inicio AND '$inicio' < hora_fin) OR ('$fin' > hora_inicio AND '$fin' <= hora_fin))");

    // 2. VALIDACIÓN: ¿El aula ya está ocupada a esa hora?
    $choque_aula = $conn->query("SELECT * FROM horarios_grupo WHERE id_aula = $aula AND id_dia = $dia 
        AND (('$inicio' >= hora_inicio AND '$inicio' < hora_fin) OR ('$fin' > hora_inicio AND '$fin' <= hora_fin))");

    if ($choque_docente->num_rows > 0) {
        echo "<script>alert('¡ERROR! El docente ya tiene una clase asignada en este horario.');</script>";
    } elseif ($choque_aula->num_rows > 0) {
        echo "<script>alert('¡ERROR! El aula ya está ocupada en este horario.');</script>";
    } else {
        // Si no hay choques, procedemos a insertar
        $sql = "INSERT INTO horarios_grupo (id_grupo, id_dia, id_materia, id_docente, id_aula, hora_inicio, hora_fin)
                VALUES ($grupo, $dia, $materia, $docente, $aula, '$inicio', '$fin')";
        
        if($conn->query($sql)) {
            echo "<script>alert('Horario asignado correctamente'); window.location='horarios.php';</script>";
        }
    }
}

// 1.1 Lógica para ELIMINAR HORARIO
if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    $sql_del = "DELETE FROM horarios_grupo WHERE id_horario = $id_eliminar";
    
    if ($conn->query($sql_del)) {
        echo "<script>alert('Clase eliminada del horario'); window.location='horarios.php';</script>";
    }
}    

// // 2. OBTENER DATOS PARA LOS SELECTORES
$grupos_db = $conn->query("
    SELECT g.id_grupo, c.clave, s.numero, g.letra 
    FROM grupos g 
    LEFT JOIN carreras c ON g.id_carrera = c.id_carrera 
    LEFT JOIN semestres s ON g.id_semestre = s.id_semestre
");
$dias_db = $conn->query("SELECT * FROM dias_semana ORDER BY id_dia");
$materias_db = $conn->query("SELECT * FROM materias ORDER BY nombre");
$docentes_db = $conn->query("SELECT * FROM docentes ORDER BY nombre");
$aulas_db = $conn->query("SELECT * FROM aulas ORDER BY nombre");

// 3. CONSULTAR HORARIOS ORDENADOS
// Unimos todas las tablas para mostrar nombres legibles en la tabla
$horarios = $conn->query("
    SELECT 
        h.id_horario,
        c.clave AS carrera_nom,
        s.numero AS semestre_num,
        g.letra AS grupo_letra,
        ds.nombre AS dia_nom,
        m.nombre AS materia_nom,
        d.nombre AS docente_nom,
        a.nombre AS aula_nom,
        h.hora_inicio,
        h.hora_fin
    FROM horarios_grupo h
    LEFT JOIN grupos g ON h.id_grupo = g.id_grupo
    LEFT JOIN carreras c ON g.id_carrera = c.id_carrera
    LEFT JOIN semestres s ON g.id_semestre = s.id_semestre
    LEFT JOIN dias_semana ds ON h.id_dia = ds.id_dia
    LEFT JOIN materias m ON h.id_materia = m.id_materia
    LEFT JOIN docentes d ON h.id_docente = d.id_docente
    LEFT JOIN aulas a ON h.id_aula = a.id_aula
");
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2 text-success"><i class="bi bi-calendar3"></i> Asignación de Horarios</h1>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <h5 class="card-title text-success mb-4">Configurar Nueva Clase</h5>
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Grupo</label>
                    <select name="grupo" class="form-select" required>
                        <option value="">Seleccionar Grupo...</option>
                        <?php while($row = $grupos_db->fetch_assoc()): ?>
                            <option value="<?= $row['id_grupo'] ?>">
                                <?= $row['clave'] ?> - <?= $row['numero'] ?>°<?= $row['letra'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Materia</label>
                    <select name="materia" class="form-select" required>
                        <option value="">Seleccionar Materia...</option>
                        <?php while($row = $materias_db->fetch_assoc()): ?>
                            <option value="<?= $row['id_materia'] ?>"><?= $row['nombre'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Docente</label>
                    <select name="docente" class="form-select" required>
                        <option value="">Seleccionar Docente...</option>
                        <?php while($row = $docentes_db->fetch_assoc()): ?>
                            <option value="<?= $row['id_docente'] ?>"><?= $row['nombre'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Día</label>
                    <select name="dia" class="form-select" required>
                        <?php while($row = $dias_db->fetch_assoc()): ?>
                            <option value="<?= $row['id_dia'] ?>"><?= $row['nombre'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Aula</label>
                    <select name="aula" class="form-select" required>
                        <?php while($row = $aulas_db->fetch_assoc()): ?>
                            <option value="<?= $row['id_aula'] ?>"><?= $row['nombre'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Hora Inicio</label>
                    <input type="time" name="inicio" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Hora Fin</label>
                    <input type="time" name="fin" class="form-control" required>
                </div>
                <div class="col-md-4 d-flex align-items-end justify-content-end">
                    <button name="agregar" class="btn btn-success px-4 shadow-sm w-100">
                        <i class="bi bi-plus-circle"></i> Asignar a Horario
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive bg-white p-4 rounded shadow-sm border">
        <table class="table table-sm table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Día</th>
                    <th>Horario</th>
                    <th>Materia</th>
                    <th>Grupo</th>
                    <th>Docente</th>
                    <th>Aula</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $horarios->fetch_assoc()): ?>
                <tr>
                    <td><span class="badge bg-secondary"><?= $row['dia_nom'] ?></span></td>
                    <td class="text-nowrap fw-bold"><?= $row['hora_inicio'] ?> - <?= $row['hora_fin'] ?></td>
                    <td><?= $row['materia_nom'] ?></td>
                    <td><?= $row['carrera_nom'] ?> <?= $row['semestre_num'] ?>°<?= $row['grupo_letra'] ?></td>
                    <td><small><?= $row['docente_nom'] ?></small></td>
                    <td><span class="badge bg-light text-dark border"><?= $row['aula_nom'] ?></span></td>
                    <td>
                        <a href="horarios.php?eliminar=<?= $row['id_horario'] ?>" 
                        class="btn btn-sm btn-outline-danger" 
                        onclick="return confirm('¿Estás seguro de eliminar esta clase?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</main></div></div></body></html>