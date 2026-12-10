@extends('layouts.app')
@section('title', 'Kelola Reward')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Kelola Reward</h4>
  <a href="{{ route('admin.rewards.create') }}" class="btn btn-success">+ Tambah</a>
</div>

<form class="row g-2 mb-3">
  <div class="col-12 col-md-4">
    <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama reward">
  </div>
  <div class="col-6 col-md-3">
    <button class="btn btn-outline-success">Cari</button>
    <a href="{{ route('admin.rewards.index') }}" class="btn btn-link">Reset</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped bg-white align-middle">
    <thead><tr><th>Nama</th><th>Poin</th><th>Stok</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($rewards as $r)
      <tr>
        <td>{{ $r->name }}</td>
        <td>{{ $r->points_cost }}</td>
        <td>{{ $r->stock }}</td>
        <td>
          <span class="badge bg-{{ $r->is_active ? 'success' : 'secondary' }}">
            {{ $r->is_active ? 'Aktif' : 'Nonaktif' }}
          </span>
        </td>
        <td class="text-nowrap">
          <a href="{{ route('admin.rewards.edit', $r) }}" class="btn btn-sm btn-warning">Edit</a>
          <form class="d-inline" method="POST" action="{{ route('admin.rewards.destroy', $r) }}"
                onsubmit="return confirm('Hapus reward ini?')">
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
{{ $rewards->links() }}
@endsection