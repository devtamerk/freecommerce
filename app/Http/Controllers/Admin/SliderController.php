<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        return view('admin.sliders.index', [
            'sliders' => Slider::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.sliders.form', [
            'slider' => new Slider(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image_path'] = $this->storeImage($request);
        $data['image_url'] = null;
        Slider::create($data);

        return redirect()->route('admin.sliders.index')->with('message', 'Slider oluşturuldu.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.form', [
            'slider' => $slider,
        ]);
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $this->validated($request);
        $imagePath = $this->storeImage($request, $slider->image_path);
        if ($imagePath) {
            $data['image_path'] = $imagePath;
        }
        $data['image_url'] = null;
        $slider->update($data);

        return redirect()->route('admin.sliders.index')->with('message', 'Slider güncellendi.');
    }

    public function destroy(Slider $slider)
    {
        if ($slider->image_path) {
            Storage::disk('public')->delete($slider->image_path);
        }
        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('message', 'Slider silindi.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:2'],
            'subtitle' => ['nullable', 'string'],
            'link_url' => ['nullable', 'url'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function storeImage(Request $request, ?string $currentPath = null): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('sliders', 'public');

        if ($currentPath) {
            Storage::disk('public')->delete($currentPath);
        }

        return $path;
    }
}
