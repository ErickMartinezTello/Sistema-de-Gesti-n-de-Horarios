<?php
session_start();
include("config/db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Si se intenta loguear como ADMINISTRADOR
    if (isset($_POST['login_admin'])) {
        $user = $_POST['user'];
        $pass = $_POST['pass'];

        if ($user == "admin" && $pass == "admin123") {
            $_SESSION['admin'] = true;
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Usuario o contraseña de administrador incorrectos.";
        }
    }
    
    // Si se intenta ingresar como ALUMNO (con matrícula)
    if (isset($_POST['login_alumno'])) {
        $matricula = $_POST['matricula'];
        
        // Verificamos si la matrícula existe
        $check = $conn->query("SELECT * FROM alumnos WHERE matricula = '$matricula'");
        
        if ($check->num_rows > 0) {
            // Guardamos la matrícula en sesión por si la necesitas y redirigimos
            $_SESSION['alumno_mat'] = $matricula;
            // Usamos un pequeño truco de enviarlo por POST o guardarlo para ver_horario.php
            ?>
            <form id="autoform" action="ver_horario.php" method="POST">
                <input type="hidden" name="matricula" value="<?= $matricula ?>">
                <input type="hidden" name="consultar" value="1">
            </form>
            <script>document.getElementById('autoform').submit();</script>
            <?php
            exit();
        } else {
            $error = "La matrícula no existe en el sistema.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso al Sistema - ITSZ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background: linear-gradient(135deg, #1a5928 0%, #000000 100%); 
            height: 100vh; 
            display: flex; 
            align-items: center; 
        }
        .card { 
            border-radius: 20px; 
            border: none; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); 
            overflow: hidden;
        }
        .nav-pills .nav-link { color: #1a5928; font-weight: bold; }
        .nav-pills .nav-link.active { background-color: #1a5928; }
        .btn-itsz { background-color: #1a5928; color: white; transition: 0.3s; }
        .btn-itsz:hover { background-color: #14461f; color: white; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-success">SISTEMA ITSZ</h2>
                    <p class="text-muted">Selecciona tu tipo de acceso</p>
                </div>

                <ul class="nav nav-pills nav-justified mb-4" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="pills-alumno-tab" data-bs-toggle="pill" data-bs-target="#pills-alumno" type="button">
                            <i class="bi bi-mortarboard"></i> Alumno
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="pills-admin-tab" data-bs-toggle="pill" data-bs-target="#pills-admin" type="button">
                            <i class="bi bi-person-lock"></i> Administrativo
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="pills-alumno">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Número de Control (Matrícula)</label>
                                <input type="text" name="matricula" class="form-control form-control-lg" placeholder="Ej. 206W0123" required>
                            </div>
                            <button type="submit" name="login_alumno" class="btn btn-itsz w-100 py-2 fs-5">Consultar Horario</button>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="pills-admin">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Usuario</label>
                                <input type="text" name="user" class="form-control" placeholder="admin">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" name="pass" class="form-control" placeholder="••••••••">
                            </div>
                            <button type="submit" name="login_admin" class="btn btn-itsz w-100 py-2">Ingresar al Panel</button>
                        </form>
                    </div>
                </div>

                <?php if($error != ""): ?>
                    <div class="alert alert-danger mt-3 text-center small py-2"><?= $error ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>