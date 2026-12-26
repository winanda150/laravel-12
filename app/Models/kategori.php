<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public $table = 'kategoris';

    /**
     * Relasi hasMany ke model Product.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'id_kategori', 'id');
    }
}
