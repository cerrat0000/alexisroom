<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Admin | RoomHub')</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/v/bs5/dt-2.1.8/r-3.0.3/datatables.min.css" rel="stylesheet"/>

<style>
  /* ===== RoomHub Aurora + Glass ===== */
  :root{
    --glass-bg: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.03));
    --glass-border: rgba(255,255,255,.16);
  }
  body.rh-aurora{
    background:
      radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,.22), transparent 60%),
      radial-gradient(900px 500px at 85% 15%, rgba(16,185,129,.22), transparent 55%),
      radial-gradient(1000px 500px at 30% 85%, rgba(236,72,153,.22), transparent 60%),
      #0b0b0f;
    color:#fff;
    min-height:100vh;
  }
  .glass-nav{
    background: var(--glass-bg) !important;
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--glass-border);
  }
  .glass-nav .navbar-brand{
    font-weight:700; color:#fff;
    text-shadow:0 0 10px rgba(99,102,241,.5);
  }
  .glass-panel{
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    backdrop-filter: blur(12px);
    border-radius: 1rem;
    box-shadow: 0 10px 30px rgba(0,0,0,.35);
  }
  .glass-alert{
    background: rgba(16,185,129,.15);
    border: 1px solid rgba(16,185,129,.35);
    color:#d1fae5;
  }
  table.dataTable thead th{
    color:#e5e7eb;
    border-bottom-color: rgba(255,255,255,.15) !important;
    background: rgba(255,255,255,.05);
  }
  table.dataTable tbody tr:hover{
    background: rgba(255,255,255,.04) !important;
  }
  .required:after{content:" *";color:#dc3545}
  .thumb{width:70px;height:50px;object-fit:cover;border-radius:.25rem}

  /* Botón volver (neón glass) */
  .btn-glass {
    background: linear-gradient(135deg,#6366f1,#8b5cf6);
    color: #fff;
    border: 1px solid rgba(255,255,255,.2);
    padding: .6rem 1.4rem;
    border-radius: .75rem;
    font-weight: 500;
    box-shadow: 0 0 10px rgba(99,102,241,.4);
    transition: all .25s ease-in-out;
  }
  .btn-glass:hover {
    background: linear-gradient(135deg,#7c3aed,#4f46e5);
    box-shadow: 0 0 16px rgba(99,102,241,.7);
    transform: translateY(-1px);
    color:#fff;
  }
</style>

@stack('css')
</head>
<body class="rh-aurora">

  <nav class="navbar navbar-dark glass-nav sticky-top">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand" href="{{ route('admin.index') }}">
        RoomHub Admin
      </a>

      <!-- Botón volver al Dashboard -->
      <a href="{{ route('dashboard') }}" class="btn-glass">
        ← Volver al Dashboard
      </a>
    </div>
  </nav>

  <main class="container py-4">
    @if(session('ok'))
      <div class="alert glass-alert mb-3">{{ session('ok') }}</div>
    @endif

    <div class="glass-panel p-3 p-md-4">
      @yield('content')
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/v/bs5/dt-2.1.8/r-3.0.3/datatables.min.js"></script>
  @stack('js')
</body>
</html>
