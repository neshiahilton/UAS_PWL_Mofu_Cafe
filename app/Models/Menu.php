<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /**
     * Menentukan nama tabel secara eksplisit karena nama tabelnya 'menu' (singular),
     * sedangkan default Laravel mencari 'menus' (plural).
     */
    protected $table = 'menu';

    /**
     * fillable
     * * @var array
     */
    protected $fillable = [
        'image',
        'sku',          // Baru
        'name',         // Menggantikan 'title'
        'category_id',  // Menggantikan 'product_category_id'
        'promo_id',  // Baru (Sesuai ERD)
        'description',
        'price',
        'stock',
        'status'
    ];

    /**
     * Relasi ke model Category (Opsional tapi sangat direkomendasikan)
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Function custom untuk mengambil data menu beserta nama kategorinya
     * (Menggantikan get_product)
     */
    public function get_menu()
    {
        $sql = $this->select(
                    "menu.*",
                    "categories.name as category_name"
                )
                ->leftJoin('categories', 'categories.id', '=', 'menu.category_id');
                
        // Note: Join suppliers dihapus karena di tabel menu baru tidak ada supplier_id
        
        return $sql;            
    }

    /**
     * storeMenu
     *
     * @param  mixed $request
     * @param  mixed $image
     * @return void
     */
    public static function storeMenu($request, $image)
    {
        // Simpan menu baru
        return self::create([
            'image'       => $image->hashName(),
            'sku'         => $request->sku,         // Baru
            'name'        => $request->name,        // Ganti title jadi name
            'category_id' => $request->category_id, // Ganti product_category_id
            'promo_id'    => $request->promo_id ?? null, // Opsional
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock
        ]);
    }

    /**
     * updateMenu
     *
     * @param  mixed $id
     * @param  mixed $request
     * @param  mixed $image
     * @return void
     */
    public static function updateMenu($id, $request, $image = null)
    {
        $menu = self::find($id);

        if ($menu) {
            $data = [
                'sku'         => $request['sku'],
                'name'        => $request['name'],
                'category_id' => $request['category_id'],
                'promo_id'    => $request['promo_id'] ?? null,
                'description' => $request['description'],
                'price'       => $request['price'],
                'stock'       => $request['stock']
            ];

            if (!empty($image)) {
                // Jika ada gambar baru, hash namanya
                $data['image'] = $image->hashName();
            }

            $menu->update($data);
            return $menu;
        } else {
            return "tidak ada data yang diupdate";
        }
    }
    
    public function promo()
    {
        // Ini artinya: Menu ini punya hubungan ke model Promo lewat kolom 'promo_id'
        return $this->belongsTo(Promo::class, 'promo_id');
    }

    // 2. Pastikan accessor ini ADA (Untuk hitung harga)
    public function getFinalPriceAttribute()
    {
        if ($this->promo) {
            $discountAmount = $this->price * ($this->promo->percentage / 100);
            return $this->price - $discountAmount;
        }
        return $this->price;
    }
}