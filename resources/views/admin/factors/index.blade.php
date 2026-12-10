@extends('layouts.app')
@section('title', 'Faktor Emisi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Faktor Emisi</h4>
  <a href="{{ route('admin.factors.create') }}" class="btn btn-success">+ Tambah</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-12 col-md-4">
    <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama">
  </div>
  <div class="col-6 col-md-3">
    <select name="category" class="form-select">
      <option value="">Semua kategori</option>
      <option value="transport" @selected(request('category') == 'transport')>Transportasi</option>
      <option value="electricity" @selected(request('category') == 'electricity')>Listrik</option>
    </select>
  </div>
  <div class="col-6 col-md-3">
    <button class="btn btn-outline-success">Filter</button>
    <a href="{{ route('admin.factors.index') }}" class="btn btn-link">Reset</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped bg-white align-middle">
    <thead><tr><th>Nama</th><th>Kategori</th><th>Satuan</th><th>Faktor (kg CO2e/satuan)</th><th></th></tr></thead>
    <tbody>
    @forelse($factors as $f)
      <tr>
        <td>{{ $f->name }}</td>
        <td>{{ $f->category == 'transport' ? 'Transportasi' : 'Listrik' }}</td>
        <td>{{ $f->unit }}</td>
        <td>{{ $f->factor }}</td>
        <td class="text-nowrap">
          <a href="{{ route('admin.factors.edit', $f) }}" class="btn btn-sm btn-warning">Edit</a>
          <form class="d-inline" method="POST" action="{{ route('admin.factors.destroy', $f) }}"
                onsubmit="return confirm('Hapus faktor ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $factors->links() }}
@endsection