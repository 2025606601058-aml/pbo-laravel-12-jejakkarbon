<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidEmissionInputException;
use App\Models\EmissionActivity;
use App\Models\EmissionFactor;
use App\Services\CarbonCalculatorService;
use Illuminate\Http\Request;

class EmissionActivityController extends Controller
{
    public function __construct(private CarbonCalculatorService $service)
    {
    }

    public function index(Request $request)
{
    /** @var \App\Models\User $user */
    $user = auth()->user();

    $activities = $user->activities()
        ->with('factor')
        ->filter($request->only('search', 'category', 'from', 'to'))
        ->latest('activity_date')
        ->paginate(10)
        ->withQueryString();

    return view('activities.index', compact('activities'));
}

    public function create()
    {
        return view('activities.form', [
            'activity' => new EmissionActivity(),
            'factors' => EmissionFactor::orderBy('category')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        try {
            $factor = EmissionFactor::findOrFail($data['emission_factor_id']);
            $this->service->record(auth()->user(), $factor, $data);
        } catch (InvalidEmissionInputException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('activities.index')->with('success', 'Aktivitas emisi tersimpan.');
    }

    public function edit(EmissionActivity $activity)
    {
        $this->authorizeOwner($activity);

        return view('activities.form', [
            'activity' => $activity,
            'factors' => EmissionFactor::orderBy('category')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, EmissionActivity $activity)
    {
        $this->authorizeOwner($activity);
        $data = $this->validated($request);

        try {
            $factor = EmissionFactor::findOrFail($data['emission_factor_id']);
            $this->service->update($activity, $factor, $data);
        } catch (InvalidEmissionInputException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('activities.index')->with('success', 'Aktivitas diperbarui.');
    }

    public function destroy(EmissionActivity $activity)
    {
        $this->authorizeOwner($activity);
        $activity->delete();

        return back()->with('success', 'Aktivitas dihapus.');
    }

    private function authorizeOwner(EmissionActivity $activity): void
    {
        abort_unless($activity->user_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'emission_factor_id' => 'required|exists:emission_factors,id',
            'quantity' => 'required|numeric|gt:0|max:100000',
            'activity_date' => 'required|date|before_or_equal:today',
            'passengers' => 'nullable|integer|min:1|max:60',
            'renewable_percent' => 'nullable|numeric|between:0,100',
            'notes' => 'nullable|string|max:255',
        ]);
    }
}