<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentCategory;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DocumentCategory::withCount('requests')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request, AuditService $audit)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', 'unique:document_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah tersedia.',
        ]);

        $category = DocumentCategory::create([
            'name' => $validated['name'],
            'slug' => DocumentCategory::generateSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        $audit->record($request->user(), 'created', 'categories', 'Menambahkan kategori '.$category->name.'.', $category);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, DocumentCategory $category, AuditService $audit)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('document_categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah tersedia.',
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => DocumentCategory::generateSlug($validated['name'], $category->id),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        $audit->record($request->user(), 'updated', 'categories', 'Memperbarui kategori '.$category->name.'.', $category);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function toggle(Request $request, DocumentCategory $category, AuditService $audit)
    {
        $category->forceFill(['is_active' => ! $category->is_active])->save();

        $audit->record(
            $request->user(),
            $category->is_active ? 'activated' : 'deactivated',
            'categories',
            ($category->is_active ? 'Mengaktifkan' : 'Menonaktifkan').' kategori '.$category->name.'.',
            $category
        );

        return back()->with('success', 'Status kategori berhasil diperbarui.');
    }
}
