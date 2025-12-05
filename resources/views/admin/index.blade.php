@extends('layouts.admin')
@section('title','Panel | RoomHub')

@section('content')
<style>
  /* ===== RoomHub Aurora + Glass ===== */
  .rh-aurora {
      background:
        radial-gradient(1200px 600px at 10% 10%, rgba(99,102,241,.22), transparent 60%),
        radial-gradient(900px 500px at 85% 15%, rgba(16,185,129,.22), transparent 55%),
        radial-gradient(1000px 500px at 30% 85%, rgba(236,72,153,.22), transparent 60%),
        #0b0b0f;
  }
  .glass-card{
      background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.025));
      border: 1px solid rgba(255,255,255,.15) !important;
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      color: #fff;
  }
  .glass-header{
      background: rgba(255,255,255,.06);
      border-bottom: 1px solid rgba(255,255,255,.12);
      color: #fff;
  }
  .glass-item{
      background: transparent !important;
      color: rgba(255,255,255,.85) !important;
      border-color: rgba(255,255,255,.08) !important;
  }
  .glass-item:hover{
      background: rgba(255,255,255,.07) !important;
      color: #fff !important;
  }
  .badge-glass{
      background: linear-gradient(135deg,#6366f1,#8b5cf6);
      color:#fff;
      border:1px solid rgba(255,255,255,.15);
  }
  .btn-glass{
      background: linear-gradient(135deg,#6366f1,#8b5cf6);
      color:#fff;
      border:1px solid rgba(255,255,255,.2);
  }
  .btn-glass:hover{ background: linear-gradient(135deg,#7c3aed,#4f46e5); color:#fff; }

  /* KPIs */
  .kpi{
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.12);
      border-radius: .75rem;
      color:#fff;
  }
  .kpi .label{ color:rgba(255,255,255,.8); font-weight:600; }
  .kpi .value{ font-weight:800; letter-spacing:.5px; }

  /* Título con glow */
  .title-glow{
      font-weight: 800;
      letter-spacing:.5px;
      color:#e0e7ff;
      text-shadow:
        0 0 6px rgba(255,255,255,.35),
        0 0 22px rgba(99,102,241,.5);
  }
</style>

<div class="rh-aurora rounded-3 p-3 p-lg-4">
  <div class="row g-4">
    {{-- Presentación --}}
    <div class="col-12 col-lg-8">
      <div class="card glass-card shadow-lg border-0">
        <div class="card-body">
          <h1 class="h2 mb-2 title-glow">Bienvenido a RoomHub Admin</h1>
          <p class="mb-4" style="color:rgba(255,255,255,.75)">
            Gestiona departamentos, dueños y clientes. Usa el menú de la derecha para ir a cada módulo.
          </p>

          {{-- KPIs --}}
          <div class="row text-center g-3">
            <div class="col-4">
              <div class="p-3 kpi">
                <div class="label mb-1">Departamentos</div>
                <div class="display-6 value">{{ $stats['apartments'] ?? 0 }}</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-3 kpi">
                <div class="label mb-1">Dueños</div>
                <div class="display-6 value">{{ $stats['owners'] ?? 0 }}</div>
              </div>
            </div>
            <div class="col-4">
              <div class="p-3 kpi">
                <div class="label mb-1">Clientes</div>
                <div class="display-6 value">{{ $stats['clients'] ?? 0 }}</div>
              </div>
            </div>
          </div>

          <hr class="my-4" style="border-color: rgba(255,255,255,.12)">
          
        </div>
      </div>
    </div>

    {{-- Menú lateral derecho --}}
    <div class="col-12 col-lg-4">
      <div class="card glass-card shadow-lg border-0">
        <div class="card-header glass-header fw-semibold">Módulos</div>
        <div class="list-group list-group-flush">
          <a class="list-group-item list-group-item-action glass-item d-flex justify-content-between align-items-center"
             href="{{ route('admin.apartments.index') }}">
            Departamentos
            <span class="badge badge-glass rounded-pill">{{ $stats['apartments'] ?? 0 }}</span>
          </a>
          <a class="list-group-item list-group-item-action glass-item d-flex justify-content-between align-items-center"
             href="{{ route('admin.owners.index') }}">
            Dueños
            <span class="badge badge-glass rounded-pill">{{ $stats['owners'] ?? 0 }}</span>
          </a>
          <a class="list-group-item list-group-item-action glass-item d-flex justify-content-between align-items-center"
             href="{{ route('admin.clients.index') }}">
            Clientes
            <span class="badge badge-glass rounded-pill">{{ $stats['clients'] ?? 0 }}</span>
          </a>
        </div>
      </div>

      <div class="card glass-card shadow-lg border-0 mt-3">
        <div class="card-header glass-header fw-semibold">Acciones rápidas</div>
        <div class="list-group list-group-flush">
          <a class="list-group-item list-group-item-action glass-item" href="{{ route('admin.apartments.create') }}">+ Nuevo departamento</a>
          <a class="list-group-item list-group-item-action glass-item" href="{{ route('admin.owners.create') }}">+ Nuevo dueño</a>
          <a class="list-group-item list-group-item-action glass-item" href="{{ route('admin.clients.create') }}">+ Nuevo cliente</a>
        </div>
        <div class="card-body">
          <a href="{{ route('admin.apartments.create') }}" class="btn btn-glass w-100">Crear departamento</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
