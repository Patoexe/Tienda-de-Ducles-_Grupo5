<?php
session_start();
require_once __DIR__ . "/../handlers/UserHandler.php";
require_once __DIR__ . "/../events/EventDispatcher.php";
require_once __DIR__ . "/../events/UserEvent.php";

$dispatcher = new EventDispatcher();
$userHandler = new UserHandler($dispatcher);

$messages = [];
$dispatcher->addListener(UserEvent::USUARIO_REGISTRADO, function($data) use (&$messages) {
    $messages[] = ["type"=>"success", "text"=>"Usuario registrado: ".$data['nombre'].". Ahora inicia sesión."];
});

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userHandler->registrar($_POST['nombre'], $_POST['email'], $_POST['password']);
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registrar Usuario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      :root{ --brand:#7c3aed; --brand-2:#f97316; --bg:#0f172a; --card:#111827; --radius:1.1rem; --muted:#94a3b8;}
      html,body{height:100%;}
      body{background:
        radial-gradient(1200px 600px at 10% 0%, rgba(124,58,237,.18), transparent 55%),
        radial-gradient(1200px 600px at 90% 100%, rgba(249,115,22,.18), transparent 55%),
        var(--bg); color:#e5e7eb;}
      .glass{background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
        border:1px solid rgba(255,255,255,.08); border-radius:var(--radius); box-shadow:0 10px 30px rgba(0,0,0,.30);}
      .brand-grad{background:linear-gradient(90deg,var(--brand),var(--brand-2));-webkit-background-clip:text;background-clip:text;color:transparent;}
      .btn-brand{background:linear-gradient(90deg,var(--brand),var(--brand-2)); border:none;}
      .btn-brand:hover{filter:brightness(1.08);}
      .navbar{background: rgba(17,24,39,.7)!important; backdrop-filter: blur(8px); border-bottom:1px solid rgba(255,255,255,.08);}
      .nav-link, .navbar-brand{color:#e5e7eb!important;}
      .card{background-color:var(--card); border:1px solid rgba(255,255,255,.08); border-radius:var(--radius);}
      .table{color:#e5e7eb;} .table thead th{border-color:rgba(255,255,255,.08);} .table tbody td{border-color:rgba(255,255,255,.06);}
      .form-control,.form-select{background-color:#0b1220; border-color:#223; color:#e5e7eb;}
      .form-control:focus{border-color:var(--brand); box-shadow:0 0 0 .2rem rgba(124,58,237,.25);}
      .searchbar .form-control{padding-left:2.2rem;}
      .searchbar .bi-search{position:absolute; left:12px; top:50%; transform:translateY(-50%); opacity:.7;}
      footer{color:#e5e7eb;}
      .alert{ background-color:rgba(0,0,0,.2); border:1px solid rgba(255,255,255,.1); }
      .alert-success{ border-color:rgba(34,197,94,.4); background:linear-gradient(90deg, rgba(34,197,94,.2), rgba(34,197,94,.1)); color:#22c55e !important; box-shadow: 0 4px 15px rgba(34,197,94,.15); }
      .alert-danger{ border-color:rgba(239,68,68,.4); background:linear-gradient(90deg, rgba(239,68,68,.2), rgba(239,68,68,.1)); color:#ef4444 !important; box-shadow: 0 4px 15px rgba(239,68,68,.15); }
      .alert-info{ border-color:rgba(59,130,246,.4); background:linear-gradient(90deg, rgba(59,130,246,.2), rgba(59,130,246,.1)); color:#3b82f6 !important; box-shadow: 0 4px 15px rgba(59,130,246,.15); }
      .input-group-text{ background-color:#0b1220; border-color:#223; color:#e5e7eb; }
      .form-label { color:#e5e7eb; font-weight:600; }
    </style>
    
</head>
<body>
    <?php $current = basename($_SERVER['PHP_SELF']); ?>
    <nav class="navbar navbar-expand-lg fixed-top">
      <div class="container py-4">
        <a class="navbar-brand fw-bold" href="welcome.php">
          <i class="bi bi-cup-straw"></i> <span class="brand-grad">Tienda de Dulces</span>
        </a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav ms-auto gap-2">
            <li class="nav-item"><a class="nav-link" href="welcome.php"><i class="bi bi-house"></i> Inicio</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $current=='login.php'?'active':''; ?>" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Acceder</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $current=='registrar_usuario.php'?'active':''; ?>" href="registrar_usuario.php"><i class="bi bi-person-plus"></i> Registrarse</a></li>
          </ul>
        </div>
      </div>
    </nav>
    <div style="height:80px"></div>

    <main class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card p-4 glass">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus display-4" style="color:var(--brand);"></i>
                            <h1 class="h3 brand-grad mt-2">Registrar Usuario</h1>
                            <p class="text-light">Crea tu cuenta para comenzar a gestionar dulces</p>
                        </div>

                        <?php if (isset($messages) && is_array($messages) && count($messages)): ?>
                          <div class="mb-3">
                            <?php foreach ($messages as $m): 
                              $type = $m['type'] ?? 'info';
                              $text = $m['text'] ?? '';
                              if ($type === 'success') {
                    $class = 'alert-success';
                } elseif ($type === 'error') {
                    $class = 'alert-danger';
                } elseif ($type === 'warning') {
                    $class = 'alert-warning';
                } else {
                    $class = 'alert-info';
                }
                            ?>
                              <div class="alert <?= $class ?> glass mb-2" role="alert">
                                <i class="bi <?= $type==='success'?'bi-check-circle':($type==='error'?'bi-x-circle':($type==='warning'?'bi-exclamation-triangle':'bi-info-circle')) ?>"></i>
                                <?= htmlspecialchars($text) ?>
                              </div>
                            <?php endforeach; ?>
                          </div>
                        <?php endif; ?>

                        <form method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="nombre" class="form-label fw-medium">
                                    <i class="bi bi-person me-1"></i>Nombre Completo
                                </label>
                                <input type="text" name="nombre" id="nombre" class="form-control" 
                                       placeholder="Ingresa tu nombre completo" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese su nombre completo.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label fw-medium">
                                    <i class="bi bi-envelope me-1"></i>Correo Electrónico
                                </label>
                                <input type="email" name="email" id="email" class="form-control" 
                                       placeholder="correo@ejemplo.com" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese un correo electrónico válido.
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label fw-medium">
                                    <i class="bi bi-lock me-1"></i>Contraseña
                                </label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control" 
                                           placeholder="Ingresa tu contraseña" required minlength="6">
                                    <button class="btn btn-outline-light" type="button" onclick="togglePassword()">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </button>
                                    <div class="invalid-feedback">
                                        La contraseña debe tener al menos 6 caracteres.
                                    </div>
                                </div>
                                <div class="form-text">Mínimo 6 caracteres</div>
                            </div>
                            
                            <div class="d-grid gap-2 mb-3">
                                <button type="submit" class="btn btn-brand btn-lg">
                                    <i class="bi bi-person-plus me-2"></i>Registrar Usuario
                                </button>
                            </div>
                            
                            <div class="text-center">
                                <small class="text-light">¿Ya tienes una cuenta?</small><br>
                                <a href="login.php" class="btn btn-outline-light mt-2">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="mt-5 py-4 border-top border-opacity-25">
      <div class="container text-center small">
        <div>© <?php echo date('Y'); ?> Tienda de Dulces — Interfaz modernizada. <span class="text-light">Manteniendo lógica original.</span></div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Password visibility toggle
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.className = 'bi bi-eye-slash';
            } else {
                passwordField.type = 'password';
                toggleIcon.className = 'bi bi-eye';
            }
        }
    </script>
</body>
</html>
