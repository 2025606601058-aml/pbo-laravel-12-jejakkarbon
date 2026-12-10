@extends('layouts.app')
@section('title', 'Form Reward')
@section('content')
<h4 class="mb-3">{{ $reward->exists ? 'Edit' : 'Tambah' }} Reward</h4>
<form method="POST" class="card card-body col-md-6"
      action="{{ $reward->exists ? route('admin.rewards.update', $reward) : route('admin.rewards.store') }}">
  @csrf
  @if($reward->exists) @method('PUT') @endif

  <label class="form-label">Nama</label>
  <input name="name" value="{{ old('name', $reward->name) }}"
         class="form-control @error('name') is-invalid @enderror">
  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Deskripsi</label>
  <textarea name="description" rows="2"
            class="form-control @error('description') is-invalid @enderror">{{ old('description', $reward->description) }}</textarea>
  @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Harga (poin)</label>
  <input type="number" name="points_cost" value="{{ old('points_cost', $reward->points_cost) }}"
         class="form-control @error('points_cost') is-invalid @enderror">
  @error('points_cost')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Stok</label>
  <input type="number" name="stock" value="{{ old('stock', $reward->stock) }}"
         class="form-control @error('stock') is-invalid @enderror">
  @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <div class="form-check mt-3 mb-3">
    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
           @checked(old('is_active', $reward->is_active))>
    <label for="is_active" class="form-check-label">Aktif</label>
  </div>

  <div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('admin.rewards.index') }}" class="btn btn-link">Batal</a>
  </div>
</form>
@endsection