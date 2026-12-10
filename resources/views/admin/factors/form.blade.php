@extends('layouts.app')
@section('title', 'Form Faktor Emisi')
@section('content')
<h4 class="mb-3">{{ $factor->exists ? 'Edit' : 'Tambah' }} Faktor Emisi</h4>
<form method="POST" class="card card-body col-md-6"
      action="{{ $factor->exists ? route('admin.factors.update', $factor) : route('admin.factors.store') }}">
  @csrf
  @if($factor->exists) @method('PUT') @endif

  <label class="form-label">Nama</label>
  <input name="name" value="{{ old('name', $factor->name) }}"
         class="form-control @error('name') is-invalid @enderror">
  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Kategori</label>
  <select name="category" class="form-select @error('category') is-invalid @enderror">
    <option value="transport" @selected(old('category', $factor->category) == 'transport')>Transportasi</option>
    <option value="electricity" @selected(old('category', $factor->category) == 'electricity')>Listrik</option>
  </select>
  @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Satuan (km / kWh)</label>
  <input name="unit" value="{{ old('unit', $factor->unit) }}"
         class="form-control @error('unit') is-invalid @enderror">
  @error('unit')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Faktor emisi (kg CO2e per satuan)</label>
  <input type="number" step="0.0001" name="factor" value="{{ old('factor', $factor->factor) }}"
         class="form-control mb-3 @error('factor') is-invalid @enderror">
  @error('factor')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.factors.index') }}" class="btn btn-link">Batal</a>
  </div>
</form>
@endsection