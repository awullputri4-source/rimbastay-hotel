<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CabinController extends Controller
{
    public function index(): View
    {
        $cabins = Cabin::withCount(['bookings', 'reviews'])
            ->latest()
            ->get();

        return view('admin.cabins.index', compact('cabins'));
    }

    public function create(): View
    {
        return view('admin.cabins.form', ['cabin' => new Cabin]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCabin($request);
        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        $validated['facilities'] = $this->parseFacilities($request->input('facilities_text', ''));
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('cabins', 'public');
        }

        Cabin::create($validated);

        return redirect()->route('admin.cabins.index')
            ->with('success', 'Unit kabin baru berhasil ditambahkan.');
    }

    public function edit(Cabin $cabin): View
    {
        return view('admin.cabins.form', compact('cabin'));
    }

    public function update(Request $request, Cabin $cabin): RedirectResponse
    {
        $validated = $this->validateCabin($request);
        if ($cabin->name !== $validated['name']) {
            $validated['slug'] = $this->generateUniqueSlug($validated['name'], $cabin->id);
        }
        $validated['facilities'] = $this->parseFacilities($request->input('facilities_text', ''));
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($cabin->image_path && ! Str::startsWith($cabin->image_path, 'images/')) {
                Storage::disk('public')->delete($cabin->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('cabins', 'public');
        }

        $cabin->update($validated);

        return redirect()->route('admin.cabins.index')
            ->with('success', "Data kabin {$cabin->name} berhasil diperbarui.");
    }

    public function destroy(Cabin $cabin): RedirectResponse
    {
        if ($cabin->bookings()->whereNotIn('status', ['cancelled', 'checked_out'])->exists()) {
            return back()->with('error', 'Kabin tidak dapat dihapus karena masih memiliki reservasi aktif.');
        }

        if ($cabin->image_path && ! Str::startsWith($cabin->image_path, 'images/')) {
            Storage::disk('public')->delete($cabin->image_path);
        }

        $cabin->delete();

        return redirect()->route('admin.cabins.index')
            ->with('success', 'Unit kabin berhasil dihapus.');
    }

    private function validateCabin(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'price_per_night' => ['required', 'integer', 'min:100000'],
            'max_guests' => ['required', 'integer', 'min:1', 'max:12'],
            'size_sqm' => ['required', 'integer', 'min:12', 'max:500'],
            'view_type' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function parseFacilities(string $raw): array
    {
        return collect(explode(',', $raw))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (Cabin::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
