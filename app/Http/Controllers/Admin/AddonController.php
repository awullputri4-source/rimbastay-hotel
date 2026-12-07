<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddonController extends Controller
{
    public function index(): View
    {
        $addons = Addon::withCount('bookingAddons')->latest()->get();

        return view('admin.addons.index', compact('addons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:10000'],
            'pricing_type' => ['required', 'in:per_stay,per_night'],
        ]);

        Addon::create([
            ...$validated,
            'is_active' => true,
        ]);

        return redirect()->route('admin.addons.index')
            ->with('success', 'Add-On Experience baru berhasil ditambahkan.');
    }

    public function update(Request $request, Addon $addon): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:10000'],
            'pricing_type' => ['required', 'in:per_stay,per_night'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $addon->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.addons.index')
            ->with('success', "Add-On {$addon->name} berhasil diperbarui.");
    }

    public function destroy(Addon $addon): RedirectResponse
    {
        $addon->delete();

        return redirect()->route('admin.addons.index')
            ->with('success', 'Add-On berhasil dihapus.');
    }
}
