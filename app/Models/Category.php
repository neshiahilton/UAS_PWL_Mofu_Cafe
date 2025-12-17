<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model // Disarankan ganti jadi Category agar sinkron dengan Controller tadi
{
    use HasFactory;

    /**
     * SESUAIKAN: Nama tabel di database Mofu Cafe biasanya 'categories'
     */
    protected $table = 'categories';

    /**
     * Atribut yang bisa diisi
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * RELASI PENTING: Satu kategori punya banyak Menu.
     * Kita ganti dari 'products' menjadi 'menus'
     */
    public function menus()
    {
        // Parameter kedua adalah foreign key di tabel 'menu'
        return $this->hasMany(Menu::class, 'category_id');
    }

    /**
     * Method untuk memudahkan pengambilan data (Opsional)
     */
    public static function get_categories()
    {
        return self::all();
    }

    /**
     * Simpan data kategori baru (Gaya kodingan temanmu yang disederhanakan)
     */
    public static function storeCategory($request)
    {
        return self::create([
            'name'        => $request->name,
            'description' => $request->description
        ]);
    }

    /**
     * Update data kategori
     */
    public static function updateCategory($id, $request)
    {
        $category = self::findOrFail($id);

        return $category->update([
            'name'        => $request->name,
            'description' => $request->description
        ]);
    }
}