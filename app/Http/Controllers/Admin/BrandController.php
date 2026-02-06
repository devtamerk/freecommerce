<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function index()
    {
        return view('admin.brands.index', [
            'brands' => Brand::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.brands.form', [
            'brand' => new Brand(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['logo_path'] = $this->storeLogo($request);
        $data['logo_url'] = null;
        Brand::create($data);

        return redirect()->route('admin.brands.index')->with('message', 'Marka oluşturuldu.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.form', [
            'brand' => $brand,
        ]);
    }

    public function update(Request $request, Brand $brand)
    {
        $data = $this->validated($request, $brand->id);
        $logoPath = $this->storeLogo($request, $brand->logo_path);
        if ($logoPath) {
            $data['logo_path'] = $logoPath;
        }
        $data['logo_url'] = null;
        $brand->update($data);

        return redirect()->route('admin.brands.index')->with('message', 'Marka güncellendi.');
    }

    public function destroy(Brand $brand)
    {
        if ($brand->logo_path) {
            Storage::disk('public')->delete($brand->logo_path);
        }
        $brand->delete();

        return redirect()->route('admin.brands.index')->with('message', 'Marka silindi.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2'],
            'slug' => ['required', 'string', 'min:2', 'unique:brands,slug,' . $ignoreId],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function storeLogo(Request $request, ?string $currentPath = null): ?string
    {
        if (! $request->hasFile('logo')) {
            return null;
        }

        $path = $request->file('logo')->store('brands', 'public');

        if ($currentPath) {
            Storage::disk('public')->delete($currentPath);
        }

        return $path;
    }
}
