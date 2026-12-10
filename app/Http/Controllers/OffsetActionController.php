<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientPointsException;
use App\Exceptions\InvalidEmissionInputException;
use App\Models\OffsetAction;
use App\Services\OffsetService;
use Illuminate\Http\Request;

class OffsetActionController extends Controller
{
    public function __construct(private OffsetService $service)
    {
    }

    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $offsets = $user->offsetActions()
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->search, fn ($q, $s) => $q->where('notes', 'like', "%{$s}%"))
            ->latest('action_date')
            ->paginate(10)
            ->withQueryString();

        return view('offsets.index', compact('offsets'));
    }

    public function create()
    {
        return view('offsets.form', ['offset' => new OffsetAction()]);
    }

    public function store(Request $request)
    {
        $d = $this->validated($request);

        try {
            $this->service->record(
                auth()->user(), $d['type'], (float) $d['quantity'], $d['action_date'], $d['notes'] ?? null
            );
        } catch (InvalidEmissionInputException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('offsets.index')
            ->with('success', 'Aksi offset dicatat, poin hijau ditambahkan!');
    }

    public function edit(OffsetAction $offset)
    {
        $this->authorizeOwner($offset);

        return view('offsets.form', compact('offset'));
    }

    public function update(Request $request, OffsetAction $offset)
    {
        $this->authorizeOwner($offset);
        $d = $this->validated($request);

        try {
            $this->service->update(
                $offset, $d['type'], (float) $d['quantity'], $d['action_date'], $d['notes'] ?? null
            );
        } catch (InvalidEmissionInputException | InsufficientPointsException $e) {
            return back()->withInput()->withErrors(['quantity' => $e->getMessage()]);
        }

        return redirect()->route('offsets.index')->with('success', 'Aksi offset diperbarui.');
    }

    public function destroy(OffsetAction $offset)
    {
        $this->authorizeOwner($offset);

        try {
            $this->service->delete($offset);
        } catch (InsufficientPointsException $e) {
            return back()->with('error', 'Tidak bisa dihapus: poin dari aksi ini sudah ditukar. ' . $e->getMessage());
        }

        return back()->with('success', 'Aksi offset dihapus.');
    }

    private function authorizeOwner(OffsetAction $offset): void
    {
        abort_unless($offset->user_id === auth()->id(), 403);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => 'required|in:recycling,tree_planting',
            'quantity' => 'required|numeric|gt:0|max:10000',
            'action_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:255',
        ]);
    }
}