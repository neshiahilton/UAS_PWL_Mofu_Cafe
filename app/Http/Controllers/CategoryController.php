<?php

namespace App\Http\Controllers;

use App\Models\Category; // Ubah dari Category_product
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * index
     */
    public function index(): View
    {
        // Ganti 'products' menjadi 'menus' (sesuai relasi di model Category kamu)
        $categories = Category::withCount('menus')
                        ->orderBy('id', 'asc')
                        ->paginate(10);

        // Sesuaikan folder view ke 'categories.index' (jamak)
        return view('category.index', compact('categories'));
    }

    /**
     * create
     */
    public function create(): View
    {
        return view('category.create');
    }

    /**
     * store
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name'        => 'required|min:3',
            'description' => 'nullable|string'
        ]);

        $category = Category::create($validatedData);

        if ($category) {
            return redirect()->route('category.index')
                             ->with('success', 'Kategori berhasil ditambahkan!');
        }

        return redirect()->route('category.index')
                         ->with('error', 'Gagal menyimpan kategori.');
    }

    /**
     * edit
     */
    public function edit(string $id): View
    {
        $category = Category::findOrFail($id);
        return view('category.edit', compact('category'));
    }

    /**
     * update
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $validatedData = $request->validate([
            'name'        => 'required|min:3',
            'description' => 'nullable|string'
        ]);

        $category = Category::findOrFail($id);
        $category->update($validatedData);

        return redirect()->route('category.index')
                         ->with('success', 'Data kategori berhasil diubah!');
    }

    /**
     * show
     */
    public function show($id): View
    {
        $category = Category::findOrFail($id);
        return view('category.show', compact('category'));
    }

    /**
     * destroy
     */
    public function destroy($id): RedirectResponse
    {
        // Cek dulu apakah kategori ini masih dipakai oleh menu
        $category = Category::withCount('menus')->findOrFail($id);
        
        if ($category->menus_count > 0) {
            return redirect()->route('category.index')
                             ->with('error', 'Gagal! Kategori ini masih digunakan oleh ' . $category->menus_count . ' menu.');
        }

        $category->delete();

        return redirect()->route('category.index')
                         ->with('success', 'Data kategori berhasil dihapus!');
    }
}
