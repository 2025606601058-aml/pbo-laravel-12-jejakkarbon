@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Laporan Bulanan {{ $s['month'] }}</h4>
  <button onclick="window.print()" class="btn btn-outline-secondary d-print-none">🖨 Cetak</button>
</div>
<form class="mb-3 d-print-none">
  <input type="month" name="month" value="{{ $s['month'] }}" class="form-control d-inline w-auto">
  <button class="btn btn-success">Tampilkan</button>
</form>
<table class="table bg-white w-auto">
  <tr><th>Total emisi</th><td>{{ number_format($s['total'], 2, ',', '.') }} kg CO2e</td></tr>
  @foreach($s['byCategory'] as $cat => $v)
    <tr><td class="ps-4">↳ {{ $cat == 'transport' ? 'Transportasi' : 'Listrik' }}</td><td>{{ number_format($v, 2, ',', '.') }} kg</td></tr>
  @endforeach
  <tr><th>Total offset</th><td>{{ number_format($s['offset'], 2, ',', '.') }} kg</td></tr>
  <tr><th>Emisi bersih</th><td>{{ number_format($s['net'], 2, ',', '.') }} kg</td></tr>
  <tr><th>Setara pohon</th><td>{{ $s['trees'] }} pohon</td></tr>
  <tr><th>Status budget</th><td>{{ strtoupper($s['budgetStatus']) }} ({{ $s['budgetPct'] }}%)</td></tr>
  <tr><th>Poin hijau</th><td>{{ $user->green_points }} ({{ $s['level'] }})</td></tr>
</table>
@endsection