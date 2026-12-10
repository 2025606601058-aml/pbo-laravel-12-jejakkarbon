@extends('layouts.app')
@section('title', 'Form Aksi Offset')
@section('content')
<h4 class="mb-3">{{ $offset->exists ? 'Edit' : 'Tambah' }} Aksi Offset</h4>
<form method="POST" class="card card-body col-md-6"
      action="{{ $offset->exists ? route('offsets.update', $offset) : route('offsets.store') }}">
  @csrf
  @if($offset->exists) @method('PUT') @endif

  <label class="form-label">Tipe Aksi</label>
  <select name="type" class="form-select mb-3 @error('type') is-invalid @enderror">
    <option value="recycling" @selected(old('type', $offset->type) == 'recycling')>Daur Ulang Sampah (kg)</option>
    <option value="tree_planting" @selected(old('type', $offset->type) == 'tree_planting')>Menanam Pohon (jumlah pohon)</option>
  </select>
  @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label">Jumlah</label>
  <input type="number" step="0.01" name="quantity" value="{{ old('quantity', $offset->quantity) }}"
         class="form-control @error('quantity') is-invalid @enderror">
  @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Tanggal</label>
  <input type="date" name="action_date"
         value="{{ old('action_date', optional($offset->action_date)->format('Y-m-d')) }}"
         class="form-control @error('action_date') is-invalid @enderror">
  @error('action_date')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Catatan</label>
  <input name="notes" value="{{ old('notes', $offset->notes) }}" class="form-control mb-3">

  <div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('offsets.index') }}" class="btn btn-link">Batal</a>
  </div>
</form>
@endsection