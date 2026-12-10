@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
    $colors = ['aman' => 'success', 'waspada' => 'warning', 'melebihi' => 'danger'];
    $color = $colors[$s['budgetStatus']] ?? 'success';
    $barWidth = min(100, $s['budgetPct']);
@endphp
<h4>Halo, {{ $user->name }} 👋</h4>
<div class="row g-3 my-2">
  <div class="col-6 col-md-3"><div class="card p-3"><small>Emisi bulan ini</small><h4>{{ number_format($s['total'], 2, ',', '.') }} kg</h4></div></div>
  <div class="col-6 col-md-3"><div class="card p-3"><small>Offset bulan ini</small><h4>{{ number_format($s['offset'], 2, ',', '.') }} kg</h4></div></div>
  <div class="col-6 col-md-3"><div class="card p-3"><small>Poin Hijau</small><h4>{{ $user->green_points }}</h4></div></div>
  <div class="col-6 col-md-3"><div class="card p-3"><small>Green Level</small><h4>{{ $s['level'] }}</h4>
    @if($s['nextLevel'])<small class="text-muted">Level berikutnya di {{ $s['nextLevel'] }} poin</small>@endif
  </div></div>
</div>
<div class="card p-3 mt-3">
  <h6>Carbon Budget Bulanan — <span class="badge bg-{{ $color }}">{{ strtoupper($s['budgetStatus']) }}</span></h6>
  <div class="progress" style="height:24px">
    <div class="progress-bar bg-{{ $color }}" style="width: {{ $barWidth }}%">{{ $s['budgetPct'] }}%</div>
  </div>
  <small class="mt-2">Batas {{ $s['budgetLimit'] }} kg · sisa {{ number_format($s['budgetRemaining'], 2, ',', '.') }} kg</small>
</div>
<div class="alert alert-info mt-3">
  🌳 Emisi bersih bulan ini {{ number_format($s['net'], 2, ',', '.') }} kg. Setara kebutuhan <strong>{{ $s['trees'] }} pohon</strong> selama setahun untuk menetralkannya.
</div>
@endsection