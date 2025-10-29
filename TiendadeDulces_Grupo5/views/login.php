<?php
session_start();
require_once __DIR__ . "/../handlers/UserHandler.php";
require_once __DIR__ . "/../events/EventDispatcher.php";
require_once __DIR__ . "/../events/UserEvent.php";

$dispatcher = new EventDispatcher();
$userHandler = new UserHandler($dispatcher);

$messages = [];
$dispatcher->addListener(UserEvent::USUARIO_LOGUEADO, function($data) use (&$messages) {
    $messages[] = ["type"=>"success", "text"=>"Bienvenido, ".$data['nombre']];
});

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $userHandler->login($_POST['email'], $_POST['password']);
    if ($usuario) {
        $_SESSION['usuario'] = $usuario;
        header("Location: ../index.php");
        exit();
    } else {
        $messages[] = ["type"=>"danger", "text"=>"Email o contraseña incorrecta"];
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - Tienda de Dulces</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
      :root {
        --brand: #7c3aed;
        --brand-2: #f97316;
        --bg: #0f172a;
        --card: #1f2937;
        --card-light: #374151;
        --muted: #e5e7eb;
        --radius: 1.5rem;
      }
      
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      
      html, body { 
        height: 100%; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }
      
      body {
        background: linear-gradient(135deg, #1f2937 0%, #111827 50%, #0f172a 100%);
        color: #e5e7eb;
        min-height: 100vh;
        overflow-x: hidden;
        position: relative;
      }
      
      /* Fondo con efecto de gradiente como en la imagen */
      body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
          radial-gradient(900px 400px at 20% 0%, rgba(124,58,237,0.3), transparent 50%),
          radial-gradient(900px 400px at 80% 100%, rgba(249,115,22,0.3), transparent 50%);
        z-index: -1;
      }
      
      /* Glass morphism exacto como en la imagen */
      .glass-card {
        background: rgba(31, 41, 55, 0.85);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius);
        box-shadow: 
          0 25px 50px rgba(0, 0, 0, 0.25),
          inset 0 1px 0 rgba(255, 255, 255, 0.1);
      }
      
      /* Navegación superior exacta como en la imagen */
      .top-nav {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 1rem 2rem;
        z-index: 1000;
      }
      
      .nav-brand {
        color: #e5e7eb;
        text-decoration: none;
        font-size: 1.25rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
      }
      
      .nav-links {
        display: flex;
        gap: 2rem;
        list-style: none;
        margin: 0;
      }
      
      .nav-links a {
        color: #e5e7eb;
        text-decoration: none;
        font-size: 0.95rem;
        transition: color 0.3s ease;
      }
      
      .nav-links a:hover {
        color: #e5e7eb;
      }
      
      /* Contenedor principal centrado */
      .main-container {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 2rem;
        padding-top: 6rem; /* Espacio para nav fijo */
      }
      
      /* Tarjeta de login exacta como en la imagen */
      .login-card {
        width: 100%;
        max-width: 400px;
        padding: 3rem 2.5rem;
      }
      
      /* Icono de usuario púrpura como en la imagen */
      .user-icon {
        display: flex;
        justify-content: center;
        margin-bottom: 1.5rem;
      }
      
      .user-icon i {
        font-size: 4rem;
        color: var(--brand);
        background: linear-gradient(135deg, var(--brand), var(--brand-2));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
      }
      
      /* Título exacto como en la imagen */
      .login-title {
        text-align: center;
        font-size: 1.5rem;
        font-weight: 600;
        color: #e5e7eb;
        margin-bottom: 2rem;
      }
      
      /* Campos de entrada oscuros como en la imagen */
      .form-group {
        margin-bottom: 1.5rem;
      }
      
      .form-control {
        background: #374151;
        border: 1px solid #4b5563;
        border-radius: 0.75rem;
        color: #e5e7eb;
        padding: 1rem 1.25rem;
        font-size: 1rem;
        width: 100%;
        transition: all 0.3s ease;
      }
      
      .form-control:focus {
        outline: none;
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        background: #4b5563;
      }
      
      .form-control::placeholder {
        color: #e5e7eb;
      }
      
      /* Botón con gradiente exacto como en la imagen */
      .btn-gradient {
        background: linear-gradient(90deg, var(--brand), var(--brand-2));
        border: none;
        border-radius: 0.75rem;
        color: white;
        padding: 1rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        width: 100%;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
      }
      
      .btn-gradient:hover {
        filter: brightness(1.1);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(124, 58, 237, 0.3);
      }
      
      /* Enlace inferior como en la imagen */
      .bottom-link {
        text-align: center;
      }
      
      .bottom-link a {
        color: #e5e7eb;
        text-decoration: none;
        font-size: 0.95rem;
        transition: color 0.3s ease;
      }
      
      .bottom-link a:hover {
        color: #e5e7eb;
      }
      
      /* Footer como en la imagen */
      .footer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(15, 23, 42, 0.8);
        color: #e5e7eb;
        text-align: center;
        padding: 1rem;
        font-size: 0.875rem;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
      }
      
      /* Alertas mejoradas */
      .alert {
        border-radius: 0.75rem;
        border: none;
        font-weight: 500;
        margin-bottom: 1.5rem;
      }
      
      .alert-success {
        background: linear-gradient(90deg, rgba(34,197,94,.2), rgba(34,197,94,.1));
        color: #22c55e !important;
        border: 1px solid rgba(34,197,94,.4);
        box-shadow: 0 4px 15px rgba(34,197,94,.15);
      }
      
      .alert-danger {
        background: linear-gradient(90deg, rgba(239,68,68,.2), rgba(239,68,68,.1));
        color: #ef4444 !important;
        border: 1px solid rgba(239,68,68,.4);
        box-shadow: 0 4px 15px rgba(239,68,68,.15);
      }
      
      /* Responsive */
      @media (max-width: 768px) {
        .top-nav {
          padding: 1rem;
        }
        
        .nav-links {
          gap: 1rem;
        }
        
        .login-card {
          padding: 2rem 1.5rem;
          margin: 1rem;
        }
        
        .main-container {
          padding: 1rem;
          padding-top: 5rem;
        }
      }
    </style>
