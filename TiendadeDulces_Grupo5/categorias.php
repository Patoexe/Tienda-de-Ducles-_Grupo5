<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: views/welcome.php");
    exit();
}

require_once __DIR__ . "/events/EventDispatcher.php";
require_once __DIR__ . "/events/CategoriaEvent.php";
require_once __DIR__ . "/handlers/CategoriaHandler.php";

$dispatcher = new EventDispatcher();
$handlerCategoria = new CategoriaHandler($dispatcher);

$messages = [];
$dispatcher->addListener(CategoriaEvent::CATEGORIA_AGREGADA, function($data) use (&$messages) {
    $messages[] = ["type"=>"success", "text"=>"Se agregó la categoría: ".$data['nombre']];
});
$dispatcher->addListener(CategoriaEvent::CATEGORIA_EDITADA, function($data) use (&$messages) {
    $messages[] = ["type"=>"info", "text"=>"Se editó la categoría ID: ".$data['id']];
});
$dispatcher->addListener(CategoriaEvent::CATEGORIA_ELIMINADA, function($data) use (&$messages) {
    $messages[] = ["type"=>"danger", "text"=>"Se eliminó la categoría ID: ".$data['id']];
});

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'agregar':
                $nombre = trim($_POST['nombre']);
                $descripcion = trim($_POST['descripcion']);
                $color = $_POST['color'];
                $icono = $_POST['icono'];
                
                if (!empty($nombre)) {
                    $resultado = $handlerCategoria->agregar($nombre, $descripcion, $color, $icono);
                    if (!$resultado) {
                        $messages[] = ["type"=>"danger", "text"=>"Error: La categoría ya existe o hubo un problema"];
                    }
                } else {
                    $messages[] = ["type"=>"warning", "text"=>"El nombre de la categoría es obligatorio"];
                }
                break;
                
            case 'editar':
                $id = $_POST['id'];
                $nombre = trim($_POST['nombre']);
                $descripcion = trim($_POST['descripcion']);
                $color = $_POST['color'];
                $icono = $_POST['icono'];
                
                if (!empty($nombre)) {
                    $resultado = $handlerCategoria->editar($id, $nombre, $descripcion, $color, $icono);
                    if (!$resultado) {
                        $messages[] = ["type"=>"danger", "text"=>"Error al editar la categoría"];
                    }
                } else {
                    $messages[] = ["type"=>"warning", "text"=>"El nombre de la categoría es obligatorio"];
                }
                break;
        }
    }
}

// Handle elimination
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $categoria = $handlerCategoria->obtenerPorId($id);
    if ($categoria) {
        $resultado = $handlerCategoria->eliminar($id);
        if ($resultado) {
            header("Location: categorias.php?mensaje=eliminado&id=".$id);
            exit();
        } else {
            $messages[] = ["type"=>"warning", "text"=>"No se puede eliminar la categoría porque tiene dulces asociados"];
        }
    } else {
        $messages[] = ["type"=>"warning", "text"=>"La categoría ID: ".$id." no existe"];
    }
}

// Handle URL message parameters
if (isset($_GET['mensaje'])) {
    switch($_GET['mensaje']) {
        case 'eliminado':
            $id = isset($_GET['id']) ? $_GET['id'] : '';
            $messages[] = ["type"=>"danger", "text"=>"✅ Se eliminó exitosamente la categoría ID: ".$id];
            break;
    }
}

