<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('sort_order')->orderBy('title')->get();
        return view('admin.pages', compact('pages'));
    }

    public function create()
    {
        return view('admin.page', ['page' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        Page::create($data);
        return redirect()->route('admin.pages')->with('success', 'Page created!');
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.page', compact('page'));
    }

    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        $data = $this->validated($request, $page->id);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $page->update($data);
        return redirect()->route('admin.pages')->with('success', 'Page updated!');
    }

    public function destroy($id)
    {
        Page::findOrFail($id)->delete();
        return back()->with('success', 'Page deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $unique = 'unique:pages,slug';
        if ($ignoreId) $unique .= ','.$ignoreId;

        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', $unique],
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_published' => 'nullable',
            'show_in_footer' => 'nullable',
            'show_in_nav' => 'nullable',
        ]) + [
            'is_published' => $request->boolean('is_published'),
            'show_in_footer' => $request->boolean('show_in_footer'),
            'show_in_nav' => $request->boolean('show_in_nav'),
            'sort_order' => (int) $request->input('sort_order', 0),
        ];
    }
}
