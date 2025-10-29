<?php
session_start();
require_once __DIR__ . '/../handlers/DulceHandler.php';
require_once __DIR__ . '/../handlers/CategoriaHandler.php';
require_once __DIR__ . '/../events/EventDispatcher.php';
require_once __DIR__ . '/../events/DulceEvent.php';

// Check if user is logged in
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$dispatcher = new EventDispatcher();
$handlerDulce = new DulceHandler($dispatcher);
$handlerCategoria = new CategoriaHandler($dispatcher);

$messages = [];
$dispatcher->addListener(DulceEvent::DULCE_EDITADO, function($data) use (&$messages) {
    $messages[] = ["type"=>"info", "text"=>"Se editó el dulce ID: ".$data['id']];
});

$id = $_GET['id'] ?? 0;
$dulce = $handlerDulce->obtenerPorId($id);

if (!$dulce) {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $precio = floatval($_POST['precio']);
    $categoria_id = intval($_POST['categoria_id']);
    
    if (!empty($nombre) && $precio > 0) {
        $resultado = $handlerDulce->editar($id, $nombre, $precio, $categoria_id);
        if ($resultado) {
            // Actualizar datos para mostrar en el formulario
            $dulce = $handlerDulce->obtenerPorId($id);
        } else {
            $messages[] = ["type"=>"danger", "text"=>"Error al editar el dulce"];
        }
    } else {
        $messages[] = ["type"=>"warning", "text"=>"Por favor completa todos los campos correctamente"];
    }
}

