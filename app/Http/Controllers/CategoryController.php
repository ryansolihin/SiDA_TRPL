<?php

namespace App\Http\Controllers;

use App\Models\DocumentCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DocumentCategory::withCount('documents')->orderBy('name')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:document_categories'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan nama ini sudah ada.',
        ]);

        DocumentCategory::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori dokumen baru berhasil ditambahkan.');
    }

    public function update(Request $request, DocumentCategory $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:document_categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori dengan nama ini sudah ada.',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori dokumen berhasil diperbarui.');
    }

    public function destroy(DocumentCategory $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori dokumen berhasil dihapus.');
    }
}
