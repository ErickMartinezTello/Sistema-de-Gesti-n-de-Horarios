<?php
include("../config/db.php");

$matricula = $_GET['matricula'];

// Obtener grupo
$sql = "SELECT id_grupo FROM alumnos WHERE matricula = '$matricula'";
$res = $conn->query($sql);
$row = $res->fetch_assoc();

$id_grupo = $row['id_grupo'];

// Horario normal
$sql = "SELECT 
    m.nombre AS materia,
    d.nombre AS docente,
    a.nombre AS aula,
    h.hora_inicio,
    h.hora_fin,
    ds.nombre AS dia
FROM horarios_grupo h
JOIN materias m ON h.id_materia = m.id_materia
JOIN docentes d ON h.id_docente = d.id_docente
JOIN aulas a ON h.id_aula = a.id_aula
JOIN dias_semana ds ON h.id_dia = ds.id_dia
WHERE h.id_grupo = $id_grupo";

$result = $conn->query($sql);

$horario = [];

while($row = $result->fetch_assoc()){
    $horario[] = $row;
}

echo json_encode($horario);
?>