@extends('layouts.app')
@section('title', 'Aktivitas Emisi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Aktivitas Emisi</h4>
  <a href="{{ route('activities.create') }}" class="btn btn-success">+ Tambah</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-12 col-md-3">
    <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari sumber / catatan">
  </div>
  <div class="col-6 col-md-2">
    <select name="category" class="form-select">
      <option value="">Semua kategori</option>
      <option value="transport" @selected(request('category') == 'transport')>Transportasi</option>
      <option value="electricity" @selected(request('category') == 'electricity')>Listrik</option>
    </select>
  </div>
  <div class="col-6 col-md-2"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
  <div class="col-6 col-md-2"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
  <div class="col-6 col-md-3">
    <button class="btn btn-outline-success">Filter</button>
    <a href="{{ route('activities.index') }}" class="btn btn-link">Reset</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped bg-white align-middle">
    <thead>
      <tr><th>Tanggal</th><th>Sumber</th><th>Jumlah</th><th>Emisi (kg)</th><th>Catatan</th><th></th></tr>
    </thead>
    <tbody>
    @forelse($activities as $a)
      <tr>
        <td>{{ $a->activity_date->format('d/m/Y') }}</td>
        <td>{{ $a->factor->name }}</td>
        <td>{{ $a->quantity }} {{ $a->factor->unit }}</td>
        <td>{{ number_format($a->emission_kg, 2, ',', '.') }}</td>
        <td>{{ $a->notes }}</td>
        <td class="text-nowrap">
          <a href="{{ route('activities.edit', $a) }}" class="btn btn-sm btn-warning">Edit</a>
          <form class="d-inline" method="POST" action="{{ route('activities.destroy', $a) }}"
                onsubmit="return confirm('Hapus aktivitas ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>
{{ $activities->links() }}
@endsection