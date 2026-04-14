<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    /**
     * Field yang boleh di-mass-assign.
     * Masukkan variasi nama (id / en) supaya lebih fleksibel terhadap form/DB.
     */
    protected $fillable = [
        // nama
        'nama_produk', 'name',

        // harga
        'price', 'harga', 'sale_price',

        // deskripsi
        'deskripsi', 'description',

        // gambar / image (path di storage)
        'gambar', 'image',
    ];

    /**
     * Tambahkan image_url ke atribut yang otomatis di-append
     * sehingga bisa diakses langsung sebagai $product->image_url di Blade.
     */
    protected $appends = [
        'image_url',
    ];

    /**
     * Kembalikan URL gambar produk (metode agar kompatibel dengan view lama).
     * Memeriksa beberapa kemungkinan nama kolom: image atau gambar.
     */
    public function imageUrl(): string
    {
        $path = $this->getImagePath();

        if ($path) {
            return Storage::url($path);
        }

        return asset('images/placeholder.png');
    }

    /**
     * Accessor: $product->image_url
     */
    public function getImageUrlAttribute(): string
    {
        return $this->imageUrl();
    }

    /**
     * Helper internal: cari path gambar di beberapa atribut yang mungkin dipakai.
     * Mengembalikan null jika tidak ada.
     */
    protected function getImagePath(): ?string
    {
        if (!empty($this->attributes['image'])) {
            return $this->attributes['image'];
        }

        if (!empty($this->attributes['gambar'])) {
            return $this->attributes['gambar'];
        }

        return null;
    }

    /**
     * Accessor untuk nama produk: $product->name (fallback ke nama_produk)
     * sehingga view yang memanggil $product->name tetap aman.
     */
    public function getNameAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }

        return $this->attributes['nama_produk'] ?? null;
    }

    /**
     * Accessor untuk price: $product->price (fallback ke harga)
     */
    public function getPriceAttribute($value)
    {
        if (!empty($value) || $value === '0' || $value === 0) {
            return $value;
        }

        return $this->attributes['harga'] ?? null;
    }

    /**
     * Accessor untuk sale_price: $product->sale_price (jika ada)
     */
    public function getSalePriceAttribute($value)
    {
        if (!empty($value) || $value === '0' || $value === 0) {
            return $value;
        }

        // jika tidak ada sale_price, kembalikan null
        return null;
    }



        public function show($id)
    {
        // jika kamu pakai id numeric:
        $product = \App\Models\Product::findOrFail($id);

        return view('products.show', compact('product'));
    }

   public function customOrders()
{
    return $this->hasMany(CustomOrder::class);
}


 }
