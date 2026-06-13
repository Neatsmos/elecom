<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // ✅ All fillable fields including previously missing ones
    protected $fillable = [
        'product_name',
        'description',
        'sku',
        'seller_id',        // ✅ Added
        'category_id',
        'subcategory_id',
        'store_id',
        'regular_price',
        'discounted_price',
        'tax_rate',
        'stock_quantity',
        'slug',             // ✅ Added
        'meta_title',       // ✅ Added
        'meta_description', // ✅ Added
    ];

    /**
     * Product belongs to Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Product belongs to Subcategory
     */
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    /**
     * Product belongs to Store
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Product belongs to User (Seller)
     */
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id'); // ✅ Fixed foreign key
    }

    /**
     * Product has many Images
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}