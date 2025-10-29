<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: views/welcome.php");
    exit();
}

require_once __DIR__ . "/events/EventDispatcher.php";
require_once __DIR__ . "/events/DulceEvent.php";
require_once __DIR__ . "/handlers/DulceHandler.php";

$dispatcher = new EventDispatcher();
$handlerDulce = new DulceHandler($dispatcher);

$messages = [];
$dispatcher->addListener(DulceEvent::DULCE_AGREGADO, function($data) use (&$messages) {
    $messages[] = ["type"=>"success", "text"=>"Se agregó el dulce: ".$data['nombre']];
});
$dispatcher->addListener(DulceEvent::DULCE_EDITADO, function($data) use (&$messages) {
    $messages[] = ["type"=>"info", "text"=>"Se editó el dulce ID: ".$data['id']];
});

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    // Verify the candy exists before deletion
    $stmt = $handlerDulce->obtenerPorId($id);
    if ($stmt) {
        $resultado = $handlerDulce->eliminar($id);
        if ($resultado) {
            header("Location: index.php?mensaje=eliminado&id=".$id);
            exit();
        } else {
            $messages[] = ["type"=>"danger", "text"=>"Error al eliminar el dulce ID: ".$id];
        }
    } else {
        $messages[] = ["type"=>"warning", "text"=>"El dulce ID: ".$id." no existe"];
    }
}

// Handle URL message parameters
if (isset($_GET['mensaje'])) {
    switch($_GET['mensaje']) {
        case 'eliminado':
            $id = isset($_GET['id']) ? $_GET['id'] : '';
            $messages[] = ["type"=>"danger", "text"=>"✅ Se eliminó exitosamente el dulce ID: ".$id];
            break;
        case 'agregado':
            $nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';
            $messages[] = ["type"=>"success", "text"=>"Se agregó el dulce: ".$nombre];
            break;
        case 'editado':
            $id = isset($_GET['id']) ? $_GET['id'] : '';
            $messages[] = ["type"=>"info", "text"=>"Se editó el dulce ID: ".$id];
            break;
    }
}

