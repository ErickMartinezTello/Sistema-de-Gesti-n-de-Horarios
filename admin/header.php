<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin ITSZ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background: #1a5928; color: white; }
        .nav-link { color: rgba(255,255,255,.8); }
        .nav-link:hover { color: white; background: rgba(255,255,255,.1); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3">
            <h4 class="text-center mb-4">ITSZ Admin</h4>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="carreras.php"><i class="bi bi-mortarboard"></i> Carreras</a></li>
                    <li class="nav-item"><a class="nav-link" href="docentes.php"><i class="bi bi-person-badge"></i> Docentes</a></li>
                    <li class="nav-item"><a class="nav-link" href="materias.php"><i class="bi bi-book"></i> Materias</a></li>
                    <li class="nav-item"><a class="nav-link" href="aulas.php"><i class="bi bi-door-open"></i> Aulas</a></li>
                    <li class="nav-item"><a class="nav-link" href="grupos.php"><i class="bi bi-collection"></i> Grupos</a></li>
                    <li class="nav-item"><a class="nav-link" href="alumnos.php"><i class="bi bi-people"></i> Alumnos</a></li>
                    <li class="nav-item"><a class="nav-link" href="horarios.php"><i class="bi bi-calendar3"></i> Horarios</a></li>
                </ul>
        </nav>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">