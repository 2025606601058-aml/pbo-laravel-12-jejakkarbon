@extends('layouts.app')
@section('title', 'Form Aktivitas')
@section('content')
<h4 class="mb-3">{{ $activity->exists ? 'Edit' : 'Tambah' }} Aktivitas</h4>
<form method="POST" class="card card-body col-md-6"
      action="{{ $activity->exists ? route('activities.update', $activity) : route('activities.store') }}">
  @csrf
  @if($activity->exists) @method('PUT') @endif

  <label class="form-label">Sumber Emisi</label>
  <select name="emission_factor_id" id="factor" class="form-select mb-3">
    @foreach($factors as $f)
      <option value="{{ $f->id }}" data-cat="{{ $f->category }}"
        @selected(old('emission_factor_id', $activity->emission_factor_id) == $f->id)>
        {{ $f->name }} ({{ $f->unit }})
      </option>
    @endforeach
  </select>

  <label class="form-label">Jumlah</label>
  <input type="number" step="0.01" name="quantity" value="{{ old('quantity', $activity->quantity) }}"
         class="form-control @error('quantity') is-invalid @enderror">
  @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <div id="f-transport" class="mt-3">
    <label class="form-label">Penumpang</label>
    <input type="number" name="passengers" value="{{ old('passengers', $activity->options['passengers'] ?? 1) }}"
           class="form-control @error('passengers') is-invalid @enderror">
    @error('passengers')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <div id="f-electricity" class="mt-3">
    <label class="form-label">% Energi terbarukan</label>
    <input type="number" step="0.1" name="renewable_percent"
           value="{{ old('renewable_percent', $activity->options['renewable_percent'] ?? 0) }}"
           class="form-control @error('renewable_percent') is-invalid @enderror">
    @error('renewable_percent')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>

  <label class="form-label mt-3">Tanggal</label>
  <input type="date" name="activity_date"
         value="{{ old('activity_date', optional($activity->activity_date)->format('Y-m-d')) }}"
         class="form-control @error('activity_date') is-invalid @enderror">
  @error('activity_date')<div class="invalid-feedback">{{ $message }}</div>@enderror

  <label class="form-label mt-3">Catatan</label>
  <input name="notes" value="{{ old('notes', $activity->notes) }}" class="form-control mb-3">

  <div>
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('activities.index') }}" class="btn btn-link">Batal</a>
  </div>
</form>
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