$lista = $handlerDulce->listar();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda de Dulces - Catálogo</title>
    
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
        font-size: 16px; /* Base font size */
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
        padding: 0.625rem 1.25rem;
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
      
      .nav-link:hover {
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
      
      /* Enhanced Table */
      .table {
        color: #e5e7eb;
        font-size: 1rem;
      }
      
      .table thead th {
        color: #e5e7eb;
        border-color: rgba(255,255,255,.12);
        background: linear-gradient(180deg, rgba(124,58,237,.15), rgba(249,115,22,.15));
        padding: 1rem;
        font-size: 1.1rem;
        font-weight: 600;
      }
      
      .table tbody tr {
        transition: all 0.3s ease;
      }
      
      .table tbody tr:hover {
        background-color: rgba(124,58,237,.08);
        transform: scale(1.01);
      }
      
      .table tbody td {
        border-color: rgba(255,255,255,.08);
        vertical-align: middle;
        padding: 1.25rem 1rem;
        font-size: 1rem;
      }
      
      /* Enhanced Form Controls */
      .form-control, .form-select {
        background-color: rgba(11,18,32,.8);
        border: 2px solid rgba(255,255,255,.1);
        color: #e5e7eb;
        border-radius: 0.75rem;
        padding: 0.875rem 1rem;
        font-size: 1rem;
      }
      
      .form-control:focus, .form-select:focus {
        border-color: var(--brand);
        box-shadow: 0 0 0 0.25rem rgba(124,58,237,.25);
        background-color: rgba(11,18,32,.9);
        color: #e5e7eb;
      }
      
      /* Enhanced Search Bar */
      .searchbar {
        position: relative;
        width: 100%;
        max-width: 350px;
      }
      
      .searchbar .form-control {
        padding-left: 3rem;
        height: 45px;
        font-size: 1.1rem;
      }
      
      .searchbar .bi-search {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        opacity: .7;
        color: #e5e7eb;
        font-size: 1.2rem;
      }
      
      /* Enhanced Badges */
      .badge-soft {
        background: rgba(124,58,237,.2);
        color: #c4b5fd;
        border: 1px solid rgba(124,58,237,.3);
        border-radius: 0.5rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
        font-weight: 500;
      }
      
      /* Enhanced Buttons */
      .btn {
        border-radius: 0.75rem;
        font-weight: 500;
        transition: all 0.3s ease;
      }
      
      .btn-sm {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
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
      }
      
      .main-header h1 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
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
        
        .searchbar {
          margin-top: 1rem;
          max-width: 100%;
        }
        
        .table thead th,
        .table tbody td {
          padding: 0.75rem 0.5rem;
          font-size: 0.9rem;
        }
        
        .btn-group .btn {
          padding: 0.375rem 0.75rem;
        }
      }
      
      @media (max-width: 576px) {
        .container {
          padding-left: 1rem;
          padding-right: 1rem;
        }
        
        .card {
          margin-bottom: 1.5rem;
        }
        
        .main-header {
          text-align: center;
        }
        
        .main-header .d-flex {
          flex-direction: column;
          align-items: center;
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
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-cup-straw me-2"></i> 
                <span class="brand-grad">Tienda de Dulces</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list text-light" style="font-size: 1.5rem;"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-house-fill me-2"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="views/lista_dulces.php">
                            <i class="bi bi-list-ul me-2"></i>Lista
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="views/agregar_dulce.php">
                            <i class="bi bi-plus-circle me-2"></i>Agregar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categorias.php">
                            <i class="bi bi-tags me-2"></i>Categorías
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i>
                            <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
                        </a>
                        <ul class="dropdown-menu glass">
                            <li>
                                <a class="dropdown-item" href="views/editar_dulce.php">
                                    <i class="bi bi-gear me-2"></i>Configuración
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="logout.php">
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
                <div class="col-12">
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
            <div class="col-12">
                <!-- Header Section -->
                <div class="main-header">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div>
                            <h1 class="brand-grad mb-2">
                                <i class="bi bi-bag-heart-fill me-3"></i>
                                Catálogo de Dulces
                            </h1>
                            <p class="lead text-light mb-0">
                                Gestiona tu inventario de dulces de manera fácil y eficiente
                            </p>
                        </div>
                        <div class="searchbar">
                            <i class="bi bi-search"></i>
                            <input type="text" class="form-control" placeholder="Buscar dulces..." data-table-filter />
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex flex-wrap gap-3">
                            <a href="views/agregar_dulce.php" class="btn btn-brand">
                                <i class="bi bi-plus-circle me-2"></i>
                                Agregar Nuevo Dulce
                            </a>
                            <a href="views/lista_dulces.php" class="btn btn-outline-light">
                                <i class="bi bi-list-ul me-2"></i>
                                Ver Lista Completa
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="card glass text-center">
                            <div class="card-body py-4">
                                <i class="bi bi-bag-fill text-primary mb-2" style="font-size: 2rem;"></i>
                                <h5 class="card-title text-light mb-1"><?= count($lista) ?></h5>
                                <p class="card-text text-light">Total de Dulces</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card glass text-center">
                            <div class="card-body py-4">
                                <i class="bi bi-currency-dollar text-success mb-2" style="font-size: 2rem;"></i>
                                <h5 class="card-title text-light mb-1">
                                    $<?= !empty($lista) ? number_format(array_sum(array_column($lista, 'precio')), 2) : '0.00' ?>
                                </h5>
                                <p class="card-text text-light">Valor Total</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card glass text-center">
                            <div class="card-body py-4">
                                <i class="bi bi-star-fill text-warning mb-2" style="font-size: 2rem;"></i>
                                <h5 class="card-title text-light mb-1">
                                    $<?= !empty($lista) ? number_format(array_sum(array_column($lista, 'precio')) / count($lista), 2) : '0.00' ?>
                                </h5>
                                <p class="card-text text-light">Precio Promedio</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Table Card -->
                <div class="card glass">
                    <div class="card-header border-0 py-4">
                        <h5 class="card-title text-light mb-0">
                            <i class="bi bi-table me-2"></i>
                            Lista de Dulces
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="dulcesTable">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 100px;">
                                            <i class="bi bi-hash me-1"></i>ID
                                        </th>
                                        <th>
                                            <i class="bi bi-cup-straw me-2"></i>Nombre del Dulce
                                        </th>
                                        <th class="text-center" style="width: 150px;">
                                            <i class="bi bi-currency-dollar me-1"></i>Precio
                                        </th>
                                        <th class="text-center" style="width: 180px;">
                                            <i class="bi bi-gear me-1"></i>Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($lista)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-5">
                                                <i class="bi bi-inbox text-light mb-3" style="font-size: 3rem; display: block;"></i>
                                                <h6 class="text-light">No hay dulces registrados</h6>
                                                <p class="text-light mb-4">Comienza agregando tu primer dulce al catálogo</p>
                                                <a href="views/agregar_dulce.php" class="btn btn-brand">
                                                    <i class="bi bi-plus-circle me-2"></i>
                                                    Agregar Dulce
                                                </a>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($lista as $dulce): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <span class="badge badge-soft fs-6"><?= $dulce['id'] ?></span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <?php if ($dulce['categoria_icono']): ?>
                                                            <i class="bi <?= $dulce['categoria_icono'] ?> me-3" 
                                                               style="font-size: 1.5rem; color: <?= $dulce['categoria_color'] ?>"></i>
                                                        <?php else: ?>
                                                            <i class="bi bi-cup-straw text-primary me-3" style="font-size: 1.5rem;"></i>
                                                        <?php endif; ?>
                                                        <div>
                                                            <div class="fw-semibold fs-5"><?= htmlspecialchars($dulce['nombre']) ?></div>
                                                            <div class="d-flex align-items-center mt-1">
                                                                <small class="text-light me-3">ID: <?= $dulce['id'] ?></small>
                                                                <?php if ($dulce['categoria_nombre']): ?>
                                                                    <span class="badge rounded-pill" 
                                                                          style="background-color: <?= $dulce['categoria_color'] ?>20; 
                                                                                 color: <?= $dulce['categoria_color'] ?>; 
                                                                                 border: 1px solid <?= $dulce['categoria_color'] ?>30;">
                                                                        <i class="bi <?= $dulce['categoria_icono'] ?> me-1"></i>
                                                                        <?= htmlspecialchars($dulce['categoria_nombre']) ?>
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-success fs-6 py-2 px-3">
                                                        $<?= number_format($dulce['precio'], 2) ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group">
                                                        <a href="views/editar_dulce.php?id=<?= $dulce['id'] ?>" 
                                                           class="btn btn-info" 
                                                           title="Editar dulce">
                                                            <i class="bi bi-pencil-fill me-1"></i>
                                                            Editar
                                                        </a>
                                                        <button type="button" 
                                                                class="btn btn-danger link-delete" 
                                                                data-href="?eliminar=<?= $dulce['id'] ?>"
                                                                title="Eliminar dulce">
                                                            <i class="bi bi-trash-fill me-1"></i>
                                                            Eliminar
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="confirmDelete" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Confirmar eliminación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <p class="mb-3">¿Estás seguro de que deseas eliminar este dulce?</p>
                    <div class="alert alert-warning glass border-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Esta acción no se puede deshacer.
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>
                        Cancelar
                    </button>
                    <a href="#" class="btn btn-danger" id="btnDeleteConfirm">
                        <i class="bi bi-trash-fill me-1"></i>
                        Eliminar definitivamente
                    </a>
                </div>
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
                        © <?= date('Y'); ?> — Sistema de gestión de dulces
                        <span class="mx-2">|</span>
                        <i class="bi bi-heart-fill text-danger me-1"></i>
                        Interfaz modernizada
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Table filter functionality
            const input = document.querySelector('[data-table-filter]');
            const table = document.querySelector('#dulcesTable tbody');
            
            if (input && table) {
                input.addEventListener('input', function() {
                    const query = this.value.toLowerCase().trim();
                    const rows = table.querySelectorAll('tr');
                    
                    rows.forEach(row => {
                        const text = row.innerText.toLowerCase();
                        const shouldShow = text.includes(query);
                        row.style.display = shouldShow ? '' : 'none';
                    });
                });
            }
            
            // Delete confirmation modal
            const modalEl = document.getElementById('confirmDelete');
            const btnConfirm = document.getElementById('btnDeleteConfirm');
            
            if (modalEl && btnConfirm) {
                const modal = new bootstrap.Modal(modalEl);
                
                document.querySelectorAll('.link-delete').forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        const href = this.getAttribute('data-href');
                        btnConfirm.setAttribute('href', href);
                        modal.show();
                    });
                });
            }
            
            // Auto-hide alerts after 10 seconds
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
                }, 10000);
            });
            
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