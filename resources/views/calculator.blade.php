@extends('layouts.app')
@section('title', 'Kalkulator Karbon')
@section('content')
<h4 class="mb-3">Kalkulator Jejak Karbon</h4>
<div class="row g-3">
  <div class="col-md-6">
    <form method="POST" action="{{ route('calculator.calculate') }}" class="card card-body">
      @csrf
      <label class="form-label">Sumber Emisi</label>
      <select name="emission_factor_id" id="factor" class="form-select mb-3">
        @foreach($factors as $f)
          <option value="{{ $f->id }}" data-cat="{{ $f->category }}"
            @selected(old('emission_factor_id') == $f->id)>
            {{ $f->name }} ({{ $f->factor }} kg/{{ $f->unit }})
          </option>
        @endforeach
      </select>

      <label class="form-label">Jumlah (km / kWh)</label>
      <input type="number" step="0.01" name="quantity" value="{{ old('quantity') }}"
             class="form-control @error('quantity') is-invalid @enderror">
      @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror

      <div id="f-transport" class="mt-3">
        <label class="form-label">Jumlah penumpang (carpool)</label>
        <input type="number" name="passengers" value="{{ old('passengers', 1) }}"
               class="form-control @error('passengers') is-invalid @enderror">
        @error('passengers')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div id="f-electricity" class="mt-3">
        <label class="form-label">% Energi terbarukan</label>
        <input type="number" step="0.1" name="renewable_percent" value="{{ old('renewable_percent', 0) }}"
               class="form-control @error('renewable_percent') is-invalid @enderror">
        @error('renewable_percent')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <button class="btn btn-success mt-3">Hitung</button>
    </form>
  </div>

  <div class="col-md-6">
    @if(session('result'))
      <div class="card card-body border-success">
        <h5>Hasil Perhitungan</h5>
        <p>{{ session('result')['text'] }}</p>
        <p class="mb-0">🌳 Perlu sekitar <strong>{{ session('result')['trees'] }} pohon</strong>
          selama setahun untuk menetralkan emisi ini.</p>
      </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
<script>
  const sel = document.getElementById('factor');
  function toggleFields() {
    const cat = sel.selectedOptions[0].dataset.cat;
    document.getElementById('f-transport').style.display = cat === 'transport' ? 'block' : 'none';
    document.getElementById('f-electricity').style.display = cat === 'electricity' ? 'block' : 'none';
  }
  sel.addEventListener('change', toggleFields);
  toggleFields();
</script>
@endpush