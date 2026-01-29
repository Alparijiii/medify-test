<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'nama',
    ];

    public function masterItems()
    {
        return $this->belongsToMany(
            MasterItem::class,
            'category_master_item'
        );
    }
}
