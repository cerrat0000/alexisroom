@extends('layouts.admin')
@section('title', $apartment->exists ? 'Editar departamento' : 'Nuevo departamento')

@section('content')
<div class="row justify-content-center"><div class="col-12 col-lg-10"><div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ $apartment->exists ? route('admin.apartments.update',$apartment) : route('admin.apartments.store') }}" enctype="multipart/form-data" novalidate>
  @csrf @if($apartment->exists) @method('PUT') @endif
  <div class="row g-3">
    <div class="col-12 col-md-8">
      <label class="form-label required">Título</label>
      <input name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title',$apartment->title) }}" required minlength="5" maxlength="120">
      @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
      <label class="form-label required">Dueño</label>
      <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
        <option value="">-- Selecciona --</option>
        @foreach($owners as $o)
          <option value="{{ $o->id }}" @selected(old('owner_id',$apartment->owner_id)==$o->id)>{{ $o->name }}</option>
        @endforeach
      </select>
      @error('owner_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
      <label class="form-label required">Renta mensual (MXN)</label>
      <input type="number" step="0.01" min="1000" max="200000" name="monthly_rent" class="form-control @error('monthly_rent') is-invalid @enderror" value="{{ old('monthly_rent',$apartment->monthly_rent) }}" required>
      @error('monthly_rent')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-8">
      <label class="form-label required">Dirección</label>
      <input name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address',$apartment->address) }}" required maxlength="200">
      @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-3">
      <label class="form-label">Latitud</label>
      <input type="number" step="0.0000001" min="-90" max="90" name="lat" class="form-control @error('lat') is-invalid @enderror" value="{{ old('lat',$apartment->lat) }}">
      @error('lat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-6 col-md-3">
      <label class="form-label">Longitud</label>
      <input type="number" step="0.0000001" min="-180" max="180" name="lng" class="form-control @error('lng') is-invalid @enderror" value="{{ old('lng',$apartment->lng) }}">
      @error('lng')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
      <label class="form-label required">Disponible desde</label>
      <input type="date" name="available_from" class="form-control @error('available_from') is-invalid @enderror" value="{{ old('available_from', optional($apartment->available_from)->format('Y-m-d')) }}" required>
      @error('available_from')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
      <label class="form-label required d-block">¿Amueblado?</label>
      <div class="form-check form-check-inline">
        <input class="form-check-input @error('is_furnished') is-invalid @enderror" type="radio" name="is_furnished" id="f1" value="1" @checked(old('is_furnished',$apartment->is_furnished ? '1' : '')==='1') required>
        <label class="form-check-label" for="f1">Sí</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input @error('is_furnished') is-invalid @enderror" type="radio" name="is_furnished" id="f0" value="0" @checked(old('is_furnished',$apartment->is_furnished===false ? '0' : '')==='0') required>
        <label class="form-check-label" for="f0">No</label>
      </div>
      @error('is_furnished')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-12 col-md-4">
      <label class="form-label required">Estado</label>
      <select name="status" class="form-select @error('status') is-invalid @enderror" required>
        @php $st = old('status',$apartment->status ?? 'activo'); @endphp
        <option value="activo" @selected($st=='activo')>Activo</option>
        <option value="inactivo" @selected($st=='inactivo')>Inactivo</option>
      </select>
      @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
      <label class="form-label required">Descripción</label>
      <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required minlength="20" maxlength="3000">{{ old('description',$apartment->description) }}</textarea>
      @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
      <label class="form-label {{ $apartment->exists ? '' : 'required' }}">Fotos (1–6, jpg/png/webp, máx 4MB c/u)</label>
      <input type="file" name="photos[]" class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp" multiple {{ $apartment->exists ? '' : 'required' }}>
      @error('photos')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      @error('photos.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      @if($apartment->exists && !empty($apartment->photos))
        <div class="mt-2 d-flex flex-wrap gap-2">
          @foreach($apartment->photos as $p) <img src="{{ asset('storage/'.$p) }}" class="thumb"> @endforeach
        </div>
      @endif
    </div>
    <div class="col-12 d-grid d-md-flex gap-2">
      <a href="{{ route('admin.apartments.index') }}" class="btn btn-outline-secondary">Cancelar</a>
      <button class="btn btn-primary">{{ $apartment->exists ? 'Guardar cambios' : 'Crear departamento' }}</button>
    </div>
  </div>
</form>
</div></div></div></div>
@endsection
