<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Items;

class Categories extends Model
{
    //
    protected $fillable = [
        'name',
        'divisipj',
    ];

    public function items(){
        return $this->hasMany(Items::class, 'kategori_id');
    }

}