</head>
<body>
    <!-- Navegación superior como en la imagen -->
    <nav class="top-nav">
        <div class="d-flex justify-content-between align-items-center">
            <a href="../index.php" class="nav-brand">
                <i class="bi bi-cup-straw"></i>
                Tienda de Dulces
            </a>
            <ul class="nav-links d-none d-md-flex">
                <li><a href="../index.php">Inicio</a></li>
                <li><a href="lista_dulces.php">El Inventar</a></li>
                <li><a href="registrar_usuario.php">Se Registrarte</a></li>
            </ul>
        </div>
    </nav>

    <!-- Contenedor principal -->
    <div class="main-container">
        <div class="login-card glass-card">
            <!-- Mensajes de alerta -->
            <?php if (!empty($messages)): ?>
                <?php foreach($messages as $msg): ?>
                    <div class="alert alert-<?= $msg['type'] ?>" role="alert">
                        <i class="bi <?= $msg['type'] === 'success' ? 'bi-check-circle' : 'bi-x-circle' ?> me-2"></i>
                        <?= htmlspecialchars($msg['text']) ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Icono de usuario púrpura -->
            <div class="user-icon">
                <i class="bi bi-person-circle"></i>
            </div>
            
            <!-- Título -->
            <h1 class="login-title">Iniciar Sesión</h1>
            
            <!-- Formulario -->
            <form method="POST" action="">
                <div class="form-group">
                    <input type="email" 
                           class="form-control" 
                           name="email" 
                           placeholder="Correo electrónico"
                           required 
                           autocomplete="email">
                </div>
                
                <div class="form-group">
                    <input type="password" 
                           class="form-control" 
                           name="password" 
                           placeholder="Contraseña"
                           required 
                           autocomplete="current-password">
                </div>
                
                <button type="submit" class="btn-gradient">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Iniciar Sesión
                </button>
            </form>
            
            <!-- Enlace inferior -->
            <div class="bottom-link">
                <a href="registrar_usuario.php">
                    <i class="bi bi-person-plus me-1"></i>
                    Iniciar Sesión
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        © <?= date('Y'); ?> Tienda de Dulces — Sistema coordinado 1.0 version 3.0
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-focus en el primer campo
            const emailField = document.querySelector('input[name="email"]');
            if (emailField) {
                emailField.focus();
            }
            
            // Auto-hide alerts después de 5 segundos
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.style.transition = 'opacity 0.5s';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                    }
                }, 5000);
            });
            
            // Efecto de carga en el botón
            const form = document.querySelector('form');
            const submitBtn = document.querySelector('.btn-gradient');
            const originalText = submitBtn.innerHTML;
            
            form.addEventListener('submit', function() {
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Iniciando sesión...';
                submitBtn.disabled = true;
                
                // Re-habilitar después de 3 segundos si hay error
                setTimeout(() => {
                    if (submitBtn.disabled) {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                }, 3000);
            });
        });
    </script>
</body>
</html>