<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Menu;  
use App\Models\Category;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index(Request $request) : View
    {
        // 1. Ambil Kategori untuk Dropdown Filter
        $categories = Category::all();

        // 2. Mulai Query Menu (Pakai method get_menu kamu yang lama)
        $menuModel = new Menu;
        $query = $menuModel->get_menu();

        // 3. Logika SEARCH (Berdasarkan Nama)
        if ($request->has('search') && $request->search != null) {
            $query->where('menu.name', 'LIKE', '%' . $request->search . '%');
        }

        // 4. Logika FILTER KATEGORI
        if ($request->has('category_id') && $request->category_id != 'all') {
            $query->where('menu.category_id', $request->category_id);
        }

        // 5. Logika FILTER STATUS (Tersedia / Habis)
        if ($request->has('status') && $request->status != 'all') {
            if ($request->status == 'available') {
                $query->where('menu.stock', '>', 0);
            } elseif ($request->status == 'empty') {
                $query->where('menu.stock', '<=', 0);
            }
        }

        // 6. Eksekusi Pagination (Jangan lupa appends agar filter tidak hilang saat ganti halaman)
        $menus = $query->latest()->paginate(10)->appends($request->all());

        return view('menu.index', compact('menus', 'categories'));
    }

    // ------------------------------------------------------------------
    // CRUD WEB
    // ------------------------------------------------------------------

    /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        $categories = Category::all();
        $promos = Promo::where('status', 'active')->get(); // <--- 2. Ambil promo yang aktif saja
        return view('menu.create', compact('categories', 'promos'));
    }

    /**
     * store
     *
     * @param  Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi data input
        $validatedData = $request->validate([
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sku'         => 'required|unique:menu,sku', // Validasi SKU unik
            'name'        => 'required|min:3',           // Title jadi Name
            'category_id' => 'required|integer',         // Product_category_id jadi category_id
            'promo_id'    => 'nullable|exists:promo,id',
            'description' => 'required|min:10', 
            'price'       => 'required|numeric', 
            'stock'       => 'required|numeric', 
        ]);

        // 2. Handle upload file gambar
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image->store('menu_images', 'public'); // Simpan ke folder public/storage/menu_images

            $menuModel = new Menu;
            // Panggil method storeMenu di Model Menu
            $insertMenu = $menuModel->storeMenu($request, $image);
            
            // 4. Cek hasil insert
            if ($insertMenu) {
                 return redirect()->route('menu.index')
                                  ->with('success', 'Data Menu Berhasil Disimpan!');
            }
            
            return redirect()->route('menu.index')
                             ->with('error', 'Gagal menyimpan data menu.');
        }
        
        return redirect()->route('menu.index')
                         ->with('error', 'Gagal upload gambar.');
    }

    /**
     * show
     * * @param mixed $id
     * @return View
     */
    public function show(string $id): View
    {
        // get menu by ID
        $menuModel = new Menu;
        // Sesuaikan query dengan nama tabel 'menu'
        $menu = $menuModel->get_menu()->where("menu.id", $id)->firstOrFail();

        return view('menu.show', compact('menu'));
    }

    /**
     * edit
     *
     * @param mixed $id
     * @return View
     */
    public function edit(string $id): View
    {
        $menu = Menu::findOrFail($id);
        $categories = Category::all();
        $promos = Promo::where('status', 'active')->get(); // <--- 3. Ambil promo untuk edit
        return view('menu.edit', compact('menu', 'categories', 'promos'));
    }

    /**
     * update
     *
     * @param mixed $request
     * @param mixed $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id): RedirectResponse
    {
        // validate form
        $request->validate([
            'image'       => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'sku'         => 'unique:menu,sku,'.$id, // Ignore unique untuk ID ini
            'name'        => 'required|min:3',
            'category_id' => 'required|integer',
            'description' => 'required|min:10',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric'
        ]);

        $menuModel = new Menu;
        $name_image = null;

        // check if image is uploaded
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image->store('menu_images', 'public');
            $name_image = $image->hashName(); // Sebenarnya ini tidak dipakai krn model handle hash, tapi biarkan sesuai pola lama

            // cari data menu lama untuk hapus gambar
            $data_menu = $menuModel->get_menu()->where("menu.id", $id)->firstOrFail();
            Storage::disk('public')->delete('menu_images/'.$data_menu->image);

            // update menu with new image (Pass $image object ke Model sesuai Menu.php yg kita buat)
            $menuModel->updateMenu($id, $request, $image); // Kirim object $image
        } else {
            // Update tanpa gambar
            // Kita bungkus request ke array agar sesuai logika model updateMenu
            $request_data = [
                'sku'         => $request->sku,
                'name'        => $request->name,
                'category_id' => $request->category_id,
                'promo_id'    => $request->promo_id,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock
            ];
            $menuModel->updateMenu($id, $request_data);
        }

        return redirect()->route('menu.index')->with(['success' => 'Data Menu Berhasil Diubah!']);
    }

    /**
     * destroy
     * * @param mixed $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $menuModel = new Menu;
        $menu = $menuModel->get_menu()->where("menu.id", $id)->firstOrFail();

        // delete old image
        Storage::disk('public')->delete('menu_images/'.$menu->image);

        // delete menu (Harus panggil delete pada instance model Eloquent murni, bukan hasil query builder get_menu)
        // Jadi kita find ulang pakai ID agar aman
        $menuToDelete = Menu::find($id);
        $menuToDelete->delete();

        return redirect()->route('menu.index')->with(['success' => 'Data Menu Berhasil Dihapus!']);
    }

    /**
     * updatestock
     * * @param mixed $id
     * @return RedirectResponse
     */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|numeric|min:1',
            'type' => 'required|in:in,out', // in = masuk, out = keluar
        ]);

        $menu = Menu::findOrFail($id);

        if ($request->type == 'in') {
            // Stok Masuk: Tambah
            $menu->increment('stock', $request->qty);
            $message = 'Stok berhasil ditambahkan!';
        } else {
            // Stok Keluar: Kurang
            if ($menu->stock < $request->qty) {
                return back()->with('error', 'Stok tidak cukup untuk dikurangi!');
            }
            $menu->decrement('stock', $request->qty);
            $message = 'Stok berhasil dikurangi!';
        }

        return back()->with('success', $message);
    }
}