$lista = $handlerCategoria->listar();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Categorías - Tienda de Dulces</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --brand: #7c3aed;
            --bg: #0f172a;
            --card: #111827;
            --muted: #e5e7eb;
        }

        body {
            background: linear-gradient(135deg, var(--bg) 0%, #1e1b4b 50%, #7c3aed 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
        }

        .brand-grad {
            background: linear-gradient(45deg, #7c3aed, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
        }

        .navbar {
            backdrop-filter: blur(20px);
            background: rgba(15, 23, 42, 0.9);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--brand), #f59e0b);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.3);
        }

        .alert {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            color: white;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            border-color: rgba(34, 197, 94, 0.3);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.15);
            border-color: rgba(239, 68, 68, 0.3);
        }

        .alert-info {
            background: rgba(59, 130, 246, 0.15);
            border-color: rgba(59, 130, 246, 0.3);
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.15);
            border-color: rgba(245, 158, 11, 0.3);
        }

        .table-dark {
            --bs-table-bg: rgba(17, 24, 39, 0.8);
            backdrop-filter: blur(10px);
        }

        .categoria-color {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: var(--brand);
            box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, 0.25);
            color: white;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-label {
            color: #e5e7eb;
            font-weight: 600;
        }

        .btn-outline-light:hover {
            background: white;
            color: var(--bg);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand brand-grad" href="index.php">
                <i class="bi bi-shop me-2"></i>Tienda de Dulces
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-light" href="index.php">
                            <i class="bi bi-house me-1"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="views/agregar_dulce.php">
                            <i class="bi bi-plus-circle me-1"></i>Agregar Dulce
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="views/lista_dulces.php">
                            <i class="bi bi-list me-1"></i>Ver Lista
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-primary fw-bold" href="categorias.php">
                            <i class="bi bi-tags me-1"></i>Categorías
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-light" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
                        </a>
                        <ul class="dropdown-menu glass">
                            <li><a class="dropdown-item text-light" href="logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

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

    <div class="container py-5">
        <!-- Header -->
        <div class="row mb-5">
            <div class="col">
                <h1 class="brand-grad mb-2">
                    <i class="bi bi-tags me-3"></i>
                    Gestión de Categorías
                </h1>
                <p class="lead text-light mb-0">
                    Administra las categorías de dulces de tu tienda
                </p>
            </div>
        </div>

        <!-- Add Category Form -->
        <div class="row mb-5">
            <div class="col">
                <div class="card glass">
                    <div class="card-header border-0 py-4">
                        <h5 class="card-title text-light mb-0">
                            <i class="bi bi-plus-circle me-2"></i>
                            Agregar Nueva Categoría
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="agregar">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">
                                        <i class="bi bi-tag me-2"></i>Nombre de la Categoría
                                    </label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" 
                                           placeholder="Ej: Chocolates, Caramelos..." required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="color" class="form-label">
                                        <i class="bi bi-palette me-2"></i>Color
                                    </label>
                                    <input type="color" class="form-control" id="color" name="color" value="#7c3aed">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="icono" class="form-label">
                                        <i class="bi bi-star me-2"></i>Icono (Bootstrap Icons)
                                    </label>
                                    <select class="form-select" id="icono" name="icono">
                                        <option value="bi-tag">bi-tag (Etiqueta)</option>
                                        <option value="bi-cup-hot">bi-cup-hot (Chocolate)</option>
                                        <option value="bi-heart">bi-heart (Caramelos)</option>
                                        <option value="bi-circle">bi-circle (Gomas)</option>
                                        <option value="bi-balloon">bi-balloon (Paletas)</option>
                                        <option value="bi-balloon-heart">bi-balloon-heart (Chicles)</option>
                                        <option value="bi-star">bi-star (Estrella)</option>
                                        <option value="bi-diamond">bi-diamond (Diamante)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="descripcion" class="form-label">
                                        <i class="bi bi-text-paragraph me-2"></i>Descripción
                                    </label>
                                    <input type="text" class="form-control" id="descripcion" name="descripcion" 
                                           placeholder="Descripción opcional...">
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>Agregar Categoría
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories List -->
        <div class="row">
            <div class="col">
                <div class="card glass">
                    <div class="card-header border-0 py-4">
                        <h5 class="card-title text-light mb-0">
                            <i class="bi bi-list me-2"></i>
                            Categorías Existentes (<?= count($lista) ?> categorías)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="text-light">ID</th>
                                        <th scope="col" class="text-light">Categoría</th>
                                        <th scope="col" class="text-light">Descripción</th>
                                        <th scope="col" class="text-light">Dulces</th>
                                        <th scope="col" class="text-light">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($lista)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-light py-4">
                                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                                <p class="mt-2 mb-0">No hay categorías registradas</p>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($lista as $categoria): ?>
                                            <tr>
                                                <td class="text-light"><?= $categoria['id'] ?></td>
                                                <td>
                                                    <span class="categoria-color" style="background-color: <?= $categoria['color'] ?>"></span>
                                                    <i class="bi <?= $categoria['icono'] ?> me-2 text-light"></i>
                                                    <span class="text-light"><?= htmlspecialchars($categoria['nombre']) ?></span>
                                                </td>
                                                <td class="text-light"><?= htmlspecialchars($categoria['descripcion'] ?: 'Sin descripción') ?></td>
                                                <td class="text-light">
                                                    <span class="badge bg-primary">
                                                        <?= $handlerCategoria->contarDulcesPorCategoria($categoria['id']) ?> dulces
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-outline-light btn-sm" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#editModal<?= $categoria['id'] ?>">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <?php if ($handlerCategoria->contarDulcesPorCategoria($categoria['id']) == 0): ?>
                                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#deleteModal"
                                                                    data-href="categorias.php?eliminar=<?= $categoria['id'] ?>"
                                                                    data-name="<?= htmlspecialchars($categoria['nombre']) ?>">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- Edit Modal for each category -->
                                            <div class="modal fade" id="editModal<?= $categoria['id'] ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content glass">
                                                        <div class="modal-header border-0">
                                                            <h5 class="modal-title text-light">
                                                                <i class="bi bi-pencil me-2"></i>
                                                                Editar Categoría
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form method="POST" action="">
                                                                <input type="hidden" name="action" value="editar">
                                                                <input type="hidden" name="id" value="<?= $categoria['id'] ?>">
                                                                
                                                                <div class="mb-3">
                                                                    <label class="form-label">Nombre de la Categoría</label>
                                                                    <input type="text" class="form-control" name="nombre" 
                                                                           value="<?= htmlspecialchars($categoria['nombre']) ?>" required>
                                                                </div>
                                                                
                                                                <div class="row">
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Color</label>
                                                                        <input type="color" class="form-control" name="color" 
                                                                               value="<?= $categoria['color'] ?>">
                                                                    </div>
                                                                    <div class="col-md-6 mb-3">
                                                                        <label class="form-label">Icono</label>
                                                                        <select class="form-select" name="icono">
                                                                            <option value="bi-tag" <?= $categoria['icono'] == 'bi-tag' ? 'selected' : '' ?>>bi-tag</option>
                                                                            <option value="bi-cup-hot" <?= $categoria['icono'] == 'bi-cup-hot' ? 'selected' : '' ?>>bi-cup-hot</option>
                                                                            <option value="bi-heart" <?= $categoria['icono'] == 'bi-heart' ? 'selected' : '' ?>>bi-heart</option>
                                                                            <option value="bi-circle" <?= $categoria['icono'] == 'bi-circle' ? 'selected' : '' ?>>bi-circle</option>
                                                                            <option value="bi-balloon" <?= $categoria['icono'] == 'bi-balloon' ? 'selected' : '' ?>>bi-balloon</option>
                                                                            <option value="bi-balloon-heart" <?= $categoria['icono'] == 'bi-balloon-heart' ? 'selected' : '' ?>>bi-balloon-heart</option>
                                                                            <option value="bi-star" <?= $categoria['icono'] == 'bi-star' ? 'selected' : '' ?>>bi-star</option>
                                                                            <option value="bi-diamond" <?= $categoria['icono'] == 'bi-diamond' ? 'selected' : '' ?>>bi-diamond</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div class="mb-3">
                                                                    <label class="form-label">Descripción</label>
                                                                    <input type="text" class="form-control" name="descripcion" 
                                                                           value="<?= htmlspecialchars($categoria['descripcion']) ?>">
                                                                </div>
                                                                
                                                                <div class="text-end">
                                                                    <button type="button" class="btn btn-outline-light me-2" data-bs-dismiss="modal">
                                                                        Cancelar
                                                                    </button>
                                                                    <button type="submit" class="btn btn-primary">
                                                                        <i class="bi bi-check2 me-2"></i>Guardar Cambios
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content glass">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-light">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Confirmar Eliminación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-light">
                    ¿Estás seguro de que deseas eliminar la categoría <strong id="categoryName"></strong>?
                    <br><small class="text-light">Esta acción no se puede deshacer.</small>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancelar</button>
                    <a href="#" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="bi bi-trash me-2"></i>Eliminar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delete modal functionality
            const deleteModal = document.getElementById('deleteModal');
            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const href = button.getAttribute('data-href');
                    const name = button.getAttribute('data-name');
                    
                    const categoryName = deleteModal.querySelector('#categoryName');
                    const confirmBtn = deleteModal.querySelector('#confirmDeleteBtn');
                    
                    categoryName.textContent = name;
                    confirmBtn.setAttribute('href', href);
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
        });
    </script>
</body>
</html>