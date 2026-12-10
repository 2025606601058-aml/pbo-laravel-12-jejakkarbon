<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmissionFactor;
use Illuminate\Http\Request;

class EmissionFactorController extends Controller
{
    public function index(Request $request)
    {
        $factors = EmissionFactor::query()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->orderBy('category')->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.factors.index', compact('factors'));
    }

    public function create()
    {
        return view('admin.factors.form', ['factor' => new EmissionFactor()]);
    }

    public function store(Request $request)
    {
        EmissionFactor::create($this->validated($request));

        return redirect()->route('admin.factors.index')->with('success', 'Faktor emisi ditambahkan.');
    }

    public function edit(EmissionFactor $factor)
    {
        return view('admin.factors.form', compact('factor'));
    }

    public function update(Request $request, EmissionFactor $factor)
    {
        $factor->update($this->validated($request));

        return redirect()->route('admin.factors.index')->with('success', 'Faktor emisi diperbarui.');
    }

    public function destroy(EmissionFactor $factor)
    {
        if ($factor->activities()->exists()) {
            return back()->with('error', 'Faktor masih dipakai aktivitas user, tidak dapat dihapus.');
        }

        $factor->delete();

        return back()->with('success', 'Faktor emisi dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|in:transport,electricity',
            'unit' => 'required|string|max:20',
            'factor' => 'required|numeric|min:0|max:9999',
        ]);
    }
}