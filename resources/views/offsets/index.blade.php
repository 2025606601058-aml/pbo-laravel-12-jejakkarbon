@extends('layouts.app')
@section('title', 'Aksi Offset')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Aksi Offset (Daur Ulang & Tanam Pohon)</h4>
  <a href="{{ route('offsets.create') }}" class="btn btn-success">+ Tambah</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-12 col-md-4">
    <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari catatan">
  </div>
  <div class="col-6 col-md-3">
    <select name="type" class="form-select">
      <option value="">Semua tipe</option>
      <option value="recycling" @selected(request('type') == 'recycling')>Daur Ulang</option>
      <option value="tree_planting" @selected(request('type') == 'tree_planting')>Tanam Pohon</option>
    </select>
  </div>
  <div class="col-6 col-md-3">
    <button class="btn btn-outline-success">Filter</button>
    <a href="{{ route('offsets.index') }}" class="btn btn-link">Reset</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped bg-white align-middle">
    <thead>
      <tr><th>Tanggal</th><th>Tipe</th><th>Jumlah</th><th>Offset (kg)</th><th>Poin</th><th>Catatan</th><th></th></tr>
    </thead>
    <tbody>
    @forelse($offsets as $o)
      <tr>
        <td>{{ $o->action_date->format('d/m/Y') }}</td>
        <td>{{ $o->type == 'recycling' ? 'Daur Ulang' : 'Tanam Pohon' }}</td>
        <td>{{ $o->quantity }} {{ $o->type == 'recycling' ? 'kg' : 'pohon' }}</td>
        <td>{{ number_format($o->offset_kg, 2, ',', '.') }}</td>
        <td><span class="badge bg-success">+{{ $o->points_earned }}</span></td>
        <td>{{ $o->notes }}</td>
        <td class="text-nowrap">
          <a href="{{ route('offsets.edit', $o) }}" class="btn btn-sm btn-warning">Edit</a>
          <form class="d-inline" method="POST" action="{{ route('offsets.destroy', $o) }}"
                onsubmit="return confirm('Hapus aksi ini? Poinnya akan ditarik kembali.')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $offsets->links() }}
@endsection