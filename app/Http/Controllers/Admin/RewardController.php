<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index(Request $request)
    {
        $rewards = Reward::query()
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('admin.rewards.index', compact('rewards'));
    }

    public function create()
    {
        return view('admin.rewards.form', ['reward' => new Reward(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        Reward::create($this->validated($request));

        return redirect()->route('admin.rewards.index')->with('success', 'Reward ditambahkan.');
    }

    public function edit(Reward $reward)
    {
        return view('admin.rewards.form', compact('reward'));
    }

    public function update(Request $request, Reward $reward)
    {
        $reward->update($this->validated($request));

        return redirect()->route('admin.rewards.index')->with('success', 'Reward diperbarui.');
    }

    public function destroy(Reward $reward)
    {
        if ($reward->redemptions()->exists()) {
            $reward->update(['is_active' => false]);

            return back()->with('success', 'Reward sudah pernah ditukar, jadi dinonaktifkan (bukan dihapus).');
        }

        $reward->delete();

        return back()->with('success', 'Reward dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'points_cost' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}