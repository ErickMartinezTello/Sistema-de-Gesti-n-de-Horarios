<?php
include("../config/db.php");
include("header.php");

// Consultas rápidas para contar registros
$total_alumnos = $conn->query("SELECT COUNT(*) as total FROM alumnos")->fetch_assoc()['total'];
$total_docentes = $conn->query("SELECT COUNT(*) as total FROM docentes")->fetch_assoc()['total'];
$total_materias = $conn->query("SELECT COUNT(*) as total FROM materias")->fetch_assoc()['total'];
$total_grupos = $conn->query("SELECT COUNT(*) as total FROM grupos")->fetch_assoc()['total'];
?>

<div class="container-fluid px-4">
    <h1 class="mt-4 text-success fw-bold">Panel de Control</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Resumen del Sistema</li>
    </ol>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small fw-bold">ALUMNOS</div>
                            <div class="fs-2 fw-bold"><?= $total_alumnos ?></div>
                        </div>
                        <i class="bi bi-people fs-1 text-white-50"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between small">
                    <a class="text-white stretched-link" href="alumnos.php">Ver detalles</a>
                    <i class="bi bi-chevron-right text-white"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small fw-bold">DOCENTES</div>
                            <div class="fs-2 fw-bold"><?= $total_docentes ?></div>
                        </div>
                        <i class="bi bi-person-badge fs-1 text-white-50"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between small text-white">
                    <a class="text-white stretched-link" href="docentes.php">Administrar</a>
                    <i class="bi bi-chevron-right"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm bg-warning text-dark h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-dark-50 small fw-bold">MATERIAS</div>
                            <div class="fs-2 fw-bold"><?= $total_materias ?></div>
                        </div>
                        <i class="bi bi-book fs-1 text-dark-50"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between small">
                    <a class="text-dark stretched-link" href="materias.php">Ver catálogo</a>
                    <i class="bi bi-chevron-right text-dark"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-white-50 small fw-bold">GRUPOS</div>
                            <div class="fs-2 fw-bold"><?= $total_grupos ?></div>
                        </div>
                        <i class="bi bi-collection fs-1 text-white-50"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between small">
                    <a class="text-white stretched-link" href="grupos.php">Gestionar</a>
                    <i class="bi bi-chevron-right text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold"><i class="bi bi-lightning-charge"></i> Acciones Rápidas</div>
                <div class="card-body">
                    <a href="horarios.php" class="btn btn-outline-success me-2 mb-2"><i class="bi bi-calendar-plus"></i> Crear Nuevo Horario</a>
                    <a href="alumnos.php" class="btn btn-outline-primary me-2 mb-2"><i class="bi bi-person-plus"></i> Inscribir Alumno</a>
                </div>
            </div>
        </div>
    </div>
</div>