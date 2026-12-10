<?php

namespace App\Http\Controllers;

use App\Domain\CarbonConverter;
use App\Exceptions\InvalidEmissionInputException;
use App\Models\EmissionFactor;
use App\Services\CarbonCalculatorService;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index()
    {
        return view('calculator', [
            'factors' => EmissionFactor::orderBy('category')->orderBy('name')->get(),
        ]);
    }

    public function calculate(Request $request, CarbonCalculatorService $service)
    {
        $data = $request->validate([
            'emission_factor_id' => 'required|exists:emission_factors,id',
            'quantity' => 'required|numeric|gt:0|max:100000',
            'passengers' => 'nullable|integer|min:1|max:60',
            'renewable_percent' => 'nullable|numeric|between:0,100',
        ]);

        try {
            $factor = EmissionFactor::findOrFail($data['emission_factor_id']);
            $source = $service->calculate($factor, (float) $data['quantity'], $data);
            $kg = $source->calculate();
        } catch (InvalidEmissionInputException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return back()->withInput()->with('result', [
            'text' => $source->describe(),
            'kg' => $kg,
            'trees' => CarbonConverter::treesNeeded($kg),
        ]);
    }
}