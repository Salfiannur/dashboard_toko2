<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use SoftDeletes;//
     protected $fillable = [
        'name',
        'price',
        'image',
        'category_id',
    ];
    protected $guarded = [];
    public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
    
}
