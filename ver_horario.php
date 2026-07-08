<?php
include("config/db.php");

$matricula = "";
$horario_data = [];
$alumno_nombre = "";

if (isset($_POST['consultar'])) {
    $matricula = $_POST['matricula'];
    
    // 1. Obtener datos del alumno
    $sql_alu = "SELECT a.nombre_completo, c.nombre as carrera 
                FROM alumnos a 
                JOIN carreras c ON a.id_carrera = c.id_carrera 
                WHERE a.matricula = '$matricula'";
    $res_alu = $conn->query($sql_alu);
    
    if ($res_alu->num_rows > 0) {
        $alu = $res_alu->fetch_assoc();
        $alumno_nombre = $alu['nombre_completo'];

        // 2. Obtener el horario organizado por días
        // Cambia la parte de la consulta SQL en ver_horario.php por esta:
        $sql_hor = "SELECT 
                        m.nombre AS materia,
                        d.nombre AS docente,
                        a.nombre AS aula,
                        h.hora_inicio,
                        h.hora_fin,
                        ds.nombre AS dia
                    FROM alumnos al
                    JOIN horarios_grupo h ON al.id_grupo = h.id_grupo
                    JOIN materias m ON h.id_materia = m.id_materia
                    JOIN docentes d ON h.id_docente = d.id_docente
                    JOIN aulas a ON h.id_aula = a.id_aula
                    JOIN dias_semana ds ON h.id_dia = ds.id_dia
                    WHERE al.matricula = '$matricula'
                    ORDER BY ds.id_dia, h.hora_inicio ASC";
        
        $res_hor = $conn->query($sql_hor);
        while($row = $res_hor->fetch_assoc()){
            $horario_data[$row['dia']][] = $row;
        }
    } else {
        $error = "Matrícula no encontrada.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Horario - ITSZ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card-horario { border-left: 5px solid #198754; margin-bottom: 10px; }
        .dia-header { background-color: #198754; color: white; padding: 10px; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-success">Portal de Horarios ITSZ</h1>
        <p class="lead">Consulta tu carga académica y aulas asignadas</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <form method="POST" class="d-flex gap-2">
                        <input type="text" name="matricula" class="form-control form-control-lg" placeholder="Ingresa tu matrícula (Ej: 206W0123)" value="<?= $matricula ?>" required>
                        <button name="consultar" class="btn btn-success btn-lg px-4">Consultar</button>
                    </form>
                    <?php if(isset($error)) echo "<div class='text-danger mt-2 small'><i class='bi bi-exclamation-circle'></i> $error</div>"; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end mb-3 no-print">
    <button onclick="window.print();" class="btn btn-outline-dark">
        <i class="bi bi-printer"></i> Imprimir Horario
    </button>
        </div>

        <style>
        @media print {
            .no-print, .nav, .search-card, form { display: none !important; }
            body { background: white !important; }
            .container { width: 100% !important; max-width: 100% !important; }
        }
    </style>

    <?php if(!empty($horario_data)): ?>
        <div class="row mt-4">
            <div class="col-12 text-center mb-4">
                <h3>Horario de: <span class="text-success"><?= $alumno_nombre ?></span></h3>
            </div>
            
            <?php 
            $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
            foreach($dias as $dia): 
                if(isset($horario_data[$dia])):
            ?>
                <div class="col-lg-4 col-md-6">
                    <div class="dia-header shadow-sm"><i class="bi bi-calendar-check"></i> <?= $dia ?></div>
                    <div class="mt-3">
                        <?php foreach($horario_data[$dia] as $clase): ?>
                            <div class="card card-horario shadow-sm">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between">
                                        <h6 class="fw-bold mb-1"><?= $clase['materia'] ?></h6>
                                        <span class="badge bg-light text-dark border"><?= substr($clase['hora_inicio'], 0, 5) ?> - <?= substr($clase['hora_fin'], 0, 5) ?></span>
                                    </div>
                                    <p class="small mb-1 text-muted"><i class="bi bi-person"></i> <?= $clase['docente'] ?></p>
                                    <div class="text-success fw-bold mt-2">
                                        <i class="bi bi-geo-alt-fill"></i> Aula: <?= $clase['aula'] ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php 
                endif;
            endforeach; 
            ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>