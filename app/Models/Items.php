<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categories;

class Items extends Model
{
    //
    protected $fillable = [
        'name',
        'kategori_id',
        'total',
        'repair',
        'available',
        'lending_total'
    ];

    public function category()
    {
        return $this->belongsTo(Categories::class, 'kategori_id');
    }


}
