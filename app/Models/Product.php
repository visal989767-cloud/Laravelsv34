<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $primaryKey = 'productid';

    protected $fillable = [
        'productname',
        'price',
        'quantity',
        'amount',
        'description',
        'catid',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'catid',
            'categoryid'
        );
    }
}
