<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lendings extends Model
{
    protected $fillable = [
        'item_id',
        'total',
        'name',
        'ket',
        'date',
        'returned',
        'edited_by',
    ];

    public function item()
    {
        return $this->belongsTo(Items::class, 'item_id');
    }
}
