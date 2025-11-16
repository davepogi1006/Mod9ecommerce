<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <-- Import this
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Order;


class Product extends Model
{
    use HasFactory;

    public function orders(): BelongsToMany
{
    return $this->belongsToMany(Order::class)
                ->withPivot('quantity', 'price')
                ->withTimestamps();
}


    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category_id', // <-- Add this
        'image',
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'string',
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    

    /**
     * Get the category that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}

