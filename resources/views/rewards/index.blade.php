@extends('layouts.app')
@section('title', 'Reward')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tukar Reward</h4>
  <span class="badge bg-success fs-6">{{ auth()->user()->green_points }} poin</span>
</div>

<div class="row g-3">
  @forelse($rewards as $r)
    <div class="col-md-4">
      <div class="card h-100">
        <div class="card-body">
          <h5>{{ $r->name }}</h5>
          <p class="small text-muted">{{ $r->description }}</p>
          <p class="mb-2">💰 {{ $r->points_cost }} poin · Stok {{ $r->stock }}</p>
          <form method="POST" action="{{ route('rewards.redeem', $r) }}"
                onsubmit="return confirm('Tukar reward ini?')">
            @csrf
            <button class="btn btn-success btn-sm" @disabled($r->stock < 1)>Tukar</button>
          </form>
        </div>
      </div>
    </div>
  @empty
    <p class="text-muted">Belum ada reward.</p>
  @endforelse
</div>

<h5 class="mt-4">Riwayat Penukaran</h5>
<ul class="list-group">
  @forelse($history as $h)
    <li class="list-group-item">
      {{ $h->created_at->format('d/m/Y H:i') }} — {{ $h->reward->name }} (−{{ $h->points_spent }} poin)
    </li>
  @empty
    <li class="list-group-item text-muted">Belum ada penukaran.</li>
  @endforelse
</ul>
@endsection