@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<h4>Dashboard Admin</h4>
<div class="row g-3 my-2">
  @foreach([
    ['User', $s['users']],
    ['Aktivitas', $s['activities']],
    ['Aksi Offset', $s['offsets']],
    ['Penukaran', $s['redemptions']],
    ['Total Emisi (bulan ini)', number_format($s['totalEmission'], 2, ',', '.') . ' kg'],
    ['Total Offset (bulan ini)', number_format($s['totalOffset'], 2, ',', '.') . ' kg'],
  ] as [$label, $value])
  <div class="col-6 col-md-4"><div class="card p-3"><small>{{ $label }}</small><h4>{{ $value }}</h4></div></div>
  @endforeach
</div>
@endsection