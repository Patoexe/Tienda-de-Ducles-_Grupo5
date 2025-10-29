<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Bienvenido - Tienda de Dulces</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      :root{
        --brand:#7c3aed; /* purple */
        --brand-2:#f97316; /* orange */
        --bg:#0f172a; /* slate-900 */
        --card:#111827; /* gray-900 */
        --muted:#94a3b8;
        --radius:1.2rem;
      }
      html,body{height:100%;}
      body{
        background: radial-gradient(1200px 600px at 10% 0%, rgba(124,58,237,.25), transparent 50%),
                    radial-gradient(1200px 600px at 90% 100%, rgba(249,115,22,.25), transparent 50%),
                    var(--bg);
        color:#e5e7eb;
      }
      .glass{
        background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
        border:1px solid rgba(255,255,255,.08);
        border-radius: var(--radius);
        box-shadow: 0 10px 30px rgba(0,0,0,.3);
      }
      .brand-grad{
        background: linear-gradient(90deg, var(--brand), var(--brand-2));
        -webkit-background-clip:text; background-clip:text; color:transparent;
      }
      .btn-brand{ 
        background: linear-gradient(90deg, var(--brand), var(--brand-2));
        border:none;
      }
      .btn-brand:hover{ filter:brightness(1.1); }
      .nav-link, .navbar-brand{ color:#e5e7eb !important; }
      .navbar{ background: rgba(17,24,39,.7) !important; backdrop-filter: blur(8px); border-bottom:1px solid rgba(255,255,255,.08); }
      .card{ background-color: var(--card); border:1px solid rgba(255,255,255,.08); border-radius: var(--radius); }
      .table{ color:#e5e7eb; }
      .table thead th{ color:#e5e7eb; border-color: rgba(255,255,255,.08); }
      .table tbody td{ border-color: rgba(255,255,255,.06); }
      a{ text-decoration:none; }
      .form-control, .form-select{ background-color:#0b1220; border-color:#223; color:#e5e7eb; }
      .form-control:focus{ border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(124,58,237,.25); }
      .badge-soft{ background: rgba(124,58,237,.15); color:#c4b5fd; border:1px solid rgba(124,58,237,.25); }
    </style>
    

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
    </style>
    
</head>
<body>

    <?php $current = basename($_SERVER['PHP_SELF']); ?>
    <nav class="navbar navbar-expand-lg fixed-top">
      <div class="container py-4">
        <a class="navbar-brand fw-bold" href="../index.php">
          <i class="bi bi-cup-straw"></i> <span class="brand-grad">Tienda de Dulces</span>
        </a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav ms-auto gap-2">
            <li class="nav-item"><a class="nav-link <?php echo $current=='lista_dulces.php'?'active':''; ?>" href="lista_dulces.php"><i class="bi bi-list-ul"></i> Lista</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $current=='agregar_dulce.php'?'active':''; ?>" href="agregar_dulce.php"><i class="bi bi-plus-circle"></i> Agregar</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $current=='login.php'?'active':''; ?>" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Acceder</a></li>
            <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Salir</a></li>
          </ul>
        </div>
      </div>
    </nav>
    <div style="height:80px"></div>
    


    
<main class="hero-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <div class="welcome-card p-5 text-center">
              <div class="mb-4">
                <i class="bi bi-cup-straw display-1" style="color:var(--brand);"></i>
              </div>
              <h1 class="display-4 fw-bold brand-grad mb-3">¡Bienvenido a la Tienda de Dulces!</h1>
              <p class="lead mb-4 text-light">Descubre nuestra increíble colección de dulces y golosinas.<br>Inicia sesión para gestionar tu catálogo o regístrate para comenzar.</p>
              <div class="d-grid gap-3 d-md-flex justify-content-md-center">
                <a href="login.php" class="btn btn-brand btn-lg px-4">
                  <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                </a>
                <a href="registrar_usuario.php" class="btn btn-outline-light btn-lg px-4">
                  <i class="bi bi-person-plus me-2"></i>Registrarse
                </a>
              </div>
              <div class="mt-4 pt-3 border-top border-opacity-25">
                <small class="text-light">
                  <i class="bi bi-shield-check me-1"></i>
                  Sistema seguro para la gestión de tu inventario de dulces
                </small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <footer class="mt-5 py-4 border-top border-opacity-25">
      <div class="container text-center small">
        <div>© <?php echo date('Y'); ?> Tienda de Dulces — Interfaz modernizada. <span class="text-light">Manteniendo lógica original.</span></div>
      </div>
    </footer>
    
</body>
</html>
