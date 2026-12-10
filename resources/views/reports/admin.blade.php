@extends('layouts.app')
@section('title', 'Laporan Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Rekap Seluruh User {{ $s['month'] }}</h4>
  <button onclick="window.print()" class="btn btn-outline-secondary d-print-none">🖨 Cetak</button>
</div>
<form class="mb-3 d-print-none">
  <input type="month" name="month" value="{{ $s['month'] }}" class="form-control d-inline w-auto">
  <button class="btn btn-success">Tampilkan</button>
</form>
<div class="table-responsive">
<table class="table table-striped bg-white">
  <thead><tr><th>User</th><th>Emisi (kg)</th><th>Offset (kg)</th><th>Poin</th></tr></thead>
  <tbody>
  @foreach($s['perUser'] as $u)
    <tr>
      <td>{{ $u['name'] }}</td>
      <td>{{ number_format($u['emission'], 2, ',', '.') }}</td>
      <td>{{ number_format($u['offset'], 2, ',', '.') }}</td>
      <td>{{ $u['points'] }}</td>
    </tr>
  @endforeach
  </tbody>
  <tfoot>
    <tr class="fw-bold">
      <td>Total</td>
      <td>{{ number_format($s['totalEmission'], 2, ',', '.') }}</td>
      <td>{{ number_format($s['totalOffset'], 2, ',', '.') }}</td>
      <td></td>
    </tr>
  </tfoot>
</table>
</div>
@endsection