// Get categories for the select
$categorias = $handlerCategoria->listar();
?>
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Dulce - Tienda de Dulces</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
      :root {
        --brand: #7c3aed;
        --brand-2: #f97316;
        --bg: #0f172a;
        --card: #111827;
        --muted: #94a3b8;
        --radius: 1rem;
      }
      
      html, body { 
        height: 100%; 
        font-size: 16px;
      }
      
      body {
        background: radial-gradient(1200px 600px at 10% 0%, rgba(124,58,237,.25), transparent 50%),
                    radial-gradient(1200px 600px at 90% 100%, rgba(249,115,22,.25), transparent 50%),
                    var(--bg);
        color: #e5e7eb;
        min-height: 100vh;
      }
      
      .glass {
        background: linear-gradient(180deg, rgba(255,255,255,.1), rgba(255,255,255,.05));
        border: 1px solid rgba(255,255,255,.12);
        border-radius: var(--radius);
        box-shadow: 0 15px 35px rgba(0,0,0,.3);
        backdrop-filter: blur(10px);
      }
      
      .brand-grad {
        background: linear-gradient(90deg, var(--brand), var(--brand-2));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        font-weight: 700;
      }
      
      .btn-brand {
        background: linear-gradient(90deg, var(--brand), var(--brand-2));
        border: none;
        color: white;
        font-weight: 500;
        border-radius: 0.75rem;
        padding: 0.75rem 1.5rem;
        font-size: 1.1rem;
      }
      
      .btn-brand:hover {
        filter: brightness(1.1);
        color: white;
        transform: translateY(-1px);
      }
      
      /* Enhanced Navbar */
      .navbar {
        background: rgba(17,24,39,.9) !important;
        backdrop-filter: blur(15px);
        border-bottom: 1px solid rgba(255,255,255,.12);
        padding: 1rem 0;
        box-shadow: 0 4px 20px rgba(0,0,0,.2);
      }
      
      .navbar-brand {
        font-size: 1.5rem !important;
        font-weight: 700 !important;
      }
      
      .nav-link, .navbar-brand {
        color: #e5e7eb !important;
        transition: all 0.3s ease;
        font-size: 1.1rem;
        padding: 0.75rem 1rem !important;
      }
      
      .nav-link:hover, .nav-link.active {
        color: var(--brand) !important;
        transform: translateY(-1px);
      }
      
      .dropdown-menu {
        background: rgba(17,24,39,.95);
        border: 1px solid rgba(255,255,255,.12);
        backdrop-filter: blur(15px);
      }
      
      .dropdown-item {
        color: #e5e7eb;
        padding: 0.75rem 1.25rem;
        font-size: 1rem;
      }
      
      .dropdown-item:hover {
        background: rgba(124,58,237,.15);
        color: #e5e7eb;
      }
      
      /* Enhanced Cards */
      .card {
        background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.04));
        border: 1px solid rgba(255,255,255,.12);
        border-radius: var(--radius);
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0,0,0,.3);
      }
      
      .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px rgba(0,0,0,.4);
      }
      
      /* Enhanced Form Controls */
      .form-control, .form-select {
        background-color: rgba(11,18,32,.8);
        border: 2px solid rgba(255,255,255,.1);
        color: #e5e7eb;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        font-size: 1.1rem;
        transition: all 0.3s ease;
      }
      
      .form-control:focus, .form-select:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 0.25rem rgba(124,58,237,.25);
        background-color: rgba(11,18,32,.9);
        color: #e5e7eb;
        transform: translateY(-1px);
      }
      
      .form-label {
        color: #e5e7eb;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 0.75rem;
      }
      
      /* Enhanced Buttons */
      .btn {
        border-radius: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
      }
      
      .btn:hover {
        transform: translateY(-1px);
      }
      
      /* Enhanced Alerts */
      .alert {
        border-radius: var(--radius);
        border: none;
        padding: 1.25rem;
        font-weight: 500;
        font-size: 1rem;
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
      
      .alert-info {
        background: linear-gradient(90deg, rgba(59,130,246,.2), rgba(59,130,246,.1));
        color: #3b82f6 !important;
        border: 1px solid rgba(59,130,246,.4);
        box-shadow: 0 4px 15px rgba(59,130,246,.15);
      }
      
      .alert-warning {
        background: linear-gradient(90deg, rgba(245,158,11,.2), rgba(245,158,11,.1));
        color: #f59e0b !important;
        border: 1px solid rgba(245,158,11,.4);
        box-shadow: 0 4px 15px rgba(245,158,11,.15);
      }
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
      }
      
      /* Header Section */
      .main-header {
        margin-bottom: 2.5rem;
        text-align: center;
      }
      
      .main-header h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
      }
      
      /* Error State */
      .error-state {
        text-align: center;
        padding: 3rem 1.5rem;
      }
      
      .error-state i {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        color: #ef4444;
      }
      
      /* Responsive Design */
      @media (max-width: 768px) {
        .navbar-brand {
          font-size: 1.3rem !important;
        }
        
        .nav-link {
          font-size: 1rem !important;
        }
        
        .main-header h1 {
          font-size: 2rem;
        }
        
        .container {
          padding-left: 1rem;
          padding-right: 1rem;
        }
      }
      
      /* Footer */
      footer {
        color: #e5e7eb;
        background: rgba(17,24,39,.7);
        border-top: 1px solid rgba(255,255,255,.08);
        margin-top: 4rem;
        padding: 2rem 0;
      }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="bi bi-cup-straw me-2"></i> 
                <span class="brand-grad">Tienda de Dulces</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list text-light" style="font-size: 1.5rem;"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <i class="bi bi-house-fill me-2"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="lista_dulces.php">
                            <i class="bi bi-list-ul me-2"></i>Lista
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="agregar_dulce.php">
                            <i class="bi bi-plus-circle me-2"></i>Agregar
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i>
                            <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
                        </a>
                        <ul class="dropdown-menu glass">
                            <li>
                                <a class="dropdown-item active" href="editar_dulce.php">
                                    <i class="bi bi-gear me-2"></i>Configuración
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="../logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Spacer for fixed navbar -->
    <div style="height: 100px;"></div>

    <!-- Messages -->
    <?php if (!empty($messages)): ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <?php foreach($messages as $msg): ?>
                        <?php
                        $type = $msg['type'];
                        $text = htmlspecialchars($msg['text']);
                        $icon = $type === 'success' ? 'bi-check-circle' : 
                               ($type === 'danger' ? 'bi-x-circle' : 
                               ($type === 'warning' ? 'bi-exclamation-triangle' : 'bi-info-circle'));
                        ?>
                        <div class="alert alert-<?= $type ?> glass d-flex align-items-center" role="alert">
                            <i class="bi <?= $icon ?> me-3" style="font-size: 1.2rem;"></i>
                            <span><?= $text ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <?php if (!$dulce): ?>
                    <!-- Error State -->
                    <div class="card glass">
                        <div class="card-body error-state">
                            <i class="bi bi-exclamation-triangle-fill d-block"></i>
                            <h3 class="text-danger mb-3">Dulce No Encontrado</h3>
                            <p class="text-light mb-4">
                                No se pudo encontrar el dulce con ID <?= htmlspecialchars($id) ?>.
                                Es posible que haya sido eliminado o el enlace sea incorrecto.
                            </p>
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="lista_dulces.php" class="btn btn-brand">
                                    <i class="bi bi-list-ul me-2"></i>
                                    Ver Lista de Dulces
                                </a>
                                <a href="../index.php" class="btn btn-outline-light">
                                    <i class="bi bi-house me-2"></i>
                                    Ir al Inicio
                                </a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Header Section -->
                    <div class="main-header">
                        <h1 class="brand-grad mb-2">
                            <i class="bi bi-pencil-square me-3"></i>
                            Editar Dulce
                        </h1>
                        <p class="lead text-light mb-0">
                            Modifica la información del dulce seleccionado
                        </p>
                    </div>
                    
                    <!-- Current Info Card -->
                    <div class="card glass mb-4">
                        <div class="card-header border-0 py-3">
                            <h6 class="card-title text-light mb-0">
                                <i class="bi bi-info-circle me-2"></i>
                                Información Actual
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong class="text-light">ID:</strong>
                                    <span class="badge badge-soft ms-2"><?= $dulce['id'] ?></span>
                                </div>
                                <div class="col-md-4">
                                    <strong class="text-light">Nombre:</strong>
                                    <span class="text-light ms-2"><?= htmlspecialchars($dulce['nombre']) ?></span>
                                </div>
                                <div class="col-md-4">
                                    <strong class="text-light">Precio:</strong>
                                    <span class="badge bg-success ms-2">$<?= number_format($dulce['precio'], 2) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Card -->
                    <div class="card glass">
                        <div class="card-header border-0 py-4">
                            <h5 class="card-title text-light mb-0">
                                <i class="bi bi-form-select me-2"></i>
                                Editar Información
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="">
                                <div class="mb-4">
                                    <label for="nombre" class="form-label">
                                        <i class="bi bi-cup-straw me-2"></i>
                                        Nombre del Dulce
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="nombre" 
                                           name="nombre" 
                                           value="<?= htmlspecialchars($dulce['nombre']) ?>" 
                                           placeholder="Ej: Chocolate con almendras" 
                                           required 
                                           autofocus>
                                    <div class="form-text text-light mt-2">
                                        Modifica el nombre descriptivo del dulce
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="precio" class="form-label">
                                        <i class="bi bi-currency-dollar me-2"></i>
                                        Precio
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-dark text-light border-secondary">$</span>
                                        <input type="number" 
                                               class="form-control" 
                                               id="precio" 
                                               name="precio" 
                                               value="<?= $dulce['precio'] ?>" 
                                               placeholder="0.00" 
                                               step="0.01" 
                                               min="0" 
                                               required>
                                    </div>
                                    <div class="form-text text-light mt-2">
                                        Precio en pesos mexicanos (MXN)
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="categoria_id" class="form-label">
                                        <i class="bi bi-tags me-2"></i>
                                        Categoría
                                    </label>
                                    <select class="form-select" id="categoria_id" name="categoria_id" required>
                                        <?php foreach($categorias as $categoria): ?>
                                            <option value="<?= $categoria['id'] ?>" 
                                                    <?= ($dulce['categoria_id'] == $categoria['id']) ? 'selected' : '' ?>
                                                    style="color: <?= $categoria['color'] ?>">
                                                <?= htmlspecialchars($categoria['nombre']) ?>
                                                <?= $categoria['descripcion'] ? ' - ' . htmlspecialchars($categoria['descripcion']) : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text text-light mt-2">
                                        Selecciona la categoría que mejor describa tu dulce
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-3">
                                    <button type="submit" class="btn btn-brand">
                                        <i class="bi bi-check-circle me-2"></i>
                                        Guardar Cambios
                                    </button>
                                    
                                    <div class="d-flex gap-2">
                                        <a href="lista_dulces.php" class="btn btn-outline-light flex-fill">
                                            <i class="bi bi-list-ul me-2"></i>
                                            Ver Lista
                                        </a>
                                        <a href="../index.php" class="btn btn-outline-light flex-fill">
                                            <i class="bi bi-house me-2"></i>
                                            Inicio
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Warning Card -->
                    <div class="card glass mt-4">
                        <div class="card-body p-4">
                            <h6 class="card-title text-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Advertencia
                            </h6>
                            <p class="mb-0 text-light">
                                Los cambios realizados se aplicarán inmediatamente y no se pueden deshacer. 
                                Asegúrate de revisar la información antes de guardar.
                            </p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                        <i class="bi bi-cup-straw me-2 text-primary" style="font-size: 1.5rem;"></i>
                        <span class="brand-grad fw-bold fs-5">Tienda de Dulces</span>
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small class="text-light">
                        © <?= date('Y'); ?> — Editar dulces
                        <span class="mx-2">|</span>
                        <i class="bi bi-heart-fill text-danger me-1"></i>
                        Sistema de gestión
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert && alert.parentNode) {
                        alert.style.transition = 'opacity 0.5s ease';
                        alert.style.opacity = '0';
                        setTimeout(() => {
                            if (alert.parentNode) {
                                alert.remove();
                            }
                        }, 500);
                    }
                }, 5000);
            });
            
            // Form validation
            const form = document.querySelector('form');
            const nombreInput = document.getElementById('nombre');
            const precioInput = document.getElementById('precio');
            
            if (form) {
                form.addEventListener('submit', function(e) {
                    let isValid = true;
                    
                    // Validate nombre
                    if (nombreInput && nombreInput.value.trim().length < 2) {
                        isValid = false;
                        nombreInput.classList.add('is-invalid');
                    } else if (nombreInput) {
                        nombreInput.classList.remove('is-invalid');
                    }
                    
                    // Validate precio
                    if (precioInput) {
                        const precio = parseFloat(precioInput.value);
                        if (isNaN(precio) || precio <= 0) {
                            isValid = false;
                            precioInput.classList.add('is-invalid');
                        } else {
                            precioInput.classList.remove('is-invalid');
                        }
                    }
                    
                    if (!isValid) {
                        e.preventDefault();
                        alert('Por favor, corrige los errores en el formulario.');
                    }
                });
            }
            
            // Real-time validation
            if (nombreInput) {
                nombreInput.addEventListener('input', function() {
                    if (this.value.trim().length >= 2) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                    }
                });
            }
            
            if (precioInput) {
                precioInput.addEventListener('input', function() {
                    const precio = parseFloat(this.value);
                    if (!isNaN(precio) && precio > 0) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                    }
                });
            }
            
            // Smooth scroll for navbar links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    // Close mobile menu if open
                    const navbarCollapse = document.querySelector('.navbar-collapse');
                    if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                        const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                        bsCollapse.hide();
                    }
                });
            });
        });
    </script>
</body>
</html>