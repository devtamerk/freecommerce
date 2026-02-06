<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('admin.pages.index', [
            'pages' => Page::query()->orderBy('title')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.pages.form', [
            'page' => new Page(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Page::create($data);

        return redirect()->route('admin.pages.index')->with('message', 'Sayfa oluşturuldu.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', [
            'page' => $page,
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $data = $this->validated($request, $page->id);
        $page->update($data);

        return redirect()->route('admin.pages.index')->with('message', 'Sayfa güncellendi.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')->with('message', 'Sayfa silindi.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:2'],
            'slug' => ['required', 'string', 'min:2', 'unique:pages,slug,' . $ignoreId],
            'content' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
