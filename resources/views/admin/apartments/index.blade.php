@extends('layouts.admin')
@section('title','Departamentos')

@section('content')
<div class="d-flex flex-column flex-md-row gap-2 align-items-md-end mb-3">
  <a href="{{ route('admin.apartments.create') }}" class="btn btn-primary">+ Nuevo departamento</a>
  <a href="{{ route('admin.index') }}" class="btn btn-primary">Regresar</a>
  <form method="GET" class="row g-2 ms-md-auto">
    <div class="col-12 col-md"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar título o dirección"></div>
    <div class="col-6 col-md">
      <select name="owner_id" class="form-select">
        <option value="">-- Dueño --</option>
        @foreach($owners as $o)
          <option value="{{ $o->id }}" @selected(request('owner_id')==$o->id)>{{ $o->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-6 col-md">
      <select name="status" class="form-select">
        <option value="">-- Estado --</option>
        <option value="activo" @selected(request('status')=='activo')>Activo</option>
        <option value="inactivo" @selected(request('status')=='inactivo')>Inactivo</option>
      </select>
    </div>
    <div class="col-12 col-md-auto"><button class="btn btn-outline-secondary w-100">Filtrar</button></div>
  </form>
</div>

<div class="table-responsive">
  <table id="dt-apart" class="table table-striped table-hover align-middle w-100">
    <thead><tr>
      <th>#</th><th>Fotos</th><th>Título / Dirección</th><th>Dueño</th><th>Renta</th><th>Disponible</th><th>Amueblado</th><th>Estado</th><th>Acciones</th>
    </tr></thead>
    <tbody>
      @foreach($apartments as $a)
      <tr>
        <td>{{ $a->id }}</td>
        <td class="text-nowrap">
          @foreach(collect($a->photos)->take(2) as $p)
            <img class="thumb me-1" src="{{ asset('storage/'.$p) }}">
          @endforeach
        </td>
        <td><div class="fw-semibold">{{ $a->title }}</div><div class="text-muted small">{{ $a->address }}</div></td>
        <td>{{ $a->owner->name }}</td>
        <td>${{ number_format($a->monthly_rent,2) }}</td>
        <td>{{ $a->available_from->format('Y-m-d') }}</td>
        <td><span class="badge bg-{{ $a->is_furnished?'success':'secondary' }}">{{ $a->is_furnished?'Sí':'No' }}</span></td>
        <td><span class="badge bg-{{ $a->status=='activo'?'primary':'warning' }}">{{ ucfirst($a->status) }}</span></td>
        <td class="text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.apartments.edit',$a) }}">Editar</a>
          <form action="{{ route('admin.apartments.destroy',$a) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar #{{ $a->id }}?')">
            @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Borrar</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection

@push('js')
<script>
new DataTable('#dt-apart',{responsive:true,pageLength:10,order:[[0,'desc']],
 language:{url:'https://cdn.datatables.net/plug-ins/2.1.8/i18n/es-MX.json'}});
</script>
@endpush
